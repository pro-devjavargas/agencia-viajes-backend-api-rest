<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PhoneNumberOperator\PhoneNumberOperator;
use Illuminate\Support\Facades\DB;

class PhoneNumberOperatorSeeder extends Seeder
{
    protected function truncateTables()
    {
        $table = 'phone_number_operators';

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
                'name' => 'Digitel',
                'code' => '0412',
            ],
            [
                'name' => 'Digitel',
                'code' => '0422',
            ],
            [
                'name' => 'Movilnet',
                'code' => '0416',
            ],
            [
                'name' => 'Movilnet',
                'code' => '0426',
            ],
            [
                'name' => 'Movistar',
                'code' => '0414',
            ],
            [
                'name' => 'Movistar',
                'code' => '0424',
            ],
        ];

        foreach ($seeds as $seed)
        {
            PhoneNumberOperator::create([
                'name' => $seed['name'],
                'code' => $seed['code'],
            ]);
        }
    }
}
