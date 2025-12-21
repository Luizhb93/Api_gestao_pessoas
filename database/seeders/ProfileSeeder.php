<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $profile =[
            ['profile_name' => 'ADMIN', 'is_active' => true],
            ['profile_name' => 'USUARIO', 'is_active' => true],
            ['profile_name' => 'GERENTE', 'is_active' => true],
            ['profile_name' => 'COORDENADOR', 'is_active' => true],
        ];

        foreach ($profile as $prof) {
            Profile::create($prof);
        }
    }
}
