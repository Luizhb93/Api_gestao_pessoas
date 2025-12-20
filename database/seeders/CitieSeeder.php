<?php

namespace Database\Seeders;

use App\Models\Citie;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Citie::insert([
            ['state_id' => 1, 'name' => 'Salvador'],
            ['state_id' => 2, 'name' => 'São Paulo'],
            ['state_id' => 1, 'name' => 'Campinas'],
            ['state_id' => 3, 'name' => 'Rio de Janeiro'],
        ]);
    }
}
