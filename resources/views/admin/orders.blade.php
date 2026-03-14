<x-admin-layout>
    <x-slot:title>Semua Pesanan - Admin</x-slot:title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap');

        .pm-orders-admin { font-family: 'DM Sans', sans-serif; }

        /* Header */
        .pm-page-header {
            display: flex; align-items: flex-end; justify-content: space-between;
            flex-wrap: wrap; gap: 1rem;
            margin-bottom: 1.75rem; padding-bottom: 1.5rem; border-bottom: 1px solid #ede8e0;
        }
        .pm-page-title-small { font-size: 0.63rem; letter-spacing: 0.12em; text-transform: uppercase; color: #b5a898; font-weight: 600; margin-bottom: 0.2rem; }
        .pm-page-title { font-family: 'Playfair Display', serif; font-size: 1.75rem; font-weight: 700; color: #1a1714; }

        /* Flash */
        .pm-flash {
            display: inline-flex; align-items: center; gap: 0.4rem;
            background: #edf5ee; color: #3a7a4a; border: 1px solid #c3e0c9;
            padding: 0.5rem 1.1rem; border-radius: 99px;
            font-size: 0.75rem; font-weight: 600;
        }

        /* Filter bar */
        .pm-filter-bar {
            display: flex; align-items: center; gap: 0.85rem;
            margin-bottom: 1.5rem; flex-wrap: wrap;
        }
        .pm-filter-label { font-size: 0.68rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #9c9289; }

        .pm-select-wrap { position: relative; }
        .pm-select {
            appearance: none;
            background: #fff; border: 1.5px solid #e5dfd8; border-radius: 12px;
            color: #1a1714; padding: 0.6rem 2.25rem 0.6rem 0.9rem;
            font-family: 'DM Sans', sans-serif; font-size: 0.8rem; font-weight: 600;
            outline: none; cursor: pointer; transition: border-color 0.2s;
        }
        .pm-select:focus { border-color: #c07d3a; }
        .pm-select-arrow {
            pointer-events: none; position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
            color: #b5a898;
        }

        /* Table card */
        .pm-table-card { background: #fff; border: 1px solid #ede8e0; border-radius: 20px; overflow: hidden; }

        .pm-table { width: 100%; border-collapse: collapse; }
        .pm-table thead { background: #faf7f3; border-bottom: 1px solid #ede8e0; }
        .pm-table th {
            padding: 0.85rem 1.1rem; font-size: 0.62rem; font-weight: 700;
            letter-spacing: 0.1em; text-transform: uppercase; color: #b5a898;
        }
        .pm-table td { padding: 0.95rem 1.1rem; font-size: 0.84rem; color: #5a5048; border-bottom: 1px solid #f0ece6; }
        .pm-table tr:last-child td { border-bottom: none; }
        .pm-table tbody tr { transition: background 0.15s; }
        .pm-table tbody tr:hover { background: #faf7f3; }

        .col-center { text-align: center; }
        .col-right  { text-align: right;  }

        .pm-user-name { font-weight: 600; color: #1a1714; }
        .pm-total { font-family: 'Playfair Display', serif; font-size: 0.92rem; font-weight: 600; color: #1a1714; }

        /* Status badges */
        .pm-badge {
            font-size: 0.6rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase;
            padding: 3px 10px; border-radius: 99px;
        }
        .pm-badge-pending  { background: #fef3e2; color: #c07d3a; }
        .pm-badge-complete { background: #edf5ee; color: #3a7a4a; }

        .pm-date { font-size: 0.75rem; color: #a89e95; }

        /* Action buttons */
        .pm-actions { display: flex; align-items: center; justify-content: center; gap: 0.4rem; }

        .pm-btn-detail {
            background: #f3f0eb; color: #5a5048;
            padding: 0.4rem 0.85rem; border-radius: 9px;
            font-size: 0.68rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase;
            text-decoration: none; transition: background 0.2s, color 0.2s;
        }
        .pm-btn-detail:hover { background: #1a1714; color: #faf7f3; }

        .pm-btn-delete {
            background: #f3f0eb; color: #c9b89a; border: none;
            padding: 0.4rem 0.85rem; border-radius: 9px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.68rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase;
            cursor: pointer; transition: background 0.2s, color 0.2s;
        }
        .pm-btn-delete:hover { background: #e05252; color: #fff; }

        /* Pagination */
        .pm-pagination { margin-top: 1.75rem; display: flex; justify-content: center; }
    </style>

    <div class="pm-orders-admin">

        {{-- Header --}}
        <div class="pm-page-header">
            <div>
                <div class="pm-page-title-small">Admin · PaperMe</div>
                <h2 class="pm-page-title">Semua Pesanan</h2>
            </div>
            @if(session('success'))
                <span class="pm-flash">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    {{ session('success') }}
                </span>
            @endif
        </div>

        {{-- Filter --}}
        <div class="pm-filter-bar">
            <span class="pm-filter-label">Filter Status</span>
            <form method="GET">
                <div class="pm-select-wrap">
                    <select name="status" class="pm-select" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="pending"   {{ request('status')=='pending'   ? 'selected' : '' }}>Pending</option>
                        <option value="paid"      {{ request('status')=='paid'      ? 'selected' : '' }}>Paid</option>
                        <option value="shipped"   {{ request('status')=='shipped'   ? 'selected' : '' }}>Shipped</option>
                        <option value="completed" {{ request('status')=='completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status')=='cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <svg class="pm-select-arrow h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg>
                </div>
            </form>
        </div>

        {{-- Table --}}
        <div class="pm-table-card">
            <div style="overflow-x:auto">
                <table class="pm-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th class="col-center">Total</th>
                            <th class="col-center">Status</th>
                            <th class="col-center">Tanggal</th>
                            <th class="col-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td class="pm-user-name">{{ $order->user->name }}</td>
                                <td class="col-center pm-total">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td class="col-center">
                                    <span class="pm-badge {{ $order->status == 'completed' ? 'pm-badge-complete' : 'pm-badge-pending' }}">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="col-center pm-date">{{ $order->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="pm-actions">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="pm-btn-detail">Detail</a>
                                        <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus pesanan ini secara permanen?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="pm-btn-delete">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="pm-pagination">
            {{ $orders->links() }}
        </div>

    </div>

</x-admin-layout>