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
        Schema::create('task_submissions', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('owner_id')->constrained('users')->onDelete('cascade'); // Project owner
            $table->foreignId('contributor_id')->constrained('users')->onDelete('cascade'); // Developer
            
            $table->foreignId('project_id')->constrained('add_projects')->onDelete('cascade');
            $table->foreignId('task_id')->constrained('add_tasks')->onDelete('cascade');

            $table->text('task_details')->nullable();
            $table->string('zip_file')->nullable();
            $table->enum('status', ['pending', 'reviewed'])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_submissions');
    }
};
