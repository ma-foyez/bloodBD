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
            $table->index('name', 'divisions_name_index');
        });

        Schema::table('districts', function (Blueprint $table) {
            $table->index('name', 'districts_name_index');
        });

        Schema::table('areas', function (Blueprint $table) {
            $table->index('name', 'areas_name_index');
        });

        Schema::table('unions', function (Blueprint $table) {
            $table->index('name', 'unions_name_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('divisions', function (Blueprint $table) {
            $table->dropIndex('divisions_name_index');
        });

        Schema::table('districts', function (Blueprint $table) {
            $table->dropIndex('districts_name_index');
        });

        Schema::table('areas', function (Blueprint $table) {
            $table->dropIndex('areas_name_index');
        });

        Schema::table('unions', function (Blueprint $table) {
            $table->dropIndex('unions_name_index');
        });
    }
};
