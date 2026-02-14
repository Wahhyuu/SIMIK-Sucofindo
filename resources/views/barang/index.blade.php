@extends('layouts.app')

@section('title', 'Manajemen Barang')

@section('content')
<div class="container-fluid px-4">
    <!-- Page Header -->
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h1 class="display-6 fw-bold mb-1" style="color: #003d82;">
                <i class="fas fa-box me-2"></i>Manajemen Barang
            </h1>
            <p class="text-muted mb-0">Kelola seluruh inventaris barang Sucofindo</p>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary btn-lg" id="btnTambahBarang">
                <i class="fas fa-plus me-2"></i>Tambah Barang
            </button>
        </div>
    </div>

    <!-- Enhanced Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- Total Barang -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body p-4 text-white">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="mb-1 opacity-75" style="font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Total Barang</p>
                            <h2 class="mb-0 fw-bold" style="font-size: 2.5rem;">{{ $totalBarang }}</h2>
                        </div>
                        <div style="width: 56px; height: 56px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-boxes fa-2x"></i>
                        </div>
                    </div>
                    <small class="opacity-75"><i class="fas fa-database me-1"></i>Seluruh inventaris</small>
                </div>
            </div>
        </div>

        <!-- Barang Sudah Monitoring -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; background: linear-gradient(135deg, #06d6a0 0%, #118ab2 100%);">
                <div class="card-body p-4 text-white">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="mb-1 opacity-75" style="font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Sudah Monitoring</p>
                            <h2 class="mb-0 fw-bold" style="font-size: 2.5rem;">{{ $barangSudahMonitoring }}</h2>
                        </div>
                        <div style="width: 56px; height: 56px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-clipboard-check fa-2x"></i>
                        </div>
                    </div>
                    <small class="opacity-75"><i class="fas fa-check-circle me-1"></i>Termonitor dengan baik</small>
                </div>
            </div>
        </div>

        <!-- Barang Belum Monitoring -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body p-4 text-white">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="mb-1 opacity-75" style="font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Belum Monitoring</p>
                            <h2 class="mb-0 fw-bold" style="font-size: 2.5rem;">{{ $barangBelumMonitoring }}</h2>
                        </div>
                        <div style="width: 56px; height: 56px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-exclamation-triangle fa-2x"></i>
                        </div>
                    </div>
                    <small class="opacity-75"><i class="fas fa-clock me-1"></i>Perlu ditambahkan</small>
                </div>
            </div>
        </div>

        <!-- Barang Kondisi Rusak -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; background: linear-gradient(135deg, #ff6b6b 0%, #c92a2a 100%);">
                <div class="card-body p-4 text-white">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="mb-1 opacity-75" style="font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Kondisi Rusak</p>
                            <h2 class="mb-0 fw-bold" style="font-size: 2.5rem;">{{ $barangRusak }}</h2>
                        </div>
                        <div style="width: 56px; height: 56px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-tools fa-2x"></i>
                        </div>
                    </div>
                    <small class="opacity-75"><i class="fas fa-wrench me-1"></i>Perlu perbaikan</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Table Card -->
    <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
        <div style="background: linear-gradient(135deg, #0056b3, #0066cc); color: white; padding: 20px 24px;">
            <h5 style="margin: 0; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-table"></i> Daftar Barang
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="barangTable" class="table table-hover mb-0" style="border: none;">
                    <thead style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <tr>
                            <th style="color: #003d82; font-weight: 700; padding: 16px; width: 60px;">No</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Tag Number</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Nama Barang</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Merk / Tipe</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Serial Number</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Warna</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Ukuran</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px; width: 220px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($barangs as $index => $barang)
                            <tr style="border-bottom: 1px solid #e2e8f0; transition: all 0.2s ease;" onmouseover="this.style.backgroundColor='#f8fafc';" onmouseout="this.style.backgroundColor='white';">
                                <td style="padding: 16px; color: #64748b; font-weight: 600;">{{ $index + 1 }}</td>
                                <td style="padding: 16px; color: #1e293b; font-weight: 600;">{{ $barang->tag_number ?? '-' }}</td>
                                <td style="padding: 16px; color: #1e293b; font-weight: 700;">{{ $barang->nama_barang }}</td>
                                <td style="padding: 16px; color: #64748b;">{{ $barang->merk_tipe ?? '-' }}</td>
                                <td style="padding: 16px; color: #64748b;">{{ $barang->serial_number ?? '-' }}</td>
                                <td style="padding: 16px; color: #64748b;">{{ $barang->warna ?? '-' }}</td>
                                <td style="padding: 16px; color: #64748b;">{{ $barang->ukuran ?? '-' }}</td>
                                <td style="padding: 16px;">
                                    <div style="display: flex; gap: 6px;">
                                        <!-- Detail Button -->
                                        <button type="button" class="btn btn-sm btn-info detail-barang-btn" data-barang-id="{{ $barang->id_barang }}" data-barang-data='@json($barang)' title="Lihat Detail" style="border-radius: 8px;">
                                            <i class="fas fa-eye"></i>
                                        </button>

                                        <!-- Edit Button -->
                                        <button type="button" class="btn btn-sm btn-warning edit-barang-btn" data-barang-id="{{ $barang->id_barang }}" data-barang-data='@json($barang)' title="Edit" style="border-radius: 8px;">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <!-- Monitoring Button -->
                                        @if($barang->monitoring && $barang->monitoring->count() > 0)
                                            <button type="button" class="btn btn-sm btn-success lihat-monitoring-btn" data-monitoring-id="{{ $barang->monitoring->first()->id_mon }}" data-barang-name="{{ $barang->nama_barang }}" data-barang-tag="{{ $barang->tag_number }}" data-barang-serial="{{ $barang->serial_number }}" data-barang-merk="{{ $barang->merk_tipe }}" data-unit="{{ $barang->monitoring->first()->unit?->nama_unit }}" data-lembaga="{{ $barang->monitoring->first()->lembaga?->nama_lembaga }}" data-monitoring-data='@json($barang->monitoring->first())' title="Lihat Monitoring" style="border-radius: 8px;">
                                                <i class="fas fa-clipboard-list"></i>
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-sm btn-success tambah-monitoring-btn" data-barang-id="{{ $barang->id_barang }}" data-barang-name="{{ $barang->nama_barang }}" title="Tambah Monitoring" style="border-radius: 8px;">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        @endif

                                        <!-- Delete Button -->
                                        <form action="{{ route('barang.destroy', $barang->id_barang) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus" style="border-radius: 8px;">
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
    $('#barangTable').DataTable({
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50],
        ordering: false, // ✅ DISABLE SORTING - TABEL TETAP RAPI!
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
            emptyTable: "Belum ada data barang"
        }
    });

    // DETAIL BARANG
    document.querySelectorAll('.detail-barang-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const barangData = JSON.parse(this.getAttribute('data-barang-data'));
            showDetailBarangModal(barangData);
        });
    });

    // EDIT BARANG
    document.querySelectorAll('.edit-barang-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const barangData = JSON.parse(this.getAttribute('data-barang-data'));
            showEditBarangModal(barangData);
        });
    });

    // TAMBAH BARANG
    document.getElementById('btnTambahBarang').addEventListener('click', function() {
        showTambahBarangModal();
    });

    // TAMBAH MONITORING
    document.querySelectorAll('.tambah-monitoring-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const barangId = this.getAttribute('data-barang-id');
            const barangName = this.getAttribute('data-barang-name');
            showTambahMonitoringModal(barangId, barangName);
        });
    });

    // LIHAT MONITORING
    document.querySelectorAll('.lihat-monitoring-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const monitoringData = JSON.parse(this.getAttribute('data-monitoring-data'));
            const barangName = this.getAttribute('data-barang-name');
            const barangTag = this.getAttribute('data-barang-tag');
            const barangSerial = this.getAttribute('data-barang-serial');
            const unitName = this.getAttribute('data-unit');
            const lembagaName = this.getAttribute('data-lembaga');
            
            // Enhance monitoring data dengan data tambahan
            monitoringData.barang = monitoringData.barang || {};
            monitoringData.barang.nama_barang = barangName || '-';
            monitoringData.barang.tag_number = barangTag || '-';
            monitoringData.barang.serial_number = barangSerial || '-';
            monitoringData.unit = monitoringData.unit || {};
            monitoringData.unit.nama_unit = unitName || '-';
            monitoringData.lembaga = monitoringData.lembaga || {};
            monitoringData.lembaga.nama_lembaga = lembagaName || '-';
            
            showLihatMonitoringModal(monitoringData);
        });
    });
});

