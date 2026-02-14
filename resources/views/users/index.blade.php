@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="container-fluid px-4">
    <!-- Page Header -->
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h1 class="display-6 fw-bold mb-1" style="color: #003d82;">
                <i class="fas fa-users me-2"></i>Manajemen Pengguna
            </h1>
            <p class="text-muted mb-0">Kelola akun pengguna dan aksesnya</p>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary btn-lg" id="btnTambahUser">
                <i class="fas fa-plus me-2"></i>Tambah User
            </button>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Table Card -->
    <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
        <div style="background: linear-gradient(135deg, #0056b3, #0066cc); color: white; padding: 20px 24px;">
            <h5 style="margin: 0; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-table"></i> Daftar Pengguna
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="userTable" class="table table-hover mb-0" style="border: none;">
                    <thead style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <tr>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Username</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Email</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Role</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Unit</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px; text-align: center;">Status</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr style="border-bottom: 1px solid #e2e8f0; transition: all 0.2s ease;" onmouseover="this.style.backgroundColor='#f8fafc';" onmouseout="this.style.backgroundColor='white';">
                                <td style="padding: 16px; color: #1e293b; font-weight: 600;">{{ $user->username }}</td>
                                <td style="padding: 16px; color: #1e293b;">{{ $user->email }}</td>
                                <td style="padding: 16px; color: #1e293b;">
                                    <span class="badge" style="background-color: {{ $user->role == 'super_admin' ? '#0056b3' : '#3b82f6' }}; color: white; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                        {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                    </span>
                                </td>
                                <td style="padding: 16px; color: #1e293b;">{{ $user->unit?->nama_unit ?? '-' }}</td>
                                <td style="padding: 16px; text-align: center;">
                                    <span class="badge" style="background-color: {{ $user->status == 'Aktif' ? '#10b981' : '#6b7280' }}; color: white; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                        {{ $user->status }}
                                    </span>
                                </td>
                                <td style="padding: 16px; text-align: center;">
                                    <div style="display: flex; gap: 6px; justify-content: center;">
                                        <!-- Detail Button -->
                                        <button type="button" class="btn btn-sm btn-info detail-user-btn" data-user-id="{{ $user->id }}" data-user-data='@json($user)' title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>

                                        <!-- Edit Button -->
                                        <button type="button" class="btn btn-sm btn-warning edit-user-btn" data-user-id="{{ $user->id }}" data-user-data='@json($user)' title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <!-- Delete Button -->
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus user ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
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
document.addEventListener('DOMContentLoaded', function() {
    // Initialize DataTable dengan config custom
    $('#userTable').DataTable({
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50],
        ordering: false, // ✅ DISABLE SORTING
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 - 0 dari 0 data",
            infoFiltered: "(difilter dari _MAX_ total data)",
            paginate: { 
                next: "Berikutnya", 
                previous: "Sebelumnya" 
            },
            zeroRecords: "Tidak ada data yang cocok",
            emptyTable: "Belum ada data pengguna"
        }
    });

    // DETAIL USER
    document.querySelectorAll('.detail-user-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const userData = JSON.parse(this.getAttribute('data-user-data'));
            showDetailUserModal(userData);
        });
    });

    // EDIT USER
    document.querySelectorAll('.edit-user-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const userData = JSON.parse(this.getAttribute('data-user-data'));
            showEditUserModal(userData);
        });
    });

    // TAMBAH USER
    document.getElementById('btnTambahUser').addEventListener('click', function() {
        showTambahUserModal();
    });
});

