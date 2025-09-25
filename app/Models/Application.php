<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'user_id',
        'cv_file',
        'status',
    ];

    /**
     * Get the job that the application belongs to.
     */
    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    /**
     * Get the user (jobseeker) that owns the application.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
