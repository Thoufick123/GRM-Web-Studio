<?php
/**
 * Sitemap Controller
 */

namespace App\Controllers;

use App\Core\Request;
use App\Core\App;
use App\Models\Project;
use App\Models\Service;

class SitemapController
{
    public function index(Request $request): void
    {
        $baseUrl = App::url();
        $date = date('Y-m-d');

        // Static pages
        $urls = [
            ['loc' => $baseUrl . '/', 'priority' => '1.0'],
            ['loc' => $baseUrl . '/about', 'priority' => '0.8'],
            ['loc' => $baseUrl . '/services', 'priority' => '0.8'],
            ['loc' => $baseUrl . '/projects', 'priority' => '0.8'],
            ['loc' => $baseUrl . '/contact', 'priority' => '0.8'],
        ];

        // Dynamic services
        $services = (new Service())->getActiveServices();
        foreach ($services as $service) {
            $urls[] = [
                'loc' => $baseUrl . '/services/' . $service['slug'],
                'priority' => '0.7',
                'lastmod' => $this->formatDate($service['updatedAt'] ?? null) ?: $date
            ];
        }

        // Dynamic projects
        $projects = (new Project())->getActiveProjects();
        foreach ($projects as $project) {
            $urls[] = [
                'loc' => $baseUrl . '/projects/' . $project['slug'],
                'priority' => '0.7',
                'lastmod' => $this->formatDate($project['updatedAt'] ?? null) ?: $date
            ];
        }

        // Generate XML
        header('Content-Type: application/xml; charset=utf-8');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        foreach ($urls as $url) {
            echo '  <url>' . PHP_EOL;
            echo '    <loc>' . htmlspecialchars($url['loc']) . '</loc>' . PHP_EOL;
            if (isset($url['lastmod'])) {
                echo '    <lastmod>' . $url['lastmod'] . '</lastmod>' . PHP_EOL;
            } else {
                echo '    <lastmod>' . $date . '</lastmod>' . PHP_EOL;
            }
            echo '    <priority>' . $url['priority'] . '</priority>' . PHP_EOL;
            echo '  </url>' . PHP_EOL;
        }

        echo '</urlset>';
        exit;
    }

    private function formatDate($utcDateTime): ?string
    {
        if ($utcDateTime instanceof \MongoDB\BSON\UTCDateTime) {
            return $utcDateTime->toDateTime()->format('Y-m-d');
        }
        return null;
    }
}
