<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SmkSubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            // Umum (keep existing or add more)
            ['name' => 'Matematika'],
            ['name' => 'Bahasa Inggris'],
            ['name' => 'Bahasa Indonesia'],
            ['name' => 'Pendidikan Agama'],
            ['name' => 'Pendidikan Pancasila'],
            
            // PPLG / RPL
            ['name' => 'Pemrograman Dasar'],
            ['name' => 'Pemrograman Web dan Perangkat Bergerak'],
            ['name' => 'Basis Data'],
            ['name' => 'Pemrograman Berorientasi Objek'],
            
            // TJKT / TKJ
            ['name' => 'Komputer dan Jaringan Dasar'],
            ['name' => 'Administrasi Infrastruktur Jaringan'],
            ['name' => 'Administrasi Sistem Jaringan'],
            ['name' => 'Teknologi Layanan Jaringan'],
            
            // AKKUL / Akuntansi
            ['name' => 'Akuntansi Dasar'],
            ['name' => 'Akuntansi Keuangan'],
            ['name' => 'Praktikum Akuntansi Perusahaan Jasa'],
            ['name' => 'Akuntansi Lembaga/Instansi Pemerintah'],
            
            // MPLB / OTKP
            ['name' => 'Administrasi Umum'],
            ['name' => 'Kearsipan'],
            ['name' => 'Korespondensi'],
            ['name' => 'Manajemen Perkantoran'],
            
            // Kewirausahaan
            ['name' => 'Produk Kreatif dan Kewirausahaan (PKK)'],
        ];

        foreach ($subjects as $subject) {
            \App\Models\Subject::updateOrCreate(['name' => $subject['name']], $subject);
        }
    }
}
