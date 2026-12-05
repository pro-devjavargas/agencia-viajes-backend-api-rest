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
                'name'         => 'Digitel',
                'code'         => '0412',
                'foreign_code' => '58412',
                'plus_code'    => '+58412',
            ],
            [
                'name'         => 'Digitel',
                'code'         => '0422',
                'foreign_code' => '58422',
                'plus_code'    => '+58422',
            ],
            [
                'name'         => 'Movistar',
                'code'         => '0414',
                'foreign_code' => '58414',
                'plus_code'    => '+58414',
            ],
            [
                'name'         => 'Movistar',
                'code'         => '0424',
                'foreign_code' => '58424',
                'plus_code'    => '+58424',
            ],
            [
                'name'         => 'Movilnet',
                'code'         => '0416',
                'foreign_code' => '58416',
                'plus_code'    => '+58416',
            ],
            [
                'name'         => 'Movilnet',
                'code'         => '0426',
                'foreign_code' => '58426',
                'plus_code'    => '+58426',
            ],
        ];

        foreach ($seeds as $seed)
        {
            PhoneNumberOperator::create([
                'name'         => $seed['name'],
                'code'         => $seed['code'],
                'foreign_code' => $seed['foreign_code'],
                'plus_code'    => $seed['plus_code'],
            ]);
        }
    }
}
