<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Job;

class FixSalaryData extends Command
{
    protected $signature = 'jobs:fix-salary-data';
    protected $description = 'Fix salary data by removing formatting from existing records';

    public function handle()
    {
        $this->info('Starting salary data fix...');
        
        // Find jobs with formatted salaries (containing dots or commas)
        $jobs = Job::where('salary', 'LIKE', '%.%')
                   ->orWhere('salary', 'LIKE', '%,%')
                   ->get();
        
        $this->info("Found {$jobs->count()} jobs with formatted salary values.");
        
        $bar = $this->output->createProgressBar($jobs->count());
        $bar->start();
        
        foreach ($jobs as $job) {
            $oldSalary = $job->salary;
            // Remove all non-digit characters
            $newSalary = preg_replace('/\D/', '', $oldSalary);
            
            if ($newSalary !== $oldSalary) {
                $job->salary = $newSalary;
                $job->save();
                
                $this->line("\nJob ID {$job->id} - {$job->title}");
                $this->line("  Old: '{$oldSalary}' -> New: '{$newSalary}'");
            }
            
            $bar->advance();
        }
        
        $bar->finish();
        
        $this->newLine(2);
        $this->info('✅ All salary data has been fixed!');
        
        // Verify the fix
        $this->info('Verification:');
        $verifyJobs = Job::whereIn('id', $jobs->pluck('id'))->take(5)->get();
        
        foreach ($verifyJobs as $job) {
            $formatted = 'Rp ' . number_format((float)$job->salary, 0, ',', '.');
            $this->line("Job: {$job->title} | Salary: {$job->salary} | Display: {$formatted}");
        }
        
        return 0;
    }
}
