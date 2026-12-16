<?php

declare(strict_types=1);

namespace TCM\Controllers\Student;

use TCM\Core\Auth;
use TCM\Core\Controller;
use TCM\Core\Database;
use TCM\Core\FirebaseNotification;
use TCM\Core\Request;
use TCM\Core\PayU;
use TCM\Core\Response;
use TCM\Core\Upload;
use TCM\Models\Course;
use TCM\Models\Event;
use TCM\Models\InstallmentPlan;
use TCM\Models\InstallmentSchedule;
use TCM\Models\Lead;
use TCM\Models\Notification;
use TCM\Models\Order;
use TCM\Models\PaymentSubmission;
use TCM\Models\Program;
use TCM\Services\InstallmentService;
use TCM\Services\InternationalEnrollmentQuote;

final class PaymentController extends Controller
{
    /** Show payment history list including online PayU orders and installments. */
    public function history(): void
    {
        $user = Auth::require('student');
        $userId = (int) $user['id'];

        $this->view('student/payments/history', [
            'title'        => 'Payment History',
            'user'         => $user,
            'payments'     => PaymentSubmission::forUser($userId),
            'onlineOrders' => Order::forUser($userId),
            'installments' => InstallmentSchedule::forUser($userId),
            'plans'        => InstallmentPlan::forUser($userId),
        ], 'student');
    }

    /**
     * Show the payment submission form (open or pre-filled).
     * GET /student/payments/submit
     * GET /student/payments/submit?type=course&id=5
     */
    public function showForm(): void
    {
        \TCM\Services\RegionalPricing::preventSharedCaching();
        if (Auth::user() === null) {
            $target = '/student/payments/submit?' . http_build_query([
                'type' => Request::string('type'),
                'id' => Request::int('id'),
                'slug' => Request::string('slug'),
                'quote' => Request::string('quote'),
            ]);
            $_SESSION['auth_return_to'] = $target;
            redirect('/auth/login');
        }
        $user = Auth::require('student');
        $type = Request::string('type');
        $id   = Request::int('id');

        $slug = Request::string('slug');
        if ($type === 'event' && $id <= 0 && $slug !== '') {
            $event = Event::findBySlug($slug);
            $workshop = \TCM\Core\WorkshopData::find($slug);
            if ($event === null && $workshop !== null && \TCM\Services\RegionalPricing::isInternational()) {
                $event = Event::registerCatalogWorkshop($workshop);
            }
            $id = (int) ($event['id'] ?? 0);
            if ($id <= 0) {
                flash('error', 'This workshop is unavailable for bank transfer. Contact admissions before sending payment.');
                redirect('/student/payments');
            }
        }

        $item = null;
        if ($type !== '' && $id > 0) {
            $item = $this->resolveItem($type, $id);
            if ($item === null) { $type = ''; $id = 0; }
        }

        $quote = $this->enrollmentQuote($type, $id, $user);

        if ($item !== null && PaymentSubmission::hasPendingOrApproved((int) $user['id'], $type, $id)) {
            flash('error', 'You already have a pending or approved payment for this item.');
            redirect('/student/payments');
        }

        $this->view('student/payments/submit', [
            'title'    => 'Submit Payment',
            'user'     => $user,
            'item'     => $item,
            'itemType' => $type,
            'itemId'   => $id,
            'transferDue' => $quote['amount'] ?? $this->internationalTransferDue($type, $item),
            'enrollmentQuote' => $quote,
            'courses'  => Database::all("SELECT id, title, price FROM courses  WHERE status='published' ORDER BY title"),
            'events'   => Database::all("SELECT id, title, price FROM events   WHERE status!='past'    ORDER BY title"),
            'programs' => Database::all("SELECT id, title, price FROM programs WHERE status='published' ORDER BY title"),
        ], 'student');
    }

