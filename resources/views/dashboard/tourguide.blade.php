@extends('layouts.app')

@section('title', 'Tour Guide Dashboard')
@section('page-title', 'Dashboard Tour Guide')

@section('sidebar-menu')
    <div class="sidebar-nav-label">Menu Utama</div>
    <a href="{{ route('tourguide.dashboard') }}" class="sidebar-link active">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
    <a href="#" class="sidebar-link" onclick="switchTab('main','destinations'); return false;">
        <i class="fas fa-map-marked-alt"></i> Destinasi Wisata
    </a>
    <a href="#" class="sidebar-link" onclick="switchTab('main','notifications'); return false;">
        <i class="fas fa-bell"></i> Notifikasi
        @if($unreadCount > 0)
            <span class="badge badge-pending" style="margin-left:auto;min-width:20px;text-align:center;">{{ $unreadCount }}</span>
        @endif
    </a>
@endsection

@section('topbar-actions')
    <button class="notification-badge" onclick="switchTab('main','notifications')">
        <i class="fas fa-bell"></i>
        @if($unreadCount > 0)
            <span class="badge-count">{{ $unreadCount }}</span>
        @endif
    </button>
@endsection

@section('content')
<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon gold"><i class="fas fa-map-marked-alt"></i></div>
        <div class="stat-value">{{ $destinations->count() }}</div>
        <div class="stat-label">Destinasi Tersedia</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-bell"></i></div>
        <div class="stat-value">{{ $notifications->count() }}</div>
        <div class="stat-label">Total Notifikasi</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-envelope"></i></div>
        <div class="stat-value">{{ $unreadCount }}</div>
        <div class="stat-label">Belum Dibaca</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check-double"></i></div>
        <div class="stat-value">{{ $notifications->where('is_read', true)->count() }}</div>
        <div class="stat-label">Sudah Dibaca</div>
    </div>
</div>

<!-- Tabs -->
<div class="tabs" data-tab-group="main">
    <button class="tab-btn active" data-tab="destinations" onclick="switchTab('main','destinations')">
        <i class="fas fa-map"></i> Destinasi Wisata
    </button>
    <button class="tab-btn" data-tab="notifications" onclick="switchTab('main','notifications')">
        <i class="fas fa-bell"></i> Notifikasi
        @if($unreadCount > 0)
            <span class="badge badge-pending" style="font-size:0.7rem;">{{ $unreadCount }}</span>
        @endif
    </button>
</div>

<!-- Tab: Destinations -->
<div class="tab-content active" data-tab-content-group="main" data-tab-content="destinations">
    <div class="dest-grid">
        @forelse($destinations as $dest)
        <div class="dest-card">
            <div class="dest-card-img">
                @if($dest->image)
                    <img src="{{ $dest->image }}" alt="{{ $dest->name }}">
                @else
                    <i class="fas fa-mountain placeholder-icon"></i>
                @endif
                <span class="dest-category">{{ $dest->category }}</span>
            </div>
            <div class="dest-card-body">
                <h4>{{ $dest->name }}</h4>
                <div class="dest-location">
                    <i class="fas fa-map-marker-alt"></i> {{ $dest->location }}
                </div>
                <p class="dest-desc">{{ $dest->description }}</p>
                <div class="d-flex gap-2 mt-1" style="flex-wrap:wrap;">
                    <span style="font-size:0.8rem;color:var(--text-light);">
                        <i class="fas fa-clock"></i> {{ $dest->operating_hours }}
                    </span>
                    <span style="font-size:0.8rem;color:var(--success);margin-left:auto;">
                        <i class="fas fa-money-bill-wave"></i> Fee: Rp {{ number_format($dest->tour_guide_fee, 0, ',', '.') }}
                    </span>
                </div>
            </div>
            <div class="dest-card-footer">
                <div class="dest-price">
                    <div class="price-label">Harga Tiket</div>
                    <div class="price-value">Rp {{ number_format($dest->price, 0, ',', '.') }}</div>
                </div>
                <div class="dest-rating">
                    @php $avgRating = round($dest->ratings()->avg('rating') ?? 0, 1); @endphp
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star" style="color:{{ $i <= $avgRating ? 'var(--accent-gold)' : '#ddd' }}"></i>
                    @endfor
                    <span style="margin-left:4px;font-size:0.8rem;color:var(--text-light);">{{ $avgRating }}</span>
                </div>
            </div>
        </div>
        @empty
        <div class="empty-state" style="grid-column:1/-1;">
            <i class="fas fa-map"></i>
            <p>Belum ada destinasi wisata</p>
        </div>
        @endforelse
    </div>
</div>

