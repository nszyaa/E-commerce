<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center gap-10">
                <!-- Logo PaperMe Style -->
                <div class="shrink-0 flex items-center">
                    @php
                        $isAdmin = auth()->check() && auth()->user()->role === 'admin';
                        $homeRoute = $isAdmin ? 'admin.dashboard' : 'books.index';
                    @endphp
                    <a href="{{ route($homeRoute) }}" class="flex items-center group">
                        <span class="text-2xl font-black text-blue-600 tracking-tighter transition group-hover:scale-105">PaperMe</span>
                        @if($isAdmin)
                            <span class="ml-2 px-2 py-0.5 bg-black text-[10px] font-black text-white rounded-md uppercase tracking-widest">Admin</span>
                        @endif
                    </a>
                </div>

                <!-- Navigation Links (Custom Style) -->
                <div class="hidden space-x-2 sm:flex">
                    @if($isAdmin)
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="font-bold border-none">Dashboard</x-nav-link>
                        <x-nav-link :href="route('admin.books')" :active="request()->routeIs('admin.books*')" class="font-bold border-none">Manajemen Buku</x-nav-link>
                        <x-nav-link :href="route('admin.orders')" :active="request()->routeIs('admin.orders*')" class="font-bold border-none">Pesanan Toko</x-nav-link>
                    @else
                        <x-nav-link :href="route('books.index')" :active="request()->routeIs('books.index')" class="font-bold border-none">Katalog</x-nav-link>
                        <x-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.index')" class="font-bold border-none">Pesanan Saya</x-nav-link>
                        
                        <!-- Ikon Keranjang -->
                        <div class="flex items-center ml-4">
                            <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-400 hover:text-blue-600 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                                @php
                                    $cartCount = auth()->check() ? \App\Models\CartItem::whereHas('cart', function($q) { $q->where('user_id', auth()->id()); })->sum('quantity') : 0;
                                @endphp
                                @if($cartCount > 0)
                                    <span class="absolute top-0 right-0 h-4 w-4 bg-red-500 text-white text-[10px] font-bold flex items-center justify-center rounded-full">{{ $cartCount }}</span>
                                @endif
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Bagian Kanan: Nama User (Langsung Link) & Logout -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-6">
                <!-- KLIK DI NAMA LANGSUNG KE PROFIL -->
                <a href="{{ route('profile.edit') }}" class="text-right group">
                    <p class="text-[10px] text-gray-400 font-black uppercase tracking-[0.2em] mb-0.5 group-hover:text-blue-500">
                        {{ auth()->user()->role }}
                    </p>
                    <p class="text-sm font-black text-gray-800 border-b-2 border-transparent group-hover:border-blue-600 group-hover:text-blue-600 transition-all pb-0.5">
                        {{ Auth::user()->name }}
                    </p>
                </a>

                <!-- LOGOUT MINIMALIS -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="p-2.5 bg-gray-50 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all border border-transparent hover:border-red-100">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2 rounded-xl text-gray-400 hover:bg-gray-100 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Menu (Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-gray-100 pb-4">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route($homeRoute)" :active="request()->routeIs($homeRoute)">Dashboard</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')">Edit Profil</x-responsive-nav-link>
        </div>
        <div class="pt-4 pb-1 border-t border-gray-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 text-red-600 font-bold">Log Out</button>
            </form>
        </div>
    </div>
</nav>
