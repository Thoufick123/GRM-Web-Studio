<?php

namespace App\Models;

class Inquiry extends BaseModel
{
    protected string $collectionName = 'inquiries';

    /**
     * Get new (unread) inquiry count
     */
    public function getNewCount(): int
    {
        return $this->count(['status' => 'new']);
    }

    /**
     * Get inquiry count received today (per-day count)
     */
    public function getTodayCount(): int
    {
        try {
            $todayMidnight = (new \DateTime('today midnight'))->getTimestamp() * 1000;
            return $this->count([
                'createdAt' => ['$gte' => new \MongoDB\BSON\UTCDateTime($todayMidnight)]
            ]);
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get recent inquiries
     */
    public function getRecent(int $limit = 5): array
    {
        return $this->find([], ['sort' => ['createdAt' => -1], 'limit' => $limit]);
    }

    /**
     * Update inquiry status
     */
    public function updateStatus(string $id, string $status): bool
    {
        $allowedStatuses = ['new', 'contacted', 'qualified', 'closed', 'spam'];
        if (!in_array($status, $allowedStatuses, true)) {
            return false;
        }
        return $this->update($id, ['status' => $status]);
    }

    /**
     * Add a reply to the inquiry
     */
    public function addReply(string $id, array $replyData): bool
    {
        $replyData['id'] = new \MongoDB\BSON\ObjectId();
        $replyData['sentAt'] = new \MongoDB\BSON\UTCDateTime();
        
        try {
            $result = $this->collection->updateOne(
                ['_id' => new \MongoDB\BSON\ObjectId($id)],
                ['$push' => ['replies' => $replyData]]
            );
            return $result->getModifiedCount() > 0;
        } catch (\Exception $e) {
            return false;
        }
    }

    public static function defaults(): array
    {
        return [
            'name' => '',
            'email' => '',
            'phone' => '',
            'company' => '',
            'service' => '',
            'message' => '',
            'status' => 'new',
            'ip' => '',
            'replies' => [],
        ];
    }
}
