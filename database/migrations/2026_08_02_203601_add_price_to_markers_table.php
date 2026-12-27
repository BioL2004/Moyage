<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('markers', function (Blueprint $table) {
            $table->decimal('min_price', 8, 2)->nullable()->after('max_s');
            $table->decimal('max_price', 8, 2)->nullable()->after('min_price');
        });
    }

    public function down(): void
    {
        Schema::table('markers', function (Blueprint $table) {
            $table->dropColumn(['min_price', 'max_price']);
        });
    }
};
