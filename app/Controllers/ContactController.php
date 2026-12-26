<?php
/**
 * Contact Controller
 */

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Core\Csrf;
use App\Services\ContactService;
use App\Services\SeoService;
use App\Models\SiteSettings;
use App\Models\Page;

class ContactController extends Controller
{
    private ContactService $contactService;

    public function __construct()
    {
        $this->contactService = new ContactService();
    }

    /**
     * Show contact page
     */
    public function index(Request $request): void
    {
        $settings = (new SiteSettings())->getSettings();
        
        $pageModel = new Page();
        $pageSeo = $pageModel->getPage('contact');
        $seo = (new SeoService())->generate($pageSeo['seo'] ?? ['title' => 'Contact Us']);

        $this->render('contact.index', [
            'contact' => $settings['contact'] ?? [],
            'social' => $settings['social'] ?? [],
            'seo' => $seo
        ]);
    }

    /**
     * Handle form submission (API Endpoint)
     */
    public function submit(Request $request): void
    {
        if (!$request->isPost()) {
            Response::json(['error' => 'Method not allowed'], 405);
        }

        // Only enforce CSRF if it's sent in the headers/body (useful for AJAX)
        if (!Csrf::validate()) {
             Response::json(['error' => 'Invalid security token'], 403);
        }

        $input = $request->allInput();

        $validator = Validator::make($input)
            ->required('name')
            ->required('email')
            ->email('email')
            ->required('phone')
            ->numeric('phone')
            ->minLength('phone', 10)
            ->maxLength('phone', 10)
            ->required('company')
            ->required('message')
            ->minLength('message', 10);

        if ($validator->fails()) {
            Response::json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $result = $this->contactService->submit($input, $request->ip());

        if ($result['success']) {
            Response::json($result, 200);
        } else {
            Response::json($result, 429); // Rate limited or other error
        }
    }
}
