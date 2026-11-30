<x-layouts.app title="Dashboard Peserta — EduTech Festival BTIKP">
    <div class="space-y-6 sm:space-y-8 max-w-5xl mx-auto">
        
        <!-- Header Profil Peserta & Karya -->
        <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 lg:p-8 border border-slate-200/80 shadow-xl shadow-slate-200/40 relative overflow-hidden">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 sm:gap-6">
                <!-- Info Peserta -->
                <div class="flex items-start sm:items-center gap-3.5 sm:gap-5 min-w-0">
                    <img 
                        src="{{ $participant->profile_photo_url }}" 
                        alt="{{ $participant->full_name }}" 
                        class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover border-2 border-purple-100 shadow-md shrink-0 bg-slate-50"
                        onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($participant->full_name) }}&background=5E43F3&color=FFFFFF&size=200'"
                    >
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] sm:text-xs font-extrabold font-mono bg-purple-50 text-[#5e43f3] border border-purple-200/80">
                                {{ $participant->registration_number }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] sm:text-xs font-extrabold {{ $participant->learning_category === 'gim_edukasi' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-sky-50 text-sky-800 border border-sky-200' }}">
                                {{ $participant->category_label }}
                            </span>
                            @if ($participant->is_curated_top10)
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] sm:text-xs font-extrabold bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center gap-1">
                                    <span>⭐</span>
                                    <span>Finalis Top 10</span>
                                </span>
                            @endif
                        </div>
                        <h1 class="text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight truncate">
                            {{ $participant->full_name }}
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-600 mt-0.5 truncate">
                            {{ $participant->school_name }} • {{ $participant->regency_city }}
                        </p>
                    </div>
                </div>

                <!-- Aksi Karya & Bantuan -->
                <div class="w-full sm:w-auto flex sm:flex-col items-stretch sm:items-end justify-between sm:justify-center gap-2 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                    <a 
                        href="{{ $participant->media_link }}" 
                        target="_blank" 
                        rel="noopener noreferrer"
                        class="flex-1 sm:flex-initial min-h-[44px] px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#5e43f3] to-indigo-600 hover:from-indigo-600 hover:to-[#5e43f3] text-white font-bold text-xs sm:text-sm shadow-md shadow-indigo-600/20 transition cursor-pointer flex items-center justify-center gap-2 whitespace-nowrap"
                    >
                        <span>Buka Tautan Karya</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Section 1: Umpan Balik & Catatan Dewan Juri (Konsisten 3 Juri) -->
        <div class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-4">
                <div>
                    <h2 class="text-base sm:text-xl font-extrabold text-slate-900 flex items-center gap-2">
                        <span>💬</span>
                        <span>Umpan Balik &amp; Masukan Dewan Juri</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Catatan evaluasi resmi dari ketiga dewan juri untuk perbaikan dan pengembangan karya Anda.
                    </p>
                </div>
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold self-start sm:self-auto">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>3 Dewan Juri Resmi</span>
                </div>
            </div>

            <!-- Grid 3 Kartu Juri Konsisten -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
                @foreach ($juryReviews as $review)
                    <div class="bg-white rounded-2xl p-4 sm:p-5 border {{ $review['has_comment'] ? 'border-indigo-200/90 shadow-md shadow-indigo-100/50' : 'border-slate-200/80 shadow-xs' }} flex flex-col justify-between transition hover:border-indigo-300">
                        <div>
                            <!-- Header Kartu Juri: Format "Juri X - Nama Juri" -->
                            <div class="flex items-center justify-between gap-2 pb-3 mb-3 border-b border-slate-100">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-8 h-8 rounded-xl {{ $review['has_comment'] ? 'bg-indigo-600 text-white' : 'bg-slate-200 text-slate-600' }} font-extrabold text-xs flex items-center justify-center shrink-0">
                                        J{{ $review['role'] }}
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="text-xs sm:text-sm font-extrabold text-slate-900 truncate" title="{{ $review['display_name'] }}">
                                            {{ $review['display_name'] }}
                                        </h3>
                                        <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider block">
                                            {{ $review['label'] }}
                                        </span>
                                    </div>
                                </div>
                                @if ($review['has_comment'])
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">
                                        Ada Catatan
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 shrink-0">
                                        Belum Ada
                                    </span>
                                @endif
                            </div>

                            <!-- Isi Komentar -->
                            <div class="text-xs sm:text-sm leading-relaxed">
                                @if ($review['has_comment'])
                                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/60 text-slate-800 whitespace-pre-line font-normal italic">
                                        "{{ $review['comment'] }}"
                                    </div>
                                    @if ($review['commented_at'])
                                        <p class="text-[10px] sm:text-[11px] text-slate-400 mt-2 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span>Diperbarui: {{ $review['commented_at']->translatedFormat('d M Y, H:i') }} WITA</span>
                                        </p>
                                    @endif
                                @else
                                    <div class="p-4 rounded-xl bg-slate-50/70 border border-dashed border-slate-200 text-center space-y-1.5">
                                        <div class="text-slate-400 text-lg">⏳</div>
                                        <p class="font-bold text-slate-600 text-xs">Belum ada komentar</p>
                                        <p class="text-[11px] text-slate-400 leading-normal">
                                            Dewan juri sedang menelaah karya Anda dan belum menambahkan catatan evaluasi.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Gambar Terkait dari Juri Ini (jika ada) -->
                        @if ($review['images']->isNotEmpty())
                            <div class="mt-4 pt-3 border-t border-slate-100">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-2">
                                    Lampiran Gambar ({{ $review['images']->count() }}):
                                </span>
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach ($review['images'] as $img)
                                        <a 
                                            href="{{ $img->image_url }}" 
                                            target="_blank" 
                                            rel="noopener noreferrer"
                                            class="block group relative aspect-video rounded-lg overflow-hidden bg-slate-100 border border-slate-200 shadow-2xs"
                                            title="{{ $img->caption ?: $review['display_name'] }}"
                                        >
                                            <img src="{{ $img->image_url }}" alt="{{ $img->caption ?: 'Evaluasi' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                            <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-bold">
                                                Lihat 🔍
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Section 2: Galeri Gambar Evaluasi Dewan Juri -->
        <div class="space-y-4">
            <div>
                <h2 class="text-base sm:text-xl font-extrabold text-slate-900 flex items-center gap-2">
                    <span>🖼️</span>
                    <span>Galeri Berkas Evaluasi Karya</span>
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    Tangkapan layar, dokumen visual, atau bukti penilaian yang diunggah oleh dewan juri untuk karya Anda.
                </p>
            </div>

            @if ($allImages->isEmpty())
                <div class="bg-white rounded-2xl p-6 sm:p-10 border border-slate-200/80 text-center space-y-2 shadow-xs">
                    <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center text-xl mx-auto">
                        📷
                    </div>
                    <h3 class="font-extrabold text-slate-700 text-sm sm:text-base">Belum Ada Gambar Evaluasi</h3>
                    <p class="text-xs sm:text-sm text-slate-400 max-w-sm mx-auto">
                        Dewan juri belum mengunggah gambar atau tangkapan layar pengujian untuk karya Anda.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                    @foreach ($allImages as $img)
                        <div class="bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-xs hover:shadow-md transition space-y-3 p-3 sm:p-4">
                            <a 
                                href="{{ $img->image_url }}" 
                                target="_blank" 
                                rel="noopener noreferrer"
                                class="block relative aspect-video rounded-xl overflow-hidden bg-slate-100 border border-slate-100 group"
                            >
                                <img src="{{ $img->image_url }}" alt="{{ $img->caption ?: 'Gambar Evaluasi' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-bold gap-1">
                                    <span>Buka Gambar Penuh</span>
                                    <span>🔍</span>
                                </div>
                            </a>
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <!-- Label Juri Pengunggah -->
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-purple-50 text-[#5e43f3] border border-purple-200 text-[10px] sm:text-xs font-extrabold">
                                        <span>👤</span>
                                        <span>{{ $img->judge_display_name }}</span>
                                    </span>
                                    <span class="text-[10px] text-slate-400 font-mono">
                                        {{ $img->created_at?->translatedFormat('d M Y') }}
                                    </span>
                                </div>
                                <p class="text-xs text-slate-700 font-medium">
                                    {{ $img->caption ?: 'Tanpa keterangan tambahan' }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</x-layouts.app>
