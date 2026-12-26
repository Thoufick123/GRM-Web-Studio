<?php
/**
 * SEO Service
 * Generates dynamic SEO meta tags
 */

namespace App\Services;

use App\Core\App;
use App\Models\SiteSettings;

class SeoService
{
    private SiteSettings $settingsModel;

    public function __construct()
    {
        $this->settingsModel = new SiteSettings();
    }

    /**
     * Generate SEO meta array for a specific page/content
     */
    public function generate(array $pageSeo = []): array
    {
        $siteSettings = $this->settingsModel->getSettings();
        $defaultSeo = $siteSettings['seo'] ?? [];
        
        $title = !empty($pageSeo['title']) 
            ? $pageSeo['title'] . ($defaultSeo['titleSuffix'] ?? '')
            : ($defaultSeo['defaultTitle'] ?? 'Business Portfolio');
            
        $description = $pageSeo['description'] ?? $defaultSeo['defaultDescription'] ?? '';
        $keywords = $pageSeo['keywords'] ?? $defaultSeo['defaultKeywords'] ?? '';
        
        $ogImage = !empty($pageSeo['ogImage']) 
            ? $pageSeo['ogImage'] 
            : ($defaultSeo['ogImage']['url'] ?? App::url('assets/images/og-default.jpg'));
            
        $currentUrl = App::url($_SERVER['REQUEST_URI'] ?? '/');

        return [
            'title' => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
            'description' => htmlspecialchars($description, ENT_QUOTES, 'UTF-8'),
            'keywords' => htmlspecialchars($keywords, ENT_QUOTES, 'UTF-8'),
            'canonical' => $currentUrl,
            'og' => [
                'title' => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
                'description' => htmlspecialchars($description, ENT_QUOTES, 'UTF-8'),
                'image' => $ogImage,
                'url' => $currentUrl,
                'type' => 'website',
                'site_name' => htmlspecialchars($siteSettings['company']['name'] ?? '', ENT_QUOTES, 'UTF-8')
            ],
            'twitter' => [
                'card' => 'summary_large_image',
                'title' => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
                'description' => htmlspecialchars($description, ENT_QUOTES, 'UTF-8'),
                'image' => $ogImage
            ],
            'analytics' => $defaultSeo['googleAnalytics'] ?? ''
        ];
    }
}
