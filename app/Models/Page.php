<?php

namespace App\Models;

class Page extends BaseModel
{
    protected string $collectionName = 'pages';

    /**
     * Get page by slug
     */
    public function getPage(string $slug): ?array
    {
        return $this->findOne(['slug' => $slug]);
    }

    /**
     * Update or create page SEO data
     */
    public function updatePageSeo(string $slug, array $seoData): bool
    {
        $page = $this->getPage($slug);
        if ($page) {
            return $this->update((string)$page['_id'], ['seo' => $seoData]);
        }
        $this->insert(['slug' => $slug, 'seo' => $seoData]);
        return true;
    }

    public static function defaults(): array
    {
        return [
            'slug' => '',
            'seo' => [
                'title' => '',
                'description' => '',
                'keywords' => '',
                'ogTitle' => '',
                'ogDescription' => '',
                'ogImage' => '',
                'canonical' => '',
            ],
        ];
    }
}
