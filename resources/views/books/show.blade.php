<x-admin-layout>
    <x-slot:title>Detail Buku: {{ $book->title }} - PaperMe</x-slot:title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap');

        .pm-show { font-family: 'DM Sans', sans-serif; }

        /* Back link */
        .pm-back {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #a89e95;
            text-decoration: none;
            margin-bottom: 2rem;
            transition: color 0.2s;
        }
        .pm-back:hover { color: #c07d3a; }
        .pm-back svg { transition: transform 0.2s; }
        .pm-back:hover svg { transform: translateX(-3px); }

        /* Main card */
        .pm-card {
            background: #ffffff;
            border: 1px solid #ede8e0;
            border-radius: 28px;
            overflow: hidden;
        }

        .pm-card-inner {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0;
        }

        @media (min-width: 768px) {
            .pm-card-inner { grid-template-columns: 1fr 1fr; }
        }

        /* ── Cover side ── */
        .pm-cover-side {
            background: #faf7f3;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem 2.5rem;
            border-right: 1px solid #ede8e0;
            gap: 1.5rem;
        }

        .pm-cover-frame {
            width: 200px;
            height: 290px;
            border-radius: 8px;
            overflow: hidden;
            background: #ede8e0;
            box-shadow:
                6px 6px 0 #ddd6cc,
                12px 12px 0 #ccc4ba,
                0 20px 48px rgba(26,23,20,0.14);
            position: relative;
        }

        .pm-cover-frame img { width: 100%; height: 100%; object-fit: cover; }

        .pm-cover-empty {
            width: 100%; height: 100%;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.7rem; color: #b5a898;
            letter-spacing: 0.08em; text-transform: uppercase;
        }

        /* Mini decorative books below cover */
        .pm-mini-books {
            display: flex;
            gap: 5px;
            align-items: flex-end;
            opacity: 0.55;
        }

        .pm-mini-book {
            border-radius: 2px;
            width: 10px;
        }

        /* ── Detail side ── */
        .pm-detail-side {
            padding: 2.75rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* Badge */
        .pm-badge {
            display: inline-block;
            font-size: 0.62rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #c07d3a;
            background: #faf3ea;
            border: 1px solid #f0d9b8;
            padding: 4px 12px;
            border-radius: 99px;
            margin-bottom: 1rem;
            width: fit-content;
        }

        /* Title */
        .pm-book-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            color: #1a1714;
            line-height: 1.2;
            margin-bottom: 0.5rem;
        }

        .pm-book-author {
            font-size: 0.9rem;
            color: #9c9289;
            font-style: italic;
            margin-bottom: 2rem;
        }

        .pm-book-author strong { color: #5a5048; font-style: normal; font-weight: 600; }

        /* Stats grid */
        .pm-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1px;
            background: #ede8e0;
            border: 1px solid #ede8e0;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .pm-stat {
            background: #faf7f3;
            padding: 1.1rem 1.25rem;
        }

        .pm-stat-label {
            font-size: 0.62rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #b5a898;
            margin-bottom: 0.35rem;
        }

        .pm-stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 1.65rem;
            font-weight: 700;
            color: #1a1714;
            line-height: 1;
        }

        .pm-stat-value sup {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.7rem;
            font-weight: 500;
            vertical-align: super;
            color: #8a7e78;
        }

        .pm-stat-value.low { color: #c0392b; }

        .pm-stat-unit {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.72rem;
            color: #b5a898;
            font-weight: 400;
            margin-left: 3px;
        }

        /* Description */
        .pm-desc-label {
            font-size: 0.62rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #b5a898;
            margin-bottom: 0.6rem;
        }

        .pm-desc-text {
            font-size: 0.88rem;
            color: #6b6058;
            line-height: 1.75;
            margin-bottom: 2rem;
        }

        /* Buttons */
        .pm-btn-edit {
            display: block;
            text-align: center;
            background: #f3f0eb;
            color: #5a5048;
            padding: 0.9rem;
            border-radius: 14px;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            text-decoration: none;
            transition: background 0.2s, color 0.2s;
        }
        .pm-btn-edit:hover { background: #e8c97a; color: #1a1714; }

        .pm-btn-cart {
            width: 100%;
            background: #1a1714;
            color: #faf7f3;
            border: none;
            padding: 0.9rem;
            border-radius: 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: background 0.2s, transform 0.15s;
            box-shadow: 0 4px 16px rgba(26,23,20,0.18);
        }
        .pm-btn-cart:hover { background: #3d3530; transform: translateY(-1px); }
    </style>

    <div class="pm-show">

        {{-- Back link --}}
        <a href="{{ route('books.index') }}" class="pm-back">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Katalog
        </a>

        {{-- Main card --}}
        <div class="pm-card">
            <div class="pm-card-inner">

                {{-- Cover side --}}
                <div class="pm-cover-side">
                    <div class="pm-cover-frame">
                        @if($book->image)
                            <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}">
                        @else
                            <div class="pm-cover-empty">No Cover</div>
                        @endif
                    </div>

                    {{-- Decorative mini books --}}
                    <div class="pm-mini-books">
                        <div class="pm-mini-book" style="height:38px;background:#5b8fa8"></div>
                        <div class="pm-mini-book" style="height:44px;background:#d4845a"></div>
                        <div class="pm-mini-book" style="height:32px;background:#7a9e7e"></div>
                        <div class="pm-mini-book" style="height:48px;background:#3d4f6b"></div>
                        <div class="pm-mini-book" style="height:36px;background:#c49a8a"></div>
                        <div class="pm-mini-book" style="height:42px;background:#c07d3a"></div>
                        <div class="pm-mini-book" style="height:30px;background:#5b8fa8"></div>
                        <div class="pm-mini-book" style="height:46px;background:#7a9e7e"></div>
                    </div>
                </div>

                {{-- Detail side --}}
                <div class="pm-detail-side">

                    <div class="pm-badge">Detail Buku</div>

                    <h1 class="pm-book-title">{{ $book->title }}</h1>
                    <p class="pm-book-author">Ditulis oleh <strong>{{ $book->author }}</strong></p>

                    {{-- Stats --}}
                    <div class="pm-stats">
                        <div class="pm-stat">
                            <div class="pm-stat-label">Harga Satuan</div>
                            <div class="pm-stat-value"><sup>Rp</sup>{{ number_format($book->price, 0, ',', '.') }}</div>
                        </div>
                        <div class="pm-stat">
                            <div class="pm-stat-label">Stok Tersedia</div>
                            <div class="pm-stat-value {{ $book->stock > 0 ? '' : 'low' }}">
                                {{ $book->stock }}<span class="pm-stat-unit">eks</span>
                            </div>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="pm-desc-label">Sinopsis / Deskripsi</div>
                    <p class="pm-desc-text">{{ $book->description }}</p>

                    {{-- Actions --}}
                    @if(auth()->check() && auth()->user()->role === 'admin')
                        <a href="{{ route('admin.books.edit', $book->id) }}" class="pm-btn-edit">
                            Edit Data Buku
                        </a>
                    @else
                        <form action="{{ route('cart.add', $book->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="pm-btn-cart">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                Masukkan ke Keranjang Belanja
                            </button>
                        </form>
                    @endif

                </div>
            </div>
        </div>

    </div>

</x-admin-layout>