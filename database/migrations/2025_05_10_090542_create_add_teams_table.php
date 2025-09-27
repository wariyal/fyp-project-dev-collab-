<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
      Schema::create('add_teams', function (Blueprint $table) {
    $table->id();

    // Relations
    $table->foreignId('project_id')->constrained('add_projects')->onDelete('cascade');
    $table->foreignId('developer_id')->constrained('users')->onDelete('cascade');

    // Owner relation
    $table->foreignId('owner_id')->constrained('users')->onDelete('cascade'); // <-- Add this

    // Team info
    $table->string('role')->default('Contributor');
    $table->date('joining_date')->default(DB::raw('CURRENT_DATE'));
    $table->enum('status', ['active', 'deactive'])->default('active');

    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('add_teams');
    }
};
