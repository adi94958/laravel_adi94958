<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class PasienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $pasiens = [];
        for ($i = 0; $i < 30; $i++) {
            $pasiens[] = [
                'nama_pasien' => $faker->name,
                'alamat' => $faker->address,
                'no_telpon' => $faker->phoneNumber,
                'rumah_sakit_id' => $faker->numberBetween(1, 12),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('pasiens')->insert($pasiens);
    }
}
