<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeamMemberEnglishTranslationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $translations = [
            'Zaid Ameer' => [
                'name' => 'Zaid Ameer',
                'position' => 'Founder & Chairman',
                'description' => 'Founder of Dicci Group who has guided the company since 2019 with a commitment to product quality and authenticity.',
            ],
            'Abdul Muis' => [
                'name' => 'Abdul Muis',
                'position' => 'Team Member',
                'description' => 'Dicci Group team member committed to providing the best service.',
            ],
            'Adi' => [
                'name' => 'Adi',
                'position' => 'Team Member',
                'description' => 'Dicci Group team member committed to providing the best service.',
            ],
            'Zaf' => [
                'name' => 'Zaf',
                'position' => 'Team Member',
                'description' => 'Dicci Group team member committed to providing the best service.',
            ],
            'Aisyah' => [
                'name' => 'Aisyah',
                'position' => 'Team Member',
                'description' => 'Dicci Group team member committed to providing the best service.',
            ],
            'Alip' => [
                'name' => 'Alip',
                'position' => 'Team Member',
                'description' => 'Dicci Group team member committed to providing the best service.',
            ],
        ];

        foreach ($translations as $name => $translation) {
            $member = TeamMember::where('name', $name)->first();
            
            if ($member) {
                // Get existing translations or create new ones
                $nameTranslations = $member->name_translations ?? [];
                $positionTranslations = $member->position_translations ?? [];
                $descriptionTranslations = $member->description_translations ?? [];

                // Update with English translations
                $nameTranslations['en'] = $translation['name'];
                $positionTranslations['en'] = $translation['position'];
                $descriptionTranslations['en'] = $translation['description'];

                // Ensure Malay translations are preserved
                if (!isset($nameTranslations['ms'])) {
                    $nameTranslations['ms'] = $member->name;
                }
                if (!isset($positionTranslations['ms'])) {
                    $positionTranslations['ms'] = $member->position;
                }
                if (!isset($descriptionTranslations['ms'])) {
                    $descriptionTranslations['ms'] = $member->description;
                }

                // Update member
                $member->update([
                    'name_translations' => $nameTranslations,
                    'position_translations' => $positionTranslations,
                    'description_translations' => $descriptionTranslations,
                ]);

                $this->command->info("Updated English translations for: {$member->name}");
            } else {
                $this->command->warn("Team member not found: {$name}");
            }
        }
    }
}

