<?php
/**
 * Admin Service Controller
 */

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Models\Service;
use App\Models\SiteSettings;
use App\Services\ServiceService;
use App\Services\ActivityService;

class ServiceController extends AdminController
{
    private ServiceService $serviceService;
    private ActivityService $activityService;
    private Service $serviceModel;

    public function __construct()
    {
        parent::__construct();
        $this->serviceService = new ServiceService();
        $this->activityService = new ActivityService();
        $this->serviceModel = new Service();
    }

    public function index(Request $request): void
    {
        $settingsModel = new SiteSettings();
        $settings = $settingsModel->getSettings();
        
        $servicesPageActive = !isset($settings['services_page']['is_active']) 
            || $settings['services_page']['is_active'] === true 
            || $settings['services_page']['is_active'] === '1' 
            || $settings['services_page']['is_active'] === 1 
            || $settings['services_page']['is_active'] === 'true';

        // Fetch ALL services for admin management
        $services = $this->serviceModel->find([], ['sort' => ['sortOrder' => 1, 'title' => 1]]);

        $stats = [
            'total' => count($services),
            'active' => count(array_filter($services, fn($s) => ($s['status'] ?? 'draft') === 'active')),
            'draft' => count(array_filter($services, fn($s) => ($s['status'] ?? 'draft') !== 'active')),
            'featured' => count(array_filter($services, fn($s) => !empty($s['featured']) || !empty($s['isFeatured']))),
        ];

        $this->renderAdmin('admin.services.index', [
            'title' => 'Services Catalog',
            'services' => $services,
            'servicesPageActive' => $servicesPageActive,
            'stats' => $stats
        ]);
    }

    public function create(Request $request): void
    {
        $this->renderAdmin('admin.services.create', [
            'title' => 'Add New Service'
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

        if (!$this->serviceModel->isSlugUnique($input['slug'])) {
            Response::back('Slug is already in use.');
        }

        $data = [
            'title' => $input['title'],
            'slug' => $input['slug'],
            'shortDescription' => $input['shortDescription'] ?? '',
            'description' => $input['description'] ?? '',
            'icon' => $input['icon'] ?? '',
            'status' => $input['status'] ?? 'active',
            'featured' => isset($input['featured']) && ($input['featured'] === '1' || $input['featured'] === true || $input['featured'] === 'on'),
            'sortOrder' => (int)($input['sortOrder'] ?? 0),
            'seo' => [
                'title' => $input['seoTitle'] ?? '',
                'description' => $input['seoDescription'] ?? '',
                'keywords' => $input['seoKeywords'] ?? '',
            ]
        ];

        // Process arrays
        $data['benefits'] = !empty($input['benefits']) ? array_filter(array_map('trim', explode("\n", $input['benefits']))) : [];
        $data['deliverables'] = !empty($input['deliverables']) ? array_filter(array_map('trim', explode("\n", $input['deliverables']))) : [];

        // Handle Image Upload
        if (!empty($_FILES['coverImage']['tmp_name'])) {
            try {
                $mediaService = new \App\Services\MediaService();
                $uploadResult = $mediaService->handleUpload($_FILES['coverImage'], 'services');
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

        $id = $this->serviceService->create($data);
        $this->activityService->log('create', 'service', $id, "Created service: {$data['title']}");

        Response::redirect('/admin/services', 'Service created successfully.');
    }

    public function edit(Request $request, array $params): void
    {
        $id = $params['id'] ?? '';
        $service = $this->serviceModel->findById($id);

        if (!$service) {
            Response::notFound();
        }

        $this->renderAdmin('admin.services.edit', [
            'title' => 'Edit Service',
            'service' => $service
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
        
        if (!$this->serviceModel->isSlugUnique($input['slug'], $id)) {
            Response::back('Slug is already in use.');
        }

        $data = [
            'title' => $input['title'],
            'slug' => $input['slug'],
            'shortDescription' => $input['shortDescription'] ?? '',
            'description' => $input['description'] ?? '',
            'icon' => $input['icon'] ?? '',
            'status' => $input['status'] ?? 'active',
            'featured' => isset($input['featured']) && ($input['featured'] === '1' || $input['featured'] === true || $input['featured'] === 'on'),
            'sortOrder' => (int)($input['sortOrder'] ?? 0),
            'seo' => [
                'title' => $input['seoTitle'] ?? '',
                'description' => $input['seoDescription'] ?? '',
                'keywords' => $input['seoKeywords'] ?? '',
            ]
        ];

        $data['benefits'] = !empty($input['benefits']) ? array_filter(array_map('trim', explode("\n", $input['benefits']))) : [];
        $data['deliverables'] = !empty($input['deliverables']) ? array_filter(array_map('trim', explode("\n", $input['deliverables']))) : [];

        // Handle Image Upload
        if (!empty($_FILES['coverImage']['tmp_name'])) {
            try {
                $mediaService = new \App\Services\MediaService();
                $uploadResult = $mediaService->handleUpload($_FILES['coverImage'], 'services');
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

        $this->serviceService->update($id, $data);
        $this->activityService->log('update', 'service', $id, "Updated service: {$data['title']}");

        Response::redirect('/admin/services', 'Service updated successfully.');
    }

    public function delete(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        
        $this->serviceService->delete($id);
        $this->activityService->log('delete', 'service', $id);

        Response::redirect('/admin/services', 'Service deleted.');
    }
    
    public function toggleStatus(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        
        $this->serviceModel->toggleStatus($id);
        $service = $this->serviceModel->findById($id);
        $newStatus = $service['status'] ?? 'draft';
        
        $this->activityService->log('update', 'service', $id, "Toggled service status to {$newStatus}");

        if ($request->isAjax()) {
            Response::json([
                'success' => true,
                'status' => $newStatus,
                'message' => 'Service status updated to ' . ucfirst($newStatus) . ' successfully.'
            ]);
        }

        Response::back('Service status updated successfully.', 'success');
    }

    public function togglePageStatus(Request $request): void
    {
        $this->checkCsrf();
        $settingsModel = new SiteSettings();
        $settings = $settingsModel->getSettings();
        
        $current = !isset($settings['services_page']['is_active']) 
            || $settings['services_page']['is_active'] === true 
            || $settings['services_page']['is_active'] === '1' 
            || $settings['services_page']['is_active'] === 1 
            || $settings['services_page']['is_active'] === 'true';
        
        $input = $request->allInput();
        if (isset($input['is_active'])) {
            $newStatus = $input['is_active'] === '1' || $input['is_active'] === true || $input['is_active'] === 'true';
        } else {
            $newStatus = !$current;
        }

        $servicesPageData = $settings['services_page'] ?? [];
        $servicesPageData['is_active'] = $newStatus;
        
        $settingsModel->updateSection('services_page', $servicesPageData);
        $this->activityService->log('update', 'settings', 'services_page', 'Toggled Services page status to ' . ($newStatus ? 'active' : 'inactive'));

        if ($request->isAjax()) {
            Response::json([
                'success' => true, 
                'is_active' => $newStatus, 
                'message' => 'Services section ' . ($newStatus ? 'activated' : 'deactivated') . ' successfully.'
            ]);
        }

        Response::back('Services section status updated successfully.', 'success');
    }

    public function updateOrder(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        $order = (int)$request->input('sortOrder', 0);
        $this->serviceModel->update($id, ['sortOrder' => $order]);
        
        if ($request->isAjax()) {
            Response::json(['success' => true, 'message' => 'Sort order updated successfully.']);
        }
        Response::back('Sort order updated successfully.', 'success');
    }
}