    /** Process new payment submission. POST /student/payments/submit */
    public function store(): void
    {
        try {
            $user      = Auth::require('student');
            $type      = Request::string('item_type');
            $itemId    = Request::int('item_id');
            $item      = ($type !== '' && $itemId > 0) ? $this->resolveItem($type, $itemId) : null;
            $itemTitle = $item['title'] ?? Request::string('item_title_manual', 'Manual Payment');

            if ($item === null && $itemId > 0) { $itemId = 0; }

            $quote = $this->enrollmentQuote($type, $itemId, $user);
            $transferDue = $quote['amount'] ?? $this->internationalTransferDue($type, $item);
            if ($quote !== null && ((string) env('INTL_BANK_ACCOUNT', '') === '' || !PaymentSubmission::supportsInternationalDetails())) {
                flash('error', 'Bank transfer instructions are unavailable. Contact student support before sending payment.');
                redirect('/student/payments');
            }
            if ($transferDue !== null && (Request::string('payment_method') !== 'bank_transfer'
                || !Upload::present($_FILES['screenshot'] ?? null)
                || trim(Request::string('transaction_ref')) === ''
                || (float) Request::string('amount') !== $transferDue)) {
                flash('error', 'Submit the exact INR amount shown, enter your bank transfer reference, and upload your receipt.');
                redirect('/student/payments/submit?' . http_build_query(['type' => $type, 'id' => $itemId, 'quote' => $quote['token'] ?? '']));
            }

            // Auto-create payment_submissions table if migration hasn't run yet
            $tableExists = (bool) Database::scalar(
                "SELECT COUNT(*) FROM information_schema.tables
                 WHERE table_schema = DATABASE() AND table_name = 'payment_submissions'"
            );
            if (!$tableExists) {
                Database::run("CREATE TABLE IF NOT EXISTS payment_submissions (
                    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                    user_id BIGINT UNSIGNED NOT NULL,
                    item_type ENUM('course','event','program') NOT NULL,
                    item_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
                    item_title VARCHAR(200) NOT NULL,
                    amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                    payment_method ENUM('cash','upi','bank_transfer','online','other') NOT NULL DEFAULT 'upi',
                    payment_date DATE NOT NULL,
                    screenshot VARCHAR(255) DEFAULT NULL,
                    reason VARCHAR(255) DEFAULT NULL,
                    transaction_ref VARCHAR(120) DEFAULT NULL,
                    status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
                    admin_note VARCHAR(255) DEFAULT NULL,
                    receipt_number VARCHAR(50) DEFAULT NULL,
                    reviewed_by BIGINT UNSIGNED DEFAULT NULL,
                    reviewed_at DATETIME DEFAULT NULL,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (id),
                    KEY idx_ps_user (user_id),
                    KEY idx_ps_status (status),
                    CONSTRAINT fk_ps_user_pay FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }

            if ($item !== null && PaymentSubmission::hasPendingOrApproved((int) $user['id'], $type, $itemId)) {
                flash('error', 'You already submitted a payment for this item.');
                redirect('/student/payments');
            }

            $screenshotPath = $this->handleScreenshotUpload($type, $itemId);
            if ($screenshotPath === false) return;

            $finalType = ($type !== '') ? $type : 'course';
            $finalId   = $itemId > 0   ? $itemId : 0;

            // Handle referral code if provided
            $referralCode = trim(Request::string('referral_code'));
            $referrerId = null;
            
            if ($referralCode !== '') {
                // Find user with this referral ID
                $referrer = Database::first("SELECT id FROM users WHERE referral_id = ?", [$referralCode]);
                if ($referrer) {
                    $referrerId = (int) $referrer['id'];
                }
            }

            $submission = [
                'user_id'         => (int) $user['id'],
                'item_type'       => $finalType,
                'item_id'         => $finalId,
                'item_title'      => $itemTitle,
                'amount'          => $transferDue ?? (float) Request::string('amount', '0'),
                'payment_method'  => Request::string('payment_method', 'upi'),
                'payment_date'    => Request::string('payment_date') ?: date('Y-m-d'),
                'screenshot'      => $screenshotPath,
                'reason'          => Request::string('reason'),
                'transaction_ref' => Request::string('transaction_ref'),
                'referral_code'   => $referralCode !== '' ? $referralCode : null,
                'referrer_id'     => $referrerId,
                'status'          => 'pending',
            ];
            if ($quote === null) {
                PaymentSubmission::create($submission);
            } else {
                $submission['international_details'] = json_encode($quote['details'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
                $submissionId = Database::transaction(static function () use ($submission): ?int {
                    Database::first('SELECT id FROM users WHERE id = ? FOR UPDATE', [$submission['user_id']]);
                    if (PaymentSubmission::hasPendingOrApproved($submission['user_id'], 'course', $submission['item_id'])) {
                        return null;
                    }
                    return PaymentSubmission::create($submission);
                });
                if ($submissionId === null) {
                    flash('error', 'You already have a pending or approved payment for this course.');
                    redirect('/student/payments');
                }
            }

            Lead::capture([
                'user_id'        => (int) $user['id'],
                'name'           => $user['name'],
                'email'          => $user['email'],
                'phone'          => $quote['phone'] ?? $user['phone'] ?? null,
                'interest_type'  => $finalType,
                'interest_id'    => $finalId ?: null,
                'interest_title' => $itemTitle,
                'message'        => 'Payment submitted — pending approval.'
                    . ($quote !== null ? "\n" . InternationalEnrollmentQuote::notes($quote['details']) : ''),
                'source'         => $quote !== null ? 'international-enrollment' : 'payment-submission',
            ]);

            // 🔔 In-app + push: notify admins about new payment waiting for review
            $amount = (float) Request::string('amount', '0');
            Notification::ensureTable();
            Notification::toAdmins(
                '💰 Payment Submitted — ' . $user['name'],
                $user['name'] . ' submitted ₹' . number_format($amount) . ' for ' . $itemTitle . '. Review and approve.',
                '💰',
                base_url('/admin/payments')
            );
            FirebaseNotification::notifyAdmins(
                '💰 Payment Submitted — ' . $user['name'],
                $user['name'] . ' submitted ₹' . number_format($amount) . ' for ' . $itemTitle . '. Review and approve.',
                ['tag' => 'payment-pending'],
                base_url('/admin/payments')
            );

            flash('success', $quote !== null
                ? 'Transfer proof received. Payment and cohort assignment are pending verification.'
                : 'Payment submitted! Our team will verify and activate your access within 24 hours.');
            redirect(isset($submissionId) ? '/student/payments/' . $submissionId . '/enrollment-status' : '/student/payments');
            
        } catch (\Throwable $e) {
            // Log error for debugging
            error_log('[Payment Submission Error] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
            error_log('[Payment Stack Trace] ' . $e->getTraceAsString());
            
            // Show user-friendly error
            if (config('app.debug')) {
                flash('error', 'Payment submission failed: ' . $e->getMessage());
            } else {
                flash('error', 'Payment submission failed. Please try again or contact support.');
            }
            redirect('/student/payments/submit?' . http_build_query(['type' => $type ?? '', 'id' => $itemId ?? 0, 'quote' => $quote['token'] ?? '']));
        }
    }

    /** Download receipt for an approved payment. */
    public function enrollmentStatus(array $params): void
    {
        header('Cache-Control: private, no-store');
        header('X-Robots-Tag: noindex, nofollow');
        $user = Auth::require('student');
        $submission = PaymentSubmission::find((int) $params['id']);
        if (!$submission || (int) $submission['user_id'] !== (int) $user['id'] || empty($submission['international_details'])) {
            http_response_code(404);
            return;
        }
        $details = json_decode($submission['international_details'], true, flags: JSON_THROW_ON_ERROR);
        $enrollmentId = $submission['status'] === 'approved' ? Database::scalar(
            'SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?',
            [(int) $user['id'], (int) $submission['item_id']]
        ) : null;
        $this->view('student/payments/enrollment-status', [
            'title' => 'Enrollment status',
            'user' => $user,
            'submission' => $submission,
            'details' => $details,
            'enrollmentId' => $enrollmentId,
        ], 'student');
    }

    /** Download receipt for an approved payment. */
    public function receipt(array $params): void
    {
        $user = Auth::require('student');
        $sub  = PaymentSubmission::find((int) $params['id']);

        if ($sub === null || (int) $sub['user_id'] !== (int) $user['id']) {
            flash('error', 'Receipt not found.');
            redirect('/student/payments');
        }
        if ($sub['status'] !== 'approved') {
            flash('error', 'Receipt is only available for approved payments.');
            redirect('/student/payments');
        }

        $this->view('student/payments/receipt', [
            'title'   => 'Payment Receipt',
            'user'    => $user,
            'payment' => $sub,
        ], null);
    }

    /**
     * Update/replace screenshot for a pending or rejected payment.
     * POST /student/payments/{id}/screenshot
     */
    public function updateScreenshot(array $params): void
    {
        $user = Auth::require('student');
        $sub  = PaymentSubmission::find((int) $params['id']);

        if ($sub === null || (int) $sub['user_id'] !== (int) $user['id']) {
            flash('error', 'Payment not found.');
            redirect('/student/payments');
        }
        if ($sub['status'] === 'approved') {
            flash('error', 'This payment is already approved — no update needed.');
            redirect('/student/payments');
        }
        if (!Upload::present($_FILES['screenshot'] ?? null)) {
            flash('error', 'Please select a screenshot file.');
            redirect('/student/payments');
        }

        $uploadDir = config('uploads.path') . '/payments';
        if (!is_dir($uploadDir)) { mkdir($uploadDir, 0775, true); }

        try {
            $path = Upload::store(
                $_FILES['screenshot'],
                $uploadDir,
                ['jpg', 'jpeg', 'png', 'webp', 'pdf'],
                5 * 1024 * 1024
            );
        } catch (\RuntimeException $e) {
            flash('error', 'Upload failed: ' . $e->getMessage());
            redirect('/student/payments');
        }

        Database::update('payment_submissions', [
            'screenshot' => $path,
            'status'     => 'pending',  // reset for re-review
        ], ['id' => (int) $params['id']]);

        flash('success', 'Screenshot updated! Our team will re-review within 24 hours.');
        redirect('/student/payments');
    }

    /** Handle interest lead capture (from course/event popup modal). */
    public function submitInterest(): void
    {
        $user   = Auth::require('student');
        $type   = Request::string('item_type');
        $itemId = Request::int('item_id');
        $item   = $this->resolveItem($type, $itemId);

        if ($item === null) {
            flash('error', 'Item not found.');
            redirect('/student');
        }

        Lead::capture([
            'user_id'        => (int) $user['id'],
            'name'           => $user['name'],
            'email'          => $user['email'],
            'phone'          => Request::string('phone') ?: ($user['phone'] ?? null),
            'interest_type'  => $type,
            'interest_id'    => $itemId,
            'interest_title' => $item['title'],
            'message'        => Request::string('message') ?: ('Interested in ' . $item['title']),
            'source'         => 'student-interest-form',
        ]);

        flash('success', 'Interest registered! Our team will contact you shortly.');
        redirect('/student/payments/submit?type=' . $type . '&id=' . $itemId);
    }

    // ── Helpers ──────────────────────────────────────────────────────

    /**
     * Upload screenshot file, return path string or null (no file).
     * Returns false and redirects on error.
     *
     * @return string|null|false
     */
    private function handleScreenshotUpload(string $type, int $itemId): string|null|false
    {
        if (!Upload::present($_FILES['screenshot'] ?? null)) {
            return null;
        }

        $uploadDir = config('uploads.path') . '/payments';
        if (!is_dir($uploadDir)) { mkdir($uploadDir, 0775, true); }

        try {
            return Upload::store(
                $_FILES['screenshot'],
                $uploadDir,
                ['jpg', 'jpeg', 'png', 'webp', 'pdf'],
                5 * 1024 * 1024
            );
        } catch (\RuntimeException $e) {
            flash('error', 'Screenshot upload failed: ' . $e->getMessage());
            redirect('/student/payments/submit?' . http_build_query(['type' => $type, 'id' => $itemId, 'quote' => Request::string('quote')]));
            return false;
        }
    }

    /** @return array<string,mixed>|null */
    private function enrollmentQuote(string $type, int $id, array $user): ?array
    {
        $token = Request::string('quote');
        if ($token === '') {
            return null;
        }
        $quote = $type === 'course' ? InternationalEnrollmentQuote::find($token, $id, (string) $user['email']) : null;
        if ($quote === null) {
            flash('error', 'This enrollment quote is unavailable. Sign in with the checkout email or start a new quote from the course page.');
            redirect('/student/payments');
        }
        return $quote;
    }

    private function internationalTransferDue(string $type, ?array $item): ?float
    {
        if (!\TCM\Services\RegionalPricing::isInternational() || $item === null || !in_array($type, ['course', 'event'], true)) {
            return null;
        }

        $price = (float) ($item['price'] ?? 0);
        if ($type === 'course') {
            if (!\TCM\Services\RegionalPricing::usesInternationalCourseCheckout()) {
                return null;
            }
            $price = \TCM\Services\DiwaliOffer::priceFor((string) $item['slug'], $price);
            return $price > 0 ? \TCM\Services\RegionalPricing::courseCharge($price, (int) ($item['category_id'] ?? 0)) : null;
        }

        return $price > 0 ? \TCM\Services\RegionalPricing::charge($price, (int) ($item['category_id'] ?? 0)) : null;
    }

    private function resolveItem(string $type, int $id): ?array
    {
        return match ($type) {
            'course'  => Course::find($id),
            'event'   => Event::find($id),
            'program' => Program::find($id),
            default   => null,
        };
    }

    /**
     * Download or view receipt for an online PayU order.
     * GET /student/orders/{id}/receipt
     */
    public function orderReceipt(array $params): void
    {
        $user = Auth::require('student');
        $order = Order::find((int) $params['id']);

        if (!$order || (int)$order['user_id'] !== (int)$user['id']) {
            flash('error', 'Order receipt not found.');
            redirect('/student/payments');
        }

        if ($order['status'] !== 'paid') {
            flash('error', 'Receipt is only available for confirmed payments.');
            redirect('/student/payments');
        }

        $receiptNumber = $order['receipt_number'] ?: Order::generateReceiptNumber((int)$order['id']);
        $isInstallment = !empty($order['is_installment']);

        $this->view('student/payments/receipt', [
            'title'   => 'Official Payment Receipt',
            'user'    => $user,
            'payment' => [
                'receipt_number'     => $receiptNumber,
                'reviewed_at'        => $order['updated_at'] ?: $order['created_at'],
                'created_at'         => $order['created_at'],
                'payment_date'       => $order['updated_at'] ?: $order['created_at'],
                'item_title'         => $order['item_title'],
                'item_type'          => $order['item_type'],
                'payment_method'     => 'payu',
                'transaction_ref'    => $order['payment_ref'] ?: $order['txnid'],
                'amount'             => (float) ($order['paid_amount'] > 0 ? $order['paid_amount'] : $order['amount']),
                'is_installment'     => $isInstallment ? 1 : 0,
                'installment_number' => (int) ($order['installment_number'] ?? 1),
                'total_installments' => (int) ($order['total_installments'] ?? 1),
                'remaining_amount'   => (float) ($order['remaining_amount'] ?? 0.0),
                'total_fee'          => (float) $order['amount'],
            ],
        ], null);
    }

    /**
     * Initiate payment for an installment milestone.
     * POST /student/installments/{id}/pay
     */
    public function payInstallment(array $params): void
    {
        $user = Auth::require('student');
        $scheduleId = (int) $params['id'];

        $schedule = InstallmentSchedule::find($scheduleId);
        if (!$schedule || (int)$schedule['user_id'] !== (int)$user['id']) {
            flash('error', 'Installment milestone not found.');
            redirect('/student/payments');
        }

        if ($schedule['status'] === 'paid') {
            flash('info', 'This installment is already paid.');
            redirect('/student/payments');
        }

        try {
            $checkout = InstallmentService::generateInstallmentCheckout($scheduleId, $user);

            if (Request::isJson()) {
                Response::success([
                    'action' => $checkout['endpoint'],
                    'params' => $checkout['params'],
                ], 'Redirecting to payment gateway...');
            }

            echo PayU::renderAutoSubmitForm($checkout['params']);
            exit;
        } catch (\Throwable $e) {
            flash('error', 'Unable to initiate installment payment: ' . $e->getMessage());
            redirect('/student/payments');
        }
    }
}

