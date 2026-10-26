<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use Carbon\Carbon;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Employee::insert([

                'birth_city_id' => 1,
                'area_id' => 1,
                'position_id' => 1,
                'identification' => 10000001,
                'cellphone' => '3000000000',
                'address' => 'Calle 10 #20-30',
                'name' => 'Ana Rios',
                'created_at' => Carbon::now(),

        ]);
    }
}
