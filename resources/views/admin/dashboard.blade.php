@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header_title', 'Dashboard')

@section('content')
@php
    $activeSlidesCount = $slides->where('is_active', true)->count();
    $inactiveSlidesCount = $slides->where('is_active', false)->count();
    $activePercentage = $totalSlides > 0 ? round(($activeSlidesCount / $totalSlides) * 100) : 0;

    $preset = $settings['theme_style'] ?? 'corporate_light';
    $labels = [
        'corporate_light' => 'Clean Corporate Light',
        'white_purple' => 'White & Purple',
        'corporate_navy' => 'Corporate Navy',
        'emerald_green' => 'Eco Emerald',
        'royal_blue' => 'Royal Blue',
        'dark_slate' => 'Dark Slate & Gold',
        'maroon_gold' => 'Heritage Maroon & Gold',
        'modern_minimalist' => 'Modern Minimalist',
    ];
    $presetLabel = $labels[$preset] ?? ucwords(str_replace('_', ' ', $preset));
    $primaryHex = $settings['theme_primary'] ?? '#1d55cf';
    $bgHex = $settings['theme_bg'] ?? '#f5f7fb';
    $cardBgHex = $settings['theme_card_bg'] ?? '#ffffff';
@endphp

<div class="space-y-5">

    <!-- Section Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5">
        <div class="flex items-center gap-2.5">
            <div class="w-7 h-7 rounded-lg bg-blue-50 border border-blue-100 text-[#1d55cf] flex items-center justify-center shrink-0">
                <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i>
            </div>
            <div>
                <h1 class="font-display font-bold text-sm sm:text-base text-slate-900 leading-tight">Portal Overview</h1>
                <p class="text-[11px] text-slate-400">Ringkasan kartu layanan, tombol aktif, dan konfigurasi tampilan KIW Commercial.</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.slides.create') }}"
               class="px-3 py-1.5 rounded-lg kiw-nav-active text-white text-[11px] font-semibold transition-all hover:opacity-95 inline-flex items-center gap-1.5">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                <span>Tambah Kartu</span>
            </a>
        </div>
    </div>

    <!-- Compact Single-Row Info Cards Strip -->
    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-5 gap-3 items-stretch">

        <!-- Card 1 (Compact Hero): Total Kartu -->
        <div class="col-span-2 sm:col-span-1 kiw-hero-gradient rounded-xl p-3.5 text-white flex flex-col justify-between relative overflow-hidden">
            <div class="absolute -right-6 -top-6 w-20 h-20 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
            <div class="relative z-10 flex items-start justify-between gap-2">
                <div>
                    <div class="text-[10px] font-bold tracking-wider uppercase text-blue-100/90">Total Kartu</div>
                    <div class="font-display text-2xl font-extrabold tracking-tight mt-0.5 leading-none">{{ $totalSlides }}</div>
                </div>
                <a href="{{ route('home') }}" target="_blank"
                   class="px-2 py-0.5 rounded-md bg-white/15 hover:bg-white/25 border border-white/20 text-[10px] font-semibold text-white inline-flex items-center gap-1 transition-colors shrink-0">
                    <span>Live</span>
                    <i data-lucide="arrow-up-right" class="w-2.5 h-2.5"></i>
                </a>
            </div>
            <div class="relative z-10 mt-3 space-y-1.5">
                <div class="w-full h-1 rounded-full bg-white/20 overflow-hidden">
                    <div class="h-full rounded-full bg-white transition-all duration-500" style="width: {{ $activePercentage }}%;"></div>
                </div>
                <div class="flex items-center justify-between text-[10px] text-blue-100/90">
                    <span class="inline-flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        <span>{{ $activeSlidesCount }} tayang</span>
                    </span>
                    <span class="font-bold text-white">{{ $activePercentage }}%</span>
                </div>
            </div>
        </div>

        <!-- Card 2: Kartu Aktif (Amber) -->
        <a href="{{ route('admin.slides.index') }}" class="kiw-kpi-card rounded-xl p-3.5 flex flex-col justify-between group">
            <div class="absolute top-0 left-0 right-0 h-[2.5px] bg-amber-400"></div>
            <div class="flex items-center justify-between">
                <div class="w-6 h-6 rounded-lg bg-amber-50 border border-amber-100 text-amber-500 flex items-center justify-center">
                    <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                </div>
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 ring-3 ring-amber-50"></span>
            </div>
            <div class="mt-2">
                <div class="text-[10px] font-bold tracking-wider uppercase text-slate-400">Kartu Aktif</div>
                <div class="font-display text-xl font-bold text-slate-900 mt-0.5 leading-tight">{{ $activeSlidesCount }}</div>
            </div>
            <div class="mt-2.5">
                <div class="w-full h-1 rounded-full bg-slate-100 overflow-hidden">
                    <div class="h-full rounded-full bg-amber-400" style="width: {{ $activePercentage }}%;"></div>
                </div>
                <div class="text-[10px] text-slate-400 mt-1.5 flex items-center justify-between">
                    <span>{{ $activePercentage }}% dari total</span>
                    <span class="text-amber-600 font-semibold opacity-0 group-hover:opacity-100 transition-opacity">Kelola &rarr;</span>
                </div>
            </div>
        </a>

        <!-- Card 3: Total Tombol (Sky Blue) -->
        <a href="{{ route('admin.slides.index') }}" class="kiw-kpi-card rounded-xl p-3.5 flex flex-col justify-between group">
            <div class="absolute top-0 left-0 right-0 h-[2.5px] bg-sky-400"></div>
            <div class="flex items-center justify-between">
                <div class="w-6 h-6 rounded-lg bg-sky-50 border border-sky-100 text-sky-500 flex items-center justify-center">
                    <i data-lucide="link" class="w-3.5 h-3.5"></i>
                </div>
                <span class="w-1.5 h-1.5 rounded-full bg-sky-400 ring-3 ring-sky-50"></span>
            </div>
            <div class="mt-2">
                <div class="text-[10px] font-bold tracking-wider uppercase text-slate-400">Tombol Layanan</div>
                <div class="font-display text-xl font-bold text-slate-900 mt-0.5 leading-tight">{{ $totalItems }}</div>
            </div>
            <div class="mt-2.5">
                <div class="w-full h-1 rounded-full bg-slate-100 overflow-hidden">
                    <div class="h-full rounded-full bg-sky-400" style="width: {{ $totalItems > 0 ? min(100, $totalItems * 10) : 0 }}%;"></div>
                </div>
                <div class="text-[10px] text-slate-400 mt-1.5 flex items-center justify-between">
                    <span>Tautan aktif</span>
                    <span class="text-sky-600 font-semibold opacity-0 group-hover:opacity-100 transition-opacity">Lihat &rarr;</span>
                </div>
            </div>
        </a>

        <!-- Card 4: Tema & Warna (Emerald) -->
        <a href="{{ route('admin.settings.index') }}" class="kiw-kpi-card rounded-xl p-3.5 flex flex-col justify-between group">
            <div class="absolute top-0 left-0 right-0 h-[2.5px] bg-emerald-400"></div>
            <div class="flex items-center justify-between">
                <div class="w-6 h-6 rounded-lg bg-emerald-50 border border-emerald-100 text-emerald-500 flex items-center justify-center">
                    <i data-lucide="palette" class="w-3.5 h-3.5"></i>
                </div>
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 ring-3 ring-emerald-50"></span>
            </div>
            <div class="mt-2">
                <div class="text-[10px] font-bold tracking-wider uppercase text-slate-400">Tema &amp; Warna</div>
                <div class="font-display text-xs font-bold text-slate-900 mt-1 truncate">{{ $presetLabel }}</div>
            </div>
            <div class="mt-2.5">
                <div class="w-full h-1 rounded-full bg-slate-100 overflow-hidden">
                    <div class="h-full rounded-full bg-emerald-400" style="width: 100%;"></div>
                </div>
                <div class="text-[10px] text-slate-400 mt-1.5 flex items-center justify-between">
                    <span class="inline-flex items-center gap-1">
                        <span class="w-2 h-2 rounded-full border border-slate-200" style="background-color: {{ $primaryHex }};"></span>
                        <span class="font-mono">{{ $primaryHex }}</span>
                    </span>
                    <span class="text-emerald-600 font-semibold opacity-0 group-hover:opacity-100 transition-opacity">Ubah &rarr;</span>
                </div>
            </div>
        </a>

        <!-- Card 5: Kartu Nonaktif (Violet) -->
        <a href="{{ route('admin.slides.index') }}" class="kiw-kpi-card rounded-xl p-3.5 flex flex-col justify-between group">
            <div class="absolute top-0 left-0 right-0 h-[2.5px] bg-violet-400"></div>
            <div class="flex items-center justify-between">
                <div class="w-6 h-6 rounded-lg bg-violet-50 border border-violet-100 text-violet-500 flex items-center justify-center">
                    <i data-lucide="eye-off" class="w-3.5 h-3.5"></i>
                </div>
                <span class="w-1.5 h-1.5 rounded-full bg-violet-400 ring-3 ring-violet-50"></span>
            </div>
            <div class="mt-2">
                <div class="text-[10px] font-bold tracking-wider uppercase text-slate-400">Nonaktif</div>
                <div class="font-display text-xl font-bold text-slate-900 mt-0.5 leading-tight">{{ $inactiveSlidesCount }}</div>
            </div>
            <div class="mt-2.5">
                <div class="w-full h-1 rounded-full bg-slate-100 overflow-hidden">
                    @php $inactivePct = $totalSlides > 0 ? round(($inactiveSlidesCount / $totalSlides) * 100) : 0; @endphp
                    <div class="h-full rounded-full bg-violet-400" style="width: {{ $inactivePct }}%;"></div>
                </div>
                <div class="text-[10px] text-slate-400 mt-1.5 flex items-center justify-between">
                    <span>{{ $inactivePct }}% draft</span>
                    <span class="text-violet-600 font-semibold opacity-0 group-hover:opacity-100 transition-opacity">Cek &rarr;</span>
                </div>
            </div>
        </a>

    </div>

    <!-- Bottom Section: Compact 2-Column Panels -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">

        <!-- Left: Daftar Kartu Landing Page (8 cols) -->
        <div class="lg:col-span-8 kiw-surface rounded-xl p-4 sm:p-5 flex flex-col justify-between">
            <div>
            <div class="flex items-center justify-between mb-3.5">
                <div>
                    <h2 class="text-xs sm:text-sm font-bold font-display text-slate-900">Distribusi Kartu &amp; Tombol Layanan</h2>
                    <p class="text-[11px] text-slate-400 mt-0.5">Daftar kartu yang tampil pada halaman utama KIW Commercial.</p>
                </div>
                <a href="{{ route('admin.slides.index') }}"
                   class="w-7 h-7 rounded-lg border border-slate-200 hover:border-blue-200 hover:bg-blue-50 text-slate-500 hover:text-[#1d55cf] flex items-center justify-center transition-colors"
                   title="Kelola Semua Kartu">
                    <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <div class="space-y-2">
                @forelse($slides as $slide)
                    <div class="px-3 py-2.5 rounded-lg border border-slate-200/75 hover:border-blue-200 bg-slate-50/40 hover:bg-blue-50/20 transition-all flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-7 h-7 rounded-lg bg-blue-50 border border-blue-100 text-[#1d55cf] font-bold flex items-center justify-center text-[11px] shrink-0 font-mono">
                                {{ $slide->order }}
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <h3 class="text-xs font-bold text-slate-900 truncate">{{ $slide->title }}</h3>
                                    @if($slide->is_active)
                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full text-[9px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                            <span class="w-1 h-1 rounded-full bg-emerald-500"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full text-[9px] font-semibold bg-slate-100 text-slate-500">
                                            <span class="w-1 h-1 rounded-full bg-slate-400"></span>
                                            Nonaktif
                                        </span>
                                    @endif
                                </div>
                                <p class="text-[11px] text-slate-400 truncate">{{ $slide->subtitle ?: 'Tanpa subjudul' }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-1.5 shrink-0">
                            <a href="{{ route('admin.slides.items.index', $slide) }}"
                               class="px-2 py-1 rounded-md text-[10px] font-semibold bg-white border border-slate-200/80 text-slate-600 hover:border-blue-300 hover:text-[#1d55cf] transition-colors">
                                {{ $slide->items_count }} Tombol
                            </a>
                            <a href="{{ route('admin.slides.edit', $slide) }}"
                               class="w-7 h-7 rounded-md border border-slate-200/80 bg-white hover:bg-blue-50 text-slate-400 hover:text-[#1d55cf] flex items-center justify-center transition-colors"
                               title="Edit Kartu">
                                <i data-lucide="edit-3" class="w-3 h-3"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 px-4 rounded-lg border border-dashed border-slate-200 bg-slate-50/50 text-slate-500 text-xs space-y-2.5">
                        <p class="text-slate-400">Belum ada kartu dibuat di database.</p>
                        <form action="{{ route('admin.seed.defaults') }}" method="POST" onsubmit="return confirm('Muat data kartu dan tombol bawaan KIW Commercial?')">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 kiw-nav-active text-white rounded-lg font-bold text-[11px] transition-all cursor-pointer">
                                <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                <span>Muat Kartu Bawaan KIW</span>
                            </button>
                        </form>
                    </div>
                @endforelse
            </div>
            </div>

            <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                <span class="text-slate-400">Total {{ $totalSlides }} kartu &amp; {{ $totalItems }} tombol</span>
                <a href="{{ route('admin.slides.create') }}" class="inline-flex items-center gap-1 font-bold text-[#1d55cf] hover:text-[#1649c9]">
                    <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                    <span>Tambah Kartu Baru</span>
                </a>
            </div>
        </div>

        <!-- Right: Ringkasan Status & Konfigurasi Visual (4 cols) -->
        <div class="lg:col-span-4 kiw-surface rounded-xl p-4 sm:p-5 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-xs sm:text-sm font-bold font-display text-slate-900">Ringkasan Visual &amp; Status</h3>
                <span class="w-1.5 h-1.5 rounded-full bg-[#1d55cf]"></span>
            </div>

            <!-- Horizontal Colored Progress Bars -->
            <div class="space-y-2.5">
                @php
                    $avgItems = $totalSlides > 0 ? round($totalItems / $totalSlides, 1) : 0;
                    $maxItems = max(1, $slides->max('items_count') ?? 1);
                @endphp

                <div>
                    <div class="flex items-center justify-between text-[11px] mb-1">
                        <span class="font-medium text-slate-600">Kartu Aktif</span>
                        <span class="font-bold text-slate-800">{{ $activeSlidesCount }}</span>
                    </div>
                    <div class="w-full h-1 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full bg-emerald-400" style="width: {{ $activePercentage }}%;"></div>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between text-[11px] mb-1">
                        <span class="font-medium text-slate-600">Kartu Nonaktif</span>
                        <span class="font-bold text-slate-800">{{ $inactiveSlidesCount }}</span>
                    </div>
                    <div class="w-full h-1 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full bg-slate-400" style="width: {{ $totalSlides > 0 ? round(($inactiveSlidesCount / $totalSlides) * 100) : 0 }}%;"></div>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between text-[11px] mb-1">
                        <span class="font-medium text-slate-600">Total Tombol</span>
                        <span class="font-bold text-slate-800">{{ $totalItems }}</span>
                    </div>
                    <div class="w-full h-1 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full bg-amber-400" style="width: {{ $totalItems > 0 ? min(100, $totalItems * 10) : 0 }}%;"></div>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between text-[11px] mb-1">
                        <span class="font-medium text-slate-600">Rata-rata Tombol / Kartu</span>
                        <span class="font-bold text-slate-800">{{ $avgItems }}</span>
                    </div>
                    <div class="w-full h-1 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full bg-sky-400" style="width: {{ min(100, round(($avgItems / max(1, $maxItems)) * 100)) }}%;"></div>
                    </div>
                </div>
            </div>

            <!-- Active Theme Palette Summary -->
            <div class="pt-3 border-t border-slate-100 space-y-1.5 text-[11px]">
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Palet Tema Aktif</div>
                <div class="flex items-center justify-between py-0.5">
                    <span class="text-slate-500">Preset</span>
                    <span class="font-bold text-slate-800">{{ $presetLabel }}</span>
                </div>
                <div class="flex items-center justify-between py-0.5">
                    <span class="text-slate-500">Aksen Utama</span>
                    <div class="flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded border border-slate-200" style="background-color: {{ $primaryHex }};"></span>
                        <span class="font-mono font-semibold text-slate-700">{{ $primaryHex }}</span>
                    </div>
                </div>
                <div class="flex items-center justify-between py-0.5">
                    <span class="text-slate-500">Kanvas</span>
                    <div class="flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded border border-slate-200" style="background-color: {{ $bgHex }};"></span>
                        <span class="font-mono font-semibold text-slate-700">{{ $bgHex }}</span>
                    </div>
                </div>
                <div class="flex items-center justify-between py-0.5">
                    <span class="text-slate-500">Kartu</span>
                    <div class="flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded border border-slate-200" style="background-color: {{ $cardBgHex }};"></span>
                        <span class="font-mono font-semibold text-slate-700">{{ $cardBgHex }}</span>
                    </div>
                </div>
            </div>

            <a href="{{ route('admin.settings.index') }}"
               class="w-full py-2 px-3 rounded-lg bg-blue-50 hover:bg-blue-100/80 border border-blue-100 text-[#1d55cf] text-[11px] font-bold transition-colors flex items-center justify-center gap-1.5">
                <i data-lucide="sliders" class="w-3.5 h-3.5"></i>
                <span>Sesuaikan Tema &amp; Warna</span>
            </a>
        </div>

    </div>

</div>
@endsection
