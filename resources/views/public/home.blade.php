@extends('layouts.app')

@section('title', 'Promora - Temukan Promo UMKM Terbaik di Sekitar Anda')

@push('styles')
<<<<<<< HEAD
<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    .promora-font { font-family: 'Playfair Display', Georgia, serif; }
    .jakarta-font { font-family: 'Plus Jakarta Sans', sans-serif; }

    @keyframes float1 { 0%,100%{transform:translateY(0) rotate(-5deg)} 50%{transform:translateY(-18px) rotate(-5deg)} }
    @keyframes float2 { 0%,100%{transform:translateY(0) rotate(8deg)} 50%{transform:translateY(-22px) rotate(8deg)} }
    @keyframes float3 { 0%,100%{transform:translateY(0) rotate(-3deg)} 50%{transform:translateY(-14px) rotate(-3deg)} }
    @keyframes float4 { 0%,100%{transform:translateY(0) rotate(12deg)} 50%{transform:translateY(-20px) rotate(12deg)} }
    @keyframes float5 { 0%,100%{transform:translateY(0) rotate(-8deg)} 50%{transform:translateY(-16px) rotate(-8deg)} }
    @keyframes float6 { 0%,100%{transform:translateY(0) rotate(4deg)} 50%{transform:translateY(-24px) rotate(4deg)} }
    @keyframes badgePop { 0%{transform:scale(0.8) rotate(-6deg)} 60%{transform:scale(1.08) rotate(-6deg)} 100%{transform:scale(1) rotate(-6deg)} }
    @keyframes shimmer { 0%{background-position:-200% center} 100%{background-position:200% center} }
    @keyframes marquee { 0%{transform:translateX(0)} 100%{transform:translateX(-50%)} }
    @keyframes fadeInUp { from{opacity:0;transform:translateY(28px)} to{opacity:1;transform:translateY(0)} }
    @keyframes pulse-ring { 0%{transform:scale(0.95);opacity:1} 70%{transform:scale(1.15);opacity:0} 100%{transform:scale(0.95);opacity:0} }

    .float-1 { animation: float1 3.8s ease-in-out infinite; }
    .float-2 { animation: float2 4.4s ease-in-out infinite 0.6s; }
    .float-3 { animation: float3 3.2s ease-in-out infinite 1.1s; }
    .float-4 { animation: float4 4.8s ease-in-out infinite 0.3s; }
    .float-5 { animation: float5 3.6s ease-in-out infinite 0.9s; }
    .float-6 { animation: float6 5s ease-in-out infinite 1.4s; }

    .badge-pop { animation: badgePop 0.7s cubic-bezier(.34,1.56,.64,1) both; }

    .shimmer-text {
        background: linear-gradient(90deg, #FFD970 0%, #FFF3A0 40%, #F5A623 60%, #FFD970 100%);
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: shimmer 3s linear infinite;
    }

    .marquee-track { animation: marquee 22s linear infinite; }

    .fade-up { opacity: 0; animation: fadeInUp 0.7s ease forwards; }
    .fade-up-1 { animation-delay: 0.1s; }
    .fade-up-2 { animation-delay: 0.25s; }
    .fade-up-3 { animation-delay: 0.4s; }
    .fade-up-4 { animation-delay: 0.55s; }

    .promo-card-hover {
        transition: transform 0.25s cubic-bezier(.34,1.2,.64,1), box-shadow 0.25s ease;
    }
    .promo-card-hover:hover {
        transform: translateY(-6px) scale(1.01);
        box-shadow: 0 16px 40px rgba(139,58,26,0.15);
    }

    .cat-pill {
        transition: all 0.2s cubic-bezier(.34,1.2,.64,1);
    }
    .cat-pill:hover {
        transform: translateY(-3px) scale(1.04);
    }

    .hero-food-ring {
        position: absolute;
        border-radius: 50%;
        border: 2px dashed rgba(255,217,112,0.25);
        animation: pulse-ring 3s cubic-bezier(.215,.61,.355,1) infinite;
    }

    .glass-card {
        background: rgba(255,255,255,0.12);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.2);
    }
