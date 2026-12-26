<?php
/**
 * Media Service
 * Orchestrates Cloudinary and MongoDB media storage
 */

namespace App\Services;

use App\Models\Media;
use App\Core\Auth;
use App\Core\Logger;

class MediaService
{
    private CloudinaryService $cloudinary;
    private Media $mediaModel;

    public function __construct()
    {
        $this->cloudinary = new CloudinaryService();
        $this->mediaModel = new Media();
    }

    /**
     * Handle media upload and database storage
     */
    public function handleUpload(array $file, string $folder = 'portfolio', array $options = []): ?array
    {
        try {
            // Upload to Cloudinary
            $cloudinaryResult = $this->cloudinary->upload($file, $folder, $options);
            
            if (!$cloudinaryResult) {
                return null;
            }

            // Store in DB
            $adminId = Auth::id() ?? 'system';
            $mediaId = $this->mediaModel->storeMedia($cloudinaryResult, $adminId);

            // Return unified result
            return [
                'id' => $mediaId,
                'public_id' => $cloudinaryResult['public_id'],
                'url' => $cloudinaryResult['secure_url'],
                'format' => $cloudinaryResult['format']
            ];

        } catch (\Exception $e) {
            Logger::error('Media handling failed', [
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Delete media from Cloudinary and DB
     */
    public function deleteMedia(string $id): bool
    {
        $media = $this->mediaModel->findById($id);
        if (!$media) return false;

        $success = true;
        
        // Delete from Cloudinary
        if (!empty($media['publicId'])) {
            $success = $this->cloudinary->delete($media['publicId']);
        }

        // Delete from DB if Cloudinary deletion succeeded (or if no publicId was present)
        if ($success) {
            return $this->mediaModel->delete($id);
        }

        return false;
    }
    
    /**
     * Get recent media for library view
     */
    public function getRecent(int $limit = 20): array
    {
        return $this->mediaModel->getRecent($limit);
    }
}
