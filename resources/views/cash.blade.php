<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran Cash</title>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-[#faf7f3] overflow-x-hidden">

<div class="min-h-screen flex bg-[#faf7f3]">

    <!-- SIDEBAR -->
    <aside class="w-[255px] bg-[#eadfd3] min-h-screen p-6">
        <div class="flex items-center gap-3 mb-8">
            <img src="{{ asset('assets/images/logo.jpg') }}" class="w-14 h-14 object-contain">

            <div>
                <h1 class="font-bold text-[#4b382e] text-lg">Little Frame</h1>
                <p class="text-xs text-[#4b382e]">Self Photo Studio</p>
            </div>
        </div>

     <nav class="space-y-3 text-sm text-[#4b382e]">

    <a href="/dashboard"
       class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb] transition">
        🏠 Dashboard
    </a>

    <a href="/pembayaran/qris"
       class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb] transition">
        📱 Pembayaran QRIS
    </a>

    <a href="/pembayaran/cash"
       class="flex items-center gap-3 px-4 py-2.5 rounded-2xl bg-[#5b4638] text-white shadow-sm">
        💵 Pembayaran Cash
    </a>

    <a href="/softfile"
       class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb] transition">
        ▣ Softfile QR / WhatsApp
    </a>

    <a href="/voucher"
       class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb] transition">
        🎟️ Voucher / Tiket
    </a>

    <a href="/laporan"
       class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb] transition">
        ▥ Laporan Transaksi
    </a>

</nav>
    </aside>

    <!-- MAIN -->
    <main class="flex-1 px-10 py-8">

        <!-- TOP BAR -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-[#3f3027]">Pembayaran Cash</h1>
                <p class="text-sm text-gray-600">Silakan lakukan pembayaran langsung di studio kepada kasir.</p>
            </div>

            <div class="bg-white border rounded-2xl px-5 py-3 shadow-sm">
                <p class="text-xs text-gray-500">No. Transaksi</p>
                <h3 class="font-bold text-[#3f3027]">TRX-20260516-001</h3>
            </div>
        </div>

        <!-- RINGKASAN -->
        <div class="bg-white rounded-2xl border shadow p-6 mb-6 hover:shadow-xl transition duration-300">
            <h2 class="font-bold text-xl text-[#3f3027] mb-5">Ringkasan Transaksi</h2>

            <div class="grid grid-cols-4 gap-5">
                <div class="border-r">
                    <p class="text-sm text-gray-500">Nama Pelanggan</p>
                    <h3 class="font-bold text-[#3f3027]">Budi Santoso</h3>
                </div>

                <div class="border-r">
                    <p class="text-sm text-gray-500">Paket</p>
                    <h3 class="font-bold text-[#3f3027]">Paket 2 - Standar</h3>
                </div>

                <div class="border-r">
                    <p class="text-sm text-gray-500">Tanggal</p>
                    <h3 class="font-bold text-[#3f3027]">16 Mei 2026</h3>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Total Bayar</p>
                    <h3 class="text-2xl font-bold text-[#3f3027]">Rp 25.000</h3>
                </div>
            </div>
        </div>

        <!-- LANGKAH -->
        <div class="bg-white rounded-2xl border shadow p-6 mb-6">
            <h2 class="font-bold text-xl text-[#3f3027] mb-6">Langkah Pembayaran Cash</h2>

            <div class="grid grid-cols-3 gap-5">
                <div class="bg-[#faf7f3] border rounded-2xl p-5 text-center hover:-translate-y-1 hover:shadow-lg transition duration-300">
                    <div class="mx-auto w-12 h-12 rounded-full border border-[#5b4638] flex items-center justify-center font-bold mb-3">1</div>
                    <h3 class="font-bold text-[#3f3027]">Datang ke Kasir</h3>
                    <p class="text-sm text-gray-600 mt-2">Pelanggan datang ke kasir studio.</p>
                </div>

                <div class="bg-[#faf7f3] border rounded-2xl p-5 text-center hover:-translate-y-1 hover:shadow-lg transition duration-300">
                    <div class="mx-auto w-12 h-12 rounded-full border border-[#5b4638] flex items-center justify-center font-bold mb-3">2</div>
                    <h3 class="font-bold text-[#3f3027]">Bayar Tunai</h3>
                    <p class="text-sm text-gray-600 mt-2">Pembayaran dilakukan secara cash.</p>
                </div>

                <div class="bg-[#faf7f3] border rounded-2xl p-5 text-center hover:-translate-y-1 hover:shadow-lg transition duration-300">
                    <div class="mx-auto w-12 h-12 rounded-full border border-[#5b4638] flex items-center justify-center font-bold mb-3">3</div>
                    <h3 class="font-bold text-[#3f3027]">Transaksi Selesai</h3>
                    <p class="text-sm text-gray-600 mt-2">Kasir melakukan verifikasi pembayaran.</p>
                </div>
            </div>
        </div>

        <!-- METODE -->
        <div class="bg-white rounded-2xl border shadow p-6 mb-6">
            <h2 class="font-bold text-xl text-[#3f3027] mb-5">Metode Pembayaran</h2>

            <div class="flex justify-between items-center bg-[#faf7f3] rounded-2xl border p-5">
                <div>
                    <h3 class="font-bold text-[#3f3027]">Cash / Tunai</h3>
                    <p class="text-sm text-gray-600">Pembayaran dilakukan secara langsung kepada kasir studio.</p>
                </div>

              <span class="{{ $transaksi->status == 'Berhasil' ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600' }} px-4 py-2 rounded-xl text-sm font-semibold">
    {{ $transaksi->status }}
</span>
            </div>
        </div>

        <!-- BUTTON -->
        <div class="flex justify-between items-center">
            <a href="/dashboard"
               class="border border-[#5b4638] text-[#5b4638] px-8 py-3 rounded-xl hover:bg-[#5b4638] hover:text-white transition">
                ← Kembali Dashboard
            </a>

<form action="{{ route('pembayaran.cash.selesai', $transaksi->id) }}" method="POST">
    @csrf

    <button type="submit"
            class="bg-[#5b4638] text-white px-10 py-3 rounded-xl hover:bg-[#3f3027] hover:scale-105 transition duration-300">
        ✓ Selesai Bayar
    </button>
</form>

    </main>

</div>

<!-- MODAL -->
<div id="cashModal" class="hidden fixed inset-0 bg-black/40 items-center justify-center z-50">
    <div class="bg-white w-[420px] rounded-3xl shadow-2xl p-8 text-center scale-95 transition-all duration-300">
        <div class="mx-auto w-20 h-20 rounded-full border-2 border-[#5b4638] flex items-center justify-center mb-5 animate-bounce">
            <span class="text-4xl">✓</span>
        </div>

        <h2 class="text-2xl font-bold text-[#3f3027] mb-2">Pembayaran Cash</h2>

        <p class="text-sm text-gray-600 mb-6">
            Terima kasih! Notifikasi pembayaran telah dikirim ke kasir.
        </p>

        <button onclick="closeModal()"
                class="w-full bg-[#5b4638] text-white py-3 rounded-xl hover:bg-[#3f3027] transition">
            OK
        </button>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById('cashModal').classList.remove('hidden');
        document.getElementById('cashModal').classList.add('flex');
    }

    function closeModal() {
        document.getElementById('cashModal').classList.add('hidden');
        document.getElementById('cashModal').classList.remove('flex');
    }
</script>

</body>
</html>