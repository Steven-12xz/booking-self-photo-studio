<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profile Settings</title>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-[#faf7f3] overflow-x-hidden">

<div class="min-h-screen flex bg-[#faf7f3]">

    <!-- SIDEBAR -->
    <aside class="w-[255px] bg-[#eadfd3] min-h-screen p-6">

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
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#dacabb] transition">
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

            <a href="/profile"
               class="flex items-center gap-3 px-4 py-2.5 rounded-2xl bg-[#5b4638] text-white shadow-sm">
                👤 Profile
            </a>

        </nav>

    </aside>

    <!-- CONTENT -->
    <main class="flex-1 px-10 py-8">

        <div class="flex justify-between items-start mb-8">

            <div>
                <h1 class="text-3xl font-bold text-[#3f3027]">
                    Profile Settings
                </h1>

                <p class="text-sm text-gray-600">
                    Kelola akun dan keamanan profile studio kamu.
                </p>
            </div>

            <a href="/dashboard"
               class="bg-[#5b4638] text-white px-5 py-3 rounded-xl hover:bg-[#3f3027] transition">
                Kembali Dashboard
            </a>

        </div>

        <!-- PROFILE -->
        <div class="bg-white rounded-3xl shadow border p-8 mb-6 hover:-translate-y-1 transition duration-300">

            <div class="flex items-center gap-5 mb-6">

<img src="{{ Auth::user()->photo
    ? asset('storage/profile/' . Auth::user()->photo)
    : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=5b4638&color=fff' }}"
     class="w-24 h-24 rounded-full shadow-lg object-cover border">

                <div>
                    <h2 class="text-2xl font-bold text-[#3f3027]">
                        {{ Auth::user()->name }}
                    </h2>

                    <p class="text-gray-500">
                        {{ Auth::user()->email }}
                    </p>
                </div>

            </div>

            <div class="max-w-3xl">
                @include('profile.partials.update-profile-information-form')
            </div>

        </div>

        <!-- PASSWORD -->
        <div class="bg-white rounded-3xl shadow border p-8 mb-6 hover:-translate-y-1 transition duration-300">

            <div class="mb-5">
                <h2 class="text-2xl font-bold text-[#3f3027]">
                    Update Password
                </h2>

                <p class="text-sm text-gray-500">
                    Gunakan password yang aman untuk melindungi akun studio.
                </p>
            </div>

            <div class="max-w-3xl">
                @include('profile.partials.update-password-form')
            </div>

        </div>

        <!-- DELETE -->
        <div class="bg-white rounded-3xl shadow border border-red-200 p-8 hover:-translate-y-1 transition duration-300">
            <div class="max-w-3xl">
                @include('profile.partials.delete-user-form')
            </div>

        </div>

    </main>

</div>

</body>
</html>