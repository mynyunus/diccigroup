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
        Schema::table('products', function (Blueprint $table) {
            // Sales page fields
            $table->text('hero_title')->nullable()->after('intro');
            $table->text('hero_description')->nullable()->after('hero_title');
            $table->json('benefits')->nullable()->after('hero_description');
            $table->text('usage_title')->nullable()->after('benefits');
            $table->json('usage_instructions')->nullable()->after('usage_title');
            $table->text('purchase_title')->nullable()->after('usage_instructions');
            $table->text('purchase_description')->nullable()->after('purchase_title');
            $table->string('website_url')->nullable()->after('purchase_description');
            $table->string('tiktok_url')->nullable()->after('website_url');
            $table->string('shopee_url')->nullable()->after('tiktok_url');
            
            // Translation columns for sales page
            $table->json('hero_title_translations')->nullable()->after('hero_title');
            $table->json('hero_description_translations')->nullable()->after('hero_description');
            $table->json('benefits_translations')->nullable()->after('benefits');
            $table->json('usage_title_translations')->nullable()->after('usage_title');
            $table->json('usage_instructions_translations')->nullable()->after('usage_instructions');
            $table->json('purchase_title_translations')->nullable()->after('purchase_title');
            $table->json('purchase_description_translations')->nullable()->after('purchase_description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'hero_title',
                'hero_description',
                'benefits',
                'usage_title',
                'usage_instructions',
                'purchase_title',
                'purchase_description',
                'website_url',
                'tiktok_url',
                'shopee_url',
                'hero_title_translations',
                'hero_description_translations',
                'benefits_translations',
                'usage_title_translations',
                'usage_instructions_translations',
                'purchase_title_translations',
                'purchase_description_translations',
            ]);
        });
    }
};