<!-- Tab: Notifications -->
<div class="tab-content" data-tab-content-group="main" data-tab-content="notifications">
    <div class="panel">
        <div class="panel-header">
            <h3><i class="fas fa-bell"></i> Notifikasi Penugasan</h3>
            @if($unreadCount > 0)
            <form action="{{ route('tourguide.notifications.readall') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline btn-sm">
                    <i class="fas fa-check-double"></i> Tandai Semua Dibaca
                </button>
            </form>
            @endif
        </div>
        <div class="panel-body" style="padding:0;">
            <div class="notif-list">
                @forelse($notifications as $notif)
                <div class="notif-item {{ !$notif->is_read ? 'unread' : '' }}" onclick="showNotifDetail({{ $notif->id }}, '{{ addslashes($notif->destination->name ?? '-') }}', '{{ $notif->tourist_name }}', '{{ $notif->visit_date->format('d M Y') }}', '{{ $notif->working_hours }}', {{ $notif->guide_fee }}, '{{ addslashes($notif->message ?? '') }}', {{ $notif->is_read ? 'true' : 'false' }})">
                    @if(!$notif->is_read)
                        <div class="notif-dot"></div>
                    @endif
                    <div class="notif-content">
                        <h5>
                            <i class="fas fa-hiking" style="color:var(--accent-gold);margin-right:6px;"></i>
                            Penugasan ke {{ $notif->destination->name ?? '-' }}
                        </h5>
                        <p>{{ $notif->message }}</p>
                        <p style="margin-top:4px;">
                            <i class="fas fa-calendar"></i> {{ $notif->visit_date->format('d M Y') }} |
                            <i class="fas fa-user"></i> {{ $notif->tourist_name }}
                        </p>
                    </div>
                    <span class="notif-time">{{ $notif->created_at->diffForHumans() }}</span>
                </div>
                @empty
                <div class="empty-state" style="padding:40px;">
                    <i class="fas fa-bell-slash"></i>
                    <p>Belum ada notifikasi</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Notification Detail Modal -->
<div class="modal-overlay" id="notifDetailModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-clipboard-list"></i> Detail Penugasan</h3>
            <button class="modal-close" onclick="closeModal('notifDetailModal')"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <div style="background:linear-gradient(135deg,var(--primary-lightest),var(--bg-cream));padding:24px;border-radius:var(--radius-md);margin-bottom:20px;text-align:center;">
                <i class="fas fa-map-marked-alt" style="font-size:2.5rem;color:var(--primary);margin-bottom:12px;"></i>
                <h3 id="notifDestName" style="color:var(--primary);margin-bottom:4px;"></h3>
                <p style="color:var(--text-light);font-size:0.85rem;">Destinasi Wisata</p>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div style="background:var(--bg-cream);padding:16px;border-radius:var(--radius-sm);border:1px solid var(--primary-lightest);">
                    <div style="font-size:0.75rem;color:var(--text-light);text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">
                        <i class="fas fa-user"></i> Wisatawan
                    </div>
                    <div id="notifTourist" style="font-weight:600;color:var(--text-dark);"></div>
                </div>
                <div style="background:var(--bg-cream);padding:16px;border-radius:var(--radius-sm);border:1px solid var(--primary-lightest);">
                    <div style="font-size:0.75rem;color:var(--text-light);text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">
                        <i class="fas fa-calendar"></i> Tanggal Kunjungan
                    </div>
                    <div id="notifDate" style="font-weight:600;color:var(--text-dark);"></div>
                </div>
                <div style="background:var(--bg-cream);padding:16px;border-radius:var(--radius-sm);border:1px solid var(--primary-lightest);">
                    <div style="font-size:0.75rem;color:var(--text-light);text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">
                        <i class="fas fa-clock"></i> Jam Kerja
                    </div>
                    <div id="notifHours" style="font-weight:600;color:var(--text-dark);"></div>
                </div>
                <div style="background:var(--bg-cream);padding:16px;border-radius:var(--radius-sm);border:1px solid var(--primary-lightest);">
                    <div style="font-size:0.75rem;color:var(--text-light);text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">
                        <i class="fas fa-money-bill-wave"></i> Biaya Tour Guide
                    </div>
                    <div id="notifFee" style="font-weight:700;color:var(--success);font-size:1.1rem;"></div>
                </div>
            </div>

            <div id="notifMessage" style="margin-top:16px;padding:16px;background:#FFF8E1;border-radius:var(--radius-sm);border-left:4px solid var(--accent-gold);font-size:0.9rem;color:var(--text-medium);display:none;">
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeModal('notifDetailModal')">Tutup</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function showNotifDetail(notifId, destName, tourist, date, hours, fee, message, isRead) {
    document.getElementById('notifDestName').textContent = destName;
    document.getElementById('notifTourist').textContent = tourist;
    document.getElementById('notifDate').textContent = date;
    document.getElementById('notifHours').textContent = hours;
    document.getElementById('notifFee').textContent = `Rp ${new Intl.NumberFormat('id-ID').format(fee)}`;

    const msgEl = document.getElementById('notifMessage');
    if (message) {
        msgEl.textContent = message;
        msgEl.style.display = 'block';
    } else {
        msgEl.style.display = 'none';
    }

    openModal('notifDetailModal');

    // Mark as read
    if (!isRead) {
        fetch(`/tourguide/notification/${notifId}/read`, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
            },
        }).then(() => {
            // Update UI
            const badge = document.querySelector('.notification-badge .badge-count');
            if (badge) {
                const count = parseInt(badge.textContent) - 1;
                if (count <= 0) {
                    badge.remove();
                } else {
                    badge.textContent = count;
                }
            }
        });
    }
}
</script>
@endsection
