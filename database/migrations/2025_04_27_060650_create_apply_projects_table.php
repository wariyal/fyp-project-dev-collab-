<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('apply_projects', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->foreignId('add_project_id')->constrained('add_projects')->onDelete('cascade');
            $table->foreignId('developer_id')->constrained('users')->onDelete('cascade');

            // Project details (snapshot at time of application)
            $table->string('project_name');
            $table->string('project_porposal');
            $table->string('project_language');
            $table->string('project_skill');
            $table->string('project_duration');
            $table->string('profile_link');

            // Apply timestamps
            $table->timestamp('project_apply_date')->useCurrent();
            $table->timestamp('project_apply_time')->useCurrent();

            // Status
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apply_projects');
    }
};