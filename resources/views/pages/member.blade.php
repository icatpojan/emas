@extends('layouts.app')

@section('style')
<style>
    .member-card {
        border: none;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }
    .profile-header {
        background: var(--dark-bg);
        color: #fff;
        padding: 2rem;
        margin-bottom: -1rem;
        position: relative;
    }
    .gold-border-bottom {
        border-bottom: 2px solid var(--gold-primary);
    }
    .tab-nav {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-bottom: 2rem;
    }
    .tab-btn {
        background: #fff;
        border: 1px solid #e2e8f0;
        color: #64748b;
        padding: 10px 30px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }
    .tab-btn.active {
        background: var(--gold-gradient);
        color: #fff;
        border-color: transparent;
        box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
    }
    .info-label {
        color: #94a3b8;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
        margin-bottom: 0.25rem;
    }
    .info-value {
        color: #1e293b;
        font-weight: 600;
        font-size: 1.1rem;
    }
    .order-item {
        border-left: 4px solid var(--gold-primary);
        transition: transform 0.2s ease;
    }
    .order-item:hover {
        transform: translateX(5px);
    }
    .gold-text {
        color: var(--gold-primary);
    }
    #loadingScreen {
        position: fixed;
        inset: 0;
        background-color: var(--dark-bg);
        z-index: 9999;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }
    .loader-circle {
        padding: 5px;
        border: 3px solid var(--gold-primary);
        border-top-color: transparent;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        display: inline-block;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
</style>
@endsection

@section('content')
<div id="loadingScreen">
    <div class="loader-circle mb-3">
        <img src="{{ asset('logotokomas.png') }}" alt="logo" style="width: 60px; border-radius: 50%; padding: 5px;">
    </div>
    <span class="fw-bold tracking-wider" style="color:var(--gold-primary); letter-spacing: 2px;">GOLDMUMTAZA</span>
</div>

<div class="container py-4 px-3" style="min-height: 80vh;">
    <!-- Welcome Section -->
    <div class="profile-header member-card shadow-lg text-center mb-5 rounded-4">
        <div class="mb-3">
            <i class="fa fa-user-circle fa-4x text-warning opacity-75"></i>
        </div>
        <h3 class="fw-bold mb-1">MOHON, <span class="gold-text">{{ auth()->user()->username }}</span></h3>
        <p class="text-muted small mb-0 px-4" style="color: #cbd5e1 !important;">Selamat datang di akun eksklusif pelanggan setia Mumtaza.</p>
    </div>

    <!-- Tab Navigation -->
    <div class="tab-nav">
        <button class="tab-btn active" data-target="#tabProfile"><i class="fa fa-user me-2"></i> Profil</button>
        <button class="tab-btn" data-target="#tabOrder"><i class="fa fa-shopping-bag me-2"></i> Transaksi</button>
    </div>

    <!-- Profile Tab -->
    <div id="tabProfile" class="tab-content-section active animate-fade">
        <div class="member-card p-4">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="mb-4">
                        <div class="info-label">Nama Lengkap</div>
                        <div class="info-value">{{ auth()->user()->username }}</div>
                    </div>
                    <div class="mb-4">
                        <div class="info-label">Alamat Terdaftar</div>
                        <div class="info-value">{{ auth()->user()->alamat ?? '-' }}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <div class="info-label">Nomor Telepon</div>
                        <div class="info-value font-monospace">{{ auth()->user()->telp ?? '-' }}</div>
                    </div>
                    <div class="mb-4">
                        <div class="info-label">Tipe Keanggotaan</div>
                        <div class="info-value text-capitalize"><span class="badge bg-dark text-warning px-3 py-2 rounded-pill">{{ auth()->user()->role }}</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Tab -->
    <div id="tabOrder" class="tab-content-section d-none animate-fade">
        @forelse ($orders as $order)
        <div class="member-card order-item p-4 mb-3">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5 class="fw-bold mb-1 gold-text">Rp {{ number_format($order->total) }}</h5>
                    <small class="text-muted"><i class="fa fa-calendar-alt me-1"></i> {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, H:i') }}</small>
                </div>
                <span class="badge bg-light text-dark border py-2 px-3">{{ strtoupper($order->method_payment) }}</span>
            </div>
            
            <div class="row g-2 small text-muted">
                <div class="col-6">
                    <span class="d-block fw-semibold mb-1">Tipe Transaksi</span>
                    <span class="text-dark">{{ $order->type ?? 'Nota' }}</span>
                </div>
                <div class="col-6 text-end">
                    <span class="d-block fw-semibold mb-1">Lokasi Transaksi</span>
                    <span class="text-dark">{{ $order->alamat ?? 'Toko Mumtaza' }}</span>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-5">
            <i class="fa fa-history fa-4x text-light mb-3"></i>
            <h5 class="text-muted">Belum ada riwayat transaksi emas.</h5>
        </div>
        @endforelse
    </div>
</div>
@endsection

@section('script')
<script>
    document.querySelectorAll('.tab-btn').forEach(button => {
        button.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');

            const target = button.getAttribute('data-target');

            document.querySelectorAll('.tab-content-section').forEach(section => {
                section.classList.add('d-none');
                section.classList.remove('active');
            });

            const activeSection = document.querySelector(target);
            activeSection.classList.remove('d-none');
            activeSection.classList.add('active');
        });
    });

    window.addEventListener('load', function() {
        const loader = document.getElementById('loadingScreen');
        setTimeout(() => {
            loader.style.transition = 'opacity 0.5s ease-out';
            loader.style.opacity = '0';
            setTimeout(() => loader.style.display = 'none', 500);
        }, 800);
    });
</script>
@endsection
