<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed aplikasi: daftar hak akses (permission) dan akun admin default.
     */
    public function run(): void
    {
        $permissions = [
            // Pengguna
            'pengguna' => [
                'pengguna-lihat',
                'pengguna-tambah',
                'pengguna-edit',
                'pengguna-hapus',
                'pengguna-ubah password',
                'pengguna-akses pengguna',
            ],
            // Akses Pengguna (Permission)
            'Akses Pengguna' => [
                'akses pengguna-lihat',
                'akses pengguna-tambah',
                'akses pengguna-edit',
                'akses pengguna-hapus',
            ],
            // Layanan Kartu Anggota
            'Layanan Kartu' => [
                'layanan kartu-lihat',
                'layanan kartu-putra',
                'layanan kartu-putri',
                'layanan kartu-ubah',
                'layanan kartu-hapus',
                'layanan kartu-laporan',
                'layanan kartu-cetak laporan',
                'layanan kartu-cetak data',
            ],
            // Layanan Cek Plagiasi
            'Layanan Cek Plagiasi' => [
                'layanan cekplagiasi-lihat',
                'layanan cekplagiasi-tambah',
                'layanan cekplagiasi-edit',
                'layanan cekplagiasi-hapus',
                'layanan cekplagiasi-file',
                'layanan cekplagiasi-hasil',
                'layanan cekplagiasi-rekap',
                'layanan cekplagiasi-riwayat',
                'layanan cekplagiasi-cetak',
            ],
            // Layanan Bebas Pustaka
            'Layanan Bebas Pustaka' => [
                'layanan bebas pustaka-lihat',
                'layanan bebas pustaka-angkatan 2020',
                'layanan bebas pustaka-tambah',
                'layanan bebas pustaka-edit',
                'layanan bebas pustaka-hapus',
                'layanan bebas pustaka-export',
                'layanan bebas pustaka-kirim',
                'layanan bebas pustaka-verifikasi',
                'layanan bebas pustaka-cetak',
            ],
            // Kasir
            'Kasir' => [
                'kasir produk-lihat',
                'kasir produk-tambah',
                'kasir produk-edit',
                'kasir produk-hapus',
                'kasir transaksi-lihat',
                'kasir transaksi-tambah',
                'kasir transaksi-hapus',
                'kasir transaksi-cetak',
                'kasir transaksi-laporan',
            ],
            // Universitas
            'Dosen' => [
                'dosen-lihat',
                'dosen-tambah',
                'dosen-edit',
                'dosen-hapus',
            ],
            'Mahasiswa' => [
                'mahasiswa-lihat',
                'mahasiswa-tambah',
                'mahasiswa-edit',
                'mahasiswa-hapus',
            ],
            'Program Studi' => [
                'program studi-lihat',
                'program studi-tambah',
                'program studi-edit',
                'program studi-hapus',
            ],
            // Skripsi
            'Skripsi' => [
                'skripsi-lihat',
                'skripsi-hapus',
            ],
        ];

        foreach ($permissions as $category => $names) {
            foreach ($names as $name) {
                Permission::firstOrCreate(
                    ['name' => $name, 'guard_name' => 'web'],
                    ['category' => $category]
                );
            }
        }

        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@localhost.test',
                'foto' => '',
                'jabatan' => 'Admin',
                'idstaf' => 'ADMIN001',
                'tempat' => 'Putra',
                'password' => Hash::make('admin123'),
            ]
        );

        $admin->syncPermissions(Permission::all());

        $this->call([
            DummyDataSeeder::class,
            SkbpImportSeeder::class,
        ]);

        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
