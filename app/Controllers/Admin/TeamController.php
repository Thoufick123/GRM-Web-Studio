<?php
/**
 * Admin Team Controller
 */

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Models\Team;
use App\Services\ActivityService;

class TeamController extends AdminController
{
    private Team $teamModel;
    private ActivityService $activityService;

    public function __construct()
    {
        parent::__construct();
        $this->teamModel = new Team();
        $this->activityService = new ActivityService();
    }

    public function index(Request $request): void
    {
        $team = $this->teamModel->find([], ['sort' => ['sortOrder' => 1, 'name' => 1]]);
        
        usort($team, function($a, $b) {
            $orderA = (int)($a['sortOrder'] ?? 0);
            $orderB = (int)($b['sortOrder'] ?? 0);
            if ($orderA === $orderB) {
                return strcmp($a['name'] ?? '', $b['name'] ?? '');
            }
            return $orderA <=> $orderB;
        });

        $this->renderAdmin('admin.team.index', [
            'title' => 'Team Members',
            'team' => $team
        ]);
    }

    public function create(Request $request): void
    {
        $settings = (new \App\Models\SiteSettings())->getSettings();
        $about = $settings['about'] ?? [];

        $this->renderAdmin('admin.team.create', [
            'title' => 'Add Team Member',
            'globalTeamGap' => (int)($about['team_image_text_gap'] ?? 35),
            'globalTeamImgHeight' => (int)($about['team_image_max_height'] ?? 250),
        ]);
    }

    public function store(Request $request): void
    {
        $this->checkCsrf();
        $input = $request->allInput();

        $validator = Validator::make($input)->required('name')->required('role');
        if ($validator->fails()) Response::back($validator->allErrors()[0]);

        $data = [
            'name' => $input['name'],
            'role' => $input['role'],
            'bio' => $input['bio'] ?? '',
            'teamRolesDef' => $input['teamRolesDef'] ?? '',
            'teamRolesDef_active' => $input['teamRolesDef_active'] ?? '0',
            'social' => [
                'linkedin' => $input['linkedin'] ?? '',
                'linkedin_active' => $input['linkedin_active'] ?? '0',
                'twitter' => $input['twitter'] ?? '',
                'twitter_active' => $input['twitter_active'] ?? '0',
                'github' => $input['github'] ?? '',
                'github_active' => $input['github_active'] ?? '0',
                'customs' => [],
            ],
            'status' => $input['status'] ?? 'active',
            'sortOrder' => (int)($input['sortOrder'] ?? 0),
            'imageTextGap' => (isset($input['imageTextGap']) && $input['imageTextGap'] !== '') ? max(0, min(120, (int)$input['imageTextGap'])) : null,
            'imageMaxHeight' => (isset($input['imageMaxHeight']) && $input['imageMaxHeight'] !== '') ? max(150, min(350, (int)$input['imageMaxHeight'])) : null,
            'showStars' => isset($input['showStars']) && $input['showStars'] === '1',
            'starRating' => max(1, min(5, (int)($input['starRating'] ?? 5))),
            'cardTheme' => in_array($input['cardTheme'] ?? 'auto', ['auto', 'purple', 'blue', 'orange', 'custom'], true) ? $input['cardTheme'] : 'auto',
            'cardColor' => preg_match('/^#[0-9a-fA-F]{6}$/', $input['cardColor'] ?? '') ? $input['cardColor'] : '#f97316',
            'cardTextTheme' => in_array($input['cardTextTheme'] ?? 'auto', ['auto', 'custom'], true) ? $input['cardTextTheme'] : 'auto',
            'cardTextColor' => preg_match('/^#[0-9a-fA-F]{6}$/', $input['cardTextColor'] ?? '') ? $input['cardTextColor'] : '#0f172a',
        ];

        // Process custom icons array
        $customIcons = $input['customIcons'] ?? [];
        $customUrls = $input['customUrls'] ?? [];
        $customActives = $input['customActives'] ?? [];
        
        if (is_array($customIcons)) {
            foreach ($customIcons as $i => $icon) {
                if (!empty($icon) || !empty($customUrls[$i])) {
                    $data['social']['customs'][] = [
                        'icon' => $icon,
                        'url' => $customUrls[$i] ?? '',
                        'active' => $customActives[$i] ?? '0'
                    ];
                }
            }
        }

        // Handle photo upload
        if (isset($_FILES['photo'])) {
            if ($_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                try {
                    $mediaService = new \App\Services\MediaService();
                    $uploadResult = $mediaService->handleUpload($_FILES['photo'], 'team', [
                        'format' => 'png',
                        'background_removal' => 'cloudinary_ai'
                    ]);
                    if ($uploadResult) {
                        $data['photo'] = [
                            'url' => $uploadResult['url'] ?? '',
                            'publicId' => $uploadResult['public_id'] ?? ''
                        ];
                    } else {
                        Response::back('Cloudinary upload failed. Please check if your CLOUDINARY_API_KEY is set correctly in the .env file.');
                    }
                } catch (\Exception $e) {
                    Response::back('Failed to upload image: ' . $e->getMessage());
                }
            } elseif ($_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
                $uploadErrors = [
                    UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize.',
                    UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE.',
                    UPLOAD_ERR_PARTIAL => 'File was only partially uploaded.',
                    UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder.',
                    UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
                    UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload.',
                ];
                $errorMsg = $uploadErrors[$_FILES['photo']['error']] ?? 'Unknown upload error.';
                Response::back('Image upload failed: ' . $errorMsg);
            }
        }

        $id = $this->teamModel->insert($data);
        $this->activityService->log('create', 'team', $id, "Added team member: {$input['name']}");
        Response::redirect('/admin/team', 'Team member added.');
    }

