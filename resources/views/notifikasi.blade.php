<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Notifikasi</title>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-[#faf7f3]">

<div class="p-8">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold">Notifikasi</h2>
            <p class="text-sm text-gray-600">Daftar notifikasi studio terbaru</p>
        </div>

        <a href="{{ route('dashboard') }}"
           class="bg-[#5b4638] text-white px-5 py-2 rounded-xl hover:bg-[#3f3027] transition">
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow border p-6 space-y-4">

        @forelse($notifikasi as $item)

            <div class="border-b pb-3">

                <b>
                    Transaksi {{ $item->status }}
                </b>

                <p class="text-sm text-gray-600 mt-1">
                    Paket {{ $item->paket ?? '-' }} dengan metode {{ $item->metode }}
                    sebesar Rp {{ number_format($item->jumlah, 0, ',', '.') }}.
                </p>

                <p class="text-xs text-gray-400 mt-1">
                    {{ $item->created_at ? $item->created_at->format('d M Y, H:i') : $item->tanggal }}
                </p>

            </div>

        @empty

            <p class="text-sm text-gray-500">
                Belum ada notifikasi transaksi.
            </p>

        @endforelse

    </div>

</div>

</body>
</html>
