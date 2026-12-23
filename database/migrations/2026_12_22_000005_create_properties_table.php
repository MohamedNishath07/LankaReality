<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('reference_number')->unique();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('category', ['land', 'house', 'apartment', 'commercial', 'other']);
            $table->enum('purpose', ['sale', 'rent']);
            $table->unsignedBigInteger('price');
            $table->text('description');
            $table->foreignId('province_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('district_id')->nullable()->constrained()->onDelete('set null');
            $table->string('city')->nullable();
            $table->text('address')->nullable();
            $table->string('google_maps_location')->nullable();
            $table->decimal('land_size', 10, 2)->nullable();
            $table->decimal('building_size', 10, 2)->nullable();
            $table->unsignedTinyInteger('bedrooms')->nullable();
            $table->unsignedTinyInteger('bathrooms')->nullable();
            $table->json('features')->nullable();
            $table->boolean('is_published')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->enum('status', ['published', 'unpublished', 'sold', 'rented', 'reserved'])->default('unpublished');
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index('category');
            $table->index('purpose');
            $table->index('price');
            $table->index('province_id');
            $table->index('district_id');
            $table->index('is_published');
            $table->index('is_featured');
            $table->index('status');
            $table->index('slug');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
