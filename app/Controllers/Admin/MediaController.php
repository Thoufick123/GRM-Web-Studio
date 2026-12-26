<?php
/**
 * Admin Media Controller
 */

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Services\MediaService;
use App\Services\ActivityService;

class MediaController extends AdminController
{
    private MediaService $mediaService;
    private ActivityService $activityService;

    public function __construct()
    {
        parent::__construct();
        $this->mediaService = new MediaService();
        $this->activityService = new ActivityService();
    }

    public function index(Request $request): void
    {
        $media = $this->mediaService->getRecent(50);
        
        $this->renderAdmin('admin.media.index', [
            'title' => 'Media Library',
            'media' => $media
        ]);
    }

    /**
     * Handle API upload from Dropzone/File input
     */
    public function upload(Request $request): void
    {
        // CSRF handled differently for API/AJAX if needed
        if (!$request->isPost()) {
            Response::json(['error' => 'Method not allowed'], 405);
        }
        
        // This endpoint requires admin auth
        if (!\App\Core\Auth::check()) {
            Response::json(['error' => 'Unauthorized'], 401);
        }

        $file = $request->file('file');
        if (!$file) {
            Response::json(['error' => 'No file uploaded'], 400);
        }

        $folder = $request->input('folder', 'portfolio');
        $result = $this->mediaService->handleUpload($file, $folder);

        if ($result) {
            $this->activityService->log('upload', 'media', $result['id'], 'Uploaded file to media library');
            Response::json($result, 200);
        } else {
            Response::json(['error' => 'Upload failed. Check file type and size (max 10MB).'], 500);
        }
    }

    public function delete(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        
        if ($this->mediaService->deleteMedia($id)) {
            $this->activityService->log('delete', 'media', $id);
            Response::back('Media deleted successfully.', 'success');
        } else {
            Response::back('Failed to delete media. It might be in use or not exist.', 'error');
        }
    }
}
