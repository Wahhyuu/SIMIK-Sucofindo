@extends('layouts.app')

@section('title', 'Manajemen Monitoring')

@section('content')
<div class="container-fluid px-4">
    <!-- Page Header -->
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h1 class="display-6 fw-bold mb-1" style="color: #003d82;">
                <i class="fas fa-clipboard-list me-2"></i>Manajemen Monitoring
            </h1>
            <p class="text-muted mb-0">Pantau dan kelola monitoring kalibrasi semua peralatan</p>
        </div>
        <div class="col-auto">
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('monitoring.export.excel') }}" class="btn btn-success btn-lg">
                    <i class="fas fa-file-excel me-2"></i>Export Excel
                </a>
                <button class="btn btn-primary btn-lg" id="btnTambahMonitoring">
                    <i class="fas fa-plus me-2"></i>Tambah Monitoring
                </button>
            </div>
        </div>
    </div>

    <!-- Enhanced Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- Total Monitoring -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body p-4 text-white">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="mb-1 opacity-75" style="font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Total Monitoring</p>
                            <h2 class="mb-0 fw-bold" style="font-size: 2.5rem;">{{ $totalMonitoring }}</h2>
                        </div>
                        <div style="width: 56px; height: 56px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-clipboard-list fa-2x"></i>
                        </div>
                    </div>
                    <small class="opacity-75"><i class="fas fa-database me-1"></i>Data monitoring aktif</small>
                </div>
            </div>
        </div>

        <!-- Kondisi Baik -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                <div class="card-body p-4 text-white">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="mb-1 opacity-75" style="font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Kondisi Baik</p>
                            <h2 class="mb-0 fw-bold" style="font-size: 2.5rem;">{{ $kondisiBaik }}</h2>
                        </div>
                        <div style="width: 56px; height: 56px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                    <small class="opacity-75"><i class="fas fa-thumbs-up me-1"></i>Kondisi optimal</small>
                </div>
            </div>
        </div>

        <!-- Rusak Ringan -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%);">
                <div class="card-body p-4 text-white">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="mb-1 opacity-75" style="font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Rusak Ringan</p>
                            <h2 class="mb-0 fw-bold" style="font-size: 2.5rem;">{{ $rusakRingan }}</h2>
                        </div>
                        <div style="width: 56px; height: 56px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-exclamation-circle fa-2x"></i>
                        </div>
                    </div>
                    <small class="opacity-75"><i class="fas fa-info-circle me-1"></i>Perlu perhatian</small>
                </div>
            </div>
        </div>

        <!-- Rusak Berat -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);">
                <div class="card-body p-4 text-white">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="mb-1 opacity-75" style="font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Rusak Berat</p>
                            <h2 class="mb-0 fw-bold" style="font-size: 2.5rem;">{{ $rusakBerat }}</h2>
                        </div>
                        <div style="width: 56px; height: 56px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-times-circle fa-2x"></i>
                        </div>
                    </div>
                    <small class="opacity-75"><i class="fas fa-tools me-1"></i>Butuh perbaikan</small>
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
                <i class="fas fa-table"></i> Daftar Monitoring
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="monitoringTable" class="table table-hover mb-0" style="border: none;">
                    <thead style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <tr>
                            <th style="color: #003d82; font-weight: 700; padding: 16px; width: 60px;">No</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Tag Number</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Nama Barang</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Kondisi</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Status</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Tgl Kalibrasi</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Interval</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px; width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($monitorings as $index => $monitoring)
                            <tr style="border-bottom: 1px solid #e2e8f0; transition: all 0.2s ease;" onmouseover="this.style.backgroundColor='#f8fafc';" onmouseout="this.style.backgroundColor='white';">
                                <td style="padding: 16px; color: #64748b; font-weight: 600;">{{ $index + 1 }}</td>
                                <td style="padding: 16px; color: #1e293b; font-weight: 600;">{{ $monitoring->barang->tag_number ?? '-' }}</td>
                                <td style="padding: 16px; color: #1e293b; font-weight: 700;">{{ $monitoring->barang->nama_barang ?? '-' }}</td>
                                <td style="padding: 16px;">
                                    <span style="display: inline-block; padding: 6px 12px; border-radius: 8px; font-size: 11px; font-weight: 600; background-color: {{ $monitoring->kondisi == 'Baik' ? '#d1fae5' : ($monitoring->kondisi == 'Rusak Ringan' ? '#fef3c7' : '#fee2e2') }}; color: {{ $monitoring->kondisi == 'Baik' ? '#065f46' : ($monitoring->kondisi == 'Rusak Ringan' ? '#92400e' : '#991b1b') }};">
                                        {{ $monitoring->kondisi }}
                                    </span>
                                </td>
                                <td style="padding: 16px;">
                                    <span style="display: inline-block; padding: 6px 12px; border-radius: 8px; font-size: 11px; font-weight: 600; background-color: {{ $monitoring->status == 'Terpakai' ? '#dbeafe' : '#f3f4f6' }}; color: {{ $monitoring->status == 'Terpakai' ? '#1e40af' : '#374151' }};">
                                        {{ $monitoring->status }}
                                    </span>
                                </td>
                                <td style="padding: 16px; color: #64748b;">{{ $monitoring->tanggal_kalibrasi ?? '-' }}</td>
                                <td style="padding: 16px; color: #64748b;">{{ $monitoring->interval_kalibrasi ?? '-' }}</td>
                                <td style="padding: 16px;">
                                    <div style="display: flex; gap: 6px;">
                                        <!-- Detail Button -->
                                        <button type="button" class="btn btn-sm btn-info detail-monitoring-btn" data-monitoring-id="{{ $monitoring->id_mon }}" data-monitoring-data='@json($monitoring)' title="Lihat Detail" style="border-radius: 8px;">
                                            <i class="fas fa-eye"></i>
                                        </button>

                                        <!-- Edit Button -->
                                        <button type="button" class="btn btn-sm btn-warning edit-monitoring-btn" data-monitoring-id="{{ $monitoring->id_mon }}" data-monitoring-data='@json($monitoring)' title="Edit" style="border-radius: 8px;">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <!-- Delete Button -->
                                        <form action="{{ route('monitoring.destroy', $monitoring->id_mon) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus monitoring ini?');">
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
    $('#monitoringTable').DataTable({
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
            emptyTable: "Belum ada data monitoring"
        }
    });

    // DETAIL MONITORING
    document.querySelectorAll('.detail-monitoring-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const monitoringData = JSON.parse(this.getAttribute('data-monitoring-data'));
            showDetailMonitoringModal(monitoringData);
        });
    });

    // EDIT MONITORING
    document.querySelectorAll('.edit-monitoring-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const monitoringData = JSON.parse(this.getAttribute('data-monitoring-data'));
            showEditMonitoringModal(monitoringData);
        });
    });

    // TAMBAH MONITORING
    document.getElementById('btnTambahMonitoring').addEventListener('click', function() {
        showTambahMonitoringModal();
    });
});

