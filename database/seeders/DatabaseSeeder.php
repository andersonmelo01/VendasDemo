<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Criar usuários
        DB::table('users')->insert([
            [
                'name' => 'Administrador',
                'email' => 'admin@vendas.local',
                'password' => Hash::make('password'),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'João Silva',
                'email' => 'joao@vendas.local',
                'password' => Hash::make('password'),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Maria Santos',
                'email' => 'maria@vendas.local',
                'password' => Hash::make('password'),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Criar formas de pagamento
        DB::table('payment_methods')->insert([
            ['name' => 'Dinheiro', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Pix', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Cartão de Crédito', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Cartão de Débito', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Boleto', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Criar clientes
        DB::table('clients')->insert([
            [
                'name' => 'Cliente Teste 1',
                'cpf_cnpj' => '123.456.789-00',
                'phone' => '11 98765-4321',
                'email' => 'cliente1@email.com',
                'address' => 'Rua A, 123',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cliente Teste 2',
                'cpf_cnpj' => '987.654.321-00',
                'phone' => '11 91234-5678',
                'email' => 'cliente2@email.com',
                'address' => 'Rua B, 456',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Criar produtos
        DB::table('products')->insert([
            [
                'name' => 'Notebook',
                'description' => 'Notebook de última geração',
                'price' => 3500.00,
                'quantity_stock' => 10,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mouse',
                'description' => 'Mouse sem fio',
                'price' => 45.00,
                'quantity_stock' => 50,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Teclado',
                'description' => 'Teclado mecânico RGB',
                'price' => 150.00,
                'quantity_stock' => 30,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Monitor',
                'description' => 'Monitor 27 polegadas 144Hz',
                'price' => 1200.00,
                'quantity_stock' => 15,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
