<?php

namespace Tests\Feature;

use App\Http\Livewire\Superadmin\User\Index as UserIndex;
use App\Models\GajiSupir;
use App\Models\Invoice;
use App\Models\Muatan;
use App\Models\Pembayaran;
use App\Models\Supir;
use App\Models\Tarif;
use App\Models\Trip;
use App\Models\User;
use Database\Seeders\GajiSupirSeeder;
use Database\Seeders\TarifSeeder;
use Database\Seeders\SupirSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class SuperadminLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_login_and_is_redirected_to_dashboard(): void
    {
        $user = User::create([
            'nama' => 'Super Admin',
            'email' => 'superadmin@ptims.co.id',
            'password' => bcrypt('password123'),
            'role' => 'superadmin',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_authenticated_superadmin_is_redirected_automatically_from_root_and_login(): void
    {
        $user = User::create([
            'nama' => 'Super Admin',
            'email' => 'superadmin@ptims.co.id',
            'password' => bcrypt('password123'),
            'role' => 'superadmin',
        ]);

        $this->actingAs($user);

        $this->get('/')->assertRedirect('/dashboard');
        $this->get('/login')->assertRedirect('/dashboard');
    }

    public function test_superadmin_user_page_requires_authentication(): void
    {
        $response = $this->get('/superadmin/user');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_superadmin_can_open_user_and_trip_pages(): void
    {
        $user = User::create([
            'nama' => 'Super Admin',
            'email' => 'superadmin@ptims.co.id',
            'password' => bcrypt('password123'),
            'role' => 'superadmin',
        ]);

        $this->actingAs($user);

        $this->get('/superadmin/user')->assertOk();
        $this->get('/superadmin/trip')->assertOk();
        $this->get('/superadmin/supir')->assertOk();
    }

    public function test_authenticated_superadmin_can_open_admin_pages(): void
    {
        $user = User::create([
            'nama' => 'Super Admin',
            'email' => 'superadmin@ptims.co.id',
            'password' => bcrypt('password123'),
            'role' => 'superadmin',
        ]);

        $this->actingAs($user);

        foreach ([
            '/admin/operasional',
            '/admin/tarif',
            '/admin/invoice',
            '/admin/pembayaran',
            '/admin/gaji-supir',
            '/pimpinan/laporan',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_data_user_page_displays_users_from_database(): void
    {
        $user = User::create([
            'nama' => 'Super Admin',
            'email' => 'superadmin@ptims.co.id',
            'password' => bcrypt('password123'),
            'role' => 'superadmin',
        ]);

        $this->actingAs($user);

        $this->assertDatabaseHas('users', [
            'email' => 'superadmin@ptims.co.id',
            'role' => 'superadmin',
        ]);

        $this->get('/superadmin/user')
            ->assertOk()
            ->assertSee('Super Admin')
            ->assertSee('superadmin@ptims.co.id');
    }

    public function test_data_user_page_displays_manual_users(): void
    {
        $authUser = User::create([
            'nama' => 'Super Admin Tester',
            'email' => 'tester@ptims.co.id',
            'password' => bcrypt('password123'),
            'role' => 'superadmin',
        ]);

        DB::table('users')->insert([
            [
                'nama' => 'Super Admin Manual',
                'email' => 'superadmin.manual@ptims.co.id',
                'role' => 'superadmin',
                'password' => bcrypt('password123'),
                'remember_token' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Admin Manual',
                'email' => 'admin.manual@ptims.co.id',
                'role' => 'admin',
                'password' => bcrypt('password123'),
                'remember_token' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Pimpinan Manual',
                'email' => 'pimpinan.manual@ptims.co.id',
                'role' => 'pimpinan',
                'password' => bcrypt('password123'),
                'remember_token' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $this->actingAs($authUser);

        $this->get('/superadmin/user')
            ->assertOk()
            ->assertSee('Super Admin Manual')
            ->assertSee('admin.manual@ptims.co.id')
            ->assertSee('Pimpinan Manual')
            ->assertSee('pimpinan.manual@ptims.co.id');
    }

    public function test_superadmin_can_create_update_and_delete_users_via_http_routes(): void
    {
        $authUser = User::create([
            'nama' => 'Super Admin Tester',
            'email' => 'tester@ptims.co.id',
            'password' => bcrypt('password123'),
            'role' => 'superadmin',
        ]);

        $this->actingAs($authUser);

        $createResponse = $this->post('/superadmin/user', [
            'nama' => 'User Baru',
            'email' => 'user.baru@ptims.co.id',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $createResponse->assertRedirect('/superadmin/user');
        $this->assertDatabaseHas('users', [
            'email' => 'user.baru@ptims.co.id',
            'role' => 'admin',
        ]);

        $user = User::where('email', 'user.baru@ptims.co.id')->firstOrFail();

        $updateResponse = $this->put('/superadmin/user/' . $user->id, [
            'nama' => 'User Direvisi',
            'email' => 'user.revisi@ptims.co.id',
            'role' => 'pimpinan',
        ]);

        $updateResponse->assertRedirect('/superadmin/user');
        $this->assertDatabaseHas('users', [
            'email' => 'user.revisi@ptims.co.id',
            'role' => 'pimpinan',
        ]);

        $deleteResponse = $this->delete('/superadmin/user/' . $user->id);

        $deleteResponse->assertRedirect('/superadmin/user');
        $this->assertDatabaseMissing('users', [
            'email' => 'user.revisi@ptims.co.id',
        ]);
    }

    public function test_livewire_user_component_can_create_edit_and_delete_users(): void
    {
        Livewire::test(UserIndex::class)
            ->set('nama', 'Admin Baru')
            ->set('email', 'admin.baru@ptims.co.id')
            ->set('password', 'password123')
            ->set('role', 'admin')
            ->call('create')
            ->assertHasNoErrors()
            ->assertSee('Admin Baru')
            ->assertSee('Data user berhasil ditambahkan.');

        $this->assertDatabaseHas('users', [
            'email' => 'admin.baru@ptims.co.id',
            'role' => 'admin',
        ]);

        $user = User::where('email', 'admin.baru@ptims.co.id')->firstOrFail();
        $userId = $user->id;

        Livewire::test(UserIndex::class)
            ->call('edit', $userId)
            ->assertSet('showEdit', true)
            ->set('nama', 'Admin Direvisi')
            ->set('email', 'admin.revisi@ptims.co.id')
            ->set('role', 'pimpinan')
            ->call('update')
            ->assertHasNoErrors()
            ->assertSee('Admin Direvisi')
            ->assertSee('Data user berhasil diperbarui.');

        $this->assertDatabaseHas('users', [
            'email' => 'admin.revisi@ptims.co.id',
            'role' => 'pimpinan',
        ]);

        Livewire::test(UserIndex::class)
            ->call('delete', $userId)
            ->assertSee('Data user berhasil dihapus.');

        $this->assertDatabaseMissing('users', [
            'email' => 'admin.revisi@ptims.co.id',
        ]);
    }

    public function test_livewire_user_component_requires_valid_create_data(): void
    {
        Livewire::test(UserIndex::class)
            ->set('nama', '')
            ->set('email', 'invalid-email')
            ->set('password', '123')
            ->set('role', '')
            ->call('create')
            ->assertHasErrors([
                'nama' => 'required',
                'email' => 'email',
                'password' => 'min',
                'role' => 'required',
            ]);
    }

    public function test_livewire_trip_component_can_create_edit_and_delete_trips(): void
    {
        $this->seed(TarifSeeder::class);
        $this->seed(SupirSeeder::class);

        $tarifBelawan = Tarif::where('asal', 'Seimangke')->where('tujuan', 'Belawan')->firstOrFail();

        Livewire::test('superadmin.trip.index')
            ->set('id_supir', '1')
            ->set('id_tarif', (string) $tarifBelawan->id_tarif)
            ->set('tanggal_trip', '2026-06-01')
            ->set('berat_muatan_kg', '2000')
            ->set('status_trip', 'rencana')
            ->call('create')
            ->assertHasNoErrors()
            ->assertSee('2.000 kg')
            ->assertSee('Data trip berhasil ditambahkan.');

        $trip = Trip::where('berat_muatan_kg', 2000)
            ->where('id_tarif', $tarifBelawan->id_tarif)
            ->whereDate('tanggal_trip', '2026-06-01')
            ->firstOrFail();

        $this->assertEquals(330000, (float) $trip->biaya_trip);

        Livewire::test('superadmin.trip.index')
            ->call('edit', $trip->id_trip)
            ->assertSet('showEdit', true)
            ->set('berat_muatan_kg', '3000')
            ->set('status_trip', 'berjalan')
            ->call('update')
            ->assertHasNoErrors()
            ->assertSee('3.000 kg')
            ->assertSee('Data trip berhasil diperbarui.');

        $this->assertDatabaseHas('trip', [
            'id_trip' => $trip->id_trip,
            'berat_muatan_kg' => 3000,
            'biaya_trip' => 495000,
            'status_trip' => 'berjalan',
        ]);

        Livewire::test('superadmin.trip.index')
            ->call('delete', $trip->id_trip)
            ->assertSee('Data trip berhasil dihapus.');

        $this->assertDatabaseMissing('trip', [
            'id_trip' => $trip->id_trip,
        ]);
    }

    public function test_livewire_supir_component_can_create_edit_and_delete_supirs(): void
    {
        $this->seed(TarifSeeder::class);
        $this->seed(SupirSeeder::class);

        Livewire::test('superadmin.supir.index')
            ->set('nama_supir', 'Rizki Maulana')
            ->set('no_hp', '081299988877')
            ->set('alamat', 'Jl. Melati No. 5, Semarang')
            ->set('nomor_polisi', 'B 9999 ZZZ')
            ->set('status', 'aktif')
            ->call('create')
            ->assertHasNoErrors()
            ->assertSee('Rizki Maulana')
            ->assertSee('Data supir berhasil ditambahkan.');

        $supir = Supir::where('nama_supir', 'Rizki Maulana')->firstOrFail();

        Livewire::test('superadmin.supir.index')
            ->call('edit', $supir->id_supir)
            ->assertSet('showEdit', true)
            ->set('nama_supir', 'Rizki Maulana Baru')
            ->set('status', 'nonaktif')
            ->call('update')
            ->assertHasNoErrors()
            ->assertSee('Rizki Maulana Baru')
            ->assertSee('Data supir berhasil diperbarui.');

        $this->assertDatabaseHas('supir', [
            'id_supir' => $supir->id_supir,
            'nama_supir' => 'Rizki Maulana Baru',
            'status' => 'nonaktif',
        ]);

        Livewire::test('superadmin.supir.index')
            ->call('delete', $supir->id_supir)
            ->assertSee('Data supir berhasil dihapus.');

        $this->assertDatabaseMissing('supir', [
            'id_supir' => $supir->id_supir,
        ]);
    }

    public function test_supir_with_trips_cannot_be_deleted(): void
    {
        $this->createSampleTrip();

        Livewire::test('superadmin.supir.index')
            ->call('delete', 1)
            ->assertHasErrors(['delete']);

        $this->assertDatabaseHas('supir', ['id_supir' => 1]);
    }

    public function test_livewire_invoice_component_can_create_edit_and_delete_invoices(): void
    {
        $trip = $this->createSampleTrip();
        $muatan = Muatan::create([
            'id_supir' => 1,
            'tonase_muat' => 2000,
            'tonase_bongkar' => 0,
            'susut' => 0,
            'biaya_dropdown' => 0,
            'rute' => 'Seimangke - Belawan',
            'tanggal_muatan' => '2026-05-20',
            'ongkos_angkut' => 4000000,
        ]);

        Livewire::test('admin.invoice.index')
            ->set('id_trip', (string) $trip->id_trip)
            ->set('id_muatan', (string) $muatan->id_muatan)
            ->set('tanggal_invoice', '2026-06-02')
            ->set('status_invoice', 'belum_lunas')
            ->call('create')
            ->assertHasNoErrors()
            ->assertSee('Data invoice berhasil ditambahkan.');

        $invoice = Invoice::where('id_trip', $trip->id_trip)->where('id_muatan', $muatan->id_muatan)->firstOrFail();

        Livewire::test('admin.invoice.index')
            ->call('edit', $invoice->id_invoice)
            ->assertSet('showEdit', true)
            ->set('status_invoice', 'lunas')
            ->call('update')
            ->assertHasNoErrors()
            ->assertSee('Data invoice berhasil diperbarui.');

        $this->assertDatabaseHas('invoice', [
            'id_invoice' => $invoice->id_invoice,
            'status_invoice' => 'lunas',
            'total_tagihan' => $trip->biaya_trip + 4000000,
        ]);

        Livewire::test('admin.invoice.index')
            ->call('delete', $invoice->id_invoice)
            ->assertSee('Data invoice berhasil dihapus.');

        $this->assertDatabaseMissing('invoice', [
            'id_invoice' => $invoice->id_invoice,
        ]);
    }

    public function test_livewire_pembayaran_component_can_create_edit_and_delete_pembayarans(): void
    {
        $trip = $this->createSampleTrip();
        $invoice = Invoice::create([
            'id_trip' => $trip->id_trip,
            'tanggal_invoice' => '2026-06-01',
            'total_tagihan' => 5200000,
            'status_invoice' => 'belum_lunas',
        ]);

        Livewire::test('admin.pembayaran.index')
            ->set('id_invoice', (string) $invoice->id_invoice)
            ->set('tanggal_bayar', '2026-06-03')
            ->set('jumlah_bayar', '2200000')
            ->set('metode_bayar', 'transfer')
            ->set('status_bayar', 'sukses')
            ->call('create')
            ->assertHasNoErrors()
            ->assertSee('Data pembayaran berhasil ditambahkan.');

        $pembayaran = Pembayaran::where('jumlah_bayar', 2200000)->firstOrFail();

        Livewire::test('admin.pembayaran.index')
            ->call('edit', $pembayaran->id_pembayaran)
            ->assertSet('showEdit', true)
            ->set('status_bayar', 'gagal')
            ->call('update')
            ->assertHasNoErrors()
            ->assertSee('Data pembayaran berhasil diperbarui.');

        $this->assertDatabaseHas('pembayaran', [
            'id_pembayaran' => $pembayaran->id_pembayaran,
            'status_bayar' => 'gagal',
        ]);

        Livewire::test('admin.pembayaran.index')
            ->call('delete', $pembayaran->id_pembayaran)
            ->assertSee('Data pembayaran berhasil dihapus.');

        $this->assertDatabaseMissing('pembayaran', [
            'id_pembayaran' => $pembayaran->id_pembayaran,
        ]);
    }

    public function test_livewire_gaji_supir_component_can_create_edit_and_delete_gaji(): void
    {
        $this->seed(TarifSeeder::class);
        $this->seed(SupirSeeder::class);

        Livewire::test('admin.gaji-supir.index')
            ->set('id_supir', '1')
            ->set('bulan', '6')
            ->set('tahun', '2026')
            ->call('create')
            ->assertHasNoErrors()
            ->assertSee('Data gaji supir berhasil ditambahkan.');

        $gaji = GajiSupir::where('id_supir', 1)
            ->where('bulan', 6)
            ->where('tahun', 2026)
            ->firstOrFail();

        Livewire::test('admin.gaji-supir.index')
            ->call('edit', $gaji->id_gaji)
            ->assertSet('showEdit', true)
            ->set('tanggal_bayar', '2026-06-10')
            ->set('total_gaji', '5000000')
            ->call('update')
            ->assertHasNoErrors()
            ->assertSee('Data gaji supir berhasil diperbarui.');

        $this->assertDatabaseHas('gaji_supir', [
            'id_gaji' => $gaji->id_gaji,
            'total_gaji' => 5000000,
        ]);

        Livewire::test('admin.gaji-supir.index')
            ->call('delete', $gaji->id_gaji)
            ->assertSee('Data gaji supir berhasil dihapus.');

        $this->assertDatabaseMissing('gaji_supir', [
            'id_gaji' => $gaji->id_gaji,
        ]);
    }

    public function test_gaji_supir_rejects_duplicate_period_for_same_driver(): void
    {
        $this->seed(TarifSeeder::class);
        $this->seed(SupirSeeder::class);
        $this->seed(GajiSupirSeeder::class);

        Livewire::test('admin.gaji-supir.index')
            ->set('id_supir', '1')
            ->set('bulan', '5')
            ->set('tahun', '2026')
            ->set('jumlah_trip', '1')
            ->set('total_gaji', '1000000')
            ->call('create')
            ->assertHasErrors(['id_supir']);
    }

    protected function createSampleTrip(): Trip
    {
        $this->seed(TarifSeeder::class);
        $this->seed(SupirSeeder::class);

        $tarif = Tarif::where('asal', 'Seimangke')->where('tujuan', 'Belawan')->firstOrFail();

        return Trip::create([
            'id_supir' => 1,
            'id_tarif' => $tarif->id_tarif,
            'tanggal_trip' => '2026-05-20',
            'muatan' => '2.000 kg',
            'berat_muatan_kg' => 2000,
            'biaya_trip' => $tarif->hitungBiayaTrip(2000),
            'status_trip' => 'selesai',
        ]);
    }
}
