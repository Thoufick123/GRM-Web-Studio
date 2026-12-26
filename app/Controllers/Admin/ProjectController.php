<?php
/**
 * Admin Project Controller
 */

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Services\ProjectService;
use App\Models\Category;
use App\Services\ActivityService;

class ProjectController extends AdminController
{
    private ProjectService $projectService;
    private ActivityService $activityService;
    private Category $categoryModel;

    public function __construct()
    {
        parent::__construct();
        $this->projectService = new ProjectService();
        $this->activityService = new ActivityService();
        $this->categoryModel = new Category();
    }

    public function index(Request $request): void
    {
        $page = (int)$request->query('page', 1);
        $search = $request->query('q');
        $status = $request->query('status');
        $categoryId = $request->query('category');

        $filters = [];
        if ($search) {
            $filters['title'] = ['$regex' => preg_quote($search, '/'), '$options' => 'i'];
        }
        if ($status) {
            $filters['status'] = $status;
        }
        if ($categoryId) {
            $filters['categoryId'] = $categoryId;
        }

        $projects = $this->projectService->getPaginatedWithCategory($filters, $page, 10);
        $categories = $this->categoryModel->find([], ['sort' => ['name' => 1]]);

        $projectModel = new \App\Models\Project();
        $stats = [
            'total' => $projectModel->count(),
            'active' => $projectModel->count(['status' => 'active']),
            'draft' => $projectModel->count(['status' => 'draft']),
            'categories' => count($categories)
        ];

        $this->renderAdmin('admin.projects.index', [
            'title' => 'Projects & Portfolio',
            'projects' => $projects,
            'categories' => $categories,
            'search' => $search,
            'status' => $status,
            'selectedCategory' => $categoryId,
            'stats' => $stats
        ]);
    }

    public function create(Request $request): void
    {
        $categories = $this->categoryModel->getActiveCategories();
        
        $this->renderAdmin('admin.projects.create', [
            'title' => 'Add New Project',
            'categories' => $categories
        ]);
    }

    public function store(Request $request): void
    {
        $this->checkCsrf();
        $input = $request->allInput();

        $validator = Validator::make($input)
            ->required('title')
            ->required('slug')
            ->slug('slug');

        if ($validator->fails()) {
            Response::back($validator->allErrors()[0]);
        }

        // Check unique slug
        $projectModel = new \App\Models\Project();
        if (!$projectModel->isSlugUnique($input['slug'])) {
            Response::back('Slug is already in use.');
        }

        // Format data
        $data = [
            'title' => $input['title'],
            'slug' => $input['slug'],
            'shortDescription' => $input['shortDescription'] ?? '',
            'description' => $input['description'] ?? '',
            'categoryId' => $input['categoryId'] ?? '',
            'clientName' => $input['clientName'] ?? '',
            'industry' => $input['industry'] ?? '',
            'projectUrl' => $input['projectUrl'] ?? '',
            'status' => $input['status'] ?? 'draft',
            'featured' => isset($input['featured']) && $input['featured'] === '1',
            'seo' => [
                'title' => $input['seoTitle'] ?? '',
                'description' => $input['seoDescription'] ?? '',
                'keywords' => $input['seoKeywords'] ?? '',
            ]
        ];

        // Process services array
        if (!empty($input['services']) && is_string($input['services'])) {
            $data['services'] = array_map('trim', explode(',', $input['services']));
        }

        // Handle cover image upload
        if (isset($_FILES['coverImage']) && $_FILES['coverImage']['error'] === UPLOAD_ERR_OK) {
            try {
                $mediaService = new \App\Services\MediaService();
                $uploadResult = $mediaService->handleUpload($_FILES['coverImage'], 'projects');
                if ($uploadResult) {
                    $data['coverImage'] = [
                        'url' => $uploadResult['url'] ?? '',
                        'publicId' => $uploadResult['public_id'] ?? '',
                        'alt' => $input['title']
                    ];
                }
            } catch (\Exception $e) {
                Response::back('Failed to upload image: ' . $e->getMessage());
            }
        }

        $id = $this->projectService->create($data);
        $this->activityService->log('create', 'project', $id, "Created project: {$data['title']}");

        Response::redirect('/admin/projects', 'Project created successfully.');
    }

