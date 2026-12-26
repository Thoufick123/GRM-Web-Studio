<?php
/**
 * Service Controller
 */

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Services\ServiceService;
use App\Services\SeoService;
use App\Models\Page;

class ServiceController extends Controller
{
    private ServiceService $serviceService;
    
    public function __construct()
    {
        $this->serviceService = new ServiceService();
    }

    public function index(Request $request): void
    {
        $settings = (new \App\Models\SiteSettings())->getSettings();
        $servicesPageActive = !isset($settings['services_page']['is_active']) 
            || $settings['services_page']['is_active'] === true 
            || $settings['services_page']['is_active'] === '1' 
            || $settings['services_page']['is_active'] === 1 
            || $settings['services_page']['is_active'] === 'true';

        if (!$servicesPageActive) {
            Response::redirect('/', 'Services section is currently inactive.');
        }

        $services = $this->serviceService->getActiveServices();
        
        $pageModel = new Page();
        $pageSeo = $pageModel->getPage('services');
        $seo = (new SeoService())->generate($pageSeo['seo'] ?? ['title' => 'Our Services']);

        $this->render('services.index', [
            'services' => $services,
            'seo' => $seo
        ]);
    }

    public function show(Request $request, array $params): void
    {
        $slug = $params['slug'] ?? '';
        $service = $this->serviceService->getBySlug($slug);

        if (!$service) {
            Response::notFound();
        }

        $seo = (new SeoService())->generate([
            'title' => $service['seo']['title'] ?: $service['title'],
            'description' => $service['seo']['description'] ?: $service['shortDescription'],
            'keywords' => $service['seo']['keywords'] ?? '',
        ]);

        $this->render('services.show', [
            'service' => $service,
            'seo' => $seo
        ]);
    }
}
