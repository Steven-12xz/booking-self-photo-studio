<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Softfile QR / WhatsApp</title>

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

    <!-- SOFTFILE ACTIVE -->
    <a href="/softfile"
       class="flex items-center gap-3 px-4 py-2.5 rounded-2xl bg-[#5b4638] text-white shadow-sm">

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

    <!-- LAPORAN -->
    <a href="/laporan"
       class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb] transition">

        <span>▥</span>

        <span>
            Laporan Transaksi
        </span>

    </a>

</nav>

    </aside>

    <!-- MAIN -->
    <main class="flex-1 px-8 py-7">

        <!-- HEADER -->
        <div class="flex justify-between items-start mb-6">

            <div>

                <h2 class="text-3xl font-bold text-black">
                    Softfile QR / WhatsApp
                </h2>

                <p class="text-sm text-gray-700">
                    Kelola dan kirim hasil foto pelanggan secara cepat.
                </p>

            </div>

            <a href="/dashboard"
               class="bg-[#5b4638] text-white px-5 py-3 rounded-xl hover:bg-[#3f3027] transition">

                ← Kembali Dashboard

            </a>

        </div>

        <!-- CARD -->
        <div class="grid grid-cols-3 gap-5 mb-6">

            <div class="bg-white rounded-2xl shadow-md border p-5">

                <p class="text-sm text-gray-500">
                    Softfile Terkirim
                </p>

                <h3 class="text-4xl font-bold text-[#5b4638]">
                    {{ $softfiles->where('status', 'Terkirim')->count() }}
                </h3>

                <p class="text-xs text-green-500 mt-2">
                    Data dari database
                </p>

            </div>

            <div class="bg-white rounded-2xl shadow-md border p-5">

                <p class="text-sm text-gray-500">
                    Menunggu Kirim
                </p>

                <h3 class="text-4xl font-bold text-orange-500">
                    {{ $softfiles->where('status', 'Menunggu')->count() }}
                </h3>

                <p class="text-xs text-orange-500 mt-2">
                    Perlu diproses
                </p>

            </div>

            <div class="bg-white rounded-2xl shadow-md border p-5">

                <p class="text-sm text-gray-500">
                    Total Data
                </p>

                <h3 class="text-3xl font-bold text-green-600">
                    {{ $softfiles->count() }}
                </h3>

                <p class="text-xs text-gray-400 mt-2">
                    Softfile pelanggan
                </p>

            </div>

        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-2xl shadow border p-6">

            <!-- HEADER TABLE -->
            <div class="flex justify-between items-center mb-5">

                <div class="flex items-center gap-3">

                    <img src="{{ asset('assets/images/wordpressvideo.jpg') }}"
                         class="w-10 h-10 object-contain">

                    <div>

                        <h3 class="font-bold text-lg">
                            Daftar Pengiriman Softfile
                        </h3>

                        <p class="text-xs text-gray-500">
                            Kirim hasil foto melalui QR atau WhatsApp
                        </p>

                    </div>

                </div>

                <!-- REFRESH -->
                <a href="{{ route('softfile') }}"
                   class="bg-[#5b4638] text-white px-4 py-2 rounded-xl text-sm hover:bg-[#3f3027] transition">

                    ↻ Refresh

                </a>

            </div>

            <!-- TABLE -->
            <table class="w-full text-sm border">

                <thead class="bg-[#f5e6d3]">

                    <tr>

                        <th class="border p-3">
                            Kode
                        </th>

                        <th class="border p-3">
                            Nama
                        </th>

                        <th class="border p-3">
                            Paket
                        </th>

                        <th class="border p-3">
                            Metode
                        </th>

                        <th class="border p-3">
                            Status
                        </th>

                        <th class="border p-3">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($softfiles as $item)

                        <tr class="hover:bg-[#fff3df] transition">

                            <td class="border p-3 font-semibold">
                                {{ $item->kode }}
                            </td>

                            <td class="border p-3">
                                {{ $item->nama }}
                            </td>

                            <td class="border p-3">
                                {{ $item->paket }}
                            </td>

                            <td class="border p-3">
                                {{ $item->metode }}
                            </td>

                            <td class="border p-3 text-center">

                                <span class="{{ $item->status == 'Terkirim' ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600' }} px-4 py-1 rounded-full text-xs font-semibold">

                                    {{ $item->status }}

                                </span>

                            </td>

                            <td class="border p-3 text-center">

                                @if ($item->no_wa)

                                    <a href="{{ route('softfile.kirim', $item->id) }}"
                                       target="_blank"
                                       class="inline-block bg-[#5b4638] text-white px-4 py-2 rounded-xl text-xs hover:bg-[#3f3027] transition">

                                        Kirim WA

                                    </a>

                                @else

                                    <span class="text-red-500 text-xs">
                                        No WA kosong
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6"
                                class="border p-5 text-center text-gray-500">

                                Belum ada data softfile

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </main>

</div>

</body>
</html>