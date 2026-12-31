<?php
/**
 * Admin Settings Controller
 */

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Models\SiteSettings;
use App\Services\ActivityService;

class SettingsController extends AdminController
{
    private SiteSettings $settingsModel;
    private ActivityService $activityService;

    public function __construct()
    {
        parent::__construct();
        $this->settingsModel = new SiteSettings();
        $this->activityService = new ActivityService();
    }

    public function general(Request $request): void
    {
        $settings = $this->settingsModel->getSettings();
        
        $this->renderAdmin('admin.settings.general', [
            'title' => 'General Settings',
            'company' => $settings['company'] ?? [],
            'contact' => $settings['contact'] ?? [],
            'footer' => $settings['footer'] ?? []
        ]);
    }

    public function updateGeneral(Request $request): void
    {
        $this->checkCsrf();
        $input = $request->allInput();
        
        $validator = \App\Core\Validator::make($input)
            ->required('company_name', 'Company Name');
            
        if (!empty($input['contact_email'])) {
            $validator->email('contact_email', 'Contact Email');
        }

        if ($validator->fails()) {
            Response::back($validator->allErrors()[0]);
        }
        
        // Structure the data to match the settings document
        $data = [
            'company' => [
                'name' => $input['company_name'] ?? '',
                'tagline' => $input['company_tagline'] ?? '',
                'description' => $input['company_description'] ?? '',
                // In a real scenario, we'd handle logo uploads here or via media library
            ],
            'contact' => [
                'email' => $input['contact_email'] ?? '',
                'phone' => $input['contact_phone'] ?? '',
                'address' => $input['contact_address'] ?? '',
                'city' => $input['contact_city'] ?? '',
                'country' => $input['contact_country'] ?? '',
                'mapEmbed' => $input['contact_mapEmbed'] ?? '',
            ],
            'footer' => [
                'text' => $input['footer_text'] ?? '',
                'showNewsletter' => isset($input['footer_showNewsletter']) && $input['footer_showNewsletter'] === '1',
            ]
        ];

        // Fetch existing to preserve non-updated nested items like logos and quick_links_active
        $existing = $this->settingsModel->getSettings();
        $data['footer'] = array_merge($existing['footer'] ?? [], $data['footer']);
        $data['company']['logo'] = $existing['company']['logo'] ?? [];
        $data['company']['logoWhite'] = $existing['company']['logoWhite'] ?? [];
        $data['company']['favicon'] = $existing['company']['favicon'] ?? [];
        
        if (!empty($input['logo_json'])) {
            $logo = json_decode($input['logo_json'], true);
            if ($logo) {
                $data['company']['logo'] = ['url' => $logo['url'], 'publicId' => $logo['public_id']];
            }
        }

        // Handle direct file upload for logo
        if (isset($_FILES['company_logo']) && $_FILES['company_logo']['error'] === UPLOAD_ERR_OK) {
            try {
                $mediaService = new \App\Services\MediaService();
                $uploadResult = $mediaService->handleUpload($_FILES['company_logo'], 'settings');
                if ($uploadResult) {
                    $data['company']['logo'] = [
                        'url' => $uploadResult['url'] ?? '',
                        'publicId' => $uploadResult['public_id'] ?? ''
                    ];
                }
            } catch (\Exception $e) {
                Response::back('Failed to upload logo: ' . $e->getMessage());
            }
        }

        $this->settingsModel->updateSettings($data);
        $this->activityService->log('update', 'settings', 'general', 'Updated general settings');

        Response::back('Settings updated successfully.', 'success');
    }

    public function seo(Request $request): void
    {
        $settings = $this->settingsModel->getSettings();
        
        $this->renderAdmin('admin.settings.seo', [
            'title' => 'SEO Settings',
            'seo' => $settings['seo'] ?? []
        ]);
    }

    public function updateSeo(Request $request): void
    {
        $this->checkCsrf();
        $input = $request->allInput();
        
        $seoData = [
            'defaultTitle' => $input['defaultTitle'] ?? '',
            'titleSuffix' => $input['titleSuffix'] ?? '',
            'defaultDescription' => $input['defaultDescription'] ?? '',
            'defaultKeywords' => $input['defaultKeywords'] ?? '',
            'googleAnalytics' => $input['googleAnalytics'] ?? '',
        ];

        $this->settingsModel->updateSection('seo', $seoData);
        $this->activityService->log('update', 'settings', 'seo', 'Updated SEO settings');

        Response::back('SEO settings updated.', 'success');
    }

