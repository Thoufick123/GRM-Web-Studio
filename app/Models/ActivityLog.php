<?php

namespace App\Models;

class ActivityLog extends BaseModel
{
    protected string $collectionName = 'activity_logs';

    /**
     * Log an admin activity
     */
    public function logActivity(string $adminId, string $adminName, string $action, string $entity, string $entityId = '', string $details = ''): string
    {
        return $this->insert([
            'adminId' => $adminId,
            'adminName' => $adminName,
            'action' => $action,
            'entity' => $entity,
            'entityId' => $entityId,
            'details' => $details,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
        ]);
    }

    /**
     * Get recent activity
     */
    public function getRecent(int $limit = 20): array
    {
        return $this->find([], ['sort' => ['createdAt' => -1], 'limit' => $limit]);
    }

    /**
     * Get activity by admin
     */
    public function getByAdmin(string $adminId, int $limit = 50): array
    {
        return $this->find(['adminId' => $adminId], ['sort' => ['createdAt' => -1], 'limit' => $limit]);
    }
}
