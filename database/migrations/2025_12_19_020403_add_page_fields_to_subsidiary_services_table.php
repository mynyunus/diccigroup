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
        Schema::table('subsidiary_services', function (Blueprint $table) {
            // Hero section
            $table->text('hero_subtitle')->nullable()->after('description');
            $table->text('hero_title')->nullable()->after('hero_subtitle');
            $table->text('hero_description')->nullable()->after('hero_title');
            
            // Role & Focus section
            $table->text('role_focus_title')->nullable()->after('hero_description');
            $table->text('role_focus_description')->nullable()->after('role_focus_title');
            $table->json('role_focus_items')->nullable()->after('role_focus_description');
            
            // Company Summary section
            $table->text('company_summary_title')->nullable()->after('role_focus_items');
            $table->json('company_summary_items')->nullable()->after('company_summary_title');
            $table->text('company_summary_footer')->nullable()->after('company_summary_items');
            
            // Organization Chart section
            $table->text('org_chart_title')->nullable()->after('company_summary_footer');
            $table->json('org_chart_items')->nullable()->after('org_chart_title');
            
            // CTA section
            $table->text('cta_title')->nullable()->after('org_chart_items');
            $table->text('cta_description')->nullable()->after('cta_title');
            $table->string('cta_button_text')->nullable()->after('cta_description');
            
            // Translation columns
            $table->json('hero_subtitle_translations')->nullable()->after('hero_subtitle');
            $table->json('hero_title_translations')->nullable()->after('hero_title');
            $table->json('hero_description_translations')->nullable()->after('hero_description');
            $table->json('role_focus_title_translations')->nullable()->after('role_focus_title');
            $table->json('role_focus_description_translations')->nullable()->after('role_focus_description');
            $table->json('role_focus_items_translations')->nullable()->after('role_focus_items');
            $table->json('company_summary_title_translations')->nullable()->after('company_summary_title');
            $table->json('company_summary_items_translations')->nullable()->after('company_summary_items');
            $table->json('company_summary_footer_translations')->nullable()->after('company_summary_footer');
            $table->json('org_chart_title_translations')->nullable()->after('org_chart_title');
            $table->json('org_chart_items_translations')->nullable()->after('org_chart_items');
            $table->json('cta_title_translations')->nullable()->after('cta_title');
            $table->json('cta_description_translations')->nullable()->after('cta_description');
            $table->json('cta_button_text_translations')->nullable()->after('cta_button_text');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subsidiary_services', function (Blueprint $table) {
            $table->dropColumn([
                'hero_subtitle',
                'hero_title',
                'hero_description',
                'role_focus_title',
                'role_focus_description',
                'role_focus_items',
                'company_summary_title',
                'company_summary_items',
                'company_summary_footer',
                'org_chart_title',
                'org_chart_items',
                'cta_title',
                'cta_description',
                'cta_button_text',
                'hero_subtitle_translations',
                'hero_title_translations',
                'hero_description_translations',
                'role_focus_title_translations',
                'role_focus_description_translations',
                'role_focus_items_translations',
                'company_summary_title_translations',
                'company_summary_items_translations',
                'company_summary_footer_translations',
                'org_chart_title_translations',
                'org_chart_items_translations',
                'cta_title_translations',
                'cta_description_translations',
                'cta_button_text_translations',
            ]);
        });
    }
};
