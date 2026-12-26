<?php
/**
 * Admin Dashboard Controller
 */

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Models\Project;
use App\Models\Service;
use App\Models\Inquiry;
use App\Models\Testimonial;
use App\Models\Client;
use App\Models\Team;
use App\Models\Category;
use App\Models\ActivityLog;
use App\Models\SiteSettings;

class DashboardController extends AdminController
{
    public function index(Request $request): void
    {
        $projectModel = new Project();
        $serviceModel = new Service();
        $inquiryModel = new Inquiry();
        $testimonialModel = new Testimonial();
        $clientModel = new Client();
        $teamModel = new Team();
        $categoryModel = new Category();
        $activityLogModel = new ActivityLog();
        $settingsModel = new SiteSettings();

        // 1. Core Summary Stats
        $stats = [
            'projects' => $projectModel->count(),
            'activeProjects' => $projectModel->count(['status' => 'active']),
            'draftProjects' => $projectModel->count(['status' => 'draft']),
            'services' => $serviceModel->count(['status' => 'active']),
            'totalServices' => $serviceModel->count(),
            'newInquiries' => $inquiryModel->getNewCount(),
            'todayInquiries' => $inquiryModel->getTodayCount(),
            'totalInquiries' => $inquiryModel->count(),
            'contactedInquiries' => $inquiryModel->count(['status' => 'contacted']),
            'resolvedInquiries' => $inquiryModel->count(['status' => ['$in' => ['resolved', 'closed']]]),
            'testimonials' => $testimonialModel->count(['status' => 'active']),
            'totalClients' => $clientModel->count(),
            'activeClients' => $clientModel->count(['status' => 'active']),
            'teamMembers' => $teamModel->count(['status' => 'active']),
            'categories' => $categoryModel->count(['status' => 'active']),
        ];

        // 2. Recent Projects with Category Names
        $recentProjectsRaw = $projectModel->find([], ['limit' => 6, 'sort' => ['createdAt' => -1]]);
        $categoriesMap = [];
        $allCategories = $categoryModel->find();
        foreach ($allCategories as $cat) {
            $categoriesMap[(string)$cat['_id']] = $cat['name'];
        }

        $recentProjects = [];
        foreach ($recentProjectsRaw as $proj) {
            $catId = (string)($proj['categoryId'] ?? '');
            $proj['categoryName'] = $categoriesMap[$catId] ?? 'General';
            $recentProjects[] = $proj;
        }

        // 3. Inquiries, Activity & Services
        $recentInquiries = $inquiryModel->find([], ['limit' => 6, 'sort' => ['createdAt' => -1]]);
        $recentActivities = $activityLogModel->getRecent(8);
        $topServices = $serviceModel->find(['status' => 'active'], ['limit' => 6, 'sort' => ['sortOrder' => 1]]);

        // 4. Category Breakdown for Chart
        $categoriesBreakdown = [];
        foreach ($allCategories as $cat) {
            $catId = (string)$cat['_id'];
            $pCount = $projectModel->count(['categoryId' => $catId]);
            $categoriesBreakdown[] = [
                'name' => $cat['name'],
                'slug' => $cat['slug'] ?? '',
                'count' => $pCount
            ];
        }

        // 5. System Environment Info
        $systemInfo = [
            'phpVersion' => PHP_VERSION,
            'server' => $_SERVER['SERVER_SOFTWARE'] ?? 'PHP CLI Server',
            'appName' => 'GRM Agency Portfolio',
            'dbStatus' => 'Connected (MongoDB)',
            'timezone' => date_default_timezone_get(),
            'uploadMax' => ini_get('upload_max_filesize'),
        ];

        $this->renderAdmin('admin.dashboard', [
            'title' => 'Dashboard Overview',
            'stats' => $stats,
            'recentProjects' => $recentProjects,
            'recentInquiries' => $recentInquiries,
            'recentActivities' => $recentActivities,
            'topServices' => $topServices,
            'categoriesBreakdown' => $categoriesBreakdown,
            'systemInfo' => $systemInfo,
        ]);
    }
}
