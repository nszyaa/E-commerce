<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'PaperMe' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm border-b sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                
                <!-- Logo & Menu Kiri -->
                <div class="flex items-center gap-8">
                    @php
                        $isAdmin = auth()->check() && auth()->user()->role === 'admin';
                        $homeRoute = $isAdmin ? 'admin.dashboard' : 'books.index';
                    @endphp
                    
                    <a href="{{ route($homeRoute) }}" class="text-xl font-black text-blue-600 tracking-tight flex items-center">
                        PaperMe <span class="text-gray-800 ml-1 text-sm font-bold">{{ $isAdmin ? 'Admin' : '' }}</span>
                    </a>
                    
                    <div class="hidden md:flex items-center space-x-6">
                        <a href="{{ route('books.index') }}" class="text-sm font-bold {{ request()->routeIs('books.*') ? 'text-blue-600' : 'text-gray-500 hover:text-blue-600' }}">Katalog</a>
                        <a href="{{ route('orders.index') }}" class="text-sm font-bold {{ request()->routeIs('orders.*') ? 'text-blue-600' : 'text-gray-500 hover:text-blue-600' }}">Pesanan Saya</a>
                        
                        <!-- TOMBOL AKUN SAYA (BARU) -->
                        <a href="{{ route('profile.edit') }}" class="text-sm font-bold {{ request()->routeIs('profile.*') ? 'text-blue-600' : 'text-gray-500 hover:text-blue-600' }}">Akun Saya</a>
                        
                        <!-- Ikon Keranjang -->
                        <a href="{{ route('cart.index') }}" class="relative text-gray-500 hover:text-blue-600 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Profil & Logout (Pojok Kanan) -->
                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest leading-none">
                            {{ strtoupper(auth()->user()->role) }}
                        </p>
                        <p class="text-sm font-bold text-gray-800 leading-none">
                            {{ auth()->user()->name }}
                        </p>
                    </div>

                    <!-- Logout (Ikon Pintu) -->
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="p-2 text-gray-400 hover:text-red-600 transition" title="Logout">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

</body>
</html>
