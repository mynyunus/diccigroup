<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;

class NewsEnglishTranslationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $translations = [
            'dicci-group-meluaskan-operasi' => [
                'title' => 'Dicci Group Expands Operations',
                'excerpt' => 'We are pleased to announce the expansion of our operations to provide better services to our customers.',
                'content' => '<p>Dicci Group is proud to announce the expansion of our operations. This strategic move will enable us to provide better services to our customers and enhance services across all our business units.</p><p>This expansion includes new facilities, additional team members, and enhanced capabilities that will enable us to deliver better results for our customers.</p>',
            ],
            'perkongsian-strategik-baharu' => [
                'title' => 'New Strategic Partnership',
                'excerpt' => 'Dicci Group collaborates with leading industry players to deliver exceptional value.',
                'content' => '<p>We are excited to announce our new strategic partnership that will enable us to deliver greater value to our customers and stakeholders.</p><p>This partnership combines complementary strengths and will create new opportunities for growth and innovation.</p>',
            ],
            'pengiktirafan-anugerah-2024' => [
                'title' => '2024 Award Recognition',
                'excerpt' => 'Dicci Group receives prestigious industry award for excellence.',
                'content' => '<p>We are honored to receive this prestigious award that recognizes our commitment to excellence and innovation in the industry.</p><p>This recognition reflects the hard work and dedication of our entire team as well as our commitment to delivering exceptional results.</p>',
            ],
        ];

        foreach ($translations as $slug => $translation) {
            $news = News::where('slug', $slug)->first();
            
            if ($news) {
                // Get existing translations
                $titleTranslations = is_array($news->title_translations) 
                    ? $news->title_translations 
                    : (json_decode($news->title_translations, true) ?? []);
                $excerptTranslations = is_array($news->excerpt_translations) 
                    ? $news->excerpt_translations 
                    : (json_decode($news->excerpt_translations, true) ?? []);
                $contentTranslations = is_array($news->content_translations) 
                    ? $news->content_translations 
                    : (json_decode($news->content_translations, true) ?? []);

                // Preserve Malay translations if not already set
                if (!isset($titleTranslations['ms'])) {
                    $titleTranslations['ms'] = $news->title;
                }
                if (!isset($excerptTranslations['ms'])) {
                    $excerptTranslations['ms'] = $news->excerpt;
                }
                if (!isset($contentTranslations['ms'])) {
                    $contentTranslations['ms'] = $news->content;
                }

                // Update with English translations
                $titleTranslations['en'] = $translation['title'];
                $excerptTranslations['en'] = $translation['excerpt'];
                $contentTranslations['en'] = $translation['content'];

                // Update the news
                $news->update([
                    'title_translations' => json_encode($titleTranslations),
                    'excerpt_translations' => json_encode($excerptTranslations),
                    'content_translations' => json_encode($contentTranslations),
                ]);
            }
        }
    }
}