=======
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
    * { font-family: 'Poppins', sans-serif; }

    :root {
        --merah:     #DD3015;
        --merah-cerah: #F30000;
        --kuning:    #FFB800;
        --bg-pink:   #F3E1E1;
        --putih:     #FFFFFF;
        --overlay:   rgba(221, 48, 21, 0.60);
        --merah-dark: #B5250F;
    }

    /* ── Floating Emojis ── */
    @keyframes floatUp {
        0%   { transform: translateY(0px) rotate(0deg); opacity: 0.85; }
        50%  { transform: translateY(-18px) rotate(6deg); opacity: 1; }
        100% { transform: translateY(0px) rotate(0deg); opacity: 0.85; }
    }
    @keyframes floatUpAlt {
        0%   { transform: translateY(0px) rotate(0deg) scale(1); opacity: 0.7; }
        50%  { transform: translateY(-22px) rotate(-8deg) scale(1.1); opacity: 1; }
        100% { transform: translateY(0px) rotate(0deg) scale(1); opacity: 0.7; }
    }
    .float-emoji {
        position: absolute;
        pointer-events: none;
        animation: floatUp 4s ease-in-out infinite;
        user-select: none;
        line-height: 1;
        filter: drop-shadow(0 4px 10px rgba(0,0,0,0.18));
    }
    .float-emoji.alt { animation: floatUpAlt 5s ease-in-out infinite; }
    .float-emoji.slow { animation-duration: 6.5s; }
    .float-emoji.fast { animation-duration: 3s; }

    /* ── Hero gradient ── */
    .hero-bg {
        background: linear-gradient(140deg, #DD3015 0%, #c0250e 55%, #9e1c09 100%);
    }

    /* ── Noise texture overlay ── */
    .hero-bg::before {
        content: '';
        position: absolute; inset: 0;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
        opacity: 0.06;
        pointer-events: none;
    }

    /* ── Shine line top ── */
    .hero-top-line {
        background: linear-gradient(90deg, transparent 0%, #FFB800 30%, #FFD966 50%, #FFB800 70%, transparent 100%);
        height: 3px;
    }

    /* ── Badge pill ── */
    .badge-pill {
        background: rgba(255,184,0,0.18);
        border: 1px solid rgba(255,184,0,0.45);
        color: #FFD966;
        backdrop-filter: blur(4px);
    }

    /* ── CTA buttons ── */
    .btn-masuk {
        background: #FFB800;
        color: #7A1A00;
        border: none;
        font-weight: 700;
        transition: background 0.2s, transform 0.18s, box-shadow 0.2s;
        box-shadow: 0 4px 18px rgba(255,184,0,0.35);
    }
    .btn-masuk:hover {
        background: #FFD255;
        transform: translateY(-3px);
        box-shadow: 0 8px 28px rgba(255,184,0,0.5);
    }
    .btn-daftar {
        background: rgba(255,255,255,0.10);
        color: #fff;
        border: 1.5px solid rgba(255,255,255,0.35);
        font-weight: 600;
        backdrop-filter: blur(6px);
        transition: background 0.2s, transform 0.18s;
    }
    .btn-daftar:hover {
        background: rgba(255,255,255,0.22);
        transform: translateY(-3px);
    }

    /* ── Stats card ── */
    .stat-card {
        background: rgba(255,255,255,0.10);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,0.16);
        border-radius: 16px;
    }

    /* ── Wave separator ── */
    .wave-sep {
        line-height: 0;
        overflow: hidden;
        margin-top: -2px;
    }
    .wave-sep svg { display: block; }

    /* ── Section headings ── */
    .section-title {
        font-size: clamp(1.3rem, 3vw, 1.75rem);
        font-weight: 800;
        color: var(--merah-dark);
        letter-spacing: -0.01em;
    }
    .section-sub { color: #b07070; font-size: 0.875rem; }

    /* ── Promo card ── */
    .promo-card {
        background: var(--putih);
        border-radius: 18px;
        overflow: hidden;
        border: 1.5px solid #f0cece;
        box-shadow: 0 2px 12px rgba(221,48,21,0.06);
        transition: transform 0.22s, box-shadow 0.22s;
    }
    .promo-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 32px rgba(221,48,21,0.14);
    }

    /* ── Hot deal card ── */
    .hot-card {
        background: var(--putih);
        border-radius: 18px;
        overflow: hidden;
        border: 1.5px solid #f0cece;
        box-shadow: 0 2px 12px rgba(221,48,21,0.06);
        transition: transform 0.22s, box-shadow 0.22s;
        position: relative;
    }
    .hot-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 32px rgba(221,48,21,0.16);
    }

    /* ── Discount badge ── */
    .badge-disc {
        background: var(--kuning);
        color: #7A1A00;
        font-weight: 700;
        font-size: 0.7rem;
        padding: 3px 9px;
        border-radius: 99px;
        position: absolute; top: 10px; left: 10px;
    }
    .badge-hot {
        background: var(--merah);
        color: #fff;
        font-weight: 700;
        font-size: 0.7rem;
        padding: 3px 9px;
        border-radius: 99px;
        position: absolute; top: 10px; right: 10px;
    }

    /* ── Category pill ── */
    .cat-pill {
        background: var(--putih);
        border: 1.5px solid #f0cece;
        border-radius: 14px;
        padding: 14px 8px;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        gap: 6px;
        transition: background 0.2s, border-color 0.2s, transform 0.2s;
        cursor: pointer;
        text-decoration: none;
    }
    .cat-pill:hover {
        background: var(--merah);
        border-color: var(--merah);
        transform: translateY(-4px);
    }
    .cat-pill:hover .cat-label { color: #FFD966; }
    .cat-pill:hover .cat-count { color: rgba(255,217,102,0.75); }

    /* ── CTA section ── */
    .cta-section {
        background: linear-gradient(135deg, var(--merah) 0%, #b0200a 100%);
        position: relative; overflow: hidden;
    }

    /* ── View all button ── */
    .btn-view-all {
        display: inline-flex; align-items: center; gap: 6px;
        font-weight: 700; font-size: 0.875rem;
        padding: 11px 28px; border-radius: 12px;
        background: var(--merah); color: var(--putih);
        transition: background 0.2s, transform 0.18s;
        box-shadow: 0 4px 14px rgba(221,48,21,0.3);
    }
    .btn-view-all:hover { background: var(--merah-cerah); transform: translateY(-2px); }
    .btn-view-all.gold {
        background: var(--kuning); color: #7A1A00;
        box-shadow: 0 4px 14px rgba(255,184,0,0.35);
    }
    .btn-view-all.gold:hover { background: #FFD255; }

    /* ── Page background ── */
    body { background: var(--bg-pink); }
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
</style>
@endpush

@section('content')

<<<<<<< HEAD
{{-- ═══════════════════════════════════════════════════════════════════════ --}}
{{-- HERO SECTION                                                            --}}
{{-- ═══════════════════════════════════════════════════════════════════════ --}}
<section class="relative overflow-hidden" style="background: linear-gradient(155deg, #6B2308 0%, #A03018 35%, #C04828 60%, #B84525 100%); min-height: 92vh; display: flex; align-items: center;">

    {{-- Decorative awning stripes --}}
    <div class="absolute top-0 left-0 right-0 h-2 flex overflow-hidden" aria-hidden="true">
        @for($i = 0; $i < 80; $i++)
            <div class="flex-1" style="background: {{ $i % 2 === 0 ? '#F5A623' : 'rgba(90,20,0,0.6)' }};"></div>
        @endfor
    </div>

    {{-- Subtle grid pattern --}}
    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 32px 32px;" aria-hidden="true"></div>

    {{-- Floating big circles bg --}}
    <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full opacity-10" style="background: radial-gradient(circle, #FFD970, transparent);" aria-hidden="true"></div>
    <div class="absolute -bottom-32 -left-32 w-80 h-80 rounded-full opacity-8" style="background: radial-gradient(circle, #F5A623, transparent);" aria-hidden="true"></div>

    {{-- Floating Food Emojis - Left side --}}
    <div class="absolute left-4 sm:left-10 lg:left-20 top-1/4 text-5xl sm:text-6xl lg:text-7xl float-1 select-none" aria-hidden="true" style="filter: drop-shadow(0 8px 16px rgba(0,0,0,0.3));">🍜</div>
    <div class="absolute left-8 sm:left-16 lg:left-32 bottom-1/3 text-4xl sm:text-5xl float-3 select-none" aria-hidden="true" style="filter: drop-shadow(0 8px 16px rgba(0,0,0,0.3));">🥘</div>
    <div class="absolute left-2 sm:left-6 bottom-1/4 text-3xl sm:text-4xl float-5 select-none" aria-hidden="true" style="filter: drop-shadow(0 8px 16px rgba(0,0,0,0.3));">🍱</div>

    {{-- Floating Food Emojis - Right side --}}
    <div class="absolute right-4 sm:right-10 lg:right-20 top-1/4 text-5xl sm:text-6xl lg:text-7xl float-2 select-none" aria-hidden="true" style="filter: drop-shadow(0 8px 16px rgba(0,0,0,0.3));">🍔</div>
    <div class="absolute right-8 sm:right-16 lg:right-28 bottom-1/3 text-4xl sm:text-5xl float-4 select-none" aria-hidden="true" style="filter: drop-shadow(0 8px 16px rgba(0,0,0,0.3));">👗</div>
    <div class="absolute right-2 sm:right-6 top-1/3 text-3xl sm:text-4xl float-6 select-none" aria-hidden="true" style="filter: drop-shadow(0 8px 16px rgba(0,0,0,0.3));">💆</div>

    {{-- Additional scattered emojis for large screens --}}
    <div class="hidden lg:block absolute left-1/4 top-16 text-3xl float-3 select-none" aria-hidden="true" style="filter: drop-shadow(0 4px 8px rgba(0,0,0,0.25));">🧆</div>
    <div class="hidden lg:block absolute right-1/4 bottom-20 text-3xl float-2 select-none" aria-hidden="true" style="filter: drop-shadow(0 4px 8px rgba(0,0,0,0.25));">🎀</div>

    {{-- Main Content --}}
    <div class="relative z-10 w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-28 text-center">

        {{-- Badge --}}
        <div class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full mb-8 fade-up fade-up-1 badge-pop glass-card">
            <span style="font-size: 1.1rem;">🏪</span>
            <span class="text-xs sm:text-sm font-bold tracking-wider" style="color: #FFD970; letter-spacing: 0.08em;">PLATFORM PROMO UMKM #1 INDONESIA</span>
        </div>

        {{-- PROMORA Wordmark --}}
        <div class="mb-4 fade-up fade-up-2">
            <h1 class="promora-font shimmer-text"
                style="font-size: clamp(3.5rem, 13vw, 7rem); letter-spacing: 0.1em; line-height: 1; font-weight: 800;">
                PROMORA
            </h1>
            <div class="mx-auto mt-3 mb-0"
                 style="width: 100px; height: 3px; background: linear-gradient(90deg, transparent, #F5A623, transparent);"></div>
        </div>

        {{-- Tagline --}}
        <div class="fade-up fade-up-3 mb-8">
            <p class="text-xl sm:text-2xl font-semibold mb-3" style="color: #FFE8D0; font-family: 'Plus Jakarta Sans', sans-serif;">
                Satu Platform, Satu Tujuan
            </p>
            <p class="text-sm sm:text-base max-w-xl mx-auto leading-relaxed" style="color: rgba(255,232,208,0.75); font-family: 'Plus Jakarta Sans', sans-serif;">
                Temukan semua promo eksklusif dari usaha lokal terpercaya — kuliner, fashion, hingga jasa. <strong style="color: rgba(255,217,112,0.9);">Hemat lebih banyak, dukung UMKM Indonesia!</strong>
            </p>
        </div>

        {{-- CTA Buttons --}}
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 mb-12 fade-up fade-up-4">
            <a href="{{ route('explore') }}"
               class="w-full sm:w-auto inline-flex items-center justify-center font-bold px-8 py-4 rounded-2xl transition-all shadow-xl min-h-[52px] text-base group"
               style="background: linear-gradient(135deg, #F5A623, #FFD970); color: #5C2A00; letter-spacing: 0.03em; font-family: 'Plus Jakarta Sans', sans-serif; box-shadow: 0 8px 32px rgba(245,166,35,0.4);"
               onmouseover="this.style.transform='translateY(-3px) scale(1.02)'; this.style.boxShadow='0 12px 40px rgba(245,166,35,0.5)'"
               onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 8px 32px rgba(245,166,35,0.4)'">
                <svg class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Jelajahi Promo
            </a>

            <a href="{{ url('/hot-deals') }}"
               class="w-full sm:w-auto inline-flex items-center justify-center font-semibold px-8 py-4 rounded-2xl transition-all min-h-[52px] text-base glass-card"
               style="color: #FFE8D0; font-family: 'Plus Jakarta Sans', sans-serif;"
               onmouseover="this.style.transform='translateY(-3px)'; this.style.background='rgba(255,255,255,0.2)'"
               onmouseout="this.style.transform='translateY(0)'; this.style.background=''">
                🔥 Lihat Hot Deals
            </a>
        </div>

        {{-- Stats row --}}
        <div class="grid grid-cols-3 gap-3 sm:gap-6 max-w-md mx-auto fade-up fade-up-4">
            <div class="glass-card rounded-2xl p-4 sm:p-5">
                <p class="text-2xl sm:text-3xl font-extrabold promora-font" style="color: #FFD970;">500+</p>
                <p class="text-xs mt-1 font-medium" style="color: rgba(255,232,208,0.7);">Promo Aktif</p>
            </div>
            <div class="glass-card rounded-2xl p-4 sm:p-5">
                <p class="text-2xl sm:text-3xl font-extrabold promora-font" style="color: #FFD970;">200+</p>
                <p class="text-xs mt-1 font-medium" style="color: rgba(255,232,208,0.7);">UMKM Terdaftar</p>
            </div>
            <div class="glass-card rounded-2xl p-4 sm:p-5">
                <p class="text-2xl sm:text-3xl font-extrabold promora-font" style="color: #FFD970;">10K+</p>
                <p class="text-xs mt-1 font-medium" style="color: rgba(255,232,208,0.7);">Pengguna Aktif</p>
            </div>
        </div>
    </div>

    {{-- Bottom wave --}}
    <div class="absolute bottom-0 left-0 right-0" style="line-height: 0;" aria-hidden="true">
        <svg viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,40 C360,80 1080,0 1440,40 L1440,80 L0,80 Z" fill="#FDF6EE"/>
        </svg>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════════ --}}
{{-- MARQUEE PROMO TYPES                                                     --}}
{{-- ═══════════════════════════════════════════════════════════════════════ --}}
<div class="overflow-hidden py-5" style="background: #FDF6EE; border-bottom: 1px solid #E8D5C0;">
    <div class="flex marquee-track" style="width: max-content;">
        @foreach(['🍜 Kuliner', '👗 Fashion', '💆 Kecantikan', '🏋️ Olahraga', '📚 Pendidikan', '🎁 Hadiah', '🍰 Kue & Bakery', '🛍️ Belanja', '🚗 Otomotif', '🌿 Herbal', '💻 Elektronik', '✂️ Salon', '🍜 Kuliner', '👗 Fashion', '💆 Kecantikan', '🏋️ Olahraga', '📚 Pendidikan', '🎁 Hadiah', '🍰 Kue & Bakery', '🛍️ Belanja', '🚗 Otomotif', '🌿 Herbal', '💻 Elektronik', '✂️ Salon'] as $item)
            <div class="flex-shrink-0 flex items-center gap-2 mx-6 text-sm font-semibold" style="color: #8B3A1A;">
                <span>{{ $item }}</span>
                <span style="color: #E8D5C0; font-size: 18px;">✦</span>
            </div>
        @endforeach
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════ --}}
{{-- KATEGORI SECTION                                                         --}}
{{-- ═══════════════════════════════════════════════════════════════════════ --}}
@if($categories->count() > 0)
<section class="py-14 sm:py-20" style="background: #FDF6EE;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-10 sm:mb-14">
            <span class="inline-block text-xs font-bold tracking-widest px-3 py-1.5 rounded-full mb-3"
                  style="background: rgba(139,58,26,0.1); color: #8B3A1A; letter-spacing: 0.12em;">KATEGORI</span>
            <h2 class="text-2xl sm:text-3xl font-bold promora-font" style="color: #3D1A00;">Jelajahi Berdasarkan Kategori</h2>
            <p class="text-sm mt-2" style="color: #9B6040; font-family: 'Plus Jakarta Sans', sans-serif;">Pilih kategori yang kamu minati dan temukan promo terbaik</p>
