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
                'name'   => 'John Doe',
                'email'  => 'john.doe@example.com',
                'key'    => null,
                'hidden' => false,
            ],
            [
                'name'   => 'Jane Smith',
                'email'  => 'jane.smith@example.com',
                'key'    => null,
                'hidden' => false,
            ],
            [
                'name'   => 'Michael Johnson',
                'email'  => 'michael.johnson@example.com',
                'key'    => null,
                'hidden' => false,
            ],
            [
                'name'   => 'Emily Davis',
                'email'  => 'emily.davis@example.com',
                'key'    => null,
                'hidden' => false,
            ],
            [
                'name'   => 'David Wilson',
                'email'  => 'david.wilson@example.com',
                'key'    => null,
                'hidden' => false,
            ],
            [
                'name'   => 'Sarah Miller',
                'email'  => 'sarah.miller@example.com',
                'key'    => null,
                'hidden' => false,
            ],
            [
                'name'   => 'James Brown',
                'email'  => 'james.brown@example.com',
                'key'    => null,
                'hidden' => false,
            ],
            [
                'name'   => 'Robert Anderson',
                'email'  => 'robert.anderson@example.com',
                'key'    => null,
                'hidden' => false,
            ],
            [
                'name'   => 'Ashley Thomas',
                'email'  => 'ashley.thomas@example.com',
                'key'    => null,
                'hidden' => false,
            ],
            [
                'name'   => 'Otro',
                'email'  => 'otro@example.com',
                'key'    => 'otro',
                'hidden' => true,
            ],
        ];

        foreach ($seeds as $seed)
        {
            Agent::create([
                'name'   => $seed['name'],
                'email'  => $seed['email'],
                'key'    => $seed['key'],
                'hidden' => $seed['hidden'],
            ]);
        }
    }
}
