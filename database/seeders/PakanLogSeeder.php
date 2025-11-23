<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PakanLogSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create();

        $kolamIds = DB::table('kolams')->pluck('id')->all();
        if (empty($kolamIds)) {
            return;
        }

        $rows = [];
        for ($i = 1; $i <= 100; $i++) {
            $rows[] = [
                'kolam_id' => $faker->randomElement($kolamIds),
                'tanggal' => $faker->dateTimeBetween('-180 days', 'now')->format('Y-m-d'),
                'jumlah_pakan' => $faker->randomFloat(2, 0.5, 10),
                'keterangan' => $faker->boolean(30) ? $faker->sentence() : null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('pakan_logs')->insert($rows);
    }
}