=======
{{-- ════════════════════════════════════════════════════════
     HERO SECTION
════════════════════════════════════════════════════════ --}}
<section class="hero-bg relative min-h-screen flex flex-col justify-center overflow-hidden">

    {{-- Gold shine line top --}}
    <div class="hero-top-line absolute top-0 left-0 right-0 z-10"></div>

    {{-- Floating Emojis --}}
    <span class="float-emoji text-5xl" style="top: 12%; left: 5%; animation-delay: 0s;">🏪</span>
    <span class="float-emoji alt text-4xl" style="top: 22%; left: 88%; animation-delay: 1.2s;">🎉</span>
    <span class="float-emoji slow text-3xl" style="top: 65%; left: 8%; animation-delay: 0.5s;">🛍️</span>
    <span class="float-emoji fast text-4xl" style="top: 75%; left: 82%; animation-delay: 0.8s;">💸</span>
    <span class="float-emoji alt text-3xl" style="top: 40%; left: 92%; animation-delay: 2s;">✨</span>
    <span class="float-emoji slow text-4xl" style="top: 48%; left: 3%; animation-delay: 1.5s;">🔥</span>
    <span class="float-emoji text-3xl" style="top: 85%; left: 45%; animation-delay: 0.3s;">🎁</span>
    <span class="float-emoji alt text-2xl" style="top: 15%; left: 52%; animation-delay: 2.5s;">⭐</span>

    {{-- Decorative circles --}}
    <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full pointer-events-none"
         style="background: rgba(255,184,0,0.09);"></div>
    <div class="absolute -bottom-28 -left-28 w-80 h-80 rounded-full pointer-events-none"
         style="background: rgba(0,0,0,0.08);"></div>
    <div class="absolute top-1/3 left-1/2 w-60 h-60 rounded-full pointer-events-none"
         style="background: rgba(255,255,255,0.03); transform: translate(-50%,-50%);"></div>

    <div class="relative z-10 max-w-2xl mx-auto px-5 sm:px-8 py-20 sm:py-28 text-center">

        {{-- Badge --}}
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full badge-pill text-xs sm:text-sm font-semibold mb-7 tracking-wide">
            🏅 Platform Promo UMKM #1 Indonesia
        </div>

        {{-- Wordmark --}}
        <h1 style="
            font-size: clamp(3.2rem, 12vw, 6rem);
            font-weight: 900;
            color: #FFB800;
            letter-spacing: 0.07em;
            line-height: 1;
            text-shadow: 0 4px 0 rgba(0,0,0,0.18), 0 8px 30px rgba(0,0,0,0.12);
            font-family: 'Poppins', sans-serif;
        ">PROMORA</h1>

        <div class="mx-auto mt-3 mb-6 rounded-full"
             style="width: 72px; height: 3px; background: linear-gradient(90deg, transparent, #FFB800, transparent);"></div>

        {{-- Welcome tagline --}}
        <p class="text-lg sm:text-xl font-600 mb-2" style="color: rgba(255,240,230,0.95); font-weight: 600;">
            Satu Platform, Satu Tujuan
        </p>
        <p class="text-sm sm:text-base leading-relaxed max-w-md mx-auto mb-10"
           style="color: rgba(255,225,210,0.80); font-weight: 400;">
            Temukan Semua Promo di Sekitarmu
        </p>

        {{-- CTA Buttons: Masuk & Daftar --}}
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 mb-14">
            <a href="{{ route('consumer.login') }}"
               class="btn-masuk w-full sm:w-auto inline-flex items-center justify-center px-9 py-3.5 rounded-2xl text-base min-h-[48px]">
                <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
                Masuk
            </a>
            <a href="{{ route('consumer.register') }}"
               class="btn-daftar w-full sm:w-auto inline-flex items-center justify-center px-9 py-3.5 rounded-2xl text-base min-h-[48px]">
                <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
                Daftar Gratis
            </a>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-3 gap-3 max-w-sm mx-auto sm:max-w-md">
            <div class="stat-card py-4 px-2 text-center">
                <p class="text-2xl sm:text-3xl font-extrabold" style="color: #FFB800;">500+</p>
                <p class="text-xs mt-0.5" style="color: rgba(255,225,210,0.7);">Promo Aktif</p>
            </div>
            <div class="stat-card py-4 px-2 text-center">
                <p class="text-2xl sm:text-3xl font-extrabold" style="color: #FFB800;">200+</p>
                <p class="text-xs mt-0.5" style="color: rgba(255,225,210,0.7);">UMKM Terdaftar</p>
            </div>
            <div class="stat-card py-4 px-2 text-center">
                <p class="text-2xl sm:text-3xl font-extrabold" style="color: #FFB800;">10K+</p>
                <p class="text-xs mt-0.5" style="color: rgba(255,225,210,0.7);">Pengguna Aktif</p>
            </div>
        </div>

    </div>

    {{-- Gold shine line bottom --}}
    <div class="hero-top-line absolute bottom-0 left-0 right-0 z-10"></div>
