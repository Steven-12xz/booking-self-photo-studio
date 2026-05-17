<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Studio</title>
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
            <a href="{{ route('dashboard') }}" class="flex gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb]">🏠 Dashboard</a>
            <a href="{{ route('kelola.studio') }}" class="flex gap-3 px-4 py-2.5 rounded-2xl bg-[#5b4638] text-white">🏢 Kelola Studio</a>
            <a href="{{ route('pembayaran.qris') }}" class="flex gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb]">📱 Pembayaran QRIS</a>
            <a href="{{ route('pembayaran.cash') }}" class="flex gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb]">💵 Pembayaran Cash</a>
            <a href="{{ route('softfile') }}" class="flex gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb]">▣ Softfile QR / WhatsApp</a>
            <a href="{{ route('voucher') }}" class="flex gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb]">🎟️ Voucher / Tiket</a>
            <a href="{{ route('laporan') }}" class="flex gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb]">▥ Laporan Transaksi</a>
        </nav>
    </aside>

    <main class="flex-1 px-10 py-8">

        <div class="flex justify-between items-start mb-8">
            <div>
                <h1 class="text-3xl font-bold text-[#3f3027]">Kelola Studio</h1>
                <p class="text-sm text-gray-600">Atur informasi studio, fasilitas, jam operasional, dan status perangkat.</p>
            </div>

            <a href="{{ route('dashboard') }}" class="bg-[#5b4638] text-white px-5 py-3 rounded-xl hover:bg-[#3f3027] transition">
                Kembali Dashboard
            </a>
        </div>

        @if(session('success'))
            <div class="mb-5 bg-green-100 text-green-700 px-4 py-3 rounded-xl border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-4 gap-5 mb-6">
            <div class="bg-white rounded-2xl shadow border p-5">
                <p class="text-sm text-gray-500">Studio Aktif</p>
                <h2 id="studioAktifText"
    class="text-4xl font-bold text-[#5b4638]">
    3
</h2>
            </div>

            <div class="bg-white rounded-2xl shadow border p-5">
                <p class="text-sm text-gray-500">Perangkat Aktif</p>
                <h2 id="perangkatText" class="text-4xl font-bold text-green-600">8</h2>
                <p id="perangkatDesc" class="text-xs text-gray-500 mt-2">Semua perangkat siap digunakan</p>
            </div>

            <div class="bg-white rounded-2xl shadow border p-5">
                <p class="text-sm text-gray-500">Booking Hari Ini</p>
                <h2 id="bookingText" class="text-4xl font-bold text-orange-500">{{ $bookingHariIni ?? 0 }}</h2>
                <p id="bookingDesc" class="text-xs text-gray-500 mt-2">Terjadwal hari ini</p>
            </div>

            <div class="bg-white rounded-2xl shadow border p-5">
                <p class="text-sm text-gray-500">Status</p>
                <h2 id="statusText" class="text-2xl font-bold text-green-600 mt-2">Online</h2>
                <p class="text-xs text-gray-500 mt-2"></p>
            </div>
        </div>

        <div class="grid grid-cols-[1fr_360px] gap-6">

            <section class="space-y-6">

                <div class="bg-white rounded-3xl shadow border p-7">
                    <h2 class="text-xl font-bold text-[#3f3027] mb-1">Informasi Studio</h2>
                    <p class="text-sm text-gray-500 mb-5">Ubah informasi utama studio.</p>

