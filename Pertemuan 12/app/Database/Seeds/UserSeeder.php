<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use CodeIgniter\Database\Seeder;

/**
 * Akun uji, satu per peran. Password di-hash otomatis oleh UserModel.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $model = new UserModel();

        $akun = [
            ['name' => 'Admin ShopEase', 'email' => 'admin@shopease.test', 'password' => 'admin12345', 'role' => 'admin', 'phone' => '081234500001'],
            ['name' => 'Operator Gudang', 'email' => 'operator@shopease.test', 'password' => 'operator12345', 'role' => 'operator', 'phone' => '081234500002'],
            ['name' => 'Rani Customer', 'email' => 'rani@example.com', 'password' => 'rani12345', 'role' => 'customer', 'phone' => '081234500003', 'address' => 'Jl. Kertajaya Indah 12, Surabaya'],
        ];

        foreach ($akun as $data) {
            if ($model->where('email', $data['email'])->first() === null) {
                $model->insert($data);
            }
        }
    }
}
