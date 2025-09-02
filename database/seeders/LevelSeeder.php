<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Level;

class LevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $level = [
            ['level_name' => 'Pimpinan'],
            [
                'level_name'=> 'Pic',
            ],[
                'level_name'=> 'Instruktur',
            ],[
                'level_name'=> 'peserta',
            ]
        ];

        foreach ($level as $value) {
            Level::create(
                [
                    'level_name'=> $value['level_name'],
                ]
                );
    }
    }
}
