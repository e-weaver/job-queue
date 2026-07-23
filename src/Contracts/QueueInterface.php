<?php

namespace Eweaver\JobQueue\Contracts;

interface QueueInterface
{
    /**
     * Push a job onto the queue.
     *
     * @param JobInterface $job
     * @return void
     */
    public function push(JobInterface $job): void;

    /**
     * Pop a job off the queue. Returns null if empty.
     *
     * @return JobInterface|null
     */
    public function pop(): ?JobInterface;
}
