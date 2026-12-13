<?php
$testimonials = require BASE_PATH . '/config/growth-testimonials.php';
$approved = array_filter($testimonials, static fn (array $review): bool =>
    ($review['verified'] ?? false) === true
    && ($review['publication_consent'] ?? false) === true
    && ($review['course_slug'] ?? '') === $courseSlug
);
if ($approved === []) {
    return;
}
?>
<section class="<?= e($sectionClass) ?>" aria-label="Student experiences">
  <h2 class="tcm-h3">Student experiences</h2>
  <?php foreach ($approved as $review): ?>
    <figure>
      <?php if (!empty($review['quote'])): ?><blockquote><?= e($review['quote']) ?></blockquote><?php endif; ?>
      <?php if (preg_match('~^/assets/testimonials/[a-zA-Z0-9_-]+\.mp4$~D', $review['video'] ?? '') === 1
          && preg_match('~^/assets/testimonials/[a-zA-Z0-9_-]+\.vtt$~D', $review['captions'] ?? '') === 1): ?>
        <video controls playsinline preload="none" width="640" style="width:100%;height:auto">
          <source src="<?= e(base_url($review['video'])) ?>" type="video/mp4">
          <track kind="captions" src="<?= e(base_url($review['captions'])) ?>" srclang="en" label="English" default>
        </video>
      <?php endif; ?>
      <figcaption><?= e($review['credit'] ?? 'TCM One learner') ?>
        <?php if (!empty($review['country'])): ?> · <?= e($review['country']) ?><?php endif; ?>
        <?php if (!empty($review['course'])): ?> · <?= e($review['course']) ?><?php endif; ?>
        <?php if (in_array($review['discovery'] ?? '', ['ChatGPT', 'Google'], true)): ?> · Discovered TCM One through <?= e($review['discovery']) ?><?php endif; ?>
      </figcaption>
      <?php if (($review['project_verified'] ?? false) === true
          && filter_var($review['project_url'] ?? '', FILTER_VALIDATE_URL)
          && str_starts_with($review['project_url'], 'https://')): ?>
        <p><a href="<?= e($review['project_url']) ?>">View the completed project</a></p>
      <?php endif; ?>
    </figure>
  <?php endforeach; ?>
</section>
