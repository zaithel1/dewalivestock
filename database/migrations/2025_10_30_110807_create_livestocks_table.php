<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('livestocks', function (Blueprint $table) {
            $table->id();

            // 🔗 Foreign Keys
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('breed_id')->nullable()->constrained()->nullOnDelete();

            // 🐄 Basic Livestock Details
            $table->string('name'); // livestock name
            $table->string('slug')->unique();
            $table->integer('age')->nullable(); // in years
            $table->string('gender', 10)->nullable();
            $table->decimal('weight', 8, 2)->nullable(); // in kg
            $table->string('color')->nullable();

            // 🩺 Health & Description
            $table->string('health_status')->nullable(); 
            $table->string('main_vaccines')->nullable();
            $table->text('description')->nullable();

            // 💰 Pricing & Negotiation
            $table->decimal('price', 10, 2);
            $table->decimal('discount_price', 10, 2)->nullable();
            $table->boolean('negotiable')->default(false);
            $table->string('availability_status')->default('available'); // available | sold | pending

            // 📍 Location Info
            $table->string('county')->nullable();
            $table->string('sub_county')->nullable();
            $table->string('location')->nullable();
            $table->string('address')->nullable();

            // 🏷️ Listing Flags
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_discounted')->default(false);

            // 🖼️ Media
            $table->string('cover_image')->nullable();
            $table->json('gallery_images')->nullable();

            // 👁️ Engagement
            $table->unsignedInteger('views')->default(0);

            // ⏰ Timestamps
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('livestocks');
    }
};
