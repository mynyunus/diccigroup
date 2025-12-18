<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CareerPosition;

class CareerPositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $positions = [
            [
                'key' => 'content_creator',
                'title' => 'Content Creator',
                'department' => 'Pemasaran & Media',
                'description' => 'Kami mencari Content Creator yang kreatif dan berdedikasi untuk menghasilkan kandungan menarik untuk media sosial dan platform digital kami.',
                'responsibilities' => [
                    'Mencipta dan menguruskan kandungan untuk media sosial',
                    'Membangunkan strategi kandungan yang menarik',
                    'Bekerjasama dengan pasukan pemasaran',
                    'Menganalisis prestasi kandungan dan membuat penambahbaikan',
                ],
                'requirements' => [
                    'Pengalaman dalam content creation',
                    'Kemahiran dalam editing dan design',
                    'Kreatif dan up-to-date dengan trend terkini',
                    'Boleh bekerja secara bebas dan dalam pasukan',
                ],
                'image' => 'img/homepage_img/CCDC.jpg',
                'order' => 1,
            ],
            [
                'key' => 'customer_services',
                'title' => 'Customer Services',
                'department' => 'Perkhidmatan Pelanggan',
                'description' => 'Sertai pasukan Customer Services kami untuk memberikan perkhidmatan terbaik kepada pelanggan dan memastikan kepuasan mereka.',
                'responsibilities' => [
                    'Mengendalikan pertanyaan dan aduan pelanggan',
                    'Memberikan maklumat produk dan perkhidmatan',
                    'Menguruskan pesanan dan penghantaran',
                    'Mengekalkan hubungan baik dengan pelanggan',
                ],
                'requirements' => [
                    'Kemahiran komunikasi yang baik',
                    'Bersabar dan mesra pelanggan',
                    'Boleh bekerja dalam persekitaran yang pantas',
                    'Pengalaman dalam customer service adalah kelebihan',
                ],
                'image' => 'img/homepage_img/CSDC.jpg',
                'order' => 2,
            ],
            [
                'key' => 'video_editing',
                'title' => 'Video Editing',
                'department' => 'Pemasaran & Media',
                'description' => 'Kami mencari Video Editor yang mahir untuk menghasilkan video berkualiti tinggi untuk promosi produk dan kandungan digital kami.',
                'responsibilities' => [
                    'Mengedit video untuk media sosial dan platform digital',
                    'Mencipta video promosi produk',
                    'Bekerjasama dengan Content Creator',
                    'Memastikan kualiti dan konsistensi video',
                ],
                'requirements' => [
                    'Mahir dalam software editing video (Premiere Pro, Final Cut, dll)',
                    'Memahami trend video terkini',
                    'Kreatif dan mempunyai mata untuk detail',
                    'Portfolio video editing yang kuat',
                ],
                'image' => 'img/homepage_img/VEDC.jpg',
                'order' => 3,
            ],
            [
                'key' => 'host_live',
                'title' => 'Host Live',
                'department' => 'Pemasaran & Media',
                'description' => 'Sertai pasukan kami sebagai Host Live untuk menjalankan siaran langsung produk dan berinteraksi dengan penonton secara real-time.',
                'responsibilities' => [
                    'Menjalankan siaran langsung produk di platform media sosial',
                    'Berinteraksi dengan penonton dan menjawab soalan',
                    'Mempromosikan produk dengan cara yang menarik',
                    'Menyediakan kandungan untuk siaran langsung',
                ],
                'requirements' => [
                    'Personaliti yang menarik dan bertenaga',
                    'Kemahiran komunikasi yang cemerlang',
                    'Selesa di hadapan kamera',
                    'Boleh bekerja pada waktu malam/hujung minggu jika perlu',
                ],
                'image' => 'img/homepage_img/HLDC.jpg',
                'order' => 4,
            ],
        ];

        foreach ($positions as $positionData) {
            // Store Malay translations
            $positionData['title_translations'] = json_encode([
                'ms' => $positionData['title'],
                'en' => null,
            ]);
            $positionData['department_translations'] = json_encode([
                'ms' => $positionData['department'],
                'en' => null,
            ]);
            $positionData['description_translations'] = json_encode([
                'ms' => $positionData['description'],
                'en' => null,
            ]);
            $positionData['responsibilities_translations'] = json_encode([
                'ms' => $positionData['responsibilities'],
                'en' => [],
            ]);
            $positionData['requirements_translations'] = json_encode([
                'ms' => $positionData['requirements'],
                'en' => [],
            ]);

            // Store original arrays for responsibilities and requirements
            $positionData['responsibilities'] = $positionData['responsibilities'];
            $positionData['requirements'] = $positionData['requirements'];
            $positionData['is_active'] = true;

            CareerPosition::create($positionData);
        }
    }
}
