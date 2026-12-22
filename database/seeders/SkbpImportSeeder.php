<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class SkbpImportSeeder extends Seeder
{
    /**
     * Impor seluruh data SKBP 2024 dari Data_SKBP_2024.xlsx ke tabel layanan_bebastanggungans.
     */
    public function run(): void
    {
        $filePath = base_path('Data_SKBP_2024.xlsx');

        if (! is_file($filePath)) {
            throw new \RuntimeException('File Data_SKBP_2024.xlsx tidak ditemukan di: '.$filePath);
        }

        $spreadsheet = IOFactory::load($filePath);
        $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, false);

        // Cari baris header (baris yang kolom pertamanya "ID").
        $headerRowIndex = null;
        foreach ($rows as $index => $row) {
            if (strcasecmp(trim((string) ($row[0] ?? '')), 'ID') === 0) {
                $headerRowIndex = $index;
                break;
            }
        }

        if ($headerRowIndex === null) {
            throw new \RuntimeException('Header "ID" tidak ditemukan pada file Data_SKBP_2024.xlsx.');
        }

        $now = now();
        $records = [];

        for ($i = $headerRowIndex + 1; $i < count($rows); $i++) {
            $row = $rows[$i];

            $id = trim((string) ($row[0] ?? ''));
            $nim = trim((string) ($row[2] ?? ''));

            if ($id === '' && $nim === '') {
                continue;
            }

            $ket = trim((string) ($row[11] ?? ''));

            $record = [
                'angkatan' => trim((string) ($row[1] ?? '')),
                'nim' => $nim,
                'nama' => trim((string) ($row[3] ?? '')),
                'pend_pagi' => trim((string) ($row[4] ?? '')),
                'prodi' => trim((string) ($row[5] ?? '')),
                'kecamatan' => trim((string) ($row[6] ?? '')),
                'kabupaten' => trim((string) ($row[7] ?? '')),
                'provinsi' => trim((string) ($row[8] ?? '')),
                'asrama' => trim((string) ($row[9] ?? '')),
                'judul' => trim((string) ($row[10] ?? '')),
                'ket' => $ket !== '' ? $ket : null,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (is_numeric($id)) {
                $record['id'] = (int) $id;
            }

            $records[] = $record;
        }

        if (empty($records)) {
            $this->command?->warn('Tidak ada data yang bisa diimpor dari Data_SKBP_2024.xlsx.');

            return;
        }

        $hasIds = count(array_filter($records, fn ($record) => isset($record['id']))) === count($records);

        DB::transaction(function () use ($records, $hasIds) {
            foreach (array_chunk($records, 200) as $chunk) {
                if ($hasIds) {
                    DB::table('layanan_bebastanggungans')->upsert(
                        $chunk,
                        ['id'],
                        [
                            'angkatan',
                            'nim',
                            'nama',
                            'pend_pagi',
                            'prodi',
                            'kecamatan',
                            'kabupaten',
                            'provinsi',
                            'asrama',
                            'judul',
                            'ket',
                            'updated_at',
                        ]
                    );
                } else {
                    foreach ($chunk as $record) {
                        unset($record['id']);
                        DB::table('layanan_bebastanggungans')->insert($record);
                    }
                }
            }
        });

        $this->command?->info('Berhasil mengimpor '.count($records).' data SKBP 2024 ke tabel layanan_bebastanggungans.');
    }
}
