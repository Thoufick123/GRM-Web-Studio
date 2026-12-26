<?php

namespace App\Models;

use MongoDB\BSON\UTCDateTime;

class RateLimit extends BaseModel
{
    protected string $collectionName = 'rate_limits';

    /**
     * Get rate limit record for an IP + action
     */
    public function getRecord(string $ip, string $action): ?array
    {
        return $this->findOne(['ip' => $ip, 'action' => $action]);
    }

    /**
     * Increment failed attempt counter
     */
    public function increment(string $ip, string $action): void
    {
        $existing = $this->getRecord($ip, $action);

        if (!$existing) {
            $this->collection->insertOne([
                'ip'           => $ip,
                'action'       => $action,
                'count'        => 1,
                'locked_until' => null,
                'first_attempt'=> new UTCDateTime(),
                'updated_at'   => new UTCDateTime(),
            ]);
        } else {
            $this->collection->updateOne(
                ['ip' => $ip, 'action' => $action],
                ['$inc' => ['count' => 1], '$set' => ['updated_at' => new UTCDateTime()]]
            );
        }
    }

    /**
     * Apply a lockout for an IP + action
     */
    public function applyLockout(string $ip, string $action, int $seconds): void
    {
        $lockedUntil = new UTCDateTime((time() + $seconds) * 1000);
        $this->collection->updateOne(
            ['ip' => $ip, 'action' => $action],
            ['$set' => ['locked_until' => $lockedUntil, 'updated_at' => new UTCDateTime()]]
        );
    }

    /**
     * Reset record (on success or after lockout expires)
     */
    public function reset(string $ip, string $action): void
    {
        $this->collection->deleteOne(['ip' => $ip, 'action' => $action]);
    }

    /**
     * Clean up old records (can be called from a maintenance task)
     */
    public function cleanup(int $olderThanSeconds = 86400): void
    {
        $cutoff = new UTCDateTime((time() - $olderThanSeconds) * 1000);
        $this->collection->deleteMany(['updated_at' => ['$lt' => $cutoff]]);
    }
}
