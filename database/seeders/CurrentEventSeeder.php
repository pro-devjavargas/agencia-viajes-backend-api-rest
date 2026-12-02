<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CurrentEvent\CurrentEvent;

class CurrentEventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CurrentEvent::create([
            'top_label'         => 'CONOCIMIENTO • CONEXIONES • NUEVAS OPORTUNIDADES',
            'title'             => 'Tu Pasaporte a una Vida sin Límites',
            'objetive_message'  => 'Viaja más y construye tu negocio',
            'prime_description' => '¿Te imaginas recorrer el mundo, hospedarte en cruceros y hoteles de lujo, y al mismo tiempo construir una fuente de ingresos extra?',
            'description'       => 'Esta no es solo una presentación; es la oportunidad de transformar tu forma de vacacionar y desarrollar tu negocio. Los cupos son limitados para garantizar una experiencia exclusiva.',
            'text_date'         => 'Jueves, 03 de Diciembre de 2026',
            'text_hour'         => '06:30 PM (Puntual)',
            'place'             => 'Sweat Gym - Chacao',
            'url_map'           => 'https://maps.app.goo.gl/k6TVFLpNiKV1wijF9',
            'max_ppl'           => 50,
            'current_ppl'       => 30,
            'open_service'      => true,
            'close_message'     => 'Los cupos para esta presentación se han completado o el tiempo de inscripción ha finalizado. Mantente atento a nuestra próxima fecha.',
        ]);
    }
}
