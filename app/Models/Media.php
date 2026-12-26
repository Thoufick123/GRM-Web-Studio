<?php

namespace App\Models;

class Media extends BaseModel
{
    protected string $collectionName = 'media';

    /**
     * Store media record
     */
    public function storeMedia(array $cloudinaryResult, string $uploadedBy = ''): string
    {
        return $this->insert([
            'publicId' => $cloudinaryResult['public_id'] ?? '',
            'url' => $cloudinaryResult['secure_url'] ?? '',
            'format' => $cloudinaryResult['format'] ?? '',
            'width' => $cloudinaryResult['width'] ?? 0,
            'height' => $cloudinaryResult['height'] ?? 0,
            'bytes' => $cloudinaryResult['bytes'] ?? 0,
            'folder' => $cloudinaryResult['folder'] ?? '',
            'originalFilename' => $cloudinaryResult['original_filename'] ?? '',
            'uploadedBy' => $uploadedBy,
            'status' => 'active',
        ]);
    }

    /**
     * Find by Cloudinary public ID
     */
    public function findByPublicId(string $publicId): ?array
    {
        return $this->findOne(['publicId' => $publicId]);
    }

    /**
     * Get recent media
     */
    public function getRecent(int $limit = 20): array
    {
        return $this->find([], ['sort' => ['createdAt' => -1], 'limit' => $limit]);
    }
}
