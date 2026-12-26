<?php

namespace App\Models;

class Category extends BaseModel
{
    protected string $collectionName = 'project_categories';

    /**
     * Get all active categories
     */
    public function getActiveCategories(): array
    {
        return $this->findActive([], ['sort' => ['sortOrder' => 1, 'name' => 1]]);
    }

    /**
     * Get categories with project counts (active only, for frontend)
     */
    public function getCategoriesWithCounts(): array
    {
        $categories = $this->getActiveCategories();
        $projectModel = new Project();

        foreach ($categories as &$cat) {
            $catId = (string)$cat['_id'];
            $cat['projectCount'] = $projectModel->count(['categoryId' => $catId, 'status' => 'active']);
        }

        return $categories;
    }

    /**
     * Get all categories with project counts (both active and inactive, for admin)
     */
    public function getAllCategoriesWithCounts(): array
    {
        $categories = $this->find([], ['sort' => ['sortOrder' => 1, 'name' => 1]]);
        $projectModel = new Project();

        foreach ($categories as &$cat) {
            $catId = (string)$cat['_id'];
            $cat['projectCount'] = $projectModel->count(['categoryId' => $catId]);
        }

        return $categories;
    }

    public static function defaults(): array
    {
        return [
            'name' => '',
            'slug' => '',
            'description' => '',
            'sortOrder' => 0,
            'status' => 'active',
        ];
    }
}
