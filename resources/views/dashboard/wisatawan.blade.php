@extends('layouts.app')

@section('title', 'Wisatawan Dashboard')
@section('page-title', 'Jelajahi Batam')

@section('sidebar-menu')
    <div class="sidebar-nav-label">Menu Utama</div>
    <a href="{{ route('wisatawan.dashboard') }}" class="sidebar-link active">
        <i class="fas fa-compass"></i> Jelajahi
    </a>
    <a href="#" class="sidebar-link" onclick="switchTab('main','favorites'); return false;">
        <i class="fas fa-heart"></i> Favorit Saya
    </a>
    <a href="#" class="sidebar-link" onclick="switchTab('main','payments'); return false;">
        <i class="fas fa-receipt"></i> Riwayat Pembayaran
    </a>
    <a href="#" class="sidebar-link" onclick="switchTab('main','rating'); return false;">
        <i class="fas fa-star"></i> Rating & Ulasan
    </a>
@endsection

@section('content')
<!-- Tabs -->
<div class="tabs" data-tab-group="main">
    <button class="tab-btn active" data-tab="explore" onclick="switchTab('main','explore')">
        <i class="fas fa-compass"></i> Jelajahi
    </button>
    <button class="tab-btn" data-tab="favorites" onclick="switchTab('main','favorites')">
        <i class="fas fa-heart"></i> Favorit
    </button>
    <button class="tab-btn" data-tab="payments" onclick="switchTab('main','payments')">
        <i class="fas fa-receipt"></i> Pembayaran
    </button>
    <button class="tab-btn" data-tab="rating" onclick="switchTab('main','rating')">
        <i class="fas fa-star"></i> Rating
    </button>
</div>

<!-- Tab: Explore Destinations -->
<div class="tab-content active" data-tab-content-group="main" data-tab-content="explore">
    <!-- Search Bar -->
    <div class="search-container" id="searchBar">
        <input type="text" id="searchInput" placeholder="Cari destinasi wisata di Batam..." oninput="filterDestinations()">
        <select id="categoryFilter" onchange="filterDestinations()">
            <option value="">Semua Kategori</option>
            <option value="Pantai">🏖️ Pantai</option>
            <option value="Budaya">🏛️ Budaya</option>
            <option value="Alam">🌿 Alam</option>
            <option value="Hiburan">🎢 Hiburan</option>
            <option value="Belanja">🛍️ Belanja</option>
            <option value="Kuliner">🍜 Kuliner</option>
            <option value="Religi">🕌 Religi</option>
        </select>
        <button class="search-btn" onclick="filterDestinations()">
            <i class="fas fa-search"></i> Cari
        </button>
    </div>

    <!-- Destination Cards -->
    <div class="dest-grid" id="destinationGrid">
        @forelse($destinations as $dest)
        <div class="dest-card" data-name="{{ strtolower($dest->name) }}" data-location="{{ strtolower($dest->location) }}" data-category="{{ $dest->category }}" data-desc="{{ strtolower($dest->description) }}">
            <div class="dest-card-img">
                @if($dest->image)
                    <img src="{{ $dest->image }}" alt="{{ $dest->name }}">
                @else
                    <i class="fas fa-mountain placeholder-icon"></i>
                @endif
                <span class="dest-category">{{ $dest->category }}</span>
                <form action="{{ route('wisatawan.favorite', $dest) }}" method="POST">
                    @csrf
                    <button type="submit" class="dest-favorite {{ in_array($dest->id, $favorites) ? 'favorited' : '' }}">
                        <i class="fas fa-heart" style="color: {{ in_array($dest->id, $favorites) ? 'white' : '#C62828' }}"></i>
                    </button>
                </form>
            </div>
            <div class="dest-card-body">
                <h4>{{ $dest->name }}</h4>
                <div class="dest-location">
                    <i class="fas fa-map-marker-alt"></i> {{ $dest->location }}
                </div>
                <p class="dest-desc">{{ $dest->description }}</p>
                <div class="d-flex gap-1 flex-wrap" style="margin-top:8px;">
                    <span style="font-size:0.8rem;color:var(--text-light);">
                        <i class="fas fa-clock"></i> {{ $dest->operating_hours }}
                    </span>
                    <span style="font-size:0.8rem;color:var(--text-light);margin-left:auto;">
                        <i class="fas fa-users"></i> Sisa {{ $dest->quota - $dest->quota_used }} kuota
                    </span>
                </div>
            </div>
            <div class="dest-card-footer">
                <div class="dest-price">
                    <div class="price-label">Mulai dari</div>
                    <div class="price-value">Rp {{ number_format($dest->price, 0, ',', '.') }}</div>
                </div>
                <button class="btn btn-primary btn-sm" onclick="openPaymentModal({{ $dest->id }}, '{{ addslashes($dest->name) }}', {{ $dest->price }}, {{ $dest->tour_guide_fee }}, {{ $dest->quota - $dest->quota_used }})">
                    <i class="fas fa-ticket-alt"></i> Pesan
                </button>
            </div>
        </div>
        @empty
        <div class="empty-state" style="grid-column:1/-1;">
            <i class="fas fa-map"></i>
            <p>Belum ada destinasi wisata tersedia</p>
        </div>
        @endforelse
    </div>
