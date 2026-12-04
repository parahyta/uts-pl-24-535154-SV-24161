<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_materials', function (Blueprint $table) {
            $table->id();

            $table->foreignId('craft_project_id')
                ->constrained('craft_projects')
                ->cascadeOnDelete();

            $table->string('name', 100);

            $table->timestamps();

            $table->unique(['craft_project_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_materials');
    }
};
