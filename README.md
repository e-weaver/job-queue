<div align="center">
  <h1>⚙️ PHP Background Job Queue</h1>
  <p><strong>A lightweight package to push slow, long-running tasks into the background, keeping your web requests blazing fast.</strong></p>
</div>

---

## 🌟 Why use this package?

Long-running tasks (like resizing images, generating PDFs, or sending bulk emails) block the PHP web request, leading to extremely slow page loads for your users.

This package solves this by allowing your web request to push a "Job" to a queue instantly (taking 0.005 seconds), while a separate background Worker processes the heavy lifting asynchronously.

### Features
- **File Storage:** Zero dependencies. Safely stores serialized jobs in local files using non-blocking locks (`LOCK_NB`) so multiple workers can safely process jobs concurrently without overlap.
- **Redis Storage:** Blazing-fast distributed job queue using native PHP Redis or Predis.
- **State Preservation:** Jobs are natively serialized, meaning any data you pass into the Job's constructor is perfectly preserved when the worker executes it days later.
- **CPU Optimized:** Workers gracefully `sleep` when idle to prevent CPU thrashing.

---

## 📦 Installation

```bash
composer require e-weaver/job-queue
```

---

## 🚀 Quick Start

### 1. Create a Job
Implement the `JobInterface`. Any properties you set in the constructor will be saved.

```php
use Eweaver\JobQueue\Contracts\JobInterface;

class SendWelcomeEmailJob implements JobInterface
{
    private string $emailAddress;

    public function __construct(string $emailAddress)
    {
        $this->emailAddress = $emailAddress;
    }

    public function handle(): void
    {
        // ... Send the email using SMTP (Takes 2-3 seconds)
        mail($this->emailAddress, "Welcome!", "Thanks for joining.");
    }
}
```

### 2. Push the Job (From your Web Request)
When the user submits the registration form, push the job to the queue. The page loads instantly!

```php
use Eweaver\JobQueue\Drivers\FileQueue;

// Initialize the queue
$queue = new FileQueue(__DIR__ . '/storage/queue');

// Push the heavy job to the background
$queue->push(new SendWelcomeEmailJob('user@example.com'));

echo "Registration successful!"; // Finishes in 0.005s
```

### 3. Run the Worker (In your Server Background)
Run this script from your terminal (e.g. `php worker.php`). It will run forever, picking up jobs as soon as they are pushed.

```php
use Eweaver\JobQueue\Drivers\FileQueue;
use Eweaver\JobQueue\Worker;

// Connect to the SAME queue
$queue = new FileQueue(__DIR__ . '/storage/queue');

// Start the daemon
$worker = new Worker($queue);
$worker->start();
```

---

## 🛠️ Using Redis (High Performance)

Instead of `FileQueue`, simply inject `RedisQueue`:

```php
use Eweaver\JobQueue\Drivers\RedisQueue;

$redis = new Predis\Client();
$queue = new RedisQueue($redis, 'my_app_jobs');

$queue->push(new SendWelcomeEmailJob('user@example.com'));
```
