<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Agent\Agent;

class AgentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seeds = [
            [
                'name'   => 'Bryan Ramos',
                'key'    => null,
                'hidden' => false,
            ],
            [
                'name'   => 'Ederlith Pacheco',
                'key'    => null,
                'hidden' => false,
            ],
            [
                'name'   => 'Edriana Vega',
                'key'    => null,
                'hidden' => false,
            ],
            [
                'name'   => 'Elio Nuñez',
                'key'    => null,
                'hidden' => false,
            ],
            [
                'name'   => 'Jelisbeth Cordero',
                'key'    => null,
                'hidden' => false,
            ],
            [
                'name'   => 'Jelisbeth Cordero',
                'key'    => null,
                'hidden' => false,
            ],
            [
                'name'   => 'Jose Vera',
                'key'    => null,
                'hidden' => false,
            ],
            [
                'name'   => 'María Ramos',
                'key'    => null,
                'hidden' => false,
            ],
            [
                'name'   => 'Vianny Ortega',
                'key'    => null,
                'hidden' => false,
            ],
            [
                'name'   => 'Otro',
                'key'    => 'otro',
                'hidden' => true,
            ],
        ];

        foreach ($seeds as $seed)
        {
            Agent::create([
                'name'   => $seed['name'],
                'key'    => $seed['key'],
                'hidden' => $seed['hidden'],
            ]);
        }
    }
}
