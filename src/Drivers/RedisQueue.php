<?php

namespace Eweaver\JobQueue\Drivers;

use Eweaver\JobQueue\Contracts\JobInterface;
use Eweaver\JobQueue\Contracts\QueueInterface;

class RedisQueue implements QueueInterface
{
    /** @var \Redis|\Predis\Client */
    protected $redis;
    
    protected string $queueName;

    /**
     * @param \Redis|\Predis\Client $redis
     * @param string $queueName The Redis List key
     */
    public function __construct($redis, string $queueName = 'default_queue')
    {
        $this->redis = $redis;
        $this->queueName = $queueName;
    }

    public function push(JobInterface $job): void
    {
        $serializedJob = serialize($job);
        
        // Push onto the right side of the list
        $this->redis->rpush($this->queueName, [$serializedJob]);
    }

    public function pop(): ?JobInterface
    {
        // Pop off the left side of the list (First In, First Out)
        $serializedJob = $this->redis->lpop($this->queueName);
        
        if (!$serializedJob) {
            return null;
        }

        $job = unserialize($serializedJob);

        return $job instanceof JobInterface ? $job : null;
    }
}
