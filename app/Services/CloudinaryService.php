<?php
/**
 * Cloudinary Service
 * Handles uploading, deleting, and transforming images
 */

namespace App\Services;

use App\Config\CloudinaryConfig;
use App\Core\Logger;
use Cloudinary\Api\Exception\ApiError;
use Cloudinary\Asset\Image;

class CloudinaryService
{
    private $cloudinary;
    
    // Allowed MIME types
    private const ALLOWED_MIMES = ['image/jpeg', 'image/png', 'image/webp', 'image/avif'];
    
    // Max file size in bytes (10MB)
    private const MAX_SIZE = 10 * 1024 * 1024;

    public function __construct()
    {
        $this->cloudinary = CloudinaryConfig::getInstance();
    }

    /**
     * Upload an image to Cloudinary
     *
     * @param array $file PHP $_FILES array element
     * @param string $folder Cloudinary folder path
     * @param array $options Additional upload options
     * @return array|null Upload result or null on failure
     * @throws \Exception If validation fails
     */
    public function upload(array $file, string $folder = 'portfolio', array $options = []): ?array
    {
        $this->validateFile($file);

        $defaultOptions = [
            'folder' => $folder,
            'use_filename' => true,
            'unique_filename' => true,
            'overwrite' => false,
            'resource_type' => 'image'
        ];

        $uploadOptions = array_merge($defaultOptions, $options);

        try {
            $result = $this->cloudinary->uploadApi()->upload($file['tmp_name'], $uploadOptions);
            
            return [
                'public_id' => $result['public_id'],
                'secure_url' => $result['secure_url'],
                'format' => $result['format'],
                'width' => $result['width'],
                'height' => $result['height'],
                'bytes' => $result['bytes'],
                'folder' => $folder,
                'original_filename' => $file['name'] ?? ''
            ];
            
        } catch (ApiError $e) {
            // If background_removal was requested and failed (e.g. add-on not active on account),
            // fallback to uploading with format conversion (PNG) so the admin upload succeeds smoothly
            if (!empty($uploadOptions['background_removal'])) {
                unset($uploadOptions['background_removal']);
                try {
                    $result = $this->cloudinary->uploadApi()->upload($file['tmp_name'], $uploadOptions);
                    return [
                        'public_id' => $result['public_id'],
                        'secure_url' => $result['secure_url'],
                        'format' => $result['format'],
                        'width' => $result['width'],
                        'height' => $result['height'],
                        'bytes' => $result['bytes'],
                        'folder' => $folder,
                        'original_filename' => $file['name'] ?? ''
                    ];
                } catch (\Exception $fallbackEx) {
                    Logger::error('Cloudinary fallback upload failed', [
                        'error' => $fallbackEx->getMessage(),
                        'file' => $file['name'] ?? 'unknown'
                    ]);
                }
            }

            Logger::error('Cloudinary upload failed', [
                'error' => $e->getMessage(),
                'file' => $file['name'] ?? 'unknown'
            ]);
            return null;
        }
    }

    /**
     * Replace an existing image
     */
    public function replace(string $oldPublicId, array $newFile, string $folder = 'portfolio'): ?array
    {
        // Delete old
        if ($oldPublicId) {
            $this->delete($oldPublicId);
        }
        
        // Upload new
        return $this->upload($newFile, $folder);
    }

    /**
     * Delete an image from Cloudinary
     */
    public function delete(string $publicId): bool
    {
        if (empty($publicId)) {
            return false;
        }

        try {
            $result = $this->cloudinary->uploadApi()->destroy($publicId);
            return ($result['result'] ?? '') === 'ok';
        } catch (ApiError $e) {
            Logger::error('Cloudinary delete failed', [
                'error' => $e->getMessage(),
                'public_id' => $publicId
            ]);
            return false;
        }
    }

    /**
     * Generate an optimized delivery URL for a public ID
     */
    public function optimizedUrl(string $publicId, array $transformations = []): string
    {
        if (empty($publicId)) {
            return '';
        }

        try {
            $image = Image::fromParams($publicId);
            
            // Apply default optimizations
            $image->quality('auto')->format('auto');
            
            // Apply custom transformations (e.g. width, height, crop)
            if (isset($transformations['width'])) {
                $image->resize(\Cloudinary\Transformation\Resize::scale()->width($transformations['width']));
            }
            // More transformations can be added here as needed
            
            return (string)$image;
        } catch (\Exception $e) {
            Logger::error('Cloudinary URL generation failed', [
                'error' => $e->getMessage(),
                'public_id' => $publicId
            ]);
            return ''; // Fallback
        }
    }

    /**
     * Validate uploaded file
     */
    private function validateFile(array $file): void
    {
        if (!isset($file['error']) || is_array($file['error'])) {
            throw new \Exception('Invalid parameters.');
        }

        switch ($file['error']) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_NO_FILE:
                throw new \Exception('No file sent.');
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                throw new \Exception('Exceeded filesize limit.');
            default:
                throw new \Exception('Unknown errors.');
        }

        if ($file['size'] > self::MAX_SIZE) {
            throw new \Exception('Exceeded filesize limit (10MB).');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $ext = $finfo->file($file['tmp_name']);
        
        if (!in_array($ext, self::ALLOWED_MIMES, true)) {
            throw new \Exception('Invalid file format. Only JPEG, PNG, WebP, and AVIF are allowed.');
        }
    }
}