</div>

<!-- Tab: Favorites -->
<div class="tab-content" data-tab-content-group="main" data-tab-content="favorites">
    <div class="dest-grid">
        @php $hasFavorite = false; @endphp
        @foreach($destinations as $dest)
            @if(in_array($dest->id, $favorites))
                @php $hasFavorite = true; @endphp
                <div class="dest-card">
                    <div class="dest-card-img">
                        @if($dest->image)
                            <img src="{{ $dest->image }}" alt="{{ $dest->name }}">
                        @else
                            <i class="fas fa-mountain placeholder-icon"></i>
                        @endif
                        <span class="dest-category">{{ $dest->category }}</span>
                        <form action="{{ route('wisatawan.favorite', $dest) }}" method="POST">
                            @csrf
                            <button type="submit" class="dest-favorite favorited">
                                <i class="fas fa-heart" style="color:white"></i>
                            </button>
                        </form>
                    </div>
                    <div class="dest-card-body">
                        <h4>{{ $dest->name }}</h4>
                        <div class="dest-location"><i class="fas fa-map-marker-alt"></i> {{ $dest->location }}</div>
                        <p class="dest-desc">{{ $dest->description }}</p>
                    </div>
                    <div class="dest-card-footer">
                        <div class="dest-price">
                            <div class="price-label">Mulai dari</div>
                            <div class="price-value">Rp {{ number_format($dest->price, 0, ',', '.') }}</div>
                        </div>
                        <button class="btn btn-primary btn-sm" onclick="openPaymentModal({{ $dest->id }}, '{{ addslashes($dest->name) }}', {{ $dest->price }}, {{ $dest->tour_guide_fee }}, {{ $dest->quota - $dest->quota_used }})">
                            <i class="fas fa-ticket-alt"></i> Pesan
                        </button>
                    </div>
                </div>
            @endif
        @endforeach
        @if(!$hasFavorite)
        <div class="empty-state" style="grid-column:1/-1;">
            <i class="fas fa-heart"></i>
            <p>Belum ada destinasi favorit. Klik ❤️ pada destinasi untuk menambahkan ke favorit!</p>
        </div>
        @endif
    </div>
</div>

