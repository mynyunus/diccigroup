<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductEnglishTranslationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $translations = [
            'jus-arabic-gold' => [
                'name' => 'Arabic Gold Juice',
                'description' => 'Premium health drink made from selected ingredients from the Middle East. Rich in antioxidants and essential nutrients for your health and well-being.',
                'features' => [
                    'Authentic ingredients from the Middle East',
                    'Rich in antioxidants',
                    'Good for general health',
                    'No artificial preservatives',
                ],
                'hero_title' => 'Arabic Gold Juice',
                'hero_description' => 'Premium health drink made from selected ingredients from the Middle East. Rich in antioxidants and essential nutrients for your health and well-being.',
                'benefits' => [
                    'Boosts immune system',
                    'Improves digestion',
                    'Increases energy levels',
                    'Rich in vitamins and minerals',
                ],
                'usage_title' => 'How to Use',
                'usage_instructions' => [
                    'Shake well before use',
                    'Drink 1-2 bottles daily',
                    'Best consumed in the morning',
                    'Store in a cool, dry place',
                ],
                'purchase_title' => 'Purchase Options',
                'purchase_description' => 'Get your Arabic Gold Juice today from our trusted partners.',
            ],
            'arabic-gold-massage' => [
                'name' => 'Arabic Gold Massage',
                'description' => 'Premium massage product with special formula from the Middle East. Specially designed to relieve muscle pain, improve blood circulation, and provide a soothing effect.',
                'features' => [
                    'Traditional Middle Eastern formula',
                    'Relieves muscle pain',
                    'Improves blood circulation',
                    'Soothing effect',
                ],
                'hero_title' => 'Arabic Gold Massage',
                'hero_description' => 'Premium massage product with special formula from the Middle East. Specially designed to relieve muscle pain, improve blood circulation, and provide a soothing effect.',
                'benefits' => [
                    'Relieves muscle tension',
                    'Improves blood flow',
                    'Reduces inflammation',
                    'Promotes relaxation',
                ],
                'usage_title' => 'How to Use',
                'usage_instructions' => [
                    'Apply to affected area',
                    'Massage gently in circular motions',
                    'Use 2-3 times daily',
                    'Avoid contact with eyes',
                ],
                'purchase_title' => 'Purchase Options',
                'purchase_description' => 'Get your Arabic Gold Massage product today from our trusted partners.',
            ],
            'kurma-mariami' => [
                'name' => 'Mariami Dates',
                'description' => 'Premium high-quality dates rich in nutrients and fiber. Perfect for digestive health, boosting daily energy, and as a healthy snack.',
                'features' => [
                    'Premium high-quality dates',
                    'Rich in fiber and nutrients',
                    'Good for digestion',
                    'Natural energy source',
                ],
                'hero_title' => 'Mariami Dates',
                'hero_description' => 'Premium high-quality dates rich in nutrients and fiber. Perfect for digestive health, boosting daily energy, and as a healthy snack.',
                'benefits' => [
                    'Improves digestive health',
                    'Natural source of energy',
                    'Rich in dietary fiber',
                    'Contains essential vitamins',
                ],
                'usage_title' => 'How to Use',
                'usage_instructions' => [
                    'Enjoy as a healthy snack',
                    'Eat 3-5 dates daily',
                    'Can be consumed with meals',
                    'Store in a cool, dry place',
                ],
                'purchase_title' => 'Purchase Options',
                'purchase_description' => 'Get your Mariami Dates today from our trusted partners.',
            ],
        ];

        foreach ($translations as $slug => $translation) {
            $product = Product::where('slug', $slug)->first();
            
            if ($product) {
                // Get existing translations or create new ones
                $nameTranslations = $product->name_translations ?? [];
                $descriptionTranslations = $product->description_translations ?? [];
                $featuresTranslations = $product->features_translations ?? [];
                $heroTitleTranslations = $product->hero_title_translations ?? [];
                $heroDescriptionTranslations = $product->hero_description_translations ?? [];
                $benefitsTranslations = $product->benefits_translations ?? [];
                $usageTitleTranslations = $product->usage_title_translations ?? [];
                $usageInstructionsTranslations = $product->usage_instructions_translations ?? [];
                $purchaseTitleTranslations = $product->purchase_title_translations ?? [];
                $purchaseDescriptionTranslations = $product->purchase_description_translations ?? [];

                // Update with English translations
                $nameTranslations['en'] = $translation['name'];
                $descriptionTranslations['en'] = $translation['description'];
                $featuresTranslations['en'] = $translation['features'];
                $heroTitleTranslations['en'] = $translation['hero_title'];
                $heroDescriptionTranslations['en'] = $translation['hero_description'];
                $benefitsTranslations['en'] = $translation['benefits'];
                $usageTitleTranslations['en'] = $translation['usage_title'];
                $usageInstructionsTranslations['en'] = $translation['usage_instructions'];
                $purchaseTitleTranslations['en'] = $translation['purchase_title'];
                $purchaseDescriptionTranslations['en'] = $translation['purchase_description'];

                // Ensure Malay translations are preserved
                if (!isset($nameTranslations['ms'])) {
                    $nameTranslations['ms'] = $product->name;
                }
                if (!isset($descriptionTranslations['ms'])) {
                    $descriptionTranslations['ms'] = $product->description;
                }
                if (!isset($featuresTranslations['ms'])) {
                    $featuresTranslations['ms'] = $product->features ?? [];
                }
                if (!isset($heroTitleTranslations['ms'])) {
                    $heroTitleTranslations['ms'] = $product->hero_title ?? $product->name;
                }
                if (!isset($heroDescriptionTranslations['ms'])) {
                    $heroDescriptionTranslations['ms'] = $product->hero_description ?? $product->description;
                }
                if (!isset($benefitsTranslations['ms'])) {
                    $benefitsTranslations['ms'] = $product->benefits ?? [];
                }
                if (!isset($usageTitleTranslations['ms'])) {
                    $usageTitleTranslations['ms'] = $product->usage_title ?? 'Cara Penggunaan';
                }
                if (!isset($usageInstructionsTranslations['ms'])) {
                    $usageInstructionsTranslations['ms'] = $product->usage_instructions ?? [];
                }
                if (!isset($purchaseTitleTranslations['ms'])) {
                    $purchaseTitleTranslations['ms'] = $product->purchase_title ?? 'Pilihan Pembelian';
                }
                if (!isset($purchaseDescriptionTranslations['ms'])) {
                    $purchaseDescriptionTranslations['ms'] = $product->purchase_description ?? '';
                }

                // Update product
                $product->update([
                    'name_translations' => $nameTranslations,
                    'description_translations' => $descriptionTranslations,
                    'features_translations' => $featuresTranslations,
                    'hero_title_translations' => $heroTitleTranslations,
                    'hero_description_translations' => $heroDescriptionTranslations,
                    'benefits_translations' => $benefitsTranslations,
                    'usage_title_translations' => $usageTitleTranslations,
                    'usage_instructions_translations' => $usageInstructionsTranslations,
                    'purchase_title_translations' => $purchaseTitleTranslations,
                    'purchase_description_translations' => $purchaseDescriptionTranslations,
                ]);

                $this->command->info("Updated English translations for: {$product->name}");
            } else {
                $this->command->warn("Product not found: {$slug}");
            }
        }
    }
}

