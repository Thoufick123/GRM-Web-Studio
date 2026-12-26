<?php
/**
 * Admin Category Controller
 */

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Models\Category;
use App\Services\ActivityService;

class CategoryController extends AdminController
{
    private Category $categoryModel;
    private ActivityService $activityService;

    public function __construct()
    {
        parent::__construct();
        $this->categoryModel = new Category();
        $this->activityService = new ActivityService();
    }

    public function index(Request $request): void
    {
        $categories = $this->categoryModel->getAllCategoriesWithCounts();
        $settings = (new \App\Models\SiteSettings())->getSettings();
        $portfolioActive = !isset($settings['portfolio']['is_active']) || $settings['portfolio']['is_active'] === true || $settings['portfolio']['is_active'] === '1' || $settings['portfolio']['is_active'] === 1 || $settings['portfolio']['is_active'] === 'true';

        $this->renderAdmin('admin.categories.index', [
            'title' => 'Project Categories',
            'categories' => $categories,
            'portfolioActive' => $portfolioActive
        ]);
    }

    public function create(Request $request): void
    {
        $this->renderAdmin('admin.categories.create', [
            'title' => 'Add Category'
        ]);
    }

    public function store(Request $request): void
    {
        $this->checkCsrf();
        $input = $request->allInput();

        $validator = Validator::make($input)->required('name')->required('slug')->slug('slug');
        if ($validator->fails()) Response::back($validator->allErrors()[0]);

        if (!$this->categoryModel->isSlugUnique($input['slug'])) {
            Response::back('Slug is already in use.');
        }

        $id = $this->categoryModel->insert([
            'name' => $input['name'],
            'slug' => $input['slug'],
            'description' => $input['description'] ?? '',
            'status' => $input['status'] ?? 'active',
            'sortOrder' => (int)($input['sortOrder'] ?? 0)
        ]);
        
        $this->activityService->log('create', 'category', $id, "Created category: {$input['name']}");
        Response::redirect('/admin/categories', 'Category created.');
    }

    public function edit(Request $request, array $params): void
    {
        $id = $params['id'] ?? '';
        $category = $this->categoryModel->findById($id);

        if (!$category) Response::notFound();

        $this->renderAdmin('admin.categories.edit', [
            'title' => 'Edit Category',
            'category' => $category
        ]);
    }

    public function update(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        $input = $request->allInput();

        $validator = Validator::make($input)->required('name')->required('slug')->slug('slug');
        if ($validator->fails()) Response::back($validator->allErrors()[0]);

        if (!$this->categoryModel->isSlugUnique($input['slug'], $id)) {
            Response::back('Slug is already in use.');
        }

        $this->categoryModel->update($id, [
            'name' => $input['name'],
            'slug' => $input['slug'],
            'description' => $input['description'] ?? '',
            'status' => $input['status'] ?? 'active',
            'sortOrder' => (int)($input['sortOrder'] ?? 0)
        ]);

        $this->activityService->log('update', 'category', $id, "Updated category: {$input['name']}");
        Response::redirect('/admin/categories', 'Category updated.');
    }

    public function delete(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        
        // Prevent deletion if projects use it
        $projectModel = new \App\Models\Project();
        if ($projectModel->count(['categoryId' => $id]) > 0) {
            Response::back('Cannot delete category because it has projects assigned to it.', 'error');
        }

        $this->categoryModel->delete($id);
        $this->activityService->log('delete', 'category', $id);
        Response::redirect('/admin/categories', 'Category deleted.');
    }

    public function toggleStatus(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        $this->categoryModel->toggleStatus($id);
        $this->activityService->log('update', 'category', $id, "Toggled status");

        if ($request->isAjax()) {
            Response::json(['success' => true, 'message' => 'Category status updated successfully.']);
        }

        Response::back('Category status updated successfully.', 'success');
    }

    public function togglePageStatus(Request $request): void
    {
        $this->checkCsrf();
        $settingsModel = new \App\Models\SiteSettings();
        $settings = $settingsModel->getSettings();
        
        $current = !isset($settings['portfolio']['is_active']) || $settings['portfolio']['is_active'] === true || $settings['portfolio']['is_active'] === '1' || $settings['portfolio']['is_active'] === 1 || $settings['portfolio']['is_active'] === 'true';
        
        $input = $request->allInput();
        if (isset($input['is_active'])) {
            $newStatus = $input['is_active'] === '1' || $input['is_active'] === true || $input['is_active'] === 'true';
        } else {
            $newStatus = !$current;
        }

        $portfolioData = $settings['portfolio'] ?? [];
        $portfolioData['is_active'] = $newStatus;
        
        $settingsModel->updateSection('portfolio', $portfolioData);
        $this->activityService->log('update', 'settings', 'portfolio', 'Toggled Works page status to ' . ($newStatus ? 'active' : 'inactive'));

        if ($request->isAjax()) {
            Response::json(['success' => true, 'is_active' => $newStatus, 'message' => 'Works page ' . ($newStatus ? 'activated' : 'deactivated') . ' successfully.']);
        }

        Response::back('Works page status updated successfully.', 'success');
    }
}
