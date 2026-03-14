<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'PaperMe' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;1,400&family=DM+Sans:wght@300;400;500;600&display=swap');

        /* ── Reset & base ── */
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: #f0ebe3; margin: 0; }

        /* ══════════════════════════════════════════
           NAVBAR
        ══════════════════════════════════════════ */
        .pm-nav {
            background: #ffffff;
            border-bottom: 1px solid #ede8e0;
            position: sticky;
            top: 0;
            z-index: 50;
            /* Subtle bottom shadow for depth */
            box-shadow: 0 1px 0 #ede8e0, 0 4px 16px rgba(26,23,20,0.04);
        }

        .pm-nav-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1.75rem;
            height: 62px;
            display: flex;
            align-items: center;
            /* Brand + links on left, user controls on right */
            justify-content: space-between;
            gap: 1rem;
        }

        /* ── Left cluster: brand + nav links ── */
        .pm-nav-left {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            /* shrink so right side always has room */
            min-width: 0;
            flex: 1;
        }

        /* Brand */
        .pm-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            color: #1a1714;
            text-decoration: none;
            letter-spacing: -0.02em;
            display: flex;
            align-items: baseline;
            gap: 0;
            flex-shrink: 0;
            margin-right: 1.25rem;
        }
        .pm-brand em { font-style: italic; color: #c07d3a; }

        .pm-brand-badge {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.58rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #c07d3a;
            background: rgba(192,125,58,0.1);
            border: 1px solid rgba(192,125,58,0.2);
            padding: 2px 7px;
            border-radius: 999px;
            margin-left: 0.4rem;
            align-self: center;
            line-height: 1.6;
        }

        /* Nav links */
        .pm-nav-links {
            display: none;
            align-items: center;
            gap: 0.15rem;
        }
        @media (min-width: 768px) { .pm-nav-links { display: flex; } }

        .pm-nav-link {
            font-size: 0.8rem;
            font-weight: 500;
            color: #8a7e78;
            text-decoration: none;
            padding: 0.42rem 0.9rem;
            border-radius: 10px;
            transition: color 0.18s, background 0.18s;
            white-space: nowrap;
            line-height: 1;
        }
        .pm-nav-link:hover  { color: #1a1714; background: #f3f0eb; }
        .pm-nav-link.active {
            color: #c07d3a;
            background: #faf3ea;
            font-weight: 600;
        }

        /* Cart icon */
        .pm-cart-link {
            position: relative;
            display: flex; align-items: center; justify-content: center;
            width: 36px; height: 36px;
            border-radius: 10px;
            color: #8a7e78;
            text-decoration: none;
            transition: color 0.18s, background 0.18s;
        }
        .pm-cart-link:hover  { color: #1a1714; background: #f3f0eb; }
        .pm-cart-link.active { color: #c07d3a; background: #faf3ea; }

        .pm-cart-badge {
            position: absolute;
            top: 3px; right: 3px;
            min-width: 15px; height: 15px;
            background: #c0392b;
            color: #fff;
            font-size: 8.5px;
            font-weight: 700;
            border-radius: 999px;
            display: flex; align-items: center; justify-content: center;
            padding: 0 3px;
            line-height: 1;
            border: 1.5px solid #fff;
        }

        /* ══════════════════════════════════════════
           RIGHT CLUSTER — always flush to the right
           profile pill + divider + logout
        ══════════════════════════════════════════ */
        .pm-nav-right {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            /* never shrink or wrap */
            flex-shrink: 0;
        }

        /* Thin divider line */
        .pm-nav-sep {
            width: 1px; height: 22px;
            background: #ede8e0;
            border-radius: 999px;
            flex-shrink: 0;
        }

        /* Profile pill — name + role together */
        .pm-user-info {
            display: none;
            text-decoration: none;
            align-items: center;
            gap: 0.55rem;
            padding: 0.35rem 0.75rem 0.35rem 0.45rem;
            border-radius: 999px;
            border: 1px solid #ede8e0;
            background: #faf7f3;
            transition: background 0.18s, border-color 0.18s;
            cursor: pointer;
        }
        @media (min-width: 540px) { .pm-user-info { display: flex; } }
        .pm-user-info:hover { background: #f3ede4; border-color: #ddd6cc; }

        /* Avatar circle */
        .pm-user-avatar {
            width: 26px; height: 26px;
            border-radius: 50%;
            background: linear-gradient(135deg, #c07d3a 0%, #e8c97a 100%);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.65rem; font-weight: 700; color: #fff;
            flex-shrink: 0;
            letter-spacing: 0.02em;
        }

        .pm-user-text { display: flex; flex-direction: column; line-height: 1; }
        .pm-user-role {
            font-size: 0.56rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #c07d3a;
            margin-bottom: 2px;
        }
        .pm-user-name {
            font-size: 0.78rem;
            font-weight: 600;
            color: #1a1714;
            white-space: nowrap;
            max-width: 120px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Logout button */
        .pm-logout-btn {
            display: flex; align-items: center; justify-content: center;
            width: 34px; height: 34px;
            border-radius: 10px;
            background: none; border: none; cursor: pointer;
            color: #b5a898;
            transition: color 0.18s, background 0.18s;
            flex-shrink: 0;
        }
        .pm-logout-btn:hover { color: #c0392b; background: #fdf2f2; }

        /* Auth links (guest) */
        .pm-auth-login {
            font-size: 0.8rem; font-weight: 500; color: #7a6f68;
            text-decoration: none; padding: 0.42rem 0.85rem;
            border-radius: 10px; transition: color 0.18s, background 0.18s;
        }
        .pm-auth-login:hover { color: #1a1714; background: #f3f0eb; }

        .pm-auth-register {
            font-size: 0.78rem; font-weight: 600;
            background: #1a1714; color: #faf7f3;
            text-decoration: none;
            padding: 0.5rem 1.15rem;
            border-radius: 999px;
            transition: background 0.18s, transform 0.15s, box-shadow 0.18s;
            box-shadow: 0 2px 8px rgba(26,23,20,0.15);
            white-space: nowrap;
        }
        .pm-auth-register:hover {
            background: #3d3530;
            transform: translateY(-1px);
            box-shadow: 0 5px 14px rgba(26,23,20,0.2);
        }

        /* ── Main content ── */
        .pm-main {
            max-width: 1280px;
            margin: 0 auto;
            padding: 2.5rem 1.5rem;
        }
    </style>
</head>
<body>

    <nav class="pm-nav">
        <div class="pm-nav-inner">

            {{-- ── LEFT: brand + nav links ── --}}
            <div class="pm-nav-left">
                @php
                    $user = auth()->user();
                    $homeRoute = ($user && $user->role === 'admin') ? 'admin.dashboard' : 'books.index';
                @endphp

                <a href="{{ route($homeRoute) }}" class="pm-brand">
                    Paper<em>Me</em>
                    @if($user && $user->role === 'admin')
                        <span class="pm-brand-badge">Admin</span>
                    @endif
                </a>

                <div class="pm-nav-links">
                    @if($user && $user->role === 'admin')
                        {{-- MENU ADMIN --}}
                        <a href="{{ route('admin.dashboard') }}"
                           class="pm-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('admin.books') }}"
                           class="pm-nav-link {{ request()->routeIs('admin.books*') ? 'active' : '' }}">
                            Manajemen Buku
                        </a>
                        <a href="{{ route('admin.orders') }}"
                           class="pm-nav-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
                            Pesanan Toko
                        </a>
                        <a href="{{ route('admin.users') }}"
                           class="pm-nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                            User List
                        </a>
                    @else
                        {{-- MENU USER --}}
                        <a href="{{ route('books.index') }}"
                           class="pm-nav-link {{ request()->routeIs('books.index') ? 'active' : '' }}">
                            Katalog
                        </a>
                        @if($user)
                            <a href="{{ route('orders.index') }}"
                               class="pm-nav-link {{ request()->routeIs('orders.index') ? 'active' : '' }}">
                                Pesanan Saya
                            </a>

                            {{-- ICON KERANJANG --}}
                            <a href="{{ route('cart.index') }}"
                               class="pm-cart-link {{ request()->routeIs('cart.index') ? 'active' : '' }}"
                               title="Keranjang Belanja">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>

                                @php
                                    $cartCount = \App\Models\CartItem::whereHas('cart', function($q) use ($user) {
                                        $q->where('user_id', $user->id);
                                    })->sum('quantity');
                                @endphp

                                @if($cartCount > 0)
                                    <span class="pm-cart-badge">{{ $cartCount }}</span>
                                @endif
                            </a>
                        @endif
                    @endif
                </div>
            </div>

            {{-- ── RIGHT: profile pill + logout / auth links ── --}}
            <div class="pm-nav-right">
                @if($user)
                    {{-- Profile pill --}}
                    <a href="{{ route('profile.edit') }}" class="pm-user-info">
                        <div class="pm-user-avatar">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div class="pm-user-text">
                            <span class="pm-user-role">{{ $user->role }}</span>
                            <span class="pm-user-name">{{ $user->name }}</span>
                        </div>
                    </a>

                    <div class="pm-nav-sep"></div>

                    {{-- Logout --}}
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="pm-logout-btn" title="Logout">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="pm-auth-login">Masuk</a>
                    <a href="{{ route('register') }}" class="pm-auth-register">Daftar</a>
                @endif
            </div>

        </div>
    </nav>

    <main>
        <div class="pm-main">
            {{ $slot }}
        </div>
    </main>

    @stack('scripts')
</body>
</html>