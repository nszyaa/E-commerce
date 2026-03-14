<x-admin-layout>
    <x-slot:title>Keranjang - PaperMe</x-slot:title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap');

        .pm-cart { font-family: 'DM Sans', sans-serif; max-width: 960px; margin: 0 auto; }

        /* Header */
        .pm-cart-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #ede8e0;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .pm-cart-title-small { font-size: 0.65rem; letter-spacing: 0.12em; text-transform: uppercase; color: #b5a898; font-weight: 600; margin-bottom: 0.2rem; }
        .pm-cart-title { font-family: 'Playfair Display', serif; font-size: 1.75rem; font-weight: 700; color: #1a1714; letter-spacing: -0.02em; }
        .pm-cart-count { font-size: 0.75rem; font-weight: 600; color: #b5a898; background: #f3f0eb; padding: 5px 14px; border-radius: 99px; }

        /* Flash messages */
        .pm-flash { margin-bottom: 1.5rem; }
        .pm-flash-inner {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.6rem 1.2rem; border-radius: 99px;
            font-size: 0.78rem; font-weight: 600;
        }
        .pm-flash-success { background: #edf5ee; color: #3a7a4a; border: 1px solid #c3e0c9; }
        .pm-flash-error   { background: #fdf2f2; color: #c0392b; border: 1px solid #f5c6c6; }

        /* Empty */
        .pm-cart-empty {
            text-align: center; padding: 4rem 2rem;
            border: 1.5px dashed #ddd6cc; border-radius: 24px; background: #faf7f3;
        }
        .pm-cart-empty-icon {
            width: 56px; height: 56px; background: #f3f0eb; border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.25rem; color: #c9b89a;
        }
        .pm-cart-empty p { font-size: 0.88rem; color: #a89e95; margin-bottom: 1.25rem; }
        .pm-cart-empty-link {
            font-size: 0.78rem; font-weight: 600; letter-spacing: 0.07em; text-transform: uppercase;
            color: #c07d3a; text-decoration: none; border-bottom: 1.5px solid #e8c97a; padding-bottom: 1px; transition: color 0.2s;
        }
        .pm-cart-empty-link:hover { color: #1a1714; }

        /* Layout */
        .pm-cart-layout { display: grid; grid-template-columns: 1fr; gap: 1.5rem; }
        @media (min-width: 900px) { .pm-cart-layout { grid-template-columns: 1fr 300px; } }

        /* Items panel */
        .pm-items-panel { background: #fff; border: 1px solid #ede8e0; border-radius: 20px; overflow: hidden; }
        .pm-items-panel-head {
            padding: 0.9rem 1.4rem; background: #faf7f3; border-bottom: 1px solid #ede8e0;
            font-size: 0.65rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: #b5a898;
        }

        .pm-item { padding: 1.25rem 1.4rem; display: flex; gap: 1.1rem; align-items: flex-start; }
        .pm-item + .pm-item { border-top: 1px solid #f0ece6; }

        .pm-item-cover {
            width: 72px; height: 98px; border-radius: 8px; overflow: hidden;
            background: #f3f0eb; flex-shrink: 0; box-shadow: 3px 3px 0 #ddd6cc;
        }
        .pm-item-cover img { width: 100%; height: 100%; object-fit: cover; }
        .pm-item-cover-empty {
            width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;
            font-size: 0.55rem; color: #c9b89a; text-transform: uppercase;
        }

        .pm-item-body { flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; gap: 0.6rem; }

        .pm-item-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 0.75rem; }

        .pm-item-title { font-family: 'Playfair Display', serif; font-size: 0.98rem; font-weight: 600; color: #1a1714; margin-bottom: 0.15rem; line-height: 1.3; }
        .pm-item-author { font-size: 0.72rem; color: #a89e95; font-style: italic; }
        .pm-item-subtotal { font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 700; color: #1a1714; white-space: nowrap; flex-shrink: 0; }

        .pm-item-bottom { display: flex; align-items: center; justify-content: space-between; }

        /* Qty stepper */
        .pm-qty {
            display: flex; align-items: center;
            border: 1.5px solid #ede8e0; border-radius: 12px;
            overflow: hidden; background: #faf7f3;
        }
        .pm-qty-btn {
            width: 34px; height: 34px; background: none; border: none; cursor: pointer;
            color: #9c9289; font-size: 1.1rem; font-weight: 600; display: flex; align-items: center; justify-content: center;
            transition: background 0.15s, color 0.15s;
        }
        .pm-qty-btn:hover { background: #ede8e0; color: #1a1714; }
        .pm-qty-val { font-size: 0.82rem; font-weight: 700; color: #1a1714; padding: 0 0.75rem; min-width: 28px; text-align: center; }

        /* Remove btn */
        .pm-remove-btn {
            background: none; border: none; cursor: pointer;
            font-size: 0.68rem; font-weight: 700; letter-spacing: 0.07em; text-transform: uppercase;
            color: #c9b89a; transition: color 0.2s; padding: 0;
        }
        .pm-remove-btn:hover { color: #c0392b; }

        /* Summary panel */
        .pm-summary { background: #faf7f3; border: 1px solid #ede8e0; border-radius: 20px; overflow: hidden; position: sticky; top: 5.5rem; }
        .pm-summary-head {
            padding: 0.9rem 1.4rem; background: #f3f0eb; border-bottom: 1px solid #ede8e0;
            font-size: 0.65rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: #b5a898;
        }
        .pm-summary-body { padding: 1.25rem 1.4rem; }

        .pm-summary-row { display: flex; justify-content: space-between; font-size: 0.82rem; color: #7a6f68; margin-bottom: 0.75rem; }
        .pm-summary-row span:last-child { font-weight: 600; color: #1a1714; }
        .pm-summary-row .free { color: #5a9e6a; font-weight: 700; }

        .pm-summary-sep { height: 1px; background: #ede8e0; margin: 0.85rem 0; }

        .pm-summary-total { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 1.5rem; }
        .pm-summary-total-label { font-size: 0.75rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: #5a5048; }
        .pm-summary-total-val { font-family: 'Playfair Display', serif; font-size: 1.35rem; font-weight: 700; color: #1a1714; }

        .pm-checkout-btn {
            width: 100%; background: #1a1714; color: #faf7f3; border: none;
            padding: 0.85rem; border-radius: 14px;
            font-family: 'DM Sans', sans-serif; font-size: 0.78rem; font-weight: 700;
            letter-spacing: 0.08em; text-transform: uppercase; cursor: pointer;
            transition: background 0.2s, transform 0.15s; box-shadow: 0 4px 16px rgba(26,23,20,0.18);
        }
        .pm-checkout-btn:hover { background: #3d3530; transform: translateY(-1px); }

        .pm-tos { font-size: 0.68rem; color: #b5a898; text-align: center; margin-top: 1rem; line-height: 1.6; }
    </style>

    <div class="pm-cart">

        {{-- Header --}}
        <div class="pm-cart-header">
            <div>
                <div class="pm-cart-title-small">PaperMe</div>
                <h1 class="pm-cart-title">Keranjang Belanja</h1>
            </div>
            <span class="pm-cart-count">{{ $cart ? $cart->items->count() : 0 }} Item</span>
        </div>

        {{-- Flash --}}
        @if(session('success') || session('error'))
            <div class="pm-flash">
                <div class="pm-flash-inner {{ session('success') ? 'pm-flash-success' : 'pm-flash-error' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        @if(session('success'))
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        @else
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        @endif
                    </svg>
                    {{ session('success') ?? session('error') }}
                </div>
            </div>
        @endif

        {{-- Empty --}}
        @if(!$cart || $cart->items->count() == 0)
            <div class="pm-cart-empty">
                <div class="pm-cart-empty-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <p>Belum ada barang di keranjangmu.</p>
                <a href="{{ route('books.index') }}" class="pm-cart-empty-link">Lihat Koleksi Buku &rarr;</a>
            </div>

        {{-- Cart filled --}}
        @else
            <div class="pm-cart-layout">

                {{-- Items --}}
                <div class="pm-items-panel">
                    <div class="pm-items-panel-head">Item di Keranjang</div>

                    @php $total = 0; @endphp
                    @foreach($cart->items as $item)
                        @php
                            $subtotal = $item->book->price * $item->quantity;
                            $total += $subtotal;
                        @endphp

                        <div class="pm-item">
                            <div class="pm-item-cover">
                                @if($item->book->image)
                                    <img src="{{ asset('storage/' . $item->book->image) }}" alt="{{ $item->book->title }}">
                                @else
                                    <div class="pm-item-cover-empty">Cover</div>
                                @endif
                            </div>

                            <div class="pm-item-body">
                                <div class="pm-item-top">
                                    <div>
                                        <div class="pm-item-title">{{ $item->book->title }}</div>
                                        <div class="pm-item-author">{{ $item->book->author }}</div>
                                    </div>
                                    <div class="pm-item-subtotal">Rp{{ number_format($subtotal, 0, ',', '.') }}</div>
                                </div>

                                <div class="pm-item-bottom">
                                    {{-- Qty stepper --}}
                                    <div class="pm-qty">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="action" value="decrease">
                                            <button class="pm-qty-btn" type="submit">−</button>
                                        </form>
                                        <span class="pm-qty-val">{{ $item->quantity }}</span>
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="action" value="increase">
                                            <button class="pm-qty-btn" type="submit">+</button>
                                        </form>
                                    </div>

                                    {{-- Remove --}}
                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="pm-remove-btn" type="submit" onclick="return confirm('Hapus buku ini?')">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Summary --}}
                <div class="pm-summary">
                    <div class="pm-summary-head">Ringkasan</div>
                    <div class="pm-summary-body">
                        <div class="pm-summary-row">
                            <span>Subtotal</span>
                            <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="pm-summary-row">
                            <span>Pengiriman</span>
                            <span class="free">Gratis</span>
                        </div>
                        <div class="pm-summary-sep"></div>
                        <div class="pm-summary-total">
                            <span class="pm-summary-total-label">Total</span>
                            <span class="pm-summary-total-val">Rp{{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        <form action="{{ route('cart.checkout') }}" method="POST">
                            @csrf
                            <button type="submit" class="pm-checkout-btn">Checkout Sekarang</button>
                        </form>

                        <p class="pm-tos">Dengan checkout, kamu setuju<br>dengan syarat & ketentuan PaperMe.</p>
                    </div>
                </div>

            </div>
        @endif

    </div>

</x-admin-layout>