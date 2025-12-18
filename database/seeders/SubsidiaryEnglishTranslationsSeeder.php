<?php

namespace Database\Seeders;

use App\Models\SubsidiaryService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubsidiaryEnglishTranslationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $translations = [
            'subsidiaries.flux' => [
                'name' => 'Dicci Flux',
                'description' => 'Specialized in marketing and remarketing all products from Dicci Group. Our professional marketing team ensures our products reach the right customers with effective marketing strategies.',
                'hero_subtitle' => 'Dicci Group Subsidiary',
                'hero_title' => 'Dicci Flux',
                'hero_description' => 'Dicci Flux is a strategic marketing unit under Dicci Group that focuses on branding, digital campaigns, and marketing communications for all our health products.',
                'role_focus_title' => 'Role & Focus of Dicci Flux',
                'role_focus_description' => 'Dicci Flux is responsible for ensuring every Dicci Group product is presented in a professional, convincing, and close to customers\' hearts. This team manages the entire marketing journey – from strategy, creativity to campaign execution.',
                'role_focus_items' => [
                    'Planning digital and offline marketing strategies for Dicci Group products.',
                    'Developing creative materials such as visuals, copywriting, and promotional videos.',
                    'Analyzing campaign performance to ensure optimal marketing ROI.',
                    'Coordinating promotional activities with partners, agents, and customer communities.',
                ],
                'company_summary_title' => 'Company Summary',
                'company_summary_items' => [
                    ['label' => 'Parent Company', 'value' => 'Dicci Group Sdn Bhd'],
                    ['label' => 'Focus', 'value' => 'Marketing & Branding'],
                    ['label' => 'Channels', 'value' => 'Digital, Social Media, Offline'],
                ],
                'company_summary_footer' => 'Delivering Dicci Group product stories in a consistent, impactful, and valuable way.',
                'org_chart_title' => 'Dicci Flux Organization Chart',
                'org_chart_items' => [
                    [
                        'unit_title' => '',
                        'position_title' => 'Head of Dicci Flux',
                        'position_description' => 'Determining the overall marketing strategy direction of Dicci Group.',
                    ],
                    [
                        'unit_title' => 'Strategy Unit',
                        'position_title' => 'Campaign Planning',
                        'position_description' => 'Analyzing the market, identifying customer personas, and designing campaigns.',
                    ],
                    [
                        'unit_title' => 'Creative Unit',
                        'position_title' => 'Design & Content',
                        'position_description' => 'Producing visuals, videos, and copywriting aligned with Dicci Group\'s identity.',
                    ],
                    [
                        'unit_title' => 'Performance Unit',
                        'position_title' => 'Analytics & Optimization',
                        'position_description' => 'Monitoring campaign data and suggesting continuous improvements.',
                    ],
                ],
                'cta_title' => 'Want to collaborate with Dicci Flux?',
                'cta_description' => 'If you have marketing collaboration proposals, joint branding, or community campaigns, the Dicci Flux team is ready to listen and discuss.',
                'cta_button_text' => 'Contact Us',
            ],
            'subsidiaries.impact' => [
                'name' => 'Dicci Impact',
                'description' => 'Specialized in managing all sellers or networking of Dicci Group. We provide support and training to our network sellers to ensure they succeed in their business.',
                'hero_subtitle' => 'Dicci Group Subsidiary',
                'hero_title' => 'Dicci Impact',
                'hero_description' => 'Dicci Impact is dedicated to building and maintaining a strong network of sellers and partners who represent Dicci Group products.',
                'role_focus_title' => 'Role & Focus of Dicci Impact',
                'role_focus_description' => 'Dicci Impact focuses on developing and supporting our network of sellers, ensuring they have the tools and knowledge to succeed.',
                'role_focus_items' => [
                    'Providing training and support to network sellers.',
                    'Building strong relationships with partners and agents.',
                    'Managing seller networks and communities.',
                    'Ensuring consistent product representation across all channels.',
                ],
                'company_summary_title' => 'Company Summary',
                'company_summary_items' => [
                    ['label' => 'Parent Company', 'value' => 'Dicci Group Sdn Bhd'],
                    ['label' => 'Focus', 'value' => 'Networking & Seller Management'],
                    ['label' => 'Channels', 'value' => 'Network, Partners, Agents'],
                ],
                'company_summary_footer' => 'Empowering our network to deliver Dicci Group products to customers effectively.',
                'org_chart_title' => 'Dicci Impact Organization Chart',
                'org_chart_items' => [
                    [
                        'unit_title' => '',
                        'position_title' => 'Head of Dicci Impact',
                        'position_description' => 'Leading the networking and seller management strategy.',
                    ],
                    [
                        'unit_title' => 'Network Development',
                        'position_title' => 'Network Expansion',
                        'position_description' => 'Building and expanding the seller network.',
                    ],
                    [
                        'unit_title' => 'Training & Support',
                        'position_title' => 'Seller Training',
                        'position_description' => 'Providing comprehensive training and support to sellers.',
                    ],
                ],
                'cta_title' => 'Interested in joining our network?',
                'cta_description' => 'If you\'re interested in becoming a Dicci Group seller or partner, contact us to learn more.',
                'cta_button_text' => 'Contact Us',
            ],
            'subsidiaries.hub' => [
                'name' => 'Dicci Hub',
                'description' => 'Specialized in managing products and shipping products for Dicci Group. Efficient inventory and logistics management systems ensure products reach customers quickly and safely.',
                'hero_subtitle' => 'Dicci Group Subsidiary',
                'hero_title' => 'Dicci Hub',
                'hero_description' => 'Dicci Hub manages the logistics and distribution of all Dicci Group products, ensuring efficient delivery to customers.',
                'role_focus_title' => 'Role & Focus of Dicci Hub',
                'role_focus_description' => 'Dicci Hub ensures smooth operations in product management, inventory control, and logistics.',
                'role_focus_items' => [
                    'Managing product inventory and stock levels.',
                    'Coordinating shipping and delivery operations.',
                    'Ensuring product quality and safety during transit.',
                    'Optimizing logistics processes for efficiency.',
                ],
                'company_summary_title' => 'Company Summary',
                'company_summary_items' => [
                    ['label' => 'Parent Company', 'value' => 'Dicci Group Sdn Bhd'],
                    ['label' => 'Focus', 'value' => 'Logistics & Distribution'],
                    ['label' => 'Channels', 'value' => 'Warehouse, Shipping, Delivery'],
                ],
                'company_summary_footer' => 'Ensuring products reach customers efficiently and safely.',
                'org_chart_title' => 'Dicci Hub Organization Chart',
                'org_chart_items' => [
                    [
                        'unit_title' => '',
                        'position_title' => 'Head of Dicci Hub',
                        'position_description' => 'Overseeing logistics and distribution operations.',
                    ],
                    [
                        'unit_title' => 'Inventory Management',
                        'position_title' => 'Stock Control',
                        'position_description' => 'Managing inventory levels and stock movements.',
                    ],
                    [
                        'unit_title' => 'Logistics',
                        'position_title' => 'Shipping & Delivery',
                        'position_description' => 'Coordinating shipping and delivery processes.',
                    ],
                ],
                'cta_title' => 'Need logistics support?',
                'cta_description' => 'If you need assistance with product logistics or delivery, our team is here to help.',
                'cta_button_text' => 'Contact Us',
            ],
            'subsidiaries.empyre' => [
                'name' => 'Dicci Empyre',
                'description' => 'Specialized in managing CRM repeat orders and customer relationships. Advanced CRM systems ensure we can provide the best service and maintain long-term relationships with customers.',
                'hero_subtitle' => 'Dicci Group Subsidiary',
                'hero_title' => 'Dicci Empyre',
                'hero_description' => 'Dicci Empyre focuses on customer relationship management, ensuring excellent service and customer satisfaction.',
                'role_focus_title' => 'Role & Focus of Dicci Empyre',
                'role_focus_description' => 'Dicci Empyre manages customer relationships and ensures repeat orders through excellent service.',
                'role_focus_items' => [
                    'Managing customer database and relationships.',
                    'Handling repeat orders and customer inquiries.',
                    'Ensuring customer satisfaction and retention.',
                    'Providing personalized customer service.',
                ],
                'company_summary_title' => 'Company Summary',
                'company_summary_items' => [
                    ['label' => 'Parent Company', 'value' => 'Dicci Group Sdn Bhd'],
                    ['label' => 'Focus', 'value' => 'CRM & Customer Relations'],
                    ['label' => 'Channels', 'value' => 'CRM System, Customer Support'],
                ],
                'company_summary_footer' => 'Building lasting relationships with our customers.',
                'org_chart_title' => 'Dicci Empyre Organization Chart',
                'org_chart_items' => [
                    [
                        'unit_title' => '',
                        'position_title' => 'Head of Dicci Empyre',
                        'position_description' => 'Leading customer relationship management strategy.',
                    ],
                    [
                        'unit_title' => 'Customer Service',
                        'position_title' => 'Customer Support',
                        'position_description' => 'Handling customer inquiries and support requests.',
                    ],
                    [
                        'unit_title' => 'CRM Management',
                        'position_title' => 'CRM Operations',
                        'position_description' => 'Managing customer database and relationships.',
                    ],
                ],
                'cta_title' => 'Have questions or need support?',
                'cta_description' => 'Our customer service team is ready to assist you with any inquiries or support needs.',
                'cta_button_text' => 'Contact Us',
            ],
        ];

        foreach ($translations as $routeName => $translation) {
            $subsidiary = SubsidiaryService::where('route_name', $routeName)->first();
            
            if ($subsidiary) {
                // Get existing translations or create new ones
                $nameTranslations = $subsidiary->name_translations ?? [];
                $descriptionTranslations = $subsidiary->description_translations ?? [];
                
                // Update with English translations
                $nameTranslations['en'] = $translation['name'];
                $descriptionTranslations['en'] = $translation['description'];
                
                // Ensure Malay translations are preserved
                if (!isset($nameTranslations['ms'])) {
                    $nameTranslations['ms'] = $subsidiary->name;
                }
                if (!isset($descriptionTranslations['ms'])) {
                    $descriptionTranslations['ms'] = $subsidiary->description;
                }
                
                // Handle all page fields
                $updateData = [
                    'name_translations' => $nameTranslations,
                    'description_translations' => $descriptionTranslations,
                ];
                
                // Add all page field translations
                foreach (['hero_subtitle', 'hero_title', 'hero_description', 'role_focus_title', 'role_focus_description', 'company_summary_title', 'company_summary_footer', 'org_chart_title', 'cta_title', 'cta_description', 'cta_button_text'] as $field) {
                    $existingTranslations = $subsidiary->{$field . '_translations'} ?? [];
                    $existingTranslations['en'] = $translation[$field] ?? null;
                    if (!isset($existingTranslations['ms'])) {
                        $existingTranslations['ms'] = $subsidiary->{$field} ?? null;
                    }
                    $updateData[$field . '_translations'] = $existingTranslations;
                }
                
                // Handle arrays
                $roleFocusItemsTranslations = $subsidiary->role_focus_items_translations ?? [];
                $roleFocusItemsTranslations['en'] = $translation['role_focus_items'] ?? [];
                if (!isset($roleFocusItemsTranslations['ms'])) {
                    $roleFocusItemsTranslations['ms'] = $subsidiary->role_focus_items ?? [];
                }
                $updateData['role_focus_items_translations'] = $roleFocusItemsTranslations;
                
                $companySummaryItemsTranslations = $subsidiary->company_summary_items_translations ?? [];
                $companySummaryItemsTranslations['en'] = $translation['company_summary_items'] ?? [];
                if (!isset($companySummaryItemsTranslations['ms'])) {
                    $companySummaryItemsTranslations['ms'] = $subsidiary->company_summary_items ?? [];
                }
                $updateData['company_summary_items_translations'] = $companySummaryItemsTranslations;
                
                $orgChartItemsTranslations = $subsidiary->org_chart_items_translations ?? [];
                $orgChartItemsTranslations['en'] = $translation['org_chart_items'] ?? [];
                if (!isset($orgChartItemsTranslations['ms'])) {
                    $orgChartItemsTranslations['ms'] = $subsidiary->org_chart_items ?? [];
                }
                $updateData['org_chart_items_translations'] = $orgChartItemsTranslations;
                
                // Update subsidiary
                $subsidiary->update($updateData);
                
                $this->command->info("Updated English translations for: {$subsidiary->name}");
            } else {
                $this->command->warn("Subsidiary not found: {$routeName}");
            }
        }
    }
}

