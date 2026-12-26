<?php
/**
 * Base Controller
 */

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;

abstract class Controller
{
    /**
     * Render view with default layout
     */
    protected function render(string $view, array $data = [], string $layout = 'public'): void
    {
        Response::view($view, $data, $layout);
    }
}
