<?php

namespace App\Models;

class Client extends BaseModel
{
    protected string $collectionName = 'clients';

    /**
     * Get active clients for logo display
     */
    public function getActiveClients(): array
    {
        return $this->findActive([], ['sort' => ['sortOrder' => 1, 'name' => 1]]);
    }

    public static function defaults(): array
    {
        return [
            'name' => '',
            'logo' => [
                'url' => '',
                'publicId' => '',
            ],
            'website' => '',
            'sortOrder' => 0,
            'status' => 'active',
        ];
    }
}
