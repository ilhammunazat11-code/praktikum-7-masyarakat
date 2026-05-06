<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;
class MasyarakatSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        for ($i = 0; $i < 500; $i++) {
            DB::table('masyarakats')->insert([
                'nomor_kk'       => $faker->unique()->numerify('################'),
                'nomor_ktp'      => $faker->unique()->numerify('################'),
                'nama'           => $faker->name(),
                'alamat'         => $faker->address(),
                'jenis_kelamin'  => $faker->randomElement(['Laki-laki', 'Perempuan']),
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }
    }
}
