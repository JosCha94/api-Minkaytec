<?php

namespace Database\Seeders;

use Faker\Factory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class usuarioSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $faker = Factory::create();

        for ($i = 0; $i < 15; $i++) {
            DB::table('usuarios')->insert([
                'nombres' => $faker->firstName,
                'apellidos' => $faker->lastName,
                'tipo_documento' => $faker->randomElement(['DNI']),
                'numero_documento' => $faker->unique()->randomNumber(8),
                'telefono' => $faker->unique()->randomNumber(9),
                'correo' => $faker->unique()->safeEmail,
                'password' => Hash::make('123456789'),
                'estado' => true,
                'ocupado' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
