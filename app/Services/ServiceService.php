<?php
/**
 * Service Service
 * Business logic for services
 */

namespace App\Services;

use App\Models\Service;

class ServiceService
{
    private Service $serviceModel;

    public function __construct()
    {
        $this->serviceModel = new Service();
    }

    /**
     * Get all active services
     */
    public function getActiveServices(): array
    {
        return $this->serviceModel->getActiveServices();
    }
    
    /**
     * Get featured services
     */
    public function getFeatured(int $limit = 6): array
    {
        return $this->serviceModel->getFeatured($limit);
    }

    /**
     * Get a service by slug
     */
    public function getBySlug(string $slug): ?array
    {
        return $this->serviceModel->findBySlug($slug);
    }

    /**
     * Create a new service
     */
    public function create(array $data): string
    {
        return $this->serviceModel->insert($data);
    }

    /**
     * Update an existing service
     */
    public function update(string $id, array $data): bool
    {
        return $this->serviceModel->update($id, $data);
    }

    /**
     * Delete a service
     */
    public function delete(string $id): bool
    {
        return $this->serviceModel->delete($id);
    }
}
