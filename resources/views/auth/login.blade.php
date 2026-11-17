<x-guest-layout>
    <div x-data="{
        showPassword: false,
        fillDemo(u, p) {
            document.getElementById('login').value = u;
            document.getElementById('password').value = p;
        }
    }" class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6 sm:p-8">

        {{-- ===== BRAND HEADER ===== --}}
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl shadow-sm mb-3" style="background:#00873e">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-black text-gray-900 tracking-tight">SIMWT</h1>
            <p class="text-xs text-gray-500 font-medium mt-0.5">Sistem Informasi Maintenance &amp; Trouble Ticket</p>
            <p class="text-xs font-bold tracking-wider mt-0.5" style="color:#00873e">PT MADA WIKRI TUNGGAL</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        {{-- ===== FORM LOGIN ===== --}}
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Login Input (NIK / Username / Email) -->
            <div>
                <label for="login" class="block text-xs font-bold text-gray-700 mb-1.5">
                    NIK / Username / Email
                </label>
                <div class="relative flex items-center">
                    <svg class="absolute left-3 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <input id="login" name="login" type="text"
                        value="{{ old('login', old('email')) }}"
                        placeholder="Ketik NIK, username, atau email..."
                        required autofocus autocomplete="username"
                        class="w-full pl-9 pr-4 py-2.5 text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:border-transparent transition"
                        style="--tw-ring-color:#00873e" />
                </div>
                <x-input-error :messages="$errors->get('login') ?: $errors->get('email')" class="mt-1.5" />
            </div>

            <!-- Password with Show/Hide Toggle -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-xs font-bold text-gray-700">Password</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-[11px] text-gray-400 hover:text-emerald-700 underline font-medium">
                            Lupa password?
                        </a>
                    @endif
                </div>
                <div class="relative flex items-center">
                    <svg class="absolute left-3 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    <input id="password" name="password"
                        :type="showPassword ? 'text' : 'password'"
                        required autocomplete="current-password"
                        placeholder="Masukkan kata sandi..."
                        class="w-full pl-9 pr-10 py-2.5 text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:border-transparent transition"
                        style="--tw-ring-color:#00873e" />
                    <button type="button" @click="showPassword = !showPassword"
                        class="absolute right-3 text-gray-400 hover:text-gray-600 focus:outline-none">
                        <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between pt-1">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me" type="checkbox" name="remember"
                        class="rounded border-gray-300 text-emerald-600 shadow-xs focus:ring-emerald-500">
                    <span class="ms-2 text-xs font-medium text-gray-600">Ingat sesi saya</span>
                </label>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit"
                    class="w-full py-3 px-4 text-white text-sm font-bold rounded-xl shadow-xs transition active:scale-[0.99] flex items-center justify-center gap-2"
                    style="background:#00873e">
                    <span>Masuk ke SIMWT</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>
            </div>

            <!-- Quick Demo Accounts (Uji Coba Cepat) -->
            <div class="pt-3 border-t border-gray-100">
                <p class="text-[11px] font-semibold text-gray-400 mb-2 uppercase tracking-wider text-center">
                    Akun Uji Coba Cepat (Password: password)
                </p>

                <div class="grid grid-cols-2 gap-2">
                    {{-- Demo Teknisi --}}
                    <button type="button" @click="fillDemo('teknisi1', 'password')"
                        class="py-2 px-2.5 text-xs font-semibold rounded-xl border border-emerald-200 bg-emerald-50/50 hover:bg-emerald-100/60 text-emerald-800 transition text-left flex items-center justify-between">
                        <div>
                            <span class="block text-[11px] text-emerald-600 font-medium">Teknisi</span>
                            <span class="font-bold text-xs text-emerald-950 font-mono">teknisi1</span>
                        </div>
                        <span class="text-sm">🔧</span>
                    </button>

                    {{-- Demo Admin --}}
                    <button type="button" @click="fillDemo('admin', 'password')"
                        class="py-2 px-2.5 text-xs font-semibold rounded-xl border border-gray-200 bg-gray-50 hover:bg-gray-100 text-gray-800 transition text-left flex items-center justify-between">
                        <div>
                            <span class="block text-[11px] text-gray-500 font-medium">Admin</span>
                            <span class="font-bold text-xs text-gray-900 font-mono">admin</span>
                        </div>
                        <span class="text-sm">🛡️</span>
                    </button>
                </div>
            </div>
        </form>

        {{-- ===== OPERATOR LAPANGAN NOTICE (TIDAK PERLU LOGIN) ===== --}}
        <div class="mt-6 pt-4 border-t border-gray-100">
            <div class="p-3.5 rounded-2xl bg-gray-50 border border-gray-200 text-center">
                <div class="flex items-center justify-center gap-1.5 text-xs font-bold text-gray-800">
                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                    </svg>
                    <span>Operator / Pelapor Lapangan</span>
                </div>
                <p class="text-[11px] text-gray-500 mt-1 leading-relaxed">
                    Tidak memerlukan login akun. Pelaporan gangguan kerusakan dilakukan langsung via scan QR mesin.
                </p>
                <div class="mt-2.5">
                    <a href="{{ route('tickets.create') }}"
                        class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-lg text-xs font-bold text-white shadow-xs transition"
                        style="background:#00873e">
                        <span>Buat Pengajuan Trouble Ticket</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- Bottom Branding --}}
    <div class="text-center text-[11px] text-gray-400 mt-4">
        SIMWT &bull; PT Mada Wikri Tunggal
    </div>
</x-guest-layout>
