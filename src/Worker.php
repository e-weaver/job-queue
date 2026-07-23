<?php

namespace Eweaver\JobQueue;

use Eweaver\JobQueue\Contracts\QueueInterface;
use Throwable;

class Worker
{
    protected QueueInterface $queue;

    public function __construct(QueueInterface $queue)
    {
        $this->queue = $queue;
    }

    /**
     * Start the infinite worker loop.
     */
    public function start(bool $stopWhenEmpty = false): void
    {
        echo "[Worker] Starting daemon. Waiting for jobs...\n";

        while (true) {
            $job = $this->queue->pop();

            if ($job) {
                $jobName = get_class($job);
                echo "[Worker] Processing job: {$jobName}\n";
                
                try {
                    // Execute the job logic
                    $job->handle();
                    echo "[Worker] ✅ Job completed: {$jobName}\n";
                } catch (Throwable $e) {
                    echo "[Worker] ❌ Job failed: {$jobName}. Error: " . $e->getMessage() . "\n";
                }
            } else {
                if ($stopWhenEmpty) {
                    echo "[Worker] Queue is empty. Exiting...\n";
                    break;
                }
                // Sleep for 1 second if no jobs are found to prevent CPU thrashing
                sleep(1);
            }
        }
    }
}
