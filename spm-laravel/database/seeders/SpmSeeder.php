<?php

namespace Database\Seeders;

use App\Models\Spm;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SpmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Spm::create([
            'pegawai_id' => 1,
            'jenis_laporan' => 'Laporan Realisasi SPM Pendidikan',
            'periode' => 'H1',
            'tanggal_mulai' => '2025-11-01',
            'tanggal_deadline' => '2025-11-05',
            'status' => 'Belum Lapor',
            'keterangan' => 'Reminder Terkirim',
        ]);

        Spm::create([
            'pegawai_id' => 2,
            'jenis_laporan' => 'SPM Kesehatan Masyarakat',
            'periode' => 'M2',
            'tanggal_mulai' => '2025-11-01',
            'tanggal_deadline' => '2025-11-10',
            'status' => 'Sudah Lapor',
            'keterangan' => null,
        ]);

        Spm::create([
            'pegawai_id' => 3,
            'jenis_laporan' => 'SPM Pelayanan Sosial Dasar',
            'periode' => 'H3',
            'tanggal_mulai' => '2025-11-01',
            'tanggal_deadline' => '2025-11-07',
            'status' => 'Belum Lapor',
            'keterangan' => 'Reminder Gagal',
        ]);

        Spm::create([
            'pegawai_id' => 1,
            'jenis_laporan' => 'SPM Infrastruktur Dasar',
            'periode' => 'H2',
            'tanggal_mulai' => '2025-11-01',
            'tanggal_deadline' => '2025-11-06',
            'status' => 'Proses',
            'keterangan' => null,
        ]);
    }
}
