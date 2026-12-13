<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\RuangSidang;
use App\Models\Topik;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Demo 3 Role (Password semua: password123)
        User::create([
            'name' => 'Admin SITAApp',
            'email' => 'admin@sitaapp.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Dr. Budi Santoso, M.Kom.',
            'email' => 'dosen@sitaapp.test',
            'password' => Hash::make('password123'),
            'role' => 'dosen',
        ]);

        User::create([
            'name' => 'Ade Lina Nabila Wardah',
            'email' => 'mahasiswa@sitaapp.test',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
        ]);

        // 2. Seeder Modul A: Topik & Bidang Minat
        Topik::insert([
            [
                'nama' => 'Enterprise Architecture & IT Governance',
                'jenis' => 'Bidang Minat',
                'deskripsi' => 'Perancangan arsitektur enterprise menggunakan TOGAF dan tata kelola TI berbasis COBIT.',
            ],
            [
                'nama' => 'Pengembangan Sistem Informasi Berbasis Web',
                'jenis' => 'Topik Skripsi',
                'deskripsi' => 'Rancang bangun aplikasi sistem informasi terintegrasi menggunakan framework modern.',
            ],
            [
                'nama' => 'Business Process Modeling & ERP',
                'jenis' => 'Bidang Minat',
                'deskripsi' => 'Pemodelan proses bisnis BPMN dan implementasi sistem ERP pada perusahaan.',
            ],
        ]);

        // 3. Seeder Modul B: Dosen Pembimbing
        Dosen::create([
            'nama_dosen' => 'Dr. Budi Santoso, S.Kom., M.T.',
            'nidn' => '0412088501',
            'jabatan_fungsional' => 'Lektor Kepala',
            'kepakaran_riset' => 'Enterprise Architecture & IT Governance',
        ]);

        Dosen::create([
            'nama_dosen' => 'Siti Aminah, S.Si., M.Kom.',
            'nidn' => '0425039002',
            'jabatan_fungsional' => 'Lektor',
            'kepakaran_riset' => 'Data Analytics & Business Intelligence',
        ]);

        Dosen::create([
            'nama_dosen' => 'Rizky Pratama, S.T., M.Sc.',
            'nidn' => '0410119203',
            'jabatan_fungsional' => 'Asisten Ahli',
            'kepakaran_riset' => 'Software Engineering & UI/UX Design',
        ]);

        // 4. Seeder Modul C: Data Mahasiswa
        Mahasiswa::create([
            'nama' => 'Ade Lina Nabila Wardah',
            'nim' => '102022500369',
            'angkatan' => 2025,
            'sks' => 112,
            'status' => 'Aktif',
        ]);

        Mahasiswa::create([
            'nama' => 'Fawwaz Muhammad',
            'nim' => '102022500101',
            'angkatan' => 2025,
            'sks' => 110,
            'status' => 'Aktif',
        ]);

        Mahasiswa::create([
            'nama' => 'Silvya Putri',
            'nim' => '102022500102',
            'angkatan' => 2025,
            'sks' => 108,
            'status' => 'Aktif',
        ]);

        // 5. Seeder Modul D: Ruang & Fasilitas Sidang
        RuangSidang::create([
            'kode_ruangan' => 'TULT-0601',
            'nama_gedung' => 'Telkom University Landmark Tower (TULT)',
            'kapasitas' => 15,
            'fasilitas' => 'Proyektor, AC, Papan Tulis, Wi-Fi',
            'status_ruangan' => 'Tersedia',
        ]);

        RuangSidang::create([
            'kode_ruangan' => 'KU1-0302',
            'nama_gedung' => 'Gedung Kuliah Umum 1',
            'kapasitas' => 10,
            'fasilitas' => 'Smart TV, AC, Wi-Fi',
            'status_ruangan' => 'Tersedia',
        ]);
    }
}