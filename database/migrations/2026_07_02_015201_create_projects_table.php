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
        $table->string('client_name');
        $table->string('project_name');

        // Enum values
        $table->string('platform');
        $table->string('status')->default('Planning');
        $table->string('priority')->default('Medium');

        // Relationships
        $table->foreignId('assigned_to')
            ->nullable()
            ->constrained('users')
            ->nullOnDelete();

        $table->foreignId('created_by')
            ->constrained('users')
            ->cascadeOnDelete();

        // Dates
        $table->date('start_date')->nullable();

        $table->date('completed_date')->nullable();

        // Auto calculated later
        $table->unsignedTinyInteger('progress')
            ->default(0);

        // Optional Notes
        $table->longText('notes')->nullable();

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
