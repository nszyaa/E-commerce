<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #{{ $order->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap');

        body { font-family: 'DM Sans', sans-serif; background: #f0ebe3; }

        .pm-wrap { max-width: 900px; margin: 0 auto; padding: 2.5rem 1.5rem; }

        /* Back */
        .pm-back {
            display: inline-flex; align-items: center; gap: 0.4rem;
            font-size: 0.73rem; font-weight: 600; letter-spacing: 0.07em; text-transform: uppercase;
            color: #a89e95; text-decoration: none; margin-bottom: 1.75rem; transition: color 0.2s;
        }
        .pm-back:hover { color: #c07d3a; }
        .pm-back:hover svg { transform: translateX(-3px); }
        .pm-back svg { transition: transform 0.2s; }

        /* Page header */
        .pm-page-header {
            display: flex; align-items: flex-start; justify-content: space-between;
            flex-wrap: wrap; gap: 1rem;
            margin-bottom: 1.75rem; padding-bottom: 1.5rem; border-bottom: 1px solid #ede8e0;
        }
        .pm-page-title-small { font-size: 0.63rem; letter-spacing: 0.12em; text-transform: uppercase; color: #b5a898; font-weight: 600; margin-bottom: 0.2rem; }
        .pm-page-title { font-family: 'Playfair Display', serif; font-size: 1.65rem; font-weight: 700; color: #1a1714; }
        .pm-page-title span { color: #c9b89a; }

        /* Status badge */
        .pm-badge {
            font-size: 0.62rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase;
            padding: 5px 14px; border-radius: 99px; align-self: flex-start; margin-top: 0.25rem;
        }
        .pm-badge-pending  { background: #fef3e2; color: #c07d3a; }
        .pm-badge-complete { background: #edf5ee; color: #3a7a4a; }

        /* Cards */
        .pm-card {
            background: #fff; border: 1px solid #ede8e0; border-radius: 20px; overflow: hidden; margin-bottom: 1.25rem;
        }
        .pm-card-head {
            padding: 0.9rem 1.5rem; background: #faf7f3; border-bottom: 1px solid #ede8e0;
            font-size: 0.63rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: #b5a898;
            display: flex; align-items: center; gap: 0.5rem;
        }
        .pm-card-body { padding: 1.4rem 1.5rem; }

        /* Buyer info */
        .pm-buyer-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
        @media (max-width: 540px) { .pm-buyer-grid { grid-template-columns: 1fr; } }

        .pm-info-label { font-size: 0.63rem; font-weight: 600; letter-spacing: 0.09em; text-transform: uppercase; color: #b5a898; margin-bottom: 0.3rem; }
        .pm-info-name { font-family: 'Playfair Display', serif; font-size: 1.05rem; font-weight: 600; color: #1a1714; margin-bottom: 0.15rem; }
        .pm-info-email { font-size: 0.8rem; color: #9c9289; }
        .pm-info-date { font-size: 0.78rem; color: #9c9289; font-style: italic; margin-top: 0.25rem; }

        .pm-total-block { text-align: right; }
        .pm-total-val { font-family: 'Playfair Display', serif; font-size: 1.45rem; font-weight: 700; color: #1a1714; }
        .pm-total-val sup { font-family: 'DM Sans', sans-serif; font-size: 0.7rem; font-weight: 500; vertical-align: super; color: #8a7e78; }

        .pm-card-sep { height: 1px; background: #f0ece6; margin: 1rem 0; }

        /* Table */
        .pm-table { width: 100%; border-collapse: collapse; }
        .pm-table thead tr { border-bottom: 1px solid #ede8e0; }
        .pm-table th {
            padding: 0.65rem 0.75rem; font-size: 0.62rem; font-weight: 700;
            letter-spacing: 0.1em; text-transform: uppercase; color: #b5a898;
            background: #faf7f3;
        }
        .pm-table th:first-child { border-radius: 8px 0 0 8px; }
        .pm-table th:last-child { border-radius: 0 8px 8px 0; }
        .pm-table td { padding: 0.9rem 0.75rem; font-size: 0.84rem; color: #5a5048; border-bottom: 1px solid #f0ece6; }
        .pm-table tr:last-child td { border-bottom: none; }
        .pm-table .col-book { font-weight: 600; color: #1a1714; }
        .pm-table .col-right { text-align: right; }
        .pm-table .col-center { text-align: center; }
        .pm-table .col-subtotal { font-family: 'Playfair Display', serif; font-size: 0.95rem; font-weight: 600; color: #1a1714; }

        /* Update status */
        .pm-update-card { background: #1a1714; border-radius: 20px; overflow: hidden; margin-bottom: 1.25rem; }
        .pm-update-head {
            padding: 0.9rem 1.5rem; background: rgba(255,255,255,0.05); border-bottom: 1px solid rgba(255,255,255,0.08);
            font-size: 0.63rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: #c9b89a;
        }
        .pm-update-body { padding: 1.4rem 1.5rem; display: flex; flex-wrap: wrap; align-items: flex-end; gap: 1rem; }

        .pm-update-label { font-size: 0.63rem; font-weight: 600; letter-spacing: 0.09em; text-transform: uppercase; color: #7a6f68; margin-bottom: 0.4rem; display: block; }

        .pm-select-wrap { position: relative; }
        .pm-select {
            appearance: none;
            background: rgba(255,255,255,0.07); border: 1.5px solid rgba(255,255,255,0.1);
            color: #f3f0eb; border-radius: 12px; padding: 0.65rem 2.5rem 0.65rem 1rem;
            font-family: 'DM Sans', sans-serif; font-size: 0.84rem; font-weight: 600;
            outline: none; cursor: pointer; transition: border-color 0.2s; min-width: 180px;
        }
        .pm-select:focus { border-color: #c07d3a; }
        .pm-select option { background: #2e2420; }
        .pm-select-arrow {
            pointer-events: none; position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
            color: #7a6f68;
        }

        .pm-update-btn {
            background: #faf7f3; color: #1a1714; border: none;
            padding: 0.68rem 1.75rem; border-radius: 12px;
            font-family: 'DM Sans', sans-serif; font-size: 0.75rem; font-weight: 700;
            letter-spacing: 0.08em; text-transform: uppercase; cursor: pointer;
            transition: background 0.2s, color 0.2s;
        }
        .pm-update-btn:hover { background: #c07d3a; color: #fff; }
    </style>
</head>
<body>
<div class="pm-wrap">

    {{-- Back --}}
    <a href="{{ route('admin.orders') }}" class="pm-back">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali ke Daftar Pesanan
    </a>

    {{-- Header --}}
    <div class="pm-page-header">
        <div>
            <div class="pm-page-title-small">Admin · Pesanan</div>
            <h2 class="pm-page-title">Detail Pesanan <span>#{{ $order->id }}</span></h2>
        </div>
        <span class="pm-badge {{ $order->status == 'completed' ? 'pm-badge-complete' : 'pm-badge-pending' }}">
            {{ ucfirst($order->status) }}
        </span>
    </div>

    {{-- Buyer info card --}}
    <div class="pm-card">
        <div class="pm-card-head">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            Informasi Pembeli
        </div>
        <div class="pm-card-body">
            <div class="pm-buyer-grid">
                <div>
                    <div class="pm-info-label">Pembeli</div>
                    <div class="pm-info-name">{{ $order->user->name }}</div>
                    <div class="pm-info-email">{{ $order->user->email }}</div>
                    <div class="pm-info-date">{{ $order->created_at->format('d M Y H:i') }}</div>
                </div>
                <div class="pm-total-block">
                    <div class="pm-info-label">Total Pembayaran</div>
                    <div class="pm-total-val"><sup>Rp</sup>{{ number_format($order->total_price, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Items card --}}
    <div class="pm-card">
        <div class="pm-card-head">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            Item Dibeli
        </div>
        <div class="pm-card-body" style="padding-top:0.75rem">
            <div style="overflow-x:auto">
                <table class="pm-table">
                    <thead>
                        <tr>
                            <th>Buku</th>
                            <th class="col-center">Harga</th>
                            <th class="col-center">Qty</th>
                            <th class="col-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td class="col-book">{{ $item->book->title }}</td>
                                <td class="col-center">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="col-center">{{ $item->quantity }}</td>
                                <td class="col-right col-subtotal">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Update status --}}
    <div class="pm-update-card">
        <div class="pm-update-head">Update Status Pesanan</div>
        <div class="pm-update-body">
            <form method="POST" action="{{ route('admin.orders.update', $order->id) }}" style="display:flex;flex-wrap:wrap;align-items:flex-end;gap:1rem">
                @csrf
                @method('PUT')
                <div>
                    <label class="pm-update-label">Status</label>
                    <div class="pm-select-wrap">
                        <select name="status" class="pm-select">
                            <option value="pending"   {{ $order->status == 'pending'   ? 'selected' : '' }}>Pending</option>
                            <option value="paid"      {{ $order->status == 'paid'      ? 'selected' : '' }}>Paid</option>
                            <option value="shipped"   {{ $order->status == 'shipped'   ? 'selected' : '' }}>Shipped</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        <svg class="pm-select-arrow h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg>
                    </div>
                </div>
                <button type="submit" class="pm-update-btn">Simpan Perubahan</button>
            </form>
        </div>
    </div>

</div>
</body>
</html>