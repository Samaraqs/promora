@extends('layouts.app')

@section('content')
<div class="flex min-h-screen bg-gray-50" x-data="{ sidebarOpen: false }">

    {{-- Mobile sidebar overlay --}}
    <div x-show="sidebarOpen"
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 z-20 bg-black bg-opacity-50 lg:hidden"
         style="display: none;"></div>

    {{-- Sidebar --}}
<<<<<<< HEAD
    <aside class="fixed inset-y-0 left-0 z-30 w-64 bg-white shadow-xl flex flex-col transform transition-transform duration-300 ease-in-out"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           style="top:0;">

        {{-- Sidebar Header --}}
        <div class="flex items-center justify-between h-16 px-6 flex-shrink-0" style="background: linear-gradient(135deg, #DD3015 0%, #B82010 100%);">
            <a href="{{ route('seller.dashboard') }}" class="flex items-center space-x-2">
                <span class="text-xl font-bold text-white">Promora</span>
                <span class="text-xs font-semibold px-2 py-0.5 rounded-full" style="background: rgba(255,255,255,0.2); color: #FFE8D0;">Seller</span>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-white hover:text-red-100 min-h-[44px] min-w-[44px] flex items-center justify-center">
=======
    <aside class="fixed inset-y-0 left-0 z-30 w-64 bg-white shadow-lg transform transition-transform duration-300 ease-in-out
                  -translate-x-full lg:translate-x-0 lg:static lg:inset-0 flex flex-col"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

        {{-- Sidebar Header --}}
        <div class="flex items-center justify-between h-16 px-6 bg-orange-500">
            <a href="{{ route('seller.dashboard') }}" class="flex items-center space-x-2">
                <span class="text-xl font-bold text-white">Promora</span>
                <span class="text-xs text-orange-100 font-medium">Seller</span>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-white hover:text-orange-100 min-h-[44px] min-w-[44px] flex items-center justify-center">
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Seller Info --}}
        @auth
<<<<<<< HEAD
        <div class="px-5 py-4 border-b border-gray-100 flex-shrink-0 bg-red-50">
            <div class="flex items-center space-x-3">
                @if(auth()->user()->sellerProfile && auth()->user()->sellerProfile->logo)
                    <img src="{{ Storage::url(auth()->user()->sellerProfile->logo) }}"
                         alt="logo"
                         class="w-10 h-10 rounded-full object-cover border-2 flex-shrink-0"
                         style="border-color: #DD3015;">
                @else
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold text-base flex-shrink-0" style="background: #DD3015;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                @endif
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-800 truncate">{{ auth()->user()->name }}</p>
                    @if(auth()->user()->sellerProfile)
                        <p class="text-xs text-gray-500 truncate">{{ auth()->user()->sellerProfile->business_name }}</p>
                    @else
                        <p class="text-xs text-gray-400">Penjual UMKM</p>
                    @endif
                </div>
            </div>
=======
        <div class="px-6 py-4 border-b border-gray-100">
            <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Akun Penjual</p>
            <p class="text-sm font-semibold text-gray-800 mt-1 truncate">{{ auth()->user()->name }}</p>
            @if(auth()->user()->sellerProfile)
                <p class="text-xs text-gray-500 truncate">{{ auth()->user()->sellerProfile->business_name }}</p>
            @endif
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
        </div>
        @endauth

        {{-- Navigation --}}
<<<<<<< HEAD
        <nav class="px-3 py-4 space-y-0.5 flex-1 overflow-y-auto">

            {{-- Kembali ke Beranda --}}
            <a href="{{ url('/') }}"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors min-h-[44px] text-gray-500 hover:bg-gray-50 hover:text-gray-700 group mb-2">
                <svg class="w-5 h-5 flex-shrink-0 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali ke Beranda</span>
            </a>

            <div class="border-t border-gray-100 my-2"></div>

            <a href="{{ route('seller.dashboard') }}"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors min-h-[44px]
                      {{ request()->routeIs('seller.dashboard') ? 'text-white shadow-sm' : 'text-gray-600 hover:bg-red-50 hover:text-red-600' }}"
               style="{{ request()->routeIs('seller.dashboard') ? 'background-color: #DD3015;' : '' }}">
