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
            $table->string('name');
            $table->text('measurements');
            $table->foreignId('material_id')->constrained('materials');
            $table->boolean('project_accepted')->default(false);
            $table->foreignId('requester_id')->constrained('users');
            $table->foreignId('contractor_id')->nullable()->constrained('users');
            $table->float('cost')->nullable();
            $table->boolean('cost_accepted')->default(false);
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
