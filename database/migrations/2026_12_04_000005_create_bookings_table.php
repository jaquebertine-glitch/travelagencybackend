<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 24)->unique(); // LH-261204-AB12

            $table->foreignId('activity_id')->constrained()->restrictOnDelete();
            $table->string('formula', 10)->default('shared'); // shared | private
            $table->date('travel_date')->index();
            $table->string('slot', 5)->nullable();
            $table->unsignedTinyInteger('travellers');

            // Tarif calculé côté serveur au moment de la demande
            $table->decimal('unit_price', 10, 2)->nullable();
            $table->decimal('total', 10, 2)->nullable();
            $table->string('currency', 3)->default('EUR');

            $table->string('status', 12)->default('pending')->index();

            $table->string('first_name', 80);
            $table->string('last_name', 80);
            $table->string('email')->index();
            $table->string('phone', 30);
            $table->string('hotel');
            $table->text('notes')->nullable();
            $table->string('locale', 2)->default('fr');

            $table->text('admin_note')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