    public function home(Request $request): void
    {
        $settings = $this->settingsModel->getSettings();
        
        $this->renderAdmin('admin.settings.home', [
            'title' => 'Success Story Settings',
            'home' => $settings['home'] ?? []
        ]);
    }

    public function updateHome(Request $request): void
    {
        $this->checkCsrf();
        $input = $request->allInput();
        
        $homeData = [];
        if (!empty($input['home_stats_json'])) {
            $stats = json_decode($input['home_stats_json'], true);
            if (is_array($stats)) {
                $homeData['stats'] = $stats;
            }
        }

        $this->settingsModel->updateSection('home', $homeData);
        $this->activityService->log('update', 'settings', 'home', 'Updated success story settings');

        if ($request->isAjax()) {
            Response::json(['success' => true, 'message' => 'Success Story settings updated.']);
        }

        Response::back('Success Story settings updated.', 'success');
    }

    public function hero(Request $request): void
    {
        $settings = $this->settingsModel->getSettings();
        
        $this->renderAdmin('admin.settings.hero', [
            'title' => 'Hero Settings',
            'hero' => $settings['hero'] ?? []
        ]);
    }

    public function updateHero(Request $request): void
    {
        $this->checkCsrf();
        $input = $request->allInput();
        
        $existing = $this->settingsModel->getSettings();
        
        $heroData = [
            'hero_layout' => $input['hero_layout'] ?? 'normal',
            'eyebrow' => $input['eyebrow'] ?? '',
            'headline' => $input['headline'] ?? '',
            'subheadline' => $input['subheadline'] ?? '',
            'ctaPrimary' => ['text' => $input['ctaPrimaryText'] ?? '', 'url' => $input['ctaPrimaryUrl'] ?? ''],
            'ctaSecondary' => ['text' => $input['ctaSecondaryText'] ?? '', 'url' => $input['ctaSecondaryUrl'] ?? ''],
        ];

        $mediaService = new \App\Services\MediaService();
        $uploadErrors = [];

        // Parse Slider Data
        if (!empty($input['slider_json'])) {
            $sliderData = json_decode($input['slider_json'], true);
            if (is_array($sliderData)) {
                foreach ($sliderData as $index => &$slide) {
                    $fileKey = 'slider_image_' . $index;
                    if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] !== UPLOAD_ERR_NO_FILE) {
                        if ($_FILES[$fileKey]['error'] === UPLOAD_ERR_OK) {
                            try {
                                $uploadResult = $mediaService->handleUpload($_FILES[$fileKey], 'hero');
                                if ($uploadResult && !empty($uploadResult['url'])) {
                                    $slide['image_url'] = $uploadResult['url'];
                                    $slide['public_id'] = $uploadResult['public_id'] ?? '';
                                } else {
                                    $uploadErrors[] = "Slide " . ($index + 1) . " image upload failed (check Cloudinary configuration).";
                                }
                            } catch (\Exception $e) {
                                $uploadErrors[] = "Slide " . ($index + 1) . " image upload error: " . $e->getMessage();
                            }
                        } else {
                            $uploadErrors[] = "Slide " . ($index + 1) . " file upload error code: " . $_FILES[$fileKey]['error'];
                        }
                    }
                }
                unset($slide);
                $heroData['slider_data'] = $sliderData;
            }
        } else {
            $heroData['slider_data'] = $existing['hero']['slider_data'] ?? [];
        }
        
        // Parse Mixed Data
        if (!empty($input['mixed_json'])) {
            $mixedData = json_decode($input['mixed_json'], true);
            if (is_array($mixedData)) {
                if (isset($_FILES['mixed_image']) && $_FILES['mixed_image']['error'] !== UPLOAD_ERR_NO_FILE) {
                    if ($_FILES['mixed_image']['error'] === UPLOAD_ERR_OK) {
                        try {
                            $uploadResult = $mediaService->handleUpload($_FILES['mixed_image'], 'hero');
                            if ($uploadResult && !empty($uploadResult['url'])) {
                                $mixedData['image_url'] = $uploadResult['url'];
                                $mixedData['public_id'] = $uploadResult['public_id'] ?? '';
                            } else {
                                $uploadErrors[] = "Mixed hero image upload failed (check Cloudinary configuration).";
                            }
                        } catch (\Exception $e) {
                            $uploadErrors[] = "Mixed hero image upload error: " . $e->getMessage();
                        }
                    } else {
                        $uploadErrors[] = "Mixed hero file upload error code: " . $_FILES['mixed_image']['error'];
                    }
                }
                $heroData['mixed_data'] = $mixedData;
            }
        } else {
            $heroData['mixed_data'] = $existing['hero']['mixed_data'] ?? ['headline' => '', 'subheadline' => '', 'image_url' => ''];
        }

        $heroData['image'] = $existing['hero']['image'] ?? [];
        if (!empty($input['image_json'])) {
            $img = json_decode($input['image_json'], true);
            if ($img) {
                $heroData['image'] = ['url' => $img['url'] ?? '', 'publicId' => $img['public_id'] ?? ''];
            }
        }

        // Stats
        $stats = [];
        if (isset($input['statLabels']) && is_array($input['statLabels'])) {
            foreach ($input['statLabels'] as $index => $label) {
                if (!empty($label)) {
                    $stats[] = [
                        'label' => $label,
                        'value' => $input['statValues'][$index] ?? ''
                    ];
                }
            }
        }
        $heroData['stats'] = $stats;

        $this->settingsModel->updateSection('hero', $heroData);
        $this->activityService->log('update', 'settings', 'hero', 'Updated hero settings');

        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => empty($uploadErrors),
                'message' => empty($uploadErrors) ? 'Hero settings saved.' : implode(' ', $uploadErrors),
                'upload_errors' => $uploadErrors,
                'slider_data' => $heroData['slider_data'] ?? [],
                'mixed_data' => $heroData['mixed_data'] ?? []
            ]);
            exit;
        }

        if (!empty($uploadErrors)) {
            Response::back('Saved, but image upload failed: ' . implode(' ', $uploadErrors), 'error');
        }

        Response::back('Hero settings updated.', 'success');
    }

    public function social(Request $request): void
    {
        $settings = $this->settingsModel->getSettings();
        
        $this->renderAdmin('admin.settings.social', [
            'title' => 'Social Links',
            'social' => $settings['social'] ?? []
        ]);
    }

    public function updateSocial(Request $request): void
    {
        $this->checkCsrf();
        $input = $request->allInput();
        
        $socialData = [
            'facebook' => $input['facebook'] ?? '',
            'facebook_active' => isset($input['facebook_active']) && $input['facebook_active'] === '1',
            'twitter' => $input['twitter'] ?? '',
            'twitter_active' => isset($input['twitter_active']) && $input['twitter_active'] === '1',
            'instagram' => $input['instagram'] ?? '',
            'instagram_active' => isset($input['instagram_active']) && $input['instagram_active'] === '1',
            'linkedin' => $input['linkedin'] ?? '',
            'linkedin_active' => isset($input['linkedin_active']) && $input['linkedin_active'] === '1',
            'youtube' => $input['youtube'] ?? '',
            'youtube_active' => isset($input['youtube_active']) && $input['youtube_active'] === '1',
            'github' => $input['github'] ?? '',
            'github_active' => isset($input['github_active']) && $input['github_active'] === '1',
            'dribbble' => $input['dribbble'] ?? '',
            'dribbble_active' => isset($input['dribbble_active']) && $input['dribbble_active'] === '1',
            'behance' => $input['behance'] ?? '',
            'behance_active' => isset($input['behance_active']) && $input['behance_active'] === '1',
        ];

        $this->settingsModel->updateSection('social', $socialData);
        $this->activityService->log('update', 'settings', 'social', 'Updated social settings');

        Response::back('Social settings updated.', 'success');
    }
    public function about(Request $request): void
    {
        $settings = $this->settingsModel->getSettings();
        
        $this->renderAdmin('admin.settings.about', [
            'title' => 'About Page Settings',
            'about' => $settings['about'] ?? []
        ]);
    }

    public function updateAbout(Request $request): void
    {
        $this->checkCsrf();
        $input = $request->allInput();
        $existing = $this->settingsModel->getSettings();
        
        $aboutData = [
            'general_active' => isset($input['general_active']) && $input['general_active'] === '1',
            'story_active' => isset($input['story_active']) && $input['story_active'] === '1',
            'mission_active' => isset($input['mission_active']) && $input['mission_active'] === '1',
            'vision_active' => isset($input['vision_active']) && $input['vision_active'] === '1',
            'about_image_active' => isset($input['about_image_active']) && $input['about_image_active'] === '1',
            'values_active' => isset($input['values_active']) && $input['values_active'] === '1',
            'why_active' => isset($input['why_active']) && $input['why_active'] === '1',
            'founder_active' => isset($input['founder_active']) && $input['founder_active'] === '1',
            'story' => $input['story'] ?? '',
            'mission' => $input['mission'] ?? '',
            'vision' => $input['vision'] ?? '',
            'team_image_text_gap' => max(0, min(120, (int)($input['team_image_text_gap'] ?? 35))),
            'team_image_max_height' => max(150, min(350, (int)($input['team_image_max_height'] ?? 250))),
            'values' => [],
            'whyChooseUs' => [],
            'image' => $existing['about']['image'] ?? ['url' => '', 'publicId' => ''],
            'founder' => [
                'eyebrow' => $input['founder_eyebrow'] ?? '',
                'eyebrow_active' => isset($input['founder_eyebrow_active']) && $input['founder_eyebrow_active'] === '1',
                'title' => $input['founder_title'] ?? '',
                'highlight' => $input['founder_highlight'] ?? '',
                'title_active' => isset($input['founder_title_active']) && $input['founder_title_active'] === '1',
                'image_active' => isset($input['founder_image_active']) && $input['founder_image_active'] === '1',
                'image' => $existing['about']['founder']['image'] ?? ['url' => '', 'publicId' => ''],
                'name' => $input['founder_name'] ?? '',
                'role' => $input['founder_role'] ?? '',
                'name_active' => isset($input['founder_name_active']) && $input['founder_name_active'] === '1',
                'description' => $input['founder_description'] ?? '',
                'description_active' => isset($input['founder_description_active']) && $input['founder_description_active'] === '1',
                'quote' => $input['founder_quote'] ?? '',
                'quote_active' => isset($input['founder_quote_active']) && $input['founder_quote_active'] === '1',
                'cta_text' => $input['founder_cta_text'] ?? '',
                'cta_active' => isset($input['founder_cta_active']) && $input['founder_cta_active'] === '1',
                'btn_text' => $input['founder_btn_text'] ?? '',
                'btn_url' => $input['founder_btn_url'] ?? '',
                'btn_active' => isset($input['founder_btn_active']) && $input['founder_btn_active'] === '1',
            ]
        ];

        if (isset($_FILES['about_image_file']) && $_FILES['about_image_file']['error'] === UPLOAD_ERR_OK) {
            try {
                $mediaService = new \App\Services\MediaService();
                $uploadResult = $mediaService->handleUpload($_FILES['about_image_file'], 'about');
                if ($uploadResult) {
                    $aboutData['image'] = [
                        'url' => $uploadResult['url'] ?? '',
                        'publicId' => $uploadResult['public_id'] ?? ''
                    ];
                } else {
                    \App\Core\Session::flash('error', 'About image upload failed. Settings saved without the new image.');
                }
            } catch (\Exception $e) {
                \App\Core\Logger::error('About image upload exception', ['error' => $e->getMessage()]);
                \App\Core\Session::flash('error', 'Image upload error: ' . $e->getMessage());
            }
        }

        if (isset($_FILES['founder_image_file']) && $_FILES['founder_image_file']['error'] === UPLOAD_ERR_OK) {
            try {
                if (!isset($mediaService)) {
                    $mediaService = new \App\Services\MediaService();
                }
                $uploadResult = $mediaService->handleUpload($_FILES['founder_image_file'], 'about');
                if ($uploadResult) {
                    $aboutData['founder']['image'] = [
                        'url' => $uploadResult['url'] ?? '',
                        'publicId' => $uploadResult['public_id'] ?? ''
                    ];
                } else {
                    \App\Core\Session::flash('error', 'Founder image upload failed. Settings saved without the new image.');
                }
            } catch (\Exception $e) {
                \App\Core\Logger::error('Founder image upload exception', ['error' => $e->getMessage()]);
                \App\Core\Session::flash('error', 'Founder image upload error: ' . $e->getMessage());
            }
        }

        if (isset($input['valueTitles']) && is_array($input['valueTitles'])) {
            foreach ($input['valueTitles'] as $index => $title) {
                if (!empty($title)) {
                    $aboutData['values'][] = [
                        'title' => $title,
                        'description' => $input['valueDescriptions'][$index] ?? ''
                    ];
                }
            }
        }
        
        if (isset($input['whyTitles']) && is_array($input['whyTitles'])) {
            foreach ($input['whyTitles'] as $index => $title) {
                if (!empty($title)) {
                    $aboutData['whyChooseUs'][] = [
                        'title' => $title,
                        'description' => $input['whyDescriptions'][$index] ?? ''
                    ];
                }
            }
        }

        $this->settingsModel->updateSection('about', $aboutData);
        $this->activityService->log('update', 'settings', 'about', 'Updated about page settings');

        Response::back('About page settings updated.', 'success');
    }

    public function pricing(Request $request): void
    {
        $settings = $this->settingsModel->getSettings();
        
        $this->renderAdmin('admin.settings.pricing', [
            'title' => 'Pricing Settings',
            'pricing' => $settings['pricing'] ?? []
        ]);
    }

    public function updatePricing(Request $request): void
    {
        $this->checkCsrf();
        $input = $request->allInput();
        
        if (!empty($input['pricing_json'])) {
            $pricingData = json_decode($input['pricing_json'], true);
            if (is_array($pricingData)) {
                $this->settingsModel->updateSection('pricing', $pricingData);
                $this->activityService->log('update', 'settings', 'pricing', 'Updated pricing settings');
            }
        }

        if ($request->isAjax()) {
            Response::json([
                'success' => true,
                'message' => 'Pricing settings updated.',
                'csrfToken' => \App\Core\Csrf::token()
            ]);
        }

        Response::back('Pricing settings updated.', 'success');
    }

    public function footer(Request $request): void
    {
        $settings = $this->settingsModel->getSettings();
        
        $this->renderAdmin('admin.settings.footer', [
            'title' => 'Footer Settings',
            'footer' => $settings['footer'] ?? [],
            'footer_links' => $settings['footer_links'] ?? []
        ]);
    }

    public function updateFooter(Request $request): void
    {
        $this->checkCsrf();
        $input = $request->allInput();
        $existing = $this->settingsModel->getSettings();
        
        $footerData = $existing['footer'] ?? [];
        $footerData['quick_links_active'] = isset($input['quick_links_active']) && ($input['quick_links_active'] === '1' || $input['quick_links_active'] === true || $input['quick_links_active'] === 'true');

        $this->settingsModel->updateSection('footer', $footerData);

        if (isset($input['footer_json'])) {
            $footerDataLinks = json_decode($input['footer_json'], true);
            if (is_array($footerDataLinks)) {
                foreach ($footerDataLinks as &$link) {
                    $link['is_active'] = !isset($link['is_active']) || $link['is_active'] === true || $link['is_active'] === '1' || $link['is_active'] === 1 || $link['is_active'] === 'true';
                }
                $this->settingsModel->updateSection('footer_links', $footerDataLinks);
                $this->activityService->log('update', 'settings', 'footer', 'Updated footer links settings');
            }
        }

        if ($request->isAjax()) {
            Response::json(['success' => true, 'message' => 'Footer settings updated successfully.']);
        }

        Response::back('Footer settings updated successfully.', 'success');
    }

    public function services(Request $request): void
    {
        $settings = $this->settingsModel->getSettings();
        $this->renderAdmin('admin.settings.services', [
            'title' => 'Services Section Settings',
            'servicesSettings' => $settings['services_section'] ?? []
        ]);
    }

    public function updateServices(Request $request): void
    {
        $this->checkCsrf();
        $input = $request->allInput();

        $trustItems = [];
        if (!empty($input['trust_icon']) && is_array($input['trust_icon'])) {
            foreach ($input['trust_icon'] as $i => $icon) {
                if (!empty($input['trust_title'][$i])) {
                    $trustItems[] = [
                        'icon'  => $icon,
                        'title' => $input['trust_title'][$i],
                        'desc'  => $input['trust_desc'][$i] ?? ''
                    ];
                }
            }
        }

        $data = [
            'is_active'        => isset($input['is_active']) && $input['is_active'] === '1' ? '1' : '0',
            'section_title'    => $input['section_title'] ?? 'What we build for modern businesses.',
            'section_eyebrow'  => $input['section_eyebrow'] ?? 'OUR SERVICES',
            'section_subtitle' => $input['section_subtitle'] ?? 'We deliver end-to-end digital solutions that help your brand grow, scale and lead in the digital world.',
            'trust_items'      => $trustItems
        ];

        $this->settingsModel->updateSection('services_section', $data);
        $this->activityService->log('update', 'settings', 'services_section', 'Updated services section settings');

        Response::back('Services section settings updated.', 'success');
    }

    public function security(Request $request): void
    {
        $adminId = \App\Core\Auth::id();
        $adminModel = new \App\Models\Admin();
        $admin = $adminModel->findById($adminId);

        if (!$admin) {
            Response::redirect('/admin');
        }

        $totp = $admin; // shallow copy for template
        $qrCodeUri = '';
        
        // Generate a new secret if not set or user wants to reset
        $currentSecret = $admin['two_fa_secret'] ?? '';
        if (empty($currentSecret) || isset($_GET['reset_2fa'])) {
            $currentSecret = \App\Services\TotpService::generateSecret();
            $adminModel->update($adminId, ['two_fa_secret' => $currentSecret, 'two_fa_enabled' => false]);
            $totp['two_fa_secret'] = $currentSecret;
            $totp['two_fa_enabled'] = false;
        }

        $qrCodeUri = \App\Services\TotpService::getQrUri($currentSecret, $admin['email'], 'GRM Admin');
        // We'll use a simple Google Chart API to render the QR code since we don't have a library
        $qrCodeUrl = 'https://chart.googleapis.com/chart?chs=200x200&chld=M|0&cht=qr&chl=' . urlencode($qrCodeUri);

        $this->renderAdmin('admin.settings.security', [
            'title' => 'Security Settings',
            'admin' => $totp,
            'qrCodeUrl' => $qrCodeUrl,
            'secret' => $currentSecret
        ]);
    }

    public function updateSecurity(Request $request): void
    {
        $this->checkCsrf();
        $input = $request->allInput();
        
        $adminId = \App\Core\Auth::id();
        $adminModel = new \App\Models\Admin();
        $admin = $adminModel->findById($adminId);

        if (isset($input['enable_2fa'])) {
            $code = $input['totp_code'] ?? '';
            $secret = $admin['two_fa_secret'] ?? '';
            
            if (\App\Services\TotpService::verify($secret, $code)) {
                $adminModel->update($adminId, ['two_fa_enabled' => true]);
                $this->activityService->log('update', 'security', '2fa', 'Enabled Two-Factor Authentication');
                Response::back('Two-Factor Authentication has been successfully enabled.', 'success');
            } else {
                Response::back('Invalid verification code. Please try again.');
            }
        } elseif (isset($input['disable_2fa'])) {
            $adminModel->update($adminId, ['two_fa_enabled' => false]);
            $this->activityService->log('update', 'security', '2fa', 'Disabled Two-Factor Authentication');
            Response::back('Two-Factor Authentication disabled.', 'success');
        } elseif (isset($input['change_password'])) {
            $validator = \App\Core\Validator::make($input)
                ->required('current_password')
                ->required('new_password')
                ->minLength('new_password', 8)
                ->required('confirm_password');

            if ($validator->fails()) {
                Response::back($validator->allErrors()[0]);
            }

            if (!password_verify($input['current_password'], $admin['password'])) {
                Response::back('Current password is incorrect.');
            }

            if ($input['new_password'] !== $input['confirm_password']) {
                Response::back('New passwords do not match.');
            }

            $adminModel->changePassword($adminId, $input['new_password']);
            $this->activityService->log('update', 'security', 'password', 'Changed password');
            Response::back('Password updated successfully.', 'success');
        }
        
        Response::redirect('/admin/settings/security');
    }
}
