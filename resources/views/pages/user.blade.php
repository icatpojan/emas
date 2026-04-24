@extends('layouts.app')

@section('style')
<style>
    .user-card {
        border: none;
        border-radius: 20px;
        background: #fff;
        overflow: hidden;
    }
    .table-gold thead {
        background: var(--dark-bg);
        color: var(--gold-primary);
    }
    .table-gold th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
        padding: 1.25rem !important;
        border: none;
    }
    .table-gold td {
        padding: 1.25rem !important;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
    }
    .role-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.5px;
    }
    .role-admin { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
    .role-kasir { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
    .role-user { background: rgba(107, 114, 128, 0.1); color: #6b7280; }
    .role-member { background: rgba(34, 197, 94, 0.1); color: #22c55e; }

    .search-section {
        background: #fff;
        border-radius: 20px;
        padding: 1.5rem;
        border-bottom: 3px solid var(--gold-primary);
    }
    .btn-gold-sm {
        background: var(--gold-gradient);
        border: none;
        color: #fff !important;
        font-weight: 600;
        padding: 8px 20px;
        border-radius: 12px;
        transition: all 0.3s ease;
    }
</style>
@endsection

@section('content')
<div class="container-fluid pb-5 mt-5 pt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: var(--dark-bg)">Manajemen <span style="color:var(--gold-primary)">Pengguna</span></h2>
            <p class="text-muted mb-0">Kelola akses administrator, kasir, dan data keanggotaan pelanggan.</p>
        </div>
        <button class="btn btn-gold-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="fa fa-user-plus me-2"></i> Tambah Pengguna
        </button>
    </div>

    <!-- Search Section -->
    <div class="search-section shadow-sm mb-4">
        <form action="{{ route('user') }}" method="get">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="small fw-bold text-muted mb-1">CARI NAMA / USERNAME</label>
                    <input type="text" name="username" class="form-control border-0 bg-light rounded-3" placeholder="Masukkan kata kunci..." value="{{ request('username') }}">
                </div>
                <div class="col-md-4">
                    <label class="small fw-bold text-muted mb-1">FILTER ROLE</label>
                    <select name="role" class="form-select border-0 bg-light rounded-3">
                        <option value="">Semua Role</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="kasir" {{ request('role') == 'kasir' ? 'selected' : '' }}>Kasir</option>
                        <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User</option>
                        <option value="member" {{ request('role') == 'member' ? 'selected' : '' }}>Member</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-dark w-100 rounded-3 fw-bold" type="submit" style="height: 42px;"><i class="fa fa-search me-2"></i> FILTER DATA</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="user-card shadow-lg">
        <div class="table-responsive">
            <table class="table table-gold mb-0">
                <thead>
                    <tr>
                        <th width="80">No</th>
                        <th>Informasi Pengguna</th>
                        <th>Role Akses</th>
                        <th>Kontak & Alamat</th>
                        <th class="text-center">ID Member</th>
                        <th class="text-end">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($User as $value)
                    <tr>
                        <td class="fw-bold text-muted">{{ $loop->iteration + ($User->currentPage()-1) * $User->perPage() }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-light rounded-circle p-2 me-3">
                                    <i class="fa fa-user text-muted"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $value->username }}</div>
                                    <small class="text-muted">{{ $value->name ?? 'No Name' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="role-badge role-{{ $value->role }}">{{ $value->role }}</span>
                        </td>
                        <td>
                            <div class="small fw-bold text-dark">{{ $value->telp ?? '-' }}</div>
                            <div class="small text-muted">{{ Str::limit($value->alamat, 30) ?: '-' }}</div>
                        </td>
                        <td class="text-center">
                            <code class="px-2 py-1 bg-light rounded text-dark fw-bold">{{ $value->id_member ?? '-' }}</code>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-light btn-sm rounded-3 shadow-sm border" data-bs-toggle="modal" data-bs-target="#editUserModal-{{ $value->id }}">
                                <i class="fa fa-edit text-warning"></i>
                            </button>
                            <a href="{{ route('user.delete', $value->id) }}" class="btn btn-light btn-sm rounded-3 shadow-sm border ms-1" onclick="return confirm('Hapus user ini?')">
                                <i class="fa fa-trash text-danger"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 py-4 d-flex justify-content-center">
            {{ $User->appends(request()->query())->links() }}
        </div>
    </div>
</div>

<!-- Edit User Modals -->
@foreach ($User as $value)
<div class="modal fade" id="editUserModal-{{ $value->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 bg-light p-4" style="border-radius: 20px 20px 0 0;">
                <h5 class="modal-title fw-bold"><i class="fa fa-user-edit text-warning me-2"></i> Update Data Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('user.update', $value->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">USERNAME</label>
                            <input required type="text" name="username" class="form-control rounded-3 border-0 bg-light" value="{{ $value->username }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">ROLE AKSES</label>
                            <select required name="role" class="form-select rounded-3 border-0 bg-light">
                                <option value="user" {{ $value->role == 'user' ? 'selected' : '' }}>User (Petugas)</option>
                                <option value="kasir" {{ $value->role == 'kasir' ? 'selected' : '' }}>Kasir</option>
                                <option value="admin" {{ $value->role == 'admin' ? 'selected' : '' }}>Administrator</option>
                                <option value="member" {{ $value->role == 'member' ? 'selected' : '' }}>Member (Pelanggan)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">NOMOR TELEPON</label>
                            <input required type="text" name="telp" class="form-control rounded-3 border-0 bg-light" value="{{ $value->telp }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">ALAMAT LENGKAP</label>
                            <input required type="text" name="alamat" class="form-control rounded-3 border-0 bg-light" value="{{ $value->alamat }}">
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold mb-3" style="color: var(--gold-primary)"><i class="fa fa-history me-2"></i>Riwayat Transaksi Emas</h6>
                    <div class="table-responsive" style="max-height: 200px;">
                        <table class="table table-sm small">
                            <thead class="bg-light">
                                <tr>
                                    <th>ID Order</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($value->order as $order)
                                <tr>
                                    <td>#{{ $order->id }}</td>
                                    <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y') }}</td>
                                    <td class="fw-bold">Rp{{ number_format($order->total) }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="text-center text-muted">Belum ada transaksi</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-gold-sm px-4 shadow">Update Pengguna</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 bg-light p-4" style="border-radius: 20px 20px 0 0;">
                <h5 class="modal-title fw-bold"><i class="fa fa-user-plus text-warning me-2"></i> Daftarkan Pengguna Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('user.create') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold small">USERNAME</label>
                            <input required type="text" name="username" placeholder="Masukkan username..." class="form-control rounded-3 border-0 bg-light">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">ROLE AKSES</label>
                            <select required name="role" class="form-select rounded-3 border-0 bg-light">
                                <option value="">Pilih Role...</option>
                                <option value="user">User (Petugas)</option>
                                <option value="kasir">Kasir</option>
                                <option value="admin">Administrator</option>
                                <option value="member">Member (Pelanggan)</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">NOMOR TELEPON</label>
                            <input required type="text" name="telp" placeholder="Contoh: 0812..." class="form-control rounded-3 border-0 bg-light">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">ALAMAT LENGKAP</label>
                            <input required type="text" name="alamat" placeholder="Alamat tinggal..." class="form-control rounded-3 border-0 bg-light">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gold-sm px-4 shadow">Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
