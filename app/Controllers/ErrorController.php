<?php
/**
 * Error Controller
 */

namespace App\Controllers;

use App\Core\Request;

class ErrorController extends Controller
{
    public function notFound(Request $request): void
    {
        http_response_code(404);
        $this->render('errors.404', ['title' => 'Page Not Found']);
    }

    public function serverError(Request $request): void
    {
        http_response_code(500);
        $this->render('errors.500', ['title' => 'Server Error']);
    }
}
