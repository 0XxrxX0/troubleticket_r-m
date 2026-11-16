<x-admin-layout title="Profil Saya">
<div class="p-4 sm:p-5 lg:p-6 pb-12 space-y-5">

    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-2">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Profil Saya</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola informasi akun, keamanan, dan preferensi Anda.</p>
        </div>
        <div class="flex items-center gap-2 text-xs text-gray-400">
            <span class="w-2 h-2 rounded-full bg-green-500 inline-block animate-pulse"></span>
            Sesi Aktif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- LEFT: Avatar & Info Singkat --}}
        <div class="lg:col-span-1 space-y-5">
            {{-- Avatar Card --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6 flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full bg-[#1a3c2e] flex items-center justify-center text-white text-3xl font-bold mb-3 shadow">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <p class="font-semibold text-gray-900 text-base">{{ auth()->user()->name }}</p>
                <p class="text-sm text-gray-500 mt-0.5">{{ auth()->user()->email }}</p>
                <span class="mt-3 inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                    @if(auth()->user()->role === 'admin') bg-green-100 text-green-700
                    @elseif(auth()->user()->role === 'technician') bg-blue-100 text-blue-700
                    @else bg-gray-100 text-gray-700 @endif">
                    {{ ucfirst(auth()->user()->role ?? 'User') }}
                </span>

                @if(auth()->user()->isTechnician())
                    <div class="mt-4 pt-4 border-t border-gray-100 w-full flex items-center justify-around text-center">
                        <div>
                            <span class="text-[11px] text-gray-400 block font-medium">Rating</span>
                            <span class="text-base font-black text-amber-600 flex items-center justify-center gap-0.5 mt-0.5">
                                <span>⭐</span>
                                <span>{{ auth()->user()->average_rating ? number_format(auth()->user()->average_rating, 1) : '-' }}</span>
                            </span>
                        </div>
                        <div class="h-7 w-px bg-gray-100"></div>
                        <div>
                            <span class="text-[11px] text-gray-400 block font-medium">Ulasan</span>
                            <span class="text-base font-black text-gray-800 mt-0.5 block">{{ auth()->user()->rating_count }}</span>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Info Akun --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Informasi Akun</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Status</span>
                        <span class="font-medium text-green-600">Aktif</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Bergabung</span>
                        <span class="font-medium text-gray-700">{{ auth()->user()->created_at?->format('d M Y') ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Role</span>
                        <span class="font-medium text-gray-700">{{ ucfirst(auth()->user()->role ?? 'User') }}</span>
                    </div>
                </div>
            </div>

            {{-- Card Khusus Teknisi: Reputasi & Ulasan Terbaru --}}
            @if(auth()->user()->isTechnician())
                @php
                    $recentFeedbacks = \App\Models\TicketFeedback::with(['ticket.machine', 'user'])
                        ->whereHas('ticket.assignments', function ($q) {
                            $q->where('technician_id', auth()->id());
                        })
                        ->whereNotNull('rating')
                        ->latest()
                        ->take(3)
                        ->get();
                @endphp
                <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5 space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-gray-900">Ulasan Pemohon</h3>
                        <span class="text-xs font-extrabold text-amber-600">
                            ⭐ {{ auth()->user()->average_rating ? number_format(auth()->user()->average_rating, 1) . ' / 5.0' : '-' }}
                        </span>
                    </div>
                    @forelse($recentFeedbacks as $fb)
                        <div class="p-3 bg-amber-50/40 rounded-xl border border-amber-100/70 text-xs space-y-1">
                            <div class="flex items-center justify-between">
                                <div class="flex text-amber-400">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="{{ $i <= $fb->rating ? 'text-amber-500' : 'text-gray-300' }}">★</span>
                                    @endfor
                                </div>
                                <span class="text-[10px] text-gray-400 font-mono">{{ $fb->ticket?->ticket_number }}</span>
                            </div>
                            @if($fb->notes)
                                <p class="text-gray-700 italic">&ldquo;{{ $fb->notes }}&rdquo;</p>
                            @endif
                            <div class="text-[10px] text-gray-400 pt-0.5">
                                {{ $fb->ticket?->machine?->name ?? 'Mesin' }} &bull; {{ $fb->created_at->diffForHumans() }}
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400 italic text-center py-2">Belum ada ulasan dari pemohon tiket.</p>
                    @endforelse
                </div>
            @endif
        </div>

        {{-- RIGHT: Forms --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- ===== Update Profile Information ===== --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6">
                <div class="mb-5">
                    <h2 class="text-base font-semibold text-gray-900">Informasi Profil</h2>
                    <p class="text-sm text-gray-500 mt-0.5">Perbarui nama dan alamat email akun Anda.</p>
                </div>

                @if (session('status') === 'profile-updated')
                    <div class="mb-4 flex items-center gap-2 bg-green-50 border border-green-200 text-green-700 rounded-lg px-4 py-2.5 text-sm"
                         x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)">
                        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Profil berhasil diperbarui.
                    </div>
                @endif

                <form id="send-verification" method="post" action="{{ route('verification.send') }}">@csrf</form>

                <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    @method('patch')

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}"
                               required autofocus autocomplete="name"
                               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm text-gray-900 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition" />
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                               required autocomplete="username"
                               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm text-gray-900 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition" />
                        @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror

                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                            <div class="mt-2 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                <p class="text-sm text-yellow-800">
                                    Email Anda belum diverifikasi.
                                    <button form="send-verification" class="underline font-medium hover:text-yellow-900">
                                        Kirim ulang email verifikasi.
                                    </button>
                                </p>
                                @if (session('status') === 'verification-link-sent')
                                    <p class="mt-1 text-sm font-medium text-green-600">Link verifikasi baru telah dikirim.</p>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="flex justify-end pt-1">
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-[#00873e] hover:bg-[#007335] text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Simpan Profil
                        </button>
                    </div>
                </form>
            </div>

            {{-- ===== Update Password ===== --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6">
                <div class="mb-5">
                    <h2 class="text-base font-semibold text-gray-900">Ubah Kata Sandi</h2>
                    <p class="text-sm text-gray-500 mt-0.5">Gunakan kata sandi yang kuat dan unik untuk keamanan akun.</p>
                </div>

                @if (session('status') === 'password-updated')
                    <div class="mb-4 flex items-center gap-2 bg-green-50 border border-green-200 text-green-700 rounded-lg px-4 py-2.5 text-sm"
                         x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)">
                        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Kata sandi berhasil diperbarui.
                    </div>
                @endif

                <form method="post" action="{{ route('password.update') }}" class="space-y-4">
                    @csrf
                    @method('put')

                    <div>
                        <label for="update_password_current_password" class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi Saat Ini <span class="text-red-500">*</span></label>
                        <input id="update_password_current_password" name="current_password" type="password"
                               autocomplete="current-password"
                               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm text-gray-900 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition" />
                        @error('current_password', 'updatePassword') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="update_password_password" class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi Baru <span class="text-red-500">*</span></label>
                            <input id="update_password_password" name="password" type="password"
                                   autocomplete="new-password"
                                   class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm text-gray-900 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition" />
                            @error('password', 'updatePassword') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="update_password_password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Kata Sandi <span class="text-red-500">*</span></label>
                            <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                                   autocomplete="new-password"
                                   class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm text-gray-900 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition" />
                            @error('password_confirmation', 'updatePassword') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex justify-end pt-1">
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-[#00873e] hover:bg-[#007335] text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Perbarui Kata Sandi
                        </button>
                    </div>
                </form>
            </div>

            {{-- ===== Delete Account ===== --}}
            <div class="bg-white rounded-2xl border border-red-100 shadow-xs p-6">
                <div class="mb-4">
                    <h2 class="text-base font-semibold text-red-700">Hapus Akun</h2>
                    <p class="text-sm text-gray-500 mt-0.5">Setelah akun dihapus, semua data akan dihapus secara permanen. Tindakan ini tidak dapat dibatalkan.</p>
                </div>

                <button
                    x-data=""
                    x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
                    class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Hapus Akun Saya
                </button>

                <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
                    <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
                        @csrf
                        @method('delete')

                        <h2 class="text-lg font-semibold text-gray-900">Konfirmasi Hapus Akun</h2>
                        <p class="mt-2 text-sm text-gray-600">
                            Apakah Anda yakin ingin menghapus akun? Semua data akan dihapus secara permanen.
                            Masukkan kata sandi Anda untuk konfirmasi.
                        </p>

                        <div class="mt-4">
                            <label for="delete_password" class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi</label>
                            <input id="delete_password" name="password" type="password"
                                   placeholder="Masukkan kata sandi..."
                                   class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm text-gray-900 focus:outline-none focus:border-red-400 focus:ring-1 focus:ring-red-400 transition" />
                            @error('password', 'userDeletion') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="mt-6 flex justify-end gap-3">
                            <button type="button" x-on:click="$dispatch('close')"
                                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                                Batal
                            </button>
                            <button type="submit"
                                    class="px-4 py-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-lg transition">
                                Hapus Akun
                            </button>
                        </div>
                    </form>
                </x-modal>
            </div>

        </div>
    </div>
</div>
</x-admin-layout>
