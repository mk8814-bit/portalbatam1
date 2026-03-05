<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('destination_id')->constrained()->onDelete('cascade');
            $table->foreignId('payment_id')->constrained()->onDelete('cascade');
            $table->integer('rating')->default(5);
            $table->text('review')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'payment_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
