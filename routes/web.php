<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GoogleController;
use App\Models\LaporanTransaksi;
use App\Models\Softfile;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {

    $transaksiTerbaru = LaporanTransaksi::latest()
        ->take(7)
        ->get();

    $bookingHariIni = LaporanTransaksi::where(function ($query) {
            $query->whereDate('created_at', today())
                  ->orWhereDate('tanggal', today());
        })
        ->count();

    $pendapatanHariIni = LaporanTransaksi::where(function ($query) {
            $query->whereDate('created_at', today())
                  ->orWhereDate('tanggal', today());
        })
        ->where('status', 'Berhasil')
        ->sum('jumlah');

    $totalTransaksi = LaporanTransaksi::count();

    return view('dashboard', compact(
        'transaksiTerbaru',
        'bookingHariIni',
        'pendapatanHariIni',
        'totalTransaksi'
    ));

})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/kelola-studio', function () {

        $studio = session('studio', [
            'nama_studio' => 'Little Frame Studio',
            'status_studio' => 'Aktif',
            'jam_buka' => '09:00',
            'jam_tutup' => '21:00',
            'alamat_studio' => 'Jl. Studio Foto No. 10',
        ]);

        $bookingHariIni = LaporanTransaksi::where(function ($query) {
                $query->whereDate('created_at', today())
                      ->orWhereDate('tanggal', today());
            })
            ->count();

        return view('kelola-studio', compact(
            'studio',
            'bookingHariIni'
        ));

    })->name('kelola.studio');

    Route::post('/kelola-studio/simpan', function (Request $request) {

        session([
            'studio' => [
                'nama_studio' => $request->nama_studio,
                'status_studio' => $request->status_studio,
                'jam_buka' => $request->jam_buka,
                'jam_tutup' => $request->jam_tutup,
                'alamat_studio' => $request->alamat_studio,
            ]
        ]);

        return redirect()->route('kelola.studio')
            ->with('success', 'Informasi studio berhasil disimpan.');

    })->name('kelola.studio.simpan');

    Route::get('/pembayaran/qris', function (Request $request) {

        $paket = $request->query('paket', 'Standar');

        return view('qris', compact('paket'));

    })->name('pembayaran.qris');

    Route::get('/pembayaran/cash', function (Request $request) {

        $paket = $request->query('paket', 'Standar');

        $hargaPaket = [
            'Express' => 15000,
            'Standar' => 25000,
            'Premium' => 35000,
        ];

        $jumlah = $hargaPaket[$paket] ?? 25000;

        $transaksi = LaporanTransaksi::create([
            'tanggal' => now()->format('Y-m-d'),
            'paket' => $paket,
            'metode' => 'Cash',
            'jumlah' => $jumlah,
            'status' => 'Menunggu Pembayaran',
        ]);

        return view('cash', compact('transaksi', 'paket'));

    })->name('pembayaran.cash');

    Route::post('/pembayaran/cash/selesai/{id}', function ($id) {

        $transaksi = LaporanTransaksi::findOrFail($id);

        $transaksi->update([
            'status' => 'Berhasil',
        ]);

        return redirect()->route('pembayaran.cash')
            ->with('success', 'Pembayaran cash berhasil dikonfirmasi.');

    })->name('pembayaran.cash.selesai');

    Route::get('/voucher', function () {

        $vouchers = Voucher::latest()->get();

        return view('voucher', compact('vouchers'));

    })->name('voucher');

    Route::post('/voucher/store', function (Request $request) {

        Voucher::create([
            'nama_voucher' => $request->nama_voucher,
            'kode_voucher' => $request->kode_voucher,
            'paket' => $request->paket,
            'jenis_diskon' => $request->jenis_diskon,
            'nilai_diskon' => $request->nilai_diskon,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_berakhir' => $request->tanggal_berakhir,
            'status' => 'Aktif',
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('voucher')
            ->with('success', 'Voucher berhasil ditambahkan.');

    })->name('voucher.store');

    Route::delete('/voucher/delete/{id}', function ($id) {

        Voucher::findOrFail($id)->delete();

        return redirect()->route('voucher')
            ->with('success', 'Voucher berhasil dihapus.');

    })->name('voucher.delete');

    Route::get('/softfile', function () {

        $softfiles = Softfile::latest()->get();

        return view('softfile', compact('softfiles'));

    })->name('softfile');

    Route::get('/softfile/kirim/{id}', function ($id) {

        $softfile = Softfile::findOrFail($id);

        $softfile->markAsTerkirim();

        return redirect($softfile->whatsappLink());

    })->name('softfile.kirim');

    Route::get('/notifikasi', function () {

        $notifikasi = LaporanTransaksi::latest()
            ->take(10)
            ->get();

        return view('notifikasi', compact('notifikasi'));

    })->name('notifikasi');

    Route::get('/laporan', function () {

        $laporan = LaporanTransaksi::latest()->paginate(5);

        return view('laporan', compact('laporan'));

    })->name('laporan');

    Route::get('/laporan/export-excel', function () {

        $laporan = LaporanTransaksi::latest()->get();

        $filename = 'laporan_transaksi.xls';

        header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
        header("Content-Disposition: attachment; filename=$filename");
        header("Pragma: no-cache");
        header("Expires: 0");

        echo '<table border="1">';
        echo '<tr style="background-color:#5b4638; color:white; font-weight:bold;">
                <th>No</th>
                <th>Tanggal</th>
                <th>Metode</th>
                <th>Jumlah</th>
                <th>Status</th>
              </tr>';

        foreach ($laporan as $index => $item) {
            echo '<tr>
                    <td>' . ($index + 1) . '</td>
                    <td>' . $item->tanggal . '</td>
                    <td>' . $item->metode . '</td>
                    <td>Rp ' . number_format($item->jumlah, 0, ',', '.') . '</td>
                    <td>' . $item->status . '</td>
                  </tr>';
        }

        echo '</table>';
        exit;

    })->name('laporan.exportExcel');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::get('/auth/google', [GoogleController::class, 'redirect'])
    ->name('google.login');

Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
    ->name('google.callback');

require __DIR__.'/auth.php';
