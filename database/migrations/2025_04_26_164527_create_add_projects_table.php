<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('add_projects', function (Blueprint $table) {
            $table->id();

            // Owner of the project
            $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');

            $table->string('project_name');
            $table->string('project_type');
            $table->string('project_language')->nullable();
            $table->text('project_description');
            $table->string('project_status')->default('pending');
            $table->string('project_team')->nullable();
            $table->string('project_duration');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('add_projects');
    }
};