<form action="{{ route('kelola.studio.simpan') }}" method="POST" class="grid grid-cols-2 gap-4">
    @csrf

    <div>
        <label class="text-sm text-gray-600">
            Nama Studio
        </label>

        <input type="text"
               name="nama_studio"
               value="{{ $studio['nama_studio'] }}"
               class="w-full mt-2 border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#5b4638]">
    </div>

    <div>
        <label class="text-sm text-gray-600">
            Status Studio
        </label>

        <select name="status_studio"
                id="statusStudio"
                class="w-full mt-2 border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#5b4638]">

            <option value="Aktif"
                {{ $studio['status_studio'] == 'Aktif' ? 'selected' : '' }}>
                Aktif
            </option>

            <option value="Maintenance"
                {{ $studio['status_studio'] == 'Maintenance' ? 'selected' : '' }}>
                Maintenance
            </option>

            <option value="Tutup"
                {{ $studio['status_studio'] == 'Tutup' ? 'selected' : '' }}>
                Tutup
            </option>

        </select>
    </div>

    <div>
        <label class="text-sm text-gray-600">
            Jam Buka
        </label>

        <input type="time"
               name="jam_buka"
               value="{{ $studio['jam_buka'] }}"
               class="w-full mt-2 border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#5b4638]">
    </div>

    <div>
        <label class="text-sm text-gray-600">
            Jam Tutup
        </label>

        <input type="time"
               name="jam_tutup"
               value="{{ $studio['jam_tutup'] }}"
               class="w-full mt-2 border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#5b4638]">
    </div>

    <div class="col-span-2">
        <label class="text-sm text-gray-600">
            Alamat Studio
        </label>

        <textarea name="alamat_studio"
                  class="w-full mt-2 border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#5b4638]">{{ $studio['alamat_studio'] }}</textarea>
    </div>

    <div class="col-span-2">
        <button type="submit"
                class="bg-[#5b4638] text-white px-6 py-3 rounded-xl hover:bg-[#3f3027] transition cursor-pointer">
            Simpan Perubahan
        </button>
    </div>
</form>
                </div>

                <div id="perangkatStudio" class="bg-white rounded-3xl shadow border p-7">
                    <h2 class="text-xl font-bold text-[#3f3027] mb-5">Perangkat Studio</h2>

                    <div class="space-y-3">

                        <div class="flex justify-between items-center border rounded-2xl p-4 hover:bg-[#faf7f3] transition">
                            <div>
                                <b>📷 Kamera Utama</b>
                                <p class="text-sm text-gray-500">Canon Mirrorless</p>
                                <p id="kameraDesc" class="text-xs text-gray-400 mt-1">Siap digunakan untuk sesi foto.</p>
                            </div>

                            <span id="kameraStatus"
                                  class="bg-green-100 text-green-600 px-4 py-1 rounded-full text-xs font-semibold">
                                Aktif
                            </span>
                        </div>

                        <div class="flex justify-between items-center border rounded-2xl p-4 hover:bg-[#faf7f3] transition">
                            <div>
                                <b>💡 Lighting Studio</b>
                                <p class="text-sm text-gray-500">Softbox + LED Panel</p>
                                <p id="lightingDesc" class="text-xs text-gray-400 mt-1">Pencahayaan studio normal.</p>
                            </div>

                            <span id="lightingStatus"
                                  class="bg-green-100 text-green-600 px-4 py-1 rounded-full text-xs font-semibold">
                                Aktif
                            </span>
                        </div>

                        <div class="flex justify-between items-center border rounded-2xl p-4 hover:bg-[#faf7f3] transition">
                            <div>
                                <b>🖨️ Printer Foto</b>
                                <p class="text-sm text-gray-500">Cetak strip foto</p>
                                <p id="printerDesc" class="text-xs text-gray-400 mt-1">Kertas printer menipis, perlu refill sebelum cetak banyak.</p>
                            </div>

                            <div class="flex items-center gap-3">

                                <select id="printerSelect"
                                        onchange="ubahStatusPrinter(this.value)"
                                        class="border rounded-xl px-3 py-2 text-sm focus:outline-none">
                                    <option value="Aktif">Aktif</option>
                                    <option value="Perlu Refill" selected>Perlu Refill</option>
                                    <option value="Maintenance">Maintenance</option>
                                    <option value="Offline">Offline</option>
                                </select>

                                <span id="printerStatus"
                                      class="bg-orange-100 text-orange-600 px-4 py-1 rounded-full text-xs font-semibold">
                                    Perlu Refill
                                </span>

                            </div>
                        </div>

                    </div>
                </div>

            </section>

            <aside class="space-y-6">
                <div class="bg-white rounded-3xl shadow border p-5">
                    <img src="{{ asset('assets/images/Rectangle 90.jpg') }}"
                         class="w-full h-52 object-cover rounded-2xl mb-5">

                    <h3 class="font-bold text-xl text-[#3f3027]">Little Frame Studio</h3>
                    <p class="text-sm text-gray-500 mt-2">
                        Ruang studio modern untuk pengalaman foto yang nyaman dan profesional.
                    </p>

                    <button type="button" onclick="openModal()"
                            class="w-full mt-5 bg-[#5b4638] text-white py-3 rounded-xl hover:bg-[#3f3027] transition cursor-pointer">
                        Lihat Detail Studio
                    </button>
                </div>

                <div class="bg-[#ffe7bd] rounded-3xl p-6 shadow">
                    <h3 class="font-bold text-lg text-[#3f3027]">Quick Action</h3>

                    <div class="grid grid-cols-2 gap-3 mt-4">
                        <button type="button" onclick="maintenanceStudio()"
                                class="bg-white rounded-xl p-4 hover:scale-105 transition text-sm cursor-pointer">
                            🔧 Maintenance
                        </button>

                        <button type="button" onclick="bukaStudio()"
                                class="bg-white rounded-xl p-4 hover:scale-105 transition text-sm cursor-pointer">
                            ✅ Buka Studio
                        </button>

                        <button type="button"
                                onclick="window.location.href='{{ route('laporan') }}'"
                                class="bg-white rounded-xl p-4 hover:scale-105 transition text-sm cursor-pointer">
                            📅 Cek Jadwal
                        </button>

                        <button type="button"
                                onclick="document.getElementById('perangkatStudio').scrollIntoView({ behavior: 'smooth' })"
                                class="bg-white rounded-xl p-4 hover:scale-105 transition text-sm cursor-pointer">
                            📷 Cek Alat
                        </button>
                    </div>
                </div>
            </aside>

        </div>

    </main>

