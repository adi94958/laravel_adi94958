<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class RumahSakitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $rumahSakits = [];
        $hospitalNames = [
            'RSUD Cipto Mangunkusumo',
            'RS Pondok Indah',
            'RS Mitra Keluarga',
            'RS Hermina',
            'RS Siloam',
            'RS Omni',
            'RS Mayapada',
            'RS Eka Hospital',
            'RS Carolus',
            'RS Fatmawati',
            'RS Metropolitan Medical Centre',
            'RS Medika'
        ];

        for ($i = 0; $i < 12; $i++) {
            $rumahSakits[] = [
                'nama_rumah_sakit' => $hospitalNames[$i],
                'alamat' => $faker->address,
                'email' => str_replace(' ', '', strtolower($hospitalNames[$i])) . '@hospital.com',
                'telepon' => $faker->phoneNumber,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('rumah_sakits')->insert($rumahSakits);
    }
}
