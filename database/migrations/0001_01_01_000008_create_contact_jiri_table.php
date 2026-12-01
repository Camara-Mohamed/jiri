<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_jiri', function (Blueprint $table) {
            $table->foreignUuid('contact_id')->constrained('contacts')->cascadeOnDelete();
            $table->foreignUuid('jiri_id')->constrained('jiris')->cascadeOnDelete();
            $table->string('role');
            $table->timestamps();

            $table->primary(['contact_id', 'jiri_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_jiri');
    }
};
