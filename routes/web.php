<?php

use App\Http\Controllers\Superadmin\UserController;
use App\Models\BiayaOperasional;
use App\Models\GajiSupir;
use App\Models\Invoice;
use App\Models\Pembayaran;
use App\Models\Supir;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()?->role;

        return match ($role) {
            'superadmin', 'owner' => redirect()->route('dashboard'),
            'admin' => redirect()->route('admin.dashboard'),
            'pimpinan' => redirect()->route('pimpinan.laporan.index'),
            default => redirect()->route('login'),
        };
    }

    return view('auth.login');
});

Route::match(['get', 'post'], '/login', function (Request $request) {
    if ($request->isMethod('post')) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');
        }

        $user = Auth::user();
        $role = $user?->role;

        $request->session()->regenerate();

        return match ($role) {
            'superadmin', 'owner' => redirect()->intended(route('dashboard')),
            'admin' => redirect()->intended(route('admin.dashboard')),
            'pimpinan' => redirect()->intended(route('pimpinan.laporan.index')),
            default => back()->withErrors([
                'email' => 'Akun ini tidak memiliki akses yang valid.',
            ])->onlyInput('email'),
        };
    }

    if (Auth::check()) {
        $role = Auth::user()?->role;

        return match ($role) {
            'superadmin', 'owner' => redirect()->route('dashboard'),
            'admin' => redirect()->route('admin.dashboard'),
            'pimpinan' => redirect()->route('pimpinan.laporan.index'),
            default => view('auth.login'),
        };
    }

    return view('auth.login');
})->name('login');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $totalUsers = DB::table('users')->count();
        $usersByRole = DB::table('users')->selectRaw('role, COUNT(*) AS total')
            ->groupBy('role')
            ->pluck('total', 'role');
        $totalTrip = Trip::query()->count();
        $totalInvoice = Invoice::count();
        $totalPendapatan = Invoice::sum('total_tagihan');
        $totalPembayaran = Pembayaran::sum('jumlah_bayar');
        $totalBiayaOperasional = BiayaOperasional::sum('nominal');
        $totalGajiSupir = GajiSupir::sum('total_gaji');
        $totalBiaya = $totalBiayaOperasional + $totalGajiSupir;
        $labaRugi = $totalPendapatan - $totalBiaya;

        $latestInvoices = Invoice::with('trip')->orderByDesc('tanggal_invoice')->limit(5)->get();
        $latestPayments = Pembayaran::with('invoice')->orderByDesc('tanggal_bayar')->limit(5)->get();
        $latestTrips = Trip::with('supir')->orderByDesc('tanggal_trip')->limit(5)->get();

        return view('dashboard', compact(
            'totalUsers',
            'usersByRole',
            'totalTrip',
            'totalInvoice',
            'totalPendapatan',
            'totalPembayaran',
            'totalBiayaOperasional',
            'totalGajiSupir',
            'totalBiaya',
            'labaRugi',
            'latestInvoices',
            'latestPayments',
            'latestTrips'
        ));
    })->middleware('can:superadmin')->name('dashboard');

    Route::middleware('can:admin')->group(function () {
        Route::get('/admin/dashboard', function () {
            $totalTrip = Trip::count();
            $totalInvoice = Invoice::count();
            $totalPembayaran = Pembayaran::count();
            $totalSupir = Supir::count();
            $totalBiayaOperasional = BiayaOperasional::sum('nominal');
            $totalGajiSupir = GajiSupir::sum('total_gaji');
            $totalPendapatan = Invoice::sum('total_tagihan');
            $totalBiaya = $totalBiayaOperasional + $totalGajiSupir;
            $labaRugi = $totalPendapatan - $totalBiaya;
            $outstandingInvoiceCount = Invoice::where('status_invoice', 'belum_lunas')->count();
            $outstandingInvoiceTotal = Invoice::where('status_invoice', 'belum_lunas')->sum('total_tagihan');

            $latestInvoices = Invoice::with('trip')->orderByDesc('tanggal_invoice')->limit(5)->get();
            $latestPayments = Pembayaran::with('invoice')->orderByDesc('tanggal_bayar')->limit(5)->get();
            $latestOperasional = BiayaOperasional::with('trip')->orderByDesc('tanggal')->limit(5)->get();

            return view('admin.dashboard', compact(
                'totalTrip',
                'totalInvoice',
                'totalPembayaran',
                'totalSupir',
                'totalBiayaOperasional',
                'totalGajiSupir',
                'totalPendapatan',
                'totalBiaya',
                'labaRugi',
                'outstandingInvoiceCount',
                'outstandingInvoiceTotal',
                'latestInvoices',
                'latestPayments',
                'latestOperasional'
            ));
        })->name('admin.dashboard');

        Route::view('/admin/operasional', 'admin.operasional.index')
            ->name('admin.operasional.index');
        Route::view('/admin/tarif', 'admin.tarif.index')
            ->name('admin.tarif.index');
        Route::view('/admin/invoice', 'admin.invoice.index')
            ->name('admin.invoice.index');
        Route::view('/admin/pembayaran', 'admin.pembayaran.index')
            ->name('admin.pembayaran.index');
        Route::view('/admin/gaji-supir', 'admin.gaji-supir.index')
            ->name('admin.gaji-supir.index');
    });

    Route::get('/pimpinan/laporan', function (Request $request) {
        $bulan = (int) $request->input('bulan', date('n'));
        $tahun = (int) $request->input('tahun', date('Y'));
        $search = (string) $request->input('search', '');

        // Default configurations for print report
        $no_si = $request->input('no_si', "015/CPO/UOI/" . str_pad($bulan, 2, '0', STR_PAD_LEFT) . "/{$tahun}");
        $jenis_muatan = $request->input('jenis_muatan', 'CPKO (CRUDE PALM KERNEL OIL)');
        $nama_perusahaan = $request->input('nama_perusahaan', 'PT. IRSANI MANDIRI SEJAHTERA');
        $nama_pimpinan = $request->input('nama_pimpinan', 'MIRANDA REZEKI SEMBIRING');
        $jabatan_pimpinan = $request->input('jabatan_pimpinan', 'DIREKTUR');
        $pemeriksa_1 = $request->input('pemeriksa_1', 'Syaidina Ali Purba');
        $pemeriksa_2 = $request->input('pemeriksa_2', 'ARIF INDRACAHYA');
        $pemeriksa_perusahaan = $request->input('pemeriksa_perusahaan', 'PT. UNILEVER OLEOCHEMICAL INDONESIA');

        // Filter financial summaries by selected month and year using invoice date
        $totalPendapatan = Invoice::whereYear('tanggal_invoice', $tahun)
            ->whereMonth('tanggal_invoice', $bulan)
            ->sum('total_tagihan');

        $totalPembayaran = Pembayaran::whereHas('invoice', function ($q) use ($bulan, $tahun) {
            $q->whereYear('tanggal_invoice', $tahun)
              ->whereMonth('tanggal_invoice', $bulan);
        })->sum('jumlah_bayar');

        $totalBiayaOperasional = BiayaOperasional::whereHas('trip', function ($q) use ($bulan, $tahun) {
            $q->whereYear('tanggal_trip', $tahun)->whereMonth('tanggal_trip', $bulan);
        })->sum('nominal');

        $totalGajiSupir = GajiSupir::where('bulan', $bulan)->where('tahun', $tahun)->sum('total_gaji');

        $totalBiaya = $totalBiayaOperasional + $totalGajiSupir;
        $labaRugi = $totalPendapatan - $totalBiaya;

        $totalTrip = Trip::whereYear('tanggal_trip', $tahun)->whereMonth('tanggal_trip', $bulan)->count();
        $totalInvoice = Invoice::whereYear('tanggal_invoice', $tahun)
            ->whereMonth('tanggal_invoice', $bulan)
            ->count();
        
        $totalSupir = Supir::where('status', 'aktif')->count();

        // Get completed invoices for the selected period with trip and muatan data
        $reportRows = Invoice::with(['trip.supir', 'muatan'])
            ->whereYear('tanggal_invoice', $tahun)
            ->whereMonth('tanggal_invoice', $bulan)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('kode_transaksi', 'like', '%'.$search.'%')
                        ->orWhereHas('trip.supir', fn ($query) => $query->where('nama_supir', 'like', '%'.$search.'%'))
                        ->orWhereHas('trip.tarif', fn ($query) => $query->where('tujuan', 'like', '%'.$search.'%')->orWhere('asal', 'like', '%'.$search.'%'))
                        ->orWhereHas('muatan', fn ($query) => $query->where('rute', 'like', '%'.$search.'%'));
                });
            })
            ->orderBy('tanggal_invoice')
            ->paginate(10);

        $gajiSupirByDriver = GajiSupir::where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->pluck('total_gaji', 'id_supir');

        return view('pimpinan.laporan.index', compact(
            'totalPendapatan',
            'totalPembayaran',
            'totalBiayaOperasional',
            'totalGajiSupir',
            'totalBiaya',
            'labaRugi',
            'totalTrip',
            'totalInvoice',
            'totalSupir',
            'bulan',
            'tahun',
            'no_si',
            'jenis_muatan',
            'nama_perusahaan',
            'nama_pimpinan',
            'jabatan_pimpinan',
            'pemeriksa_1',
            'pemeriksa_2',
            'pemeriksa_perusahaan',
            'reportRows',
            'gajiSupirByDriver',
            'search'
        ));
    })->middleware('can:pimpinan')->name('pimpinan.laporan.index');

    Route::get('/pimpinan/laporan/pdf', function (Request $request) {
        $bulan = (int) $request->input('bulan', date('n'));
        $tahun = (int) $request->input('tahun', date('Y'));

        $jenis_muatan = $request->input('jenis_muatan', 'CPKO (CRUDE PALM KERNEL OIL)');
        $nama_perusahaan = $request->input('nama_perusahaan', 'PT. IRSANI MANDIRI SEJAHTERA');
        $nama_pimpinan = $request->input('nama_pimpinan', 'MIRANDA REZEKI SEMBIRING');
        $jabatan_pimpinan = $request->input('jabatan_pimpinan', 'DIREKTUR');
        $pemeriksa_1 = $request->input('pemeriksa_1', 'Syaidina Ali Purba');
        $pemeriksa_2 = $request->input('pemeriksa_2', 'ARIF INDRACAHYA');
        $pemeriksa_perusahaan = $request->input('pemeriksa_perusahaan', 'PT. UNILEVER OLEOCHEMICAL INDONESIA');

        $reportRows = Invoice::with(['trip.supir', 'muatan'])
            ->whereYear('tanggal_invoice', $tahun)
            ->whereMonth('tanggal_invoice', $bulan)
            ->get()
            ->sortByDesc(function ($invoice) {
                return $invoice->tanggal_invoice;
            });

        $gajiSupirByDriver = GajiSupir::where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->pluck('total_gaji', 'id_supir');

        $isPdf = true;

        $pdf = Pdf::loadView('pimpinan.laporan.berita_acara_content', compact(
            'reportRows',
            'gajiSupirByDriver',
            'bulan',
            'tahun',
            'jenis_muatan',
            'nama_perusahaan',
            'nama_pimpinan',
            'jabatan_pimpinan',
            'pemeriksa_1',
            'pemeriksa_2',
            'pemeriksa_perusahaan',
            'isPdf'
        ));

        return $pdf->setPaper('a4', 'portrait')->stream("laporan-pimpinan-{$bulan}-{$tahun}.pdf");
    })->middleware('can:pimpinan')->name('pimpinan.laporan.pdf');

    

    Route::middleware('can:superadmin')->group(function () {
        Route::get('/superadmin/user', [UserController::class, 'index'])
            ->name('superadmin.user.index');
        Route::post('/superadmin/user', [UserController::class, 'store'])
            ->name('superadmin.user.store');
        Route::put('/superadmin/user/{user}', [UserController::class, 'update'])
            ->name('superadmin.user.update');
        Route::delete('/superadmin/user/{user}', [UserController::class, 'destroy'])
            ->name('superadmin.user.destroy');
        Route::view('/superadmin/trip', 'superadmin.trip.index')
            ->name('superadmin.trip.index');
        Route::view('/superadmin/supir', 'superadmin.supir.index')
            ->name('superadmin.supir.index');
        Route::view('/superadmin/muatan', 'superadmin.muatan.index')
            ->name('superadmin.muatan.index');
    });

    Route::post('/logout', function (Request $request) {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');
});

