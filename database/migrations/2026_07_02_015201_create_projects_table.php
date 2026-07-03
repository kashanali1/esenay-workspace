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
    Schema::create('projects', function (Blueprint $table) {

    $table->id();

    // Basic Information
    $table->string('name');
    $table->string('client_name');

    // Project Details
    $table->string('platform');
    $table->string('status')->default('Pending');
    $table->string('priority')->default('Medium');

    // Dates
    $table->date('deadline')->nullable();

    // Description
    $table->longText('description')->nullable();

    // Progress
    $table->unsignedTinyInteger('progress')->default(0);

    // Relationships
    $table->foreignId('assigned_to')
        ->nullable()
        ->constrained('users')
        ->nullOnDelete();

    $table->foreignId('created_by')
        ->constrained('users')
        ->cascadeOnDelete();

    $table->timestamps();

});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
