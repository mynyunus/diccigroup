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
        if (Schema::hasTable('news')) {
            Schema::table('news', function (Blueprint $table) {
                $columnsToDrop = [];
                if (Schema::hasColumn('news', 'title_translations')) {
                    $columnsToDrop[] = 'title_translations';
                }
                if (Schema::hasColumn('news', 'excerpt_translations')) {
                    $columnsToDrop[] = 'excerpt_translations';
                }
                if (Schema::hasColumn('news', 'content_translations')) {
                    $columnsToDrop[] = 'content_translations';
                }
                if (!empty($columnsToDrop)) {
                    $table->dropColumn($columnsToDrop);
                }
            });
        }

        // Remove translation columns from products table
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                $columnsToDrop = [];
                if (Schema::hasColumn('products', 'name_translations')) {
                    $columnsToDrop[] = 'name_translations';
                }
                if (Schema::hasColumn('products', 'description_translations')) {
                    $columnsToDrop[] = 'description_translations';
                }
                if (Schema::hasColumn('products', 'intro_translations')) {
                    $columnsToDrop[] = 'intro_translations';
                }
                if (Schema::hasColumn('products', 'features_translations')) {
                    $columnsToDrop[] = 'features_translations';
                }
                if (!empty($columnsToDrop)) {
                    $table->dropColumn($columnsToDrop);
                }
            });
        }

        // Remove translation columns from subsidiary_services table
        if (Schema::hasTable('subsidiary_services')) {
            Schema::table('subsidiary_services', function (Blueprint $table) {
                $columnsToDrop = [];
                if (Schema::hasColumn('subsidiary_services', 'name_translations')) {
                    $columnsToDrop[] = 'name_translations';
                }
                if (Schema::hasColumn('subsidiary_services', 'description_translations')) {
                    $columnsToDrop[] = 'description_translations';
                }
                if (!empty($columnsToDrop)) {
                    $table->dropColumn($columnsToDrop);
                }
            });
        }

        // Remove translation columns from team_members table
        if (Schema::hasTable('team_members')) {
            Schema::table('team_members', function (Blueprint $table) {
                $columnsToDrop = [];
                if (Schema::hasColumn('team_members', 'name_translations')) {
                    $columnsToDrop[] = 'name_translations';
                }
                if (Schema::hasColumn('team_members', 'position_translations')) {
                    $columnsToDrop[] = 'position_translations';
                }
                if (Schema::hasColumn('team_members', 'description_translations')) {
                    $columnsToDrop[] = 'description_translations';
                }
                if (!empty($columnsToDrop)) {
                    $table->dropColumn($columnsToDrop);
                }
            });
        }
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
