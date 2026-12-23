<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_request_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_request_id')->constrained()->onDelete('cascade');
            $table->string('image_path');
            $table->boolean('is_main')->default(false);
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('property_request_id');
            $table->index('is_main');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_request_images');
    }
};
