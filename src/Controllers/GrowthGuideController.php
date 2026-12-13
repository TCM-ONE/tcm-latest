<?php
declare(strict_types=1);

namespace TCM\Controllers;

use TCM\Core\Controller;
use TCM\Core\GrowthGuideCatalog;
use TCM\Core\Request;

final class GrowthGuideController extends Controller
{
    public function show(): void
    {
        $path = Request::path();
        $guides = GrowthGuideCatalog::all();
        $guide = $guides[$path];
        $appUrl = rtrim((string) config('app.url', 'https://thecodemunk.in'), '/');

        $this->view('public/growth/guide', [
            'appUrl' => $appUrl,
            'canonical' => $appUrl . $path,
            'guide' => $guide,
            'guides' => $guides,
        ], null);
    }
}
