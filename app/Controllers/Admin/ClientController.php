<?php
/**
 * Admin Hero Banner Clients Controller
 */

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Models\Client;
use App\Models\SiteSettings;
use App\Services\ActivityService;

class ClientController extends AdminController
{
    private Client $clientModel;
    private ActivityService $activityService;

    public function __construct()
    {
        parent::__construct();
        $this->clientModel = new Client();
        $this->activityService = new ActivityService();
    }

    public function index(Request $request): void
    {
        $settingsModel = new SiteSettings();
        $settings = $settingsModel->getSettings();
        
        $heroClientsActive = !isset($settings['hero_clients']['is_active']) 
            || $settings['hero_clients']['is_active'] === true 
            || $settings['hero_clients']['is_active'] === '1' 
            || $settings['hero_clients']['is_active'] === 1 
            || $settings['hero_clients']['is_active'] === 'true';

        $clients = $this->clientModel->find([], ['sort' => ['sortOrder' => 1, 'name' => 1]]);
        
        $this->renderAdmin('admin.clients.index', [
            'title' => 'Hero Banner Clients',
            'clients' => $clients,
            'heroClientsActive' => $heroClientsActive
        ]);
    }

    public function create(Request $request): void
    {
        $this->renderAdmin('admin.clients.create', [
            'title' => 'Add Hero Banner Client'
        ]);
    }

    public function store(Request $request): void
    {
        $this->checkCsrf();
        $input = $request->allInput();

        $validator = Validator::make($input)->required('name');
        if ($validator->fails()) Response::back($validator->allErrors()[0]);

        $url = $input['url'] ?? $input['website'] ?? '';

        $data = [
            'name' => $input['name'],
            'url' => $url,
            'website' => $url,
            'status' => $input['status'] ?? 'active',
            'sortOrder' => (int)($input['sortOrder'] ?? 0)
        ];

        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            try {
                $mediaService = new \App\Services\MediaService();
                $uploadResult = $mediaService->handleUpload($_FILES['logo'], 'clients');
                if ($uploadResult) {
                    $data['logo'] = [
                        'url' => $uploadResult['url'] ?? '',
                        'publicId' => $uploadResult['public_id'] ?? ''
                    ];
                }
            } catch (\Exception $e) {
                // Ignore upload errors to allow form submission to succeed
            }
        }

        $id = $this->clientModel->insert($data);
        $this->activityService->log('create', 'client', $id, "Added client: {$input['name']}");
        Response::redirect('/admin/clients', 'Client added successfully.');
    }

    public function edit(Request $request, array $params): void
    {
        $id = $params['id'] ?? '';
        $client = $this->clientModel->findById($id);

        if (!$client) Response::notFound();

        $this->renderAdmin('admin.clients.edit', [
            'title' => 'Edit Hero Banner Client',
            'client' => $client
        ]);
    }

    public function update(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        $input = $request->allInput();

        $validator = Validator::make($input)->required('name');
        if ($validator->fails()) Response::back($validator->allErrors()[0]);

        $url = $input['url'] ?? $input['website'] ?? '';

        $data = [
            'name' => $input['name'],
            'url' => $url,
            'website' => $url,
            'status' => $input['status'] ?? 'active',
            'sortOrder' => (int)($input['sortOrder'] ?? 0)
        ];

        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            try {
                $mediaService = new \App\Services\MediaService();
                $uploadResult = $mediaService->handleUpload($_FILES['logo'], 'clients');
                if ($uploadResult) {
                    $data['logo'] = [
                        'url' => $uploadResult['url'] ?? '',
                        'publicId' => $uploadResult['public_id'] ?? ''
                    ];
                }
            } catch (\Exception $e) {
                // Ignore upload errors to allow form submission to succeed
            }
        }

        $this->clientModel->update($id, $data);
        $this->activityService->log('update', 'client', $id, "Updated client: {$input['name']}");
        Response::redirect('/admin/clients', 'Client updated successfully.');
    }

    public function delete(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        $this->clientModel->delete($id);
        $this->activityService->log('delete', 'client', $id);
        Response::redirect('/admin/clients', 'Client deleted successfully.');
    }

    public function toggleStatus(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        $this->clientModel->toggleStatus($id);
        $client = $this->clientModel->findById($id);
        $newStatus = $client['status'] ?? 'active';
        $this->activityService->log('update', 'client', $id, "Toggled status to {$newStatus}");

        if ($request->isAjax()) {
            Response::json([
                'success' => true,
                'status' => $newStatus,
                'message' => 'Client status updated to ' . ucfirst($newStatus) . ' successfully.'
            ]);
        }

        Response::back('Client status updated successfully.', 'success');
    }

    public function toggleSection(Request $request): void
    {
        $this->checkCsrf();
        $settingsModel = new SiteSettings();
        $settings = $settingsModel->getSettings();
        
        $current = !isset($settings['hero_clients']['is_active']) 
            || $settings['hero_clients']['is_active'] === true 
            || $settings['hero_clients']['is_active'] === '1' 
            || $settings['hero_clients']['is_active'] === 1 
            || $settings['hero_clients']['is_active'] === 'true';
        
        $input = $request->allInput();
        if (isset($input['is_active'])) {
            $newStatus = $input['is_active'] === '1' || $input['is_active'] === true || $input['is_active'] === 'true';
        } else {
            $newStatus = !$current;
        }

        $heroClientsData = $settings['hero_clients'] ?? [];
        $heroClientsData['is_active'] = $newStatus;
        
        $settingsModel->updateSection('hero_clients', $heroClientsData);
        $this->activityService->log('update', 'settings', 'hero_clients', 'Toggled Hero Banner Clients section status to ' . ($newStatus ? 'active' : 'inactive'));

        if ($request->isAjax()) {
            Response::json([
                'success' => true, 
                'is_active' => $newStatus, 
                'message' => 'Hero Banner Clients section ' . ($newStatus ? 'activated' : 'deactivated') . ' successfully.'
            ]);
        }

        Response::back('Hero Banner Clients section status updated successfully.', 'success');
    }

    public function updateOrder(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        $order = (int)$request->input('sortOrder', 0);
        $this->clientModel->update($id, ['sortOrder' => $order]);
        
        if ($request->isAjax()) {
            Response::json(['success' => true, 'message' => 'Sort order updated successfully.']);
        }
        Response::back('Sort order updated successfully.', 'success');
    }
}
