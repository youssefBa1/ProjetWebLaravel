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
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('external_id');
            $table->string('api_source', 50);
            $table->string('title');
            $table->string('type', 20);
            $table->text('description');
            $table->string('image_url', 2048);
            $table->date('release_date');
            $table->timestamps();
            $table->unique(['api_source', 'type', 'external_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
