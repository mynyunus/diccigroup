<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Remove translation columns from news table
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn('title_translations');
            $table->dropColumn('excerpt_translations');
            $table->dropColumn('content_translations');
        });

        // Remove translation columns from products table
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('name_translations');
            $table->dropColumn('description_translations');
            $table->dropColumn('intro_translations');
            $table->dropColumn('features_translations');
        });

        // Remove translation columns from subsidiary_services table
        Schema::table('subsidiary_services', function (Blueprint $table) {
            $table->dropColumn('name_translations');
            $table->dropColumn('description_translations');
        });

        // Remove translation columns from team_members table
        Schema::table('team_members', function (Blueprint $table) {
            $table->dropColumn('name_translations');
            $table->dropColumn('position_translations');
            $table->dropColumn('description_translations');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Re-add translation columns to news table
        Schema::table('news', function (Blueprint $table) {
            $table->json('title_translations')->nullable()->after('title');
            $table->json('excerpt_translations')->nullable()->after('excerpt');
            $table->json('content_translations')->nullable()->after('content');
        });

        // Re-add translation columns to products table
        Schema::table('products', function (Blueprint $table) {
            $table->json('name_translations')->nullable()->after('name');
            $table->json('description_translations')->nullable()->after('description');
            $table->json('intro_translations')->nullable()->after('intro');
            $table->json('features_translations')->nullable()->after('features');
        });

        // Re-add translation columns to subsidiary_services table
        Schema::table('subsidiary_services', function (Blueprint $table) {
            $table->json('name_translations')->nullable()->after('name');
            $table->json('description_translations')->nullable()->after('description');
        });

        // Re-add translation columns to team_members table
        Schema::table('team_members', function (Blueprint $table) {
            $table->json('name_translations')->nullable()->after('name');
            $table->json('position_translations')->nullable()->after('position');
            $table->json('description_translations')->nullable()->after('description');
        });
    }
};
