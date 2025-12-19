<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PopOut;

class PopOutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create pop out if not exists (check by order = 0)
        PopOut::firstOrCreate(
            ['order' => 0],
            [
                'title' => 'Kami Sedang Mengambil Kerja!',
                'content' => '<p>Kami sedang mencari bakat-bakat baru untuk menyertai pasukan kami. Jika anda berminat untuk membina kerjaya bersama kami, sila lihat jawatan-jawatan yang tersedia.</p>',
                'button_text' => 'Lihat Jawatan',
                'cta_url' => '/career',
                'image' => 'img/homepage_img/career.jpg',
                'is_active' => true,
                'title_translations' => [
                    'ms' => 'Kami Sedang Mengambil Kerja!',
                    'en' => 'We Are Hiring!',
                ],
                'content_translations' => [
                    'ms' => '<p>Kami sedang mencari bakat-bakat baru untuk menyertai pasukan kami. Jika anda berminat untuk membina kerjaya bersama kami, sila lihat jawatan-jawatan yang tersedia.</p>',
                    'en' => '<p>We are looking for new talents to join our team. If you are interested in building a career with us, please check out the available positions.</p>',
                ],
                'button_text_translations' => [
                    'ms' => 'Lihat Jawatan',
                    'en' => 'View Positions',
                ],
            ]
        );
    }
}