</div>

<div id="studioModal" class="hidden fixed inset-0 bg-black/50 items-center justify-center z-50">
    <div class="bg-white w-[480px] rounded-3xl p-7 shadow-2xl">
        <h2 class="text-2xl font-bold text-[#3f3027] mb-3">Detail Studio</h2>

        <p class="text-sm text-gray-600 mb-5">
            Little Frame Studio menyediakan self photo studio dengan sistem booking,
            pembayaran QRIS/Cash, pengiriman softfile otomatis, dan laporan transaksi.
        </p>

        <button type="button" onclick="closeModal()"
                class="w-full bg-[#5b4638] text-white py-3 rounded-xl hover:bg-[#3f3027] transition cursor-pointer">
            Tutup
        </button>
    </div>
</div>

<div id="toast"
     class="hidden fixed top-6 right-6 bg-[#5b4638] text-white px-5 py-3 rounded-xl shadow-lg text-sm z-50">
</div>

<script>
    function showToast(message) {
        const toast = document.getElementById('toast');

        toast.innerText = message;
        toast.classList.remove('hidden');

        setTimeout(function () {
            toast.classList.add('hidden');
        }, 2000);
    }

    function openModal() {
        const modal = document.getElementById('studioModal');

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        const modal = document.getElementById('studioModal');

        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function setBadge(element, text, colorClass) {
        element.innerText = text;
        element.className = colorClass + ' px-4 py-1 rounded-full text-xs font-semibold';
    }

    function ubahStatusPrinter(status) {

        const printerStatus = document.getElementById('printerStatus');
        const printerDesc = document.getElementById('printerDesc');
        const printerSelect = document.getElementById('printerSelect');

        if (status === 'Aktif') {

            setBadge(printerStatus, 'Aktif', 'bg-green-100 text-green-600');

            printerDesc.innerText = 'Printer siap digunakan untuk cetak foto.';

        } else if (status === 'Perlu Refill') {

            setBadge(printerStatus, 'Perlu Refill', 'bg-orange-100 text-orange-600');

            printerDesc.innerText = 'Kertas printer menipis, perlu refill sebelum cetak banyak.';

        } else if (status === 'Maintenance') {

            setBadge(printerStatus, 'Maintenance', 'bg-red-100 text-red-600');

            printerDesc.innerText = 'Printer sedang maintenance.';

        } else {

            setBadge(printerStatus, 'Offline', 'bg-gray-100 text-gray-600');

            printerDesc.innerText = 'Printer sedang offline.';
        }
    }

    // UPDATE STATUS SEMUA CARD
    function updateStatus(status) {

        const statusText = document.getElementById('statusText');
        const studioAktifText = document.getElementById('studioAktifText');
        const perangkatText = document.getElementById('perangkatText');
        const perangkatDesc = document.getElementById('perangkatDesc');
        const bookingText = document.getElementById('bookingText');
        const bookingDesc = document.getElementById('bookingDesc');

        const kameraStatus = document.getElementById('kameraStatus');
        const lightingStatus = document.getElementById('lightingStatus');
        const printerStatus = document.getElementById('printerStatus');

        const kameraDesc = document.getElementById('kameraDesc');
        const lightingDesc = document.getElementById('lightingDesc');
        const printerDesc = document.getElementById('printerDesc');
        const printerSelect = document.getElementById('printerSelect');

        if (status === 'Aktif') {

            statusText.innerText = 'Online';
            statusText.className = 'text-2xl font-bold text-green-600 mt-2';

            studioAktifText.innerText = '3';

            perangkatText.innerText = '8';
            perangkatText.className = 'text-4xl font-bold text-green-600';
            perangkatDesc.innerText = 'Semua perangkat siap digunakan';

            bookingText.innerText = {{ $bookingHariIni ?? 0 }};
            bookingText.className = 'text-4xl font-bold text-orange-500';
            bookingDesc.innerText = 'Terjadwal hari ini';

            setBadge(kameraStatus, 'Aktif', 'bg-green-100 text-green-600');
            setBadge(lightingStatus, 'Aktif', 'bg-green-100 text-green-600');
            setBadge(printerStatus, 'Perlu Refill', 'bg-orange-100 text-orange-600');
            printerSelect.value = 'Perlu Refill';

            kameraDesc.innerText = 'Siap digunakan untuk sesi foto.';
            lightingDesc.innerText = 'Pencahayaan studio normal.';
            printerDesc.innerText = 'Kertas printer menipis, perlu refill sebelum cetak banyak.';

        } else if (status === 'Maintenance') {

            statusText.innerText = 'Maintenance';
            statusText.className = 'text-2xl font-bold text-orange-500 mt-2';

            studioAktifText.innerText = '0';

            perangkatText.innerText = '5';
            perangkatText.className = 'text-4xl font-bold text-orange-500';
            perangkatDesc.innerText = '3 perangkat sedang maintenance';

            bookingText.innerText = '3';
            bookingText.className = 'text-4xl font-bold text-orange-500';
            bookingDesc.innerText = 'Booking dibatasi sementara';

            setBadge(kameraStatus, 'Maintenance', 'bg-orange-100 text-orange-600');
            setBadge(lightingStatus, 'Aktif', 'bg-green-100 text-green-600');
            setBadge(printerStatus, 'Maintenance', 'bg-orange-100 text-orange-600');
            printerSelect.value = 'Maintenance';

            kameraDesc.innerText = 'Sedang pengecekan kualitas kamera.';
            lightingDesc.innerText = 'Lighting tetap bisa digunakan.';
            printerDesc.innerText = 'Printer sedang dilakukan perawatan.';

        } else {

            statusText.innerText = 'Offline';
            statusText.className = 'text-2xl font-bold text-red-600 mt-2';

            studioAktifText.innerText = '0';

            perangkatText.innerText = '0';
            perangkatText.className = 'text-4xl font-bold text-red-600';
            perangkatDesc.innerText = 'Perangkat tidak digunakan';

            bookingText.innerText = '0';
            bookingText.className = 'text-4xl font-bold text-red-600';
            bookingDesc.innerText = 'Studio sedang tutup';

            setBadge(kameraStatus, 'Offline', 'bg-gray-100 text-gray-600');
            setBadge(lightingStatus, 'Offline', 'bg-gray-100 text-gray-600');
            setBadge(printerStatus, 'Offline', 'bg-gray-100 text-gray-600');
            printerSelect.value = 'Offline';

            kameraDesc.innerText = 'Perangkat tidak aktif karena studio tutup.';
            lightingDesc.innerText = 'Perangkat tidak aktif karena studio tutup.';
            printerDesc.innerText = 'Perangkat tidak aktif karena studio tutup.';
        }
    }

    // SAAT STATUS DIGANTI
    document.getElementById('statusStudio')
        .addEventListener('change', function () {

            updateStatus(this.value);

        });

    // QUICK ACTION
    function maintenanceStudio() {

        document.getElementById('statusStudio').value = 'Maintenance';

        updateStatus('Maintenance');

        showToast('Mode maintenance aktif');
    }

    function bukaStudio() {

        document.getElementById('statusStudio').value = 'Aktif';

        updateStatus('Aktif');

        showToast('Studio berhasil dibuka');
    }

    // LOAD PERTAMA
    window.onload = function () {

        updateStatus(
            document.getElementById('statusStudio').value
        );

    }
</script>
</body>
</html>
