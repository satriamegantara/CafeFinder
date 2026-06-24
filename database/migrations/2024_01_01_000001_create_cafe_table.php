<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cafes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address');
            $table->string('city');
            $table->string('maps_url')->nullable();
            $table->string('phone', 20)->nullable();
            $table->text('description')->nullable();
            $table->decimal('average_rating', 3, 2)->default(0);
            $table->integer('review_count')->default(0);
            $table->enum('price_range', ['<Rp25.000', 'Rp25.000-Rp50.000', 'Rp50.000-Rp100.000', '>Rp100.000'])->default('Rp25.000-Rp50.000');
            $table->string('vibe')->nullable();
            $table->string('opening_hours')->nullable();
            $table->string('image')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cafes');
    }
};