</section>

{{-- Wave separator --}}
<div class="wave-sep" style="background: #DD3015;">
    <svg viewBox="0 0 1440 56" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" width="100%" height="56">
        <path d="M0 56 C360 0 1080 0 1440 56 L1440 56 L0 56 Z" fill="#F3E1E1"/>
    </svg>
</div>

{{-- ════════════════════════════════════════════════════════
     KATEGORI SECTION
════════════════════════════════════════════════════════ --}}
@if($categories->count() > 0)
<section class="py-12 sm:py-16" style="background: #F3E1E1;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-8">
            <h2 class="section-title">Jelajahi Kategori</h2>
            <p class="section-sub mt-1">Pilih kategori favorit Anda dan temukan promo terbaik</p>
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
        </div>

        <div class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-6 gap-3 sm:gap-4">
            @foreach($categories as $category)
<<<<<<< HEAD
                <a href="{{ route('explore', ['category_id' => $category->id]) }}"
                   class="cat-pill group flex flex-col items-center justify-center p-4 sm:p-5 rounded-2xl text-center"
                   style="background: #fff; border: 1.5px solid #E8D5C0; box-shadow: 0 2px 8px rgba(139,58,26,0.06); min-height: 44px;"
                   onmouseover="this.style.background='#8B3A1A'; this.style.borderColor='#8B3A1A'; this.style.boxShadow='0 8px 24px rgba(139,58,26,0.2)'; this.querySelector('.cn').style.color='#FFD970'; this.querySelector('.cc').style.color='rgba(255,217,112,0.7)';"
                   onmouseout="this.style.background='#fff'; this.style.borderColor='#E8D5C0'; this.style.boxShadow='0 2px 8px rgba(139,58,26,0.06)'; this.querySelector('.cn').style.color='#5C2A00'; this.querySelector('.cc').style.color='#9B6040';">
                    <div class="text-3xl sm:text-4xl mb-2" aria-hidden="true">{{ $category->icon ?? '🏷️' }}</div>
                    <span class="cn text-xs sm:text-sm font-semibold leading-tight" style="color: #5C2A00; font-family: 'Plus Jakarta Sans', sans-serif;">{{ $category->name }}</span>
                    <span class="cc mt-1 text-xs" style="color: #9B6040; font-family: 'Plus Jakarta Sans', sans-serif;">{{ $category->promos_count ?? 0 }} promo</span>
                </a>
            @endforeach
        </div>
