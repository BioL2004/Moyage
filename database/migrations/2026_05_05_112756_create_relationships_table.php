<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('relationships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Der Follower / Freund
            $table->foreignId('target_id')->constrained('users')->onDelete('cascade'); // Das Profil

            // Typ: 'subscriber', 'friend', 'family'
            $table->string('type')->default('subscriber');

            $table->timestamps();

            // Verhindert doppelte Einträge
            $table->unique(['user_id', 'target_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('relationships');
    }
};
