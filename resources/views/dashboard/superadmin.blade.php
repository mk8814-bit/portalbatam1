@extends('layouts.app')

@section('title', 'Super Admin Dashboard')
@section('page-title', 'Dashboard Super Admin')

@section('sidebar-menu')
    <div class="sidebar-nav-label">Menu Utama</div>
    <a href="{{ route('superadmin.dashboard') }}" class="sidebar-link active">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
    <a href="#" class="sidebar-link" onclick="switchTab('main','users'); return false;">
        <i class="fas fa-users"></i> Kelola Pengguna
    </a>
    <a href="#" class="sidebar-link" onclick="switchTab('main','destinations'); return false;">
        <i class="fas fa-map-marker-alt"></i> Kelola Destinasi
    </a>
    <a href="#" class="sidebar-link" onclick="switchTab('main','access'); return false;">
        <i class="fas fa-shield-alt"></i> Kontrol Akses
    </a>
@endsection

@section('content')
<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon gold"><i class="fas fa-users"></i></div>
        <div class="stat-value">{{ $users->count() }}</div>
        <div class="stat-label">Total Pengguna</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-map-marked-alt"></i></div>
        <div class="stat-value">{{ $destinations->count() }}</div>
        <div class="stat-label">Total Destinasi</div>
    </div>
    @foreach($usersByRole as $role => $count)
    <div class="stat-card">
        <div class="stat-icon {{ ['super_admin'=>'brown','admin'=>'blue','vendor'=>'orange','tour_guide'=>'green','wisatawan'=>'gold'][$role] ?? 'gold' }}">
            <i class="fas {{ ['super_admin'=>'fa-crown','admin'=>'fa-user-shield','vendor'=>'fa-building','tour_guide'=>'fa-hiking','wisatawan'=>'fa-suitcase-rolling'][$role] ?? 'fa-user' }}"></i>
        </div>
        <div class="stat-value">{{ $count }}</div>
        <div class="stat-label">{{ str_replace('_', ' ', ucfirst($role)) }}</div>
    </div>
    @endforeach
</div>

<!-- Tabs -->
<div class="tabs" data-tab-group="main">
    <button class="tab-btn active" data-tab="users" onclick="switchTab('main','users')">
        <i class="fas fa-users"></i> Pengguna
    </button>
    <button class="tab-btn" data-tab="destinations" onclick="switchTab('main','destinations')">
        <i class="fas fa-map"></i> Destinasi
    </button>
    <button class="tab-btn" data-tab="access" onclick="switchTab('main','access')">
        <i class="fas fa-key"></i> Akses
    </button>
    <button class="tab-btn" data-tab="adduser" onclick="switchTab('main','adduser')">
        <i class="fas fa-user-plus"></i> Tambah User
    </button>
</div>

<!-- Tab: Users -->
<div class="tab-content active" data-tab-content-group="main" data-tab-content="users">
    <div class="panel">
        <div class="panel-header">
            <h3><i class="fas fa-users"></i> Semua Pengguna</h3>
            <button class="btn btn-primary btn-sm" onclick="switchTab('main','adduser')">
                <i class="fas fa-plus"></i> Tambah
            </button>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td>#{{ $user->id }}</td>
                            <td>
                                <strong>{{ $user->name }}</strong>
                                @if($user->id === auth()->id())
                                    <span class="badge badge-role" style="font-size:0.65rem;">Anda</span>
                                @endif
                            </td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge badge-role">{{ str_replace('_', ' ', ucfirst($user->role)) }}</span></td>
                            <td>
                                <span class="badge {{ $user->is_active ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <form action="{{ route('superadmin.user.toggle', $user) }}" method="POST" style="display:inline;">
                                        @csrf @method('PUT')
                                        <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-warning' : 'btn-success' }}">
                                            <i class="fas {{ $user->is_active ? 'fa-ban' : 'fa-check' }}"></i>
                                        </button>
                                    </form>
                                    @if($user->id !== auth()->id())
                                    <form action="{{ route('superadmin.user.delete', $user) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus pengguna ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center">Belum ada pengguna</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Tab: Destinations -->