<!-- Tab: Payments -->
<div class="tab-content" data-tab-content-group="main" data-tab-content="payments">
    <div class="panel">
        <div class="panel-header">
            <h3><i class="fas fa-receipt"></i> Riwayat Pembayaran</h3>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Destinasi</th>
                            <th>Tanggal Kunjungan</th>
                            <th>Jumlah</th>
                            <th>Total</th>
                            <th>Metode</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($myPayments as $payment)
                        <tr>
                            <td><strong>{{ $payment->invoice_number }}</strong></td>
                            <td>{{ $payment->destination->name ?? '-' }}</td>
                            <td>{{ $payment->visit_date->format('d M Y') }}</td>
                            <td>{{ $payment->num_visitors }} orang</td>
                            <td>Rp {{ number_format($payment->total, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge badge-role">
                                    {{ str_replace('_', ' ', ucfirst($payment->payment_method)) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $payment->status }}">
                                    @if($payment->status === 'pending') ⏳ Menunggu
                                    @elseif($payment->status === 'reviewing') 🔍 Ditinjau
                                    @elseif($payment->status === 'approved') ✅ Disetujui
                                    @else ❌ Ditolak
                                    @endif
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7">
                            <div class="empty-state">
                                <i class="fas fa-receipt"></i>
                                <p>Belum ada riwayat pembayaran</p>
                            </div>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Tab: Ratings -->
<div class="tab-content" data-tab-content-group="main" data-tab-content="rating">
    <div class="panel">
        <div class="panel-header">
            <h3><i class="fas fa-star"></i> Beri Rating & Ulasan</h3>
        </div>
        <div class="panel-body">
            @php $hasRatable = false; @endphp
            @foreach($myPayments as $payment)
                @if($payment->status === 'approved')
                    @php $hasRatable = true; @endphp
                    <div style="padding:20px;border:1px solid var(--primary-lightest);border-radius:var(--radius-md);margin-bottom:16px;background:var(--bg-cream);">
                        <div class="d-flex justify-between align-center mb-2">
                            <div>
                                <h4 style="font-size:1.1rem;">{{ $payment->destination->name ?? '-' }}</h4>
                                <p style="font-size:0.8rem;color:var(--text-light);">Dikunjungi: {{ $payment->visit_date->format('d M Y') }} | {{ $payment->invoice_number }}</p>
                            </div>
                            @if($payment->rating)
                                <span class="badge badge-approved"><i class="fas fa-check"></i> Sudah Dirating</span>
                            @endif
                        </div>

                        @if($payment->rating)
                            <div class="d-flex gap-1 align-center mt-1">
                                <div class="stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $payment->rating->rating ? 'active' : '' }}"></i>
                                    @endfor
                                </div>
                                <span style="font-size:0.85rem;color:var(--text-medium);margin-left:8px;">{{ $payment->rating->review }}</span>
                            </div>
                        @else
                            <form action="{{ route('wisatawan.rating', $payment) }}" method="POST" class="mt-2">
                                @csrf
                                <div class="d-flex gap-2 align-center flex-wrap">
                                    <div class="stars" id="stars-{{ $payment->id }}">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star" data-rating="{{ $i }}" onclick="setRating({{ $payment->id }}, {{ $i }})"></i>
                                        @endfor
                                    </div>
                                    <input type="hidden" name="rating" id="rating-{{ $payment->id }}" value="5">
                                    <input type="text" name="review" class="form-control" placeholder="Tulis ulasan Anda..." style="flex:1;padding:10px 14px;font-size:0.85rem;">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-paper-plane"></i> Kirim
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                @endif
            @endforeach
            @if(!$hasRatable)
                <div class="empty-state">
                    <i class="fas fa-star"></i>
                    <p>Belum ada kunjungan yang dapat di-rating. Lakukan pembayaran dan tunggu persetujuan admin.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal-overlay" id="paymentModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Pesan Tiket Wisata</h3>
            <button class="modal-close" onclick="closeModal('paymentModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="paymentForm" method="POST">
            @csrf
            <div class="modal-body">
                <div style="background:var(--primary-lightest);padding:16px;border-radius:var(--radius-md);margin-bottom:20px;">
                    <h4 id="paymentDestName" style="color:var(--primary);font-size:1.1rem;"></h4>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal Kunjungan</label>
                        <input type="date" name="visit_date" class="form-control" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                    </div>
                    <div class="form-group">
                        <label>Jumlah Pengunjung</label>
                        <input type="number" name="num_visitors" id="numVisitors" class="form-control" required min="1" value="1" onchange="calculateTotal()">
                    </div>
                </div>

                <div class="form-group">
                    <label>Metode Pembayaran</label>
                    <select name="payment_method" class="form-control" required>
                        <option value="transfer_bank">🏦 Transfer Bank</option>
                        <option value="e_wallet">📱 E-Wallet (OVO/GoPay/Dana)</option>
                        <option value="qris">📲 QRIS</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Catatan (Opsional)</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Tambahkan catatan khusus..."></textarea>
                </div>

                <div style="background:var(--bg-cream);padding:16px;border-radius:var(--radius-md);border:1px solid var(--primary-lightest);">
                    <div class="d-flex justify-between mb-1">
                        <span style="color:var(--text-light);">Harga Tiket</span>
                        <span id="priceDisplay">Rp 0</span>
                    </div>
                    <div class="d-flex justify-between mb-1">
                        <span style="color:var(--text-light);">Biaya Tour Guide</span>
                        <span id="guideFeeDisplay">Rp 0</span>
                    </div>
                    <hr style="border-color:var(--primary-lightest);margin:12px 0;">
                    <div class="d-flex justify-between">
                        <strong style="color:var(--text-dark);">Total Bayar</strong>
                        <strong style="color:var(--primary);font-size:1.2rem;" id="totalDisplay">Rp 0</strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('paymentModal')">Batal</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-credit-card"></i> Bayar Sekarang
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
let currentPrice = 0;
let currentGuideFee = 0;

function filterDestinations() {
    const query = document.getElementById('searchInput').value.toLowerCase();
    const category = document.getElementById('categoryFilter').value;

    document.querySelectorAll('.dest-card').forEach(card => {
        const name = card.dataset.name || '';
        const location = card.dataset.location || '';
        const desc = card.dataset.desc || '';
        const cat = card.dataset.category || '';

        const matchText = name.includes(query) || location.includes(query) || desc.includes(query);
        const matchCat = !category || cat === category;

        card.style.display = matchText && matchCat ? '' : 'none';
    });
}

function openPaymentModal(destId, destName, price, guideFee, quota) {
    if (quota <= 0) {
        alert('Maaf, kuota untuk destinasi ini sudah penuh.');
        return;
    }
    document.getElementById('paymentForm').action = `/wisatawan/payment/${destId}`;
    document.getElementById('paymentDestName').textContent = destName;
    document.getElementById('numVisitors').max = quota;
    currentPrice = price;
    currentGuideFee = guideFee;
    calculateTotal();
    openModal('paymentModal');
}

function calculateTotal() {
    const numVisitors = parseInt(document.getElementById('numVisitors').value) || 1;
    const ticketTotal = currentPrice * numVisitors;
    const total = ticketTotal + currentGuideFee;

    document.getElementById('priceDisplay').textContent = `Rp ${new Intl.NumberFormat('id-ID').format(ticketTotal)} (${numVisitors}x)`;
    document.getElementById('guideFeeDisplay').textContent = `Rp ${new Intl.NumberFormat('id-ID').format(currentGuideFee)}`;
    document.getElementById('totalDisplay').textContent = `Rp ${new Intl.NumberFormat('id-ID').format(total)}`;
}

function setRating(paymentId, rating) {
    document.getElementById(`rating-${paymentId}`).value = rating;
    document.querySelectorAll(`#stars-${paymentId} i`).forEach((star, index) => {
        star.classList.toggle('active', index < rating);
    });
}
</script>
@endsection
