<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran QRIS</title>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-[#faf7f3] overflow-x-hidden">

<div class="min-h-screen flex bg-[#faf7f3]">

    <aside class="w-[255px] bg-[#eadfd3] min-h-screen p-6">
        <div class="flex items-center gap-3 mb-8">
            <img src="{{ asset('assets/images/logo.jpg') }}" class="w-14 h-14 object-contain">
            <div>
                <h1 class="font-bold text-[#4b382e] text-lg">Little Frame</h1>
                <p class="text-xs text-[#4b382e]">Self Photo Studio</p>
            </div>
        </div>

        <nav class="space-y-3 text-sm text-[#4b382e]">
            <a href="/dashboard" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb] transition">🏠 Dashboard</a>
            <a href="/pembayaran/qris" class="flex items-center gap-3 px-4 py-2.5 rounded-2xl bg-[#5b4638] text-white shadow-sm">📱 Pembayaran QRIS</a>
            <a href="/pembayaran/cash" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb] transition">💵 Pembayaran Cash</a>
            <a href="/softfile" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb] transition">▣ Softfile QR / WhatsApp</a>
            <a href="/voucher" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb] transition">🎟️ Voucher / Tiket</a>
            <a href="/laporan" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb] transition">▥ Laporan Transaksi</a>
        </nav>
    </aside>

    <main class="flex-1 px-10 py-8">

        <div class="flex justify-between items-start mb-8">
            <div>
                <h1 class="text-3xl font-bold text-[#3f3027]">Scan QRIS Payment</h1>
                <p class="text-sm text-gray-600">Scan QRIS untuk menyelesaikan pembayaran studio.</p>
            </div>

            <a href="/dashboard" class="bg-[#5b4638] text-white px-5 py-3 rounded-xl hover:bg-[#3f3027] transition">
                Kembali Dashboard
            </a>
        </div>

        <div class="grid grid-cols-3 gap-6">

            <div class="col-span-2 bg-white rounded-3xl shadow border p-8">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-[#3f3027]">Kode Pembayaran QRIS</h2>
                        <p class="text-sm text-gray-500">Arahkan kamera e-wallet ke QR berikut.</p>
                    </div>

                    <span id="statusBadge" class="bg-orange-100 text-orange-600 px-4 py-2 rounded-full text-xs font-semibold">
                        Menunggu Pembayaran
                    </span>
                </div>

                <div class="flex justify-center">
                    <div class="relative bg-[#faf7f3] border rounded-3xl p-10 shadow-inner transition duration-300">

                        <div class="absolute inset-x-10 top-8 h-1 bg-green-500 rounded-full animate-pulse"></div>

                        <div class="w-[470px] h-[470px] bg-white rounded-3xl border flex items-center justify-center shadow-inner">
                            <img src="{{ asset('assets/images/QRIS SELF.jpeg') }}"
                                 class="w-[400px] h-[400px] object-contain hover:scale-105 transition duration-300"
                                 alt="QRIS">
                        </div>

                        <p class="text-center text-xs text-gray-500 mt-4">
                            Scan QRIS menggunakan Dana, OVO, GoPay, ShopeePay, atau Mobile Banking.
                        </p>

                        <div class="mt-5 text-center">
                            <button onclick="openQris()"
                                    class="bg-[#5b4638] text-white px-6 py-3 rounded-xl hover:bg-[#3f3027] hover:scale-105 transition duration-300 shadow-md">
                                🔍 View QRIS
                            </button>
                        </div>

                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4 mt-8">
                    <div class="bg-[#faf7f3] border rounded-2xl p-4 text-center hover:-translate-y-1 transition">
                        <p class="text-2xl">1</p>
                        <p class="text-xs text-gray-600">Buka aplikasi pembayaran</p>
                    </div>

                    <div class="bg-[#faf7f3] border rounded-2xl p-4 text-center hover:-translate-y-1 transition">
                        <p class="text-2xl">2</p>
                        <p class="text-xs text-gray-600">Scan QRIS studio</p>
                    </div>

                    <div class="bg-[#faf7f3] border rounded-2xl p-4 text-center hover:-translate-y-1 transition">
                        <p class="text-2xl">3</p>
                        <p class="text-xs text-gray-600">Klik selesai bayar</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow border p-6">
                <h2 class="font-bold text-xl text-[#3f3027] mb-5">Detail Pembayaran</h2>

                <div class="space-y-4 text-sm">

                    <div class="flex justify-between border-b pb-3">
                        <span class="text-gray-500">No. Transaksi</span>
                        <b>QRIS-001</b>
                    </div>

                    <div class="border-b pb-4">
                        <label class="text-gray-500 text-sm block mb-2">Pilih Paket</label>

                        <select id="paketSelect"
                                onchange="updateHarga()"
                                class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#5b4638]">
                            <option value="15000">Paket 1 Express - Rp 15.000</option>
                            <option value="25000" selected>Paket 2 Standar - Rp 25.000</option>
                            <option value="35000">Paket 3 Premium - Rp 35.000</option>
                        </select>
                    </div>

                    <div class="flex justify-between border-b pb-3">
                        <span class="text-gray-500">Metode</span>
                        <b>QRIS</b>
                    </div>

                    <div class="flex justify-between border-b pb-3">
                        <span class="text-gray-500">Status</span>
                        <b id="statusText" class="text-orange-500">Menunggu</b>
                    </div>

                    <div class="bg-[#faf7f3] rounded-2xl p-4">
                        <p class="text-sm text-gray-500">Total Bayar</p>
                        <h3 id="hargaTotal" class="text-3xl font-bold text-[#5b4638]">
                            Rp 25.000
                        </h3>
                    </div>

                </div>

                <button onclick="selesaiBayar()"
                        class="w-full mt-6 bg-[#5b4638] text-white py-3 rounded-xl hover:bg-[#3f3027] hover:scale-105 transition">
                    ✓ Selesai Bayar
                </button>

                <button onclick="openModal()"
                        class="w-full mt-3 border border-[#5b4638] text-[#5b4638] py-3 rounded-xl hover:bg-[#5b4638] hover:text-white transition">
                    Lihat Instruksi
                </button>
            </div>

        </div>

    </main>

</div>

<div id="qrisModal" class="hidden fixed inset-0 bg-black/40 items-center justify-center z-50">
    <div class="bg-white rounded-3xl w-[430px] p-7 shadow-2xl">
        <h2 class="text-xl font-bold text-[#3f3027] mb-3">Instruksi Pembayaran QRIS</h2>

        <ol class="space-y-3 text-sm text-gray-600 list-decimal ml-5">
            <li>Buka aplikasi e-wallet atau mobile banking.</li>
            <li>Pilih fitur scan QRIS.</li>
            <li>Scan kode QR pada layar.</li>
            <li>Pastikan nominal pembayaran sesuai.</li>
            <li>Tekan tombol Selesai Bayar setelah pembayaran selesai.</li>
        </ol>

        <button onclick="closeModal()"
                class="w-full mt-6 bg-[#5b4638] text-white py-3 rounded-xl hover:bg-[#3f3027] transition">
            Mengerti
        </button>
    </div>
</div>

<div id="modalQris"
     class="hidden fixed inset-0 bg-black/80 z-50 items-center justify-center backdrop-blur-sm">

    <div class="bg-white rounded-3xl p-6 relative shadow-2xl">

        <button onclick="closeQris()"
                class="absolute top-4 right-5 text-3xl text-gray-400 hover:text-red-500 transition">
            ✕
        </button>

        <h2 class="text-2xl font-bold text-center text-[#3f3027] mb-5">
            Scan QRIS
        </h2>

        <div class="bg-[#faf7f3] rounded-3xl p-5 border">
            <img src="{{ asset('assets/images/QRIS SELF.jpeg') }}"
                 class="w-[700px] h-[700px] object-contain mx-auto rounded-2xl hover:scale-105 transition duration-300">
        </div>

    </div>

</div>

<script>
    function updateHarga() {
        const paket = document.getElementById('paketSelect');
        const harga = paket.value;

        document.getElementById('hargaTotal').innerText =
            'Rp ' + Number(harga).toLocaleString('id-ID');
    }

    function selesaiBayar() {
        document.getElementById('statusBadge').innerText = 'Pembayaran Berhasil';
        document.getElementById('statusBadge').className =
            'bg-green-100 text-green-600 px-4 py-2 rounded-full text-xs font-semibold';

        document.getElementById('statusText').innerText = 'Berhasil';
        document.getElementById('statusText').className = 'text-green-600';
    }

    function openModal() {
        document.getElementById('qrisModal').classList.remove('hidden');
        document.getElementById('qrisModal').classList.add('flex');
    }

    function closeModal() {
        document.getElementById('qrisModal').classList.add('hidden');
        document.getElementById('qrisModal').classList.remove('flex');
    }

    function openQris() {
        document.getElementById('modalQris').classList.remove('hidden');
        document.getElementById('modalQris').classList.add('flex');
    }

    function closeQris() {
        document.getElementById('modalQris').classList.add('hidden');
        document.getElementById('modalQris').classList.remove('flex');
    }
</script>

</body>
</html>