<div class="tab-content" data-tab-content-group="main" data-tab-content="destinations">
    <div class="panel">
        <div class="panel-header">
            <h3><i class="fas fa-map-marked-alt"></i> Semua Destinasi</h3>
            <button class="btn btn-primary btn-sm" onclick="openModal('addDestinationModal')">
                <i class="fas fa-plus"></i> Tambah Destinasi
            </button>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Lokasi</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Kuota</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($destinations as $dest)
                        <tr>
                            <td><strong>{{ $dest->name }}</strong></td>
                            <td>{{ $dest->location }}</td>
                            <td><span class="badge badge-role">{{ $dest->category }}</span></td>
                            <td>Rp {{ number_format($dest->price, 0, ',', '.') }}</td>
                            <td>{{ $dest->quota - $dest->quota_used }}/{{ $dest->quota }}</td>
                            <td>
                                <form action="{{ route('superadmin.destination.delete', $dest) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus destinasi ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center">Belum ada destinasi</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Tab: Access Control -->
<div class="tab-content" data-tab-content-group="main" data-tab-content="access">
    <div class="panel">
        <div class="panel-header">
            <h3><i class="fas fa-shield-alt"></i> Kontrol Akses & Role</h3>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role Saat Ini</th>
                            <th>Ubah Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        @if($user->id !== auth()->id())
                        <tr>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge badge-role">{{ str_replace('_', ' ', ucfirst($user->role)) }}</span></td>
                            <td>
                                <form action="{{ route('superadmin.user.role', $user) }}" method="POST" class="d-flex gap-1">
                                    @csrf @method('PUT')
                                    <select name="role" class="form-control" style="width:auto;padding:8px 12px;font-size:0.8rem;">
                                        <option value="wisatawan" {{ $user->role === 'wisatawan' ? 'selected' : '' }}>Wisatawan</option>
                                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="vendor" {{ $user->role === 'vendor' ? 'selected' : '' }}>Vendor</option>
                                        <option value="tour_guide" {{ $user->role === 'tour_guide' ? 'selected' : '' }}>Tour Guide</option>
                                        <option value="super_admin" {{ $user->role === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-save"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Tab: Add User -->
<div class="tab-content" data-tab-content-group="main" data-tab-content="adduser">
    <div class="panel">
        <div class="panel-header">
            <h3><i class="fas fa-user-plus"></i> Tambah Pengguna Baru</h3>
        </div>
        <div class="panel-body">
            <form action="{{ route('superadmin.user.create') }}" method="POST">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" required placeholder="Masukkan nama...">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required placeholder="email@example.com">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="Min. 6 karakter">
                    </div>
                    <div class="form-group">
                        <label>Nomor Telepon</label>
                        <input type="text" name="phone" class="form-control" placeholder="08xxxxxxx">
                    </div>
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select name="role" class="form-control" required>
                        <option value="wisatawan">Wisatawan</option>
                        <option value="admin">Admin</option>
                        <option value="vendor">Vendor</option>
                        <option value="tour_guide">Tour Guide</option>
                        <option value="super_admin">Super Admin</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Pengguna
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Add Destination -->
<div class="modal-overlay" id="addDestinationModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Tambah Destinasi Baru</h3>
            <button class="modal-close" onclick="closeModal('addDestinationModal')"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('superadmin.destination.create') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Destinasi</label>
                    <input type="text" name="name" class="form-control" required placeholder="Contoh: Barelang Bridge">
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" required placeholder="Deskripsi lengkap..."></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" name="location" class="form-control" required placeholder="Kota/Area">
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="category" class="form-control" required>
                            <option value="Pantai">Pantai</option>
                            <option value="Budaya">Budaya</option>
                            <option value="Alam">Alam</option>
                            <option value="Hiburan">Hiburan</option>
                            <option value="Belanja">Belanja</option>
                            <option value="Kuliner">Kuliner</option>
                            <option value="Religi">Religi</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Harga Tiket (Rp)</label>
                        <input type="number" name="price" class="form-control" required min="0" placeholder="50000">
                    </div>
                    <div class="form-group">
                        <label>Kuota Pengunjung</label>
                        <input type="number" name="quota" class="form-control" required min="1" placeholder="100">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Biaya Tour Guide (Rp)</label>
                        <input type="number" name="tour_guide_fee" class="form-control" min="0" placeholder="100000">
                    </div>
                    <div class="form-group">
                        <label>Jam Operasional</label>
                        <input type="text" name="operating_hours" class="form-control" placeholder="08:00 - 17:00">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addDestinationModal')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
