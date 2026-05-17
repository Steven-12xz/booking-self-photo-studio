<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-[#faf7f3] overflow-x-hidden">

<div class="min-h-screen flex bg-[#faf7f3]">

    <!-- SIDEBAR -->
    <aside class="w-[255px] bg-[#eadfd3] min-h-screen p-6">

        <!-- LOGO -->
        <div class="flex items-center gap-3 mb-8">

            <img src="{{ asset('assets/images/logo.jpg') }}"
                 class="w-14 h-14 object-contain">

            <div>
                <h1 class="font-bold text-[#4b382e] text-lg">
                    Little Frame
                </h1>

                <p class="text-xs text-[#4b382e]">
                    Self Photo Studio
                </p>
            </div>

        </div>

<!-- MENU -->
<nav class="space-y-3 text-sm text-[#4b382e]">

    <!-- DASHBOARD -->
    <a href="/dashboard"
       class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb] transition">

        <span>🏠</span>

        <span>
            Dashboard
        </span>

    </a>

    <!-- QRIS -->
    <a href="/pembayaran/qris"
       class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb] transition">

        <span>📱</span>

        <span>
            Pembayaran QRIS
        </span>

    </a>

    <!-- CASH -->
    <a href="/pembayaran/cash"
       class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb] transition">

        <span>💵</span>

        <span>
            Pembayaran Cash
        </span>

    </a>

    <!-- SOFTFILE -->
    <a href="/softfile"
       class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb] transition">

        <span>▣</span>

        <span>
            Softfile QR / WhatsApp
        </span>

    </a>

    <!-- VOUCHER -->
    <a href="/voucher"
       class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb] transition">

        <span>🎟️</span>

        <span>
            Voucher / Tiket
        </span>

    </a>

    <!-- LAPORAN ACTIVE -->
    <a href="/laporan"
       class="flex items-center gap-3 px-4 py-2.5 rounded-2xl bg-[#5b4638] text-white shadow-sm">

        <span>▥</span>

        <span>
            Laporan Transaksi
        </span>

    </a>

</nav>
    </aside>

    <!-- CONTENT -->
    <main class="flex-1 px-8 py-7">

        <!-- HEADER -->
        <div class="flex justify-between items-start mb-6">

            <div>
                <h2 class="text-2xl font-bold text-black">
                    Laporan Transaksi
                </h2>

                <p class="text-sm text-gray-700">
                    Pantau semua transaksi studio dengan mudah.
                </p>
            </div>

            <a href="/dashboard"
               class="bg-[#5b4638] text-white px-5 py-3 rounded-xl">
                Kembali Dashboard
            </a>

        </div>

        <!-- CARD -->
        <div class="grid grid-cols-3 gap-5 mb-6">

            <div class="bg-white rounded-2xl shadow-md border p-5">
                <p class="text-sm text-gray-500">
                    Total Transaksi
                </p>

                <h3 class="text-3xl font-bold">
                    {{ $laporan->total() }}
                </h3>
            </div>

            <div class="bg-white rounded-2xl shadow-md border p-5">
                <p class="text-sm text-gray-500">
                    Total Pendapatan
                </p>

                <h3 class="text-3xl font-bold text-green-600">
                    Rp {{ number_format(\App\Models\LaporanTransaksi::sum('jumlah'), 0, ',', '.') }}
                </h3>
            </div>

            <div class="bg-white rounded-2xl shadow-md border p-5">
                <p class="text-sm text-gray-500">
                    Status
                </p>

                <h3 class="text-2xl font-bold text-green-600">
                    Berhasil
                </h3>
            </div>

        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-2xl shadow border p-6">

            <!-- HEADER TABLE -->
            <div class="flex justify-between items-center mb-4">

                <div class="flex items-center gap-3">

                    <img src="{{ asset('assets/images/report.jpg') }}"
                         class="w-9 h-9 object-contain">

                    <div>
                        <h3 class="font-bold text-lg">
                            Data Laporan Transaksi
                        </h3>

                        <p class="text-xs">
                            Daftar transaksi terbaru studio
                        </p>
                    </div>

                </div>

                <!-- EXPORT BUTTON -->
                <a href="{{ route('laporan.exportExcel') }}"
                   class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl text-sm transition">
                    Export Excel
                </a>

            </div>

            <!-- TABLE -->
            <table class="w-full text-sm border">

                <thead class="bg-[#f5eee8]">
                    <tr>
                        <th class="border p-3">No</th>
                        <th class="border p-3">Tanggal</th>
                        <th class="border p-3">Metode</th>
                        <th class="border p-3">Jumlah</th>
                        <th class="border p-3">Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($laporan as $item)

                        <tr class="hover:bg-[#fff3df] transition">

                            <td class="border p-3 text-center">
                                {{ $laporan->firstItem() + $loop->index }}
                            </td>

                            <td class="border p-3">
                                {{ $item->tanggal }}
                            </td>

                            <td class="border p-3">
                                {{ $item->metode }}
                            </td>

                            <td class="border p-3">
                                Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                            </td>

                            <td class="border p-3 text-center">
                                <span class="bg-green-100 text-green-600 px-4 py-1 rounded-full text-xs font-semibold">
                                    {{ $item->status }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5"
                                class="border p-4 text-center text-gray-500">
                                Belum ada data laporan
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

            <!-- PAGINATION -->
            <div class="mt-5">
                {{ $laporan->links() }}
            </div>

        </div>

    </main>

</div>

</body>
</html>