<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('usuarios')->insert([
            // --- ADMIN ---
            [
                'nombre' => 'Propietario Luis',
                'email' => 'admin@brothertech.com',
                'contrasena' => bcrypt('admin123*-+'),
                'fecha_registro' => now(),
                'is_propietario' => true,
                'is_clientes' => false,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // --- CLIENTES ---
            [
                'nombre' => 'Mario Jimenez',
                'email' => 'cliente@brothertech.com',
                'contrasena' => bcrypt('cliente123'),
                'fecha_registro' => now(),
                'is_propietario' => false,
                'is_clientes' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Ana García',
                'email' => 'ana.garcia@gmail.com',
                'contrasena' => bcrypt('cliente123'),
                'fecha_registro' => now(),
                'is_propietario' => false,
                'is_clientes' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Carlos Mendoza',
                'email' => 'carlos.mendoza@hotmail.com',
                'contrasena' => bcrypt('cliente123'),
                'fecha_registro' => now(),
                'is_propietario' => false,
                'is_clientes' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Laura Fernández',
                'email' => 'laura.fernandez@gmail.com',
                'contrasena' => bcrypt('cliente123'),
                'fecha_registro' => now(),
                'is_propietario' => false,
                'is_clientes' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Roberto Silva',
                'email' => 'roberto.silva@yahoo.com',
                'contrasena' => bcrypt('cliente123'),
                'fecha_registro' => now(),
                'is_propietario' => false,
                'is_clientes' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