=======
        <nav class="px-4 py-4 space-y-1 flex-1 overflow-y-auto">
            {{-- Beranda: link ke homepage publik --}}
            <a href="{{ url('/') }}"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors min-h-[44px]
                      {{ request()->is('/') ? 'bg-orange-50 text-orange-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 22V12h6v10"/>
                </svg>
                <span>Beranda</span>
            </a>

            <a href="{{ route('seller.dashboard') }}"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors min-h-[44px]
                      {{ request()->routeIs('seller.dashboard') ? 'bg-orange-50 text-orange-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('seller.promos.index') }}"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors min-h-[44px]
<<<<<<< HEAD
                      {{ request()->routeIs('seller.promos.*') ? 'text-white shadow-sm' : 'text-gray-600 hover:bg-red-50 hover:text-red-600' }}"
               style="{{ request()->routeIs('seller.promos.*') ? 'background-color: #DD3015;' : '' }}">
=======
                      {{ request()->routeIs('seller.promos.*') ? 'bg-orange-50 text-orange-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
                <span>Promo Saya</span>
            </a>

            <a href="{{ route('seller.events.index') }}"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors min-h-[44px]
<<<<<<< HEAD
                      {{ request()->routeIs('seller.events.*') ? 'text-white shadow-sm' : 'text-gray-600 hover:bg-red-50 hover:text-red-600' }}"
               style="{{ request()->routeIs('seller.events.*') ? 'background-color: #DD3015;' : '' }}">
=======
                      {{ request()->routeIs('seller.events.*') ? 'bg-orange-50 text-orange-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>Event Saya</span>
            </a>

            <a href="{{ route('seller.profile') }}"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors min-h-[44px]
<<<<<<< HEAD
                      {{ request()->routeIs('seller.profile') ? 'text-white shadow-sm' : 'text-gray-600 hover:bg-red-50 hover:text-red-600' }}"
               style="{{ request()->routeIs('seller.profile') ? 'background-color: #DD3015;' : '' }}">
=======
                      {{ request()->routeIs('seller.profile') ? 'bg-orange-50 text-orange-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
<<<<<<< HEAD
                <span>Profil Toko</span>
            </a>

            {{-- Divider --}}
            <div class="border-t border-gray-100 my-2"></div>

            {{-- Link ke halaman publik toko --}}
            @auth
            @if(auth()->user()->sellerProfile)
            <a href="{{ route('sellers.show', auth()->user()->sellerProfile->slug ?? auth()->user()->id) }}"
               target="_blank"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors min-h-[44px] text-gray-600 hover:bg-red-50 hover:text-red-600">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                <span>Lihat Halaman Toko</span>
            </a>
            @endif
            @endauth
        </nav>

        {{-- Logout --}}
        <div class="px-3 py-4 border-t border-gray-100 flex-shrink-0">
=======
                <span>Profil</span>
            </a>
        </nav>

        {{-- Logout --}}
        <div class="px-4 py-4 border-t border-gray-100 flex-shrink-0">
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
            <form method="POST" action="{{ route('seller.logout') }}">
                @csrf
                <button type="submit"
                        class="flex items-center space-x-3 w-full px-3 py-2.5 rounded-lg text-sm font-medium text-red-500 hover:bg-red-50 transition-colors min-h-[44px]">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
<<<<<<< HEAD
    <div class="flex-1 flex flex-col min-w-0 lg:ml-64">

        {{-- Top bar (mobile) --}}
        <div class="lg:hidden flex items-center justify-between h-16 px-4 bg-white shadow-sm border-b border-gray-200 sticky top-0 z-10">
            <button @click="sidebarOpen = true"
                    class="min-h-[44px] min-w-[44px] flex items-center justify-center rounded-lg"
                    style="color: #DD3015;">
=======
    <div class="flex-1 flex flex-col min-w-0 lg:ml-0">

        {{-- Top bar (mobile) --}}
        <div class="lg:hidden flex items-center justify-between h-16 px-4 bg-white shadow-sm border-b border-gray-200">
            <button @click="sidebarOpen = true"
                    class="text-gray-600 hover:text-orange-500 min-h-[44px] min-w-[44px] flex items-center justify-center">
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
<<<<<<< HEAD
            <span class="text-lg font-bold" style="color: #DD3015;">Promora Seller</span>
            <a href="{{ url('/') }}" class="min-h-[44px] min-w-[44px] flex items-center justify-center text-gray-400 hover:text-gray-600" title="Kembali ke Beranda">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </a>
=======
            <span class="text-lg font-bold text-orange-500">Promora Seller</span>
            <div class="w-10"></div>
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
<<<<<<< HEAD
            <div class="mx-4 mt-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center space-x-2" role="alert">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('success') }}</span>
=======
            <div class="mx-4 mt-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg" role="alert">
                {{ session('success') }}
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
            </div>
        @endif

        @if(session('error'))
<<<<<<< HEAD
            <div class="mx-4 mt-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex items-center space-x-2" role="alert">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('error') }}</span>
=======
            <div class="mx-4 mt-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg" role="alert">
                {{ session('error') }}
>>>>>>> 45372f182fd9396c02159e52bc6b09341316ec70
            </div>
        @endif

        {{-- Page Content --}}
        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>
    </div>
</div>
@endsection

@stack('seller_scripts')
