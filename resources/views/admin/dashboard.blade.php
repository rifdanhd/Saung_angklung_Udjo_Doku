{{-- resources/views/admin/dashboard.blade.php --}}
@extends('admin.layouts.app')
@section('title', 'Dashboard Admin')

@push('styles')
<style>
    .admin-dashboard {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .dash-metrics {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .dash-metric {
        padding: 16px 18px;
    }

    .dash-metric-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
    }

    .dash-metric-label {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: var(--text-muted);
    }

    .dash-metric-value {
        font-size: 28px;
        line-height: 1;
        font-weight: 800;
        color: var(--text);
        margin-top: 7px;
        letter-spacing: -.5px;
    }

    .dash-metric-value.success { color: var(--success); }
    .dash-metric-value.warning { color: #b9821d; }
    .dash-metric-value.accent { color: var(--accent); }

    .dash-metric-note {
        margin-top: 8px;
        font-size: 11px;
        font-weight: 600;
        color: var(--text-muted);
    }

    .dash-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--surface2);
        color: var(--text-muted);
        border: 1px solid var(--border);
        flex-shrink: 0;
    }

    .dash-icon svg {
        width: 16px;
        height: 16px;
    }

    .dash-chart-card {
        padding: 18px 20px;
    }

    .dash-chart-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 16px;
    }

    .dash-chart-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--text);
    }

    .dash-chart-sub {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 3px;
    }

    .dash-chart-canvas {
        position: relative;
        height: 310px;
    }

    .dash-legend {
        margin-top: 14px;
        display: flex;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
    }

    .dash-legend-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 12px;
        color: var(--text-muted);
        font-weight: 500;
    }

    .dash-legend-dot {
        width: 11px;
        height: 11px;
        border-radius: 3px;
        display: inline-block;
    }

    .dash-legend-line {
        width: 28px;
        height: 3px;
        border-radius: 99px;
        display: inline-block;
    }

    .dash-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .dash-list {
        display: flex;
        flex-direction: column;
    }

    .dash-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        padding: 13px 16px;
        border-bottom: 1px solid var(--border);
    }

    .dash-row:last-child {
        border-bottom: none;
    }

    .dash-row-main {
        flex: 1;
        min-width: 0;
    }

    .dash-row-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--text);
    }

    .dash-row-sub {
        font-size: 11.5px;
        color: var(--text-muted);
        margin-top: 2px;
        word-break: break-word;
    }

    .dash-row-right {
        text-align: right;
        flex-shrink: 0;
    }

    .dash-row-amount {
        font-size: 13px;
        font-weight: 800;
        color: #1f1845;
        margin-top: 5px;
    }

    .dash-row-link {
        display: inline-block;
        margin-top: 5px;
        font-size: 11px;
        font-weight: 700;
        color: var(--accent);
        text-decoration: none;
    }

    .dash-row-link:hover {
        color: var(--brand);
    }

    .dash-empty {
        padding: 32px 16px;
        text-align: center;
        color: var(--text-muted);
        font-size: 12px;
        font-weight: 600;
    }

    @media (max-width: 1280px) {
        .dash-metrics {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 980px) {
        .dash-metrics {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dash-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 640px) {
        .dash-metrics {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .dash-metric {
            padding: 14px;
        }

        .dash-metric-value {
            font-size: 24px;
        }

        .dash-chart-card {
            padding: 14px;
        }

        .dash-chart-head {
            flex-direction: column;
            align-items: flex-start;
        }

        .dash-chart-canvas {
            height: 250px;
        }

        .dash-row {
            padding: 11px 12px;
        }
    }
</style>
@endpush

@section('content')
<div class="admin-dashboard">

    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <div class="page-breadcrumb">
                <span>Ringkasan transaksi, pengguna, dan konten website.</span>
            </div>
        </div>
    </div>

    <div class="dash-metrics">
        <div class="card dash-metric">
            <div class="dash-metric-top">
                <div>
                    <div class="dash-metric-label">Total Order</div>
                    <div class="dash-metric-value">{{ number_format($stats['total_orders']) }}</div>
                </div>
                <div class="dash-icon">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
            <div class="dash-metric-note">Semua transaksi tiket</div>
        </div>

        <div class="card dash-metric">
            <div class="dash-metric-top">
                <div>
                    <div class="dash-metric-label">Order Lunas</div>
                    <div class="dash-metric-value success">{{ number_format($stats['paid_orders']) }}</div>
                </div>
                <div class="dash-icon" style="background:var(--success-soft);color:var(--success);border-color:#c0e8d0;">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="dash-metric-note">Status paid</div>
        </div>

        <div class="card dash-metric">
            <div class="dash-metric-top">
                <div>
                    <div class="dash-metric-label">Order Pending</div>
                    <div class="dash-metric-value warning">{{ number_format($stats['pending_orders']) }}</div>
                </div>
                <div class="dash-icon" style="background:var(--warning-soft);color:#b9821d;border-color:#f4ddb0;">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 6v6l4 2M12 22a10 10 0 100-20 10 10 0 000 20z" />
                    </svg>
                </div>
            </div>
            <div class="dash-metric-note">Butuh follow-up pembayaran</div>
        </div>

        <div class="card dash-metric">
            <div class="dash-metric-top">
                <div>
                    <div class="dash-metric-label">Total Revenue</div>
                    <div class="dash-metric-value accent">Rp{{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
                </div>
                <div class="dash-icon" style="background:var(--accent-soft);color:var(--accent);border-color:#ddd4ff;">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 8c-1.657 0-3 1.12-3 2.5S10.343 13 12 13s3 1.12 3 2.5S13.657 18 12 18m0-10v10m9-5a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="dash-metric-note">Akumulasi order lunas</div>
        </div>

        <div class="card dash-metric">
            <div class="dash-metric-top">
                <div>
                    <div class="dash-metric-label">Revenue Hari Ini</div>
                    <div class="dash-metric-value">Rp{{ number_format($stats['today_revenue'], 0, ',', '.') }}</div>
                </div>
                <div class="dash-icon">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
            <div class="dash-metric-note">{{ now()->translatedFormat('d F Y') }}</div>
        </div>

        <div class="card dash-metric">
            <div class="dash-metric-top">
                <div>
                    <div class="dash-metric-label">Total Users</div>
                    <div class="dash-metric-value">{{ number_format($stats['total_users']) }}</div>
                </div>
                <div class="dash-icon">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                    </svg>
                </div>
            </div>
            <div class="dash-metric-note">{{ number_format($stats['visitor_users']) }} visitor • {{ number_format($stats['admin_users']) }} admin</div>
        </div>

        <div class="card dash-metric">
            <div class="dash-metric-top">
                <div>
                    <div class="dash-metric-label">Produk</div>
                    <div class="dash-metric-value">{{ number_format($stats['products']) }}</div>
                </div>
                <div class="dash-icon">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
            </div>
            <div class="dash-metric-note">{{ number_format($stats['articles']) }} artikel dipublish</div>
        </div>

        <div class="card dash-metric">
            <div class="dash-metric-top">
                <div>
                    <div class="dash-metric-label">Testimoni Pending</div>
                    <div class="dash-metric-value warning">{{ number_format($stats['pending_testimonials']) }}</div>
                </div>
                <div class="dash-icon" style="background:var(--warning-soft);color:#b9821d;border-color:#f4ddb0;">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                </div>
            </div>
            <div class="dash-metric-note">Perlu moderasi admin</div>
        </div>
    </div>

    <div class="card dash-chart-card">
        <div class="dash-chart-head">
            <div>
                <div class="dash-chart-title">Tren Order 14 Hari Terakhir</div>
                <div class="dash-chart-sub">Pantau pergerakan order masuk, order lunas, dan revenue harian.</div>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">Lihat Pembayaran →</a>
        </div>

        <div class="dash-chart-canvas">
            <canvas id="orderTrendChart"></canvas>
        </div>

        <div class="dash-legend">
            <span class="dash-legend-item">
                <span class="dash-legend-dot" style="background:#7c6fff;"></span> Total Order
            </span>
            <span class="dash-legend-item">
                <span class="dash-legend-dot" style="background:#22c55e;"></span> Order Lunas
            </span>
            <span class="dash-legend-item">
                <span class="dash-legend-line" style="background:#f59e0b;"></span> Revenue (Rp)
            </span>
        </div>
    </div>

    <div class="dash-grid">
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-title">Order Terbaru</div>
                    <div class="card-sub">Update transaksi paling baru</div>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">Semua Order</a>
            </div>
            <div class="dash-list">
                @forelse($recentOrders as $order)
                    @php
                        $statusBadge = match($order->status) {
                            'paid' => 'badge-success',
                            'pending' => 'badge-warning',
                            'cancelled' => 'badge-danger',
                            'expired' => 'badge-muted',
                            default => 'badge-muted',
                        };
                        $statusLabel = match($order->status) {
                            'paid' => 'Lunas',
                            'pending' => 'Pending',
                            'cancelled' => 'Dibatalkan',
                            'expired' => 'Expired',
                            default => ucfirst((string) $order->status),
                        };
                    @endphp
                    <div class="dash-row">
                        <div class="dash-row-main">
                            <div class="dash-row-title">{{ $order->order_code }}</div>
                            <div class="dash-row-sub">{{ $order->nama_pemesan }} • {{ $order->created_at->translatedFormat('d M Y, H:i') }} WIB</div>
                        </div>
                        <div class="dash-row-right">
                            <span class="badge {{ $statusBadge }}">{{ $statusLabel }}</span>
                            <div class="dash-row-amount">Rp{{ number_format($order->total_bayar, 0, ',', '.') }}</div>
                            <a href="{{ route('admin.orders.show', $order) }}" class="dash-row-link">Detail</a>
                        </div>
                    </div>
                @empty
                    <div class="dash-empty">Belum ada order masuk.</div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-title">Testimoni Pending</div>
                    <div class="card-sub">Antrian testimoni yang belum diapprove</div>
                </div>
                <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline btn-sm">Review Sekarang</a>
            </div>
            <div class="dash-list">
                @forelse($pendingTestimonials as $testimonial)
                    <div class="dash-row">
                        <div class="dash-row-main">
                            <div class="dash-row-title">{{ $testimonial->name }}</div>
                            <div class="dash-row-sub">{{ \Illuminate\Support\Str::limit($testimonial->message, 110) }}</div>
                        </div>
                        <div class="dash-row-right">
                            <span class="badge badge-warning">Pending</span>
                            <a href="{{ route('admin.testimonials.index') }}" class="dash-row-link">Buka</a>
                        </div>
                    </div>
                @empty
                    <div class="dash-empty">Tidak ada testimoni pending. Kerja bagus! ✅</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function () {
    const labels = @json($chartLabels);
    const orders = @json($chartOrders);
    const paid = @json($chartPaid);
    const revenue = @json($chartRevenue);

    new Chart(document.getElementById('orderTrendChart'), {
        data: {
            labels,
            datasets: [
                {
                    type: 'bar',
                    label: 'Total Order',
                    data: orders,
                    backgroundColor: 'rgba(124,111,255,.72)',
                    borderRadius: 6,
                    yAxisID: 'y',
                    order: 2
                },
                {
                    type: 'bar',
                    label: 'Order Lunas',
                    data: paid,
                    backgroundColor: 'rgba(34,197,94,.65)',
                    borderRadius: 6,
                    yAxisID: 'y',
                    order: 3
                },
                {
                    type: 'line',
                    label: 'Revenue',
                    data: revenue,
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245,158,11,.1)',
                    borderWidth: 2.4,
                    pointRadius: 3.6,
                    pointBackgroundColor: '#f59e0b',
                    tension: 0.35,
                    fill: true,
                    yAxisID: 'y2',
                    order: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: { legend: { display: false } },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 11 }, color: '#8b8aaa' }
                },
                y: {
                    beginAtZero: true,
                    position: 'left',
                    ticks: { stepSize: 1, font: { size: 11 }, color: '#8b8aaa' },
                    grid: { color: 'rgba(0,0,0,.05)' }
                },
                y2: {
                    beginAtZero: true,
                    position: 'right',
                    ticks: {
                        font: { size: 11 },
                        color: '#f59e0b',
                        callback: (value) => 'Rp' + Number(value).toLocaleString('id-ID')
                    },
                    grid: { display: false }
                }
            }
        }
    });
})();
</script>
@endsection