function showDetailBarangModal(barangData) {
    const modal = `
        <div class="modal fade" id="detailBarangModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4">
                    <div class="modal-header border-0" style="background: linear-gradient(135deg, #3b82f6, #0056b3); color: white;">
                        <h5 class="modal-title"><i class="fas fa-box-open me-2"></i>Detail Barang</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">ID Barang</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0;">${barangData.id_barang}</p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Tag Number</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0;">${barangData.tag_number ?? '-'}</p>
                            </div>
                            <div class="col-12">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Nama Barang</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0;">${barangData.nama_barang}</p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Merk / Tipe</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0;">${barangData.merk_tipe ?? '-'}</p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Serial Number</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0;">${barangData.serial_number ?? '-'}</p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Warna</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0;">${barangData.warna ?? '-'}</p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Ukuran</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0;">${barangData.ukuran ?? '-'}</p>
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
    
    removeExistingModal('detailBarangModal');
    document.body.insertAdjacentHTML('beforeend', modal);
    new bootstrap.Modal(document.getElementById('detailBarangModal')).show();
}

function showEditBarangModal(barangData) {
    const updateUrl = `/barang/${barangData.id_barang}`;
    const modal = `
        <div class="modal fade" id="editBarangModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4">
                    <form action="${updateUrl}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-0" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white;">
                            <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Barang</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-600">Tag Number</label>
                                    <input type="text" name="tag_number" class="form-control" value="${barangData.tag_number ?? ''}">
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-600">Nama Barang</label>
                                    <input type="text" name="nama_barang" class="form-control" value="${barangData.nama_barang}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Merk / Tipe</label>
                                    <input type="text" name="merk_tipe" class="form-control" value="${barangData.merk_tipe ?? ''}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Serial Number</label>
                                    <input type="text" name="serial_number" class="form-control" value="${barangData.serial_number ?? ''}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Warna</label>
                                    <input type="text" name="warna" class="form-control" value="${barangData.warna ?? ''}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Ukuran</label>
                                    <input type="text" name="ukuran" class="form-control" value="${barangData.ukuran ?? ''}">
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
    
    removeExistingModal('editBarangModal');
    document.body.insertAdjacentHTML('beforeend', modal);
    new bootstrap.Modal(document.getElementById('editBarangModal')).show();
}