=======
                <a href="{{ route('explore', ['category_id' => $category->id]) }}" class="cat-pill">
                    <span class="text-3xl leading-none" aria-hidden="true">{{ $category->icon ?? '🏷️' }}</span>
                    <span class="cat-label text-xs font-semibold text-center leading-tight transition-colors" style="color: #7A1A00;">
                        {{ $category->name }}
                    </span>
                    <span class="cat-count text-xs transition-colors" style="color: #b07070;">
                        {{ $category->promos_count ?? 0 }} promo
                    </span>
                </a>
            @endforeach
        </div>

>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
    </div>
</section>
@endif

<<<<<<< HEAD
{{-- ═══════════════════════════════════════════════════════════════════════ --}}
{{-- PROMO TERBARU                                                            --}}
{{-- ═══════════════════════════════════════════════════════════════════════ --}}
<section class="py-14 sm:py-20" style="background: #FFF9F2;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex items-end justify-between mb-10 sm:mb-14">
            <div>
                <span class="inline-block text-xs font-bold tracking-widest px-3 py-1.5 rounded-full mb-3"
                      style="background: rgba(139,58,26,0.1); color: #8B3A1A; letter-spacing: 0.12em;">TERBARU</span>
                <h2 class="text-2xl sm:text-3xl font-bold promora-font" style="color: #3D1A00;">Promo Terbaru</h2>
                <p class="text-sm mt-1" style="color: #9B6040; font-family: 'Plus Jakarta Sans', sans-serif;">Promo terkini dari UMKM lokal pilihan</p>
            </div>
            <a href="{{ route('explore') }}"
               class="flex-shrink-0 inline-flex items-center text-sm font-bold transition-colors min-h-[44px] px-4 py-2 rounded-xl"
               style="color: #8B3A1A; background: rgba(139,58,26,0.08); font-family: 'Plus Jakarta Sans', sans-serif;"
               onmouseover="this.style.background='rgba(139,58,26,0.15)'"
               onmouseout="this.style.background='rgba(139,58,26,0.08)'">
                Lihat Semua →
            </a>
        </div>

        @if($latestPromos->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                @foreach($latestPromos as $promo)
                    @php
                        $isBookmarked = auth()->check()
                            ? $promo->bookmarks()->where('user_id', auth()->id())->exists()
                            : false;
                    @endphp
                    <div class="promo-card-hover" style="border-radius: 20px; overflow: hidden;">
                        <x-promo-card :promo="$promo" :isBookmarked="$isBookmarked" />
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-10">
                <a href="{{ route('explore') }}"
                   class="inline-flex items-center font-bold px-8 py-4 rounded-2xl transition-all shadow-lg min-h-[52px]"
                   style="background: linear-gradient(135deg, #8B3A1A, #C04828); color: #FFD970; letter-spacing: 0.03em; font-family: 'Plus Jakarta Sans', sans-serif; box-shadow: 0 8px 24px rgba(139,58,26,0.3);"
                   onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 12px 32px rgba(139,58,26,0.4)'"
                   onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 24px rgba(139,58,26,0.3)'">
                    Lihat Semua Promo
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
        @else
            <div class="text-center py-20 rounded-3xl" style="background: #fff; border: 2px dashed #E8D5C0;">
                <div class="text-6xl mb-4">🏪</div>
                <h3 class="text-lg font-semibold mb-2 promora-font" style="color: #5C2A00;">Belum ada promo tersedia</h3>
                <p class="text-sm" style="color: #9B6040;">Promo dari UMKM lokal akan segera hadir!</p>
            </div>
        @endif
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════════ --}}
{{-- HOT DEALS SECTION                                                        --}}
{{-- ═══════════════════════════════════════════════════════════════════════ --}}
@if($hotDeals->count() > 0)
<section class="py-14 sm:py-20 relative overflow-hidden" style="background: linear-gradient(180deg, #FDF6EE 0%, #FFE8CC 100%);">

    {{-- Decorative circles --}}
    <div class="absolute -top-16 -right-16 w-72 h-72 rounded-full opacity-25" style="background: radial-gradient(circle, #F5A623, transparent);" aria-hidden="true"></div>
    <div class="absolute -bottom-16 -left-16 w-60 h-60 rounded-full opacity-20" style="background: radial-gradient(circle, #8B3A1A, transparent);" aria-hidden="true"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex items-end justify-between mb-10">
            <div>
                <span class="inline-block text-xs font-bold tracking-widest px-3 py-1.5 rounded-full mb-3"
                      style="background: rgba(245,166,35,0.2); color: #8B3A1A; letter-spacing: 0.12em;">🔥 HOT DEALS</span>
                <h2 class="text-2xl sm:text-3xl font-bold promora-font" style="color: #3D1A00;">Penawaran Terpanas</h2>
                <p class="text-sm mt-1" style="color: #9B6040; font-family: 'Plus Jakarta Sans', sans-serif;">Promo eksklusif yang segera berakhir — jangan sampai ketinggalan!</p>
            </div>
            <a href="{{ url('/hot-deals') }}"
               class="flex-shrink-0 inline-flex items-center text-sm font-bold transition-colors min-h-[44px] px-4 py-2 rounded-xl"
               style="color: #8B3A1A; background: rgba(139,58,26,0.08); font-family: 'Plus Jakarta Sans', sans-serif;"
               onmouseover="this.style.background='rgba(139,58,26,0.15)'"
               onmouseout="this.style.background='rgba(139,58,26,0.08)'">
                Lihat Semua →
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
            @foreach($hotDeals as $promo)
                @php
                    $isBookmarked = auth()->check()
                        ? $promo->bookmarks()->where('user_id', auth()->id())->exists()
                        : false;
                @endphp
                <div class="bg-white rounded-2xl overflow-hidden flex flex-col promo-card-hover"
                     style="border: 1.5px solid #E8D5C0; box-shadow: 0 2px 10px rgba(139,58,26,0.07);">

                    <div class="relative overflow-hidden" style="aspect-ratio: 16/10; background: linear-gradient(135deg, #F5E6D0 0%, #FDEEC7 100%);">
                        @if($promo->poster_image)
                            <img src="{{ asset('storage/' . $promo->poster_image) }}"
                                 alt="{{ $promo->title }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center" style="background: linear-gradient(135deg, #F5E6D0 0%, #FDEEC7 100%);">
                                <span style="font-size: 3.5rem; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));">
                                    @if(isset($promo->category))
                                        {{ $promo->category->icon ?? '🏪' }}
                                    @else
                                        🏪
                                    @endif
                                </span>
                            </div>
                        @endif

                        @if($promo->discount_percentage)
                            <div class="absolute top-3 left-3 text-xs font-bold px-3 py-1.5 rounded-full"
                                 style="background: linear-gradient(135deg, #F5A623, #FFD970); color: #5C2A00; box-shadow: 0 2px 8px rgba(245,166,35,0.4);">
                                {{ number_format($promo->discount_percentage, 0) }}% OFF
                            </div>
                        @endif

                        <div class="absolute top-3 right-3 text-xs font-bold px-2.5 py-1 rounded-full text-white"
                             style="background: linear-gradient(135deg, #8B3A1A, #C04828);">
                            🔥 Hot
                        </div>
                    </div>

                    <div class="p-4 flex flex-col flex-1">
                        <h3 class="font-bold text-sm leading-snug line-clamp-2 mb-1.5" style="color: #3D1A00; font-family: 'Plus Jakarta Sans', sans-serif;">{{ $promo->title }}</h3>
                        <p class="text-xs mb-3 truncate flex items-center" style="color: #9B6040; font-family: 'Plus Jakarta Sans', sans-serif;">
                            <svg class="w-3 h-3 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            {{ $promo->seller->business_name ?? 'Seller' }}
                        </p>
                        <div class="flex-1"></div>
                        <div class="mb-3"><x-countdown :endDate="$promo->end_date" /></div>
                        <div class="flex items-center justify-between pt-3" style="border-top: 1px solid #F0DDD0;">
                            @auth
                                <div x-data="{bookmarked:{{ $isBookmarked ? 'true' : 'false' }},count:{{ $promo->bookmarks_count ?? $promo->bookmarks()->count() }},loading:false,toggle(){if(this.loading)return;this.loading=true;fetch('{{ route('consumer.bookmarks.toggle', $promo) }}',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content,'Accept':'application/json','Content-Type':'application/json'}}).then(r=>r.json()).then(data=>{this.bookmarked=data.bookmarked;this.count=data.count}).catch(()=>{}).finally(()=>{this.loading=false})}}">
                                    <button @click="toggle()" :disabled="loading" class="flex items-center space-x-1 text-xs transition-colors min-h-[44px] px-2 py-1 rounded-lg" :style="bookmarked?'color:#8B3A1A;':'color:#C4A882;'">
                                        <svg class="w-4 h-4" :style="bookmarked?'fill:#8B3A1A;stroke:#8B3A1A;':'fill:none;stroke:currentColor;'" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                                        <span x-text="count" class="font-medium"></span>
                                    </button>
                                </div>
                            @else
                                <a href="{{ route('consumer.login') }}" class="flex items-center space-x-1 text-xs transition-colors min-h-[44px] px-2 py-1 rounded-lg" style="color: #C4A882;">
                                    <svg class="w-4 h-4 fill-none stroke-current" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                                    <span>{{ $promo->bookmarks_count ?? $promo->bookmarks()->count() }}</span>
                                </a>
                            @endauth
                            <a href="{{ route('promos.show', $promo) }}" class="text-xs font-bold min-h-[44px] flex items-center px-3 py-1.5 rounded-xl transition-colors" style="color: #8B3A1A; background: rgba(139,58,26,0.08); font-family: 'Plus Jakarta Sans', sans-serif;" onmouseover="this.style.background='rgba(139,58,26,0.15)'" onmouseout="this.style.background='rgba(139,58,26,0.08)'">Lihat Detail →</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-10">
            <a href="{{ url('/hot-deals') }}"
               class="inline-flex items-center font-bold px-8 py-4 rounded-2xl transition-all shadow-lg min-h-[52px]"
               style="background: linear-gradient(135deg, #F5A623, #FFD970); color: #5C2A00; letter-spacing: 0.03em; font-family: 'Plus Jakarta Sans', sans-serif; box-shadow: 0 8px 24px rgba(245,166,35,0.35);"
               onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 12px 32px rgba(245,166,35,0.5)'"
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 24px rgba(245,166,35,0.35)'">
                🔥 Lihat Semua Hot Deals
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════════════════════════════════ --}}
{{-- HOW IT WORKS                                                             --}}
{{-- ═══════════════════════════════════════════════════════════════════════ --}}
<section class="py-14 sm:py-20" style="background: #fff;">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="inline-block text-xs font-bold tracking-widest px-3 py-1.5 rounded-full mb-3"
                  style="background: rgba(139,58,26,0.1); color: #8B3A1A; letter-spacing: 0.12em;">CARA KERJA</span>
            <h2 class="text-2xl sm:text-3xl font-bold promora-font" style="color: #3D1A00;">Mudah & Cepat</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 sm:gap-8">
            @foreach([
                ['icon' => '🔍', 'step' => '01', 'title' => 'Temukan Promo', 'desc' => 'Jelajahi ratusan promo dari UMKM lokal di sekitarmu. Filter berdasarkan kategori, lokasi, atau diskon.'],
                ['icon' => '🔔', 'step' => '02', 'title' => 'Subscribe Seller', 'desc' => 'Subscribe ke seller favoritmu dan dapatkan notifikasi langsung ketika ada promo baru dari mereka.'],
                ['icon' => '💰', 'step' => '03', 'title' => 'Hemat Lebih Banyak', 'desc' => 'Gunakan promo yang kamu temukan dan hemat lebih banyak sambil mendukung UMKM lokal Indonesia.'],
            ] as $item)
                <div class="text-center p-6 sm:p-8 rounded-3xl relative"
                     style="background: linear-gradient(145deg, #FDF6EE, #FFF9F4); border: 1.5px solid #E8D5C0;">
                    <div class="absolute -top-4 left-1/2 -translate-x-1/2 text-xs font-black px-3 py-1 rounded-full"
                         style="background: linear-gradient(135deg, #8B3A1A, #C04828); color: #FFD970; letter-spacing: 0.08em;">{{ $item['step'] }}</div>
                    <div class="text-5xl sm:text-6xl mb-4 mt-2">{{ $item['icon'] }}</div>
                    <h3 class="font-bold text-lg mb-2 promora-font" style="color: #3D1A00;">{{ $item['title'] }}</h3>
                    <p class="text-sm leading-relaxed" style="color: #9B6040; font-family: 'Plus Jakarta Sans', sans-serif;">{{ $item['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════════ --}}
{{-- CTA SECTION — Guest Only                                                 --}}
{{-- ═══════════════════════════════════════════════════════════════════════ --}}
@guest
<section class="py-16 sm:py-24 relative overflow-hidden"
         style="background: linear-gradient(155deg, #6B2308 0%, #A03018 40%, #C04828 70%, #8B3A1A 100%);">

    {{-- Awning stripes --}}
    <div class="absolute top-0 left-0 right-0 h-2 flex overflow-hidden" aria-hidden="true">
        @for($i = 0; $i < 80; $i++)
            <div class="flex-1" style="background: {{ $i % 2 === 0 ? '#F5A623' : 'rgba(90,20,0,0.5)' }};"></div>
        @endfor
    </div>

    {{-- Floating food bg --}}
    <div class="absolute inset-0 flex items-center justify-around px-8 opacity-8 pointer-events-none" aria-hidden="true">
        <span class="text-8xl float-1">🍜</span>
        <span class="text-7xl float-3">🥘</span>
        <span class="text-8xl float-2">🍱</span>
        <span class="text-7xl float-4">👗</span>
        <span class="text-8xl float-5">💆</span>
    </div>

    <div class="relative z-10 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="text-6xl mb-4">🏪</div>
        <h2 class="text-2xl sm:text-4xl font-bold mb-3 promora-font shimmer-text">
            Punya Usaha Lokal?
        </h2>
        <p class="text-base font-semibold mb-2" style="color: #FFE8D0; font-family: 'Plus Jakarta Sans', sans-serif;">Daftarkan Sekarang — Gratis!</p>
        <p class="text-sm mb-10 leading-relaxed max-w-md mx-auto" style="color: rgba(255,232,208,0.75); font-family: 'Plus Jakarta Sans', sans-serif;">
            Bergabunglah dengan ratusan UMKM yang sudah mempromosikan bisnis mereka di Promora. Mudah, gratis, dan efektif!
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('seller.register') }}"
               class="w-full sm:w-auto inline-flex items-center justify-center font-bold px-8 py-4 rounded-2xl transition-all shadow-xl min-h-[52px]"
               style="background: linear-gradient(135deg, #F5A623, #FFD970); color: #5C2A00; font-family: 'Plus Jakarta Sans', sans-serif; box-shadow: 0 8px 32px rgba(245,166,35,0.4);"
               onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
                🏪 Daftarkan UMKM Saya
            </a>
            <a href="{{ route('consumer.register') }}"
               class="w-full sm:w-auto inline-flex items-center justify-center font-semibold px-8 py-4 rounded-2xl transition-all min-h-[52px] glass-card"
               style="color: #FFE8D0; font-family: 'Plus Jakarta Sans', sans-serif;"
               onmouseover="this.style.transform='translateY(-3px)'; this.style.background='rgba(255,255,255,0.2)'" onmouseout="this.style.transform='translateY(0)'; this.style.background=''">
=======

{{-- ════════════════════════════════════════════════════════
     CTA SECTION — untuk Guest
════════════════════════════════════════════════════════ --}}
@guest
<section class="cta-section py-16 sm:py-20">

    {{-- Decorative blobs --}}
    <div class="absolute -top-14 -right-14 w-64 h-64 rounded-full pointer-events-none"
         style="background: rgba(255,184,0,0.10);"></div>
    <div class="absolute -bottom-14 -left-14 w-64 h-64 rounded-full pointer-events-none"
         style="background: rgba(0,0,0,0.08);"></div>

    {{-- Gold shine line top --}}
    <div class="hero-top-line absolute top-0 left-0 right-0"></div>

    <div class="relative max-w-xl mx-auto px-5 sm:px-8 text-center">

        <div class="text-5xl mb-4">🏪</div>
        <h2 class="text-2xl sm:text-3xl font-extrabold mb-2" style="color: #FFB800; font-family: 'Poppins', sans-serif;">
            Punya Usaha Lokal?
        </h2>
        <p class="text-sm font-semibold mb-2" style="color: rgba(255,240,230,0.95);">Daftarkan Sekarang — Gratis!</p>
        <p class="text-sm mb-10 leading-relaxed" style="color: rgba(255,225,210,0.75);">
            Bergabung bersama ratusan UMKM yang sudah mempromosikan bisnis mereka di Promora.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('seller.register') }}"
               class="btn-masuk w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 rounded-2xl text-base min-h-[48px]">
                Daftarkan UMKM Saya
            </a>
            <a href="{{ route('consumer.register') }}"
               class="btn-daftar w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 rounded-2xl text-base min-h-[48px]">
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
                Daftar sebagai Konsumen
            </a>
        </div>
    </div>
<<<<<<< HEAD
</section>
@endguest

@endsection
=======

    {{-- Gold shine line bottom --}}
    <div class="hero-top-line absolute bottom-0 left-0 right-0"></div>
</section>
@endguest

@endsection
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
