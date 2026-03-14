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

    /* ── Outer card wrapper ── */
    .pm-wrapper {
        display: flex;
        align-items: stretch;
        gap: 0;
        background: #ffffff;
        border-radius: 32px;
        box-shadow: 0 8px 48px rgba(0,0,0,0.10);
        overflow: hidden;
        max-width: 860px;
        width: 100%;
    }

    /* ── Book shelf panel ── */
    .pm-shelf {
        display: none;
        width: 320px;
        flex-shrink: 0;
        background: #faf7f3;
        border-right: 1px solid #ede8e0;
        padding: 2.5rem 2rem;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 2rem;
        position: relative;
    }

    @media (min-width: 780px) { .pm-shelf { display: flex; } }

    .shelf-label {
        font-size: 0.68rem;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #b5a898;
        font-weight: 500;
        text-align: center;
    }

    /* ── SVG Book Stack ── */
    .book-stack {
        width: 180px;
        filter: drop-shadow(0 12px 24px rgba(0,0,0,0.12));
    }

    .shelf-tagline {
        font-family: 'Playfair Display', serif;
        font-size: 1rem;
        font-style: italic;
        color: #6b5e52;
        text-align: center;
        line-height: 1.6;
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

    /* ── Fields ── */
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

    /* Override Breeze input */
    .pm-form-panel input[type="text"],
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

    .pm-form-panel input:focus {
        border-color: #c07d3a !important;
        background: #fff !important;
        box-shadow: 0 0 0 3px rgba(192,125,58,0.10) !important;
    }

    .pm-form-panel input::placeholder { color: #c8c0b8 !important; }

    /* ── Footer ── */
    .pm-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 1.5rem;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .pm-login-link {
        font-size: 0.78rem;
        color: #a89e95;
        text-decoration: none;
        transition: color 0.2s;
        border-bottom: 1px dashed #d4cbc3;
        padding-bottom: 1px;
    }

    .pm-login-link:hover { color: #c07d3a; border-bottom-color: #c07d3a; }

    /* Override primary button */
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
    }

    .pm-footer button:hover { background: #3d3530 !important; transform: translateY(-1px) !important; }
    .pm-footer button:active { transform: translateY(0) !important; }
</style>

<div class="pm-page">
    <div class="pm-wrapper">

        {{-- ── Book shelf side panel ── --}}
        <div class="pm-shelf">
            <span class="shelf-label">PaperMe Library</span>

            {{-- Illustrated book stack SVG --}}
            <svg class="book-stack" viewBox="0 0 180 260" fill="none" xmlns="http://www.w3.org/2000/svg">
                {{-- Book 5 (bottom) - wide teal --}}
                <rect x="10" y="222" width="160" height="28" rx="5" fill="#5b8fa8"/>
                <rect x="10" y="222" width="18" height="28" rx="4" fill="#4a7d96"/>
                <rect x="14" y="228" width="10" height="16" rx="2" fill="#7ab3cc" opacity="0.5"/>
                <text x="38" y="241" font-family="DM Sans, sans-serif" font-size="8" fill="white" opacity="0.85" font-weight="500">Design Patterns</text>

                {{-- Book 4 - warm orange --}}
                <rect x="18" y="192" width="148" height="26" rx="5" fill="#d4845a"/>
                <rect x="18" y="192" width="16" height="26" rx="4" fill="#bf7249"/>
                <rect x="22" y="198" width="8" height="14" rx="2" fill="#e8a882" opacity="0.5"/>
                <text x="44" y="209" font-family="DM Sans, sans-serif" font-size="8" fill="white" opacity="0.85" font-weight="500">The Alchemist</text>

                {{-- Book 3 - sage green --}}
                <rect x="24" y="160" width="140" height="28" rx="5" fill="#7a9e7e"/>
                <rect x="24" y="160" width="17" height="28" rx="4" fill="#698a6d"/>
                <rect x="28" y="166" width="9" height="16" rx="2" fill="#9dc0a0" opacity="0.5"/>
                <text x="52" y="178" font-family="DM Sans, sans-serif" font-size="8" fill="white" opacity="0.85" font-weight="500">Atomic Habits</text>

                {{-- Book 2 - dusty rose --}}
                <rect x="16" y="126" width="150" height="30" rx="5" fill="#c49a8a"/>
                <rect x="16" y="126" width="18" height="30" rx="4" fill="#b08070"/>
                <rect x="20" y="133" width="10" height="16" rx="2" fill="#dbb8ac" opacity="0.5"/>
                <text x="44" y="145" font-family="DM Sans, sans-serif" font-size="8" fill="white" opacity="0.85" font-weight="500">Little Women</text>

                {{-- Book 1 (top) - deep navy --}}
                <rect x="28" y="90" width="136" height="32" rx="6" fill="#3d4f6b"/>
                <rect x="28" y="90" width="18" height="32" rx="5" fill="#2e3d56"/>
                <rect x="32" y="97" width="10" height="18" rx="2" fill="#6b85a8" opacity="0.5"/>
                <text x="57" y="107" font-family="DM Sans, sans-serif" font-size="7.5" fill="white" opacity="0.85" font-weight="500">1984 · Orwell</text>

                {{-- Decorative bookmark ribbon on top book --}}
                <rect x="138" y="84" width="8" height="22" rx="2" fill="#e8c97a"/>
                <polygon points="134,106 146,106 142,114" fill="#e8c97a"/>

                {{-- Small plant pot (cozy vibe) --}}
                <ellipse cx="90" cy="76" rx="14" ry="5" fill="#c9b89a" opacity="0.5"/>
                <rect x="80" y="62" width="20" height="16" rx="4" fill="#b5a080"/>
                {{-- leaves --}}
                <ellipse cx="84" cy="55" rx="7" ry="11" fill="#7a9e7e" transform="rotate(-20 84 55)"/>
                <ellipse cx="96" cy="53" rx="6" ry="10" fill="#8fb192" transform="rotate(15 96 53)"/>
                <ellipse cx="90" cy="50" rx="5" ry="9" fill="#6d9070" transform="rotate(0 90 50)"/>

                {{-- Shelf line --}}
                <rect x="0" y="250" width="180" height="4" rx="2" fill="#c9b89a" opacity="0.6"/>
                <rect x="0" y="254" width="180" height="6" rx="2" fill="#b5a080" opacity="0.3"/>
            </svg>

            <p class="shelf-tagline">"Temukan cerita<br>yang mengubah hidupmu."</p>
        </div>

        {{-- ── Register form ── --}}
        <div class="pm-form-panel">

            <div class="pm-brand">Paper<em>Me</em></div>
            <h1 class="pm-heading">Buat Akun</h1>
            <p class="pm-sub">Daftar gratis dan mulai jelajahi ribuan buku.</p>

            <div class="pm-sep"></div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Name --}}
                <div class="pm-field">
                    <label class="pm-label" for="name">Nama Lengkap</label>
                    <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama kamu..." />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                {{-- Email --}}
                <div class="pm-field">
                    <label class="pm-label" for="email">Alamat Email</label>
                    <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="email@kamu.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                {{-- Password --}}
                <div class="pm-field">
                    <label class="pm-label" for="password">Password</label>
                    <x-text-input id="password" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                {{-- Confirm Password --}}
                <div class="pm-field">
                    <label class="pm-label" for="password_confirmation">Konfirmasi Password</label>
                    <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="pm-footer">
                    <a href="{{ route('login') }}" class="pm-login-link">
                        Sudah punya akun?
                    </a>
                    <x-primary-button>
                        {{ __('Daftar Sekarang') }}
                    </x-primary-button>
                </div>

            </form>
        </div>

    </div>
</div>
