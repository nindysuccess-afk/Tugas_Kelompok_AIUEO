<x-guest-layout>
<!-- Improvement by denji almessi -->
        <div class="absolute inset-0">
            <img src="{{ asset('asset/sekolah.png') }}"
                alt="Background Sekolah"
                class="w-full h-full object-cover opacity-20 blur-[2px]">
        </div>
    <div class="min-h-screen flex items-center justify-center relative overflow-hidden">

        

      

        <!-- Login Card -->
        <div class="relative w-full max-w-md z-10">

           

                <!-- Logo -->
                <div class="flex flex-col items-center mb-6">

                    <img src="{{ asset('asset/logo.png') }}"
                        alt="Logo"
                        class="w-24 h-24 object-contain mb-3 drop-shadow-lg">

                    <h1 class="text-3xl font-bold text-green-700">
                        Rabbani School
                    </h1>

                    <p class="text-gray-500 text-sm text-center mt-1">
                        Sistem Pembayaran SPP & Pendaftaran Siswa
                    </p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status
                    class="mb-4"
                    :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            masukan emaiiilll di sini
                        </label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="Masukkan email..."
                            class="w-full rounded-xl border border-gray-300 focus:border-green-500 focus:ring focus:ring-green-200 px-4 py-3 transition">

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-2 text-red-500 text-sm" />
                    </div>

                    <!-- Password -->
                    <div class="mt-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Password
                        </label>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password..."
                            class="w-full rounded-xl border border-gray-300 focus:border-green-500 focus:ring focus:ring-green-200 px-4 py-3 transition">

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-2 text-red-500 text-sm" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between mt-5">

                        <label class="flex items-center gap-2 text-sm text-gray-600">
                            <input
                                type="checkbox"
                                name="remember"
                                class="rounded text-green-600 border-gray-300">
                            Remember Me
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                                class="text-sm text-green-600 hover:underline">
                                Lupa Password?
                            </a>
                        @endif
                    </div>

                    <!-- Button Login -->
                    <button
                        type="submit"
                        class="w-full mt-6 bg-green-600 hover:bg-green-700 transition text-white font-semibold py-3 rounded-xl shadow-lg hover:shadow-xl">

                        Login

<a
    href="#"
    class="w-full mt-3 flex items-center justify-center gap-2 border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 font-semibold py-3 rounded-xl shadow"
>
    <img
        src="https://www.svgrepo.com/show/475656/google-color.svg"
        width="20"
    >
    Login dengan Google
</a>
                    </button>
                </form>

            </div>
        </div>
    </div>

</x-guest-layout>