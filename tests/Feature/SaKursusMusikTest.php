<?php

namespace Tests\Feature;

use App\Models\AlatMusik;
use App\Models\Biaya;
use App\Models\Hari;
use App\Models\Instruktur;
use App\Models\Jam;
use App\Models\Kelas;
use App\Models\Ruangan;
use App\Models\Sertifikat;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaKursusMusikTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function actingAsAdmin(): User
    {
        $user = User::where('email', 'admin@sakursusmusik.id')->firstOrFail();
        $this->actingAs($user);

        return $user;
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/master/instruktur')->assertRedirect('/login');
        $this->get('/transaksi/kelas')->assertRedirect('/login');
        $this->get('/laporan')->assertRedirect('/login');
    }

    public function test_admin_can_login_and_logout(): void
    {
        $this->get('/login')->assertStatus(200);

        $response = $this->post('/login', [
            'email' => 'admin@sakursusmusik.id',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_dashboard_loads_successfully(): void
    {
        $this->actingAsAdmin();

        $this->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Total Instruktur')
            ->assertSee('Jadwal Kursus Hari Ini')
            ->assertSee('Transaksi Terbaru');
    }

    public function test_all_master_pages_load_and_can_create_data(): void
    {
        $this->actingAsAdmin();

        $masterRoutes = [
            '/master/instruktur',
            '/master/siswa',
            '/master/alat-musik',
            '/master/hari',
            '/master/ruangan',
            '/master/biaya',
            '/master/jam',
        ];

        foreach ($masterRoutes as $route) {
            $this->get($route)->assertStatus(200);
        }

        // Test create Instruktur
        $this->post('/master/instruktur', [
            'kode_instruktur' => 'INS-TEST',
            'nama' => 'Test Instruktur',
            'jenis_kelamin' => 'L',
            'no_telepon' => '081234567899',
            'spesialisasi' => 'Piano',
            'status' => 'aktif',
        ])->assertRedirect('/master/instruktur');

        $this->assertDatabaseHas('instrukturs', ['kode_instruktur' => 'INS-TEST']);

        // Test create Siswa
        $this->post('/master/siswa', [
            'kode_siswa' => 'SIS-TEST',
            'nama' => 'Test Siswa',
            'jenis_kelamin' => 'P',
            'no_telepon' => '085612345678',
            'tanggal_daftar' => date('Y-m-d'),
            'status' => 'aktif',
        ])->assertRedirect('/master/siswa');

        $this->assertDatabaseHas('siswas', ['kode_siswa' => 'SIS-TEST']);
    }

    public function test_transaction_modules_work_end_to_end(): void
    {
        $this->actingAsAdmin();

        $ins = Instruktur::first();
        $alat = AlatMusik::first();
        $hari = Hari::first();
        $jam = Jam::first();
        $ruang = Ruangan::first();
        $biaya = Biaya::first();
        $siswa = Siswa::first();

        // 1. Pembuatan Kelas
        $this->get('/transaksi/kelas')->assertStatus(200);
        $this->post('/transaksi/kelas', [
            'kode_kelas' => 'KLS-TEST',
            'nama_kelas' => 'Kelas Test Piano',
            'instruktur_id' => $ins->id,
            'alat_musik_id' => $alat->id,
            'hari_id' => $hari->id,
            'jam_id' => $jam->id,
            'ruangan_id' => $ruang->id,
            'biaya_id' => $biaya->id,
            'tanggal_mulai' => date('Y-m-d'),
            'status' => 'aktif',
            'siswa_ids' => [$siswa->id],
        ])->assertRedirect('/transaksi/kelas');

        $kelas = Kelas::where('kode_kelas', 'KLS-TEST')->firstOrFail();

        // 2. Penilaian Kelas
        $this->get('/transaksi/penilaian')->assertStatus(200);
        $this->post('/transaksi/penilaian', [
            'kelas_id' => $kelas->id,
            'siswa_id' => $siswa->id,
            'tanggal_penilaian' => date('Y-m-d'),
            'nilai_teknik' => 90,
            'nilai_teori' => 86,
            'keterangan' => 'Bagus sekali',
        ])->assertRedirect();

        $this->assertDatabaseHas('penilaians', [
            'kelas_id' => $kelas->id,
            'siswa_id' => $siswa->id,
            'predikat' => 'A',
        ]);

        // 3. Pembayaran
        $this->get('/transaksi/pembayaran')->assertStatus(200);
        $this->post('/transaksi/pembayaran', [
            'no_invoice' => 'INV-TEST-001',
            'siswa_id' => $siswa->id,
            'kelas_id' => $kelas->id,
            'jenis_pembayaran' => 'SPP Bulanan',
            'nominal' => 450000,
            'tanggal_bayar' => date('Y-m-d'),
            'metode_pembayaran' => 'Transfer',
            'status' => 'lunas',
        ])->assertRedirect('/transaksi/pembayaran');

        $this->assertDatabaseHas('pembayarans', ['no_invoice' => 'INV-TEST-001']);

        // 4. Sertifikat + PDF
        $this->get('/transaksi/sertifikat')->assertStatus(200);
        $this->post('/transaksi/sertifikat', [
            'nomor_sertifikat' => 'CERT-TEST-001',
            'siswa_id' => $siswa->id,
            'kelas_id' => $kelas->id,
            'alat_musik_id' => $alat->id,
            'judul_sertifikat' => 'Sertifikat Test',
            'tingkat' => 'Dasar',
            'predikat' => 'Sangat Baik',
            'tanggal_terbit' => date('Y-m-d'),
            'penandatangan' => 'Direktur',
        ])->assertRedirect('/transaksi/sertifikat');

        $cert = Sertifikat::where('nomor_sertifikat', 'CERT-TEST-001')->firstOrFail();
        $this->get("/transaksi/sertifikat/{$cert->id}/pdf")->assertStatus(200);

        // 5. Lomba Musik
        $this->get('/transaksi/lomba')->assertStatus(200);
        $this->post('/transaksi/lomba', [
            'nama_lomba' => 'Lomba Test Nasional',
            'tanggal_lomba' => date('Y-m-d'),
            'siswa_id' => $siswa->id,
            'alat_musik_id' => $alat->id,
            'prestasi' => 'Juara 1',
        ])->assertRedirect('/transaksi/lomba');

        $this->assertDatabaseHas('lomba_musiks', ['nama_lomba' => 'Lomba Test Nasional']);
    }

    public function test_all_reports_and_pdf_export_work(): void
    {
        $this->actingAsAdmin();

        $jenisList = ['instruktur', 'siswa', 'kelas', 'pembayaran', 'penilaian', 'sertifikat', 'lomba'];

        foreach ($jenisList as $jenis) {
            $this->get("/laporan?jenis={$jenis}")->assertStatus(200);
            $this->get("/laporan/pdf?jenis={$jenis}")->assertStatus(200);
        }
    }
}
