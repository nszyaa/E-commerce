<x-admin-layout>
    <x-slot:title>Dashboard - PaperMe Admin</x-slot:title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap');

        .pm-dash { font-family: 'DM Sans', sans-serif; }

        /* ── Header ── */
        .pm-dash-header {
            display: flex; align-items: flex-end; justify-content: space-between;
            flex-wrap: wrap; gap: 1rem;
            margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 2px solid #d9d4cc;
        }
        .pm-dash-eyebrow { font-size: 0.62rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: #7a6f68; margin-bottom: 0.25rem; }
        .pm-dash-title { font-family: 'Playfair Display', serif; font-size: 1.85rem; font-weight: 700; color: #1a1714; letter-spacing: -0.02em; }
        .pm-dash-title em { font-style: italic; color: #c07d3a; }

        .pm-btn-orders {
            display: inline-flex; align-items: center; gap: 0.45rem;
            background: #1a1714; color: #f7f4f0;
            padding: 0.65rem 1.35rem; border-radius: 12px;
            font-size: 0.75rem; font-weight: 700; letter-spacing: 0.07em; text-transform: uppercase;
            text-decoration: none; transition: background 0.2s, transform 0.15s;
            box-shadow: 0 4px 12px rgba(26,23,20,0.18);
        }
        .pm-btn-orders:hover { background: #3d3530; transform: translateY(-1px); }

        /* ── Stat cards ── */
        .pm-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .pm-stat-card {
            background: #ffffff;
            border: 2px solid #d9d4cc;
            border-radius: 18px;
            padding: 1.4rem 1.5rem;
            display: flex; flex-direction: column; gap: 0.5rem;
            position: relative; overflow: hidden;
            transition: box-shadow 0.25s, transform 0.25s;
        }
        .pm-stat-card:hover { box-shadow: 0 8px 28px rgba(26,23,20,0.10); transform: translateY(-2px); }

        /* Colored accent stripe on top */
        .pm-stat-card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
        }
        .pm-stat-card.books::before  { background: #5b8fa8; }
        .pm-stat-card.users::before  { background: #7a9e7e; }
        .pm-stat-card.orders::before { background: #c07d3a; }
        .pm-stat-card.revenue::before{ background: #3d4f6b; }

        .pm-stat-icon {
            width: 36px; height: 36px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 0.25rem;
        }
        .pm-stat-card.books  .pm-stat-icon { background: #ddeef6; color: #5b8fa8; }
        .pm-stat-card.users  .pm-stat-icon { background: #dff0e0; color: #7a9e7e; }
        .pm-stat-card.orders .pm-stat-icon { background: #fef0e0; color: #c07d3a; }
        .pm-stat-card.revenue .pm-stat-icon { background: #dde2ec; color: #3d4f6b; }

        .pm-stat-label { font-size: 0.65rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: #7a6f68; }
        .pm-stat-value { font-family: 'Playfair Display', serif; font-size: 1.65rem; font-weight: 700; color: #1a1714; line-height: 1; }
        .pm-stat-value sup { font-family: 'DM Sans', sans-serif; font-size: 0.68rem; font-weight: 600; vertical-align: super; color: #7a6f68; }

        /* ── Chart card ── */
        .pm-chart-card {
            background: #ffffff; border: 2px solid #d9d4cc; border-radius: 20px;
            overflow: hidden; margin-bottom: 1.5rem;
        }
        .pm-card-head {
            padding: 1rem 1.5rem; background: #eee9e1; border-bottom: 2px solid #d9d4cc;
            display: flex; align-items: center; gap: 0.6rem;
        }
        .pm-card-head-title { font-size: 0.72rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: #3d3530; }
        .pm-card-body { padding: 1.5rem; }

        /* ── Table card ── */
        .pm-table-card {
            background: #ffffff; border: 2px solid #d9d4cc; border-radius: 20px; overflow: hidden;
        }

        .pm-table { width: 100%; border-collapse: collapse; }
        .pm-table thead { background: #eee9e1; border-bottom: 2px solid #d9d4cc; }
        .pm-table th {
            padding: 0.8rem 1.1rem; font-size: 0.62rem; font-weight: 700;
            letter-spacing: 0.1em; text-transform: uppercase; color: #5a5048;
        }
        .pm-table td { padding: 0.9rem 1.1rem; font-size: 0.84rem; color: #3d3530; border-bottom: 1px solid #ede8e0; }
        .pm-table tr:last-child td { border-bottom: none; }
        .pm-table tbody tr { transition: background 0.15s; }
        .pm-table tbody tr:hover { background: #faf7f3; }

        .pm-table .col-user { font-weight: 600; color: #1a1714; }
        .pm-table .col-total { font-family: 'Playfair Display', serif; font-size: 0.9rem; font-weight: 600; color: #1a1714; }
        .pm-table .col-date { font-size: 0.75rem; color: #9c9289; }

        .pm-badge { font-size: 0.6rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; padding: 3px 10px; border-radius: 99px; }
        .pm-badge-complete { background: #dff0e0; color: #2e6b3a; }
        .pm-badge-pending  { background: #fef0e0; color: #7a4a18; }
    </style>

    <div class="pm-dash">

        {{-- Header --}}
        <div class="pm-dash-header">
            <div>
                <div class="pm-dash-eyebrow">PaperMe · Admin</div>
                <h2 class="pm-dash-title">Admin <em>Dashboard</em></h2>
            </div>
            <a href="{{ route('admin.orders') }}" class="pm-btn-orders">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                Lihat Semua Pesanan
            </a>
        </div>

        {{-- Stats --}}
        <div class="pm-stats-grid">

            <div class="pm-stat-card books">
                <div class="pm-stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div class="pm-stat-label">Total Buku</div>
                <div class="pm-stat-value">{{ $totalBooks }}</div>
            </div>

            <div class="pm-stat-card users">
                <div class="pm-stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div class="pm-stat-label">Total User</div>
                <div class="pm-stat-value">{{ $totalUsers }}</div>
            </div>

            <div class="pm-stat-card orders">
                <div class="pm-stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div class="pm-stat-label">Total Pesanan</div>
                <div class="pm-stat-value">{{ $totalOrders }}</div>
            </div>

            <div class="pm-stat-card revenue">
                <div class="pm-stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="pm-stat-label">Total Pendapatan</div>
                <div class="pm-stat-value"><sup>Rp</sup>{{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </div>

        </div>

        {{-- Chart --}}
        <div class="pm-chart-card">
            <div class="pm-card-head">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" style="color:#7a6f68" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                </svg>
                <span class="pm-card-head-title">Grafik Penjualan</span>
            </div>
            <div class="pm-card-body">
                <div style="height: 300px; position: relative;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Recent orders table --}}
        <div class="pm-table-card">
            <div class="pm-card-head">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" style="color:#7a6f68" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="pm-card-head-title">5 Pesanan Terbaru</span>
            </div>
            <div style="overflow-x:auto">
                <table class="pm-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($latestOrders as $order)
                            <tr>
                                <td class="col-user">{{ $order->user->name }}</td>
                                <td class="col-total">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td>
                                    <span class="pm-badge {{ $order->status == 'completed' ? 'pm-badge-complete' : 'pm-badge-pending' }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="col-date">{{ $order->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('salesChart');
            if (!ctx) return;

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($salesData->pluck('date')) !!},
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: {!! json_encode($salesData->pluck('total')) !!},
                        borderColor: '#c07d3a',
                        backgroundColor: 'rgba(192, 125, 58, 0.08)',
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#c07d3a',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1a1714',
                            titleColor: '#c9b89a',
                            bodyColor: '#f7f4f0',
                            titleFont: { family: 'DM Sans', size: 11, weight: '700' },
                            bodyFont: { family: 'DM Sans', size: 12 },
                            padding: 12,
                            cornerRadius: 10,
                            callbacks: {
                                label: (v) => '  Rp ' + v.raw.toLocaleString('id-ID')
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { color: '#ede8e0' },
                            ticks: { color: '#9c9289', font: { family: 'DM Sans', size: 11 } }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: '#ede8e0' },
                            ticks: {
                                color: '#9c9289',
                                font: { family: 'DM Sans', size: 11 },
                                callback: (v) => 'Rp ' + v.toLocaleString('id-ID')
                            }
                        }
                    }
                }
            });
        });
    </script>

</x-admin-layout>