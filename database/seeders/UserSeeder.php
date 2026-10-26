<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::insert([
            [
                'name' => 'Ana Rios',
                'email' => 'ana.rios@example.test',
                'password' => bcrypt('local-demo'),
                'remember_token' => User::generateVerificationToken(),
                'created_at' => Carbon::now()
            ],
            [
                'name' => 'Leo Martinez',
                'email' => 'leo.martinez@example.test',
                'password' => bcrypt('local-demo'),
                'remember_token' => User::generateVerificationToken(),
                'created_at' => Carbon::now()
            ]
        ]);
    }
}
