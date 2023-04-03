<?php

namespace Database\Seeders;

use Faker\Factory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class usuariorolSeed extends Seeder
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

        // Obtener los ids de los roles
        $tecnico_id = DB::table('roles')->where('nombre', 'Tecnico')->value('idRol');
        $cliente_id = DB::table('roles')->where('nombre', 'Cliente')->value('idRol');
        $admin_id = DB::table('roles')->where('nombre', 'Administrador')->value('idRol');
        $superadmin_id = DB::table('roles')->where('nombre', 'Super Administrador')->value('idRol');

        // Obtener los ids de los usuarios
        $usuarios = DB::table('usuarios')->pluck('idUsuario')->toArray();

        // Asignar roles a los usuarios
        foreach ($usuarios as $usuario) {
            // Asignar roles a los técnicos
            if ($tecnico_id && $cliente_id && $admin_id && $superadmin_id) {
                if ($usuario <= 5) {
                    // Asignar rol de Técnico
                    DB::table('usuario_rol')->insert([
                        'idUsuario' => $usuario,
                        'idRol' => $tecnico_id,
                        'estado' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    // Asignar rol de Cliente a 3 técnicos
                    if ($usuario <= 3) {
                        DB::table('usuario_rol')->insert([
                            'idUsuario' => $usuario,
                            'idRol' => $cliente_id,
                            'estado' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
                // Asignar roles a los clientes
                elseif ($usuario > 5 && $usuario <= 10) {
                    DB::table('usuario_rol')->insert([
                        'idUsuario' => $usuario,
                        'idRol' => $cliente_id,
                        'estado' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                // Asignar rol de Administrador
                elseif ($usuario == 11) {
                    DB::table('usuario_rol')->insert([
                        'idUsuario' => $usuario,
                        'idRol' => $admin_id,
                        'estado' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                // Asignar rol de Super Administrador
                elseif ($usuario == 12) {
                    DB::table('usuario_rol')->insert([
                        'idUsuario' => $usuario,
                        'idRol' => $superadmin_id,
                        'estado' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}
