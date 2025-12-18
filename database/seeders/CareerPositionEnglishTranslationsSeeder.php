<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CareerPosition;

class CareerPositionEnglishTranslationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $translations = [
            'content_creator' => [
                'title' => 'Content Creator',
                'department' => 'Marketing & Media',
                'description' => 'We are looking for a creative and dedicated Content Creator to produce engaging content for our social media and digital platforms.',
                'responsibilities' => [
                    'Create and manage content for social media',
                    'Develop engaging content strategies',
                    'Collaborate with marketing team',
                    'Analyze content performance and make improvements',
                ],
                'requirements' => [
                    'Experience in content creation',
                    'Skills in editing and design',
                    'Creative and up-to-date with current trends',
                    'Can work independently and in a team',
                ],
            ],
            'customer_services' => [
                'title' => 'Customer Services',
                'department' => 'Customer Service',
                'description' => 'Join our Customer Services team to provide the best service to customers and ensure their satisfaction.',
                'responsibilities' => [
                    'Handle customer inquiries and complaints',
                    'Provide product and service information',
                    'Manage orders and deliveries',
                    'Maintain good relationships with customers',
                ],
                'requirements' => [
                    'Good communication skills',
                    'Patient and customer-friendly',
                    'Can work in a fast-paced environment',
                    'Experience in customer service is an advantage',
                ],
            ],
            'video_editing' => [
                'title' => 'Video Editing',
                'department' => 'Marketing & Media',
                'description' => 'We are looking for a skilled Video Editor to produce high-quality videos for product promotion and our digital content.',
                'responsibilities' => [
                    'Edit videos for social media and digital platforms',
                    'Create product promotion videos',
                    'Collaborate with Content Creator',
                    'Ensure video quality and consistency',
                ],
                'requirements' => [
                    'Proficient in video editing software (Premiere Pro, Final Cut, etc.)',
                    'Understand current video trends',
                    'Creative and have an eye for detail',
                    'Strong video editing portfolio',
                ],
            ],
            'host_live' => [
                'title' => 'Live Host',
                'department' => 'Marketing & Media',
                'description' => 'Join our team as a Live Host to conduct live product broadcasts and interact with viewers in real-time.',
                'responsibilities' => [
                    'Conduct live product broadcasts on social media platforms',
                    'Interact with viewers and answer questions',
                    'Promote products in an engaging way',
                    'Prepare content for live broadcasts',
                ],
                'requirements' => [
                    'Attractive and energetic personality',
                    'Excellent communication skills',
                    'Comfortable in front of camera',
                    'Can work nights/weekends if needed',
                ],
            ],
        ];

        foreach ($translations as $key => $translation) {
            $position = CareerPosition::where('key', $key)->first();
            
            if ($position) {
                // Get existing translations
                $titleTranslations = is_array($position->title_translations) 
                    ? $position->title_translations 
                    : (json_decode($position->title_translations, true) ?? []);
                $departmentTranslations = is_array($position->department_translations) 
                    ? $position->department_translations 
                    : (json_decode($position->department_translations, true) ?? []);
                $descriptionTranslations = is_array($position->description_translations) 
                    ? $position->description_translations 
                    : (json_decode($position->description_translations, true) ?? []);
                $responsibilitiesTranslations = is_array($position->responsibilities_translations) 
                    ? $position->responsibilities_translations 
                    : (json_decode($position->responsibilities_translations, true) ?? []);
                $requirementsTranslations = is_array($position->requirements_translations) 
                    ? $position->requirements_translations 
                    : (json_decode($position->requirements_translations, true) ?? []);

                // Update with English translations, preserve Malay
                $titleTranslations['en'] = $translation['title'];
                $departmentTranslations['en'] = $translation['department'];
                $descriptionTranslations['en'] = $translation['description'];
                $responsibilitiesTranslations['en'] = $translation['responsibilities'];
                $requirementsTranslations['en'] = $translation['requirements'];

                // Update the position
                $position->update([
                    'title_translations' => json_encode($titleTranslations),
                    'department_translations' => json_encode($departmentTranslations),
                    'description_translations' => json_encode($descriptionTranslations),
                    'responsibilities_translations' => json_encode($responsibilitiesTranslations),
                    'requirements_translations' => json_encode($requirementsTranslations),
                ]);
            }
        }
    }
}
