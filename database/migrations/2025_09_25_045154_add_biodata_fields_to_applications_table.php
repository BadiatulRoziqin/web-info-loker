<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            // Biodata fields
            $table->string('full_name')->nullable();
            $table->string('phone')->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['laki-laki', 'perempuan'])->nullable();
            $table->text('address')->nullable();
            $table->string('education_level')->nullable();
            $table->string('institution')->nullable();
            $table->string('major')->nullable();
            $table->year('graduation_year')->nullable();
            
            // Experience fields
            $table->json('work_experience')->nullable(); // Store as JSON array
            $table->text('skills')->nullable();
            $table->text('cover_letter')->nullable();
            
            // Additional fields
            $table->string('expected_salary')->nullable();
            $table->date('available_start_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn([
                'full_name', 'phone', 'birth_date', 'gender', 'address',
                'education_level', 'institution', 'major', 'graduation_year',
                'work_experience', 'skills', 'cover_letter',
                'expected_salary', 'available_start_date'
            ]);
        });
    }
};
