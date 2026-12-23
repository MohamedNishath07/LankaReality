<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_requests', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique();
            $table->string('seller_name');
            $table->string('seller_email');
            $table->string('seller_phone');
            $table->string('seller_whatsapp')->nullable();
            $table->string('property_title');
            $table->enum('category', ['land', 'house', 'apartment', 'commercial', 'other']);
            $table->enum('purpose', ['sale', 'rent']);
            $table->unsignedBigInteger('price');
            $table->text('description');
            $table->text('additional_features')->nullable();
            $table->foreignId('province_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('district_id')->nullable()->constrained()->onDelete('set null');
            $table->string('city')->nullable();
            $table->text('address')->nullable();
            $table->string('google_maps_location')->nullable();
            $table->decimal('land_size', 10, 2)->nullable();
            $table->decimal('building_size', 10, 2)->nullable();
            $table->unsignedTinyInteger('bedrooms')->nullable();
            $table->unsignedTinyInteger('bathrooms')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->foreignId('property_id')->nullable()->constrained('properties')->onDelete('set null');
            $table->timestamps();

            $table->index('status');
            $table->index('reference_number');
            $table->index('property_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_requests');
    }
};
