<?php

namespace App\Models;

class Team extends BaseModel
{
    protected string $collectionName = 'team';

    /**
     * Get active team members
     */
    public function getActiveMembers(): array
    {
        return $this->findActive([], ['sort' => ['sortOrder' => 1, 'name' => 1]]);
    }

    public static function defaults(): array
    {
        return [
            'name' => '',
            'role' => '',
            'bio' => '',
            'photo' => [
                'url' => '',
                'publicId' => '',
            ],
            'social' => [
                'linkedin' => '',
                'twitter' => '',
                'github' => '',
            ],
            'sortOrder' => 0,
            'status' => 'active',
        ];
    }
}
