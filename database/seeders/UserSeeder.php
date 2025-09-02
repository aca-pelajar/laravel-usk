<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Faker\Factory;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $factory = Factory::create('id_ID');

        for ($i = 1; $i <= 5; $i++) {
            User::Create(
                ["name"=> $factory->name(),
                "id_level" => $i,
                "id_majore" => $i,
                "more_majores" => null,
                "email" => $factory->unique()->safeEmail(),
                "password" => Hash::make("12345678"),
            ]
            );
    }
}
}
