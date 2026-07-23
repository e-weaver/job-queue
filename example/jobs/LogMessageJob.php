<?php

namespace Eweaver\JobQueue\Example\Jobs;

use Eweaver\JobQueue\Contracts\JobInterface;

class LogMessageJob implements JobInterface
{
    protected string $message;
    protected string $logFile;

    public function __construct(string $message, string $logFile)
    {
        $this->message = $message;
        $this->logFile = $logFile;
    }

    public function handle(): void
    {
        // Simulate a slow, blocking task (like sending an email or generating a PDF)
        sleep(2);
        
        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[{$timestamp}] {$this->message}\n";
        
        file_put_contents($this->logFile, $logEntry, FILE_APPEND | LOCK_EX);
    }
}
