<?php
/**
 * Route Definitions
 * Maps URLs to controller actions
 */

use App\Core\Router;

return function (Router $router) {

    // ==========================================
    // PUBLIC ROUTES
    // ==========================================

    // Home
    $router->get('/', ['App\Controllers\HomeController', 'index']);

    // About
    $router->get('/about', ['App\Controllers\AboutController', 'index']);

    // Services
    $router->get('/services', ['App\Controllers\ServiceController', 'index']);
    $router->get('/services/{slug}', ['App\Controllers\ServiceController', 'show']);

    // Portfolio / Projects
    $router->get('/projects', ['App\Controllers\ProjectController', 'index']);
    $router->get('/projects/{slug}', ['App\Controllers\ProjectController', 'show']);

    // Contact
    $router->get('/contact', ['App\Controllers\ContactController', 'index']);

    // Sitemap
    $router->get('/sitemap.xml', ['App\Controllers\SitemapController', 'index']);

    // ==========================================
    // API ROUTES
    // ==========================================

    $router->post('/api/contact', ['App\Controllers\ContactController', 'submit']);
    $router->post('/api/media-upload', ['App\Controllers\Admin\MediaController', 'upload']);

    // ==========================================
    // ADMIN ROUTES
    // ==========================================

    // Auth
    $router->get('/admin/login', ['App\Controllers\Admin\AuthController', 'loginForm']);
    $router->post('/admin/login', ['App\Controllers\Admin\AuthController', 'login']);
    $router->get('/admin/logout', ['App\Controllers\Admin\AuthController', 'logout']);
    $router->post('/admin/logout', ['App\Controllers\Admin\AuthController', 'logout']);

    // Dashboard
    $router->get('/admin', ['App\Controllers\Admin\DashboardController', 'index']);
    $router->get('/admin/dashboard', ['App\Controllers\Admin\DashboardController', 'index']);

    // Admin Projects
    $router->get('/admin/projects', ['App\Controllers\Admin\ProjectController', 'index']);
    $router->get('/admin/projects/create', ['App\Controllers\Admin\ProjectController', 'create']);
    $router->post('/admin/projects/store', ['App\Controllers\Admin\ProjectController', 'store']);
    $router->get('/admin/projects/view/{id}', ['App\Controllers\Admin\ProjectController', 'show']);
    $router->get('/admin/projects/edit/{id}', ['App\Controllers\Admin\ProjectController', 'edit']);
    $router->post('/admin/projects/update/{id}', ['App\Controllers\Admin\ProjectController', 'update']);
    $router->post('/admin/projects/delete/{id}', ['App\Controllers\Admin\ProjectController', 'delete']);
    $router->post('/admin/projects/toggle/{id}', ['App\Controllers\Admin\ProjectController', 'toggleStatus']);

    // Admin Services
    $router->get('/admin/services', ['App\Controllers\Admin\ServiceController', 'index']);
    $router->get('/admin/services/create', ['App\Controllers\Admin\ServiceController', 'create']);
    $router->post('/admin/services/store', ['App\Controllers\Admin\ServiceController', 'store']);
    $router->get('/admin/services/edit/{id}', ['App\Controllers\Admin\ServiceController', 'edit']);
    $router->post('/admin/services/update/{id}', ['App\Controllers\Admin\ServiceController', 'update']);
    $router->post('/admin/services/delete/{id}', ['App\Controllers\Admin\ServiceController', 'delete']);
    $router->post('/admin/services/toggle/{id}', ['App\Controllers\Admin\ServiceController', 'toggleStatus']);
    $router->post('/admin/services/toggle-page', ['App\Controllers\Admin\ServiceController', 'togglePageStatus']);
    $router->post('/admin/services/order/{id}', ['App\Controllers\Admin\ServiceController', 'updateOrder']);

    // Admin Categories
    $router->get('/admin/categories', ['App\Controllers\Admin\CategoryController', 'index']);
    $router->get('/admin/categories/create', ['App\Controllers\Admin\CategoryController', 'create']);
    $router->post('/admin/categories/store', ['App\Controllers\Admin\CategoryController', 'store']);
    $router->get('/admin/categories/edit/{id}', ['App\Controllers\Admin\CategoryController', 'edit']);
    $router->post('/admin/categories/update/{id}', ['App\Controllers\Admin\CategoryController', 'update']);
    $router->post('/admin/categories/delete/{id}', ['App\Controllers\Admin\CategoryController', 'delete']);
    $router->post('/admin/categories/toggle/{id}', ['App\Controllers\Admin\CategoryController', 'toggleStatus']);
    $router->post('/admin/categories/toggle-page', ['App\Controllers\Admin\CategoryController', 'togglePageStatus']);

    // Admin Testimonials
    $router->get('/admin/testimonials', ['App\Controllers\Admin\TestimonialController', 'index']);
    $router->get('/admin/testimonials/create', ['App\Controllers\Admin\TestimonialController', 'create']);
    $router->post('/admin/testimonials/store', ['App\Controllers\Admin\TestimonialController', 'store']);
    $router->get('/admin/testimonials/view/{id}', ['App\Controllers\Admin\TestimonialController', 'show']);
    $router->get('/admin/testimonials/edit/{id}', ['App\Controllers\Admin\TestimonialController', 'edit']);
    $router->post('/admin/testimonials/update/{id}', ['App\Controllers\Admin\TestimonialController', 'update']);
    $router->post('/admin/testimonials/delete/{id}', ['App\Controllers\Admin\TestimonialController', 'delete']);
    $router->post('/admin/testimonials/toggle/{id}', ['App\Controllers\Admin\TestimonialController', 'toggleStatus']);

    // Admin Clients
    $router->get('/admin/clients', ['App\Controllers\Admin\ClientController', 'index']);
    $router->get('/admin/clients/create', ['App\Controllers\Admin\ClientController', 'create']);
    $router->post('/admin/clients/store', ['App\Controllers\Admin\ClientController', 'store']);
    $router->get('/admin/clients/edit/{id}', ['App\Controllers\Admin\ClientController', 'edit']);
    $router->post('/admin/clients/update/{id}', ['App\Controllers\Admin\ClientController', 'update']);
    $router->post('/admin/clients/delete/{id}', ['App\Controllers\Admin\ClientController', 'delete']);
    $router->post('/admin/clients/toggle/{id}', ['App\Controllers\Admin\ClientController', 'toggleStatus']);
    $router->post('/admin/clients/toggle-section', ['App\Controllers\Admin\ClientController', 'toggleSection']);
    $router->post('/admin/clients/order/{id}', ['App\Controllers\Admin\ClientController', 'updateOrder']);

    // Admin Team
    $router->get('/admin/team', ['App\Controllers\Admin\TeamController', 'index']);
    $router->get('/admin/team/create', ['App\Controllers\Admin\TeamController', 'create']);
    $router->post('/admin/team/store', ['App\Controllers\Admin\TeamController', 'store']);
    $router->get('/admin/team/view/{id}', ['App\Controllers\Admin\TeamController', 'show']);
    $router->get('/admin/team/edit/{id}', ['App\Controllers\Admin\TeamController', 'edit']);
    $router->post('/admin/team/update/{id}', ['App\Controllers\Admin\TeamController', 'update']);
    $router->post('/admin/team/delete/{id}', ['App\Controllers\Admin\TeamController', 'delete']);
    $router->post('/admin/team/toggle/{id}', ['App\Controllers\Admin\TeamController', 'toggleStatus']);
    $router->post('/admin/team/order/{id}', ['App\Controllers\Admin\TeamController', 'updateOrder']);

    // Admin Inquiries
    $router->get('/admin/inquiries', ['App\Controllers\Admin\InquiryController', 'index']);
    $router->get('/admin/inquiries/view/{id}', ['App\Controllers\Admin\InquiryController', 'show']);
    $router->post('/admin/inquiries/status/{id}', ['App\Controllers\Admin\InquiryController', 'updateStatus']);
    $router->post('/admin/inquiries/reply/{id}', ['App\Controllers\Admin\InquiryController', 'reply']);
    $router->post('/admin/inquiries/delete/{id}', ['App\Controllers\Admin\InquiryController', 'delete']);

    // Admin Media Library
    $router->get('/admin/media', ['App\Controllers\Admin\MediaController', 'index']);
    $router->post('/admin/media/delete/{id}', ['App\Controllers\Admin\MediaController', 'delete']);

    // Admin Settings
    $router->get('/admin/settings', ['App\Controllers\Admin\SettingsController', 'general']);
    $router->get('/admin/settings/general', ['App\Controllers\Admin\SettingsController', 'general']);
    $router->post('/admin/settings/general', ['App\Controllers\Admin\SettingsController', 'updateGeneral']);
    $router->get('/admin/settings/seo', ['App\Controllers\Admin\SettingsController', 'seo']);
    $router->post('/admin/settings/seo', ['App\Controllers\Admin\SettingsController', 'updateSeo']);
    $router->get('/admin/settings/home', ['App\Controllers\Admin\SettingsController', 'home']);
    $router->post('/admin/settings/home', ['App\Controllers\Admin\SettingsController', 'updateHome']);
    
    $router->get('/admin/settings/hero', ['App\Controllers\Admin\SettingsController', 'hero']);
    $router->post('/admin/settings/hero', ['App\Controllers\Admin\SettingsController', 'updateHero']);
    $router->get('/admin/settings/social', ['App\Controllers\Admin\SettingsController', 'social']);
    $router->post('/admin/settings/social', ['App\Controllers\Admin\SettingsController', 'updateSocial']);
      $router->get('/admin/settings/about', ['App\Controllers\Admin\SettingsController', 'about']);
    $router->post('/admin/settings/about', ['App\Controllers\Admin\SettingsController', 'updateAbout']);
    $router->get('/admin/settings/pricing', ['App\Controllers\Admin\SettingsController', 'pricing']);
    $router->post('/admin/settings/pricing', ['App\Controllers\Admin\SettingsController', 'updatePricing']);
    $router->get('/admin/settings/footer', ['App\Controllers\Admin\SettingsController', 'footer']);
    $router->post('/admin/settings/footer', ['App\Controllers\Admin\SettingsController', 'updateFooter']);
    $router->get('/admin/settings/services', ['App\Controllers\Admin\SettingsController', 'services']);
    $router->post('/admin/settings/services', ['App\Controllers\Admin\SettingsController', 'updateServices']);
    $router->get('/admin/settings/security', ['App\Controllers\Admin\SettingsController', 'security']);
    $router->post('/admin/settings/security', ['App\Controllers\Admin\SettingsController', 'updateSecurity']);

    // Admin Activity Log
    $router->get('/admin/activity', ['App\Controllers\Admin\ActivityController', 'index']);
};
