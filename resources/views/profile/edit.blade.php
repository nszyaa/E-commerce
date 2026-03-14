<x-admin-layout>
    <x-slot:title>Pengaturan Profil - PaperMe</x-slot:title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap');

        .pm-profile { font-family: 'DM Sans', sans-serif; max-width: 680px; margin: 0 auto; }

        /* ── Header ── */
        .pm-header {
            display: flex; align-items: flex-end; justify-content: space-between;
            flex-wrap: wrap; gap: 0.75rem;
            margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 2px solid #d9d4cc;
        }
        .pm-header-eyebrow {
            font-size: 0.62rem; font-weight: 700; letter-spacing: 0.14em;
            text-transform: uppercase; color: #7a6f68; margin-bottom: 0.3rem;
        }
        .pm-header-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem; font-weight: 700; color: #1a1714; letter-spacing: -0.02em;
        }
        .pm-header-id {
            font-size: 0.62rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase;
            color: #7a6f68; background: #e8e3da; padding: 5px 12px; border-radius: 99px;
        }

        /* ── Section card ── */
        .pm-section {
            background: #ffffff;
            border: 2px solid #d9d4cc;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 1.25rem;
        }

        .pm-section-head {
            display: flex; align-items: center; gap: 0.65rem;
            padding: 1rem 1.5rem;
            background: #eee9e1;
            border-bottom: 2px solid #d9d4cc;
        }
        .pm-section-dot { width: 9px; height: 9px; border-radius: 99px; flex-shrink: 0; }
        .pm-section-title {
            font-size: 0.72rem; font-weight: 700; letter-spacing: 0.1em;
            text-transform: uppercase; color: #3d3530;
        }

        .pm-section-body { padding: 1.75rem 1.5rem; background: #ffffff; }
        .pm-section-desc {
            font-size: 0.82rem; color: #6b6058; line-height: 1.7;
            margin-bottom: 1.5rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid #ede8e0;
        }

        /* ── Danger section ── */
        .pm-danger-section {
            background: #ffffff;
            border: 2px solid #e8c8c0;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 1.25rem;
        }
        .pm-danger-head {
            display: flex; align-items: center; gap: 0.65rem;
            padding: 1rem 1.5rem;
            background: #f9edea;
            border-bottom: 2px solid #e8c8c0;
        }
        .pm-danger-title {
            font-size: 0.72rem; font-weight: 700; letter-spacing: 0.1em;
            text-transform: uppercase; color: #a03020;
        }
        .pm-danger-body { padding: 1.75rem 1.5rem; background: #ffffff; }
        .pm-danger-desc {
            font-size: 0.82rem; color: #8a4840; line-height: 1.7;
            margin-bottom: 1.5rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid #f0d8d4;
        }

        /* ── Form overrides (Breeze) ── */
        /* All inputs */
        .pm-form input[type="text"],
        .pm-form input[type="email"],
        .pm-form input[type="password"] {
            background: #f7f4f0 !important;
            border: 2px solid #c8c2b8 !important;
            border-radius: 12px !important;
            padding: 0.7rem 1rem !important;
            font-family: 'DM Sans', sans-serif !important;
            font-size: 0.88rem !important;
            color: #1a1714 !important;
            outline: none !important;
            box-shadow: none !important;
            width: 100% !important;
            transition: border-color 0.2s, background 0.2s !important;
        }
        .pm-form input:focus {
            border-color: #c07d3a !important;
            background: #fff !important;
            box-shadow: 0 0 0 3px rgba(192,125,58,0.12) !important;
        }

        /* Labels */
        .pm-form label {
            display: block !important;
            font-size: 0.68rem !important;
            font-weight: 700 !important;
            letter-spacing: 0.09em !important;
            text-transform: uppercase !important;
            color: #3d3530 !important;
            margin-bottom: 0.4rem !important;
        }

        /* Submit buttons */
        .pm-form button[type="submit"] {
            background: #1a1714 !important;
            color: #f7f4f0 !important;
            border: none !important;
            border-radius: 12px !important;
            padding: 0.7rem 1.75rem !important;
            font-family: 'DM Sans', sans-serif !important;
            font-size: 0.75rem !important;
            font-weight: 700 !important;
            letter-spacing: 0.08em !important;
            text-transform: uppercase !important;
            cursor: pointer !important;
            box-shadow: 0 4px 12px rgba(26,23,20,0.18) !important;
            transition: background 0.2s, transform 0.15s !important;
        }
        .pm-form button[type="submit"]:hover {
            background: #3d3530 !important;
            transform: translateY(-1px) !important;
        }

        /* Validation error text */
        .pm-form .text-red-600,
        .pm-form p.text-sm.text-red-600 {
            font-size: 0.72rem !important;
            color: #b03020 !important;
        }

        /* "Saved" confirmation text */
        .pm-form p.text-sm.text-gray-600,
        .pm-form p[x-show] {
            font-size: 0.72rem !important;
            color: #5a7a50 !important;
        }

        /* Danger form buttons */
        .pm-danger-form button {
            font-family: 'DM Sans', sans-serif !important;
            font-size: 0.73rem !important;
            font-weight: 700 !important;
            letter-spacing: 0.07em !important;
            text-transform: uppercase !important;
            border-radius: 12px !important;
            padding: 0.65rem 1.3rem !important;
            cursor: pointer !important;
            transition: background 0.2s, color 0.2s !important;
            border: none !important;
        }
        /* The trigger button (not type=submit, usually type=button or no type) */
        .pm-danger-form button[type="button"],
        .pm-danger-form button:not([type="submit"]) {
            background: #f0dbd8 !important;
            color: #a03020 !important;
        }
        .pm-danger-form button[type="button"]:hover {
            background: #e05252 !important;
            color: #fff !important;
        }
        /* Modal confirm/submit */
        .pm-danger-form button[type="submit"] {
            background: #b03020 !important;
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(176,48,32,0.2) !important;
        }
        .pm-danger-form button[type="submit"]:hover {
            background: #8a2418 !important;
        }
    </style>

    <div class="pm-profile">

        {{-- Header --}}
        <div class="pm-header">
            <div>
                <div class="pm-header-eyebrow">PaperMe · Akun</div>
                <h1 class="pm-header-title">Profil Kamu</h1>
            </div>
            <span class="pm-header-id hidden sm:inline">ID #{{ auth()->id() }}</span>
        </div>

        {{-- Informasi Dasar --}}
        <div class="pm-section">
            <div class="pm-section-head">
                <span class="pm-section-dot" style="background:#c07d3a"></span>
                <span class="pm-section-title">Informasi Dasar</span>
            </div>
            <div class="pm-section-body">
                <p class="pm-section-desc">Perbarui identitas akun dan alamat email resmi kamu untuk keperluan transaksi.</p>
                <div class="pm-form">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>
        </div>

        {{-- Keamanan Akun --}}
        <div class="pm-section">
            <div class="pm-section-head">
                <span class="pm-section-dot" style="background:#1a1714"></span>
                <span class="pm-section-title">Keamanan Akun</span>
            </div>
            <div class="pm-section-body">
                <p class="pm-section-desc">Ganti password secara berkala untuk menjaga keamanan koleksi buku dan data transaksimu.</p>
                <div class="pm-form">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>

        {{-- Zona Berbahaya --}}
        <div class="pm-danger-section">
            <div class="pm-danger-head">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" style="color:#a03020" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <span class="pm-danger-title">Zona Berbahaya</span>
            </div>
            <div class="pm-danger-body">
                <p class="pm-danger-desc">Tindakan ini tidak bisa dibatalkan. Semua riwayat pesanan dan data keranjang akan dihapus permanen.</p>
                <div class="pm-danger-form">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>

    </div>

</x-admin-layout>