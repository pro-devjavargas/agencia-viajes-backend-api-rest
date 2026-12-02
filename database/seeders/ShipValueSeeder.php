<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ShipValue\ShipValue;

class ShipValueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seeds = [
            [
                'title' => '🚢 Viajar a precios preferenciales en cruceros y hoteles de lujo',
                'order' => 1,
            ],
            [
                'title' => '💼 Generar ingresos extra / Construir tu negocio en la industria del turismo',
                'order' => 2,
            ],
            [
                'title' => '🌐 Conocer la comunidad e inspirarme',
                'order' => 3,
            ],
            [
                'title' => '🔍 Curiosidad / Quiero escuchar la información completa',
                'order' => 4,
            ],
        ];

        foreach ($seeds as $seed)
        {
            ShipValue::create([
                'title' => $seed['title'],
                'order' => $seed['order'],
            ]);
        }
    }
}
