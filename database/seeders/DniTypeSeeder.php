<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DniType\DniType;
use Illuminate\Support\Facades\DB;

class DniTypeSeeder extends Seeder
{
    protected function truncateTables()
    {
        $table = 'dni_types';

        // DB::statement("TRUNCATE TABLE {$table} RESTART IDENTITY CASCADE"); //Solo PostgreSQL
        DB::statement('SET FOREIGN_KEY_CHECKS = 0;'); //Solo Mysql
        // DB::table($table)->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS = 1;'); //Solo Mysql
    }
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seeds = [
            [
                'name' => 'Venezolano',
                'iso'  => 'V-',
            ],
            [
                'name' => 'Extranjero',
                'iso'  => 'E-',
            ],
            [
                'name' => 'Pasaporte',
                'iso'  => 'P-',
            ],
            [
                'name' => 'Jurídico',
                'iso'  => 'J-',
            ],
            [
                'name' => 'Gubernamental',
                'iso'  => 'G-',
            ],
            [
                'name' => 'Consejo comunal',
                'iso'  => 'C-',
            ],
        ];

        foreach ($seeds as $seed)
        {
            DniType::create([
                'name' => $seed['name'],
                'iso'  => $seed['iso'],
            ]);
        }
    }
}
