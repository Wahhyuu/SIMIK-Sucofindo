@extends('layouts.app')

@section('title', 'Manajemen Unit Kerja')

@section('content')
<div class="container-fluid px-4">
    <!-- Page Header -->
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h1 class="display-6 fw-bold mb-1" style="color: #003d82;">
                <i class="fas fa-building me-2"></i>Manajemen Unit Kerja
            </h1>
            <p class="text-muted mb-0">Kelola seluruh unit kerja organisasi</p>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary btn-lg" id="btnTambahUnit">
                <i class="fas fa-plus me-2"></i>Tambah Unit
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
                <i class="fas fa-table"></i> Daftar Unit Kerja
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="unitTable" class="table table-hover mb-0" style="border: none;">
                    <thead style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <tr>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Kode</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Nama Unit</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Alamat</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Penanggung Jawab</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">No HP</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Email</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px; text-align: center;">Status</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($units as $unit)
                            <tr style="border-bottom: 1px solid #e2e8f0; transition: all 0.2s ease;" onmouseover="this.style.backgroundColor='#f8fafc';" onmouseout="this.style.backgroundColor='white';">
                                <td style="padding: 16px; color: #1e293b; font-weight: 600;">{{ $unit->unit_id }}</td>
                                <td style="padding: 16px; color: #1e293b;">{{ $unit->nama_unit }}</td>
                                <td style="padding: 16px; color: #1e293b; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $unit->alamat }}</td>
                                <td style="padding: 16px; color: #1e293b;">{{ $unit->penanggung_jawab }}</td>
                                <td style="padding: 16px; color: #1e293b;">{{ $unit->no_hp }}</td>
                                <td style="padding: 16px; color: #1e293b;">{{ $unit->email }}</td>
                                <td style="padding: 16px; text-align: center;">
                                    <span class="badge" style="background-color: {{ $unit->status == 'Aktif' ? '#10b981' : '#6b7280' }}; color: white; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                        {{ $unit->status }}
                                    </span>
                                </td>
                                <td style="padding: 16px; text-align: center;">
                                    <div style="display: flex; gap: 6px; justify-content: center;">
                                        <!-- Detail Button -->
                                        <button type="button" class="btn btn-sm btn-info detail-unit-btn" data-unit-id="{{ $unit->unit_id }}" data-unit-data='@json($unit)' title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>

                                        <!-- Edit Button -->
                                        <button type="button" class="btn btn-sm btn-warning edit-unit-btn" data-unit-id="{{ $unit->unit_id }}" data-unit-data='@json($unit)' title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <!-- Delete Button -->
                                        <form action="{{ route('unit.destroy', $unit->unit_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus unit ini?');">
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
    $('#unitTable').DataTable({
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
            emptyTable: "Belum ada data unit"
        }
    });

    // DETAIL UNIT
    document.querySelectorAll('.detail-unit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const unitData = JSON.parse(this.getAttribute('data-unit-data'));
            showDetailUnitModal(unitData);
        });
    });

    // EDIT UNIT
    document.querySelectorAll('.edit-unit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const unitData = JSON.parse(this.getAttribute('data-unit-data'));
            showEditUnitModal(unitData);
        });
    });

    // TAMBAH UNIT
    document.getElementById('btnTambahUnit').addEventListener('click', function() {
        showTambahUnitModal();
    });
});