    public function show(Request $request, array $params): void
    {
        $id = $params['id'] ?? '';
        $member = $this->teamModel->findById($id);

        if (!$member) Response::notFound();

        $this->renderAdmin('admin.team.show', [
            'title' => 'View Team Member',
            'member' => $member
        ]);
    }

    public function edit(Request $request, array $params): void
    {
        $id = $params['id'] ?? '';
        $member = $this->teamModel->findById($id);

        if (!$member) Response::notFound();

        $settings = (new \App\Models\SiteSettings())->getSettings();
        $about = $settings['about'] ?? [];

        $this->renderAdmin('admin.team.edit', [
            'title' => 'Edit Team Member',
            'member' => $member,
            'globalTeamGap' => (int)($about['team_image_text_gap'] ?? 35),
            'globalTeamImgHeight' => (int)($about['team_image_max_height'] ?? 250),
        ]);
    }

    public function update(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        $input = $request->allInput();

        $validator = Validator::make($input)->required('name')->required('role');
        if ($validator->fails()) Response::back($validator->allErrors()[0]);

        $data = [
            'name' => $input['name'],
            'role' => $input['role'],
            'bio' => $input['bio'] ?? '',
            'teamRolesDef' => $input['teamRolesDef'] ?? '',
            'teamRolesDef_active' => $input['teamRolesDef_active'] ?? '0',
            'social' => [
                'linkedin' => $input['linkedin'] ?? '',
                'linkedin_active' => $input['linkedin_active'] ?? '0',
                'twitter' => $input['twitter'] ?? '',
                'twitter_active' => $input['twitter_active'] ?? '0',
                'github' => $input['github'] ?? '',
                'github_active' => $input['github_active'] ?? '0',
                'customs' => [],
            ],
            'status' => $input['status'] ?? 'active',
            'sortOrder' => (int)($input['sortOrder'] ?? 0),
            'imageTextGap' => (isset($input['imageTextGap']) && $input['imageTextGap'] !== '') ? max(0, min(120, (int)$input['imageTextGap'])) : null,
            'imageMaxHeight' => (isset($input['imageMaxHeight']) && $input['imageMaxHeight'] !== '') ? max(150, min(350, (int)$input['imageMaxHeight'])) : null,
            'showStars' => isset($input['showStars']) && $input['showStars'] === '1',
            'starRating' => max(1, min(5, (int)($input['starRating'] ?? 5))),
            'cardTheme' => in_array($input['cardTheme'] ?? 'auto', ['auto', 'purple', 'blue', 'orange', 'custom'], true) ? $input['cardTheme'] : 'auto',
            'cardColor' => preg_match('/^#[0-9a-fA-F]{6}$/', $input['cardColor'] ?? '') ? $input['cardColor'] : '#f97316',
            'cardTextTheme' => in_array($input['cardTextTheme'] ?? 'auto', ['auto', 'custom'], true) ? $input['cardTextTheme'] : 'auto',
            'cardTextColor' => preg_match('/^#[0-9a-fA-F]{6}$/', $input['cardTextColor'] ?? '') ? $input['cardTextColor'] : '#0f172a',
        ];

        // Process custom icons array
        $customIcons = $input['customIcons'] ?? [];
        $customUrls = $input['customUrls'] ?? [];
        $customActives = $input['customActives'] ?? [];
        
        if (is_array($customIcons)) {
            foreach ($customIcons as $i => $icon) {
                if (!empty($icon) || !empty($customUrls[$i])) {
                    $data['social']['customs'][] = [
                        'icon' => $icon,
                        'url' => $customUrls[$i] ?? '',
                        'active' => $customActives[$i] ?? '0'
                    ];
                }
            }
        }

        // Handle photo upload
        if (isset($_FILES['photo'])) {
            if ($_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                try {
                    $mediaService = new \App\Services\MediaService();
                    $uploadResult = $mediaService->handleUpload($_FILES['photo'], 'team', [
                        'format' => 'png',
                        'background_removal' => 'cloudinary_ai'
                    ]);
                    if ($uploadResult) {
                        $data['photo'] = [
                            'url' => $uploadResult['url'] ?? '',
                            'publicId' => $uploadResult['public_id'] ?? ''
                        ];
                    } else {
                        Response::back('Cloudinary upload failed. Please check if your CLOUDINARY_API_KEY is set correctly in the .env file.');
                    }
                } catch (\Exception $e) {
                    Response::back('Failed to upload image: ' . $e->getMessage());
                }
            } elseif ($_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
                $uploadErrors = [
                    UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize.',
                    UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE.',
                    UPLOAD_ERR_PARTIAL => 'File was only partially uploaded.',
                    UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder.',
                    UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
                    UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload.',
                ];
                $errorMsg = $uploadErrors[$_FILES['photo']['error']] ?? 'Unknown upload error.';
                Response::back('Image upload failed: ' . $errorMsg);
            }
        }
        
        if ($request->input('remove_photo') === '1' && !isset($data['photo'])) {
            $member = $this->teamModel->findById($id);
            if ($member && !empty($member['photo']['publicId'])) {
                (new \App\Services\CloudinaryService())->delete($member['photo']['publicId']);
            }
            $data['photo'] = [
                'url' => '',
                'publicId' => ''
            ];
        }

        $this->teamModel->update($id, $data);
        $this->activityService->log('update', 'team', $id, "Updated team member: {$input['name']}");
        Response::redirect('/admin/team', 'Team member updated.');
    }

    public function delete(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        $this->teamModel->delete($id);
        $this->activityService->log('delete', 'team', $id);
        Response::redirect('/admin/team', 'Team member deleted.');
    }

    public function toggleStatus(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        $this->teamModel->toggleStatus($id);
        $this->activityService->log('update', 'team', $id, "Toggled status");

        if ($request->isAjax()) {
            Response::json(['success' => true, 'message' => 'Team member status updated successfully.']);
        }

        Response::back('Team member status updated successfully.', 'success');
    }

    public function updateOrder(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        $order = (int)$request->input('sortOrder', 0);
        
        $this->teamModel->update($id, ['sortOrder' => $order]);
        $this->activityService->log('update', 'team', $id, "Updated sort order to {$order}");
        
        if ($request->isAjax()) {
            Response::json(['success' => true, 'message' => 'Sort order updated successfully.']);
        }
        
        Response::back('Sort order updated successfully.', 'success');
    }
}