// ========== DETAIL MONITORING MODAL ==========
function showDetailMonitoringModal(monitoringData) {
    const modal = `
        <div class="modal fade" id="detailMonitoringModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4">
                    <div class="modal-header border-0" style="background: linear-gradient(135deg, #3b82f6, #0056b3); color: white;">
                        <h5 class="modal-title"><i class="fas fa-eye me-2"></i>Detail Monitoring</h5>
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
                            
                            <!-- Nama Barang - FULL WIDTH -->
                            <div class="col-12">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Nama Barang</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0; word-wrap: break-word;">${monitoringData.barang?.nama_barang || '-'}</p>
                            </div>
                            
                            <!-- Tag Number & Serial Number -->
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Tag Number</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0; word-wrap: break-word;">${monitoringData.barang?.tag_number || '-'}</p>
                            </div>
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
                            
                            <!-- Sertifikat & Interval -->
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
                            
                            <!-- Faktor & Signifikan -->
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
    
    removeExistingModal('detailMonitoringModal');
    document.body.insertAdjacentHTML('beforeend', modal);
    new bootstrap.Modal(document.getElementById('detailMonitoringModal')).show();
}

// ========== EDIT MONITORING MODAL ==========
function showEditMonitoringModal(monitoringData) {
    const updateUrl = `/monitoring/${monitoringData.id_mon}`;
    const unitsOptions = `@foreach($units as $unit)<option value="{{ $unit->unit_id }}" \${monitoringData.unit_id === '{{ $unit->unit_id }}' ? 'selected' : ''}>{{ $unit->nama_unit }}</option>@endforeach`;
    const lembagsOptions = `@foreach($lembagas as $lembaga)<option value="{{ $lembaga->lembaga_id }}" \${monitoringData.lembaga_id === '{{ $lembaga->lembaga_id }}' ? 'selected' : ''}>{{ $lembaga->nama_lembaga }}</option>@endforeach`;
    
    const modal = `
        <div class="modal fade" id="editMonitoringModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4">
                    <form action="${updateUrl}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-0" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white;">
                            <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Monitoring</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
                            <div class="row g-3">
                                <!-- Nama Barang - FULL WIDTH & READONLY -->
                                <div class="col-12">
                                    <label class="form-label fw-600">Nama Barang</label>
                                    <input type="text" class="form-control" value="${monitoringData.barang?.nama_barang || ''}" disabled style="background-color: #f8fafc; font-weight: 600;">
                                </div>
                                
                                <!-- Tag Number & Serial Number - READONLY -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Tag Number</label>
                                    <input type="text" class="form-control" value="${monitoringData.barang?.tag_number || '-'}" disabled style="background-color: #f8fafc;">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Serial Number</label>
                                    <input type="text" class="form-control" value="${monitoringData.barang?.serial_number || '-'}" disabled style="background-color: #f8fafc;">
                                </div>
                                
                                <!-- Kondisi & Status - EDITABLE -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Kondisi <span style="color: red;">*</span></label>
                                    <select name="kondisi" class="form-control" required>
                                        <option value="">- Pilih Kondisi -</option>
                                        <option value="Baik" \${monitoringData.kondisi === 'Baik' ? 'selected' : ''}>Baik</option>
                                        <option value="Rusak Ringan" \${monitoringData.kondisi === 'Rusak Ringan' ? 'selected' : ''}>Rusak Ringan</option>
                                        <option value="Rusak Berat" \${monitoringData.kondisi === 'Rusak Berat' ? 'selected' : ''}>Rusak Berat</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Status <span style="color: red;">*</span></label>
                                    <select name="status" class="form-control" required>
                                        <option value="">- Pilih Status -</option>
                                        <option value="Terpakai" \${monitoringData.status === 'Terpakai' ? 'selected' : ''}>Terpakai</option>
                                        <option value="Tidak Terpakai" \${monitoringData.status === 'Tidak Terpakai' ? 'selected' : ''}>Tidak Terpakai</option>
                                    </select>
                                </div>
                                
                                <!-- Sertifikat & Interval -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">No Sertifikat Kalibrasi</label>
                                    <input type="text" name="no_sertifikat_kalibrasi" class="form-control" value="${monitoringData.no_sertifikat_kalibrasi || ''}" placeholder="Cth: SERTIF-001-2025">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Interval Kalibrasi</label>
                                    <input type="text" name="interval_kalibrasi" class="form-control" value="${monitoringData.interval_kalibrasi || ''}" placeholder="Cth: 12 bulan">
                                </div>
                                
                                <!-- Tanggal -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Tanggal Kalibrasi</label>
                                    <input type="date" name="tanggal_kalibrasi" class="form-control" value="${monitoringData.tanggal_kalibrasi || ''}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Tanggal Berakhir Kalibrasi</label>
                                    <input type="date" name="tanggal_berakhir_kalibrasi" class="form-control" value="${monitoringData.tanggal_berakhir_kalibrasi || ''}">
                                </div>
                                
                                <!-- Jenis & Range -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Jenis Kalibrasi</label>
                                    <select name="jenis_kalibrasi" class="form-control">
                                        <option value="">- Pilih Jenis -</option>
                                        <option value="Internal" \${monitoringData.jenis_kalibrasi === 'Internal' ? 'selected' : ''}>Internal</option>
                                        <option value="Eksternal" \${monitoringData.jenis_kalibrasi === 'Eksternal' ? 'selected' : ''}>Eksternal</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Range Kapasitas</label>
                                    <input type="text" name="range_kapasitas" class="form-control" value="${monitoringData.range_kapasitas || ''}" placeholder="Cth: 0-1000 atau 30~350 C">
                                </div>
                                
                                <!-- Faktor & Signifikan -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Faktor Koreksi</label>
                                    <input type="text" name="faktor_koreksi" class="form-control" value="${monitoringData.faktor_koreksi || ''}" placeholder="Cth: 0.95 atau 0,1 C">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Signifikan <span style="color: red;">*</span></label>
                                    <select name="signifikan" class="form-control" required>
                                        <option value="">- Pilih -</option>
                                        <option value="Ya" \${monitoringData.signifikan === 'Ya' ? 'selected' : ''}>Ya</option>
                                        <option value="Tidak" \${monitoringData.signifikan === 'Tidak' ? 'selected' : ''}>Tidak</option>
                                    </select>
                                </div>
                                
                                <!-- Unit & Lembaga -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Unit <span style="color: red;">*</span></label>
                                    <select name="unit_id" class="form-control" required>
                                        <option value="">- Pilih Unit -</option>
                                        ${unitsOptions}
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Lembaga Kalibrasi <span style="color: red;">*</span></label>
                                    <select name="lembaga_id" class="form-control" required>
                                        <option value="">- Pilih Lembaga -</option>
                                        ${lembagsOptions}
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
    
    removeExistingModal('editMonitoringModal');
    document.body.insertAdjacentHTML('beforeend', modal);
    new bootstrap.Modal(document.getElementById('editMonitoringModal')).show();
}

