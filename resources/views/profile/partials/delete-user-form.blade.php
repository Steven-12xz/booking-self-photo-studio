<section>

    <header class="mb-5">

        <h2 class="text-2xl font-bold text-red-500">
            Delete Account
        </h2>

        <p class="text-sm text-gray-500 mt-2">
            Setelah akun dihapus, semua data studio akan hilang permanen dan tidak bisa dikembalikan.
        </p>

    </header>

    <div class="bg-red-50 border border-red-200 rounded-2xl p-5">

        <form method="POST"
              action="{{ route('profile.destroy') }}"
              onsubmit="return confirm('Yakin ingin menghapus akun ini secara permanen?')">

            @csrf
            @method('DELETE')

            <div class="mb-4">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Konfirmasi Password
                </label>

                <input type="password"
                       name="password"
                       required
                       placeholder="Masukkan password"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-400">

                @if ($errors->userDeletion->get('password'))

                    <p class="text-red-500 text-sm mt-2">
                        {{ $errors->userDeletion->first('password') }}
                    </p>

                @endif

            </div>

            <div class="flex items-center gap-3">

                <button type="submit"
                        class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-xl transition duration-300 hover:scale-105 shadow-md">

                    Delete Account

                </button>

                <span class="text-sm text-gray-500">
                    Tindakan ini tidak dapat dibatalkan.
                </span>

            </div>

        </form>

    </div>

</section>