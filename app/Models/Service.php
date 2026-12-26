<?php

namespace App\Models;

class Service extends BaseModel
{
    protected string $collectionName = 'services';

    /**
     * Get featured services for homepage
     */
    public function getFeatured(int $limit = 6): array
    {
        return $this->find(
            ['status' => 'active', 'featured' => true],
            ['sort' => ['sortOrder' => 1, 'createdAt' => -1], 'limit' => $limit]
        );
    }

    /**
     * Get all active services sorted by order
     */
    public function getActiveServices(): array
    {
        return $this->findActive([], ['sort' => ['sortOrder' => 1, 'createdAt' => -1]]);
    }

    /**
     * Default document structure
     */
    public static function defaults(): array
    {
        return [
            'title' => '',
            'slug' => '',
            'shortDescription' => '',
            'description' => '',
            'icon' => '',
            'image' => [
                'url' => '',
                'publicId' => '',
                'alt' => '',
            ],
            'benefits' => [],
            'deliverables' => [],
            'process' => [],
            'featured' => false,
            'sortOrder' => 0,
            'status' => 'active',
            'seo' => [
                'title' => '',
                'description' => '',
                'keywords' => '',
            ],
        ];
    }
}
