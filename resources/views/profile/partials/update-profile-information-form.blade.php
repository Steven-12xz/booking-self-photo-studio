<section>

    <header class="mb-6">

        <h2 class="text-2xl font-bold text-[#3f3027]">
            Profile Information
        </h2>

        <p class="mt-2 text-sm text-gray-500">
            Update informasi akun dan foto profile studio kamu.
        </p>

    </header>

    <form id="send-verification"
          method="post"
          action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="POST"
          action="{{ route('profile.update') }}"
          enctype="multipart/form-data"
          class="space-y-6">

        @csrf
        @method('PATCH')

        <!-- FOTO -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-3">
                Ganti Foto Profile
            </label>

            <input type="file"
                   name="photo"
                   accept="image/*"
                   class="border rounded-xl px-4 py-3 w-full">
        </div>

        <!-- NAME -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Nama Lengkap
            </label>

            <input id="name"
                   name="name"
                   type="text"
                   value="{{ old('name', $user->name) }}"
                   required
                   autofocus
                   autocomplete="name"
                   class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#5b4638]">

            @error('name')
                <p class="text-red-500 text-sm mt-2">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- EMAIL -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Email
            </label>

            <input id="email"
                   name="email"
                   type="email"
                   value="{{ old('email', $user->email) }}"
                   required
                   autocomplete="username"
                   class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#5b4638]">

            @error('email')
                <p class="text-red-500 text-sm mt-2">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- BUTTON -->
        <div class="flex items-center gap-4">

            <button type="submit"
                    class="bg-[#5b4638] hover:bg-[#3f3027] text-white px-6 py-3 rounded-xl transition duration-300 hover:scale-105 shadow-md">
                Save Changes
            </button>

            @if (session('status') === 'profile-updated')
                <p class="text-sm text-green-600">
                    Profile berhasil diperbarui.
                </p>
            @endif

        </div>

    </form>

</section>