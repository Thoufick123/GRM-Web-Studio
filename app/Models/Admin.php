<?php

namespace App\Models;

use MongoDB\BSON\UTCDateTime;

class Admin extends BaseModel
{
    protected string $collectionName = 'admins';

    /**
     * Find admin by email
     */
    public function findByEmail(string $email): ?array
    {
        return $this->findOne(['email' => strtolower(trim($email))]);
    }

    /**
     * Create admin with hashed password
     */
    public function createAdmin(array $data): string
    {
        $data['email'] = strtolower(trim($data['email']));
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        $data['role'] = $data['role'] ?? 'admin';
        $data['status'] = $data['status'] ?? 'active';
        $data['lastLoginAt'] = null;

        return $this->insert($data);
    }

    /**
     * Update last login timestamp
     */
    public function updateLastLogin(string $id): bool
    {
        return $this->update($id, ['lastLoginAt' => new UTCDateTime()]);
    }

    /**
     * Change password
     */
    public function changePassword(string $id, string $newPassword): bool
    {
        $hashed = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
        return $this->update($id, ['password' => $hashed]);
    }
}