// ========== TAMBAH MONITORING MODAL ==========
function showTambahMonitoringModal() {
    const unitsOptions = `@foreach($units as $unit)<option value="{{ $unit->unit_id }}">{{ $unit->nama_unit }}</option>@endforeach`;
    const lembagsOptions = `@foreach($lembagas as $lembaga)<option value="{{ $lembaga->lembaga_id }}">{{ $lembaga->nama_lembaga }}</option>@endforeach`;
    
    const modal = `
        <div class="modal fade" id="tambahMonitoringModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4">
                    <form action="{{ route('monitoring.store') }}" method="POST">
                        @csrf
                        <div class="modal-header border-0" style="background: linear-gradient(135deg, #0056b3, #003d82); color: white;">
                            <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Tambah Monitoring</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
                            <div class="row g-3">
                                <!-- Info Box -->
                                <div class="col-12">
                                    <div style="padding: 10px 12px; background: #dbeafe; border-radius: 8px; border-left: 4px solid #3b82f6;">
                                        <small style="font-weight: 600; color: #1e40af;"><i class="fas fa-info-circle me-1"></i> Masukkan Tag Number untuk mencari barang</small>
                                    </div>
                                </div>
                                
                                <!-- Tag Number & Serial Number -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Tag Number <span style="color: red;">*</span></label>
                                    <input type="text" name="kode_barang" id="kode_barang" class="form-control" placeholder="Ketik tag number..." required>
                                    <small class="text-muted">Contoh: BRG001</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Serial Number</label>
                                    <input type="text" id="serial_number" class="form-control" readonly style="background-color: #f8fafc;" placeholder="Otomatis terisi">
                                </div>
                                
                                <!-- Nama Barang - FULL WIDTH & READONLY -->
                                <div class="col-12">
                                    <label class="form-label fw-600">Nama Barang</label>
                                    <input type="text" id="nama_barang" class="form-control" readonly style="background-color: #f8fafc; font-weight: 600;" placeholder="Otomatis terisi setelah input tag number">
                                    <input type="hidden" name="barang_id" id="barang_id">
                                </div>
                                
                                <!-- Kondisi & Status -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Kondisi <span style="color: red;">*</span></label>
                                    <select name="kondisi" class="form-control" required>
                                        <option value="">- Pilih Kondisi -</option>
                                        <option value="Baik">Baik</option>
                                        <option value="Rusak Ringan">Rusak Ringan</option>
                                        <option value="Rusak Berat">Rusak Berat</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Status <span style="color: red;">*</span></label>
                                    <select name="status" class="form-control" required>
                                        <option value="">- Pilih Status -</option>
                                        <option value="Terpakai">Terpakai</option>
                                        <option value="Tidak Terpakai">Tidak Terpakai</option>
                                    </select>
                                </div>
                                
                                <!-- Sertifikat & Interval -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">No Sertifikat Kalibrasi</label>
                                    <input type="text" name="no_sertifikat_kalibrasi" class="form-control" placeholder="Cth: SERTIF-001-2025">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Interval Kalibrasi</label>
                                    <input type="text" name="interval_kalibrasi" class="form-control" placeholder="Cth: 12 bulan atau 1 Tahun">
                                </div>
                                
                                <!-- Tanggal -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Tanggal Kalibrasi</label>
                                    <input type="date" name="tanggal_kalibrasi" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Tanggal Berakhir Kalibrasi</label>
                                    <input type="date" name="tanggal_berakhir_kalibrasi" class="form-control">
                                </div>
                                
                                <!-- Jenis & Range -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Jenis Kalibrasi</label>
                                    <select name="jenis_kalibrasi" class="form-control">
                                        <option value="">- Pilih Jenis -</option>
                                        <option value="Internal">Internal</option>
                                        <option value="Eksternal">Eksternal</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Range Kapasitas</label>
                                    <input type="text" name="range_kapasitas" class="form-control" placeholder="Cth: 0-1000 atau 30~350 C">
                                </div>
                                
                                <!-- Faktor & Signifikan -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Faktor Koreksi</label>
                                    <input type="text" name="faktor_koreksi" class="form-control" placeholder="Cth: 0.95 atau 0,1 C">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Signifikan <span style="color: red;">*</span></label>
                                    <select name="signifikan" class="form-control" required>
                                        <option value="">- Pilih -</option>
                                        <option value="Ya">Ya</option>
                                        <option value="Tidak">Tidak</option>
                                    </select>
                                </div>
                                
                                <!-- Unit & Lembaga -->
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Unit <span style="color: red;">*</span></label>
                                    <select name="unit_id" class="form-control" required>
                                        <option value="">- Pilih Unit -</option>
                                        ${unitsOptions}
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Lembaga Kalibrasi <span style="color: red;">*</span></label>
                                    <select name="lembaga_id" class="form-control" required>
                                        <option value="">- Pilih Lembaga -</option>
                                        ${lembagsOptions}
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
    
    removeExistingModal('tambahMonitoringModal');
    document.body.insertAdjacentHTML('beforeend', modal);
    new bootstrap.Modal(document.getElementById('tambahMonitoringModal')).show();
    
    // Setup AJAX untuk cari barang - ENHANCED VERSION
    setTimeout(() => {
        const kodeBarangInput = document.getElementById('kode_barang');
        if (kodeBarangInput) {
            kodeBarangInput.addEventListener('blur', function() {
                let kode = this.value.trim();
                if(kode !== '') {
                    // Show loading state
                    document.getElementById('nama_barang').value = 'Mencari...';
                    document.getElementById('serial_number').value = 'Mencari...';
                    
                    fetch("{{ route('monitoring.cari-barang') }}?kode_barang=" + encodeURIComponent(kode))
                        .then(res => res.json())
                        .then(data => {
                            if(data.status) {
                                // Success - fill all fields
                                document.getElementById('nama_barang').value = data.barang.nama_barang || '-';
                                document.getElementById('serial_number').value = data.barang.serial_number || '-';
                                document.getElementById('barang_id').value = data.barang.id_barang;
                                
                                // Visual feedback - GREEN border
                                kodeBarangInput.style.borderColor = '#10b981';
                                kodeBarangInput.style.borderWidth = '2px';
                            } else {
                                // Error - show message and reset
                                alert(data.message || 'Barang tidak ditemukan!');
                                document.getElementById('nama_barang').value = '';
                                document.getElementById('serial_number').value = '';
                                document.getElementById('barang_id').value = '';
                                
                                // Visual feedback - RED border
                                kodeBarangInput.style.borderColor = '#ef4444';
                                kodeBarangInput.style.borderWidth = '2px';
                                kodeBarangInput.focus();
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Terjadi kesalahan saat mencari barang!');
                            document.getElementById('nama_barang').value = '';
                            document.getElementById('serial_number').value = '';
                            document.getElementById('barang_id').value = '';
                            kodeBarangInput.style.borderColor = '#ef4444';
                            kodeBarangInput.style.borderWidth = '2px';
                        });
                } else {
                    // Clear fields if input is empty
                    document.getElementById('nama_barang').value = '';
                    document.getElementById('serial_number').value = '';
                    document.getElementById('barang_id').value = '';
                    kodeBarangInput.style.borderColor = '#e2e8f0';
                    kodeBarangInput.style.borderWidth = '2px';
                }
            });
            
            // Reset border color on focus
            kodeBarangInput.addEventListener('focus', function() {
                this.style.borderColor = '#0056b3';
                this.style.borderWidth = '2px';
            });
        }
    }, 100);
}

// ========== UTILITY FUNCTION ==========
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