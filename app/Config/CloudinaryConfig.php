<?php
/**
 * Cloudinary Configuration
 * Initialize Cloudinary SDK from environment
 */

namespace App\Config;

use Cloudinary\Cloudinary;
use Cloudinary\Configuration\Configuration;

class CloudinaryConfig
{
    private static ?Cloudinary $instance = null;

    /**
     * Get the Cloudinary instance (singleton)
     */
    public static function getInstance(): Cloudinary
    {
        if (self::$instance === null) {
            self::$instance = new Cloudinary([
                'cloud' => [
                    'cloud_name' => $_ENV['CLOUDINARY_CLOUD_NAME'] ?? '',
                    'api_key' => $_ENV['CLOUDINARY_API_KEY'] ?? '',
                    'api_secret' => $_ENV['CLOUDINARY_API_SECRET'] ?? '',
                ],
                'url' => [
                    'secure' => true,
                ],
            ]);
        }
        return self::$instance;
    }

    /**
     * Get cloud name for URL construction
     */
    public static function getCloudName(): string
    {
        return $_ENV['CLOUDINARY_CLOUD_NAME'] ?? '';
    }
}
