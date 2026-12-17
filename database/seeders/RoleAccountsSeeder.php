<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use App\Models\Peran;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class RoleAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'nama_peran' => 'pemilik',
                'nama_pengguna' => 'Pemilik Apotek',
                'username' => 'pemilik',
                'password' => 'Pemilik@12345',
            ],
            [
                'nama_peran' => 'apoteker',
                'nama_pengguna' => 'Apoteker Utama',
                'username' => 'apoteker',
                'password' => 'Apoteker@1234',
            ],
            [
                'nama_peran' => 'gudang',
                'nama_pengguna' => 'Staff Gudang',
                'username' => 'gudang',
                'password' => 'Gudang@12345',
            ],
            [
                'nama_peran' => 'pembelian',
                'nama_pengguna' => 'Staff Pembelian',
                'username' => 'pembelian',
                'password' => 'Pembelian@123',
            ],
            [
                'nama_peran' => 'kasir',
                'nama_pengguna' => 'Kasir Apotek',
                'username' => 'kasir',
                'password' => 'Kasir@123456',
            ],
            [
                'nama_peran' => 'teknis',
                'nama_pengguna' => 'Admin Teknis',
                'username' => 'teknis',
                'password' => 'Teknis@12345',
            ],
        ];

        $roles = Peran::query()->pluck('id_peran', 'nama_peran');

        foreach ($accounts as $account) {
            $roleId = $roles->get($account['nama_peran']);

            if ($roleId === null) {
                throw new RuntimeException("Peran '{$account['nama_peran']}' tidak ditemukan.");
            }

            Pengguna::query()->updateOrCreate(
                ['username' => $account['username']],
                [
                    'nama_pengguna' => $account['nama_pengguna'],
                    'password_hash' => Hash::make($account['password']),
                    'salt' => null,
                    'id_peran' => $roleId,
                    'status_akun' => 'aktif',
                    'created_at' => now(),
                ]
            );
        }
    }
}
