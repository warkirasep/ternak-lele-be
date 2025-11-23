<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KolamSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create();

        $peternakIds = DB::table('peternaks')->pluck('id')->all();
        if (empty($peternakIds)) {
            return;
        }

        $types = ['beton', 'terpal', 'tanah'];
        $statuses = [1, 0];

        $rows = [];
        for ($i = 1; $i <= 100; $i++) {
            $rows[] = [
                'nama' => 'Kolam ' . $i,
                'tipe' => $faker->randomElement($types),
                'ukuran' => $faker->numberBetween(2, 10) . 'x' . $faker->numberBetween(2, 10) . ' m',
                'volume_air' => $faker->randomFloat(2, 5, 500),
                'peternak_id' => $faker->randomElement($peternakIds),
                'panjang' => $faker->randomFloat(2, 2, 10),
                'lebar' => $faker->randomFloat(2, 2, 10),
                'kedalaman' => $faker->randomFloat(2, 1, 5),
                'kapasitas' => $faker->numberBetween(10, 500),
                'status' => $faker->randomElement($statuses),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('kolams')->insert($rows);
    }
}
