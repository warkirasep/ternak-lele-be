<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IkanSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create();

        $kolamIds = DB::table('kolams')->pluck('id')->all();
        if (empty($kolamIds)) {
            return;
        }

        $types = ['Lele', 'Nila', 'Gurame', 'Patin'];
        $rows = [];
        for ($i = 1; $i <= 100; $i++) {
            $rows[] = [
                'kolam_id' => $faker->randomElement($kolamIds),
                'jenis' => $faker->randomElement($types),
                'jumlah' => $faker->numberBetween(100, 10000),
                'berat_rata' => $faker->randomFloat(2, 0.1, 1.5),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('ikan')->insert($rows);
    }
}

