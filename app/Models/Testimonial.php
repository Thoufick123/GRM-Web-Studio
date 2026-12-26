<?php

namespace App\Models;

class Testimonial extends BaseModel
{
    protected string $collectionName = 'testimonials';

    /**
     * Get active testimonials for public display
     */
    public function getActiveTestimonials(int $limit = 10): array
    {
        return $this->find(
            ['status' => 'active'],
            ['sort' => ['sortOrder' => 1, 'createdAt' => -1], 'limit' => $limit]
        );
    }

    public static function defaults(): array
    {
        return [
            'name' => '',
            'role' => '',
            'company' => '',
            'avatar' => [
                'url' => '',
                'publicId' => '',
            ],
            'quote' => '',
            'rating' => 5,
            'sortOrder' => 0,
            'status' => 'active',
        ];
    }
}
