<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PeternakSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create();

        $rows = [];
        for ($i = 1; $i <= 100; $i++) {
            $rows[] = [
                'nama' => $faker->name(),
                'alamat' => $faker->address(),
                'no_telp' => $faker->phoneNumber(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('peternaks')->insert($rows);
    }
}

