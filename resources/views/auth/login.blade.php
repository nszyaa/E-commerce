<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;1,400&family=DM+Sans:wght@300;400;500;600&display=swap');

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    .pm-page {
        min-height: 100vh;
        background: #f0ebe3;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'DM Sans', sans-serif;
        padding: 2rem 1rem;
    }

    .pm-wrapper {
        display: flex;
        align-items: stretch;
        background: #ffffff;
        border-radius: 32px;
        box-shadow: 0 8px 48px rgba(0,0,0,0.10);
        overflow: hidden;
        max-width: 820px;
        width: 100%;
    }

    /* ── Book panel ── */
    .pm-shelf {
        display: none;
        width: 300px;
        flex-shrink: 0;
        background: #faf7f3;
        border-right: 1px solid #ede8e0;
        padding: 2.5rem 2rem;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 1.75rem;
    }

    @media (min-width: 720px) { .pm-shelf { display: flex; } }

    .shelf-label {
        font-size: 0.68rem;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #b5a898;
        font-weight: 500;
        text-align: center;
    }

    .book-stack { width: 160px; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.11)); }

    .shelf-tagline {
        font-family: 'Playfair Display', serif;
        font-size: 0.95rem;
        font-style: italic;
        color: #6b5e52;
        text-align: center;
        line-height: 1.65;
    }

    /* ── Form panel ── */
    .pm-form-panel {
        flex: 1;
        padding: 2.75rem 2.25rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .pm-brand {
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
        color: #1a1714;
        margin-bottom: 0.25rem;
        letter-spacing: -0.02em;
    }
    .pm-brand em { font-style: italic; color: #c07d3a; }

    .pm-heading {
        font-family: 'Playfair Display', serif;
        font-size: 1.45rem;
        font-weight: 600;
        color: #1a1714;
        margin-bottom: 0.3rem;
    }

    .pm-sub {
        font-size: 0.8rem;
        color: #a89e95;
        margin-bottom: 1.75rem;
    }

    .pm-sep {
        height: 1px;
        background: #ede8e0;
        border-radius: 99px;
        margin-bottom: 1.6rem;
    }

    .pm-field { margin-bottom: 1.1rem; }

    .pm-label {
        display: block;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #7a6f68;
        margin-bottom: 0.4rem;
    }

    .pm-form-panel input[type="email"],
    .pm-form-panel input[type="password"] {
        width: 100% !important;
        padding: 0.7rem 1rem !important;
        border: 1.5px solid #e5dfd8 !important;
        border-radius: 14px !important;
        background: #faf7f3 !important;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 0.88rem !important;
        color: #1a1714 !important;
        outline: none !important;
        transition: border-color 0.2s, box-shadow 0.2s, background 0.2s !important;
        box-shadow: none !important;
    }

    .pm-form-panel input[type="email"]:focus,
    .pm-form-panel input[type="password"]:focus {
        border-color: #c07d3a !important;
        background: #fff !important;
        box-shadow: 0 0 0 3px rgba(192,125,58,0.10) !important;
    }

    .pm-form-panel input::placeholder { color: #c8c0b8 !important; }

    /* Remember me */
    .pm-remember {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 0.25rem;
    }

    .pm-remember input[type="checkbox"] {
        width: 16px !important;
        height: 16px !important;
        border-radius: 5px !important;
        border: 1.5px solid #d4cbc3 !important;
        background: #faf7f3 !important;
        accent-color: #c07d3a;
        cursor: pointer;
        padding: 0 !important;
        flex-shrink: 0;
    }

    .pm-remember-label {
        font-size: 0.78rem;
        color: #9c9289;
        cursor: pointer;
        user-select: none;
    }

    /* Footer row */
    .pm-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 1.6rem;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .pm-footer-links {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
    }

    .pm-link {
        font-size: 0.78rem;
        color: #a89e95;
        text-decoration: none;
        border-bottom: 1px dashed #d4cbc3;
        padding-bottom: 1px;
        transition: color 0.2s, border-color 0.2s;
        width: fit-content;
    }

    .pm-link:hover { color: #c07d3a; border-bottom-color: #c07d3a; }

    /* Button */
    .pm-footer button,
    .pm-footer [type="submit"] {
        background: #1a1714 !important;
        color: #faf7f3 !important;
        border: none !important;
        padding: 0.7rem 1.6rem !important;
        border-radius: 14px !important;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 0.78rem !important;
        font-weight: 600 !important;
        letter-spacing: 0.07em !important;
        text-transform: uppercase !important;
        cursor: pointer !important;
        transition: background 0.2s, transform 0.15s !important;
        box-shadow: 0 4px 14px rgba(26,23,20,0.18) !important;
        white-space: nowrap;
    }

    .pm-footer button:hover { background: #3d3530 !important; transform: translateY(-1px) !important; }
    .pm-footer button:active { transform: translateY(0) !important; }
</style>

<div class="pm-page">
    <div class="pm-wrapper">

        {{-- ── Book shelf panel ── --}}
        <div class="pm-shelf">
            <span class="shelf-label">PaperMe Library</span>

            <svg class="book-stack" viewBox="0 0 160 270" fill="none" xmlns="http://www.w3.org/2000/svg">
                {{-- Hanging lamp --}}
                <line x1="80" y1="0" x2="80" y2="18" stroke="#c9b89a" stroke-width="1.5"/>
                <ellipse cx="80" cy="26" rx="18" ry="9" fill="#f5e6c0" opacity="0.9"/>
                <path d="M62 26 Q80 52 98 26" fill="#f5e6c0" opacity="0.7"/>
                <ellipse cx="80" cy="26" rx="18" ry="9" fill="none" stroke="#e8c97a" stroke-width="1"/>
                {{-- light glow --}}
                <ellipse cx="80" cy="50" rx="28" ry="14" fill="#f5e6c0" opacity="0.18"/>

                {{-- Book 5 (bottom wide) --}}
                <rect x="5" y="228" width="150" height="26" rx="5" fill="#5b8fa8"/>
                <rect x="5" y="228" width="16" height="26" rx="4" fill="#4a7d96"/>
                <rect x="8"  y="234" width="9"  height="14" rx="2" fill="#7ab3cc" opacity="0.45"/>
                <text x="30" y="245" font-family="DM Sans,sans-serif" font-size="7.5" fill="white" opacity="0.85" font-weight="500">Design Patterns</text>

                {{-- Book 4 --}}
                <rect x="12" y="200" width="140" height="24" rx="5" fill="#d4845a"/>
                <rect x="12" y="200" width="15" height="24" rx="4" fill="#bf7249"/>
                <rect x="15" y="206" width="8"  height="12" rx="2" fill="#e8a882" opacity="0.45"/>
                <text x="36" y="216" font-family="DM Sans,sans-serif" font-size="7.5" fill="white" opacity="0.85" font-weight="500">The Alchemist</text>

                {{-- Book 3 --}}
                <rect x="18" y="170" width="132" height="26" rx="5" fill="#7a9e7e"/>
                <rect x="18" y="170" width="15" height="26" rx="4" fill="#698a6d"/>
                <rect x="21" y="176" width="8"  height="14" rx="2" fill="#9dc0a0" opacity="0.45"/>
                <text x="42" y="187" font-family="DM Sans,sans-serif" font-size="7.5" fill="white" opacity="0.85" font-weight="500">Atomic Habits</text>

                {{-- Book 2 --}}
                <rect x="10" y="138" width="144" height="28" rx="5" fill="#c49a8a"/>
                <rect x="10" y="138" width="16" height="28" rx="4" fill="#b08070"/>
                <rect x="13" y="145" width="9"  height="14" rx="2" fill="#dbb8ac" opacity="0.45"/>
                <text x="35" y="156" font-family="DM Sans,sans-serif" font-size="7.5" fill="white" opacity="0.85" font-weight="500">Little Women</text>

                {{-- Book 1 (top) --}}
                <rect x="22" y="104" width="128" height="30" rx="6" fill="#3d4f6b"/>
                <rect x="22" y="104" width="17" height="30" rx="5" fill="#2e3d56"/>
                <rect x="26" y="111" width="9"  height="16" rx="2" fill="#6b85a8" opacity="0.45"/>
                <text x="48" y="123" font-family="DM Sans,sans-serif" font-size="7.5" fill="white" opacity="0.85" font-weight="500">1984 · Orwell</text>

                {{-- Bookmark --}}
                <rect x="128" y="98" width="7" height="20" rx="2" fill="#e8c97a"/>
                <polygon points="125,118 135,118 132,126" fill="#e8c97a"/>

                {{-- Coffee mug --}}
                <rect x="58" y="82" width="24" height="20" rx="5" fill="#e8ddd0"/>
                <path d="M82 88 Q92 88 92 94 Q92 100 82 100" stroke="#d4c8b8" stroke-width="2" fill="none" stroke-linecap="round"/>
                <rect x="62" y="86" width="16" height="4" rx="2" fill="#c07d3a" opacity="0.35"/>
                {{-- steam --}}
                <path d="M66 81 Q68 76 66 71" stroke="#c9b89a" stroke-width="1.2" fill="none" stroke-linecap="round" opacity="0.6"/>
                <path d="M72 80 Q74 74 72 68" stroke="#c9b89a" stroke-width="1.2" fill="none" stroke-linecap="round" opacity="0.6"/>
                <path d="M78 81 Q80 76 78 71" stroke="#c9b89a" stroke-width="1.2" fill="none" stroke-linecap="round" opacity="0.6"/>

                {{-- Shelf --}}
                <rect x="0" y="254" width="160" height="5" rx="2" fill="#c9b89a" opacity="0.55"/>
                <rect x="0" y="259" width="160" height="8" rx="2" fill="#b5a080" opacity="0.28"/>
            </svg>

            <p class="shelf-tagline">"Buku adalah jendela<br>menuju dunia tanpa batas."</p>
        </div>

        {{-- ── Login form ── --}}
        <div class="pm-form-panel">

            <div class="pm-brand">Paper<em>Me</em></div>
            <h1 class="pm-heading">Selamat Datang Kembali</h1>
            <p class="pm-sub">Masuk dan lanjutkan perjalanan membacamu.</p>

            <div class="pm-sep"></div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="pm-field">
                    <label class="pm-label" for="email">Alamat Email</label>
                    <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="email@kamu.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                {{-- Password --}}
                <div class="pm-field">
                    <label class="pm-label" for="password">Password</label>
                    <x-text-input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                {{-- Remember Me --}}
                <div class="pm-remember">
                    <input id="remember_me" type="checkbox" name="remember">
                    <label for="remember_me" class="pm-remember-label">Ingat saya</label>
                </div>

                <div class="pm-footer">
                    <div class="pm-footer-links">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="pm-link">Lupa password?</a>
                        @endif
                        <a href="{{ route('register') }}" class="pm-link">Belum punya akun?</a>
                    </div>

                    <x-primary-button>
                        {{ __('Masuk') }}
                    </x-primary-button>
                </div>

            </form>
        </div>

    </div>
</div>
