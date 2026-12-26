<?php
/**
 * Admin Activity Controller
 */

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Models\ActivityLog;

class ActivityController extends AdminController
{
    public function index(Request $request): void
    {
        $page = (int)$request->query('page', 1);
        $logModel = new ActivityLog();
        
        $logs = $logModel->paginate([], $page, 50);

        $this->renderAdmin('admin.activity.index', [
            'title' => 'Activity Log',
            'logs' => $logs
        ]);
    }
}
