<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_project', function (Blueprint $table) {
            $table->foreignUuid('contact_id')->constrained('contacts')->cascadeOnDelete();
            $table->foreignUuid('project_id')->constrained('projects')->cascadeOnDelete();
            $table->string('github_url')->nullable();
            $table->string('figma_url')->nullable();
            $table->string('site_url')->nullable();
            $table->string('documentation_url')->nullable();
            $table->string('other_url')->nullable();
            $table->timestamps();

            $table->primary(['contact_id', 'project_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_project');
    }
};
