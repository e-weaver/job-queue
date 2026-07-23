<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/jobs/LogMessageJob.php'; // Important: Worker needs to know about the Job classes

use Eweaver\JobQueue\Drivers\FileQueue;
use Eweaver\JobQueue\Worker;

// Initialize the queue storage (must match where push.php saves them)
$queue = new FileQueue(__DIR__ . '/storage');

// Initialize the worker daemon
$worker = new Worker($queue);

// Start the loop (pass true to stop when the queue is empty for testing)
$worker->start(true);
