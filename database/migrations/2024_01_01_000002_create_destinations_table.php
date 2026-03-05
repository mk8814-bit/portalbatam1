<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('location');
            $table->string('category');
            $table->string('image')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->integer('quota')->default(100);
            $table->integer('quota_used')->default(0);
            $table->decimal('tour_guide_fee', 12, 2)->default(0);
            $table->string('operating_hours')->default('08:00 - 17:00');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};
