<?php

namespace Eweaver\JobQueue\Drivers;

use Eweaver\JobQueue\Contracts\JobInterface;
use Eweaver\JobQueue\Contracts\QueueInterface;

class FileQueue implements QueueInterface
{
    protected string $queueDir;

    public function __construct(string $queueDir)
    {
        $this->queueDir = rtrim($queueDir, '/\\');
        
        if (!is_dir($this->queueDir)) {
            mkdir($this->queueDir, 0755, true);
        }
    }

    public function push(JobInterface $job): void
    {
        // Use microtime to ensure sequential ordering
        $filename = sprintf('%s_%s.job', microtime(true), uniqid());
        $filePath = $this->queueDir . DIRECTORY_SEPARATOR . $filename;
        
        // Serialize the job so its state (properties) are perfectly preserved
        $serializedJob = serialize($job);
        
        file_put_contents($filePath, $serializedJob, LOCK_EX);
    }

    public function pop(): ?JobInterface
    {
        $files = glob($this->queueDir . DIRECTORY_SEPARATOR . '*.job');
        
        if (empty($files)) {
            return null;
        }

        // Sort files to get the oldest one first
        sort($files);
        $oldestFile = $files[0];

        // Ensure we can lock it to prevent multiple workers taking the same job
        $handle = fopen($oldestFile, 'r+');
        if (!$handle || !flock($handle, LOCK_EX | LOCK_NB)) {
            return null; // Another worker took it
        }

        $serializedJob = stream_get_contents($handle);
        
        // Delete the file before releasing the lock
        unlink($oldestFile);
        flock($handle, LOCK_UN);
        fclose($handle);

        $job = unserialize($serializedJob);

        return $job instanceof JobInterface ? $job : null;
    }
}
