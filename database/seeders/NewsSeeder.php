<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'title' => 'Dicci Group Meluaskan Operasi',
                'slug' => 'dicci-group-meluaskan-operasi',
                'excerpt' => 'Kami gembira mengumumkan perluasan operasi kami untuk memberikan perkhidmatan yang lebih baik kepada pelanggan.',
                'content' => '<p>Dicci Group dengan bangganya mengumumkan perluasan operasi kami. Langkah strategik ini akan membolehkan kami memberikan perkhidmatan yang lebih baik kepada pelanggan dan meningkatkan perkhidmatan di semua unit perniagaan kami.</p><p>Perluasan ini termasuk kemudahan baharu, ahli pasukan tambahan, dan keupayaan yang dipertingkatkan yang akan membolehkan kami memberikan hasil yang lebih baik untuk pelanggan kami.</p>',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=800',
                'published_at' => '2024-01-15',
            ],
            [
                'title' => 'Perkongsian Strategik Baharu',
                'slug' => 'perkongsian-strategik-baharu',
                'excerpt' => 'Dicci Group bekerjasama dengan pemain industri terkemuka untuk memberikan nilai yang luar biasa.',
                'content' => '<p>Kami teruja mengumumkan perkongsian strategik baharu kami yang akan membolehkan kami memberikan nilai yang lebih besar kepada pelanggan dan pihak berkepentingan.</p><p>Perkongsian ini menggabungkan kekuatan saling melengkapi dan akan mewujudkan peluang baharu untuk pertumbuhan dan inovasi.</p>',
                'image' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?w=800',
                'published_at' => '2024-01-10',
            ],
            [
                'title' => 'Pengiktirafan Anugerah 2024',
                'slug' => 'pengiktirafan-anugerah-2024',
                'excerpt' => 'Dicci Group menerima anugerah industri bergengsi untuk kecemerlangan.',
                'content' => '<p>Kami berasa terhormat menerima anugerah bergengsi ini yang mengiktiraf komitmen kami terhadap kecemerlangan dan inovasi dalam industri.</p><p>Pengiktirafan ini mencerminkan kerja keras dan dedikasi seluruh pasukan kami serta komitmen kami untuk memberikan hasil yang luar biasa.</p>',
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800',
                'published_at' => '2024-01-05',
            ],
        ];

        foreach ($items as $item) {
            News::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['status' => 'published'])
            );
        }
    }
}


