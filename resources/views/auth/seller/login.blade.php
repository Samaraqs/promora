@extends('layouts.app')

@section('title', 'Masuk sebagai Penjual - Promora')

@section('content')
<<<<<<< HEAD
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
=======
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8" style="background-color: #F3E1E1;">
    <div class="max-w-md w-full space-y-8">

        {{-- Header --}}
        <div class="text-center">
            <a href="{{ url('/') }}" class="inline-block text-3xl font-bold min-h-[44px] leading-none pt-2.5" style="color: #DD3015;">Promora</a>
            <h2 class="mt-4 text-2xl font-bold text-gray-800">Masuk sebagai Penjual</h2>
            <p class="mt-2 text-sm text-gray-500">
                Belum punya akun?
                <a href="{{ route('seller.register') }}" class="inline-flex items-center font-medium min-h-[44px] px-1" style="color: #DD3015;">
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
                    Daftarkan UMKM Anda
                </a>
            </p>
        </div>

        {{-- Form --}}
<<<<<<< HEAD
        <div class="bg-white rounded-2xl shadow-md border p-8" style="border-color: #F3E1E1;">
=======
        <div class="bg-white rounded-2xl shadow-sm border p-8" style="border-color: #F3E1E1;">
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
            <form method="POST" action="{{ route('seller.login') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div>
<<<<<<< HEAD
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">
=======
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
                        Alamat Email
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autocomplete="email"
<<<<<<< HEAD
                           class="w-full px-4 py-3 border rounded-xl focus:outline-none transition-all @error('email') border-red-400 bg-red-50 @else border-gray-300 @enderror"
                           onfocus="this.style.borderColor='#DD3015';this.style.boxShadow='0 0 0 3px rgba(221,48,21,0.1)'"
                           onblur="this.style.borderColor='#d1d5db';this.style.boxShadow='none'"
                           placeholder="contoh@email.com">
                    @error('email')
                        <p class="mt-1.5 text-sm text-red-600 flex items-center space-x-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ $message }}</span>
                        </p>
=======
                           class="w-full px-4 py-3 border rounded-lg focus:outline-none transition @error('email') border-red-400 bg-red-50 @else border-gray-300 @enderror"
                           onfocus="this.style.borderColor='#DD3015';this.style.boxShadow='0 0 0 2px rgba(221,48,21,0.2)'"
                           onblur="this.style.borderColor='#d1d5db';this.style.boxShadow='none'"
                           placeholder="contoh@email.com">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
                    @enderror
                </div>

                {{-- Password --}}
                <div>
<<<<<<< HEAD
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">
=======
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
                        Kata Sandi
                    </label>
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           autocomplete="current-password"
<<<<<<< HEAD
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none transition-all"
                           onfocus="this.style.borderColor='#DD3015';this.style.boxShadow='0 0 0 3px rgba(221,48,21,0.1)'"
                           onblur="this.style.borderColor='#d1d5db';this.style.boxShadow='none'"
                           placeholder="Masukkan kata sandi">
                    @error('password')
                        <p class="mt-1.5 text-sm text-red-600 flex items-center space-x-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ $message }}</span>
                        </p>
=======
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none transition"
                           onfocus="this.style.borderColor='#DD3015';this.style.boxShadow='0 0 0 2px rgba(221,48,21,0.2)'"
                           onblur="this.style.borderColor='#d1d5db';this.style.boxShadow='none'"
                           placeholder="Masukkan kata sandi">
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
                    @enderror
                </div>

                {{-- Submit --}}
                <button type="submit"
<<<<<<< HEAD
                        class="w-full text-white font-semibold py-3 px-4 rounded-xl transition-all min-h-[48px] focus:outline-none shadow-sm hover:shadow-md"
                        style="background-color: #DD3015;"
                        onmouseover="this.style.backgroundColor='#B82010'; this.style.transform='translateY(-1px)'"
                        onmouseout="this.style.backgroundColor='#DD3015'; this.style.transform='translateY(0)'">
=======
                        class="w-full text-white font-semibold py-3 px-4 rounded-lg transition-colors min-h-[44px] focus:outline-none"
                        style="background-color: #DD3015;"
                        onmouseover="this.style.backgroundColor='#F30000'"
                        onmouseout="this.style.backgroundColor='#DD3015'">
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
                    Masuk
                </button>
            </form>
        </div>

        <p class="text-center text-sm text-gray-500">
            Masuk sebagai konsumen?
<<<<<<< HEAD
            <a href="{{ route('consumer.login') }}" class="font-semibold transition-colors" style="color: #DD3015;"
               onmouseover="this.style.color='#B82010'" onmouseout="this.style.color='#DD3015'">
=======
            <a href="{{ route('consumer.login') }}" class="inline-flex items-center font-medium min-h-[44px] px-1" style="color: #DD3015;">
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
                Klik di sini
            </a>
        </p>
    </div>
</div>
<<<<<<< HEAD
@endsection
=======
@endsection
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
