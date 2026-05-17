<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Voucher / Tiket Studio</title>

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

    <!-- VOUCHER ACTIVE -->
    <a href="/voucher"
       class="flex items-center gap-3 px-4 py-2.5 rounded-2xl bg-[#5b4638] text-white shadow-sm">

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

                <h2 class="text-3xl font-bold text-[#3f3027]">
                    Voucher / Tiket Studio
                </h2>

                <p class="text-sm text-gray-600">
                    Kelola promo, voucher, dan tiket pelanggan dengan tampilan profesional.
                </p>

            </div>

            <a href="/dashboard"
               class="bg-[#5b4638] text-white px-5 py-3 rounded-xl hover:bg-[#3f3027] transition">

                Kembali Dashboard

            </a>

        </div>

        <!-- CARD -->
        <div class="grid grid-cols-3 gap-5 mb-6">

            <div class="bg-white rounded-2xl shadow-md border p-5 hover:-translate-y-1 hover:shadow-xl transition">

                <p class="text-sm text-gray-500">
                    Total Voucher
                </p>

                <h3 class="text-4xl font-bold text-[#5b4638]">
                    3
                </h3>

                <p class="text-xs text-gray-400 mt-2">
                    Voucher tersedia
                </p>

            </div>

            <div class="bg-white rounded-2xl shadow-md border p-5 hover:-translate-y-1 hover:shadow-xl transition">

                <p class="text-sm text-gray-500">
                    Voucher Aktif
                </p>

                <h3 class="text-4xl font-bold text-green-600">
                    3
                </h3>

                <p class="text-xs text-green-500 mt-2">
                    Siap digunakan
                </p>

            </div>

            <div class="bg-white rounded-2xl shadow-md border p-5 hover:-translate-y-1 hover:shadow-xl transition">

                <p class="text-sm text-gray-500">
                    Paket Studio
                </p>

                <h3 class="text-4xl font-bold text-orange-500">
                    3
                </h3>

                <p class="text-xs text-orange-500 mt-2">
                    Paket tersedia
                </p>

            </div>

        </div>

        <!-- TITLE -->
        <div class="bg-white rounded-2xl shadow border p-6 mb-6">

            <div class="flex justify-between items-center">

                <div>

                    <h3 class="font-bold text-xl text-[#3f3027]">
                        Voucher Promo Paket Studio
                    </h3>

                    <p class="text-sm text-gray-500">
                        Gunakan voucher sesuai paket studio pelanggan.
                    </p>

                </div>

                <button onclick="openModal()"
                        class="bg-[#5b4638] text-white px-5 py-3 rounded-xl hover:bg-[#3f3027] hover:scale-105 transition">

                    + Tambah Voucher

                </button>

            </div>

        </div>

 <!-- VOUCHER -->
<div class="grid grid-cols-3 gap-5">

    @forelse ($vouchers as $voucher)

        <div class="bg-white rounded-2xl shadow-md border p-5 hover:-translate-y-2 hover:shadow-xl transition">

            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="font-bold text-lg text-[#3f3027]">
                        {{ $voucher->nama_voucher }}
                    </h3>

                    <p class="text-xs text-gray-500">
                        Kode: {{ $voucher->kode_voucher }}
                    </p>
                </div>

                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs font-semibold">
                    {{ $voucher->status }}
                </span>
            </div>

            <div class="bg-[#faf7f3] rounded-xl p-4 mb-4">
                <p class="text-sm text-gray-500">
                    {{ ucfirst($voucher->jenis_diskon) }}
                </p>

                <h2 class="text-3xl font-bold text-[#5b4638]">
                    @if ($voucher->jenis_diskon == 'persen')
                        {{ $voucher->nilai_diskon }}%
                    @else
                        Rp {{ number_format($voucher->nilai_diskon, 0, ',', '.') }}
                    @endif
                </h2>
            </div>

            <p class="text-sm text-gray-600 mb-4">
                {{ $voucher->keterangan ?? $voucher->paket }}
            </p>

            <div class="flex gap-2">

                <button onclick="openDetail(
                    '{{ $voucher->nama_voucher }}',
                    '{{ $voucher->kode_voucher }}',
                    '{{ $voucher->jenis_diskon == 'persen' ? $voucher->nilai_diskon . '%' : 'Rp ' . number_format($voucher->nilai_diskon, 0, ',', '.') }}',
                    '{{ $voucher->keterangan ?? '-' }}',
                    '{{ $voucher->paket }}'
                )"
                class="w-full bg-[#5b4638] text-white py-2 rounded-xl hover:bg-[#3f3027] transition">
                    Detail
                </button>

                <form action="{{ route('voucher.delete', $voucher->id) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus voucher ini?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="bg-red-500 text-white px-4 py-2 rounded-xl hover:bg-red-600 transition">
                        Delete
                    </button>

                </form>

            </div>

        </div>

    @empty

        <div class="col-span-3 bg-white rounded-2xl shadow border p-6 text-center text-gray-500">
            Belum ada voucher tersedia
        </div>

    @endforelse

</div>

