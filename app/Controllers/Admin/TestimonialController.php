<?php
/**
 * Admin Testimonial Controller
 */

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Models\Testimonial;
use App\Services\ActivityService;

class TestimonialController extends AdminController
{
    private Testimonial $testimonialModel;
    private ActivityService $activityService;

    public function __construct()
    {
        parent::__construct();
        $this->testimonialModel = new Testimonial();
        $this->activityService = new ActivityService();
    }

    public function index(Request $request): void
    {
        $testimonials = $this->testimonialModel->find([], ['sort' => ['sortOrder' => 1, 'createdAt' => -1]]);

        $this->renderAdmin('admin.testimonials.index', [
            'title' => 'Client Ratings',
            'testimonials' => $testimonials
        ]);
    }

    public function create(Request $request): void
    {
        $this->renderAdmin('admin.testimonials.create', [
            'title' => 'Add Client Rating'
        ]);
    }

    public function store(Request $request): void
    {
        $this->checkCsrf();
        $input = $request->allInput();

        $validator = Validator::make($input)->required('name')->required('quote');
        if ($validator->fails()) Response::back($validator->allErrors()[0]);

        $data = [
            'name' => $input['name'],
            'role' => $input['role'] ?? '',
            'company' => $input['company'] ?? '',
            'quote' => $input['quote'],
            'rating' => (int)($input['rating'] ?? 5),
            'status' => $input['status'] ?? 'active',
            'sortOrder' => (int)($input['sortOrder'] ?? 0)
        ];

        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            try {
                $mediaService = new \App\Services\MediaService();
                $uploadResult = $mediaService->handleUpload($_FILES['avatar'], 'testimonials');
                if ($uploadResult) {
                    $data['avatar'] = [
                        'url' => $uploadResult['url'] ?? '',
                        'publicId' => $uploadResult['public_id'] ?? ''
                    ];
                }
            } catch (\Exception $e) {
                // Ignore upload errors to allow form submission to succeed
            }
        }

        $id = $this->testimonialModel->insert($data);
        $this->activityService->log('create', 'testimonial', $id, "Created testimonial: {$input['name']}");
        Response::redirect('/admin/testimonials', 'Client rating added.');
    }

    public function show(Request $request, array $params): void
    {
        $id = $params['id'] ?? '';
        $testimonial = $this->testimonialModel->findById($id);

        if (!$testimonial) {
            Response::notFound();
        }

        $this->renderAdmin('admin.testimonials.show', [
            'title' => 'View Client Rating',
            'testimonial' => $testimonial
        ]);
    }

    public function edit(Request $request, array $params): void
    {
        $id = $params['id'] ?? '';
        $testimonial = $this->testimonialModel->findById($id);

        if (!$testimonial) Response::notFound();

        $this->renderAdmin('admin.testimonials.edit', [
            'title' => 'Edit Client Rating',
            'testimonial' => $testimonial
        ]);
    }

    public function update(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        $input = $request->allInput();

        $validator = Validator::make($input)->required('name')->required('quote');
        if ($validator->fails()) Response::back($validator->allErrors()[0]);

        $data = [
            'name' => $input['name'],
            'role' => $input['role'] ?? '',
            'company' => $input['company'] ?? '',
            'quote' => $input['quote'],
            'rating' => (int)($input['rating'] ?? 5),
            'status' => $input['status'] ?? 'active',
            'sortOrder' => (int)($input['sortOrder'] ?? 0)
        ];

        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            try {
                $mediaService = new \App\Services\MediaService();
                $uploadResult = $mediaService->handleUpload($_FILES['avatar'], 'testimonials');
                if ($uploadResult) {
                    $data['avatar'] = [
                        'url' => $uploadResult['url'] ?? '',
                        'publicId' => $uploadResult['public_id'] ?? ''
                    ];
                }
            } catch (\Exception $e) {
                // Ignore upload errors to allow form submission to succeed
            }
        }

        $this->testimonialModel->update($id, $data);
        $this->activityService->log('update', 'testimonial', $id, "Updated testimonial: {$input['name']}");
        Response::redirect('/admin/testimonials', 'Client rating updated.');
    }

    public function delete(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        $this->testimonialModel->delete($id);
        $this->activityService->log('delete', 'testimonial', $id);
        Response::redirect('/admin/testimonials', 'Client rating deleted.');
    }
    
    public function toggleStatus(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        $this->testimonialModel->toggleStatus($id);
        $this->activityService->log('update', 'testimonial', $id, "Toggled status");
        Response::back('Client rating status updated successfully.', 'success');
    }
}
