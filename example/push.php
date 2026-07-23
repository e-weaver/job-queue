<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/jobs/LogMessageJob.php';

use Eweaver\JobQueue\Drivers\FileQueue;
use Eweaver\JobQueue\Example\Jobs\LogMessageJob;

// Initialize the queue storage
$queue = new FileQueue(__DIR__ . '/storage');
$logFile = __DIR__ . '/output.log';

echo "Pushing 5 slow jobs to the background queue...\n";
$start = microtime(true);

for ($i = 1; $i <= 5; $i++) {
    // We instantiate the job with data. The FileQueue will SERIALIZE this object!
    $job = new LogMessageJob("This is heavy background task #{$i}", $logFile);
    
    // Push to queue
    $queue->push($job);
}

$end = microtime(true);
$timeTaken = round($end - $start, 4);

echo "✅ Successfully queued 5 jobs in {$timeTaken} seconds!\n";
echo "Notice how fast this script finished? The heavy work is waiting for the worker.\n";
