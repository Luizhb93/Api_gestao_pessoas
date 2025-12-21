<?php

namespace Database\Seeders;

use App\Models\Citie;
use Illuminate\Database\Seeder;

class CitieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities =[
            ['state_id' => 1, 'name' => 'Salvador'],
            ['state_id' => 2, 'name' => 'São Paulo'],
            ['state_id' => 1, 'name' => 'Campinas'],
            ['state_id' => 3, 'name' => 'Rio de Janeiro'],
            ['state_id' => 4, 'name' => 'Belo Horizonte'],
            ['state_id' => 6, 'name' => 'Guarulhos'],
            ['state_id' => 3, 'name' => 'Niterói'],
        ];

        foreach ($cities as $city) {
            Citie::create($city);
        }
    }
}
