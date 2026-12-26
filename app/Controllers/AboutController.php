<?php
/**
 * About Controller
 */

namespace App\Controllers;

use App\Core\Request;
use App\Models\SiteSettings;
use App\Models\Team;
use App\Services\SeoService;
use App\Models\Page;

class AboutController extends Controller
{
    public function index(Request $request): void
    {
        $settings = (new SiteSettings())->getSettings();
        $team = (new Team())->getActiveMembers();
        
        usort($team, function($a, $b) {
            $orderA = (int)($a['sortOrder'] ?? 0);
            $orderB = (int)($b['sortOrder'] ?? 0);
            if ($orderA === $orderB) {
                return strcmp($a['name'] ?? '', $b['name'] ?? '');
            }
            return $orderA <=> $orderB;
        });
        
        $pageModel = new Page();
        $pageSeo = $pageModel->getPage('about');
        
        $seoService = new SeoService();
        $seo = $seoService->generate($pageSeo['seo'] ?? ['title' => 'About Us']);

        $this->render('about.index', [
            'about' => $settings['about'] ?? [],
            'stats' => $settings['hero']['stats'] ?? [], // Reusing stats
            'team' => $team,
            'seo' => $seo
        ]);
    }
}
