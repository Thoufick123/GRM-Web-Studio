<?php
/**
 * Base Admin Controller
 */

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Auth;
use App\Core\Response;
use App\Core\Csrf;

abstract class AdminController extends Controller
{
    public function __construct()
    {
        Auth::guard();
    }

    /**
     * Render admin view with admin layout
     */
    protected function renderAdmin(string $view, array $data = []): void
    {
        $inquiryModel = new \App\Models\Inquiry();
        $data['newInquiryCount'] = $inquiryModel->getNewCount();
        $data['todayInquiryCount'] = $inquiryModel->getTodayCount();
        $data['recentInquiries'] = $inquiryModel->getRecent(8);
        $this->render($view, $data, 'admin');
    }
    
    /**
     * Helper to validate CSRF token
     */
    protected function checkCsrf(): void
    {
        Csrf::guard();
    }
}
