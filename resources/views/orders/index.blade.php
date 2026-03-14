<x-admin-layout>
    <x-slot:title>Riwayat Pesanan - PaperMe</x-slot:title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap');

        .pm-orders { font-family: 'DM Sans', sans-serif; max-width: 860px; margin: 0 auto; }

        /* Header */
        .pm-orders-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #ede8e0;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .pm-orders-title-small {
            font-size: 0.65rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #b5a898;
            font-weight: 600;
            margin-bottom: 0.2rem;
        }

        .pm-orders-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            font-weight: 700;
            color: #1a1714;
            letter-spacing: -0.02em;
        }

        .pm-orders-count {
            font-size: 0.75rem;
            font-weight: 600;
            color: #b5a898;
            letter-spacing: 0.05em;
            background: #f3f0eb;
            padding: 5px 14px;
            border-radius: 99px;
        }

        /* Empty state */
        .pm-empty {
            text-align: center;
            padding: 4rem 2rem;
            border: 1.5px dashed #ddd6cc;
            border-radius: 24px;
            background: #faf7f3;
        }

        .pm-empty-icon {
            width: 56px; height: 56px;
            background: #f3f0eb;
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.25rem;
            color: #c9b89a;
        }

        .pm-empty p {
            font-size: 0.88rem;
            color: #a89e95;
            margin-bottom: 1.25rem;
        }

        .pm-empty-link {
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: #c07d3a;
            text-decoration: none;
            border-bottom: 1.5px solid #e8c97a;
            padding-bottom: 1px;
            transition: color 0.2s;
        }
        .pm-empty-link:hover { color: #1a1714; }

        /* Order card */
        .pm-order-list { display: flex; flex-direction: column; gap: 1.25rem; }

        .pm-order-card {
            background: #ffffff;
            border: 1px solid #ede8e0;
            border-radius: 20px;
            overflow: hidden;
            transition: box-shadow 0.25s, transform 0.25s;
        }
        .pm-order-card:hover {
            box-shadow: 0 8px 32px rgba(26,23,20,0.09);
            transform: translateY(-2px);
        }

        /* Card top bar */
        .pm-order-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.4rem;
            background: #faf7f3;
            border-bottom: 1px solid #ede8e0;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .pm-order-bar-left { display: flex; align-items: center; gap: 0.85rem; }

        .pm-status-badge {
            font-size: 0.62rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 4px 12px;
            border-radius: 99px;
        }
        .pm-status-pending  { background: #fef3e2; color: #c07d3a; }
        .pm-status-other    { background: #edf5ee; color: #3a7a4a; }

        .pm-order-total-label {
            font-size: 0.62rem;
            font-weight: 600;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: #b5a898;
        }

        .pm-order-total {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            font-weight: 700;
            color: #1a1714;
        }

        /* Items */
        .pm-order-items { padding: 1.1rem 1.4rem; display: flex; flex-direction: column; gap: 0.85rem; }

        .pm-order-item { display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
        .pm-order-item-left { display: flex; align-items: center; gap: 0.85rem; }

        .pm-item-thumb {
            width: 44px; height: 58px;
            border-radius: 6px;
            overflow: hidden;
            background: #f3f0eb;
            flex-shrink: 0;
            box-shadow: 2px 2px 0 #ddd6cc;
        }
        .pm-item-thumb img { width: 100%; height: 100%; object-fit: cover; }
        .pm-item-thumb-empty {
            width: 100%; height: 100%;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.55rem; color: #c9b89a; text-transform: uppercase; letter-spacing: 0.05em;
        }

        .pm-item-title {
            font-size: 0.85rem;
            font-weight: 600;
            color: #1a1714;
            margin-bottom: 0.15rem;
        }
        .pm-item-qty {
            font-size: 0.72rem;
            color: #a89e95;
        }

        .pm-item-subtotal {
            font-size: 0.82rem;
            font-weight: 600;
            color: #5a5048;
            white-space: nowrap;
        }

        /* Card footer */
        .pm-order-footer {
            padding: 0.9rem 1.4rem;
            border-top: 1px solid #f0ece6;
        }

        .pm-btn-detail {
            display: block;
            text-align: center;
            background: #f3f0eb;
            color: #5a5048;
            padding: 0.65rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            text-decoration: none;
            transition: background 0.2s, color 0.2s;
        }
        .pm-btn-detail:hover { background: #1a1714; color: #faf7f3; }
    </style>

    <div class="pm-orders">

        {{-- Header --}}
        <div class="pm-orders-header">
            <div>
                <div class="pm-orders-title-small">PaperMe</div>
                <h1 class="pm-orders-title">Riwayat Pesanan</h1>
            </div>
            <span class="pm-orders-count">{{ $orders->count() }} Pesanan</span>
        </div>

        {{-- Empty --}}
        @if($orders->isEmpty())
            <div class="pm-empty">
                <div class="pm-empty-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <p>Kamu belum pernah melakukan pemesanan.</p>
                <a href="{{ route('books.index') }}" class="pm-empty-link">Mulai Belanja &rarr;</a>
            </div>

        {{-- List --}}
        @else
            <div class="pm-order-list">
                @foreach($orders as $order)
                    <div class="pm-order-card">

                        {{-- Top bar --}}
                        <div class="pm-order-bar">
                            <div class="pm-order-bar-left">
                                <span class="pm-status-badge {{ $order->status == 'pending' ? 'pm-status-pending' : 'pm-status-other' }}">
                                    {{ $order->status }}
                                </span>
                            </div>
                            <div style="text-align:right">
                                <div class="pm-order-total-label">Total Pembayaran</div>
                                <div class="pm-order-total">Rp{{ number_format($order->total_price, 0, ',', '.') }}</div>
                            </div>
                        </div>

                        {{-- Items --}}
                        <div class="pm-order-items">
                            @foreach($order->items as $item)
                                <div class="pm-order-item">
                                    <div class="pm-order-item-left">
                                        <div class="pm-item-thumb">
                                            @if($item->book->image)
                                                <img src="{{ asset('storage/' . $item->book->image) }}" alt="{{ $item->book->title }}">
                                            @else
                                                <div class="pm-item-thumb-empty">Cover</div>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="pm-item-title">{{ $item->book->title }}</div>
                                            <div class="pm-item-qty">{{ $item->quantity }} x Rp{{ number_format($item->price, 0, ',', '.') }}</div>
                                        </div>
                                    </div>
                                    <div class="pm-item-subtotal">Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Footer --}}
                        <div class="pm-order-footer">
                            <a href="{{ route('orders.show', $order->id) }}" class="pm-btn-detail">
                                Lihat Detail Transaksi
                            </a>
                        </div>

                    </div>
                @endforeach
            </div>
        @endif

    </div>

</x-admin-layout>