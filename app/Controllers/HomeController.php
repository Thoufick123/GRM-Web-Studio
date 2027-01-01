<?php
/**
 * Home Controller
 */

namespace App\Controllers;

use App\Core\Request;
use App\Models\SiteSettings;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Client;
use App\Services\SeoService;

class HomeController extends Controller
{
    public function index(Request $request): void
    {
        $settings = (new SiteSettings())->getSettings();
        
        $activeCategoriesCount = (new \App\Models\Category())->count(['status' => 'active']);
        $projects = $activeCategoriesCount > 0 ? array_slice((new Project())->getActiveProjects(), 0, 4) : [];
        $services = array_slice((new Service())->getActiveServices(), 0, 6);
        $testimonials = (new Testimonial())->getActiveTestimonials(5);
        $heroClientsActive = !isset($settings['hero_clients']['is_active']) 
            || $settings['hero_clients']['is_active'] === true 
            || $settings['hero_clients']['is_active'] === '1' 
            || $settings['hero_clients']['is_active'] === 1 
            || $settings['hero_clients']['is_active'] === 'true';
        $clients = $heroClientsActive ? (new Client())->getActiveClients() : [];
        
        $seoService = new SeoService();
        $seo = $seoService->generate(['title' => 'Home']); // Will use default title logic

        $this->render('home.index', [
            'settings' => $settings,
            'hero' => $settings['hero'] ?? [],
            'about' => $settings['about'] ?? [],
            'process' => $settings['process'] ?? [],
            'projects' => $projects,
            'services' => $services,
            'testimonials' => $testimonials,
            'clients' => $clients,
            'seo' => $seo,
            'servicesSection' => $settings['services_section'] ?? []
        ]);
    }
}
