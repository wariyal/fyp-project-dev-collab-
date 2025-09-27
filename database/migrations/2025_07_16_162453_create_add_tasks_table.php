<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('add_tasks', function (Blueprint $table) {
            $table->id();

            // Foreign keys
            $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('project_id')->constrained('add_projects')->onDelete('cascade');
            $table->foreignId('team_id')->constrained('add_teams')->onDelete('cascade');

            // Task details
            $table->string('title');
            $table->text('description')->nullable();
            $table->timestamp('assigned_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('deadline')->nullable();

            // Status
            $table->enum('status', ['pending', 'completed', 'overdue'])->default('pending');
            $table->string('submitted_file')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('add_tasks');
    }
};
