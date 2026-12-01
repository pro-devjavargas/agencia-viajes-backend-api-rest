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
            ],
            [
                'title' => '💼 Generar ingresos extra / Construir tu negocio en la industria del turismo',
            ],
            [
                'title' => '🌐 Conocer la comunidad e inspirarme',
            ],
            [
                'title' => '🔍 Curiosidad / Quiero escuchar la información completa',
            ],
        ];

        foreach ($seeds as $seed)
        {
            ShipValue::create([
                'title' => $seed['title'],
            ]);
        }
    }
}
