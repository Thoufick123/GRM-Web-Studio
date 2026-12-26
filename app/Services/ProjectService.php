<?php
/**
 * Project Service
 * Business logic for projects
 */

namespace App\Services;

use App\Models\Project;
use App\Models\Category;

class ProjectService
{
    private Project $projectModel;
    private Category $categoryModel;

    public function __construct()
    {
        $this->projectModel = new Project();
        $this->categoryModel = new Category();
    }

    /**
     * Get paginated projects with their category details
     */
    public function getPaginatedWithCategory(array $filters = [], int $page = 1, int $perPage = 10): array
    {
        $result = $this->projectModel->paginate($filters, $page, $perPage);
        
        // Eager load categories (simple approach since we are not using an ORM with relations)
        $categoryIds = array_unique(array_filter(array_column($result['items'], 'categoryId')));
        
        $categories = [];
        if (!empty($categoryIds)) {
            $catDocs = $this->categoryModel->find([
                '_id' => ['$in' => array_map(fn($id) => new \MongoDB\BSON\ObjectId($id), array_values($categoryIds))]
            ]);
            foreach ($catDocs as $cat) {
                $categories[(string)$cat['_id']] = $cat;
            }
        }
        
        // Map category data into projects
        foreach ($result['items'] as &$project) {
            $catId = $project['categoryId'] ?? null;
            $project['category'] = $catId && isset($categories[$catId]) ? $categories[$catId] : null;
        }

        return $result;
    }

    /**
     * Get a project by slug, including category
     */
    public function getBySlug(string $slug): ?array
    {
        $project = $this->projectModel->findBySlug($slug);
        if (!$project) return null;

        if (!empty($project['categoryId'])) {
            $project['category'] = $this->categoryModel->findById($project['categoryId']);
        }

        return $project;
    }

    /**
     * Create a new project
     */
    public function create(array $data): string
    {
        // Business rules could be added here
        return $this->projectModel->insert($data);
    }

    /**
     * Update an existing project
     */
    public function update(string $id, array $data): bool
    {
        return $this->projectModel->update($id, $data);
    }
    
    /**
     * Delete a project
     */
    public function delete(string $id): bool
    {
        return $this->projectModel->delete($id);
    }
}
