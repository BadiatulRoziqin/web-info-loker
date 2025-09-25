<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Job;

echo "=== DEBUGGING SALARY VALUES ===\n\n";

$jobs = Job::with('company')->where('status', 'aktif')->take(10)->get();

foreach ($jobs as $job) {
    echo "Job ID: " . $job->id . "\n";
    echo "Title: " . $job->title . "\n";
    echo "Company: " . $job->company->name . "\n";
    echo "Salary Raw: '" . $job->salary . "'\n";
    echo "Salary Type: " . gettype($job->salary) . "\n";
    echo "Salary Length: " . strlen($job->salary) . "\n";
    echo "Salary as Float: " . (float)$job->salary . "\n";
    echo "Formatted: Rp " . number_format((float)$job->salary, 0, ',', '.') . "\n";
    echo "Created: " . $job->created_at . "\n";
    echo "---\n\n";
}
