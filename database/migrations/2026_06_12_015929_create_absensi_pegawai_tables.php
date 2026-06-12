<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {

            $table->id();

            $table->string('username')->unique();
            $table->string('password');

            $table->string('nama');

            $table->enum('role', [
                'admin',
                'petugas'
            ]);

            $table->timestamps();
        });

        Schema::create('jabatan', function (Blueprint $table) {

            $table->id();

            $table->string('nama_jabatan');

            $table->timestamps();
        });

        Schema::create('pegawai', function (Blueprint $table) {

            $table->id();

            $table->string('nip')->unique();

            $table->string('nama');

            $table->foreignId('jabatan_id')
                ->constrained('jabatan')
                ->cascadeOnDelete();

            $table->string('jenis_kelamin');

            $table->string('no_hp')->nullable();

            $table->text('alamat')->nullable();

            $table->string('foto')->nullable();

            $table->timestamps();
        });

        Schema::create('absensi', function (Blueprint $table) {

            $table->id();

            $table->foreignId('pegawai_id')
                ->constrained('pegawai')
                ->cascadeOnDelete();

            $table->date('tanggal');

            $table->time('jam_masuk')->nullable();

            $table->time('jam_keluar')->nullable();

            $table->enum('status', [
                'Hadir',
                'Terlambat',
                'Izin',
                'Sakit',
                'Alpha'
            ]);

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });

        Schema::create('izin', function (Blueprint $table) {

            $table->id();

            $table->foreignId('pegawai_id')
                ->constrained('pegawai')
                ->cascadeOnDelete();

            $table->date('tanggal');

            $table->text('alasan');

            $table->enum('status', [
                'Menunggu',
                'Disetujui',
                'Ditolak'
            ])->default('Menunggu');

            $table->string('file')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('izin');
        Schema::dropIfExists('absensi');
        Schema::dropIfExists('pegawai');
        Schema::dropIfExists('jabatan');
        Schema::dropIfExists('users');
    }
};