<!-- DETAIL MODAL -->
<div id="detailModal"
     class="hidden fixed inset-0 bg-black/40 items-center justify-center z-50">

    <div class="bg-white rounded-2xl shadow-xl w-[430px] p-6">

        <div class="flex justify-between items-center mb-4">

            <h3 id="detailNama"
                class="text-xl font-bold text-[#3f3027]">
            </h3>

            <button onclick="closeDetail()"
                    class="text-gray-500 hover:text-red-500 text-2xl">

                ×

            </button>

        </div>

        <div class="bg-[#faf7f3] rounded-xl p-4 mb-4">

            <p class="text-xs text-gray-500">
                Kode Voucher
            </p>

            <h4 id="detailKode"
                class="font-bold text-[#5b4638]">
            </h4>

        </div>

        <div class="space-y-3 text-sm">

            <p>
                <b>Harga Paket:</b>
                <span id="detailHarga"></span>
            </p>

            <p>
                <b>Benefit:</b>
                <span id="detailBenefit"></span>
            </p>

            <p>
                <b>Berlaku:</b>
                <span id="detailBerlaku"></span>
            </p>

        </div>

        <button onclick="closeDetail()"
                class="w-full mt-5 bg-[#5b4638] text-white py-3 rounded-xl hover:bg-[#3f3027] transition">

            Tutup

        </button>

    </div>

</div>

<!-- ADD MODAL -->
<div id="voucherModal"
     class="hidden fixed inset-0 bg-black/40 items-center justify-center z-50">

    <div class="bg-white rounded-2xl shadow-xl w-[420px] p-6">

        <div class="flex justify-between items-center mb-4">

            <h3 class="text-xl font-bold text-[#3f3027]">
                Tambah Voucher
            </h3>

            <button onclick="closeModal()"
                    class="text-gray-500 hover:text-red-500 text-xl">
                ×
            </button>

        </div>

        <!-- FORM -->
        <form action="{{ route('voucher.store') }}"
              method="POST"
              class="space-y-4">

            @csrf

            <!-- NAMA -->
            <input type="text"
                   name="nama_voucher"
                   placeholder="Nama Voucher"
                   required
                   class="w-full border rounded-xl px-4 py-3">

            <!-- KODE -->
            <input type="text"
                   name="kode_voucher"
                   placeholder="Kode Voucher"
                   required
                   class="w-full border rounded-xl px-4 py-3">

            <!-- PAKET -->
            <select name="paket"
                    required
                    class="w-full border rounded-xl px-4 py-3">

                <option value="">
                    Pilih Paket
                </option>

                <option value="Paket 1 Express">
                    Paket 1 Express
                </option>

                <option value="Paket 2 Standar">
                    Paket 2 Standar
                </option>

                <option value="Paket 3 Premium">
                    Paket 3 Premium
                </option>

            </select>

            <!-- JENIS DISKON -->
            <select name="jenis_diskon"
                    required
                    class="w-full border rounded-xl px-4 py-3">

                <option value="">
                    Pilih Jenis Diskon
                </option>

                <option value="persen">
                    Persen
                </option>

                <option value="nominal">
                    Nominal
                </option>

                <option value="cashback">
                    Cashback
                </option>

            </select>

            <!-- NILAI -->
            <input type="number"
                   name="nilai_diskon"
                   placeholder="Nilai Diskon"
                   required
                   class="w-full border rounded-xl px-4 py-3">

            <!-- KETERANGAN -->
            <textarea name="keterangan"
                      placeholder="Keterangan Voucher"
                      class="w-full border rounded-xl px-4 py-3"></textarea>

            <!-- TANGGAL -->
            <div class="grid grid-cols-2 gap-3">

                <input type="date"
                       name="tanggal_mulai"
                       class="w-full border rounded-xl px-4 py-3">

                <input type="date"
                       name="tanggal_berakhir"
                       class="w-full border rounded-xl px-4 py-3">

            </div>

            <!-- BUTTON -->
            <button type="submit"
                    class="w-full bg-[#5b4638] text-white py-3 rounded-xl hover:bg-[#3f3027] transition">

                Simpan Voucher

            </button>

        </form>

    </div>

</div>

<script>

    function openModal() {

        document.getElementById('voucherModal')
            .classList.remove('hidden');

        document.getElementById('voucherModal')
            .classList.add('flex');
    }

    function closeModal() {

        document.getElementById('voucherModal')
            .classList.add('hidden');

        document.getElementById('voucherModal')
            .classList.remove('flex');
    }

    function openDetail(nama, kode, harga, benefit, berlaku) {

        document.getElementById('detailNama').innerText = nama;
        document.getElementById('detailKode').innerText = kode;
        document.getElementById('detailHarga').innerText = harga;
        document.getElementById('detailBenefit').innerText = benefit;
        document.getElementById('detailBerlaku').innerText = berlaku;

        document.getElementById('detailModal')
            .classList.remove('hidden');

        document.getElementById('detailModal')
            .classList.add('flex');
    }

    function closeDetail() {

        document.getElementById('detailModal')
            .classList.add('hidden');

        document.getElementById('detailModal')
            .classList.remove('flex');
    }

</script>

</body>
</html>