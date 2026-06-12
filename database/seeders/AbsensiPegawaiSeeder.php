<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AbsensiPegawaiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('jabatan')->insert([
            [
                'id' => 1,
                'nama_jabatan' => 'Manager',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 2,
                'nama_jabatan' => 'Staff',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 3,
                'nama_jabatan' => 'HRD',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        DB::table('users')->insert([
            [
                'id' => 1,
                'username' => 'admin',
                'password' => Hash::make('123456'),
                'nama' => 'Administrator',
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 2,
                'username' => 'petugas',
                'password' => Hash::make('123456'),
                'nama' => 'Petugas Absensi',
                'role' => 'petugas',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        DB::table('pegawai')->insert([
            [
                'id' => 1,
                'nip' => 'PGW001',
                'nama' => 'Budi Santoso',
                'jabatan_id' => 2,
                'jenis_kelamin' => 'Laki-Laki',
                'no_hp' => '081234567890',
                'alamat' => 'Medan',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 2,
                'nip' => 'PGW002',
                'nama' => 'Siti Aisyah',
                'jabatan_id' => 1,
                'jenis_kelamin' => 'Perempuan',
                'no_hp' => '081234567891',
                'alamat' => 'Binjai',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        DB::table('absensi')->insert([
            [
                'pegawai_id' => 1,
                'tanggal' => now()->format('Y-m-d'),
                'jam_masuk' => '08:00:00',
                'jam_keluar' => '17:00:00',
                'status' => 'Hadir',
                'keterangan' => 'Tepat waktu',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'pegawai_id' => 2,
                'tanggal' => now()->format('Y-m-d'),
                'jam_masuk' => '08:10:00',
                'jam_keluar' => '17:00:00',
                'status' => 'Terlambat',
                'keterangan' => 'Macet',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        DB::table('izin')->insert([
            [
                'pegawai_id' => 1,
                'tanggal' => now()->addDay()->format('Y-m-d'),
                'alasan' => 'Sakit',
                'status' => 'Disetujui',
                'file' => null,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}