    public function show(Request $request, array $params): void
    {
        $id = $params['id'] ?? '';
        $project = (new \App\Models\Project())->findById($id);

        if (!$project) {
            Response::notFound();
        }

        $this->renderAdmin('admin.projects.show', [
            'title' => 'View Project',
            'project' => $project
        ]);
    }

    public function edit(Request $request, array $params): void
    {
        $id = $params['id'] ?? '';
        $project = (new \App\Models\Project())->findById($id);

        if (!$project) {
            Response::notFound();
        }

        $categories = $this->categoryModel->getActiveCategories();

        $this->renderAdmin('admin.projects.edit', [
            'title' => 'Edit Project',
            'project' => $project,
            'categories' => $categories
        ]);
    }

    public function update(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        $input = $request->allInput();

        $validator = Validator::make($input)
            ->required('title')
            ->required('slug')
            ->slug('slug');

        if ($validator->fails()) {
            Response::back($validator->allErrors()[0]);
        }
        
        $projectModel = new \App\Models\Project();
        if (!$projectModel->isSlugUnique($input['slug'], $id)) {
            Response::back('Slug is already in use.');
        }

        $data = [
            'title' => $input['title'],
            'slug' => $input['slug'],
            'shortDescription' => $input['shortDescription'] ?? '',
            'description' => $input['description'] ?? '',
            'categoryId' => $input['categoryId'] ?? '',
            'clientName' => $input['clientName'] ?? '',
            'industry' => $input['industry'] ?? '',
            'projectUrl' => $input['projectUrl'] ?? '',
            'status' => $input['status'] ?? 'draft',
            'featured' => isset($input['featured']) && $input['featured'] === '1',
            'seo' => [
                'title' => $input['seoTitle'] ?? '',
                'description' => $input['seoDescription'] ?? '',
                'keywords' => $input['seoKeywords'] ?? '',
            ]
        ];

        if (!empty($input['services']) && is_string($input['services'])) {
            $data['services'] = array_map('trim', explode(',', $input['services']));
        }

        // Handle cover image upload
        if (isset($_FILES['coverImage']) && $_FILES['coverImage']['error'] === UPLOAD_ERR_OK) {
            try {
                $cloudinaryService = new \App\Services\CloudinaryService();
                // Optionally delete old image here if desired, but we can just overwrite or leave it for now
                $uploadResult = $cloudinaryService->upload($_FILES['coverImage'], 'projects');
                if ($uploadResult) {
                    $data['coverImage'] = [
                        'url' => $uploadResult['secure_url'] ?? '',
                        'publicId' => $uploadResult['public_id'] ?? '',
                        'alt' => $input['title']
                    ];
                }
            } catch (\Exception $e) {
                Response::back('Failed to upload image: ' . $e->getMessage());
            }
        }

        $this->projectService->update($id, $data);
        $this->activityService->log('update', 'project', $id, "Updated project: {$data['title']}");

        Response::redirect('/admin/projects', 'Project updated successfully.');
    }

    public function delete(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        
        $this->projectService->delete($id);
        $this->activityService->log('delete', 'project', $id);

        Response::redirect('/admin/projects', 'Project deleted.');
    }

    public function toggleStatus(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        
        $project = (new \App\Models\Project())->findById($id);
        if (!$project) {
            Response::notFound();
        }

        $newStatus = ($project['status'] ?? 'draft') === 'active' ? 'draft' : 'active';
        $this->projectService->update($id, ['status' => $newStatus]);
        $this->activityService->log('update', 'project', $id, "Changed project status to {$newStatus}");

        if ($request->isAjax()) {
            Response::json([
                'success' => true,
                'status' => $newStatus,
                'message' => "Project status changed to {$newStatus} successfully."
            ]);
        }

        Response::redirect('/admin/projects', "Project status changed to {$newStatus}.");
    }
}
