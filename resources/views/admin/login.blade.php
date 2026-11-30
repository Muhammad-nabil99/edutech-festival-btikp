<x-layouts.app title="Masuk Portal EduTech Festival BTIKP">
    <div 
        class="max-w-md w-full mx-auto"
        x-data="{ 
            activeTab: '{{ $activeTab ?? (old('tab', 'admin')) }}',
            showAdminPassword: false,
            showParticipantPassword: false 
        }"
    >
        <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-8 border border-slate-200/80 shadow-xl shadow-slate-200/50">
            <!-- Header -->
            <div class="text-center mb-5 sm:mb-6">
                <div class="w-14 h-14 sm:w-20 sm:h-20 mx-auto mb-2.5 sm:mb-4 p-2 rounded-2xl bg-slate-50 border border-slate-200/80 shadow-xs flex items-center justify-center">
                    <img src="{{ asset('logo.png') }}" alt="Logo BTIKP" class="w-full h-full object-contain">
                </div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full bg-purple-50 text-[#5e43f3] border border-purple-200/60 text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider mb-2">
                    <span class="w-2 h-2 rounded-full bg-[#5e43f3] animate-pulse"></span>
                    <span>Portal Resmi BTIKP Sultra</span>
                </div>
                <h1 class="text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight" x-text="activeTab === 'participant' ? 'Masuk Portal Peserta' : 'Portal Panitia & Dewan Juri'"></h1>
                <p class="text-[11px] sm:text-xs text-slate-500 mt-1 max-w-xs mx-auto leading-relaxed" x-text="activeTab === 'participant' ? 'Pantau masukan, komentar, dan evaluasi dewan juri untuk karya Anda' : 'Masuk untuk mengelola pendaftar, kurasi Top 10, atau melakukan penilaian karya'"></p>
            </div>

            <!-- Tab Switcher (Dua Tab: Admin / Juri & Peserta) -->
            <div class="grid grid-cols-2 p-1 mb-5 sm:mb-6 rounded-xl bg-slate-100 border border-slate-200/80 text-xs sm:text-sm font-bold">
                <button 
                    type="button" 
                    @click="activeTab = 'admin'"
                    :class="activeTab === 'admin' ? 'bg-white text-indigo-700 shadow-sm border border-slate-200/60' : 'text-slate-600 hover:text-slate-900'"
                    class="py-2.5 px-3 rounded-lg text-center transition flex items-center justify-center gap-1.5 cursor-pointer"
                >
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span>Admin / Juri</span>
                </button>
                <button 
                    type="button" 
                    @click="activeTab = 'participant'"
                    :class="activeTab === 'participant' ? 'bg-white text-purple-700 shadow-sm border border-slate-200/60' : 'text-slate-600 hover:text-slate-900'"
                    class="py-2.5 px-3 rounded-lg text-center transition flex items-center justify-center gap-1.5 cursor-pointer"
                >
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>Peserta</span>
                </button>
            </div>

            <!-- TAB 1: FORM ADMIN / JURI -->
            <form 
                x-show="activeTab === 'admin'" 
                method="POST" 
                action="{{ route('admin.login.post') }}" 
                class="space-y-3.5 sm:space-y-5"
            >
                @csrf
                <input type="hidden" name="tab" value="admin">

                <!-- Username or Email Input -->
                <div>
                    <label for="login" class="block text-[11px] sm:text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Alamat Email atau Username
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input 
                            type="text" 
                            id="login" 
                            name="login" 
                            value="{{ old('tab') === 'admin' ? old('login', old('email', '')) : old('login', '') }}"
                            placeholder="Contoh: admin atau juri1"
                            class="w-full pl-9 pr-3.5 py-2.5 sm:pl-10 sm:pr-4 sm:py-3 rounded-xl border {{ $errors->has('email') || $errors->has('login') || $errors->has('login_identifier') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-300 focus:border-[#5e43f3]' }} focus:ring-4 focus:ring-purple-100 outline-none text-slate-800 text-base sm:text-sm transition"
                            autocomplete="username"
                        >
                    </div>
                    @if ($errors->has('email') || $errors->has('login') || $errors->has('login_identifier'))
                        <p class="mt-1.5 text-xs text-rose-600 font-semibold flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ $errors->first('email') ?: ($errors->first('login') ?: $errors->first('login_identifier')) }}</span>
                        </p>
                    @endif
                </div>

                <!-- Password Input with Show/Hide Toggle -->
                <div>
                    <label for="admin_password" class="block text-[11px] sm:text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input 
                            :type="showAdminPassword ? 'text' : 'password'" 
                            id="admin_password" 
                            name="password" 
                            placeholder="••••••••••••"
                            class="w-full pl-9 pr-11 py-2.5 sm:pl-10 sm:pr-12 sm:py-3 rounded-xl border {{ $errors->has('password') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-300 focus:border-[#5e43f3]' }} focus:ring-4 focus:ring-purple-100 outline-none text-slate-800 text-base sm:text-sm transition font-mono"
                            autocomplete="current-password"
                        >
                        <button 
                            type="button" 
                            @click="showAdminPassword = !showAdminPassword"
                            class="absolute inset-y-0 right-0 pr-3 pl-2 flex items-center text-slate-400 hover:text-slate-600 transition cursor-pointer min-w-[40px] sm:min-w-[44px] justify-center"
                            :title="showAdminPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                            tabindex="-1"
                        >
                            <template x-if="!showAdminPassword">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </template>
                            <template x-if="showAdminPassword">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                </svg>
                            </template>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-[11px] sm:text-xs text-slate-600 pt-0.5">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-[#5e43f3] focus:ring-[#5e43f3]">
                        <span class="font-medium text-slate-700">Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit" 
                    class="w-full min-h-[44px] sm:min-h-[48px] py-3 sm:py-3.5 px-4 rounded-xl bg-gradient-to-r from-[#5e43f3] via-indigo-600 to-purple-700 hover:from-indigo-600 hover:to-[#5e43f3] text-white font-extrabold text-sm sm:text-base shadow-md shadow-indigo-600/20 active:scale-[0.99] transition cursor-pointer flex items-center justify-center gap-2"
                >
                    <span>Masuk ke Dashboard</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>

            <!-- TAB 2: FORM PESERTA -->
            <form 
                x-show="activeTab === 'participant'" 
                method="POST" 
                action="{{ route('participant.login.post') }}" 
                class="space-y-3.5 sm:space-y-5"
                x-cloak
            >
                @csrf
                <input type="hidden" name="tab" value="participant">

                <!-- Pesan Error Global Peserta -->
                @if ($errors->has('participant'))
                    <div class="p-3 sm:p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs sm:text-sm font-semibold flex items-center gap-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 shrink-0 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span>{{ $errors->first('participant') }}</span>
                    </div>
                @endif

                <!-- Email Peserta -->
                <div>
                    <label for="participant_email" class="block text-[11px] sm:text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Email Pendaftaran
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </div>
                        <input 
                            type="email" 
                            id="participant_email" 
                            name="email" 
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            class="w-full pl-9 pr-3.5 py-2.5 sm:pl-10 sm:pr-4 sm:py-3 rounded-xl border {{ $errors->has('participant') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-300 focus:border-[#5e43f3]' }} focus:ring-4 focus:ring-purple-100 outline-none text-slate-800 text-base sm:text-sm transition"
                            autocomplete="email"
                        >
                    </div>
                    <p class="text-[10px] sm:text-[11px] text-slate-500 mt-1">Gunakan alamat email yang diisi saat mendaftar (Gim atau MPI).</p>
                </div>

                <!-- Password Peserta (Nomor WhatsApp) -->
                <div>
                    <label for="participant_whatsapp" class="block text-[11px] sm:text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nomor WhatsApp (Kata Sandi)
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <input 
                            :type="showParticipantPassword ? 'text' : 'password'" 
                            id="participant_whatsapp" 
                            name="whatsapp_number" 
                            placeholder="Contoh: 08123456789 atau 628..."
                            class="w-full pl-9 pr-11 py-2.5 sm:pl-10 sm:pr-12 sm:py-3 rounded-xl border {{ $errors->has('participant') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-300 focus:border-[#5e43f3]' }} focus:ring-4 focus:ring-purple-100 outline-none text-slate-800 text-base sm:text-sm transition font-mono"
                            autocomplete="current-password"
                        >
                        <button 
                            type="button" 
                            @click="showParticipantPassword = !showParticipantPassword"
                            class="absolute inset-y-0 right-0 pr-3 pl-2 flex items-center text-slate-400 hover:text-slate-600 transition cursor-pointer min-w-[40px] sm:min-w-[44px] justify-center"
                            :title="showParticipantPassword ? 'Sembunyikan nomor WhatsApp' : 'Tampilkan nomor WhatsApp'"
                            tabindex="-1"
                        >
                            <template x-if="!showParticipantPassword">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </template>
                            <template x-if="showParticipantPassword">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                </svg>
                            </template>
                        </button>
                    </div>
                    <p class="text-[10px] sm:text-[11px] text-slate-500 mt-1">Format penulisan nomor (08..., 628..., +628...) akan disesuaikan otomatis.</p>
                </div>

                <div class="flex items-center justify-between text-[11px] sm:text-xs text-slate-600 pt-0.5">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-[#5e43f3] focus:ring-[#5e43f3]">
                        <span class="font-medium text-slate-700">Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <!-- Submit Button Peserta -->
                <button 
                    type="submit" 
                    class="w-full min-h-[44px] sm:min-h-[48px] py-3 sm:py-3.5 px-4 rounded-xl bg-gradient-to-r from-purple-600 via-indigo-600 to-[#5e43f3] hover:from-purple-700 hover:to-indigo-700 text-white font-extrabold text-sm sm:text-base shadow-md shadow-purple-600/20 active:scale-[0.99] transition cursor-pointer flex items-center justify-center gap-2"
                >
                    <span>Masuk ke Akun Peserta</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>
        </div>
    </div>
</x-layouts.app>
