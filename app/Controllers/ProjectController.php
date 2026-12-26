<?php
/**
 * Project Controller
 * Portfolio grid and project details
 */

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Services\ProjectService;
use App\Models\Category;
use App\Services\SeoService;
use App\Models\Page;

class ProjectController extends Controller
{
    private ProjectService $projectService;
    
    public function __construct()
    {
        $this->projectService = new ProjectService();
    }

    /**
     * Portfolio listing
     */
    public function index(Request $request): void
    {
        $settings = (new \App\Models\SiteSettings())->getSettings();
        $portfolioActive = !isset($settings['portfolio']['is_active']) || $settings['portfolio']['is_active'] === true || $settings['portfolio']['is_active'] === '1' || $settings['portfolio']['is_active'] === 1 || $settings['portfolio']['is_active'] === 'true';

        $categoryModel = new Category();
        $categories = $categoryModel->getCategoriesWithCounts();
        
        // If the whole portfolio page is inactive OR no active categories exist, hide the page and redirect to home
        if (!$portfolioActive || empty($categories)) {
            Response::redirect('/');
            return;
        }

        $categoryId = $request->query('category');
        $filters = ['status' => 'active'];
        
        // If a category is requested, ensure it belongs to an active category
        if ($categoryId) {
            $activeCategoryIds = array_map(fn($c) => (string)$c['_id'], $categories);
            if (in_array($categoryId, $activeCategoryIds)) {
                $filters['categoryId'] = $categoryId;
            } else {
                $categoryId = null;
            }
        }

        $page = (int)$request->query('page', 1);
        $projects = $this->projectService->getPaginatedWithCategory($filters, $page, 12);
        
        $pageModel = new Page();
        $pageSeo = $pageModel->getPage('projects');
        $seo = (new SeoService())->generate($pageSeo['seo'] ?? ['title' => 'Portfolio']);

        $this->render('projects.index', [
            'projects' => $projects,
            'categories' => $categories,
            'currentCategoryId' => $categoryId,
            'seo' => $seo
        ]);
    }

    /**
     * Project detail
     */
    public function show(Request $request, array $params): void
    {
        $slug = $params['slug'] ?? '';
        $project = $this->projectService->getBySlug($slug);

        if (!$project) {
            Response::notFound();
        }

        // Get related projects
        $projectModel = new \App\Models\Project();
        $related = [];
        if (!empty($project['categoryId'])) {
             $related = $projectModel->getRelated($project['categoryId'], (string)$project['_id']);
        }

        $seo = (new SeoService())->generate([
            'title' => $project['seo']['title'] ?: $project['title'],
            'description' => $project['seo']['description'] ?: $project['shortDescription'],
            'keywords' => $project['seo']['keywords'] ?? '',
            'ogImage' => !empty($project['seo']['ogImage']) ? $project['seo']['ogImage'] : ($project['coverImage']['url'] ?? '')
        ]);

        $this->render('projects.show', [
            'project' => $project,
            'related' => $related,
            'seo' => $seo
        ]);
    }
}
