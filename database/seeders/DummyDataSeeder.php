<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;

class DummyDataSeeder extends Seeder
{
    /**
     * Isi database dengan data dummy untuk seluruh modul aplikasi.
     */
    public function run(): void
    {
        $now = now();

        // =========================================================
        // 1. PENGGUNA (PETUGAS / KASIR)
        // =========================================================
        $dummyUsers = [
            [
                'username' => 'petugas.putra',
                'name' => 'Slamet Riyadi',
                'jabatan' => 'Petugas Perpustakaan',
                'idstaf' => 'STAF001',
                'tempat' => 'Putra',
                'permissions' => ['layanan kartu', 'layanan bebas pustaka', 'layanan cekplagiasi', 'mahasiswa', 'skripsi', 'dosen', 'program studi'],
            ],
            [
                'username' => 'petugas.putri',
                'name' => 'Farah Lailatul Maulida',
                'jabatan' => 'Petugas Perpustakaan',
                'idstaf' => 'STAF002',
                'tempat' => 'Putri',
                'permissions' => ['layanan kartu', 'layanan bebas pustaka', 'layanan cekplagiasi', 'mahasiswa', 'skripsi', 'dosen', 'program studi'],
            ],
            [
                'username' => 'kasir.fik',
                'name' => 'Muhammad Fikri Haikal',
                'jabatan' => 'Kasir Perpustakaan',
                'idstaf' => 'STAF003',
                'tempat' => 'FIK',
                'permissions' => ['kasir'],
            ],
            [
                'username' => 'kasir.fsei',
                'name' => 'Nurul Hidayah',
                'jabatan' => 'Kasir Perpustakaan',
                'idstaf' => 'STAF004',
                'tempat' => 'FSEI',
                'permissions' => ['kasir'],
            ],
        ];

        foreach ($dummyUsers as $data) {
            $user = \App\Models\User::firstOrCreate(
                ['username' => $data['username']],
                [
                    'name' => $data['name'],
                    'email' => $data['username'].'@localhost.test',
                    'foto' => '',
                    'jabatan' => $data['jabatan'],
                    'idstaf' => $data['idstaf'],
                    'tempat' => $data['tempat'],
                    'password' => Hash::make('password123'),
                ]
            );

            $permissions = Permission::all()->filter(function ($permission) use ($data) {
                foreach ($data['permissions'] as $prefix) {
                    if (str_starts_with($permission->name, $prefix)) {
                        return true;
                    }
                }

                return false;
            });

            if ($permissions->isNotEmpty()) {
                $user->syncPermissions($permissions);
            }
        }

        // =========================================================
        // 2. PROGRAM STUDI
        // =========================================================
        if (DB::table('prodis')->count() === 0) {
            $prodiData = [
                ['Pendidikan Agama Islam', 'PAI', 'Tarbiyah'],
                ['Pendidikan Bahasa Arab', 'PBA', 'Tarbiyah'],
                ['Pendidikan Islam Anak Usia Dini', 'PIAUD', 'Tarbiyah'],
                ['Tadris Matematika', 'TM', 'Tarbiyah'],
                ['Hukum Keluarga Islam', 'HKI', 'Syariah dan Ekonomi Islam'],
                ['Hukum Ekonomi Syariah', 'HES', 'Syariah dan Ekonomi Islam'],
                ['Manajemen Bisnis Syariah', 'MBS', 'Syariah dan Ekonomi Islam'],
                ['Ekonomi Syariah', 'ES', 'Syariah dan Ekonomi Islam'],
                ['Akuntansi Syariah', 'AS', 'Syariah dan Ekonomi Islam'],
                ['Bimbingan Penyuluhan Islam', 'BPI', 'Dakwah'],
                ['Komunikasi Penyiaran Islam', 'KPI', 'Dakwah'],
                ['Arsitektur', 'ARS', 'Sains dan Teknologi'],
                ['Budidaya Perikanan', 'BP', 'Sains dan Teknologi'],
                ['Teknologi Hasil Perikanan', 'THP', 'Sains dan Teknologi'],
                ['Ilmu Komputer', 'IK', 'Sains dan Teknologi'],
                ['Sistem Informasi', 'SI', 'Sains dan Teknologi'],
                ['Teknologi Informasi', 'TI', 'Sains dan Teknologi'],
                ['Akuntansi', 'AK', 'Sosial dan Humaniora'],
                ['Hukum', 'HK', 'Sosial dan Humaniora'],
                ['Psikologi', 'PSI', 'Sosial dan Humaniora'],
                ['Pendidikan Bahasa Inggris', 'PBI', 'Sosial dan Humaniora'],
                ['Kebidanan', 'KEB', 'Ilmu Kesehatan'],
                ['Farmasi', 'FAR', 'Ilmu Kesehatan'],
            ];

            $rows = [];
            foreach ($prodiData as $i => [$prodi, $kode, $fakultas]) {
                $rows[] = [
                    'prodi' => $prodi,
                    'kode' => $kode,
                    'fakultas' => $fakultas,
                    'kontak' => '0812'.str_pad((string) (30000000 + $i * 1111), 8, '0', STR_PAD_LEFT),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            DB::table('prodis')->insert($rows);
        }

        // =========================================================
        // 3. DOSEN
        // =========================================================
        if (DB::table('dosens')->count() === 0) {
            $dosenData = [
                ['0912018501', 'Dr. H. Muhammad Ali Ridla, M.Kom.', 'Teknologi Informasi', '081234560001'],
                ['0912018502', 'Ahmad Fauzi, M.Pd.', 'Pendidikan Agama Islam', '081234560002'],
                ['0912018503', 'Siti Aminah, M.Pd.', 'Pendidikan Bahasa Arab', '081234560003'],
                ['0912018504', 'Hasan Basri, M.H.', 'Hukum Keluarga Islam', '081234560004'],
                ['0912018505', 'Dewi Lestari, M.E.', 'Ekonomi Syariah', '081234560005'],
                ['0912018506', 'Moh. Rizal, M.Kom.', 'Sistem Informasi', '081234560006'],
                ['0912018507', 'Lailatul Badriyah, M.Psi.', 'Psikologi', '081234560007'],
                ['0912018508', 'Zainal Abidin, M.Pd.I.', 'Bimbingan Penyuluhan Islam', '081234560008'],
                ['0912018509', 'Rina Wulandari, M.Si.', 'Biologi', null],
                ['0912018510', 'Agus Setiawan, M.T.', 'Arsitektur', '081234560010'],
                ['0912018511', 'Fitri Handayani, M.Keb.', 'Kebidanan', null],
                ['0912018512', 'Yusuf Hidayat, M.Ag.', 'Komunikasi Penyiaran Islam', '081234560012'],
            ];

            $rows = [];
            foreach ($dosenData as [$nidn, $nama, $prodi, $nomor]) {
                $rows[] = [
                    'nidn' => $nidn,
                    'nama' => $nama,
                    'prodi' => $prodi,
                    'nomor' => $nomor,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            DB::table('dosens')->insert($rows);
        }

        // =========================================================
        // 4. MAHASISWA
        // =========================================================
        if (DB::table('mahasiswas')->count() === 0) {
            $putraNames = [
                'Ahmad Fauzi', 'Muhammad Rizki', 'Ali Mustofa', 'Hasan Basri', 'Zainal Abidin',
                'Fikri Haikal', 'Rizal Maulana', 'Agus Setiawan', 'Bayu Pratama', 'Ilham Ramadhan',
                'Farhan Hakim', 'Yusuf Hidayat', 'Achmad Dani', 'Slamet Wahyudi', 'Harif Hidayatullah',
                'Syamsuddin Arif', 'Mustofa Kamal', 'Mahmudi Asyari', 'Hasyim Asyari', 'Jalik Rahman',
            ];
            $putriNames = [
                'Siti Aisyah', 'Nurul Hidayah', 'Dewi Lestari', 'Rina Wulandari', 'Lailatul Badriyah',
                'Fitri Handayani', 'Anisa Rahma', 'Putri Ayu', 'Zulfa Nabila', 'Intan Permata',
                'Maya Safitri', 'Alya Rahmawati', 'Farida Nurjanah', 'Khoirunnisa', 'Ummu Salamah',
                'Halimatus Sa\'diyah', 'Rofiatul Hasanah', 'Miftahul Jannah', 'Nisfi Laeliyah', 'Dian Puspitasari',
            ];
            $addresses = [
                ['Banyuputih', 'Situbondo', 'Jawa Timur'],
                ['Asembagus', 'Situbondo', 'Jawa Timur'],
                ['Besuki', 'Situbondo', 'Jawa Timur'],
                ['Panji', 'Situbondo', 'Jawa Timur'],
                ['Banyuwangi', 'Banyuwangi', 'Jawa Timur'],
                ['Kalipuro', 'Banyuwangi', 'Jawa Timur'],
                ['Bondowoso', 'Bondowoso', 'Jawa Timur'],
                ['Pujer', 'Bondowoso', 'Jawa Timur'],
                ['Kalisat', 'Jember', 'Jawa Timur'],
                ['Bangsalsari', 'Jember', 'Jawa Timur'],
                ['Grogak', 'Buleleng', 'Bali'],
                ['Pekutatan', 'Jembrana', 'Bali'],
                ['Rajeg', 'Tangerang', 'Banten'],
                ['Pakong', 'Pamekasan', 'Jawa Timur'],
                ['Arjasa', 'Sumenep', 'Jawa Timur'],
            ];

            $prodis = DB::table('prodis')->orderBy('id')->get();
            $angkatanList = array_merge(
                array_fill(0, 15, 2022),
                array_fill(0, 10, 2021),
                array_fill(0, 10, 2023),
                array_fill(0, 5, 2024)
            );

            $rows = [];
            foreach ($angkatanList as $i => $angkatan) {
                $isPutra = $i % 2 === 0;
                $nama = $isPutra
                    ? $putraNames[($i / 2) % count($putraNames)]
                    : $putriNames[(int) floor($i / 2) % count($putriNames)];
                $prodi = $prodis[$i % $prodis->count()];
                [$kecamatan, $kabupaten, $provinsi] = $addresses[$i % count($addresses)];

                $rows[] = [
                    'angkatan' => (string) $angkatan,
                    'nim' => $angkatan.str_pad((string) $prodi->id, 2, '0', STR_PAD_LEFT).str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                    'nama' => $nama,
                    'prodi' => $prodi->prodi,
                    'jk' => $isPutra ? 'Putra' : 'Putri',
                    'prodi_id' => $prodi->id,
                    'kecamatan' => $kecamatan,
                    'kabupaten' => $kabupaten,
                    'provinsi' => $provinsi,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            DB::table('mahasiswas')->insert($rows);
        }

        $mahasiswas = DB::table('mahasiswas')->orderBy('id')->get();
        $dosens = DB::table('dosens')->orderBy('id')->get();
        $mahasiswa2022 = $mahasiswas->filter(fn ($m) => (int) $m->angkatan === 2022)->values();
        $mahasiswa2021 = $mahasiswas->filter(fn ($m) => (int) $m->angkatan === 2021)->values();

        $judulSkripsi = [
            'Penerapan Metode Pembelajaran Bahasa Arab Berbasis Media Interaktif di Madrasah Aliyah',
            'Analisis Nilai-Nilai Konseling Islam dalam Membentuk Keluarga Sakinah',
            'Sistem Informasi Perpustakaan Berbasis Web pada Perpustakaan Perguruan Tinggi',
            'Strategi Pemasaran Syariah dalam Meningkatkan Minat Nasabah Bank Syariah',
            'Pengaruh Literasi Digital terhadap Minat Baca Mahasiswa di Era Society 5.0',
            'Implementasi Manajemen Kurikulum Merdeka di Sekolah Islam Terpadu',
            'Analisis Hukum Ekonomi Syariah terhadap Praktik Jual Beli Online',
            'Perancangan Aplikasi Monitoring Kegiatan Santri Berbasis Mobile',
            'Dinamika Psikologis Mahasiswa Tingkat Akhir dalam Menyusun Skripsi',
            'Optimalisasi Layanan Publik Berbasis Teknologi Informasi di Perpustakaan',
            'Konsep Pendidikan Karakter Perspektif Pendidikan Islam Kontemporer',
            'Analisis Kualitas Pelayanan Perpustakaan terhadap Kepuasan Pemustaka',
        ];

        // =========================================================
        // 5. LAYANAN CEK PLAGIASI (TUGAS AKHIR)
        // =========================================================
        if (DB::table('layanan_plagiasis')->count() === 0 && $mahasiswa2022->isNotEmpty()) {
            $persentaseList = [18.5, 24.0, 12.3, 28.4, 14.7, 35.2, 9.8, 24.6, 19.9, 30.1, 11.5, 27.3];

            foreach ($mahasiswa2022->take(12) as $i => $mahasiswa) {
                $updateCount = $i < 3 ? 2 : 1;
                $hasRiwayat = $i !== 11;
                $filePath = $this->dummyPdf(
                    'cekplagiasi/tugas-akhir/dummy-cek-plagiasi-'.($i + 1).'.pdf',
                    'Dokumen Cek Plagiasi Dummy '.($i + 1).' - '.$mahasiswa->nama
                );

                $layananId = DB::table('layanan_plagiasis')->insertGetId([
                    'mahasiswa_id' => $mahasiswa->id,
                    'dosen_id' => $dosens[$i % $dosens->count()]->id,
                    'dosen2_id' => $dosens[($i + 1) % $dosens->count()]->id,
                    'nama' => $mahasiswa->nama,
                    'judul' => $judulSkripsi[$i % count($judulSkripsi)],
                    'ket' => $i < 9 ? 'Terverifikasi' : 'Permohonan Terkirim',
                    'file' => $filePath,
                    'update_count' => $updateCount,
                    'created_at' => $now->copy()->subDays($i + 2),
                    'updated_at' => $now->copy()->subDays($i),
                ]);

                if (! $hasRiwayat) {
                    continue;
                }

                $persentase = $persentaseList[$i];

                if ($updateCount === 2) {
                    $firstPercentage = min(100, round($persentase + 8.5, 2));
                    DB::table('riwayat_plagiasis')->insert([
                        [
                            'layanan_plagiasi_id' => $layananId,
                            'persentase' => $firstPercentage,
                            'hasil' => $this->dummyPdf(
                                'cekplagiasi/tugas-akhir/hasil/dummy-hasil-'.($i + 1).'-1.pdf',
                                'Hasil Cek Plagiasi ke-1 - '.$mahasiswa->nama
                            ),
                            'created_at' => $now->copy()->subDays($i + 5),
                            'updated_at' => $now->copy()->subDays($i + 5),
                        ],
                        [
                            'layanan_plagiasi_id' => $layananId,
                            'persentase' => $persentase,
                            'hasil' => $this->dummyPdf(
                                'cekplagiasi/tugas-akhir/hasil/dummy-hasil-'.($i + 1).'-2.pdf',
                                'Hasil Cek Plagiasi ke-2 - '.$mahasiswa->nama
                            ),
                            'created_at' => $now->copy()->subDays($i),
                            'updated_at' => $now->copy()->subDays($i),
                        ],
                    ]);
                } else {
                    DB::table('riwayat_plagiasis')->insert([
                        'layanan_plagiasi_id' => $layananId,
                        'persentase' => $persentase,
                        'hasil' => $this->dummyPdf(
                            'cekplagiasi/tugas-akhir/hasil/dummy-hasil-'.($i + 1).'.pdf',
                            'Hasil Cek Plagiasi - '.$mahasiswa->nama
                        ),
                        'created_at' => $now->copy()->subDays($i),
                        'updated_at' => $now->copy()->subDays($i),
                    ]);
                }
            }
        }

        // =========================================================
        // 6. LAYANAN CEK PLAGIASI NON TUGAS AKHIR
        // =========================================================
        if (DB::table('layanan_plagiasinontas')->count() === 0) {
            $nontaData = [
                ['Ahmad Fauzi', 'Artikel Jurnal', '081234567801', 'Slamet', 'Peningkatan Kompetensi Guru dalam Pembelajaran Daring'],
                ['Siti Aisyah', 'Laporan Penelitian', '081234567802', 'Farah Lailatul Maulida', 'Efektivitas Program Literasi Sekolah'],
                ['Muhammad Rizki', 'Non Tugas Akhir', '081234567803', 'Slamet', 'Analisis Kepuasan Pemustaka terhadap Layanan Perpustakaan'],
                ['Nurul Hidayah', 'Artikel Jurnal', '081234567804', 'Farah Lailatul Maulida', 'Peran Perpustakaan dalam Mendukung Tri Dharma Perguruan Tinggi'],
                ['Ali Mustofa', 'Buku', '081234567805', 'Slamet', 'Panduan Praktikum Jaringan Komputer Dasar'],
                ['Dewi Lestari', 'Laporan Penelitian', '081234567806', 'Farah Lailatul Maulida', 'Model Pembelajaran Bahasa Arab Berbasis Teknologi'],
                ['Hasan Basri', 'Non Tugas Akhir', '081234567807', 'Slamet', 'Dinamika Hukum Keluarga di Era Digital'],
                ['Rina Wulandari', 'Artikel Jurnal', '081234567808', 'Farah Lailatul Maulida', 'Pengembangan Media Pembelajaran Interaktif'],
            ];
            $persentaseNonta = [20.5, 17.0, 33.4, 12.8, 25.1];

            $rows = [];
            foreach ($nontaData as $i => [$nama, $ket, $kontak, $petugas, $judul]) {
                $hasHasil = $i < 5;
                $rows[] = [
                    'nama' => $nama,
                    'ket' => $ket,
                    'kontak' => $kontak,
                    'petugas' => $petugas,
                    'judul' => $judul,
                    'file' => $this->dummyPdf(
                        'cekplagiasi/non-tugas-akhir/dummy-file-nonta-'.($i + 1).'.pdf',
                        'Dokumen Non Tugas Akhir '.($i + 1).' - '.$nama
                    ),
                    'hasil' => $hasHasil
                        ? $this->dummyPdf(
                            'cekplagiasi/non-tugas-akhir/hasil/dummy-hasil-nonta-'.($i + 1).'.pdf',
                            'Hasil Non Tugas Akhir '.($i + 1).' - '.$nama
                        )
                        : null,
                    'persentase' => $hasHasil ? $persentaseNonta[$i] : null,
                    'update_count' => 1,
                    'created_at' => $now->copy()->subDays($i + 1),
                    'updated_at' => $now->copy()->subDays($i),
                ];
            }
            DB::table('layanan_plagiasinontas')->insert($rows);
        }

        // =========================================================
        // 7. SKRIPSI (KATALOG)
        // =========================================================
        if (DB::table('skripsis')->count() === 0) {
            $prodiMap = DB::table('prodis')->get()->keyBy('id');
            $plagiasis = DB::table('layanan_plagiasis')->orderBy('id')->get();
            $plagiasiByMahasiswa = $plagiasis->keyBy('mahasiswa_id');

            $skripsiMahasiswa = $mahasiswa2022->take(8)
                ->concat($mahasiswa2021->take(4))
                ->values();

            $rows = [];
            foreach ($skripsiMahasiswa as $i => $mahasiswa) {
                $lulusan = (int) $mahasiswa->angkatan + 4;
                $prodi = $prodiMap->get($mahasiswa->prodi_id);
                $layanan = $plagiasiByMahasiswa->get($mahasiswa->id);

                $rows[] = [
                    'layanan_plagiasi_id' => $layanan?->id,
                    'label' => ($prodi?->kode ?? 'UNK').'.'.substr((string) $lulusan, -2).'.'.substr($mahasiswa->nim, -3),
                    'nim' => $mahasiswa->nim,
                    'pengarang' => $mahasiswa->nama,
                    'judul' => $judulSkripsi[$i % count($judulSkripsi)],
                    'lulusan' => (string) $lulusan,
                    'prodi_id' => $mahasiswa->prodi_id,
                    'created_at' => $now->copy()->subDays($i),
                    'updated_at' => $now->copy()->subDays($i),
                ];
            }
            DB::table('skripsis')->insert($rows);
        }

        // =========================================================
        // 8. LAYANAN KARTU ANGGOTA
        // =========================================================
        if (DB::table('layanan_kartus')->count() === 0) {
            $namaPutra = ['Ahmad Fauzi', 'Muhammad Rizki', 'Ali Mustofa', 'Hasan Basri', 'Zainal Abidin', 'Fikri Haikal', 'Rizal Maulana', 'Agus Setiawan'];
            $namaPutri = ['Siti Aisyah', 'Nurul Hidayah', 'Dewi Lestari', 'Rina Wulandari', 'Lailatul Badriyah', 'Fitri Handayani', 'Anisa Rahma', 'Putri Ayu'];
            $petugasPutra = ['Slamet', 'Harif', 'Syamsuddin', 'Dani', 'Mustofa'];
            $petugasPutri = ['Farah Lailatul Maulida', 'Camelia Putri Amalia'];
            $kategoriList = ['Mahasiswa Baru', 'Perpanjang/Cetak Ulang', 'Anggota Baru'];
            $asramaList = ['A.01', 'A.05', 'G.08', 'G.17', 'MA.10', 'NQ. 17', 'D. 07', 'AK.06', 'Al-Iflah.02'];
            $shifList = ['Pagi', 'Siang', 'Malam', 'di Luar Jam Kerja'];

            $rows = [];
            $totalKartu = 24;
            for ($i = 0; $i < $totalKartu; $i++) {
                if ($i < 16) {
                    $created = now()->copy()->startOfMonth()
                        ->addDays($i % max(1, now()->day))
                        ->setTime(8 + ($i % 8), ($i * 7) % 60);
                } else {
                    $prev = now()->copy()->subMonthNoOverflow();
                    $created = $prev->copy()->startOfMonth()
                        ->addDays(($i - 16) * 3 % $prev->daysInMonth)
                        ->setTime(9 + ($i % 7), ($i * 5) % 60);
                }

                $isPutra = $i % 2 === 0;
                $jk = $isPutra ? 'Putra' : 'Putri';
                $nama = $isPutra
                    ? $namaPutra[($i / 2) % count($namaPutra)]
                    : $namaPutri[(int) floor($i / 2) % count($namaPutri)];
                $kategori = $kategoriList[$i % count($kategoriList)];
                $ket = $i % 6 === 5 ? null : 'Selesai';
                $bulan = $created->copy()->locale('id')->isoFormat('MMMM-Y');
                $slug1 = $kategori.'-'.$bulan.'-'.$jk;

                $rows[] = [
                    'jk' => $jk,
                    'idanggota' => 'OPAC'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                    'nama' => $nama,
                    'asrama' => $asramaList[$i % count($asramaList)],
                    'kategori' => $kategori,
                    'petugas' => $isPutra
                        ? $petugasPutra[$i % count($petugasPutra)]
                        : $petugasPutri[$i % count($petugasPutri)],
                    'shif' => $shifList[$i % count($shifList)],
                    'ket' => $ket,
                    'slug1' => $slug1,
                    'slug2' => $slug1.'-'.($ket ?? 'Belum'),
                    'created_at' => $created,
                    'updated_at' => $created,
                ];
            }
            DB::table('layanan_kartus')->insert($rows);
        }

        // =========================================================
        // 9. KASIR - PRODUK
        // =========================================================
        if (DB::table('produks')->count() === 0) {
            $produkData = [
                ['Print Hitam Putih', 'Lembar', '500', 'Ada', 'Print'],
                ['Print Warna', 'Lembar', '1500', 'Ada', 'Print'],
                ['Print Foto', 'Lembar', '5000', 'Ada', 'Print'],
                ['Fotocopy Hitam Putih', 'Lembar', '300', 'Ada', 'Foto Copy'],
                ['Fotocopy Warna', 'Lembar', '1000', 'Ada', 'Foto Copy'],
                ['Jilid Buku', 'Pcs', '5000', 'Ada', 'Foto Copy'],
                ['Laminating', 'Lembar', '3000', 'Ada', 'Foto Copy'],
                ['Map Plastik', 'Pcs', '2000', 'Habis', 'Foto Copy'],
            ];

            $rows = [];
            foreach ($produkData as [$produk, $satuan, $harga, $stok, $kategori]) {
                $rows[] = [
                    'produk' => $produk,
                    'satuan' => $satuan,
                    'harga' => $harga,
                    'stok' => $stok,
                    'kategori' => $kategori,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            DB::table('produks')->insert($rows);
        }

        // =========================================================
        // 10. KASIR - TRANSAKSI & DETAIL
        // =========================================================
        if (DB::table('transaksis')->count() === 0) {
            $produks = DB::table('produks')->orderBy('id')->get();
            $kasirList = ['Putra', 'Putri', 'FIK', 'FSEI'];

            for ($i = 0; $i < 12; $i++) {
                $created = now()->copy()->startOfMonth()
                    ->addDays($i % max(1, now()->day))
                    ->setTime(9 + ($i % 7), ($i * 11) % 60);

                $detailCount = ($i % 3) + 1;
                $details = [];
                $total = 0;

                for ($j = 0; $j < $detailCount; $j++) {
                    $produk = $produks[($i + $j * 2) % $produks->count()];
                    $qty = 1 + (($i + $j) % 5);
                    $subtotal = (int) $produk->harga * $qty;
                    $total += $subtotal;
                    $details[] = [
                        'produk_id' => $produk->id,
                        'qty' => $qty,
                        'subtotal' => $subtotal,
                        'created_at' => $created,
                        'updated_at' => $created,
                    ];
                }

                $uangDibayar = (int) (ceil($total / 5000) * 5000);
                if ($uangDibayar < $total) {
                    $uangDibayar = $total;
                }

                $transaksiId = DB::table('transaksis')->insertGetId([
                    'kasir' => $kasirList[$i % count($kasirList)],
                    'total_harga' => $total,
                    'potongan' => 0,
                    'donasi' => 0,
                    'uang_dibayar' => $uangDibayar,
                    'uang_kembalian' => $uangDibayar - $total,
                    'created_at' => $created,
                    'updated_at' => $created,
                ]);

                foreach ($details as &$detail) {
                    $detail['transaksi_id'] = $transaksiId;
                }
                unset($detail);

                DB::table('transaksi_details')->insert($details);
            }
        }
    }

    /**
     * Buat file PDF dummy di storage publik agar tautan unduhan tidak 404.
     */
    private function dummyPdf(string $path, string $title): string
    {
        $disk = Storage::disk('public');

        if (! $disk->exists($path)) {
            $pdf = new \Dompdf\Dompdf();
            $pdf->loadHtml(
                '<html><body>'
                .'<h2>Dokumen Dummy</h2>'
                .'<p>'.e($title).'</p>'
                .'<p>File ini dibuat otomatis oleh DummyDataSeeder untuk keperluan data dummy.</p>'
                .'</body></html>'
            );
            $pdf->setPaper('A4');
            $disk->put($path, $pdf->output());
        }

        return $path;
    }
}
