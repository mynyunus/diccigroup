<?php

namespace Database\Seeders;

use App\Models\SubsidiaryService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubsidiaryServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subsidiaries = [
            [
                'name' => 'Dicci Flux',
                'slug' => 'dicci-flux',
                'description' => 'Khas untuk memarketkan dan memeraketingkan semua produk daripada Dicci Group. Pasukan pemasaran profesional kami memastikan produk kami sampai kepada pelanggan yang tepat dengan strategi pemasaran yang berkesan.',
                'icon' => 'flux',
                'icon_color' => '#0A3D45',
                'route_name' => 'subsidiaries.flux',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Dicci Impact',
                'slug' => 'dicci-impact',
                'description' => 'Khas untuk menjaga semua seller atau networking Dicci Group. Kami menyediakan sokongan dan latihan kepada network seller kami untuk memastikan mereka berjaya dalam perniagaan mereka.',
                'icon' => 'impact',
                'icon_color' => '#D6B467',
                'route_name' => 'subsidiaries.impact',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Dicci Hub',
                'slug' => 'dicci-hub',
                'description' => 'Khas untuk menguruskan produk dan pos produk Dicci Group. Sistem pengurusan inventori dan logistik yang cekap memastikan produk sampai kepada pelanggan dengan cepat dan selamat.',
                'icon' => 'hub',
                'icon_color' => 'emerald',
                'route_name' => 'subsidiaries.hub',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Dicci Empyre',
                'slug' => 'dicci-empyre',
                'description' => 'Khas untuk menjaga CRM repeat order dan hubungan dengan pelanggan. Sistem CRM yang canggih memastikan kami dapat memberikan perkhidmatan terbaik dan mengekalkan hubungan jangka panjang dengan pelanggan.',
                'icon' => 'empyre',
                'icon_color' => 'purple',
                'route_name' => 'subsidiaries.empyre',
                'order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($subsidiaries as $subsidiary) {
            SubsidiaryService::create($subsidiary);
        }
    }
}
