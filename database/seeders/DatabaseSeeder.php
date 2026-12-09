<?php

namespace Database\Seeders;

use App\Models\AlatMusik;
use App\Models\Biaya;
use App\Models\Hari;
use App\Models\Instruktur;
use App\Models\Jam;
use App\Models\Kelas;
use App\Models\LombaMusik;
use App\Models\Pembayaran;
use App\Models\Penilaian;
use App\Models\Ruangan;
use App\Models\Sertifikat;
use App\Models\Siswa;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::updateOrCreate(
            ['email' => 'admin@sakursusmusik.id'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
            ]
        );

        // Hari
        $hariList = [
            ['nama_hari' => 'Senin', 'urutan' => 1],
            ['nama_hari' => 'Selasa', 'urutan' => 2],
            ['nama_hari' => 'Rabu', 'urutan' => 3],
            ['nama_hari' => 'Kamis', 'urutan' => 4],
            ['nama_hari' => 'Jumat', 'urutan' => 5],
            ['nama_hari' => 'Sabtu', 'urutan' => 6],
            ['nama_hari' => 'Minggu', 'urutan' => 7],
        ];
        foreach ($hariList as $h) {
            Hari::updateOrCreate(['nama_hari' => $h['nama_hari']], $h);
        }

        // Jam
        $jamList = [
            ['label' => 'Sesi 1 (Pagi)', 'jam_mulai' => '09:00', 'jam_selesai' => '10:00'],
            ['label' => 'Sesi 2 (Pagi)', 'jam_mulai' => '10:15', 'jam_selesai' => '11:15'],
            ['label' => 'Sesi 3 (Siang)', 'jam_mulai' => '13:00', 'jam_selesai' => '14:00'],
            ['label' => 'Sesi 4 (Siang)', 'jam_mulai' => '14:15', 'jam_selesai' => '15:15'],
            ['label' => 'Sesi 5 (Sore)', 'jam_mulai' => '15:30', 'jam_selesai' => '16:30'],
            ['label' => 'Sesi 6 (Sore)', 'jam_mulai' => '16:45', 'jam_selesai' => '17:45'],
        ];
        foreach ($jamList as $j) {
            Jam::updateOrCreate(['label' => $j['label']], $j);
        }

        // Alat Musik
        $alatList = [
            ['kode_alat' => 'ALT-001', 'nama_alat' => 'Piano Klasik', 'kategori' => 'Tekan', 'keterangan' => 'Upright & Grand Piano untuk pembelajaran klasik dan pop'],
            ['kode_alat' => 'ALT-002', 'nama_alat' => 'Gitar Akustik', 'kategori' => 'Petik', 'keterangan' => 'Gitar nilon dan string untuk fingerstyle & strumming'],
            ['kode_alat' => 'ALT-003', 'nama_alat' => 'Biola', 'kategori' => 'Gesek', 'keterangan' => 'Biola ukuran 4/4 dan 3/4 untuk tingkat dasar hingga mahir'],
            ['kode_alat' => 'ALT-004', 'nama_alat' => 'Drum Set', 'kategori' => 'Perkusi', 'keterangan' => 'Drum akustik lengkap dengan cymbal set'],
            ['kode_alat' => 'ALT-005', 'nama_alat' => 'Vokal', 'kategori' => 'Vokal', 'keterangan' => 'Pelatihan teknik pernapasan, intonasi, dan interpretasi lagu'],
            ['kode_alat' => 'ALT-006', 'nama_alat' => 'Saxophone Alto', 'kategori' => 'Tiup', 'keterangan' => 'Instrumen tiup jazz dan kontemporer'],
        ];
        foreach ($alatList as $a) {
            AlatMusik::updateOrCreate(['kode_alat' => $a['kode_alat']], $a);
        }

        // Ruangan
        $ruangList = [
            ['kode_ruangan' => 'RNG-01', 'nama_ruangan' => 'Studio Piano A1', 'kapasitas' => 4, 'fasilitas' => 'Grand Piano, AC, Peredam Suara', 'status' => 'tersedia'],
            ['kode_ruangan' => 'RNG-02', 'nama_ruangan' => 'Studio Gitar B1', 'kapasitas' => 6, 'fasilitas' => 'Ampli Gitar, Stand Partitur, AC', 'status' => 'tersedia'],
            ['kode_ruangan' => 'RNG-03', 'nama_ruangan' => 'Studio Gesek & Tiup C1', 'kapasitas' => 5, 'fasilitas' => 'Cermin Latihan, Stand Partitur, AC', 'status' => 'tersedia'],
            ['kode_ruangan' => 'RNG-04', 'nama_ruangan' => 'Studio Perkusi D1', 'kapasitas' => 3, 'fasilitas' => 'Drum Set Akustik, Peredam Khusus, AC', 'status' => 'tersedia'],
            ['kode_ruangan' => 'RNG-05', 'nama_ruangan' => 'Ruang Vokal E1', 'kapasitas' => 4, 'fasilitas' => 'Keyboard Pengiring, Mic Condenser, AC', 'status' => 'tersedia'],
        ];
        foreach ($ruangList as $r) {
            Ruangan::updateOrCreate(['kode_ruangan' => $r['kode_ruangan']], $r);
        }

        // Biaya
        $biayaList = [
            ['nama_biaya' => 'Biaya Pendaftaran Siswa Baru', 'kategori' => 'pendaftaran', 'nominal' => 250000, 'keterangan' => 'Dibayarkan satu kali saat registrasi awal'],
            ['nama_biaya' => 'SPP Bulanan Kelas Reguler', 'kategori' => 'bulanan', 'nominal' => 450000, 'keterangan' => '4x pertemuan per bulan (60 menit/pertemuan)'],
            ['nama_biaya' => 'SPP Bulanan Kelas Privat', 'kategori' => 'bulanan', 'nominal' => 750000, 'keterangan' => '4x pertemuan privat 1-on-1 per bulan'],
            ['nama_biaya' => 'Biaya Ujian Kenaikan Tingkat', 'kategori' => 'ujian', 'nominal' => 300000, 'keterangan' => 'Evaluasi teori dan praktik kenaikan grade'],
            ['nama_biaya' => 'Biaya Penerbitan Sertifikat', 'kategori' => 'lainnya', 'nominal' => 150000, 'keterangan' => 'Cetak sertifikat resmi kelulusan tingkat'],
        ];
        foreach ($biayaList as $b) {
            Biaya::updateOrCreate(['nama_biaya' => $b['nama_biaya']], $b);
        }

        // Instruktur
        $instrukturList = [
            ['kode_instruktur' => 'INS-001', 'nama' => 'Budi Santoso, S.Sn', 'jenis_kelamin' => 'L', 'no_telepon' => '081234567801', 'email' => 'budi@sakursusmusik.id', 'spesialisasi' => 'Piano Klasik', 'alamat' => 'Jl. Melati No. 12, Bandung', 'status' => 'aktif'],
            ['kode_instruktur' => 'INS-002', 'nama' => 'Clara Wijaya, M.Mus', 'jenis_kelamin' => 'P', 'no_telepon' => '081234567802', 'email' => 'clara@sakursusmusik.id', 'spesialisasi' => 'Biola', 'alamat' => 'Jl. Anggrek No. 45, Bandung', 'status' => 'aktif'],
            ['kode_instruktur' => 'INS-003', 'nama' => 'Dimas Pratama', 'jenis_kelamin' => 'L', 'no_telepon' => '081234567803', 'email' => 'dimas@sakursusmusik.id', 'spesialisasi' => 'Gitar Akustik', 'alamat' => 'Jl. Kenanga No. 8, Bandung', 'status' => 'aktif'],
            ['kode_instruktur' => 'INS-004', 'nama' => 'Rina Kartika, S.Pd', 'jenis_kelamin' => 'P', 'no_telepon' => '081234567804', 'email' => 'rina@sakursusmusik.id', 'spesialisasi' => 'Vokal', 'alamat' => 'Jl. Dahlia No. 21, Bandung', 'status' => 'aktif'],
            ['kode_instruktur' => 'INS-005', 'nama' => 'Hendra Kusuma', 'jenis_kelamin' => 'L', 'no_telepon' => '081234567805', 'email' => 'hendra@sakursusmusik.id', 'spesialisasi' => 'Drum Set', 'alamat' => 'Jl. Mawar No. 33, Bandung', 'status' => 'aktif'],
        ];
        foreach ($instrukturList as $ins) {
            Instruktur::updateOrCreate(['kode_instruktur' => $ins['kode_instruktur']], $ins);
        }

        // Siswa
        $siswaList = [
            ['kode_siswa' => 'SIS-001', 'nama' => 'Andini Putri Maharani', 'jenis_kelamin' => 'P', 'tanggal_lahir' => '2012-05-14', 'no_telepon' => '085611112201', 'email' => 'andini@gmail.com', 'nama_wali' => 'Ibu Sari', 'alamat' => 'Jl. Sukajadi No. 10', 'tanggal_daftar' => '2026-01-10', 'status' => 'aktif'],
            ['kode_siswa' => 'SIS-002', 'nama' => 'Rafael Alexander', 'jenis_kelamin' => 'L', 'tanggal_lahir' => '2010-08-22', 'no_telepon' => '085611112202', 'email' => 'rafael@gmail.com', 'nama_wali' => 'Bapak Anton', 'alamat' => 'Jl. Setiabudi No. 88', 'tanggal_daftar' => '2026-01-15', 'status' => 'aktif'],
            ['kode_siswa' => 'SIS-003', 'nama' => 'Nadia Azzahra', 'jenis_kelamin' => 'P', 'tanggal_lahir' => '2014-02-03', 'no_telepon' => '085611112203', 'email' => 'nadia@gmail.com', 'nama_wali' => 'Ibu Dewi', 'alamat' => 'Jl. Dago No. 54', 'tanggal_daftar' => '2026-02-01', 'status' => 'aktif'],
            ['kode_siswa' => 'SIS-004', 'nama' => 'Kevin Gunawan', 'jenis_kelamin' => 'L', 'tanggal_lahir' => '2009-11-19', 'no_telepon' => '085611112204', 'email' => 'kevin@gmail.com', 'nama_wali' => 'Bapak Hendri', 'alamat' => 'Jl. Cihampelas No. 27', 'tanggal_daftar' => '2026-02-12', 'status' => 'aktif'],
            ['kode_siswa' => 'SIS-005', 'nama' => 'Siti Nurhaliza', 'jenis_kelamin' => 'P', 'tanggal_lahir' => '2011-07-30', 'no_telepon' => '085611112205', 'email' => 'siti@gmail.com', 'nama_wali' => 'Ibu Aminah', 'alamat' => 'Jl. Buah Batu No. 102', 'tanggal_daftar' => '2026-03-05', 'status' => 'aktif'],
            ['kode_siswa' => 'SIS-006', 'nama' => 'Bagas Saputra', 'jenis_kelamin' => 'L', 'tanggal_lahir' => '2013-04-09', 'no_telepon' => '085611112206', 'email' => 'bagas@gmail.com', 'nama_wali' => 'Bapak Wahyu', 'alamat' => 'Jl. Antapani No. 19', 'tanggal_daftar' => '2026-03-20', 'status' => 'aktif'],
        ];
        foreach ($siswaList as $s) {
            Siswa::updateOrCreate(['kode_siswa' => $s['kode_siswa']], $s);
        }

        // Map hari urutan (1=Senin ... 7=Minggu) using Carbon dayOfWeekIso
        $todayUrutan = Carbon::now()->dayOfWeekIso;
        $hariToday = Hari::where('urutan', $todayUrutan)->first() ?? Hari::first();
        $hariLain1 = Hari::where('urutan', ($todayUrutan % 7) + 1)->first() ?? Hari::first();
        $hariLain2 = Hari::where('urutan', (($todayUrutan + 1) % 7) + 1)->first() ?? Hari::first();

        $ins1 = Instruktur::where('kode_instruktur', 'INS-001')->first();
        $ins2 = Instruktur::where('kode_instruktur', 'INS-002')->first();
        $ins3 = Instruktur::where('kode_instruktur', 'INS-003')->first();
        $ins4 = Instruktur::where('kode_instruktur', 'INS-004')->first();

        $alt1 = AlatMusik::where('kode_alat', 'ALT-001')->first();
        $alt2 = AlatMusik::where('kode_alat', 'ALT-002')->first();
        $alt3 = AlatMusik::where('kode_alat', 'ALT-003')->first();
        $alt5 = AlatMusik::where('kode_alat', 'ALT-005')->first();

        $rng1 = Ruangan::where('kode_ruangan', 'RNG-01')->first();
        $rng2 = Ruangan::where('kode_ruangan', 'RNG-02')->first();
        $rng3 = Ruangan::where('kode_ruangan', 'RNG-03')->first();
        $rng5 = Ruangan::where('kode_ruangan', 'RNG-05')->first();

        $jam1 = Jam::skip(0)->first();
        $jam2 = Jam::skip(2)->first();
        $jam3 = Jam::skip(4)->first();

        $biayaReguler = Biaya::where('nama_biaya', 'SPP Bulanan Kelas Reguler')->first();
        $biayaPrivat = Biaya::where('nama_biaya', 'SPP Bulanan Kelas Privat')->first();

        $siswas = Siswa::all();

        // Kelas
        $kelas1 = Kelas::updateOrCreate(
            ['kode_kelas' => 'KLS-001'],
            [
                'nama_kelas' => 'Piano Dasar A',
                'instruktur_id' => $ins1->id,
                'alat_musik_id' => $alt1->id,
                'hari_id' => $hariToday->id,
                'jam_id' => $jam1->id,
                'ruangan_id' => $rng1->id,
                'biaya_id' => $biayaReguler->id,
                'tanggal_mulai' => Carbon::now()->subMonths(2)->toDateString(),
                'status' => 'aktif',
                'keterangan' => 'Kelas dasar membaca not balok dan teknik jari piano',
            ]
        );
        $kelas1->siswas()->sync([$siswas[0]->id, $siswas[2]->id]);

        $kelas2 = Kelas::updateOrCreate(
            ['kode_kelas' => 'KLS-002'],
            [
                'nama_kelas' => 'Gitar Fingerstyle Menengah',
                'instruktur_id' => $ins3->id,
                'alat_musik_id' => $alt2->id,
                'hari_id' => $hariToday->id,
                'jam_id' => $jam2->id,
                'ruangan_id' => $rng2->id,
                'biaya_id' => $biayaReguler->id,
                'tanggal_mulai' => Carbon::now()->subMonth()->toDateString(),
                'status' => 'aktif',
                'keterangan' => 'Teknik petikan lanjutan dan aransemen lagu pop',
            ]
        );
        $kelas2->siswas()->sync([$siswas[1]->id, $siswas[3]->id]);

        $kelas3 = Kelas::updateOrCreate(
            ['kode_kelas' => 'KLS-003'],
            [
                'nama_kelas' => 'Biola Privat Grade 1',
                'instruktur_id' => $ins2->id,
                'alat_musik_id' => $alt3->id,
                'hari_id' => $hariLain1->id,
                'jam_id' => $jam3->id,
                'ruangan_id' => $rng3->id,
                'biaya_id' => $biayaPrivat->id,
                'tanggal_mulai' => Carbon::now()->subMonths(3)->toDateString(),
                'status' => 'aktif',
                'keterangan' => 'Pembelajaran privat teknik bowing dan intonasi',
            ]
        );
        $kelas3->siswas()->sync([$siswas[4]->id]);

        $kelas4 = Kelas::updateOrCreate(
            ['kode_kelas' => 'KLS-004'],
            [
                'nama_kelas' => 'Vokal Kontemporer',
                'instruktur_id' => $ins4->id,
                'alat_musik_id' => $alt5->id,
                'hari_id' => $hariLain2->id,
                'jam_id' => $jam2->id,
                'ruangan_id' => $rng5->id,
                'biaya_id' => $biayaReguler->id,
                'tanggal_mulai' => Carbon::now()->subWeeks(3)->toDateString(),
                'status' => 'aktif',
                'keterangan' => 'Latihan pernapasan diafragma dan artikulasi vokal',
            ]
        );
        $kelas4->siswas()->sync([$siswas[0]->id, $siswas[5]->id]);

        // Penilaian
        Penilaian::updateOrCreate(
            ['kelas_id' => $kelas1->id, 'siswa_id' => $siswas[0]->id, 'tanggal_penilaian' => Carbon::now()->subDays(5)->toDateString()],
            [
                'instruktur_id' => $ins1->id,
                'nilai_teknik' => 88,
                'nilai_teori' => 92,
                'nilai_akhir' => 90.00,
                'predikat' => 'A',
                'keterangan' => 'Penguasaan tangga nada C mayor dan pembacaan notasi sangat baik.',
            ]
        );

        Penilaian::updateOrCreate(
            ['kelas_id' => $kelas2->id, 'siswa_id' => $siswas[1]->id, 'tanggal_penilaian' => Carbon::now()->subDays(3)->toDateString()],
            [
                'instruktur_id' => $ins3->id,
                'nilai_teknik' => 84,
                'nilai_teori' => 80,
                'nilai_akhir' => 82.00,
                'predikat' => 'B',
                'keterangan' => 'Tempo petikan sudah stabil, perlu latihan perpindahan chord cepat.',
            ]
        );

        // Pembayaran
        Pembayaran::updateOrCreate(
            ['no_invoice' => 'INV-2026-0001'],
            [
                'siswa_id' => $siswas[0]->id,
                'kelas_id' => $kelas1->id,
                'biaya_id' => $biayaReguler->id,
                'jenis_pembayaran' => 'SPP Bulanan Kelas Reguler',
                'nominal' => 450000,
                'tanggal_bayar' => Carbon::now()->subDays(2)->toDateString(),
                'metode_pembayaran' => 'Transfer',
                'status' => 'lunas',
                'keterangan' => 'Pembayaran SPP bulan berjalan',
            ]
        );

        Pembayaran::updateOrCreate(
            ['no_invoice' => 'INV-2026-0002'],
            [
                'siswa_id' => $siswas[1]->id,
                'kelas_id' => $kelas2->id,
                'biaya_id' => $biayaReguler->id,
                'jenis_pembayaran' => 'SPP Bulanan Kelas Reguler',
                'nominal' => 450000,
                'tanggal_bayar' => Carbon::now()->subDay()->toDateString(),
                'metode_pembayaran' => 'QRIS',
                'status' => 'lunas',
                'keterangan' => 'Lunas via QRIS kasir',
            ]
        );

        Pembayaran::updateOrCreate(
            ['no_invoice' => 'INV-2026-0003'],
            [
                'siswa_id' => $siswas[4]->id,
                'kelas_id' => $kelas3->id,
                'biaya_id' => $biayaPrivat->id,
                'jenis_pembayaran' => 'SPP Bulanan Kelas Privat',
                'nominal' => 750000,
                'tanggal_bayar' => Carbon::now()->toDateString(),
                'metode_pembayaran' => 'Tunai',
                'status' => 'lunas',
                'keterangan' => 'Pembayaran SPP privat biola',
            ]
        );

        // Sertifikat
        Sertifikat::updateOrCreate(
            ['nomor_sertifikat' => 'CERT/SA/2026/001'],
            [
                'siswa_id' => $siswas[0]->id,
                'kelas_id' => $kelas1->id,
                'alat_musik_id' => $alt1->id,
                'judul_sertifikat' => 'Sertifikat Kelulusan Piano Tingkat Dasar',
                'tingkat' => 'Dasar',
                'predikat' => 'Sangat Baik',
                'tanggal_terbit' => Carbon::now()->subDays(4)->toDateString(),
                'penandatangan' => 'Budi Santoso, S.Sn',
                'keterangan' => 'Telah menyelesaikan kurikulum Piano Dasar dengan hasil memuaskan.',
            ]
        );

        // Lomba Musik
        LombaMusik::updateOrCreate(
            ['nama_lomba' => 'Festival Musik Pelajar Jawa Barat 2026', 'siswa_id' => $siswas[0]->id],
            [
                'tanggal_lomba' => Carbon::now()->subWeeks(2)->toDateString(),
                'lokasi' => 'Gedung Kesenian Bandung',
                'kategori' => 'Solo Piano Klasik',
                'alat_musik_id' => $alt1->id,
                'prestasi' => 'Juara 1',
                'keterangan' => 'Membawakan karya Chopin Nocturne Op. 9 No. 2',
            ]
        );

        LombaMusik::updateOrCreate(
            ['nama_lomba' => 'Bandung Acoustic Guitar Competition', 'siswa_id' => $siswas[1]->id],
            [
                'tanggal_lomba' => Carbon::now()->subDays(10)->toDateString(),
                'lokasi' => 'Auditorium Musik Nusantara',
                'kategori' => 'Fingerstyle Remaja',
                'alat_musik_id' => $alt2->id,
                'prestasi' => 'Juara 2',
                'keterangan' => 'Penampilan aransemen akustik terbaik kategori remaja',
            ]
        );
    }
}
