@extends('layouts.app')

@section('title', 'Vendor Dashboard')
@section('page-title', 'Dashboard Vendor')

@section('sidebar-menu')
    <div class="sidebar-nav-label">Menu Utama</div>
    <a href="{{ route('vendor.dashboard') }}" class="sidebar-link active">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
    <a href="#" class="sidebar-link" onclick="switchTab('main','finance'); return false;">
        <i class="fas fa-chart-pie"></i> Keuangan
    </a>
    <a href="#" class="sidebar-link" onclick="switchTab('main','employees'); return false;">
        <i class="fas fa-users"></i> Karyawan
    </a>
    <a href="#" class="sidebar-link" onclick="switchTab('main','attendance'); return false;">
        <i class="fas fa-clipboard-check"></i> Absensi
    </a>
    <a href="#" class="sidebar-link" onclick="switchTab('main','payroll'); return false;">
        <i class="fas fa-money-check-alt"></i> Penggajian
    </a>
@endsection

@section('content')
<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-wallet"></i></div>
        <div class="stat-value">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</div>
        <div class="stat-label">Pendapatan Bulan Ini</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon gold"><i class="fas fa-chart-line"></i></div>
        <div class="stat-value">Rp {{ number_format($yearlyRevenue, 0, ',', '.') }}</div>
        <div class="stat-label">Pendapatan Tahun Ini</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-users"></i></div>
        <div class="stat-value">{{ $employees->count() }}</div>
        <div class="stat-label">Total Karyawan</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-money-check-alt"></i></div>
        <div class="stat-value">{{ $payrolls->where('status', 'pending')->count() }}</div>
        <div class="stat-label">Gaji Belum Dibayar</div>
    </div>
</div>

<!-- Tabs -->
<div class="tabs" data-tab-group="main">
    <button class="tab-btn active" data-tab="finance" onclick="switchTab('main','finance')">
        <i class="fas fa-chart-pie"></i> Keuangan
    </button>
    <button class="tab-btn" data-tab="employees" onclick="switchTab('main','employees')">
        <i class="fas fa-users"></i> Karyawan
    </button>
    <button class="tab-btn" data-tab="attendance" onclick="switchTab('main','attendance')">
        <i class="fas fa-clipboard-check"></i> Absensi
    </button>
    <button class="tab-btn" data-tab="payroll" onclick="switchTab('main','payroll')">
        <i class="fas fa-money-check-alt"></i> Penggajian
    </button>
</div>

<!-- Tab: Finance -->
<div class="tab-content active" data-tab-content-group="main" data-tab-content="finance">
    <div class="panel">
        <div class="panel-header">
            <h3><i class="fas fa-chart-bar"></i> Laporan Keuangan</h3>
            <div class="btn-group">
                <button class="btn btn-primary btn-sm" onclick="toggleFinanceView('monthly')">
                    <i class="fas fa-calendar-alt"></i> Bulanan
                </button>
                <button class="btn btn-outline btn-sm" onclick="toggleFinanceView('yearly')">
                    <i class="fas fa-calendar"></i> Tahunan
                </button>
            </div>
        </div>
        <div class="panel-body">
            <!-- Monthly Finance Chart (simple bar visualization) -->
            <div id="financeChart">
                <h4 style="margin-bottom:20px;color:var(--text-medium);">Pendapatan per Bulan ({{ date('Y') }})</h4>
                <div style="display:flex;align-items:flex-end;gap:8px;height:200px;padding:0 20px;">
                    @php
                        $months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
                        $maxRevenue = $monthlyPayments->max('revenue') ?: 1;
                    @endphp
                    @for($i = 1; $i <= 12; $i++)
                        @php
                            $rev = $monthlyPayments->firstWhere('month', str_pad($i, 2, '0', STR_PAD_LEFT));
                            $amount = $rev ? $rev->revenue : 0;
                            $height = $maxRevenue > 0 ? ($amount / $maxRevenue * 160) : 0;
                        @endphp
                        <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:4px;">
                            <span style="font-size:0.7rem;color:var(--text-light);">
                                {{ $amount > 0 ? 'Rp' . number_format($amount/1000000, 1) . 'jt' : '' }}
                            </span>
                            <div style="width:100%;height:{{ max($height, 4) }}px;background:linear-gradient(180deg, var(--accent-gold), var(--primary));border-radius:6px 6px 0 0;min-height:4px;transition:all 0.5s ease;"></div>
                            <span style="font-size:0.7rem;color:var(--text-light);">{{ $months[$i-1] }}</span>
                        </div>
                    @endfor
                </div>
            </div>

            <div class="stats-grid mt-3">
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-arrow-up"></i></div>
                    <div class="stat-value">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</div>
                    <div class="stat-label">Bulan Ini</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon gold"><i class="fas fa-coins"></i></div>
                    <div class="stat-value">Rp {{ number_format($yearlyRevenue, 0, ',', '.') }}</div>
                    <div class="stat-label">Tahun Ini</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tab: Employees -->
