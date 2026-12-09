<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instrukturs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_instruktur', 20)->unique();
            $table->string('nama');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('no_telepon', 20);
            $table->string('email')->nullable();
            $table->string('spesialisasi');
            $table->text('alamat')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        Schema::create('siswas', function (Blueprint $table) {
            $table->id();
            $table->string('kode_siswa', 20)->unique();
            $table->string('nama');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->date('tanggal_lahir')->nullable();
            $table->string('no_telepon', 20);
            $table->string('email')->nullable();
            $table->string('nama_wali')->nullable();
            $table->text('alamat')->nullable();
            $table->date('tanggal_daftar');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        Schema::create('alat_musiks', function (Blueprint $table) {
            $table->id();
            $table->string('kode_alat', 20)->unique();
            $table->string('nama_alat');
            $table->string('kategori', 50);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('haris', function (Blueprint $table) {
            $table->id();
            $table->string('nama_hari', 20)->unique();
            $table->unsignedTinyInteger('urutan');
            $table->timestamps();
        });

        Schema::create('ruangans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_ruangan', 20)->unique();
            $table->string('nama_ruangan');
            $table->unsignedInteger('kapasitas')->default(1);
            $table->string('fasilitas')->nullable();
            $table->enum('status', ['tersedia', 'perbaikan'])->default('tersedia');
            $table->timestamps();
        });

        Schema::create('biayas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_biaya');
            $table->enum('kategori', ['pendaftaran', 'bulanan', 'ujian', 'lainnya'])->default('bulanan');
            $table->unsignedBigInteger('nominal');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('jams', function (Blueprint $table) {
            $table->id();
            $table->string('label', 50);
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jams');
        Schema::dropIfExists('biayas');
        Schema::dropIfExists('ruangans');
        Schema::dropIfExists('haris');
        Schema::dropIfExists('alat_musiks');
        Schema::dropIfExists('siswas');
        Schema::dropIfExists('instrukturs');
    }
};
