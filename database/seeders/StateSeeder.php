<?php

namespace Database\Seeders;

use App\Models\State;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $states = [
            ['uf' => 'BA'],
            ['uf' => 'SP'],
            ['uf' => 'RJ'],
            ['uf' => 'MG'],
            ['uf' => 'ES'],
            ['uf' => 'AM'],
            ['uf' => 'CE'],
            ['uf' => 'GO'],
        ];

        foreach ($states as $state) {
            State::create($state);
        }
    }
}
