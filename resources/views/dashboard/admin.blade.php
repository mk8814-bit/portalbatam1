@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard Admin')

@section('sidebar-menu')
    <div class="sidebar-nav-label">Menu Utama</div>
    <a href="{{ route('admin.dashboard') }}" class="sidebar-link active">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
    <a href="#" class="sidebar-link" onclick="switchTab('main','payments'); return false;">
        <i class="fas fa-credit-card"></i> Pembayaran
    </a>
    <a href="#" class="sidebar-link" onclick="switchTab('main','users'); return false;">
        <i class="fas fa-users"></i> Kelola User
    </a>
    <a href="#" class="sidebar-link" onclick="switchTab('main','reports'); return false;">
        <i class="fas fa-chart-bar"></i> Laporan
    </a>
    <a href="#" class="sidebar-link" onclick="switchTab('main','destinations'); return false;">
        <i class="fas fa-map-marker-alt"></i> Destinasi
    </a>
@endsection

@section('content')
<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon gold"><i class="fas fa-users"></i></div>
        <div class="stat-value">{{ $totalUsers }}</div>
        <div class="stat-label">Total Pengguna</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-receipt"></i></div>
        <div class="stat-value">{{ $totalPayments }}</div>
        <div class="stat-label">Total Transaksi</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-clock"></i></div>
        <div class="stat-value">{{ $pendingPayments }}</div>
        <div class="stat-label">Menunggu Review</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
        <div class="stat-value">{{ $approvedPayments }}</div>
        <div class="stat-label">Pembayaran Disetujui</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon brown"><i class="fas fa-wallet"></i></div>
        <div class="stat-value">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</div>
        <div class="stat-label">Pendapatan Bulan Ini</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon gold"><i class="fas fa-chart-line"></i></div>
        <div class="stat-value">Rp {{ number_format($yearlyRevenue, 0, ',', '.') }}</div>
        <div class="stat-label">Pendapatan Tahun Ini</div>
    </div>
</div>

<!-- Tabs -->
<div class="tabs" data-tab-group="main">
    <button class="tab-btn active" data-tab="payments" onclick="switchTab('main','payments')">
        <i class="fas fa-credit-card"></i> Pembayaran
    </button>
    <button class="tab-btn" data-tab="users" onclick="switchTab('main','users')">
        <i class="fas fa-users"></i> Pengguna
    </button>
    <button class="tab-btn" data-tab="reports" onclick="switchTab('main','reports')">
        <i class="fas fa-chart-bar"></i> Laporan
    </button>
    <button class="tab-btn" data-tab="destinations" onclick="switchTab('main','destinations')">
        <i class="fas fa-map"></i> Destinasi
    </button>
</div>

<!-- Tab: Payments -->
<div class="tab-content active" data-tab-content-group="main" data-tab-content="payments">
    <div class="panel">
        <div class="panel-header">
            <h3><i class="fas fa-credit-card"></i> Kelola Pembayaran</h3>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Wisatawan</th>
                            <th>Destinasi</th>
                            <th>Total</th>
                            <th>Tanggal Kunjungan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentPayments as $payment)
                        <tr>
                            <td><strong>{{ $payment->invoice_number }}</strong></td>
                            <td>{{ $payment->user->name ?? '-' }}</td>
                            <td>{{ $payment->destination->name ?? '-' }}</td>
                            <td>Rp {{ number_format($payment->total, 0, ',', '.') }}</td>
                            <td>{{ $payment->visit_date->format('d M Y') }}</td>
                            <td>
                                <span class="badge badge-{{ $payment->status }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    @if($payment->status !== 'approved')
                                    <form action="{{ route('admin.payment.status', $payment) }}" method="POST" style="display:inline;">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="btn btn-success btn-xs" title="Setujui">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    @endif
                                    @if($payment->status === 'pending')
                                    <form action="{{ route('admin.payment.status', $payment) }}" method="POST" style="display:inline;">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="status" value="reviewing">
                                        <button type="submit" class="btn btn-warning btn-xs" title="Review">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </form>
                                    @endif
                                    @if($payment->status !== 'rejected' && $payment->status !== 'approved')
                                    <form action="{{ route('admin.payment.status', $payment) }}" method="POST" style="display:inline;">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="btn btn-danger btn-xs" title="Tolak">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center" style="padding:40px;">
                            <div class="empty-state">
                                <i class="fas fa-receipt"></i>
                                <p>Belum ada transaksi</p>
                            </div>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Tab: Users -->
