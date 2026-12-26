<?php

namespace App\Models;

class Project extends BaseModel
{
    protected string $collectionName = 'projects';

    /**
     * Get featured projects for homepage
     */
    public function getFeatured(int $limit = 4): array
    {
        return $this->find(
            ['status' => 'active', 'featured' => true],
            ['sort' => ['sortOrder' => 1, 'createdAt' => -1], 'limit' => $limit]
        );
    }

    /**
     * Get projects by category
     */
    public function getByCategory(string $categoryId): array
    {
        return $this->findActive(['categoryId' => $categoryId], ['sort' => ['sortOrder' => 1, 'createdAt' => -1]]);
    }

    /**
     * Get all active projects with optional category filter
     */
    public function getActiveProjects(?string $categoryId = null): array
    {
        $filters = ['status' => 'active'];
        if ($categoryId) {
            $filters['categoryId'] = $categoryId;
        }
        return $this->find($filters, ['sort' => ['sortOrder' => 1, 'createdAt' => -1]]);
    }

    /**
     * Get related projects (same category, excluding current)
     */
    public function getRelated(string $categoryId, string $excludeId, int $limit = 3): array
    {
        return $this->find(
            [
                'status' => 'active',
                'categoryId' => $categoryId,
                '_id' => ['$ne' => new \MongoDB\BSON\ObjectId($excludeId)],
            ],
            ['limit' => $limit, 'sort' => ['createdAt' => -1]]
        );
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
            'categoryId' => '',
            'clientName' => '',
            'industry' => '',
            'services' => [],
            'coverImage' => [
                'url' => '',
                'publicId' => '',
                'alt' => '',
            ],
            'gallery' => [],
            'results' => [],
            'projectUrl' => '',
            'featured' => false,
            'sortOrder' => 0,
            'status' => 'active',
            'seo' => [
                'title' => '',
                'description' => '',
                'keywords' => '',
                'ogImage' => '',
            ],
        ];
    }
}
