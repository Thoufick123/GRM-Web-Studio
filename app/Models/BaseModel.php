<?php
/**
 * BaseModel
 * Abstract MongoDB CRUD base for all models
 */

namespace App\Models;

use App\Config\DatabaseConfig;
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;
use MongoDB\Collection;

abstract class BaseModel
{
    protected Collection $collection;
    protected string $collectionName;

    public function __construct()
    {
        $this->collection = DatabaseConfig::getCollection($this->collectionName);
    }

    /**
     * Find all documents with optional filters and sorting
     */
    public function find(array $filters = [], array $options = []): array
    {
        $defaultOptions = [
            'sort' => ['createdAt' => -1],
        ];
        $options = array_merge($defaultOptions, $options);

        $cursor = $this->collection->find($filters, $options);
        return $cursor->toArray();
    }

    /**
     * Find one document by filters
     */
    public function findOne(array $filters): ?array
    {
        $doc = $this->collection->findOne($filters);
        return $doc ? (array)$doc : null;
    }

    /**
     * Find by MongoDB ObjectId
     */
    public function findById(string $id): ?array
    {
        try {
            return $this->findOne(['_id' => new ObjectId($id)]);
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Find by slug
     */
    public function findBySlug(string $slug): ?array
    {
        return $this->findOne(['slug' => $slug, 'status' => 'active']);
    }

    /**
     * Insert a new document
     */
    public function insert(array $data): string
    {
        $data['createdAt'] = new UTCDateTime();
        $data['updatedAt'] = new UTCDateTime();

        $result = $this->collection->insertOne($data);
        return (string)$result->getInsertedId();
    }

    /**
     * Update a document by ID
     */
    public function update(string $id, array $data): bool
    {
        $data['updatedAt'] = new UTCDateTime();

        try {
            $result = $this->collection->updateOne(
                ['_id' => new ObjectId($id)],
                ['$set' => $data]
            );
            return $result->getModifiedCount() > 0 || $result->getMatchedCount() > 0;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Delete a document by ID
     */
    public function delete(string $id): bool
    {
        try {
            $result = $this->collection->deleteOne(['_id' => new ObjectId($id)]);
            return $result->getDeletedCount() > 0;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Paginate results
     */
    public function paginate(array $filters = [], int $page = 1, int $perPage = 10, array $sort = ['createdAt' => -1]): array
    {
        $page = max(1, $page);
        $skip = ($page - 1) * $perPage;

        $total = $this->collection->countDocuments($filters);
        $items = $this->collection->find($filters, [
            'sort' => $sort,
            'skip' => $skip,
            'limit' => $perPage,
        ])->toArray();

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => (int)ceil($total / $perPage),
            'hasMore' => ($page * $perPage) < $total,
        ];
    }

    /**
     * Count documents
     */
    public function count(array $filters = []): int
    {
        return $this->collection->countDocuments($filters);
    }

    /**
     * Toggle status between active/inactive
     */
    public function toggleStatus(string $id): bool
    {
        $doc = $this->findById($id);
        if (!$doc) return false;

        $newStatus = ($doc['status'] ?? 'active') === 'active' ? 'inactive' : 'active';
        return $this->update($id, ['status' => $newStatus]);
    }

    /**
     * Find all active documents
     */
    public function findActive(array $extraFilters = [], array $options = []): array
    {
        $filters = array_merge(['status' => 'active'], $extraFilters);
        return $this->find($filters, $options);
    }

    /**
     * Search documents by text fields
     */
    public function search(string $query, array $fields, array $extraFilters = []): array
    {
        if (empty($query)) {
            return $this->find($extraFilters);
        }

        $orConditions = [];
        foreach ($fields as $field) {
            $orConditions[] = [$field => ['$regex' => preg_quote($query, '/'), '$options' => 'i']];
        }

        $filters = array_merge(['$or' => $orConditions], $extraFilters);
        return $this->find($filters);
    }

    /**
     * Check if a slug is unique (excluding a specific ID)
     */
    public function isSlugUnique(string $slug, ?string $excludeId = null): bool
    {
        $filters = ['slug' => $slug];
        if ($excludeId) {
            $filters['_id'] = ['$ne' => new ObjectId($excludeId)];
        }
        return $this->collection->countDocuments($filters) === 0;
    }

    /**
     * Get a UTCDateTime for MongoDB
     */
    protected function utcNow(): UTCDateTime
    {
        return new UTCDateTime();
    }
}
