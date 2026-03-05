<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tour_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_guide_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('payment_id')->constrained()->onDelete('cascade');
            $table->foreignId('destination_id')->constrained()->onDelete('cascade');
            $table->string('tourist_name');
            $table->date('visit_date');
            $table->string('working_hours');
            $table->decimal('guide_fee', 12, 2);
            $table->text('message')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_notifications');
    }
};
