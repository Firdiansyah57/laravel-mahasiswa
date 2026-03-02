<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run(): void
    {
        DB::table('mahasiswa')->insert([
            [
                'nim' => '2021001',
                'nama' => 'Ahmad Fauzi',
                'fakultas' => 'Teknik',
                'jurusan' => 'Teknik Informatika',
                'alamat' => 'Jakarta',
                'no_hp' => '081234567801',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nim' => '2021002',
                'nama' => 'Siti Aisyah',
                'fakultas' => 'Ekonomi',
                'jurusan' => 'Manajemen',
                'alamat' => 'Bandung',
                'no_hp' => '081234567802',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nim' => '2021003',
                'nama' => 'Budi Santoso',
                'fakultas' => 'Hukum',
                'jurusan' => 'Ilmu Hukum',
                'alamat' => 'Surabaya',
                'no_hp' => '081234567803',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nim' => '2021004',
                'nama' => 'Rina Marlina',
                'fakultas' => 'Teknik',
                'jurusan' => 'Teknik Sipil',
                'alamat' => 'Yogyakarta',
                'no_hp' => '081234567804',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nim' => '2021005',
                'nama' => 'Dedi Kurniawan',
                'fakultas' => 'Pertanian',
                'jurusan' => 'Agroteknologi',
                'alamat' => 'Malang',
                'no_hp' => '081234567805',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nim' => '2021006',
                'nama' => 'Putri Lestari',
                'fakultas' => 'Kedokteran',
                'jurusan' => 'Pendidikan Dokter',
                'alamat' => 'Medan',
                'no_hp' => '081234567806',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nim' => '2021007',
                'nama' => 'Andi Saputra',
                'fakultas' => 'Teknik',
                'jurusan' => 'Teknik Elektro',
                'alamat' => 'Makassar',
                'no_hp' => '081234567807',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nim' => '2021008',
                'nama' => 'Lina Oktaviani',
                'fakultas' => 'Ilmu Komputer',
                'jurusan' => 'Sistem Informasi',
                'alamat' => 'Semarang',
                'no_hp' => '081234567808',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nim' => '2021009',
                'nama' => 'Rudi Hartono',
                'fakultas' => 'Ekonomi',
                'jurusan' => 'Akuntansi',
                'alamat' => 'Bogor',
                'no_hp' => '081234567809',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nim' => '2021010',
                'nama' => 'Maya Sari',
                'fakultas' => 'Psikologi',
                'jurusan' => 'Psikologi',
                'alamat' => 'Palembang',
                'no_hp' => '081234567810',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }

}
