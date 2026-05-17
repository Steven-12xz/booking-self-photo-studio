<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Little Frame</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#faf7f3] overflow-x-hidden">

<div class="min-h-screen flex bg-[#faf7f3]">

    <!-- SIDEBAR -->
    <aside class="w-[255px] bg-[#eadfd3] min-h-screen p-6 flex-shrink-0">
        <div class="flex items-center gap-3 mb-8">
            <img src="{{ asset('assets/images/logo.jpg') }}" class="w-14 h-14 object-contain">
            <div>
                <h1 class="font-bold text-[#4b382e] text-lg">Little Frame</h1>
                <p class="text-xs text-[#4b382e]">Self Photo Studio</p>
            </div>
        </div>

        <nav class="space-y-2 text-sm text-[#4b382e]">
            @foreach ([
                ['🏠','Dashboard'],
                ['▣','Booking Studio'],
                ['◆','Paket & Harga'],
                ['🎟','Voucher / Ticket'],
                ['▤','Pembayaran'],
                ['▣','Transaksi'],
                ['▥','Laporan'],
                ['▣','Galeri Foto'],
                ['⚙','Pengaturan'],
                ['▧','Perangkat Studio'],
            ] as $i => $menu)
                <a href="#"
                   class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl transition
                   {{ $i == 0 ? 'bg-[#5b4638] text-white' : 'hover:bg-[#dacabb]' }}">
                    <span class="w-5 text-center">{{ $menu[0] }}</span>
                    <span>{{ $menu[1] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="mt-6 bg-[#f8ead8] rounded-2xl p-4 shadow">
            <img src="{{ asset('assets/images/Rectangle 90.jpg') }}"
                 class="w-full h-32 object-cover rounded-xl mb-4">

            <h3 class="font-bold text-sm text-[#4b382e]">
                Tingkatkan pengalaman fotografi menjadi lebih berkesan
            </h3>

            <p class="text-xs mt-3 text-[#4b382e]">
                Little Frame Studio siap mendukung perkembangan bisnis studio Anda ✨
            </p>
<a href="{{ route('kelola.studio') }}"
   class="interactive-btn mt-4 block w-full text-center bg-[#5b4638] hover:bg-[#3f3027] text-white text-xs py-3 rounded-xl transition">
    Kelola Studio
</a>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="flex-1 px-8 py-7">

        <!-- HEADER -->
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-2xl font-bold text-black">Selamat datang, Admin!</h2>
                <p class="text-sm text-gray-700">Kelola studio foto kamu dengan mudah dan praktis.</p>
            </div>

            <div class="flex items-center gap-4 relative">
               <a href="{{ route('notifikasi') }}"
   class="interactive-btn text-xl">
    🔔
</a>
                <button onclick="toggleProfileMenu()"
                        class="profile-button interactive-btn bg-gray-300 rounded-xl px-5 py-3 flex items-center gap-3">
                    <img src="{{ asset('assets/images/user.jpg') }}" class="w-6 h-6 object-contain">

                    <div class="text-left">
                        <p class="font-bold text-sm leading-tight">Hallo, Admin</p>
                        <p class="text-xs">Owner</p>
                    </div>
                </button>

                <div id="profileMenu"
                     class="hidden absolute right-0 top-16 bg-white w-44 rounded-xl shadow-lg border z-50 overflow-hidden">

                    <a href="{{ route('profile.edit') }}"
                       class="block w-full text-left px-4 py-3 text-sm hover:bg-gray-100 transition">
                        👤 Profil
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                                class="block w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition">
                            🚪 Logout
                        </button>
                    </form>

                </div>
            </div>
        </div>

        <div class="grid grid-cols-[1fr_320px] gap-6">

            <!-- LEFT -->
            <section>

                <!-- STATS -->
                <div class="grid grid-cols-4 gap-4 mb-6">
                    @foreach ([
                        ['Group.jpg','Booking Hari Ini',$bookingHariIni ?? 0,'Booking','Realtime hari ini','green'],
                        ['grup.jpg','Pendapatan Hari Ini','Rp ' . number_format($pendapatanHariIni ?? 0,0,',','.'),'','Realtime hari ini','pink'],
                        ['transaction.jpg','Transaksi',$totalTransaksi ?? 0,'Transaksi','Data transaksi terbaru','purple'],
                        ['user.jpg','Studio Aktif','3','Studio','Semua berjalan baik','orange'],
                    ] as $index => $card)

                        <button onclick="showToast('{{ $card[1] }}: {{ $card[2] }}')"
                                class="bg-[#fdfdfd] rounded-[24px] border border-gray-300 shadow-md h-[160px] px-5 py-5 flex flex-col justify-between text-left
                                hover:border-[#2196f3]
                                hover:border-[3px]
                                hover:-translate-y-1
                                hover:shadow-xl
                                hover:bg-blue-50/30
                                transition-all duration-300 cursor-pointer hover:scale-[1.02]">

                            <div class="flex items-start gap-4">
                                <div class="w-[54px] h-[54px] rounded-full flex items-center justify-center overflow-hidden flex-shrink-0
                                    {{
                                        $card[5] == 'green' ? 'bg-green-100' :
                                        ($card[5] == 'pink' ? 'bg-pink-100' :
                                        ($card[5] == 'purple' ? 'bg-purple-100' :
                                        'bg-orange-100'))
                                    }}">
                                    <img src="{{ asset('assets/images/' . $card[0]) }}"
                                         class="w-8 h-8 object-contain">
                                </div>

                                <div class="flex-1 min-w-0">
                                    <p class="text-[13px] text-gray-600 leading-4">
                                        {{ $card[1] }}
                                    </p>

                                    <h3 class="font-bold mt-1 text-black leading-5 break-words
                                        {{ $card[1] == 'Pendapatan Hari Ini' ? 'text-[12px]' : 'text-[20px]' }}">
                                        {{ $card[2] }}
                                    </h3>

                                    <p class="text-[14px] leading-5 text-black">
                                        {{ $card[3] }}
                                    </p>
                                </div>
                            </div>

                            <p class="text-[12px] text-center text-green-500">
                                {{ $card[4] }}
                            </p>
                        </button>

                    @endforeach
                </div>

                <!-- TITLE PAKET -->
                <div class="flex items-center gap-3 mb-3">
                    <div class="bg-gray-200 w-11 h-11 rounded-full flex items-center justify-center">
                        <img src="{{ asset('assets/images/camera.jpg') }}" class="w-7 h-7 object-contain">
                    </div>

                    <div>
                        <h3 class="font-bold">Pilih Paket Studio</h3>
                        <p class="text-xs">Pilih paket yang sesuai kebutuhanmu</p>
                    </div>
                </div>

                <!-- PAKET -->
                <div class="grid grid-cols-3 gap-4 mb-5">
                    @foreach ([
                        ['Paket 1', 'Express', 'Rp 15.000', ['Durasi 10 Menit', '1-2 Orang', '1 Background', 'Softfile (QR/WA)']],
                        ['Paket 2', 'Standar', 'Rp 25.000', ['Durasi 15 Menit', '1-4 Orang', '2 Background', 'Softfile (QR/WA)', 'Cetak 1 strip']],
                        ['Paket 3', 'Premium', 'Rp 35.000', ['Durasi 20 Menit', '1-6 Orang', '3 Background', 'Softfile (QR/WA)', 'Cetak 2 strip']],
                    ] as $paket)
                        <div class="bg-[#fde8c8] border border-[#5b4638] rounded-xl p-4 h-[230px] flex flex-col justify-between hover:shadow-lg transition">

                            <div class="flex gap-3">
                                <img src="{{ asset('assets/images/strip.png') }}"
                                     class="w-[65px] h-[115px] object-contain flex-shrink-0"
                                     alt="Strip">

                                <div class="flex-1">
                                    <h4 class="font-bold text-[15px] leading-4">
                                        {{ $paket[0] }}<br>{{ $paket[1] }}
                                    </h4>

                                    <ul class="text-[13px] mt-2 leading-[17px]">
                                        @foreach ($paket[3] as $item)
                                            <li>
                                                <span class="text-green-600">✓</span> {{ $item }}
                                            </li>
                                        @endforeach
                                    </ul>

                                    <h3 class="font-bold text-lg mt-1">
                                        {{ $paket[2] }}
                                    </h3>
                                </div>
                            </div>

                           <a href="/pembayaran/qris"
   class="interactive-btn block text-center bg-[#5b4638] hover:bg-[#3f3027] text-white text-xs py-2 rounded-full w-full transition">

    Booking Paket

</a>
                        </div>
                    @endforeach
                </div>

                <hr class="mb-4">

                <!-- TABLE -->
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <img src="{{ asset('assets/images/transaction.jpg') }}" class="w-8 h-8 object-contain">

                        <div>
                            <h3 class="font-bold">Transaksi Terbaru</h3>
                            <p class="text-xs">Daftar Transaksi Terbaru Studio</p>
                        </div>
                    </div>

                    <table class="w-full text-xs border bg-white">
                        <thead>
                            <tr>
                                <th class="border p-2">Waktu</th>
                                <th class="border p-2">ID Transaksi</th>
                                <th class="border p-2">Paket</th>
                                <th class="border p-2">Metode</th>
                                <th class="border p-2">Jumlah</th>
                                <th class="border p-2">Status</th>
                                <th class="border p-2">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                       @forelse ($transaksiTerbaru as $trx)
    <tr class="hover:bg-[#fff3df] transition">
        <td class="border p-2">
            {{ $trx->created_at ? $trx->created_at->format('d M Y, H:i') : $trx->tanggal }}
        </td>

        <td class="border p-2">
            TRX{{ str_pad($trx->id, 6, '0', STR_PAD_LEFT) }}
        </td>

        <td class="border p-2">
            {{ $trx->paket ?? '-' }}
        </td>

        <td class="border p-2">
            {{ $trx->metode ?? $trx->metode_pembayaran }}
        </td>

        <td class="border p-2">
            Rp {{ number_format($trx->jumlah ?? $trx->total_bayar, 0, ',', '.') }}
        </td>

        <td class="border p-2 text-center">
            <span class="bg-green-100 text-green-500 px-4 py-1 rounded-full">
                {{ $trx->status }}
            </span>
        </td>

        <td class="border p-2 text-center">
            <button onclick="detailTransaksi(
                    'TRX{{ str_pad($trx->id, 6, '0', STR_PAD_LEFT) }}',
                    '{{ $trx->paket ?? '-' }}',
                    '{{ $trx->metode ?? $trx->metode_pembayaran }}',
                    'Rp {{ number_format($trx->jumlah ?? $trx->total_bayar, 0, ',', '.') }}'
                )"
                class="text-blue-600 hover:text-blue-800 transition">
                👁
            </button>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="border p-4 text-center text-gray-500">
            Belum ada transaksi.
        </td>
    </tr>
@endforelse
                        </tbody>
                    </table>
                </div>

            </section>

<!-- RIGHT -->
<aside class="space-y-5">

    <div onclick="showToast('Selfbooth Studio dibuka')"
         class="interactive-btn h-[175px] rounded-2xl overflow-hidden bg-white cursor-pointer hover:shadow-lg hover:scale-[1.01] transition duration-200">
        <img src="{{ asset('assets/images/selfbooth.jpg') }}"
             class="w-full h-full object-contain">
    </div>

<!-- PEMBAYARAN -->
<div class="bg-[#ffe7bd] rounded-xl p-6">
    <h3 class="font-bold text-lg">Pembayar Mudah</h3>
    <p class="text-sm mb-5">Pilih metode pembayaran favoritmu</p>

    <a href="/pembayaran/qris"
       class="interactive-btn w-full flex gap-4 items-center mb-3 text-left hover:bg-white/60 rounded-xl p-3 transition duration-200 cursor-pointer">

        <img src="{{ asset('assets/images/qris.jpg') }}"
             class="w-12 h-12 object-contain bg-white rounded-md p-1">

        <div class="text-sm">
            <b>Scan Qris,</b>
            <p>Pembayaran Otomatis terverifikasi</p>
        </div>
    </a>

    <a href="/pembayaran/cash"
       class="interactive-btn w-full flex gap-4 items-center text-left hover:bg-white/60 rounded-xl p-3 transition duration-200 cursor-pointer">

        <img src="{{ asset('assets/images/Rectangle 74.jpg') }}"
             class="w-12 h-12 object-contain bg-white rounded-md p-1">

        <div class="text-sm">
            <b>Cash</b>
            <p>Bayar tunai di Studio</p>
        </div>
    </a>
</div>

<!-- FITUR -->
<div class="bg-gray-100 rounded-xl p-5">

    <a href="/voucher"
       class="interactive-btn w-full flex gap-4 items-center text-left hover:bg-white rounded-xl p-3 transition duration-200 cursor-pointer">

        <img src="{{ asset('assets/images/voucher.jpg') }}"
             class="w-12 h-12 object-contain bg-white rounded-md p-1">

        <div>
            <b>Voucher / Tiket</b>
            <p class="text-sm">Buat & kelola voucher studio</p>
        </div>
    </a>

    <hr class="my-2 border-gray-300">

    <a href="/softfile"
       class="interactive-btn w-full flex gap-4 items-center text-left hover:bg-white rounded-xl p-3 transition duration-200 cursor-pointer">

        <img src="{{ asset('assets/images/wordpressvideo.jpg') }}"
             class="w-12 h-12 object-contain bg-white rounded-md p-1">

        <div>
            <b>Softfile QR / WhatsApp</b>
            <p class="text-sm">Kirim otomatis ke QR atau WA</p>
        </div>
    </a>

    <hr class="my-2 border-gray-300">

    <a href="/laporan"
       class="interactive-btn w-full flex gap-4 items-center text-left hover:bg-white rounded-xl p-3 transition duration-200 cursor-pointer">

        <img src="{{ asset('assets/images/report.jpg') }}"
             class="w-12 h-12 object-contain bg-white rounded-md p-1">

        <div>
            <b>Laporan Transaksi</b>
            <p class="text-sm">Pantau semua transaksi studio</p>
        </div>
    </a>

</div>

<!-- BANTUAN -->
<div class="bg-[#ffe7bd] rounded-xl p-6">
    <h3 class="font-bold text-lg">Butuh Bantuan ?</h3>

    <p class="text-sm mb-5">
        Konsultasi atau Bantuan<br>
        Seputar SelfBooth
    </p>

    <a href="https://wa.me/628123456789"
       target="_blank"
       class="interactive-btn inline-flex bg-white px-5 py-3 text-sm font-bold items-center gap-2 hover:bg-gray-100 rounded-xl transition duration-200 cursor-pointer">

        <img src="{{ asset('assets/images/wa.jpg') }}"
             class="w-5 h-5 object-contain">

        Hubungi Kami
    </a>
</div>

<!-- NOTIFICATION PAGE -->
<div id="notificationPage"
     class="hidden fixed inset-0 bg-[#faf7f3] z-50 p-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold">Notifikasi</h2>
            <p class="text-sm text-gray-600">Daftar notifikasi studio terbaru</p>
        </div>

        <button onclick="closeNotificationPage()"
                class="bg-[#5b4638] text-white px-5 py-2 rounded-xl">
            Kembali
        </button>
    </div>

    <div class="bg-white rounded-2xl shadow border p-6 space-y-4">
        <div class="border-b pb-3">
            <b>Booking baru masuk</b>
            <p class="text-sm text-gray-600">Paket Standar berhasil dipesan oleh pelanggan.</p>
        </div>

        <div class="border-b pb-3">
            <b>Pembayaran QRIS berhasil</b>
            <p class="text-sm text-gray-600">Transaksi TRX2505241430 sudah terverifikasi.</p>
        </div>

        <div>
            <b>Laporan hari ini tersedia</b>
            <p class="text-sm text-gray-600">Pendapatan hari ini sudah diperbarui.</p>
        </div>
    </div>
</div>

<!-- MODAL DETAIL -->
<div id="detailModal" class="hidden fixed inset-0 bg-black/40 z-50 items-center justify-center">
    <div class="bg-white rounded-2xl w-[420px] p-6 shadow-xl">
        <h3 class="text-xl font-bold mb-4 text-[#4b382e]">Detail Transaksi</h3>

        <div class="space-y-3 text-sm">
            <p><b>ID Transaksi:</b> <span id="modalId"></span></p>
            <p><b>Paket:</b> <span id="modalPaket"></span></p>
            <p><b>Metode:</b> <span id="modalMetode"></span></p>
            <p><b>Jumlah:</b> <span id="modalJumlah"></span></p>
            <p><b>Status:</b> <span class="text-green-600 font-bold">Berhasil</span></p>
        </div>

        <button onclick="closeDetailModal()"
                class="mt-6 w-full bg-[#5b4638] text-white py-2 rounded-xl hover:bg-[#3f3027] transition">
            Tutup
        </button>
    </div>
</div>

<!-- TOAST -->
<div id="toast"
     class="hidden fixed top-6 right-6 bg-[#5b4638] text-white px-5 py-3 rounded-xl shadow-lg text-sm z-50">
</div>

<script>
    const menus = document.querySelectorAll('.menu-link');

    menus.forEach(menu => {
        menu.addEventListener('click', function(e) {
            e.preventDefault();

            menus.forEach(item => {
                item.classList.remove('bg-[#5b4638]', 'text-white');
                item.classList.add('hover:bg-[#dacabb]');
            });

            this.classList.add('bg-[#5b4638]', 'text-white');
            this.classList.remove('hover:bg-[#dacabb]');

            showToast(this.innerText.trim() + ' dibuka');
        });
    });

    function toggleProfileMenu() {
        document.getElementById('profileMenu').classList.toggle('hidden');
    }

    function openNotificationPage() {
        document.getElementById('notificationPage').classList.remove('hidden');
    }

    function closeNotificationPage() {
        document.getElementById('notificationPage').classList.add('hidden');
    }

    function showToast(message) {
        const toast = document.getElementById('toast');
        toast.innerText = message;
        toast.classList.remove('hidden');

        setTimeout(() => {
            toast.classList.add('hidden');
        }, 1800);
    }

    function bookingPaket(paket, harga) {
        showToast('Paket dipilih: ' + paket + ' - ' + harga);
    }

    function detailTransaksi(id, paket, metode, jumlah) {
        document.getElementById('modalId').innerText = id;
        document.getElementById('modalPaket').innerText = paket;
        document.getElementById('modalMetode').innerText = metode;
        document.getElementById('modalJumlah').innerText = jumlah;

        const modal = document.getElementById('detailModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDetailModal() {
        const modal = document.getElementById('detailModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('click', function(e) {
        const profileMenu = document.getElementById('profileMenu');
        const isProfileArea = e.target.closest('#profileMenu') || e.target.closest('.profile-button');

        if (!isProfileArea && profileMenu) {
            profileMenu.classList.add('hidden');
        }
    });

    document.querySelectorAll('.interactive-btn, .menu-link').forEach(btn => {
        btn.classList.add('transition', 'duration-200', 'cursor-pointer');

        btn.addEventListener('mousedown', () => {
            btn.style.transform = 'scale(0.97)';
        });

        btn.addEventListener('mouseup', () => {
            btn.style.transform = 'scale(1)';
        });

        btn.addEventListener('mouseleave', () => {
            btn.style.transform = 'scale(1)';
        });
    });
</script>

</body>
</html>