function showDetailUnitModal(unitData) {
    const modal = `
        <div class="modal fade" id="detailUnitModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4">
                    <div class="modal-header border-0" style="background: linear-gradient(135deg, #3b82f6, #0056b3); color: white;">
                        <h5 class="modal-title"><i class="fas fa-building me-2"></i>Detail Unit Kerja</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" style="max-width: 100%; overflow: hidden;">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Kode Unit</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0; word-wrap: break-word; overflow-wrap: break-word;">${unitData.unit_id}</p>
                            </div>
                            <div class="col-md-9">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Nama Unit</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0; word-wrap: break-word; overflow-wrap: break-word;">${unitData.nama_unit}</p>
                            </div>
                            <div class="col-12">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Alamat</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0; word-wrap: break-word; overflow-wrap: break-word;">${unitData.alamat || '-'}</p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Penanggung Jawab</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0; word-wrap: break-word; overflow-wrap: break-word;">${unitData.penanggung_jawab || '-'}</p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">No HP</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0; word-wrap: break-word; overflow-wrap: break-word;">${unitData.no_hp || '-'}</p>
                            </div>
                            <div class="col-md-12">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Email</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0; word-wrap: break-word; overflow-wrap: break-word; word-break: break-all;">${unitData.email || '-'}</p>
                            </div>
                            <div class="col-12">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Status</small>
                                <p style="margin: 4px 0 0 0;">
                                    <span class="badge" style="background-color: ${unitData.status === 'Aktif' ? '#10b981' : '#6b7280'}; color: white; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                        ${unitData.status}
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
    
    removeExistingModal('detailUnitModal');
    document.body.insertAdjacentHTML('beforeend', modal);
    new bootstrap.Modal(document.getElementById('detailUnitModal')).show();
}

function showEditUnitModal(unitData) {
    const updateUrl = `/unit/${unitData.unit_id}`;
    const modal = `
        <div class="modal fade" id="editUnitModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4">
                    <form action="${updateUrl}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-0" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white;">
                            <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Unit Kerja</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label fw-600">Kode Unit</label>
                                    <input type="text" class="form-control" value="${unitData.unit_id}" disabled>
                                </div>
                                <div class="col-md-9">
                                    <label class="form-label fw-600">Nama Unit</label>
                                    <input type="text" name="nama_unit" class="form-control" value="${unitData.nama_unit}" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-600">Alamat</label>
                                    <textarea name="alamat" class="form-control" rows="2">${unitData.alamat || ''}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Penanggung Jawab</label>
                                    <input type="text" name="penanggung_jawab" class="form-control" value="${unitData.penanggung_jawab || ''}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-600">No HP</label>
                                    <input type="text" name="no_hp" class="form-control" value="${unitData.no_hp || ''}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-600">Email</label>
                                    <input type="email" name="email" class="form-control" value="${unitData.email || ''}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-600">Status</label>
                                    <select name="status" class="form-control">
                                        <option value="Aktif" ${unitData.status === 'Aktif' ? 'selected' : ''}>Aktif</option>
                                        <option value="Nonaktif" ${unitData.status === 'Nonaktif' ? 'selected' : ''}>Nonaktif</option>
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
    
    removeExistingModal('editUnitModal');
    document.body.insertAdjacentHTML('beforeend', modal);
    new bootstrap.Modal(document.getElementById('editUnitModal')).show();
}

function showTambahUnitModal() {
    const modal = `
        <div class="modal fade" id="tambahUnitModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4">
                    <form action="{{ route('unit.store') }}" method="POST">
                        @csrf
                        <div class="modal-header border-0" style="background: linear-gradient(135deg, #0056b3, #003d82); color: white;">
                            <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Tambah Unit Kerja</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label fw-600">Kode Unit</label>
                                    <input type="text" name="unit_id" class="form-control" maxlength="3" required>
                                </div>
                                <div class="col-md-9">
                                    <label class="form-label fw-600">Nama Unit</label>
                                    <input type="text" name="nama_unit" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-600">Alamat</label>
                                    <textarea name="alamat" class="form-control" rows="2"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Penanggung Jawab</label>
                                    <input type="text" name="penanggung_jawab" class="form-control">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-600">No HP</label>
                                    <input type="text" name="no_hp" class="form-control">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-600">Email</label>
                                    <input type="email" name="email" class="form-control">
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
    
    removeExistingModal('tambahUnitModal');
    document.body.insertAdjacentHTML('beforeend', modal);
    new bootstrap.Modal(document.getElementById('tambahUnitModal')).show();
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