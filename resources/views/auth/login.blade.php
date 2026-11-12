<x-guest-layout>
    <div class="mb-6 text-center">
        <div class="inline-flex items-center justify-center w-14 h-14 bg-emerald-700 text-white rounded-xl shadow-md mb-2">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
        </div>
        <h2 class="text-xl font-bold text-gray-900 tracking-tight">SIMWT</h2>
        <p class="text-xs text-gray-500 font-medium">Sistem Informasi Maintenance & Trouble Ticket<br><span class="text-emerald-700 font-semibold">PT Mada Wikri Tunggal</span></p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" x-data="{ fill(u, p) { document.getElementById('login').value = u; document.getElementById('password').value = p; } }">
        @csrf

        <!-- Login Input (NIK / Username / Email) -->
        <div>
            <x-input-label for="login" value="NIK / Username / Email" />
            <x-text-input id="login" class="block mt-1 w-full" type="text" name="login" :value="old('login')" required autofocus placeholder="Contoh: ADM001 atau admin" />
            <x-input-error :messages="$errors->get('login')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
            </label>
        </div>

        <div class="mt-5">
            <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                Masuk ke SIMWT
            </button>
        </div>

        <!-- Demo Accounts Helper -->
        <div class="mt-6 pt-4 border-t border-gray-200">
            <p class="text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider text-center">Akun Uji Coba Cepat (Password: password)</p>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" @click="fill('admin', 'password')" class="px-2 py-1.5 text-xs font-medium rounded border border-gray-200 bg-gray-50 hover:bg-emerald-50 hover:border-emerald-300 text-gray-700 transition text-center">
                    <span class="block font-bold text-emerald-700">Admin</span>
                    <span class="text-[10px] text-gray-400">admin</span>
                </button>
                <button type="button" @click="fill('teknisi1', 'password')" class="px-2 py-1.5 text-xs font-medium rounded border border-gray-200 bg-gray-50 hover:bg-emerald-50 hover:border-emerald-300 text-gray-700 transition text-center">
                    <span class="block font-bold text-amber-700">Teknisi</span>
                    <span class="text-[10px] text-gray-400">teknisi1</span>
                </button>
                <button type="button" @click="fill('operator1', 'password')" class="px-2 py-1.5 text-xs font-medium rounded border border-gray-200 bg-gray-50 hover:bg-emerald-50 hover:border-emerald-300 text-gray-700 transition text-center">
                    <span class="block font-bold text-blue-700">Operator</span>
                    <span class="text-[10px] text-gray-400">operator1</span>
                </button>
            </div>
        </div>
    </form>
</x-guest-layout>