function showTambahBarangModal() {
    const modal = `
        <div class="modal fade" id="tambahBarangModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4">
                    <form action="{{ route('barang.store') }}" method="POST">
                        @csrf
                        <div class="modal-header border-0" style="background: linear-gradient(135deg, #0056b3, #003d82); color: white;">
                            <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Tambah Barang</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-600">Tag Number</label>
                                    <input type="text" name="tag_number" class="form-control">
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-600">Nama Barang</label>
                                    <input type="text" name="nama_barang" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Merk / Tipe</label>
                                    <input type="text" name="merk_tipe" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Serial Number</label>
                                    <input type="text" name="serial_number" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Warna</label>
                                    <input type="text" name="warna" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Ukuran</label>
                                    <input type="text" name="ukuran" class="form-control">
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
    
    removeExistingModal('tambahBarangModal');
    document.body.insertAdjacentHTML('beforeend', modal);
    new bootstrap.Modal(document.getElementById('tambahBarangModal')).show();
}

function showTambahMonitoringModal(barangId, barangName) {
    const unitsOptions = `@foreach($units as $unit)<option value="{{ $unit->unit_id }}">{{ $unit->nama_unit }}</option>@endforeach`;
    const lembagsOptions = `@foreach($lembagas as $lembaga)<option value="{{ $lembaga->lembaga_id }}">{{ $lembaga->nama_lembaga }}</option>@endforeach`;
    
    const modal = `
        <div class="modal fade" id="tambahMonitoringModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4">
                    <form action="{{ route('monitoring.store') }}" method="POST">
                        @csrf
                        <div class="modal-header border-0" style="background: linear-gradient(135deg, #10b981, #059669); color: white;">
                            <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Tambah Monitoring</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
                            <input type="hidden" name="barang_id" value="${barangId}">
                            
                            <div class="row g-3">
                                <!-- Barang Info -->
                                <div class="col-md-12">
                                    <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Nama Barang</small>
                                    <p style="font-weight: 600; margin: 4px 0 0 0; color: #10b981; font-size: 16px;">${barangName}</p>
                                </div>
                                
                                <!-- Kondisi -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Kondisi <span style="color: red;">*</span></label>
                                    <select name="kondisi" class="form-control" required>
                                        <option value="">- Pilih Kondisi -</option>
                                        <option value="Baik">Baik</option>
                                        <option value="Rusak Ringan">Rusak Ringan</option>
                                        <option value="Rusak Berat">Rusak Berat</option>
                                    </select>
                                </div>
                                
                                <!-- Status -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Status <span style="color: red;">*</span></label>
                                    <select name="status" class="form-control" required>
                                        <option value="">- Pilih Status -</option>
                                        <option value="Terpakai">Terpakai</option>
                                        <option value="Tidak Terpakai">Tidak Terpakai</option>
                                    </select>
                                </div>
                                
                                <!-- Sertifikat -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">No Sertifikat Kalibrasi</label>
                                    <input type="text" name="no_sertifikat_kalibrasi" class="form-control" placeholder="Cth: SERTIF-001-2025">
                                </div>
                                
                                <!-- Interval -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Interval Kalibrasi</label>
                                    <input type="text" name="interval_kalibrasi" class="form-control" placeholder="Cth: 12 bulan">
                                </div>
                                
                                <!-- Tanggal Kalibrasi -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Tanggal Kalibrasi</label>
                                    <input type="date" name="tanggal_kalibrasi" class="form-control">
                                </div>
                                
                                <!-- Tanggal Berakhir -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Tanggal Berakhir Kalibrasi</label>
                                    <input type="date" name="tanggal_berakhir_kalibrasi" class="form-control">
                                </div>
                                
                                <!-- Jenis Kalibrasi -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Jenis Kalibrasi</label>
                                    <select name="jenis_kalibrasi" class="form-control">
                                        <option value="">- Pilih Jenis -</option>
                                        <option value="Internal">Internal</option>
                                        <option value="Eksternal">Eksternal</option>
                                    </select>
                                </div>
                                
                                <!-- Range Kapasitas -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Range Kapasitas</label>
                                    <input type="text" name="range_kapasitas" class="form-control" placeholder="Cth: 0-1000">
                                </div>
                                
                                <!-- Faktor Koreksi -->
                                <div class="col-md-12">
                                    <label class="form-label fw-600">Faktor Koreksi</label>
                                    <input type="text" name="faktor_koreksi" class="form-control" placeholder="Cth: 0.95">
                                </div>
                                
                                <!-- Signifikan -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Signifikan <span style="color: red;">*</span></label>
                                    <select name="signifikan" class="form-control" required>
                                        <option value="">- Pilih -</option>
                                        <option value="Ya">Ya</option>
                                        <option value="Tidak">Tidak</option>
                                    </select>
                                </div>
                                
                                <!-- Unit -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Unit <span style="color: red;">*</span></label>
                                    <select name="unit_id" class="form-control" required>
                                        <option value="">- Pilih Unit -</option>
                                        ${unitsOptions}
                                    </select>
                                </div>
                                
                                <!-- Lembaga -->
                                <div class="col-md-12">
                                    <label class="form-label fw-600">Lembaga Kalibrasi</label>
                                    <select name="lembaga_id" class="form-control">
                                        <option value="">- Pilih Lembaga -</option>
                                        ${lembagsOptions}
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0" style="background-color: #f8fafc;">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success"><i class="fas fa-save me-2"></i>Simpan Monitoring</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    `;
    
    removeExistingModal('tambahMonitoringModal');
    document.body.insertAdjacentHTML('beforeend', modal);
    new bootstrap.Modal(document.getElementById('tambahMonitoringModal')).show();
}