// Temporary debug route (no auth) to generate PDF for testing.
Route::get('/pimpinan/laporan/pdf-debug', function (Request $request) {
    $bulan = (int) $request->input('bulan', date('n'));
    $tahun = (int) $request->input('tahun', date('Y'));

    $jenis_muatan = $request->input('jenis_muatan', 'CPKO (CRUDE PALM KERNEL OIL)');
    $nama_perusahaan = $request->input('nama_perusahaan', 'PT. IRSANI MANDIRI SEJAHTERA');
    $nama_pimpinan = $request->input('nama_pimpinan', 'MIRANDA REZEKI SEMBIRING');
    $jabatan_pimpinan = $request->input('jabatan_pimpinan', 'DIREKTUR');
    $pemeriksa_1 = $request->input('pemeriksa_1', 'Syaidina Ali Purba');
    $pemeriksa_2 = $request->input('pemeriksa_2', 'ARIF INDRACAHYA');
    $pemeriksa_perusahaan = $request->input('pemeriksa_perusahaan', 'PT. UNILEVER OLEOCHEMICAL INDONESIA');

    $reportRows = Invoice::with(['trip.supir', 'muatan'])
            ->whereYear('tanggal_invoice', $tahun)
            ->whereMonth('tanggal_invoice', $bulan)
            ->get()
            ->sortBy(function ($invoice) {
                return $invoice->tanggal_invoice;
            });

    $gajiSupirByDriver = GajiSupir::where('bulan', $bulan)
        ->where('tahun', $tahun)
        ->pluck('total_gaji', 'id_supir');

    $isPdf = true;

    $pdf = Pdf::loadView('pimpinan.laporan.berita_acara_content', compact(
        'reportRows',
        'gajiSupirByDriver',
        'bulan',
        'tahun',
        'jenis_muatan',
        'nama_perusahaan',
        'nama_pimpinan',
        'jabatan_pimpinan',
        'pemeriksa_1',
        'pemeriksa_2',
        'pemeriksa_perusahaan',
        'isPdf'
    ));

    return $pdf->setPaper('a4', 'portrait')->stream("laporan-pimpinan-{$bulan}-{$tahun}-debug.pdf");
})->name('pimpinan.laporan.pdf-debug');

// Quick route to check GD availability in the web process
Route::get('/debug/php-gd', function () {
    return response()->json([
        'gd_loaded' => extension_loaded('gd'),
        'gd_info' => function_exists('gd_info') ? gd_info() : null,
        'php_ini_loaded' => php_ini_loaded_file(),
        'sapi' => php_sapi_name(),
        'php_version' => phpversion(),
        'loaded_extensions' => in_array('gd', get_loaded_extensions()),
        'disable_functions' => ini_get('disable_functions')
    ]);
});