<div class="tab-content" data-tab-content-group="main" data-tab-content="employees">
    <div class="panel">
        <div class="panel-header">
            <h3><i class="fas fa-users"></i> Daftar Karyawan</h3>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Telepon</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $emp)
                        <tr>
                            <td>
                                <div class="d-flex align-center gap-1">
                                    <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--accent-gold),var(--primary));display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:0.85rem;">
                                        {{ strtoupper(substr($emp->name, 0, 1)) }}
                                    </div>
                                    <strong>{{ $emp->name }}</strong>
                                </div>
                            </td>
                            <td>{{ $emp->email }}</td>
                            <td>
                                <span class="badge badge-role">
                                    <i class="fas {{ $emp->role === 'admin' ? 'fa-user-shield' : 'fa-hiking' }}"></i>
                                    {{ str_replace('_', ' ', ucfirst($emp->role)) }}
                                </span>
                            </td>
                            <td>{{ $emp->phone ?? '-' }}</td>
                            <td><span class="badge badge-active">Aktif</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="5">
                            <div class="empty-state">
                                <i class="fas fa-users"></i>
                                <p>Belum ada karyawan</p>
                            </div>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Tab: Attendance -->
<div class="tab-content" data-tab-content-group="main" data-tab-content="attendance">
    <div class="panel">
        <div class="panel-header">
            <h3><i class="fas fa-clipboard-check"></i> Absensi Karyawan</h3>
            <button class="btn btn-primary btn-sm" onclick="openModal('addAttendanceModal')">
                <i class="fas fa-plus"></i> Tambah Absensi
            </button>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Karyawan</th>
                            <th>Tanggal</th>
                            <th>Masuk</th>
                            <th>Pulang</th>
                            <th>Status</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $att)
                        <tr>
                            <td><strong>{{ $att->user->name ?? '-' }}</strong></td>
                            <td>{{ $att->date->format('d M Y') }}</td>
                            <td>{{ $att->clock_in ?? '-' }}</td>
                            <td>{{ $att->clock_out ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $att->status === 'present' ? 'badge-approved' : ($att->status === 'absent' ? 'badge-rejected' : 'badge-pending') }}">
                                    {{ ucfirst($att->status) }}
                                </span>
                            </td>
                            <td>{{ $att->notes ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6">
                            <div class="empty-state">
                                <i class="fas fa-clipboard-check"></i>
                                <p>Belum ada data absensi bulan ini</p>
                            </div>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Tab: Payroll -->
<div class="tab-content" data-tab-content-group="main" data-tab-content="payroll">
    <div class="panel">
        <div class="panel-header">
            <h3><i class="fas fa-money-check-alt"></i> Penggajian Karyawan</h3>
            <button class="btn btn-primary btn-sm" onclick="openModal('addPayrollModal')">
                <i class="fas fa-plus"></i> Buat Gaji
            </button>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Karyawan</th>
                            <th>Bulan</th>
                            <th>Gaji Pokok</th>
                            <th>Bonus</th>
                            <th>Potongan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payrolls as $payroll)
                        <tr>
                            <td><strong>{{ $payroll->user->name ?? '-' }}</strong></td>
                            <td>{{ $payroll->month }} {{ $payroll->year }}</td>
                            <td>Rp {{ number_format($payroll->base_salary, 0, ',', '.') }}</td>
                            <td style="color:var(--success);">+Rp {{ number_format($payroll->bonus, 0, ',', '.') }}</td>
                            <td style="color:var(--danger);">-Rp {{ number_format($payroll->deduction, 0, ',', '.') }}</td>
                            <td><strong>Rp {{ number_format($payroll->total, 0, ',', '.') }}</strong></td>
                            <td>
                                <span class="badge {{ $payroll->status === 'paid' ? 'badge-paid' : 'badge-pending' }}">
                                    {{ $payroll->status === 'paid' ? '✅ Dibayar' : '⏳ Belum Dibayar' }}
                                </span>
                            </td>
                            <td>
                                @if($payroll->status === 'pending')
                                <form action="{{ route('vendor.payroll.pay', $payroll) }}" method="POST" style="display:inline;" onsubmit="return confirm('Bayar gaji karyawan ini?');">
                                    @csrf @method('PUT')
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-money-bill-wave"></i> Bayar
                                    </button>
                                </form>
                                @else
                                <span style="font-size:0.8rem;color:var(--text-light);">{{ $payroll->paid_at?->format('d M Y') }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="8">
                            <div class="empty-state">
                                <i class="fas fa-money-check-alt"></i>
                                <p>Belum ada data penggajian</p>
                            </div>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Add Attendance -->
<div class="modal-overlay" id="addAttendanceModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Tambah Absensi</h3>
            <button class="modal-close" onclick="closeModal('addAttendanceModal')"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('vendor.attendance.add') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>Karyawan</label>
                    <select name="user_id" class="form-control" required>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }} ({{ str_replace('_',' ',ucfirst($emp->role)) }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="date" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="present">Hadir</option>
                            <option value="absent">Tidak Hadir</option>
                            <option value="late">Terlambat</option>
                            <option value="leave">Izin</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Jam Masuk</label>
                        <input type="time" name="clock_in" class="form-control" value="08:00">
                    </div>
                    <div class="form-group">
                        <label>Jam Pulang</label>
                        <input type="time" name="clock_out" class="form-control" value="17:00">
                    </div>
                </div>
                <div class="form-group">
                    <label>Catatan</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Catatan tambahan..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addAttendanceModal')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Add Payroll -->
<div class="modal-overlay" id="addPayrollModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Buat Gaji Karyawan</h3>
            <button class="modal-close" onclick="closeModal('addPayrollModal')"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('vendor.payroll.create') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>Karyawan</label>
                    <select name="user_id" class="form-control" required>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }} ({{ str_replace('_',' ',ucfirst($emp->role)) }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Bulan</label>
                        <select name="month" class="form-control" required>
                            @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $m)
                                <option value="{{ $m }}" {{ $m === now()->translatedFormat('F') ? 'selected' : '' }}>{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tahun</label>
                        <input type="number" name="year" class="form-control" required value="{{ date('Y') }}">
                    </div>
                </div>
                <div class="form-group">
                    <label>Gaji Pokok (Rp)</label>
                    <input type="number" name="base_salary" class="form-control" required min="0" placeholder="5000000">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Bonus (Rp)</label>
                        <input type="number" name="bonus" class="form-control" min="0" value="0" placeholder="0">
                    </div>
                    <div class="form-group">
                        <label>Potongan (Rp)</label>
                        <input type="number" name="deduction" class="form-control" min="0" value="0" placeholder="0">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addPayrollModal')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Buat Gaji</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function toggleFinanceView(type) {
    // Can toggle between monthly and yearly view
    const buttons = document.querySelectorAll('.panel-header .btn-group .btn');
    buttons.forEach(btn => {
        btn.classList.toggle('btn-primary', btn.textContent.toLowerCase().includes(type === 'monthly' ? 'bulanan' : 'tahunan'));
        btn.classList.toggle('btn-outline', !btn.textContent.toLowerCase().includes(type === 'monthly' ? 'bulanan' : 'tahunan'));
    });
}
</script>
@endsection
