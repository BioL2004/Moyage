<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('markers', function (Blueprint $table) {
            $table->id();

            // Beziehung
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Grunddaten
            $table->enum('type', ['private', 'activity', 'event']);
            $table->string('name');
            $table->string('image')->nullable();

            // Adresse (Eingabe)
            $table->string('city')->nullable();
            $table->string('plz', 10)->nullable();
            $table->string('street')->nullable();
            $table->string('nr', 10)->nullable();

            // Koordinaten (aus Nominatim)
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();

            // Region (aus Koordinaten abgeleitet)
            $table->string('bundesland')->nullable();
            $table->string('landkreis')->nullable();

            // Zeitraum
            $table->dateTime('from_d');
            $table->dateTime('to_d');

            // Zusatzinfos (nur Treffen/Veranstaltung)
            $table->string('link')->nullable();
            $table->integer('min_s')->nullable();
            $table->integer('max_s')->nullable();
            $table->string('other_tags')->nullable();
            $table->json('event_types')->nullable(); // Checkboxen als JSON-Array

            // Beschreibung
            $table->text('description', 400)->nullable();
            $table->string('hashtags', 100)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('markers');
    }
};
