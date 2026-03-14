<x-admin-layout>
    <x-slot:title>Detail Pesanan #{{ $order->id }} - PaperMe</x-slot:title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap');

        .pm-order-show { font-family: 'DM Sans', sans-serif; max-width: 1000px; margin: 0 auto; }

        /* Back */
        .pm-back {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: #a89e95;
            text-decoration: none;
            margin-bottom: 1.75rem;
            transition: color 0.2s;
        }
        .pm-back:hover { color: #c07d3a; }
        .pm-back:hover svg { transform: translateX(-3px); }
        .pm-back svg { transition: transform 0.2s; }

        /* Page header */
        .pm-show-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #ede8e0;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .pm-show-title-small {
            font-size: 0.65rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #b5a898;
            font-weight: 600;
            margin-bottom: 0.2rem;
        }

        .pm-show-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            font-weight: 700;
            color: #1a1714;
        }

        .pm-show-title span { color: #c9b89a; }

        .pm-status-badge {
            font-size: 0.62rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 6px 16px;
            border-radius: 99px;
            align-self: flex-start;
        }
        .pm-status-pending { background: #fef3e2; color: #c07d3a; }
        .pm-status-other   { background: #edf5ee; color: #3a7a4a; }

        /* Grid */
        .pm-show-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        @media (min-width: 768px) {
            .pm-show-grid { grid-template-columns: 1fr 320px; }
        }

        /* ── Items panel ── */
        .pm-items-panel {
            background: #ffffff;
            border: 1px solid #ede8e0;
            border-radius: 20px;
            overflow: hidden;
        }

        .pm-items-panel-head {
            padding: 1rem 1.4rem;
            background: #faf7f3;
            border-bottom: 1px solid #ede8e0;
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #b5a898;
        }

        .pm-items-list { padding: 1.25rem 1.4rem; display: flex; flex-direction: column; gap: 1.25rem; }

        .pm-item-row {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .pm-item-cover {
            width: 58px; height: 80px;
            border-radius: 7px;
            overflow: hidden;
            background: #f3f0eb;
            flex-shrink: 0;
            box-shadow: 3px 3px 0 #ddd6cc;
        }
        .pm-item-cover img { width: 100%; height: 100%; object-fit: cover; }
        .pm-item-cover-empty {
            width: 100%; height: 100%;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.55rem; color: #c9b89a; text-transform: uppercase;
        }

        .pm-item-info { flex-grow: 1; }

        .pm-item-title {
            font-family: 'Playfair Display', serif;
            font-size: 0.98rem;
            font-weight: 600;
            color: #1a1714;
            margin-bottom: 0.15rem;
        }

        .pm-item-author { font-size: 0.73rem; color: #a89e95; font-style: italic; margin-bottom: 0.25rem; }

        .pm-item-qty { font-size: 0.72rem; color: #b5a898; }

        .pm-item-subtotal {
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            font-weight: 600;
            color: #1a1714;
            white-space: nowrap;
        }

        .pm-item-divider { height: 1px; background: #f0ece6; margin: 0; }

        /* ── Right sidebar ── */
        .pm-right-col { display: flex; flex-direction: column; gap: 1.25rem; }

        /* Summary card */
        .pm-summary-card {
            background: #ffffff;
            border: 1px solid #ede8e0;
            border-radius: 20px;
            overflow: hidden;
        }

        .pm-summary-head {
            padding: 1rem 1.4rem;
            background: #faf7f3;
            border-bottom: 1px solid #ede8e0;
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #b5a898;
        }

        .pm-summary-body { padding: 1.25rem 1.4rem; }

        .pm-summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.82rem;
            color: #7a6f68;
            margin-bottom: 0.85rem;
        }

        .pm-summary-row span:last-child { font-weight: 600; color: #1a1714; }

        .pm-summary-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 0.85rem;
            border-top: 1px solid #ede8e0;
        }

        .pm-summary-total-label {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #5a5048;
        }

        .pm-summary-total-val {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: #1a1714;
        }

        /* Admin control card */
        .pm-admin-card {
            background: #1a1714;
            border-radius: 20px;
            overflow: hidden;
        }

        .pm-admin-head {
            padding: 1rem 1.4rem;
            background: rgba(255,255,255,0.05);
            border-bottom: 1px solid rgba(255,255,255,0.08);
            font-size: 0.62rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #c9b89a;
        }

        .pm-admin-body { padding: 1.25rem 1.4rem; }

        .pm-admin-label {
            font-size: 0.65rem;
            font-weight: 600;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: #7a6f68;
            margin-bottom: 0.5rem;
            display: block;
        }

        .pm-admin-select {
            width: 100%;
            background: rgba(255,255,255,0.07);
            border: 1.5px solid rgba(255,255,255,0.1);
            color: #f3f0eb;
            border-radius: 12px;
            padding: 0.65rem 1rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.82rem;
            font-weight: 600;
            margin-bottom: 1rem;
            outline: none;
            cursor: pointer;
            transition: border-color 0.2s;
        }
        .pm-admin-select:focus { border-color: #c07d3a; }
        .pm-admin-select option { background: #2e2420; }

        .pm-admin-btn {
            width: 100%;
            background: #faf7f3;
            color: #1a1714;
            border: none;
            padding: 0.7rem;
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
        }
        .pm-admin-btn:hover { background: #c07d3a; color: #fff; }
    </style>

    <div class="pm-order-show">

        {{-- Back --}}
        <a href="{{ route('orders.index') }}" class="pm-back">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Riwayat
        </a>

        {{-- Header --}}
        <div class="pm-show-header">
            <div>
                <div class="pm-show-title-small">PaperMe · Pesanan</div>
                <h1 class="pm-show-title">Detail Pesanan <span>#{{ $order->id }}</span></h1>
            </div>
            <span class="pm-status-badge {{ $order->status == 'pending' ? 'pm-status-pending' : 'pm-status-other' }}">
                {{ $order->status }}
            </span>
        </div>

        {{-- Grid --}}
        <div class="pm-show-grid">

            {{-- Items --}}
            <div class="pm-items-panel">
                <div class="pm-items-panel-head">Item Pesanan</div>
                <div class="pm-items-list">
                    @foreach($order->items as $item)
                        <div class="pm-item-row">
                            <div class="pm-item-cover">
                                @if($item->book->image)
                                    <img src="{{ asset('storage/' . $item->book->image) }}" alt="{{ $item->book->title }}">
                                @else
                                    <div class="pm-item-cover-empty">Cover</div>
                                @endif
                            </div>
                            <div class="pm-item-info">
                                <div class="pm-item-title">{{ $item->book->title }}</div>
                                <div class="pm-item-author">{{ $item->book->author }}</div>
                                <div class="pm-item-qty">{{ $item->quantity }} unit × Rp{{ number_format($item->price, 0, ',', '.') }}</div>
                            </div>
                            <div class="pm-item-subtotal">Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</div>
                        </div>
                        @if(!$loop->last)
                            <div class="pm-item-divider"></div>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- Right col --}}
            <div class="pm-right-col">

                {{-- Summary --}}
                <div class="pm-summary-card">
                    <div class="pm-summary-head">Ringkasan</div>
                    <div class="pm-summary-body">
                        <div class="pm-summary-row">
                            <span>Tanggal</span>
                            <span>{{ $order->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="pm-summary-total-row">
                            <span class="pm-summary-total-label">Total Tagihan</span>
                            <span class="pm-summary-total-val">Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Admin control --}}
                @if(auth()->user()->role === 'admin')
                    <div class="pm-admin-card">
                        <div class="pm-admin-head">Admin Control</div>
                        <div class="pm-admin-body">
                            <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <label class="pm-admin-label" for="status">Ubah Status</label>
                                <select name="status" id="status" class="pm-admin-select">
                                    <option value="pending"   {{ $order->status == 'pending'   ? 'selected' : '' }}>Pending</option>
                                    <option value="paid"      {{ $order->status == 'paid'      ? 'selected' : '' }}>Paid</option>
                                    <option value="shipped"   {{ $order->status == 'shipped'   ? 'selected' : '' }}>Shipped</option>
                                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <button type="submit" class="pm-admin-btn">Update Status</button>
                            </form>
                        </div>
                    </div>
                @endif

            </div>
        </div>

    </div>

</x-admin-layout>