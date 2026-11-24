<x-guest-layout maxWidth="max-w-md md:max-w-3xl lg:max-w-4xl">
    <div x-data="{
        showPassword: false,
        fillDemo(u, p) {
            document.getElementById('login').value = u;
            document.getElementById('password').value = p;
        }
    }" class="bg-white rounded-2xl border border-gray-200/90 shadow-xl shadow-gray-200/50 overflow-hidden md:grid md:grid-cols-12 w-full">

        {{-- ===== LEFT PANEL: BRAND & INDUSTRIAL CONTEXT ===== --}}
        <div class="md:col-span-5 bg-[#1a3c2e] text-white p-6 sm:p-7 md:p-8 flex flex-col justify-between relative overflow-hidden">
            {{-- Subtle Ambient Glow --}}
            <div class="absolute -top-12 -left-12 w-40 h-40 rounded-full bg-emerald-500/15 blur-2xl pointer-events-none" aria-hidden="true"></div>
            <div class="absolute -bottom-16 -right-16 w-48 h-48 rounded-full bg-emerald-400/10 blur-3xl pointer-events-none" aria-hidden="true"></div>

            <div class="relative z-10">
                {{-- Brand Header --}}
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-black text-sm shadow-sm tracking-tight shrink-0">
                        MW
                    </div>
                    <div>
                        <div class="font-black text-base text-white tracking-tight leading-tight">SIMWT</div>
                        <div class="text-emerald-300 text-[10px] font-bold tracking-wider leading-tight">PT MADA WIKRI TUNGGAL</div>
                    </div>
                </div>

                {{-- Headline & Mission --}}
                <div class="mt-6 md:mt-8 space-y-2.5">
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-400/10 border border-emerald-400/20 text-emerald-300 text-[10px] font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        Repair &amp; Maintenance Portal
                    </div>
                    <h2 class="text-lg md:text-xl font-black text-white tracking-tight leading-snug">
                        Sistem Pemeliharaan &amp; Trouble Ticket
                    </h2>
                    <p class="text-[11px] md:text-xs text-emerald-100/75 leading-relaxed hidden sm:block">
                        Platform terintegrasi penanganan kendala mesin, respons cepat teknisi, dan pemantauan tiket real-time.
                    </p>
                </div>

                {{-- Feature Badges --}}
                <div class="hidden md:flex flex-wrap gap-1.5 mt-5 text-[10px] text-emerald-200/90 font-medium">
                    <span class="px-2 py-0.5 rounded bg-white/5 border border-white/10">Real-time Sync</span>
                    <span class="px-2 py-0.5 rounded bg-white/5 border border-white/10">Multi-Plant</span>
                    <span class="px-2 py-0.5 rounded bg-white/5 border border-white/10">Audit Trail</span>
                </div>
            </div>

            {{-- Operator Lapangan Notice --}}
            <div class="relative z-10 mt-6 pt-5 border-t border-white/10">
                <div class="p-3 rounded-xl bg-white/[0.06] border border-white/10">
                    <div class="flex items-start gap-2.5">
                        <div class="w-7 h-7 rounded-lg bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center text-emerald-300 shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-[11px] font-bold text-white">Operator Lapangan?</div>
                            <p class="text-[10px] text-emerald-200/70 mt-0.5 leading-snug">
                                Lapor kerusakan via scan barcode QR tanpa perlu akun login.
                            </p>
                            <a href="{{ route('tickets.create') }}"
                               class="inline-flex items-center gap-1 mt-1.5 text-[11px] font-bold text-emerald-300 hover:text-white transition">
                                <span>Buat Laporan Kerusakan</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== RIGHT PANEL: LOGIN FORM ===== --}}
        <div class="md:col-span-7 p-6 sm:p-7 md:p-8 flex flex-col justify-between bg-white">
            <div>
                {{-- Form Title --}}
                <div class="mb-5">
                    <h1 class="text-xl font-black text-gray-900 tracking-tight">Masuk ke Sistem</h1>
                    <p class="text-xs text-gray-500 mt-0.5">Masukkan NIK, username, atau email resmi Anda.</p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-3" :status="session('status')" />

                {{-- Form Element --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-3.5">
                    @csrf

                    <!-- Login Input -->
                    <div>
                        <label for="login" class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1">
                            NIK / Username / Email
                        </label>
                        <div class="relative">
                            <input id="login" name="login" type="text"
                                value="{{ old('login', old('email')) }}"
                                placeholder="Ketik NIK, username, atau email..."
                                required autofocus autocomplete="username"
                                class="w-full px-3 py-2 text-xs sm:text-sm bg-white border border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 placeholder-gray-400 text-gray-800 transition" />
                        </div>
                        <x-input-error :messages="$errors->get('login') ?: $errors->get('email')" class="mt-1" />
                    </div>

                    <!-- Password Input -->
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="password" class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider">
                                Password
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-[11px] text-gray-400 hover:text-emerald-700 font-semibold transition">
                                    Lupa password?
                                </a>
                            @endif
                        </div>
                        <div class="relative">
                            <input id="password" name="password"
                                :type="showPassword ? 'text' : 'password'"
                                required autocomplete="current-password"
                                placeholder="Masukkan password Anda..."
                                class="w-full pl-3 pr-9 py-2 text-xs sm:text-sm bg-white border border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 placeholder-gray-400 text-gray-800 transition" />
                            <button type="button" @click="showPassword = !showPassword"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none p-1">
                                <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    <!-- Remember Me Checkbox -->
                    <div class="flex items-center pt-0.5">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                            <input id="remember_me" type="checkbox" name="remember"
                                class="w-3.5 h-3.5 rounded border-gray-300 text-[#00873e] focus:ring-emerald-500/30">
                            <span class="ms-2 text-xs text-gray-600 font-medium">Ingat sesi login saya</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-1">
                        <button type="submit"
                            class="w-full py-2.5 px-4 bg-[#00873e] hover:bg-[#007335] active:bg-[#00602b] text-white text-xs sm:text-sm font-bold rounded-lg shadow-xs transition active:scale-[0.99] flex items-center justify-center gap-2">
                            <span>Masuk ke SIMWT</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>
                </form>

                {{-- Demo Accounts --}}
                <div class="mt-5 pt-4 border-t border-gray-100">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Akses Uji Coba</span>
                        <span class="text-[10px] text-gray-400">Password: <code class="font-mono text-gray-700 font-bold">password</code></span>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" @click="fillDemo('teknisi1', 'password')"
                            class="flex items-center justify-between px-2.5 py-1.5 rounded-lg border border-gray-200 bg-gray-50/70 hover:bg-emerald-50/70 hover:border-emerald-300 transition text-left group">
                            <div class="truncate">
                                <span class="block text-[9px] font-bold text-gray-500 uppercase tracking-wider group-hover:text-emerald-700">Teknisi R&amp;M</span>
                                <span class="text-xs font-mono font-bold text-gray-900">teknisi1</span>
                            </div>
                            <span class="text-[10px] font-bold text-emerald-700 opacity-0 group-hover:opacity-100 transition shrink-0 ml-1">Pilih →</span>
                        </button>
                        <button type="button" @click="fillDemo('admin', 'password')"
                            class="flex items-center justify-between px-2.5 py-1.5 rounded-lg border border-gray-200 bg-gray-50/70 hover:bg-emerald-50/70 hover:border-emerald-300 transition text-left group">
                            <div class="truncate">
                                <span class="block text-[9px] font-bold text-gray-500 uppercase tracking-wider group-hover:text-emerald-700">Administrator</span>
                                <span class="text-xs font-mono font-bold text-gray-900">admin</span>
                            </div>
                            <span class="text-[10px] font-bold text-emerald-700 opacity-0 group-hover:opacity-100 transition shrink-0 ml-1">Pilih →</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Footer Note --}}
            <div class="mt-5 pt-3 text-center md:text-left text-[10px] text-gray-400 border-t border-gray-50">
                &copy; {{ date('Y') }} PT Mada Wikri Tunggal &bull; SIMWT Maintenance
            </div>
        </div>

    </div>
</x-guest-layout>
