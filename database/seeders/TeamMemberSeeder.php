<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = [
            [
                'name' => 'Zaid Ameer',
                'position' => 'Pengasas & Pengerusi',
                'description' => 'Pengasas Dicci Group yang telah membimbing syarikat sejak 2019 dengan komitmen terhadap kualiti dan keaslian produk.',
                'image' => 'img/team_png/zaidameer.jpg',
                'initials' => 'ZA',
                'gradient_color' => null,
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Abdul Muis',
                'position' => 'Ahli Pasukan',
                'description' => 'Ahli pasukan Dicci Group yang komited untuk memberikan perkhidmatan terbaik.',
                'image' => null,
                'initials' => 'AM',
                'gradient_color' => 'from-[#0A3D45] to-[#072a30]',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Adi',
                'position' => 'Ahli Pasukan',
                'description' => 'Ahli pasukan Dicci Group yang komited untuk memberikan perkhidmatan terbaik.',
                'image' => null,
                'initials' => 'AD',
                'gradient_color' => 'from-[#D6B467] to-[#b8944a]',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Zaf',
                'position' => 'Ahli Pasukan',
                'description' => 'Ahli pasukan Dicci Group yang komited untuk memberikan perkhidmatan terbaik.',
                'image' => null,
                'initials' => 'ZF',
                'gradient_color' => 'from-emerald-500 to-emerald-700',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Aisyah',
                'position' => 'Ahli Pasukan',
                'description' => 'Ahli pasukan Dicci Group yang komited untuk memberikan perkhidmatan terbaik.',
                'image' => null,
                'initials' => 'AY',
                'gradient_color' => 'from-purple-500 to-purple-700',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Alip',
                'position' => 'Ahli Pasukan',
                'description' => 'Ahli pasukan Dicci Group yang komited untuk memberikan perkhidmatan terbaik.',
                'image' => null,
                'initials' => 'AL',
                'gradient_color' => 'from-blue-500 to-blue-700',
                'order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($members as $member) {
            TeamMember::create($member);
        }
    }
}
