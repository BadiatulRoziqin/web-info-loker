<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Job;

echo "=== FIXING SALARY DATA DIRECTLY ===\n\n";

// Get all jobs with formatted salaries
$jobs = Job::where('salary', 'LIKE', '%.%')->get();

echo "Found " . $jobs->count() . " jobs with formatted salary values:\n\n";

foreach ($jobs as $job) {
    $oldSalary = $job->salary;
    // Remove all non-digit characters (dots, commas, spaces)
    $newSalary = preg_replace('/\D/', '', $oldSalary);
    
    echo "Job ID: " . $job->id . " - " . $job->title . "\n";
    echo "  Old: '" . $oldSalary . "'\n";
    echo "  New: '" . $newSalary . "'\n";
    
    // Update the job
    $job->salary = $newSalary;
    $job->save();
    
    echo "  ✅ Updated!\n\n";
}

echo "=== VERIFICATION ===\n\n";

// Verify by getting some sample jobs
$sampleJobs = Job::where('status', 'aktif')->take(5)->get();

foreach ($sampleJobs as $job) {
    echo "ID: " . $job->id . " - " . $job->title . "\n";
    echo "  Raw Salary: '" . $job->salary . "'\n";
    echo "  As Float: " . (float)$job->salary . "\n";
    echo "  Display: Rp " . number_format((float)$job->salary, 0, ',', '.') . "\n\n";
}

echo "✅ Salary fix completed!\n";