function showDetailUserModal(userData) {
    const roleDisplay = userData.role.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
    
    const modal = `
        <div class="modal fade" id="detailUserModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4">
                    <div class="modal-header border-0" style="background: linear-gradient(135deg, #3b82f6, #0056b3); color: white;">
                        <h5 class="modal-title"><i class="fas fa-user-circle me-2"></i>Detail Pengguna</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Username</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0;">${userData.username}</p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Email</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0;">${userData.email}</p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Role</small>
                                <p style="margin: 4px 0 0 0;">
                                    <span class="badge" style="background-color: ${userData.role === 'super_admin' ? '#0056b3' : '#3b82f6'}; color: white; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                        ${roleDisplay}
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Unit Kerja</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0;">${userData.unit?.nama_unit || '-'}</p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Status</small>
                                <p style="margin: 4px 0 0 0;">
                                    <span class="badge" style="background-color: ${userData.status === 'Aktif' ? '#10b981' : '#6b7280'}; color: white; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                        ${userData.status}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0" style="background-color: #f8fafc;">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    removeExistingModal('detailUserModal');
    document.body.insertAdjacentHTML('beforeend', modal);
    new bootstrap.Modal(document.getElementById('detailUserModal')).show();
}

function showEditUserModal(userData) {
    const updateUrl = `/users/${userData.id}`;
    const unitsOptions = `<option value="">- Tidak Ada -</option>@foreach($units as $unit)<option value="{{ $unit->unit_id }}" \${userData.unit_id === '{{ $unit->unit_id }}' ? 'selected' : ''}>{{ $unit->nama_unit }}</option>@endforeach`;
    
    const modal = `
        <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4">
                    <form action="${updateUrl}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-0" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white;">
                            <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Pengguna</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-600">Username</label>
                                    <input type="text" class="form-control" value="${userData.username}" disabled>
                                    <input type="hidden" name="username" value="${userData.username}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-600">Email</label>
                                    <input type="email" name="email" class="form-control" value="${userData.email}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-600">Password</label>
                                    <input type="password" name="password" class="form-control" placeholder="Biarkan kosong jika tidak diubah">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-600">Role</label>
                                    <select name="role" class="form-control" required>
                                        <option value="super_admin" \${userData.role === 'super_admin' ? 'selected' : ''}>Super Admin</option>
                                        <option value="unit_viewer" \${userData.role === 'unit_viewer' ? 'selected' : ''}>Unit Viewer</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-600">Unit Kerja</label>
                                    <select name="unit_id" class="form-control">
                                        ${unitsOptions}
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-600">Status</label>
                                    <select name="status" class="form-control" required>
                                        <option value="Aktif" \${userData.status === 'Aktif' ? 'selected' : ''}>Aktif</option>
                                        <option value="Nonaktif" \${userData.status === 'Nonaktif' ? 'selected' : ''}>Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0" style="background-color: #f8fafc;">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning"><i class="fas fa-save me-2"></i>Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    `;
    
    removeExistingModal('editUserModal');
    document.body.insertAdjacentHTML('beforeend', modal);
    new bootstrap.Modal(document.getElementById('editUserModal')).show();
}

function showTambahUserModal() {
    const unitsOptions = `<option value="">- Tidak Ada -</option>@foreach($units as $unit)<option value="{{ $unit->unit_id }}">{{ $unit->nama_unit }}</option>@endforeach`;
    
    const modal = `
        <div class="modal fade" id="tambahUserModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4">
                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf
                        <div class="modal-header border-0" style="background: linear-gradient(135deg, #0056b3, #003d82); color: white;">
                            <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Tambah Pengguna</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-600">Username</label>
                                    <input type="text" name="username" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-600">Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-600">Password</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-600">Role</label>
                                    <select name="role" class="form-control" required>
                                        <option value="super_admin">Super Admin</option>
                                        <option value="unit_viewer">Unit Viewer</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-600">Unit Kerja</label>
                                    <select name="unit_id" class="form-control">
                                        ${unitsOptions}
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-600">Status</label>
                                    <select name="status" class="form-control">
                                        <option value="Aktif">Aktif</option>
                                        <option value="Nonaktif">Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0" style="background-color: #f8fafc;">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    `;
    
    removeExistingModal('tambahUserModal');
    document.body.insertAdjacentHTML('beforeend', modal);
    new bootstrap.Modal(document.getElementById('tambahUserModal')).show();
}

function removeExistingModal(modalId) {
    const existingModal = document.getElementById(modalId);
    if (existingModal) {
        const modalInstance = bootstrap.Modal.getInstance(existingModal);
        if (modalInstance) {
            modalInstance.dispose();
        }
        existingModal.remove();
    }
    const backdrop = document.querySelector('.modal-backdrop');
    if (backdrop) {
        backdrop.remove();
    }
    document.body.classList.remove('modal-open');
    document.body.style.removeProperty('overflow');
    document.body.style.removeProperty('padding-right');
}
</script>
@endsection

@section('styles')
<style>
    body {
        background-color: #f8fafc !important;
    }

    .form-label {
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .form-control {
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #0056b3;
        background: white;
        box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.1);
    }

    .btn-sm {
        padding: 6px 12px;
        font-size: 13px;
        border-radius: 6px;
        transition: all 0.2s ease;
    }

    .btn-sm:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    /* DataTable custom styling */
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0.375rem 0.75rem !important;
        margin: 0 2px !important;
        border-radius: 6px !important;
    }

    .dataTables_wrapper .dataTables_info {
        padding: 16px !important;
        color: #64748b !important;
    }

    .dataTables_wrapper .dataTables_paginate {
        padding: 16px !important;
    }

    /* Remove sorting arrows */
    table.dataTable thead th {
        cursor: default !important;
    }

    table.dataTable thead .sorting:before,
    table.dataTable thead .sorting:after,
    table.dataTable thead .sorting_asc:before,
    table.dataTable thead .sorting_asc:after,
    table.dataTable thead .sorting_desc:before,
    table.dataTable thead .sorting_desc:after {
        display: none !important;
    }

    @media (max-width: 768px) {
        .table {
            font-size: 12px;
        }

        .btn-sm {
            padding: 4px 8px;
            font-size: 11px;
        }

        .card-body {
            padding: 12px !important;
        }
    }
</style>
@endsection