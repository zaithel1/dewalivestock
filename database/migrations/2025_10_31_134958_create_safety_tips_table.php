<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('safety_tips', function (Blueprint $table) {
            $table->id();
            $table->string('tip'); // Each safety tip
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('safety_tips');
    }
};
