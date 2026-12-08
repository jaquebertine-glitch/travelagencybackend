<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Une seule table pour les excursions et les circuits (colonne `type`).
     * Tous les textes sont bilingues : {"fr": "...", "en": "..."}.
     */
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('type', 16)->index(); // excursion | circuit
            $table->string('slug')->unique();

            $table->json('name');
            $table->json('description');
            $table->json('place')->nullable();   // excursion : lieu
            $table->json('route')->nullable();   // circuit : étapes [{fr,en}, ...]
            $table->json('tag')->nullable();     // circuit : Terre / Mer / Tout compris

            $table->string('duration', 8)->nullable(); // half | full (excursion)
            $table->string('kind', 8)->nullable();     // terre | mer (excursion)
            $table->unsignedTinyInteger('days')->nullable(); // circuit

            $table->string('image')->nullable();
            $table->json('gallery')->nullable();

            // Tarifs en euros : par personne (price), groupe privé (private_price)
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('private_price', 10, 2)->nullable();
            $table->json('price_note')->nullable();
            $table->json('slots')->nullable(); // ["09:00", "14:00"]

            $table->json('facts')->nullable();       // [{label:{fr,en}, value:{fr,en}}]
            $table->json('highlights')->nullable();  // [{fr,en}]
            $table->json('stops')->nullable();       // programme : [{title:{fr,en}, text:{fr,en}}]
            $table->json('included')->nullable();
            $table->json('excluded')->nullable();
            $table->json('notes')->nullable();
            $table->json('bring')->nullable();

            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('activity_category', function (Blueprint $table) {
            $table->foreignId('activity_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_primary')->default(false);
            $table->primary(['activity_id', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_category');
        Schema::dropIfExists('activities');
    }
};
