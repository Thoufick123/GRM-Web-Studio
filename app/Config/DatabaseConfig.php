<?php
/**
 * Database Configuration
 * MongoDB Atlas connection singleton
 */

namespace App\Config;

use MongoDB\Client;
use MongoDB\Database;

class DatabaseConfig
{
    private static ?Client $client = null;
    private static ?Database $database = null;

    /**
     * Get the MongoDB database instance (singleton)
     */
    public static function getDatabase(): Database
    {
        if (self::$database === null) {
            self::connect();
        }
        return self::$database;
    }

    /**
     * Get a specific collection
     */
    public static function getCollection(string $name): \MongoDB\Collection
    {
        return self::getDatabase()->selectCollection($name);
    }

    /**
     * Establish MongoDB connection
     */
    private static function connect(): void
    {
        try {
            $uri = $_ENV['MONGODB_URI'] ?? '';
            $dbName = $_ENV['MONGODB_DATABASE'] ?? 'portfolio_db';

            if (empty($uri)) {
                throw new \RuntimeException('MongoDB URI is not configured');
            }

            self::$client = new Client($uri, [], [
                'typeMap' => [
                    'array' => 'array',
                    'document' => 'array',
                    'root' => 'array',
                ],
            ]);

            self::$database = self::$client->selectDatabase($dbName);

            // Verify connection with a ping
            self::$client->selectDatabase('admin')->command(['ping' => 1]);

        } catch (\MongoDB\Driver\Exception\Exception $e) {
            error_log('MongoDB connection failed: ' . $e->getMessage());
            throw new \RuntimeException('Database connection failed. Please try again later.');
        }
    }

    /**
     * Close the MongoDB connection
     */
    public static function close(): void
    {
        self::$client = null;
        self::$database = null;
    }
}
