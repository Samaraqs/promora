@extends('layouts.app')

@section('title', 'Masuk sebagai Penjual - Promora')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8" style="background: linear-gradient(135deg, #FEF2F2 0%, #F3E1E1 100%);">
    <div class="max-w-md w-full space-y-6">

        {{-- Back to home --}}
        <div>
            <a href="{{ url('/') }}" class="inline-flex items-center space-x-2 text-sm text-gray-500 hover:text-gray-700 transition-colors group">
                <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        {{-- Header --}}
        <div class="text-center">
            <a href="{{ url('/') }}" class="text-3xl font-bold" style="color: #DD3015;">Promora</a>
            <h2 class="mt-3 text-2xl font-bold text-gray-800">Masuk sebagai Penjual</h2>
            <p class="mt-2 text-sm text-gray-500">
                Belum punya akun?
                <a href="{{ route('seller.register') }}" class="font-semibold transition-colors" style="color: #DD3015;"
                   onmouseover="this.style.color='#B82010'" onmouseout="this.style.color='#DD3015'">
                    Daftarkan UMKM Anda
                </a>
            </p>
        </div>

        {{-- Form --}}
        <div class="bg-white rounded-2xl shadow-md border p-8" style="border-color: #F3E1E1;">
            <form method="POST" action="{{ route('seller.login') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Alamat Email
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autocomplete="email"
                           class="w-full px-4 py-3 border rounded-xl focus:outline-none transition-all @error('email') border-red-400 bg-red-50 @else border-gray-300 @enderror"
                           onfocus="this.style.borderColor='#DD3015';this.style.boxShadow='0 0 0 3px rgba(221,48,21,0.1)'"
                           onblur="this.style.borderColor='#d1d5db';this.style.boxShadow='none'"
                           placeholder="contoh@email.com">
                    @error('email')
                        <p class="mt-1.5 text-sm text-red-600 flex items-center space-x-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Kata Sandi
                    </label>
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           autocomplete="current-password"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none transition-all"
                           onfocus="this.style.borderColor='#DD3015';this.style.boxShadow='0 0 0 3px rgba(221,48,21,0.1)'"
                           onblur="this.style.borderColor='#d1d5db';this.style.boxShadow='none'"
                           placeholder="Masukkan kata sandi">
                    @error('password')
                        <p class="mt-1.5 text-sm text-red-600 flex items-center space-x-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="w-full text-white font-semibold py-3 px-4 rounded-xl transition-all min-h-[48px] focus:outline-none shadow-sm hover:shadow-md"
                        style="background-color: #DD3015;"
                        onmouseover="this.style.backgroundColor='#B82010'; this.style.transform='translateY(-1px)'"
                        onmouseout="this.style.backgroundColor='#DD3015'; this.style.transform='translateY(0)'">
                    Masuk
                </button>
            </form>
        </div>

        <p class="text-center text-sm text-gray-500">
            Masuk sebagai konsumen?
            <a href="{{ route('consumer.login') }}" class="font-semibold transition-colors" style="color: #DD3015;"
               onmouseover="this.style.color='#B82010'" onmouseout="this.style.color='#DD3015'">
                Klik di sini
            </a>
        </p>
    </div>
</div>
@endsection
