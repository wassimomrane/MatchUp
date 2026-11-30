<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complexes', function (Blueprint $table) {
            $table->string('image')->nullable()->after('description');
        });

        Schema::table('fields', function (Blueprint $table) {
            $table->string('image')->nullable()->after('default_hourly_rate');
        });
    }

    public function down(): void
    {
        Schema::table('complexes', function (Blueprint $table) {
            $table->dropColumn('image');
        });

        Schema::table('fields', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};
