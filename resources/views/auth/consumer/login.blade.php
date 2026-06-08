@extends('layouts.app')

@section('title', 'Masuk sebagai Konsumen - Promora')

<<<<<<< HEAD
@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
    .promora-font { font-family: 'Playfair Display', Georgia, serif; }
    @keyframes float1 { 0%,100%{transform:translateY(0) rotate(-5deg)} 50%{transform:translateY(-14px) rotate(-5deg)} }
    @keyframes float2 { 0%,100%{transform:translateY(0) rotate(8deg)} 50%{transform:translateY(-18px) rotate(8deg)} }
    @keyframes float3 { 0%,100%{transform:translateY(0) rotate(-3deg)} 50%{transform:translateY(-12px) rotate(-3deg)} }
    @keyframes float4 { 0%,100%{transform:translateY(0) rotate(10deg)} 50%{transform:translateY(-16px) rotate(10deg)} }
    .f1{animation:float1 3.8s ease-in-out infinite;}
    .f2{animation:float2 4.4s ease-in-out infinite 0.6s;}
    .f3{animation:float3 3.2s ease-in-out infinite 1.1s;}
    .f4{animation:float4 4.8s ease-in-out infinite 0.3s;}
    @keyframes fadeInUp{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:translateY(0)}}
    .fade-up{opacity:0;animation:fadeInUp 0.6s ease forwards;}
    .fade-1{animation-delay:0.05s} .fade-2{animation-delay:0.15s} .fade-3{animation-delay:0.25s} .fade-4{animation-delay:0.35s} .fade-5{animation-delay:0.45s}
    .glass{background:rgba(255,255,255,0.12);backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,0.2);}
    .inp-nice{width:100%;box-sizing:border-box;padding:13px 14px 13px 42px;border:1.5px solid #E8D5C0;border-radius:12px;font-family:'Plus Jakarta Sans',sans-serif;font-size:14px;background:#FFFDF9;color:#3D1A00;outline:none;transition:border-color 0.15s,box-shadow 0.15s;}
    .inp-nice:focus{border-color:#8B3A1A;box-shadow:0 0 0 3px rgba(139,58,26,0.12);}
    .inp-nice::placeholder{color:#C4A882;}
    .btn-main{width:100%;padding:14px;background:linear-gradient(135deg,#8B3A1A,#C04828);color:#FFD970;border:none;border-radius:12px;font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:700;cursor:pointer;transition:all 0.2s;box-shadow:0 6px 20px rgba(139,58,26,0.3);}
    .btn-main:hover{transform:translateY(-2px);box-shadow:0 10px 28px rgba(139,58,26,0.4);}
    .shimmer-text{background:linear-gradient(90deg,#FFD970 0%,#FFF3A0 40%,#F5A623 60%,#FFD970 100%);background-size:200% auto;-webkit-background-clip:text;-webkit-text-fill-color:transparent;animation:shimmer 3s linear infinite;}
    @keyframes shimmer{0%{background-position:-200% center}100%{background-position:200% center}}
</style>
@endpush

@section('content')
<div class="flex min-h-screen" style="background: #FDF6EE;">

    {{-- Left Panel - Visual --}}
    <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden flex-col items-center justify-center"
         style="background: linear-gradient(155deg, #6B2308 0%, #A03018 40%, #C04828 70%, #8B3A1A 100%);">

        {{-- Awning stripes top --}}
        <div class="absolute top-0 left-0 right-0 h-2 flex overflow-hidden" aria-hidden="true">
            @for($i = 0; $i < 40; $i++)
                <div class="flex-1" style="background: {{ $i % 2 === 0 ? '#F5A623' : 'rgba(90,20,0,0.5)' }};"></div>
            @endfor
        </div>

        {{-- Subtle grid --}}
        <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 28px 28px;" aria-hidden="true"></div>

        {{-- Floating food --}}
        <div class="absolute top-16 left-12 text-6xl f1 select-none" aria-hidden="true" style="filter:drop-shadow(0 8px 16px rgba(0,0,0,0.3));">🍜</div>
        <div class="absolute top-1/4 right-10 text-5xl f2 select-none" aria-hidden="true" style="filter:drop-shadow(0 8px 16px rgba(0,0,0,0.3));">🍔</div>
        <div class="absolute bottom-1/3 left-10 text-5xl f3 select-none" aria-hidden="true" style="filter:drop-shadow(0 8px 16px rgba(0,0,0,0.3));">🥘</div>
        <div class="absolute bottom-20 right-14 text-4xl f4 select-none" aria-hidden="true" style="filter:drop-shadow(0 8px 16px rgba(0,0,0,0.3));">🍱</div>
        <div class="absolute top-1/2 left-20 text-4xl f2 select-none" aria-hidden="true" style="filter:drop-shadow(0 6px 12px rgba(0,0,0,0.25));">👗</div>
        <div class="absolute top-1/3 right-20 text-3xl f1 select-none" aria-hidden="true" style="filter:drop-shadow(0 6px 12px rgba(0,0,0,0.25));">💆</div>

        {{-- Center content --}}
        <div class="relative z-10 text-center px-10">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full mb-8 glass">
                <span style="font-size:1rem;">🏷️</span>
                <span class="text-xs font-bold tracking-widest" style="color:#FFD970; letter-spacing:0.1em;">PLATFORM PROMO UMKM #1</span>
            </div>

            <h1 class="promora-font shimmer-text mb-3" style="font-size: 4rem; letter-spacing: 0.1em; line-height:1; font-weight:800;">PROMORA</h1>
            <div class="mx-auto mb-6" style="width:80px;height:3px;background:linear-gradient(90deg,transparent,#F5A623,transparent);"></div>

            <p class="text-lg font-semibold mb-3" style="color:#FFE8D0; font-family:'Plus Jakarta Sans',sans-serif;">Selamat datang kembali!</p>
            <p class="text-sm leading-relaxed max-w-xs mx-auto" style="color:rgba(255,232,208,0.7); font-family:'Plus Jakarta Sans',sans-serif;">
                Masuk untuk menemukan promo terbaik dari UMKM lokal favoritmu
            </p>

            <div class="grid grid-cols-3 gap-3 mt-10 max-w-xs mx-auto">
                <div class="glass rounded-xl p-3 text-center">
                    <p class="text-xl font-extrabold promora-font" style="color:#FFD970;">500+</p>
                    <p class="text-xs mt-0.5" style="color:rgba(255,232,208,0.65);">Promo Aktif</p>
                </div>
                <div class="glass rounded-xl p-3 text-center">
                    <p class="text-xl font-extrabold promora-font" style="color:#FFD970;">200+</p>
                    <p class="text-xs mt-0.5" style="color:rgba(255,232,208,0.65);">UMKM</p>
                </div>
                <div class="glass rounded-xl p-3 text-center">
                    <p class="text-xl font-extrabold promora-font" style="color:#FFD970;">10K+</p>
                    <p class="text-xs mt-0.5" style="color:rgba(255,232,208,0.65);">Pengguna</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Right Panel - Form --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center px-6 py-12 sm:px-10" style="background:#FDF6EE;">
        <div class="w-full max-w-md">

            {{-- Mobile header --}}
            <div class="lg:hidden text-center mb-8 fade-up fade-1">
                <a href="{{ url('/') }}" class="promora-font text-3xl font-bold" style="color:#8B3A1A;">Promora</a>
                <p class="text-sm mt-1" style="color:#9B6040; font-family:'Plus Jakarta Sans',sans-serif;">Platform Promo UMKM #1 Indonesia</p>
            </div>

            {{-- Form Card --}}
            <div class="bg-white rounded-3xl p-8 sm:p-10 fade-up fade-2"
                 style="box-shadow: 0 20px 60px rgba(139,58,26,0.12); border: 1px solid #F0DDD0;">

                {{-- Header --}}
                <div class="mb-8 fade-up fade-3">
                    <h2 class="text-2xl font-bold promora-font mb-1" style="color:#3D1A00;">Masuk Sekarang</h2>
                    <p class="text-sm" style="color:#9B6040; font-family:'Plus Jakarta Sans',sans-serif;">
                        Belum punya akun?
                        <a href="{{ route('consumer.register') }}" class="font-bold" style="color:#8B3A1A;"
                           onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">
                            Daftar di sini →
                        </a>
                    </p>
                </div>

                <form method="POST" action="{{ route('consumer.login') }}" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div class="fade-up fade-3">
                        <label for="email" class="block text-sm font-semibold mb-2" style="color:#5C2A00; font-family:'Plus Jakarta Sans',sans-serif;">
                            Alamat Email
                        </label>
                        <div class="relative">
                            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4" fill="none" stroke="#C4A882" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                                   class="inp-nice @error('email') border-red-400 bg-red-50 @enderror"
                                   placeholder="contoh@email.com">
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="fade-up fade-4">
                        <div class="flex justify-between items-center mb-2">
                            <label for="password" class="text-sm font-semibold" style="color:#5C2A00; font-family:'Plus Jakarta Sans',sans-serif;">Kata Sandi</label>
                            <span class="text-xs font-semibold cursor-pointer" style="color:#8B3A1A;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">Lupa sandi?</span>
                        </div>
                        <div class="relative">
                            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4" fill="none" stroke="#C4A882" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            <input type="password" id="password" name="password" required autocomplete="current-password"
                                   class="inp-nice @error('password') border-red-400 @enderror"
                                   placeholder="Masukkan kata sandi">
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remember me --}}
                    <div class="flex items-center gap-2 fade-up fade-4">
                        <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded" style="accent-color:#8B3A1A;">
                        <label for="remember" class="text-sm" style="color:#9B6040; font-family:'Plus Jakarta Sans',sans-serif;">Ingat saya selama 30 hari</label>
                    </div>

                    {{-- Submit --}}
                    <div class="fade-up fade-5 pt-1">
                        <button type="submit" class="btn-main">
                            Masuk ke Promora 🚀
                        </button>
                    </div>
                </form>

                {{-- Divider --}}
                <div class="flex items-center gap-3 my-6 fade-up fade-5">
                    <div class="flex-1 h-px" style="background:#E8D5C0;"></div>
                    <span class="text-xs" style="color:#C4A882; font-family:'Plus Jakarta Sans',sans-serif;">atau masuk sebagai</span>
                    <div class="flex-1 h-px" style="background:#E8D5C0;"></div>
                </div>

                {{-- Switch to Seller --}}
                <div class="text-center fade-up fade-5">
                    <a href="{{ route('seller.login') }}"
                       class="inline-flex items-center gap-2 px-6 py-3 rounded-xl border-2 text-sm font-semibold transition-all"
                       style="border-color:#E8D5C0; color:#8B3A1A; font-family:'Plus Jakarta Sans',sans-serif; background:#fff;"
                       onmouseover="this.style.borderColor='#8B3A1A'; this.style.background='#FDF6EE'"
                       onmouseout="this.style.borderColor='#E8D5C0'; this.style.background='#fff'">
                        🏪 Masuk sebagai Penjual
                    </a>
                </div>
            </div>

            {{-- Category pills --}}
            <div class="flex flex-wrap justify-center gap-2 mt-6 fade-up fade-5">
                @foreach(['🍜 Kuliner', '👗 Fashion', '💆 Kecantikan', '🎁 Hadiah', '🍰 Bakery'] as $tag)
                    <span class="px-3 py-1.5 rounded-full text-xs font-semibold"
                          style="background:#fff; border:1px solid #E8D5C0; color:#8B3A1A; font-family:'Plus Jakarta Sans',sans-serif;">{{ $tag }}</span>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
=======
@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8" style="background-color: #F3E1E1;">
    <div class="max-w-md w-full space-y-8">

        {{-- Header --}}
        <div class="text-center">
            <a href="{{ url('/') }}" class="inline-block text-3xl font-bold min-h-[44px] leading-none pt-2.5" style="color: #DD3015;">Promora</a>
            <h2 class="mt-4 text-2xl font-bold text-gray-800">Masuk sebagai Konsumen</h2>
            <p class="mt-2 text-sm text-gray-500">
                Belum punya akun?
                <a href="{{ route('consumer.register') }}" class="inline-flex items-center font-medium min-h-[44px] px-1" style="color: #DD3015;">
                    Daftar di sini
                </a>
            </p>
        </div>

        {{-- Form --}}
        <div class="bg-white rounded-2xl shadow-sm border p-8" style="border-color: #F3E1E1;">
            <form method="POST" action="{{ route('consumer.login') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                        Alamat Email
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autocomplete="email"
                           class="w-full px-4 py-3 border rounded-lg focus:outline-none transition @error('email') border-red-400 bg-red-50 @else border-gray-300 @enderror"
                           style="focus-ring-color: #DD3015;"
                           onfocus="this.style.borderColor='#DD3015';this.style.boxShadow='0 0 0 2px rgba(221,48,21,0.2)'"
                           onblur="this.style.borderColor='#d1d5db';this.style.boxShadow='none'"
                           placeholder="contoh@email.com">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                        Kata Sandi
                    </label>
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           autocomplete="current-password"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none transition"
                           onfocus="this.style.borderColor='#DD3015';this.style.boxShadow='0 0 0 2px rgba(221,48,21,0.2)'"
                           onblur="this.style.borderColor='#d1d5db';this.style.boxShadow='none'"
                           placeholder="Masukkan kata sandi">
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="w-full text-white font-semibold py-3 px-4 rounded-lg transition-colors min-h-[44px] focus:outline-none"
                        style="background-color: #DD3015;"
                        onmouseover="this.style.backgroundColor='#F30000'"
                        onmouseout="this.style.backgroundColor='#DD3015'">
                    Masuk
                </button>
            </form>
        </div>

        <p class="text-center text-sm text-gray-500">
            Masuk sebagai penjual?
            <a href="{{ route('seller.login') }}" class="inline-flex items-center font-medium min-h-[44px] px-1" style="color: #DD3015;">
                Klik di sini
            </a>
        </p>
    </div>
</div>
@endsection
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
