<?php
/**
 * Activity Service
 * Audit logging for admin actions
 */

namespace App\Services;

use App\Models\ActivityLog;
use App\Core\Auth;

class ActivityService
{
    private ActivityLog $logModel;

    public function __construct()
    {
        $this->logModel = new ActivityLog();
    }

    /**
     * Log an admin action
     */
    public function log(string $action, string $entity, string $entityId = '', string $details = ''): void
    {
        $user = Auth::user();
        if (!$user) {
            return; // Only log authenticated admin actions
        }

        $this->logModel->logActivity(
            $user['id'],
            $user['name'] ?? $user['email'],
            $action,
            $entity,
            $entityId,
            $details
        );
    }
}
