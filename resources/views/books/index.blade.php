<x-admin-layout>
<x-slot:title>Katalog Buku - PaperMe</x-slot:title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap');

:root {
    --ink:       #1a1714;
    --paper:     #faf7f3;
    --cream:     #f3ede4;
    --warm-mid:  #ede8e0;
    --copper:    #c07d3a;
    --copper-lt: #e8c97a;
    --muted:     #b5a898;
    --dust:      #9c8e82;
    /* Border radius scale — gunakan secara konsisten */
    --r-sm:   10px;   /* tombol kecil, badge */
    --r-md:   16px;   /* tombol aksi utama */
    --r-lg:   24px;   /* cover-wrap, card bagian dalam */
    --r-xl:   32px;   /* card keseluruhan */
    --r-hero: 48px;   /* hero bottom corners */
    --r-pill: 999px;  /* pill buttons, badge, stock */
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.pm { font-family: 'DM Sans', sans-serif; background: var(--paper); min-height: 100vh; overflow-x: hidden; }

/* ══════════════════════════════════════════
   HERO
   — overflow: clip bukan hidden agar border-radius bawah terlihat
     tapi dekoratif tetap terpotong di sisi kiri/kanan
══════════════════════════════════════════ */
.pm-hero {
    position: relative;
    background: var(--ink);
    /* Tidak pakai border-radius bawah — marquee strip warnanya sama (--ink)
       sehingga keduanya menyatu jadi satu blok gelap yang rapi.
       Border-radius bawah hanya masuk akal kalau background beda warna. */
    padding: 5rem 2.5rem 4.5rem;
    overflow: clip;
}
.pm-hero::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse 70% 60% at 80% 50%, rgba(192,125,58,0.12) 0%, transparent 70%);
    pointer-events: none;
}
.pm-hero-ring { position: absolute; border-radius: 50%; pointer-events: none; }
.pm-hero-ring-1 { width: 560px; height: 560px; top: -200px; right: -80px;  border: 1px solid rgba(192,125,58,0.15); }
.pm-hero-ring-2 { width: 360px; height: 360px; top: -80px;  right: 60px;   border: 1px solid rgba(232,201,122,0.10); }
.pm-hero-ring-3 { width: 180px; height: 180px; bottom: -50px; left: -40px; border: 1px solid rgba(192,125,58,0.12); }
.pm-hero-dots { position: absolute; top: 2.5rem; left: 2.5rem; display: grid; grid-template-columns: repeat(5, 10px); gap: 8px; opacity: 0.12; }
.pm-hero-dots span { width: 3px; height: 3px; border-radius: 50%; background: var(--copper-lt); display: block; }
.pm-hero-inner { position: relative; max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: 1fr auto; gap: 3rem; align-items: center; }
.pm-hero-eyebrow { font-size: 0.63rem; letter-spacing: 0.22em; text-transform: uppercase; color: var(--copper); font-weight: 600; margin-bottom: 1.1rem; display: flex; align-items: center; gap: 0.7rem; }
.pm-hero-eyebrow::before { content: ''; width: 26px; height: 1px; background: var(--copper); display: block; }
.pm-hero-title { font-family: 'Playfair Display', serif; font-size: clamp(2.2rem, 4.5vw, 3.75rem); font-weight: 700; color: #fff; line-height: 1.08; letter-spacing: -0.025em; margin-bottom: 1.4rem; }
.pm-hero-title em { font-style: italic; color: var(--copper-lt); }
.pm-hero-title .ln { display: block; overflow: hidden; }
.pm-hero-title .ln span { display: block; animation: slideUp .8s cubic-bezier(.22,1,.36,1) both; }
.pm-hero-title .ln:nth-child(2) span { animation-delay: .1s; }
.pm-hero-title .ln:nth-child(3) span { animation-delay: .2s; }
@keyframes slideUp { from { transform: translateY(110%); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
.pm-hero-desc { color: rgba(255,255,255,0.42); font-size: 0.88rem; line-height: 1.78; max-width: 460px; margin-bottom: 2.2rem; font-weight: 300; }
.pm-hero-cta-wrap { display: flex; align-items: center; gap: 2rem; flex-wrap: wrap; }
.pm-hero-cta { display: inline-flex; align-items: center; gap: 0.5rem; background: var(--copper); color: #fff; padding: 0.82rem 1.9rem; border-radius: var(--r-pill); font-size: 0.75rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; text-decoration: none; box-shadow: 0 8px 26px rgba(192,125,58,0.38); transition: background .22s, transform .18s, box-shadow .22s; }
.pm-hero-cta:hover { background: #d4893f; transform: translateY(-2px); box-shadow: 0 14px 32px rgba(192,125,58,0.48); }
.pm-hero-stats { display: flex; gap: 2.5rem; }
.pm-hero-stat-num { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700; color: var(--copper-lt); line-height: 1; }
.pm-hero-stat-lbl { font-size: 0.6rem; text-transform: uppercase; letter-spacing: 0.12em; color: rgba(255,255,255,0.28); margin-top: 0.2rem; }
.pm-hero-visual { display: none; }
@media (min-width: 820px) { .pm-hero-visual { display: block; } }
.pm-hero-visual svg { filter: drop-shadow(0 22px 44px rgba(0,0,0,0.45)); }

/* ══════════════════════════════════════════
   MARQUEE STRIP
══════════════════════════════════════════ */
.pm-strip {
    background: var(--ink);
    padding: 0.9rem 0;
    overflow: hidden;
    white-space: nowrap;
    /* Sudut bawah rounded — ini yang jadi "penutup" blok gelap hero+strip
       sebelum masuk ke area terang. Hasilnya satu blok gelap yang bersih. */
    border-bottom-left-radius:  var(--r-hero);
    border-bottom-right-radius: var(--r-hero);
}
.pm-strip-track { display: inline-flex; gap: 3rem; animation: marquee 24s linear infinite; }
.pm-strip-item { font-size: 0.62rem; font-weight: 600; letter-spacing: 0.16em; text-transform: uppercase; color: rgba(255,255,255,0.28); display: flex; align-items: center; gap: 0.7rem; flex-shrink: 0; }
.pm-strip-dot { width: 3px; height: 3px; border-radius: 50%; background: var(--copper); display: block; }
@keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }

/* ══════════════════════════════════════════
   BODY
══════════════════════════════════════════ */
.pm-body { max-width: 1280px; margin: 0 auto; padding: 3.5rem 2rem 5rem; }
.pm-sec-header { display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 2.5rem; gap: 1rem; flex-wrap: wrap; }
.pm-sec-eye { font-size: 0.62rem; letter-spacing: 0.18em; text-transform: uppercase; color: var(--copper); font-weight: 600; margin-bottom: 0.35rem; display: flex; align-items: center; gap: 0.55rem; }
.pm-sec-eye::before { content: ''; width: 18px; height: 1px; background: var(--copper); display: block; }
.pm-sec-title { font-family: 'Playfair Display', serif; font-size: 1.7rem; font-weight: 600; color: var(--ink); letter-spacing: -0.02em; line-height: 1.15; }
.pm-sec-title em { font-style: italic; color: var(--copper); }
.pm-alert { background: #edf5ee; border-left: 3px solid #5a9e6a; color: #2e6b3a; padding: 0.9rem 1.3rem; border-radius: var(--r-sm); margin-bottom: 2rem; font-size: 0.875rem; font-weight: 500; }
.pm-btn-add { display: inline-flex; align-items: center; gap: 0.45rem; background: var(--ink); color: var(--paper); padding: 0.7rem 1.5rem; border-radius: var(--r-pill); font-size: 0.73rem; font-weight: 600; letter-spacing: 0.07em; text-transform: uppercase; text-decoration: none; box-shadow: 0 4px 14px rgba(26,23,20,0.15); transition: background .2s, transform .15s, box-shadow .2s; }
.pm-btn-add:hover { background: #3d3530; transform: translateY(-1px); box-shadow: 0 8px 22px rgba(26,23,20,0.22); }
.pm-admin-badge { display: inline-flex; align-items: center; gap: 0.4rem; background: rgba(192,125,58,0.1); border: 1px solid rgba(192,125,58,0.22); color: var(--copper); padding: 0.38rem 0.9rem; border-radius: var(--r-pill); font-size: 0.63rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; }
.pm-layout { display: flex; gap: 2.5rem; align-items: flex-start; }
.pm-sidebar { display: none; flex-shrink: 0; width: 160px; flex-direction: column; align-items: center; gap: 1.5rem; position: sticky; top: 2rem; }
@media (min-width: 1100px) { .pm-sidebar { display: flex; } }
.pm-sidebar-label { font-size: 0.6rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--muted); font-weight: 600; }
.pm-sidebar-tagline { font-family: 'Playfair Display', serif; font-size: 0.78rem; font-style: italic; color: var(--dust); text-align: center; line-height: 1.65; }
.pm-sidebar-divider { width: 32px; height: 1px; background: var(--warm-mid); }

/* ══════════════════════════════════════════
   GRID
══════════════════════════════════════════ */
.pm-grid { flex: 1; display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.5rem; }

/* ══════════════════════════════════════════
   CARD
   — TIDAK overflow:hidden agar tombol tidak terpotong
   — Rounded menggunakan border-radius saja
══════════════════════════════════════════ */
.pm-card {
    background: #fff;
    border: 1px solid var(--warm-mid);
    border-radius: var(--r-xl);
    display: flex;
    flex-direction: column;
    /* overflow:hidden diperlukan agar border-radius benar-benar clips cover-wrap.
       Tombol tidak akan terpotong selama ada padding cukup di .pm-actions */
    overflow: hidden;
    transition: box-shadow .35s, transform .35s;
    position: relative;
}
.pm-card:hover { box-shadow: 0 16px 48px rgba(26,23,20,0.10); transform: translateY(-4px); }

/* Cover area — rounded atas sesuai card, bawah sedikit lebih kecil */
.pm-cover-wrap {
    background: var(--cream);
    display: flex; justify-content: center; align-items: center;
    padding: 2.2rem 1.5rem 2rem;
    position: relative;
    /* Rounded atas ikut card, bawah pakai r-lg */
    border-radius: var(--r-xl) var(--r-xl) var(--r-lg) var(--r-lg);
    overflow: hidden; /* hanya cover-wrap yang clip dekorasinya */
}
.pm-cover-wrap::before {
    content: ''; position: absolute;
    width: 130px; height: 130px; border-radius: 50%;
    background: var(--warm-mid); opacity: 0.5;
    transition: transform .4s;
}
.pm-card:hover .pm-cover-wrap::before { transform: scale(1.2); }

/* Cover buku */
.pm-cover {
    position: relative; z-index: 1;
    width: 100px; height: 142px;
    /* spine kiri flat, sisi kanan sedikit rounded seperti buku */
    border-radius: 4px 10px 10px 4px;
    overflow: hidden;
    box-shadow: 4px 0 0 #d0c8be, 8px 0 0 #bfb7ad, 6px 8px 20px rgba(26,23,20,0.20);
    background: var(--warm-mid);
}
.pm-cover img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s cubic-bezier(.25,.46,.45,.94); }
.pm-card:hover .pm-cover img { transform: scale(1.06); }
.pm-cover-empty { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 0.6rem; color: var(--muted); letter-spacing: 0.08em; text-transform: uppercase; }

/* Stock badge */
.pm-stock {
    position: absolute; top: 0.85rem; right: 0.85rem; z-index: 2;
    min-width: 30px; height: 30px; border-radius: var(--r-pill);
    display: flex; align-items: center; justify-content: center;
    font-size: 0.65rem; font-weight: 700; padding: 0 8px;
}
.pm-stock.in  { background: var(--ink); color: var(--paper); }
.pm-stock.out { background: #c0392b; color: #fff; }

/* Info */
.pm-info { padding: 1.2rem 1.3rem 0; flex-grow: 1; }
.pm-book-title { font-family: 'Playfair Display', serif; font-size: 0.97rem; font-weight: 600; color: var(--ink); line-height: 1.3; margin-bottom: 0.2rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.pm-book-author { font-size: 0.72rem; color: var(--dust); font-style: italic; margin-bottom: 0.85rem; }
.pm-stars { display: flex; align-items: center; gap: 0.4rem; margin-bottom: 1rem; }
.pm-stars-inner { display: flex; align-items: center; gap: 1px; }
.pm-star-val { font-size: 0.68rem; color: var(--muted); font-weight: 600; }
.pm-price-label { font-size: 0.6rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--muted); font-weight: 600; margin-bottom: 0.15rem; }
.pm-price { font-family: 'Playfair Display', serif; font-size: 1.28rem; color: var(--ink); font-weight: 700; line-height: 1; }
.pm-price sup { font-family: 'DM Sans', sans-serif; font-size: 0.62rem; font-weight: 500; vertical-align: super; color: var(--dust); }

/* Actions — padding bawah harus cukup besar mengakomodasi border-radius card (--r-xl = 32px) */
.pm-actions {
    padding: 0.85rem 1.25rem 1.5rem;
    border-top: 1px solid #f0ece6;
    margin-top: 1rem;
}

/* Tombol Keranjang — lebar penuh, border-radius konsisten */
.pm-btn-cart {
    width: 100%; background: var(--ink); color: var(--paper); border: none;
    padding: 0.7rem 1rem; border-radius: var(--r-md);
    font-family: 'DM Sans', sans-serif; font-size: 0.72rem; font-weight: 600;
    letter-spacing: 0.07em; text-transform: uppercase; cursor: pointer;
    display: flex; align-items: center; justify-content: center; gap: 0.45rem;
    transition: background .22s, transform .15s, box-shadow .22s;
    white-space: nowrap;
}
.pm-btn-cart:hover { background: #3d3530; transform: translateY(-1px); box-shadow: 0 5px 16px rgba(26,23,20,0.18); }

/* Tombol Detail */
.pm-btn-detail {
    flex-shrink: 0; background: var(--cream); color: #5a5048; border: none;
    padding: 0.7rem 0.9rem; border-radius: var(--r-md);
    font-family: 'DM Sans', sans-serif; font-size: 0.72rem; font-weight: 600;
    letter-spacing: 0.07em; text-transform: uppercase; cursor: pointer;
    display: flex; align-items: center; gap: 0.4rem;
    text-decoration: none; transition: background .2s; white-space: nowrap;
}
.pm-btn-detail:hover { background: var(--warm-mid); }

.pm-user-actions  { display: flex; gap: 0.5rem; align-items: stretch; }
.pm-user-actions form { flex: 1; display: flex; }
.pm-user-actions form .pm-btn-cart { flex: 1; }
.pm-admin-actions { display: flex; gap: 0.5rem; }

.pm-btn-edit {
    flex: 1; text-align: center; background: var(--cream); color: #5a5048;
    padding: 0.7rem; border-radius: var(--r-md);
    font-size: 0.72rem; font-weight: 600; letter-spacing: 0.07em; text-transform: uppercase;
    text-decoration: none; transition: background .2s, color .2s;
    display: flex; align-items: center; justify-content: center;
}
.pm-btn-edit:hover { background: var(--copper-lt); color: var(--ink); }

.pm-btn-delete {
    flex: 1; background: var(--cream); color: var(--muted); border: none;
    padding: 0.7rem; border-radius: var(--r-md);
    font-family: 'DM Sans', sans-serif; font-size: 0.72rem; font-weight: 600;
    letter-spacing: 0.07em; text-transform: uppercase; cursor: pointer;
    width: 100%; transition: background .2s, color .2s;
}
.pm-btn-delete:hover { background: #e05252; color: #fff; }

.pm-pagination { margin-top: 3rem; display: flex; justify-content: center; }
</style>

<div class="pm">

    {{-- ══ HERO ══ --}}
    <section class="pm-hero">
        <div class="pm-hero-ring pm-hero-ring-1"></div>
        <div class="pm-hero-ring pm-hero-ring-2"></div>
        <div class="pm-hero-ring pm-hero-ring-3"></div>
        <div class="pm-hero-dots">@for($d=0;$d<25;$d++)<span></span>@endfor</div>

        <div class="pm-hero-inner">
            <div>
                <div class="pm-hero-eyebrow">PaperMe · Toko Buku</div>
                <h1 class="pm-hero-title">
                    <span class="ln"><span>Temukan Buku</span></span>
                    <span class="ln"><span>yang <em>Mengubah</em></span></span>
                    <span class="ln"><span>Cara Pandangmu</span></span>
                </h1>
                <p class="pm-hero-desc">Koleksi buku pilihan — fiksi, nonfiksi, sastra, sains, dan segalanya. Satu halaman pada satu waktu, dunia terbuka lebar.</p>
                <div class="pm-hero-cta-wrap">
                    <a href="#katalog" class="pm-hero-cta">
                        <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        Lihat Katalog
                    </a>
                    <div class="pm-hero-stats">
                        <div><div class="pm-hero-stat-num">500+</div><div class="pm-hero-stat-lbl">Judul</div></div>
                        <div><div class="pm-hero-stat-num">50+</div><div class="pm-hero-stat-lbl">Genre</div></div>
                        <div><div class="pm-hero-stat-num">4.8★</div><div class="pm-hero-stat-lbl">Rating</div></div>
                    </div>
                </div>
            </div>

            <div class="pm-hero-visual">
                <svg width="200" height="300" viewBox="0 0 200 300" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <ellipse cx="100" cy="282" rx="78" ry="16" fill="rgba(192,125,58,0.12)"/>
                    <rect x="10"  y="248" width="180" height="30" rx="9" fill="#4a3f8c"/>
                    <rect x="10"  y="248" width="18"  height="30" rx="8" fill="#3a3070"/>
                    <text x="36" y="268" font-family="DM Sans,sans-serif" font-size="8.5" fill="rgba(255,255,255,0.75)">Harry Potter</text>
                    <rect x="16"  y="218" width="170" height="26" rx="8" fill="#5b8fa8"/>
                    <rect x="16"  y="218" width="17"  height="26" rx="7" fill="#4a7d96"/>
                    <text x="40" y="235" font-family="DM Sans,sans-serif" font-size="8" fill="rgba(255,255,255,0.75)">Design Patterns</text>
                    <rect x="20"  y="188" width="160" height="26" rx="8" fill="#d4845a"/>
                    <rect x="20"  y="188" width="17"  height="26" rx="7" fill="#bf7249"/>
                    <text x="44" y="205" font-family="DM Sans,sans-serif" font-size="8" fill="rgba(255,255,255,0.75)">The Alchemist</text>
                    <rect x="14"  y="156" width="172" height="28" rx="9" fill="#7a9e7e"/>
                    <rect x="14"  y="156" width="18"  height="28" rx="8" fill="#698a6d"/>
                    <text x="40" y="174" font-family="DM Sans,sans-serif" font-size="8.5" fill="rgba(255,255,255,0.75)">Atomic Habits</text>
                    <rect x="22"  y="122" width="155" height="30" rx="9" fill="#c49a8a"/>
                    <rect x="22"  y="122" width="18"  height="30" rx="8" fill="#b08070"/>
                    <text x="48" y="142" font-family="DM Sans,sans-serif" font-size="8.5" fill="rgba(255,255,255,0.75)">Little Women</text>
                    <rect x="30"  y="86"  width="140" height="32" rx="11" fill="#3d4f6b"/>
                    <rect x="30"  y="86"  width="18"  height="32" rx="10" fill="#2e3d56"/>
                    <text x="56" y="107" font-family="DM Sans,sans-serif" font-size="8.5" fill="rgba(255,255,255,0.75)">1984 · Orwell</text>
                    <rect x="152" y="80" width="9" height="22" rx="4" fill="#e8c97a"/>
                    <polygon points="148,102 161,102 156.5,110" fill="#e8c97a"/>
                    <rect x="68" y="62" width="28" height="22" rx="8" fill="#e8ddd0"/>
                    <path d="M96 68 Q107 68 107 76 Q107 84 96 84" stroke="#d4c8b8" stroke-width="2" fill="none" stroke-linecap="round"/>
                    <rect x="72" y="66" width="20" height="4" rx="2" fill="#c07d3a" opacity="0.3"/>
                    <path d="M76 60 Q78 53 76 46" stroke="rgba(192,125,58,0.4)" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                    <path d="M82 58 Q84 51 82 44" stroke="rgba(192,125,58,0.4)" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                    <path d="M88 60 Q90 53 88 46" stroke="rgba(192,125,58,0.4)" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                    <rect x="0" y="276" width="200" height="5" rx="2.5" fill="rgba(201,184,154,0.35)"/>
                </svg>
            </div>
        </div>
    </section>

    {{-- ══ MARQUEE ══ --}}
    <div class="pm-strip">
        <div class="pm-strip-track">
            @php $genres=['Fiksi','Nonfiksi','Sains','Sastra Dunia','Self-Help','Biografi','Sejarah','Teknologi','Filsafat','Petualangan','Fiksi','Nonfiksi','Sains','Sastra Dunia','Self-Help','Biografi','Sejarah','Teknologi','Filsafat','Petualangan']; @endphp
            @foreach($genres as $g)<span class="pm-strip-item"><span class="pm-strip-dot"></span>{{ $g }}</span>@endforeach
        </div>
    </div>

    {{-- ══ BODY ══ --}}
    <div class="pm-body" id="katalog">

        <div class="pm-sec-header">
            <div>
                <div class="pm-sec-eye">{{ (auth()->check() && auth()->user()->role === 'admin') ? 'Manajemen' : 'Koleksi Pilihan' }}</div>
                <h2 class="pm-sec-title">{{ (auth()->check() && auth()->user()->role === 'admin') ? 'Manajemen Katalog' : 'Katalog Buku' }} <em>Tersedia</em></h2>
            </div>
            <div style="display:flex;align-items:center;gap:0.9rem;flex-wrap:wrap;">
                @if(auth()->check() && auth()->user()->role === 'admin')
                    <span class="pm-admin-badge">
                        <svg width="10" height="10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Admin Mode
                    </span>
                    <a href="{{ route('admin.books.create') }}" class="pm-btn-add">
                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Tambah Buku
                    </a>
                @endif
            </div>
        </div>

        @if(session('success'))
            <div class="pm-alert">{{ session('success') }}</div>
        @endif

        <div class="pm-layout">

            {{-- Sidebar --}}
            <div class="pm-sidebar">
                <span class="pm-sidebar-label">Koleksi</span>
                <svg width="110" height="190" viewBox="0 0 110 190" fill="none" xmlns="http://www.w3.org/2000/svg" style="filter:drop-shadow(0 8px 18px rgba(0,0,0,0.10))">
                    <line x1="55" y1="0" x2="55" y2="13" stroke="#c9b89a" stroke-width="1.2"/>
                    <ellipse cx="55" cy="19" rx="13" ry="6" fill="#f5e6c0" opacity="0.85"/>
                    <path d="M42 19 Q55 38 68 19" fill="#f5e6c0" opacity="0.65"/>
                    <ellipse cx="55" cy="19" rx="13" ry="6" fill="none" stroke="#e8c97a" stroke-width="0.8"/>
                    <ellipse cx="55" cy="36" rx="20" ry="10" fill="#f5e6c0" opacity="0.13"/>
                    <rect x="4"  y="158" width="102" height="20" rx="6" fill="#5b8fa8"/><rect x="4"  y="158" width="13" height="20" rx="5" fill="#4a7d96"/>
                    <text x="24" y="172" font-family="DM Sans,sans-serif" font-size="6.5" fill="white" opacity="0.8">Design Patterns</text>
                    <rect x="8"  y="136" width="96"  height="18" rx="6" fill="#d4845a"/><rect x="8"  y="136" width="12" height="18" rx="5" fill="#bf7249"/>
                    <text x="27" y="149" font-family="DM Sans,sans-serif" font-size="6.5" fill="white" opacity="0.8">The Alchemist</text>
                    <rect x="12" y="114" width="90"  height="18" rx="6" fill="#7a9e7e"/><rect x="12" y="114" width="12" height="18" rx="5" fill="#698a6d"/>
                    <text x="31" y="127" font-family="DM Sans,sans-serif" font-size="6.5" fill="white" opacity="0.8">Atomic Habits</text>
                    <rect x="6"  y="90"  width="98"  height="20" rx="6" fill="#c49a8a"/><rect x="6"  y="90"  width="13" height="20" rx="5" fill="#b08070"/>
                    <text x="26" y="104" font-family="DM Sans,sans-serif" font-size="6.5" fill="white" opacity="0.8">Little Women</text>
                    <rect x="18" y="66"  width="80"  height="22" rx="7" fill="#3d4f6b"/><rect x="18" y="66"  width="13" height="22" rx="6" fill="#2e3d56"/>
                    <text x="38" y="81"  font-family="DM Sans,sans-serif" font-size="6.5" fill="white" opacity="0.8">1984 · Orwell</text>
                    <rect x="86" y="61" width="6" height="16" rx="3" fill="#e8c97a"/>
                    <polygon points="83,77 92,77 89,83" fill="#e8c97a"/>
                    <rect x="40" y="50" width="18" height="14" rx="5" fill="#e8ddd0"/>
                    <path d="M58 54 Q65 54 65 59 Q65 64 58 64" stroke="#d4c8b8" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                    <rect x="43" y="53" width="12" height="3" rx="1.5" fill="#c07d3a" opacity="0.3"/>
                    <path d="M46 49 Q47 45 46 41" stroke="#c9b89a" stroke-width="1" fill="none" stroke-linecap="round" opacity="0.55"/>
                    <path d="M50 48 Q51 44 50 40" stroke="#c9b89a" stroke-width="1" fill="none" stroke-linecap="round" opacity="0.55"/>
                    <path d="M54 49 Q55 45 54 41" stroke="#c9b89a" stroke-width="1" fill="none" stroke-linecap="round" opacity="0.55"/>
                    <rect x="0" y="178" width="110" height="4" rx="2" fill="#c9b89a" opacity="0.5"/>
                    <rect x="0" y="182" width="110" height="6" rx="2" fill="#b5a080" opacity="0.25"/>
                </svg>
                <div class="pm-sidebar-divider"></div>
                <p class="pm-sidebar-tagline">"Buku adalah teman<br>terbaik manusia."</p>
            </div>

            {{-- Grid --}}
            <div class="pm-grid">
                @foreach($books as $book)
                    @php
                        $seed       = $book->id ?? 1;
                        $fullStars  = (($seed * 7) % 2) + 3;
                        $hasHalf    = (($seed * 13) % 2) === 1;
                        $emptyStars = 5 - $fullStars - ($hasHalf ? 1 : 0);
                        $ratingVal  = $fullStars + ($hasHalf ? 0.5 : 0);
                    @endphp

                    <div class="pm-card">

                        <div class="pm-cover-wrap">
                            <div class="pm-cover">
                                @if($book->image)
                                    <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}">
                                @else
                                    <div class="pm-cover-empty">No Cover</div>
                                @endif
                            </div>
                            <div class="pm-stock {{ $book->stock > 0 ? 'in' : 'out' }}">{{ $book->stock }}</div>
                        </div>

                        <div class="pm-info">
                            <div class="pm-book-title" title="{{ $book->title }}">{{ $book->title }}</div>
                            <div class="pm-book-author">oleh {{ $book->author }}</div>

                            <div class="pm-stars">
                                <div class="pm-stars-inner">
                                    @for($i = 0; $i < $fullStars; $i++)
                                        <svg class="w-3.5 h-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                    @if($hasHalf)
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20">
                                            <defs><linearGradient id="half-{{ $book->id }}"><stop offset="50%" stop-color="#fbbf24"/><stop offset="50%" stop-color="#d1d5db"/></linearGradient></defs>
                                            <path fill="url(#half-{{ $book->id }})" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endif
                                    @for($i = 0; $i < $emptyStars; $i++)
                                        <svg class="w-3.5 h-3.5 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                                <span class="pm-star-val">{{ number_format($ratingVal, 1) }}</span>
                            </div>

                            <div class="pm-price-label">Harga</div>
                            <div class="pm-price"><sup>Rp</sup>{{ number_format($book->price, 0, ',', '.') }}</div>
                        </div>

                        <div class="pm-actions">
                            @if(auth()->check() && auth()->user()->role === 'admin')
                                <div class="pm-admin-actions">
                                    <a href="{{ route('admin.books.edit', $book->id) }}" class="pm-btn-edit">Edit</a>
                                    <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" style="flex:1" onsubmit="return confirm('Hapus buku ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="pm-btn-delete">Hapus</button>
                                    </form>
                                </div>
                            @else
                                <div class="pm-user-actions">
                                    <a href="{{ route('books.show', $book->id) }}" class="pm-btn-detail">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        Detail
                                    </a>
                                    <form action="{{ route('cart.add', $book->id) }}" method="POST" style="flex:1">
                                        @csrf
                                        <button type="submit" class="pm-btn-cart">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                            Keranjang
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>

                    </div>
                @endforeach
            </div>

        </div>{{-- /pm-layout --}}

        <div class="pm-pagination">{{ $books->links() }}</div>

    </div>{{-- /pm-body --}}

</div>

</x-admin-layout>