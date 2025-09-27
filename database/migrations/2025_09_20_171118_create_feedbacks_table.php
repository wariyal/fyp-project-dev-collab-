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
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();
              // Relations
            $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('contributor_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('project_id')->constrained('add_projects')->onDelete('cascade');
            $table->foreignId('task_id')->constrained('add_tasks')->onDelete('cascade');

            // Feedback fields
            $table->text('feedback')->nullable();
            $table->unsignedTinyInteger('rating')->comment('1 to 5 stars');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedbacks');
    }
};