function showLihatMonitoringModal(monitoringData) {
    const modal = `
        <div class="modal fade" id="lihatMonitoringModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4">
                    <div class="modal-header border-0" style="background: linear-gradient(135deg, #3b82f6, #0056b3); color: white;">
                        <h5 class="modal-title"><i class="fas fa-clipboard-check me-2"></i>Detail Monitoring</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
                        <div class="row g-3">
                            <!-- Status Badge -->
                            <div class="col-12">
                                <div style="padding: 12px; background: #f0fdf4; border-radius: 8px; border-left: 4px solid #10b981;">
                                    <small style="font-weight: 600; color: #059669;">Status Monitoring: Aktif</small>
                                </div>
                            </div>
                            
                            <!-- Nama Barang -->
                            <div class="col-md-12">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Nama Barang</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0; word-wrap: break-word;">${monitoringData.barang?.nama_barang || '-'}</p>
                            </div>
                            
                            <!-- Tag Number -->
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Tag Number</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0; word-wrap: break-word;">${monitoringData.barang?.tag_number || '-'}</p>
                            </div>
                            
                            <!-- Serial Number -->
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Serial Number</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0; word-wrap: break-word;">${monitoringData.barang?.serial_number || '-'}</p>
                            </div>
                            
                            <!-- Kondisi & Status -->
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Kondisi</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0;">${monitoringData.kondisi}</p>
                            </div>
                            
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Status</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0;">${monitoringData.status}</p>
                            </div>
                            
                            <!-- Sertifikat -->
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">No Sertifikat</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0; word-wrap: break-word;">${monitoringData.no_sertifikat_kalibrasi || '-'}</p>
                            </div>
                            
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Interval Kalibrasi</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0;">${monitoringData.interval_kalibrasi || '-'}</p>
                            </div>
                            
                            <!-- Tanggal Kalibrasi -->
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Tgl Kalibrasi</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0;">${monitoringData.tanggal_kalibrasi || '-'}</p>
                            </div>
                            
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Tgl Berakhir</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0;">${monitoringData.tanggal_berakhir_kalibrasi || '-'}</p>
                            </div>
                            
                            <!-- Jenis & Range -->
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Jenis Kalibrasi</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0;">${monitoringData.jenis_kalibrasi || '-'}</p>
                            </div>
                            
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Range Kapasitas</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0;">${monitoringData.range_kapasitas || '-'}</p>
                            </div>
                            
                            <!-- Faktor Koreksi -->
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Faktor Koreksi</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0;">${monitoringData.faktor_koreksi || '-'}</p>
                            </div>
                            
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Signifikan</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0;">${monitoringData.signifikan}</p>
                            </div>
                            
                            <!-- Unit & Lembaga -->
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Unit</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0; word-wrap: break-word;">${monitoringData.unit?.nama_unit || '-'}</p>
                            </div>
                            
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Lembaga Kalibrasi</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0; word-wrap: break-word;">${monitoringData.lembaga?.nama_lembaga || '-'}</p>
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
    
    removeExistingModal('lihatMonitoringModal');
    document.body.insertAdjacentHTML('beforeend', modal);
    new bootstrap.Modal(document.getElementById('lihatMonitoringModal')).show();
}

function removeExistingModal(modalId) {
    const existingModal = document.getElementById(modalId);
    if (existingModal) {
        existingModal.remove();
    }
}</script>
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

    /* Remove sorting arrows/icons */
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