<div class="tab-content" data-tab-content-group="main" data-tab-content="users">
    <div class="panel">
        <div class="panel-header">
            <h3><i class="fas fa-users"></i> Kelola Pengguna (Ubah Nama & Password)</h3>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Ubah Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge badge-role">{{ str_replace('_', ' ', ucfirst($user->role)) }}</span></td>
                            <td>
                                <form action="{{ route('admin.user.update', $user) }}" method="POST" class="d-flex gap-1 flex-wrap">
                                    @csrf @method('PUT')
                                    <input type="text" name="name" class="form-control" placeholder="Nama baru..." style="width:150px;padding:8px 12px;font-size:0.8rem;">
                                    <input type="password" name="password" class="form-control" placeholder="Password baru..." style="width:150px;padding:8px 12px;font-size:0.8rem;">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-save"></i> Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Tab: Reports -->
<div class="tab-content" data-tab-content-group="main" data-tab-content="reports">
    <div class="panel">
        <div class="panel-header">
            <h3><i class="fas fa-chart-bar"></i> Laporan Keuangan</h3>
            <div class="btn-group">
                <button class="btn btn-primary btn-sm" onclick="loadReport('monthly')">
                    <i class="fas fa-calendar-alt"></i> Laporan Bulanan
                </button>
                <button class="btn btn-outline btn-sm" onclick="loadReport('yearly')">
                    <i class="fas fa-calendar"></i> Laporan Tahunan
                </button>
            </div>
        </div>
        <div class="panel-body">
            <div id="reportResult">
                <div class="empty-state">
                    <i class="fas fa-chart-pie"></i>
                    <p>Klik tombol di atas untuk melihat laporan</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tab: Destinations Status -->
<div class="tab-content" data-tab-content-group="main" data-tab-content="destinations">
    <div class="panel">
        <div class="panel-header">
            <h3><i class="fas fa-map-marked-alt"></i> Status Destinasi & Kuota</h3>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Destinasi</th>
                            <th>Lokasi</th>
                            <th>Sisa Kuota</th>
                            <th>Total Kuota</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($destinations as $dest)
                        <tr>
                            <td><strong>{{ $dest->name }}</strong></td>
                            <td>{{ $dest->location }}</td>
                            <td>
                                <span style="font-weight:700; color: {{ ($dest->quota - $dest->quota_used) > 20 ? 'var(--success)' : 'var(--danger)' }}">
                                    {{ $dest->quota - $dest->quota_used }}
                                </span>
                            </td>
                            <td>{{ $dest->quota }}</td>
                            <td>
                                @if(($dest->quota - $dest->quota_used) > 20)
                                    <span class="badge badge-approved">Tersedia</span>
                                @elseif(($dest->quota - $dest->quota_used) > 0)
                                    <span class="badge badge-pending">Hampir Penuh</span>
                                @else
                                    <span class="badge badge-rejected">Penuh</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function loadReport(type) {
    fetch(`{{ route('admin.report') }}?type=${type}`)
        .then(r => r.json())
        .then(data => {
            let html = `
                <div class="stats-grid" style="margin-bottom:24px;">
                    <div class="stat-card">
                        <div class="stat-icon green"><i class="fas fa-money-bill-wave"></i></div>
                        <div class="stat-value">Rp ${new Intl.NumberFormat('id-ID').format(data.total_revenue)}</div>
                        <div class="stat-label">Total Pendapatan (${data.type === 'monthly' ? 'Bulanan' : 'Tahunan'})</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon blue"><i class="fas fa-receipt"></i></div>
                        <div class="stat-value">${data.total_transactions}</div>
                        <div class="stat-label">Total Transaksi</div>
                    </div>
                </div>
                <p style="color:var(--text-light);margin-bottom:16px;">Periode: <strong>${data.period}</strong></p>
            `;

            if (data.payments.length > 0) {
                html += '<div class="table-responsive"><table><thead><tr><th>Invoice</th><th>Wisatawan</th><th>Destinasi</th><th>Total</th><th>Tanggal</th></tr></thead><tbody>';
                data.payments.forEach(p => {
                    html += `<tr>
                        <td>${p.invoice_number}</td>
                        <td>${p.user?.name || '-'}</td>
                        <td>${p.destination?.name || '-'}</td>
                        <td>Rp ${new Intl.NumberFormat('id-ID').format(p.total)}</td>
                        <td>${new Date(p.created_at).toLocaleDateString('id-ID')}</td>
                    </tr>`;
                });
                html += '</tbody></table></div>';
            }

            document.getElementById('reportResult').innerHTML = html;
        });
}
</script>
@endsection
