<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kelas', 20)->unique();
            $table->string('nama_kelas');
            $table->foreignId('instruktur_id')->constrained('instrukturs')->restrictOnDelete();
            $table->foreignId('alat_musik_id')->constrained('alat_musiks')->restrictOnDelete();
            $table->foreignId('hari_id')->constrained('haris')->restrictOnDelete();
            $table->foreignId('jam_id')->constrained('jams')->restrictOnDelete();
            $table->foreignId('ruangan_id')->constrained('ruangans')->restrictOnDelete();
            $table->foreignId('biaya_id')->nullable()->constrained('biayas')->nullOnDelete();
            $table->date('tanggal_mulai');
            $table->enum('status', ['aktif', 'selesai', 'nonaktif'])->default('aktif');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('kelas_siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['kelas_id', 'siswa_id']);
        });

        Schema::create('penilaians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->foreignId('instruktur_id')->constrained('instrukturs')->restrictOnDelete();
            $table->date('tanggal_penilaian');
            $table->unsignedTinyInteger('nilai_teknik');
            $table->unsignedTinyInteger('nilai_teori');
            $table->decimal('nilai_akhir', 5, 2);
            $table->string('predikat', 10);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->string('no_invoice', 30)->unique();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->nullOnDelete();
            $table->foreignId('biaya_id')->nullable()->constrained('biayas')->nullOnDelete();
            $table->string('jenis_pembayaran', 100);
            $table->unsignedBigInteger('nominal');
            $table->date('tanggal_bayar');
            $table->enum('metode_pembayaran', ['Tunai', 'Transfer', 'QRIS'])->default('Tunai');
            $table->enum('status', ['lunas', 'belum_lunas'])->default('lunas');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('sertifikats', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_sertifikat', 50)->unique();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->nullOnDelete();
            $table->foreignId('alat_musik_id')->nullable()->constrained('alat_musiks')->nullOnDelete();
            $table->string('judul_sertifikat');
            $table->string('tingkat', 50)->default('Dasar');
            $table->string('predikat', 50)->default('Sangat Baik');
            $table->date('tanggal_terbit');
            $table->string('penandatangan');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('lomba_musiks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lomba');
            $table->date('tanggal_lomba');
            $table->string('lokasi')->nullable();
            $table->string('kategori', 100)->nullable();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->foreignId('alat_musik_id')->nullable()->constrained('alat_musiks')->nullOnDelete();
            $table->string('prestasi', 100);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lomba_musiks');
        Schema::dropIfExists('sertifikats');
        Schema::dropIfExists('pembayarans');
        Schema::dropIfExists('penilaians');
        Schema::dropIfExists('kelas_siswa');
        Schema::dropIfExists('kelas');
    }
};
