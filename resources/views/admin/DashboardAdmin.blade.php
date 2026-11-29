@extends('layouts.admin.app')

@section('content')
    <div class="page-header">
        <div>
            <h1>Dashboard Admin</h1>
            <p>Ringkasan aktivitas Kia Fresh Laundry.</p>
        </div>
        <a class="primary-btn" href="{{ route('admin.pesanan.index') }}">Kelola Pesanan</a>
    </div>

    <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-inner">
                    <div class="stat-icon bg-blue"><i class="ti ti-report-analytics"></i></div>
                    <div>
                        <h2>Total Penjualan</h2>
                        <h3>$25,000</h3>
                        <p class="text-success-strong">+5% dari bulan lalu</p>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-inner">
                    <div class="stat-icon bg-green"><i class="ti ti-repeat"></i></div>
                    <div>
                        <h2>Total Pembelian</h2>
                        <h3>$18,000</h3>
                        <p class="text-success-strong">+22% dari bulan lalu</p>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-inner">
                    <div class="stat-icon bg-cyan"><i class="ti ti-currency-dollar"></i></div>
                    <div>
                        <h2>Total Pengeluaran</h2>
                        <h3>$9,000</h3>
                        <p class="text-info-strong">+10% dari bulan lalu</p>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-inner">
                    <div class="stat-icon bg-yellow"><i class="ti ti-notes"></i></div>
                    <div>
                        <h2>Tagihan Jatuh Tempo</h2>
                        <h3>$25,000</h3>
                        <p class="text-warning-strong">+35% dari bulan lalu</p>
                    </div>
                </div>
            </div>
    </div>

    <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-header">
                    <div>
                        <h3>$25,458</h3>
                        <span>Total Laba</span>
                    </div>
                    <div class="summary-icon bg-blue"><i class="ti ti-chart-area-line"></i></div>
                </div>
                <div class="summary-meta">
                    <div><span class="text-success-strong">+35%</span> dari bulan lalu</div>
                    <a href="{{ route('admin.pesanan.index') }}">Lihat</a>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-header">
                    <div>
                        <h3>$45,458</h3>
                        <span>Total Pengembalian</span>
                    </div>
                    <div class="summary-icon" style="background: linear-gradient(135deg, #fca5a5, #ef4444);"><i
                            class="ti ti-credit-card"></i></div>
                </div>
                <div class="summary-meta">
                    <div><span style="color: var(--danger);">-20%</span> dari bulan lalu</div>
                    <a href="{{ route('admin.promo.index') }}">Lihat</a>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-header">
                    <div>
                        <h3>$34,458</h3>
                        <span>Total Pengeluaran</span>
                    </div>
                    <div class="summary-icon" style="background: linear-gradient(135deg, #fcd34d, #f59e0b);"><i
                            class="ti ti-cash-banknote"></i></div>
                </div>
                <div class="summary-meta">
                    <div><span class="text-warning-strong">-20%</span> dari bulan lalu</div>
                    <a href="{{ route('admin.layanan.index') }}">Lihat</a>
                </div>
            </div>
    </div>
@endsection
