<?php

namespace Tests\Feature;

use App\Exports\DokterExport;
use App\Exports\ObatExport;
use App\Exports\PasienExport;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\JadwalPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CapstoneFeaturesTest extends TestCase
{
    use DatabaseTransactions;

    private function createUser(string $role, array $overrides = []): User
    {
        $suffix = uniqid();
        return User::create(array_merge([
            'nama'     => ucfirst($role) . ' Test ' . $suffix,
            'alamat'   => 'Jl. Imam Bonjol No. 1',
            'no_ktp'   => (string) random_int(1000000000000000, 9999999999999999),
            'no_hp'    => '08123456789',
            'no_rm'    => $role === 'pasien' ? date('Ym') . '-' . random_int(100, 999) : null,
            'role'     => $role,
            'email'    => "{$role}_{$suffix}@example.com",
            'password' => Hash::make('password123'),
        ], $overrides));
    }

    public function test_riwayat_pendaftaran_poli_dan_detail_pemeriksaan(): void
    {
        $poli = Poli::create(['nama_poli' => 'Poli Umum Test', 'keterangan' => 'Umum']);
        $dokter = $this->createUser('dokter', ['id_poli' => $poli->id]);
        $pasien = $this->createUser('pasien');
        $otherPasien = $this->createUser('pasien');

        $jadwal = JadwalPeriksa::create([
            'id_dokter'   => $dokter->id,
            'hari'        => 'Senin',
            'jam_mulai'   => '08:00:00',
            'jam_selesai' => '12:00:00',
            'status'      => 'aktif',
        ]);

        $daftarLama = DaftarPoli::create([
            'id_pasien'  => $pasien->id,
            'id_jadwal'  => $jadwal->id,
            'keluhan'    => 'Demam lama',
            'no_antrian' => 1,
        ]);

        $daftarBaru = DaftarPoli::create([
            'id_pasien'  => $pasien->id,
            'id_jadwal'  => $jadwal->id,
            'keluhan'    => 'Batuk baru',
            'no_antrian' => 2,
        ]);

        $obat = Obat::create([
            'nama_obat' => 'Paracetamol Test',
            'kemasan'   => 'Tablet',
            'harga'     => 15000,
            'stok'      => 10,
        ]);

        $periksa = Periksa::create([
            'id_daftar_poli' => $daftarLama->id,
            'tgl_periksa'    => now(),
            'catatan'        => 'Istirahat cukup',
            'biaya_periksa'  => 165000,
        ]);

        DetailPeriksa::create([
            'id_periksa' => $periksa->id,
            'id_obat'    => $obat->id,
        ]);

        $response = $this->actingAs($pasien)->get(route('pasien.riwayat.index'));
        $response->assertStatus(200);
        $response->assertSee('Poli Umum Test');
        $response->assertSee($dokter->nama);
        $response->assertSee('Sudah Diperiksa');
        $response->assertSee('Menunggu');
        $response->assertSeeInOrder([$daftarBaru->no_antrian, $daftarLama->no_antrian]);

        $detailResponse = $this->actingAs($pasien)->get(route('pasien.riwayat.show', $daftarLama->id));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('Istirahat cukup');
        $detailResponse->assertSee('Paracetamol Test');
        $detailResponse->assertSee('165.000');

        $forbiddenDetail = $this->actingAs($otherPasien)->get(route('pasien.riwayat.show', $daftarLama->id));
        $forbiddenDetail->assertStatus(404);
    }

    public function test_admin_pdf_exports_and_obat_stok_column(): void
    {
        $admin = $this->createUser('admin');
        $pasien = $this->createUser('pasien');
        $poli = Poli::create(['nama_poli' => 'Poli Gigi Test', 'keterangan' => 'Gigi']);
        $this->createUser('dokter', ['id_poli' => $poli->id]);

        $obat = Obat::create([
            'nama_obat' => 'Amoxicillin Test',
            'kemasan'   => 'Kapsul',
            'harga'     => 25000,
            'stok'      => 12,
        ]);

        $this->actingAs($admin)->get(route('obat.index'))
            ->assertStatus(200)
            ->assertSee('Stok')
            ->assertSee('Export PDF')
            ->assertSee('Export Excel');

        foreach (['export.dokter.pdf', 'export.pasien.pdf', 'export.obat.pdf'] as $routeName) {
            $pdfResponse = $this->actingAs($admin)->get(route($routeName));
            $pdfResponse->assertStatus(200);
            $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());
        }

        $obatExport = new ObatExport();
        $this->assertSame(['No', 'Nama Obat', 'Kemasan', 'Stok', 'Harga'], $obatExport->headings());
        $mapped = $obatExport->map($obat);
        $this->assertSame('Amoxicillin Test', $mapped[1]);
        $this->assertSame(12, $mapped[3]);
        $this->assertSame(25000, $mapped[4]);

        $this->assertSame(['No', 'Nama', 'Email', 'No HP', 'Poli'], (new DokterExport())->headings());
        $this->assertSame(['No', 'Nama', 'Email', 'No KTP', 'No HP', 'No Rekam Medis', 'Alamat'], (new PasienExport())->headings());

        $this->actingAs($pasien)->get(route('export.obat.pdf'))->assertStatus(403);
    }

    public function test_ganti_password_semua_role_dan_validasi(): void
    {
        foreach (['admin', 'dokter', 'pasien'] as $role) {
            $user = $this->createUser($role);

            $profilePage = $this->actingAs($user)->get(route('profile.edit'));
            $profilePage->assertStatus(200);
            $profilePage->assertSee('Password Lama');
            $profilePage->assertSee('Password Baru');
            $profilePage->assertSee('Konfirmasi Password Baru');

            // Gagal validasi: password lama salah & konfirmasi tidak cocok
            $failResponse = $this->actingAs($user)->from(route('profile.edit'))
                ->put(route('profile.password'), [
                    'current_password'      => 'salah123',
                    'password'              => 'baru1234',
                    'password_confirmation' => 'beda1234',
                ]);
            $failResponse->assertRedirect(route('profile.edit'));
            $failResponse->assertSessionHasErrors(['current_password', 'password']);

            // Berhasil ganti password
            $okResponse = $this->actingAs($user)->from(route('profile.edit'))
                ->put(route('profile.password'), [
                    'current_password'      => 'password123',
                    'password'              => 'newsecret123',
                    'password_confirmation' => 'newsecret123',
                ]);
            $okResponse->assertRedirect(route('profile.edit'));
            $okResponse->assertSessionHas('success');
            $this->assertTrue(Hash::check('newsecret123', $user->fresh()->password));
        }
    }

    public function test_periksa_pasien_mengurangi_stok_obat_dan_tolak_stok_habis(): void
    {
        $poli = Poli::create(['nama_poli' => 'Poli Anak Test', 'keterangan' => 'Anak']);
        $dokter = $this->createUser('dokter', ['id_poli' => $poli->id]);
        $pasien = $this->createUser('pasien');

        $jadwal = JadwalPeriksa::create([
            'id_dokter'   => $dokter->id,
            'hari'        => 'Selasa',
            'jam_mulai'   => '09:00:00',
            'jam_selesai' => '13:00:00',
            'status'      => 'aktif',
        ]);

        $daftar1 = DaftarPoli::create([
            'id_pasien'  => $pasien->id,
            'id_jadwal'  => $jadwal->id,
            'keluhan'    => 'Pilek',
            'no_antrian' => 1,
        ]);

        $daftar2 = DaftarPoli::create([
            'id_pasien'  => $pasien->id,
            'id_jadwal'  => $jadwal->id,
            'keluhan'    => 'Demam',
            'no_antrian' => 2,
        ]);

        $obatTersedia = Obat::create([
            'nama_obat' => 'Vitamin C Test',
            'kemasan'   => 'Tablet',
            'harga'     => 10000,
            'stok'      => 3,
        ]);

        $obatHabis = Obat::create([
            'nama_obat' => 'Obat Habis Test',
            'kemasan'   => 'Sirup',
            'harga'     => 20000,
            'stok'      => 0,
        ]);

        // Pemeriksaan berhasil dan mengurangi stok 3 -> 2
        $resOk = $this->actingAs($dokter)->post(route('periksa-pasien.store'), [
            'id_daftar_poli' => $daftar1->id,
            'catatan'        => 'Minum vitamin',
            'obat'           => [$obatTersedia->id],
        ]);
        $resOk->assertRedirect(route('periksa-pasien.index'));
        $this->assertSame(2, $obatTersedia->fresh()->stok);

        // Pemeriksaan dengan obat stok 0 ditolak
        $resFail = $this->actingAs($dokter)->from(route('periksa-pasien.create', $daftar2->id))
            ->post(route('periksa-pasien.store'), [
                'id_daftar_poli' => $daftar2->id,
                'catatan'        => 'Coba resep habis',
                'obat'           => [$obatHabis->id],
            ]);
        $resFail->assertSessionHasErrors('obat');
        $this->assertSame(0, $obatHabis->fresh()->stok);
        $this->assertDatabaseMissing('periksa', ['id_daftar_poli' => $daftar2->id]);
    }

    public function test_pendaftaran_poli_kelola_obat_jadwal_dan_sidebar_profile(): void
    {
        $admin = $this->createUser('admin');
        $poli = Poli::create(['nama_poli' => 'Poli Mata Test', 'keterangan' => 'Mata']);
        $dokter = $this->createUser('dokter', ['id_poli' => $poli->id]);
        $pasien = $this->createUser('pasien');

        // Sidebar tetap menampilkan menu sesuai role saat membuka /profile
        $this->actingAs($admin)->get(route('profile.edit'))
            ->assertStatus(200)
            ->assertSee('Manajemen Dokter');
        $this->actingAs($dokter)->get(route('profile.edit'))
            ->assertStatus(200)
            ->assertSee('Jadwal Periksa');
        $this->actingAs($pasien)->get(route('profile.edit'))
            ->assertStatus(200)
            ->assertSee('Riwayat Pendaftaran');

        // Admin CRUD Obat menyimpan stok & harga
        $this->actingAs($admin)->post(route('obat.store'), [
            'nama_obat' => 'Obat Tetes Mata',
            'kemasan'   => 'Botol',
            'harga'     => 35000,
            'stok'      => 25,
        ])->assertRedirect(route('obat.index'));
        $this->assertDatabaseHas('obat', ['nama_obat' => 'Obat Tetes Mata', 'stok' => 25, 'harga' => 35000]);

        // Dokter membuat jadwal periksa dengan status aktif
        $this->actingAs($dokter)->post(route('jadwal-periksa.store'), [
            'hari'        => 'Rabu',
            'jam_mulai'   => '08:00',
            'jam_selesai' => '11:00',
            'status'      => 'aktif',
        ])->assertRedirect(route('jadwal-periksa.index'));

        $jadwal = JadwalPeriksa::where('id_dokter', $dokter->id)->latest('id')->first();
        $this->assertNotNull($jadwal);
        $this->assertSame('aktif', $jadwal->status);

        // Pasien mendaftar poli
        $this->actingAs($pasien)->post(route('pasien.daftar.submit'), [
            'id_poli'   => $poli->id,
            'id_jadwal' => $jadwal->id,
            'keluhan'   => 'Mata perih',
        ])->assertRedirect(route('pasien.riwayat.index'));

        $this->assertDatabaseHas('daftar_poli', [
            'id_pasien'  => $pasien->id,
            'id_jadwal'  => $jadwal->id,
            'keluhan'    => 'Mata perih',
            'no_antrian' => 1,
        ]);

        // Admin update pasien tanpa mengubah password berhasil
        $this->actingAs($admin)->put(route('pasien.update', $pasien->id), [
            'nama'   => $pasien->nama . ' Updated',
            'alamat' => $pasien->alamat,
            'no_ktp' => $pasien->no_ktp,
            'no_hp'  => $pasien->no_hp,
            'email'  => $pasien->email,
        ])->assertRedirect(route('pasien.index'));
        $this->assertSame($pasien->nama . ' Updated', $pasien->fresh()->nama);
    }

    public function test_export_pdf_tersedia_dan_berfungsi_di_semua_role(): void
    {
        $admin = $this->createUser('admin');
        $poli = Poli::create(['nama_poli' => 'Poli PDF Test', 'keterangan' => 'Testing PDF']);
        $dokter = $this->createUser('dokter', ['id_poli' => $poli->id]);
        $otherDokter = $this->createUser('dokter', ['id_poli' => $poli->id]);
        $pasien = $this->createUser('pasien');
        $otherPasien = $this->createUser('pasien');

        $jadwal = JadwalPeriksa::create([
            'id_dokter'   => $dokter->id,
            'hari'        => 'Kamis',
            'jam_mulai'   => '08:00:00',
            'jam_selesai' => '12:00:00',
            'status'      => 'aktif',
        ]);

        $daftar = DaftarPoli::create([
            'id_pasien'  => $pasien->id,
            'id_jadwal'  => $jadwal->id,
            'keluhan'    => 'Sakit kepala',
            'no_antrian' => 1,
        ]);

        $obat = Obat::create([
            'nama_obat' => 'Ibuprofen Test',
            'kemasan'   => 'Tablet',
            'harga'     => 12000,
            'stok'      => 15,
        ]);

        $periksa = Periksa::create([
            'id_daftar_poli' => $daftar->id,
            'tgl_periksa'    => now(),
            'catatan'        => 'Minum setelah makan',
            'biaya_periksa'  => 162000,
        ]);

        DetailPeriksa::create([
            'id_periksa' => $periksa->id,
            'id_obat'    => $obat->id,
        ]);

        // Role Admin: tombol & PDF/Excel endpoint
        foreach (['polis.index', 'admin.pembayaran.index'] as $viewRoute) {
            $this->actingAs($admin)->get(route($viewRoute))->assertStatus(200)->assertSee('Export PDF')->assertSee('Export Excel');
        }
        foreach (['export.polis.pdf', 'export.pembayaran.pdf'] as $pdfRoute) {
            $res = $this->actingAs($admin)->get(route($pdfRoute));
            $res->assertStatus(200);
            $this->assertStringStartsWith('%PDF-', $res->getContent());
        }
        foreach (['export.polis', 'export.pembayaran'] as $excelRoute) {
            $this->actingAs($admin)->get(route($excelRoute))->assertStatus(200);
        }

        // Role Dokter: tombol & PDF/Excel endpoint
        foreach (['jadwal-periksa.index', 'periksa-pasien.index', 'riwayat-pasien.index'] as $viewRoute) {
            $this->actingAs($dokter)->get(route($viewRoute))->assertStatus(200)->assertSee('Export PDF')->assertSee('Export Excel');
        }
        $this->actingAs($dokter)->get(route('riwayat-pasien.show', $periksa->id))->assertStatus(200)->assertSee('Export PDF');

        foreach (['export.jadwal-periksa.pdf', 'export.periksa-pasien.pdf', 'export.riwayat-pasien.pdf'] as $pdfRoute) {
            $res = $this->actingAs($dokter)->get(route($pdfRoute));
            $res->assertStatus(200);
            $this->assertStringStartsWith('%PDF-', $res->getContent());
        }
        foreach (['export.jadwal-periksa', 'export.periksa-pasien', 'export.riwayat-pasien'] as $excelRoute) {
            $this->actingAs($dokter)->get(route($excelRoute))->assertStatus(200);
        }
        $dokterDetailPdf = $this->actingAs($dokter)->get(route('export.riwayat-pasien.detail.pdf', $periksa->id));
        $dokterDetailPdf->assertStatus(200);
        $this->assertStringStartsWith('%PDF-', $dokterDetailPdf->getContent());

        // Dokter lain tidak boleh mengakses detail pemeriksaan dokter ini
        $this->actingAs($otherDokter)->get(route('export.riwayat-pasien.detail.pdf', $periksa->id))->assertStatus(404);
        $this->actingAs($pasien)->get(route('export.riwayat-pasien.pdf'))->assertStatus(403);

        // Role Pasien: tombol & PDF/Excel endpoint
        foreach (['pasien.riwayat.index', 'pasien.pembayaran.index'] as $viewRoute) {
            $this->actingAs($pasien)->get(route($viewRoute))->assertStatus(200)->assertSee('Export PDF')->assertSee('Export Excel');
        }
        $this->actingAs($pasien)->get(route('pasien.riwayat.show', $daftar->id))->assertStatus(200)->assertSee('Export PDF');

        foreach (['pasien.export.riwayat.pdf', 'pasien.export.pembayaran.pdf'] as $pdfRoute) {
            $res = $this->actingAs($pasien)->get(route($pdfRoute));
            $res->assertStatus(200);
            $this->assertStringStartsWith('%PDF-', $res->getContent());
        }
        foreach (['pasien.export.riwayat', 'pasien.export.pembayaran'] as $excelRoute) {
            $this->actingAs($pasien)->get(route($excelRoute))->assertStatus(200);
        }
        $pasienDetailPdf = $this->actingAs($pasien)->get(route('pasien.export.riwayat.detail.pdf', $daftar->id));
        $pasienDetailPdf->assertStatus(200);
        $this->assertStringStartsWith('%PDF-', $pasienDetailPdf->getContent());

        // Pasien lain tidak boleh mengakses PDF detail pasien ini
        $this->actingAs($otherPasien)->get(route('pasien.export.riwayat.detail.pdf', $daftar->id))->assertStatus(404);
        $this->actingAs($dokter)->get(route('pasien.export.riwayat.pdf'))->assertStatus(403);
    }

    public function test_semua_fitur_auth_crud_pembayaran_notifikasi_dan_antrian(): void
    {
        // Auth: halaman login & register + registrasi pasien baru
        $this->get(route('login'))->assertStatus(200);
        $this->get('/register')->assertStatus(200);

        $emailReg = 'reg_' . uniqid() . '@example.com';
        $this->post(route('register'), [
            'nama'     => 'Pasien Baru Test',
            'alamat'   => 'Jl. Pemuda No. 10',
            'no_ktp'   => (string) random_int(1000000000000000, 9999999999999999),
            'no_hp'    => '081234567890',
            'email'    => $emailReg,
            'password' => 'secret123',
        ])->assertRedirect(route('login'));

        $this->post('/login', [
            'email'    => $emailReg,
            'password' => 'secret123',
        ])->assertRedirect(route('pasien.dashboard'));
        $this->post(route('logout'))->assertRedirect(route('login'));

        // Dashboards semua role
        $admin = $this->createUser('admin');
        $poli = Poli::create(['nama_poli' => 'Poli THT Test', 'keterangan' => 'THT']);
        $dokter = $this->createUser('dokter', ['id_poli' => $poli->id]);
        $pasien = $this->createUser('pasien');

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);
        $this->actingAs($dokter)->get(route('dokter.dashboard'))->assertStatus(200);
        $this->actingAs($pasien)->get(route('pasien.dashboard'))->assertStatus(200);

        // Admin CRUD Poli & Dokter
        $this->actingAs($admin)->get(route('polis.index'))->assertStatus(200);
        $this->actingAs($admin)->post(route('polis.store'), [
            'nama_poli'  => 'Poli Kulit Test',
            'keterangan' => 'Kulit',
        ])->assertRedirect(route('polis.index'));

        $this->actingAs($admin)->get(route('dokter.index'))->assertStatus(200);
        $this->actingAs($admin)->post(route('dokter.store'), [
            'nama'     => 'Dr. Test Baru',
            'alamat'   => 'Semarang',
            'no_ktp'   => (string) random_int(1000000000000000, 9999999999999999),
            'no_hp'    => '081999888777',
            'id_poli'  => $poli->id,
            'email'    => 'dr_' . uniqid() . '@example.com',
            'password' => 'dokter123',
        ])->assertRedirect(route('dokter.index'));

        // Antrian API
        $this->actingAs($pasien)->get(route('api.antrian'))->assertStatus(200)->assertJsonStructure([['id_poli', 'nama_poli', 'dokter', 'no_dipanggil', 'total_antrian', 'sisa_antrian']]);
        $this->actingAs($pasien)->get(route('api.antrian.saya'))->assertStatus(200);

        // Alur lengkap: Jadwal -> Daftar -> Periksa -> Notifikasi -> Pembayaran -> Verifikasi Admin
        $jadwal = JadwalPeriksa::create([
            'id_dokter'   => $dokter->id,
            'hari'        => 'Jumat',
            'jam_mulai'   => '08:00:00',
            'jam_selesai' => '11:00:00',
            'status'      => 'aktif',
        ]);
        $obat = Obat::create([
            'nama_obat' => 'Obat THT Test',
            'kemasan'   => 'Botol',
            'harga'     => 30000,
            'stok'      => 5,
        ]);

        $this->actingAs($pasien)->post(route('pasien.daftar.submit'), [
            'id_poli'   => $poli->id,
            'id_jadwal' => $jadwal->id,
            'keluhan'   => 'Telinga berdenging',
        ])->assertRedirect(route('pasien.riwayat.index'));

        $daftar = DaftarPoli::where('id_pasien', $pasien->id)->latest('id')->first();
        $this->actingAs($dokter)->post(route('periksa-pasien.store'), [
            'id_daftar_poli' => $daftar->id,
            'catatan'        => 'Bersihkan rutin',
            'obat'           => [$obat->id],
        ])->assertRedirect(route('periksa-pasien.index'));

        $periksa = Periksa::where('id_daftar_poli', $daftar->id)->first();
        $this->assertNotNull($periksa);

        // Notifikasi pasien muncul & bisa ditandai sudah dibaca
        $this->actingAs($pasien)->get(route('notifikasi.index'))->assertStatus(200);
        $this->actingAs($pasien)->post(route('notifikasi.markAllAsRead'))->assertRedirect();

        // Pasien upload bukti pembayaran & Admin konfirmasi lunas
        \Illuminate\Support\Facades\Storage::fake('public');
        $file = \Illuminate\Http\UploadedFile::fake()->image('bukti.jpg');
        $this->actingAs($pasien)->post(route('pasien.pembayaran.upload', $periksa->id), [
            'bukti_pembayaran' => $file,
        ])->assertRedirect();
        $this->assertSame('menunggu_verifikasi', $periksa->fresh()->status_pembayaran);

        $this->actingAs($admin)->get(route('admin.pembayaran.show', $periksa->id))->assertStatus(200);
        $this->actingAs($admin)->patch(route('admin.pembayaran.confirm', $periksa->id))->assertRedirect(route('admin.pembayaran.index'));
        $this->assertSame('lunas', $periksa->fresh()->status_pembayaran);
    }
}
