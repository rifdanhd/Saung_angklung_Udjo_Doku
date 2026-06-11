@extends('admin.layouts.app')
@section('title', 'Manajemen Pembayaran')

@push('styles')
<style>
    .orders-page {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .orders-stats {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 14px;
    }

    .orders-stat {
        padding: 16px 18px;
    }

    .orders-stat-label {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: var(--text-muted);
        margin-bottom: 8px;
    }

    .orders-stat-value {
        font-size: 30px;
        line-height: 1;
        font-weight: 800;
        color: var(--text);
    }

    .orders-stat-value.success {
        color: var(--success);
    }

    .orders-stat-value.warning {
        color: #b9821d;
    }

    .orders-stat-value.danger {
        color: var(--danger);
    }

    .orders-stat-value.accent {
        color: var(--accent);
        font-size: 24px;
    }

    .orders-filters {
        padding: 14px 16px;
    }

    .orders-filters form {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .orders-search {
        flex: 1;
        min-width: 240px;
        position: relative;
    }

    .orders-search svg {
        position: absolute;
        width: 15px;
        height: 15px;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        pointer-events: none;
    }

    .orders-search input {
        width: 100%;
        height: 40px;
        padding: 0 12px 0 34px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        background: var(--surface2);
        color: var(--text);
        font-size: 13px;
        outline: none;
        transition: all var(--transition);
        font-family: var(--font);
    }

    .orders-search input:focus {
        border-color: var(--border-focus);
        background: var(--surface);
        box-shadow: 0 0 0 3px rgba(124, 111, 255, .12);
    }

    .orders-select {
        height: 40px;
        min-width: 170px;
        padding: 0 12px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        background: var(--surface2);
        color: var(--text);
        font-size: 13px;
        outline: none;
        font-family: var(--font);
    }

    .orders-reset {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-muted);
        text-decoration: none;
        padding: 9px 4px;
    }

    .orders-reset:hover {
        color: var(--accent);
    }

    .orders-table-toolbar {
        padding: 14px 22px 0;
        color: var(--text-muted);
        font-size: 12px;
    }

    .orders-code {
        font-weight: 800;
        font-size: 13px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        letter-spacing: .02em;
        color: #1b1640;
    }

    .orders-name {
        font-size: 13px;
        font-weight: 700;
        color: var(--text);
    }

    .orders-meta {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 1px;
    }

    .orders-main {
        font-size: 13px;
        font-weight: 700;
        color: var(--text);
    }

    .orders-sub {
        font-size: 12px;
        color: var(--text-muted);
    }

    .orders-total {
        font-size: 13px;
        font-weight: 800;
        color: #1f1845;
    }

    .orders-action {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: var(--accent);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .orders-action:hover {
        color: var(--brand);
    }

    .orders-empty {
        text-align: center;
        padding: 42px 14px;
    }

    .orders-empty svg {
        width: 28px;
        height: 28px;
        color: var(--text-muted);
        opacity: .6;
        margin-bottom: 10px;
    }

    .orders-empty p {
        font-size: 13px;
        color: var(--text-muted);
        font-weight: 600;
    }

    @media (max-width: 1300px) {
        .orders-stats {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 980px) {
        .orders-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .orders-search {
            min-width: 100%;
        }
    }

    @media (max-width: 560px) {
        .orders-stats {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="orders-page">

    <div class="page-header">
        <div>
            <h1 class="page-title">Manajemen Pembayaran</h1>
            <div class="page-breadcrumb">
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 18l6-6-6-6"/>
                </svg>
                <span>Orders</span>
            </div>
        </div>
    </div>

    <div class="orders-stats">
        <div class="card orders-stat">
            <div class="orders-stat-label">Total Order</div>
            <div class="orders-stat-value">{{ number_format($stats['total']) }}</div>
        </div>
        <div class="card orders-stat">
            <div class="orders-stat-label">Lunas</div>
            <div class="orders-stat-value success">{{ number_format($stats['paid']) }}</div>
        </div>
        <div class="card orders-stat">
            <div class="orders-stat-label">Pending</div>
            <div class="orders-stat-value warning">{{ number_format($stats['pending']) }}</div>
        </div>
        <div class="card orders-stat">
            <div class="orders-stat-label">Dibatalkan</div>
            <div class="orders-stat-value danger">{{ number_format($stats['cancelled']) }}</div>
        </div>
        <div class="card orders-stat">
            <div class="orders-stat-label">Total Revenue</div>
            <div class="orders-stat-value accent">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="card orders-filters">
        <form method="GET">
            <div class="orders-search">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8" />
                    <path d="M21 21l-4.35-4.35" />
                </svg>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama, email, kode order...">
            </div>
            <select name="status" class="orders-select">
                <option value="">Semua Status</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="paid" @selected(request('status') === 'paid')>Lunas</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>Dibatalkan</option>
                <option value="expired" @selected(request('status') === 'expired')>Expired</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('admin.orders.index') }}" class="orders-reset">Reset</a>
        </form>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Daftar Order</div>
                <div class="card-sub">Semua transaksi pembayaran tiket</div>
            </div>
        </div>

        <div class="orders-table-toolbar">
            @if($orders->total() > 0)
                Menampilkan {{ $orders->firstItem() }}-{{ $orders->lastItem() }} dari {{ $orders->total() }} data
            @else
                Belum ada data order
            @endif
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Tanggal Input</th>
                        <th>Pemesan</th>
                        <th>Kunjungan</th>
                        <th>Tiket</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        @php
                            $badge = match($order->status) {
                                'paid'      => 'badge-success',
                                'pending'   => 'badge-warning',
                                'cancelled' => 'badge-danger',
                                'expired'   => 'badge-muted',
                                default     => 'badge-muted',
                            };
                            $label = match($order->status) {
                                'paid'      => 'Lunas',
                                'pending'   => 'Pending',
                                'cancelled' => 'Dibatalkan',
                                'expired'   => 'Expired',
                                default     => $order->status,
                            };

                            $sesiLabel = match(strtolower((string) $order->sesi)) {
                                'pagi', 'morning'  => '09.00 - 11.00 WIB',
                                'siang', 'noon', 'reg' => '13.00 - 14.30 WIB',
                                'sore', 'evening'  => '15.30 - 17.00 WIB',
                                default            => (string) $order->sesi,
                            };
                        @endphp
                        <tr>
                            <td>
                                <div class="orders-code">{{ $order->order_code }}</div>
                            </td>
                            <td>
                                <div class="orders-main">{{ $order->created_at->format('d M Y') }}</div>
                                <div class="orders-sub">{{ $order->created_at->format('H:i') }} WIB</div>
                            </td>
                            <td>
                                <div class="orders-name">{{ $order->nama_pemesan }}</div>
                                <div class="orders-meta">{{ $order->email }}</div>
                                <div class="orders-meta">{{ $order->no_telepon }}</div>
                            </td>
                            <td>
                                <div class="orders-main">{{ \Carbon\Carbon::parse($order->tanggal_kunjungan)->format('d M Y') }}</div>
                                <div class="orders-sub">{{ $sesiLabel }}</div>
                            </td>
                            <td>
                                <div class="orders-main">{{ $order->total_tiket }} tiket</div>
                            </td>
                            <td>
                                <div class="orders-total">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</div>
                            </td>
                            <td>
                                <span class="badge {{ $badge }}">{{ $label }}</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="orders-action">
                                    Detail
                                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M5 12h14M13 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="orders-empty">
                                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                                    </svg>
                                    <p>Belum ada order masuk.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div style="padding:16px 22px;border-top:1px solid var(--border);">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
