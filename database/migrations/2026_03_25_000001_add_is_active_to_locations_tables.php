<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('divisions', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('url');
        });

        Schema::table('districts', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('url');
        });

        Schema::table('areas', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('url');
        });

        Schema::table('unions', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('divisions', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });

        Schema::table('districts', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });

        Schema::table('areas', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });

        Schema::table('unions', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};
