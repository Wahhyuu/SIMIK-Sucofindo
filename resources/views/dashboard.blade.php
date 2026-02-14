@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <!-- Page Header -->
    <div class="row mb-5 align-items-center">
        <div class="col">
            <h1 class="display-5 fw-bold mb-2" style="color: #003d82;">Dashboard</h1>
            <p class="text-muted">Selamat datang di Sistem Inventaris Monitoring Aset Sucofindo</p>
        </div>
        <div class="col-auto">
            <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #0056b3, #003d82); border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 40px; color: white; box-shadow: 0 4px 15px rgba(0, 86, 179, 0.2);">
                <i class="fas fa-chart-line"></i>
            </div>
        </div>
    </div>

    <!-- Main Statistics (2 Large Cards) -->
    <div class="row mb-4 g-4">
        <!-- Total Aset Aktif -->
        <div class="col-lg-6">
            <div style="background: linear-gradient(135deg, #003d82, #002852); border-radius: 16px; padding: 30px; color: white; box-shadow: 0 4px 15px rgba(0, 61, 130, 0.15); transition: all 0.3s ease;" class="stat-card-main" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 12px 30px rgba(0, 61, 130, 0.25)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0, 61, 130, 0.15)';">
                <div style="display: flex; align-items: center; gap: 25px;">
                    <div style="width: 80px; height: 80px; background: rgba(255, 255, 255, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 40px;">
                        <i class="fas fa-box"></i>
                    </div>
                    <div>
                        <p style="font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.9; margin: 0 0 8px 0; font-weight: 600;">Total Aset Aktif</p>
                        <h2 style="font-size: 3rem; font-weight: 700; margin: 0 0 12px 0;">{{ $totalAsetAktif }}</h2>
                        <span style="font-size: 12px; padding: 6px 12px; background: rgba(255, 255, 255, 0.2); border-radius: 6px; display: inline-flex; align-items: center; gap: 6px; font-weight: 500;">
                            <i class="fas fa-check-circle"></i> Aset Siap Digunakan
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Aset Keseluruhan -->
        <div class="col-lg-6">
            <div style="background: linear-gradient(135deg, #3b82f6, #0056b3); border-radius: 16px; padding: 30px; color: white; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.15); transition: all 0.3s ease;" class="stat-card-main" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 12px 30px rgba(59, 130, 246, 0.25)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(59, 130, 246, 0.15)';">
                <div style="display: flex; align-items: center; gap: 25px;">
                    <div style="width: 80px; height: 80px; background: rgba(255, 255, 255, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 40px;">
                        <i class="fas fa-archive"></i>
                    </div>
                    <div>
                        <p style="font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.9; margin: 0 0 8px 0; font-weight: 600;">Total Aset Keseluruhan</p>
                        <h2 style="font-size: 3rem; font-weight: 700; margin: 0 0 12px 0;">{{ $totalAsetKeseluruhan }}</h2>
                        <span style="font-size: 12px; padding: 6px 12px; background: rgba(255, 255, 255, 0.2); border-radius: 6px; display: inline-flex; align-items: center; gap: 6px; font-weight: 500;">
                            <i class="fas fa-database"></i> Semua Inventaris
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-2" style="flex: 1 1 20%; min-width: 160px;">
            <a href="{{ route('barang.index') }}" style="text-decoration: none;">
                <div style="background: white; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; align-items: flex-start; gap: 12px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); cursor: pointer; transition: all 0.3s ease; height: 100%;" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 12px 24px rgba(0, 0, 0, 0.12)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0, 0, 0, 0.08)';">
                    <div style="width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 22px; color: white; background: linear-gradient(135deg, #0056b3, #003d82);">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <div>
                        <p style="font-size: 11px; color: #64748b; text-transform: uppercase; letter-spacing: 0.4px; font-weight: 600; margin: 0;">Barang</p>
                        <h3 style="font-size: 28px; font-weight: 700; color: #1e293b; margin: 4px 0 0 0;">{{ $totalBarang }}</h3>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-2" style="flex: 1 1 20%; min-width: 160px;">
            <a href="{{ route('unit.index') }}" style="text-decoration: none;">
                <div style="background: white; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; align-items: flex-start; gap: 12px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); cursor: pointer; transition: all 0.3s ease; height: 100%;" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 12px 24px rgba(0, 0, 0, 0.12)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0, 0, 0, 0.08)';">
                    <div style="width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 22px; color: white; background: linear-gradient(135deg, #10b981, #059669);">
                        <i class="fas fa-building"></i>
                    </div>
                    <div>
                        <p style="font-size: 11px; color: #64748b; text-transform: uppercase; letter-spacing: 0.4px; font-weight: 600; margin: 0;">Unit Kerja</p>
                        <h3 style="font-size: 28px; font-weight: 700; color: #1e293b; margin: 4px 0 0 0;">{{ $totalUnit }}</h3>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-2" style="flex: 1 1 20%; min-width: 160px;">
            <a href="{{ route('lembaga.index') }}" style="text-decoration: none;">
                <div style="background: white; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; align-items: flex-start; gap: 12px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); cursor: pointer; transition: all 0.3s ease; height: 100%;" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 12px 24px rgba(0, 0, 0, 0.12)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0, 0, 0, 0.08)';">
                    <div style="width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 22px; color: white; background: linear-gradient(135deg, #f59e0b, #d97706);">
                        <i class="fas fa-balance-scale"></i>
                    </div>
                    <div>
                        <p style="font-size: 11px; color: #64748b; text-transform: uppercase; letter-spacing: 0.4px; font-weight: 600; margin: 0;">Lembaga Kalibrasi</p>
                        <h3 style="font-size: 28px; font-weight: 700; color: #1e293b; margin: 4px 0 0 0;">{{ $totalLembagaKalibrasi }}</h3>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-2" style="flex: 1 1 20%; min-width: 160px;">
            <a href="{{ route('monitoring.index') }}" style="text-decoration: none;">
                <div style="background: white; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; align-items: flex-start; gap: 12px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); cursor: pointer; transition: all 0.3s ease; height: 100%;" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 12px 24px rgba(0, 0, 0, 0.12)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0, 0, 0, 0.08)';">
                    <div style="width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 22px; color: white; background: linear-gradient(135deg, #3b82f6, #2563eb);">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <p style="font-size: 11px; color: #64748b; text-transform: uppercase; letter-spacing: 0.4px; font-weight: 600; margin: 0;">Monitoring</p>
                        <h3 style="font-size: 28px; font-weight: 700; color: #1e293b; margin: 4px 0 0 0;">{{ $totalMonitoring }}</h3>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-2" style="flex: 1 1 20%; min-width: 160px;">
            <a href="{{ route('users.index') }}" style="text-decoration: none;">
                <div style="background: white; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; align-items: flex-start; gap: 12px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); cursor: pointer; transition: all 0.3s ease; height: 100%;" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 12px 24px rgba(0, 0, 0, 0.12)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0, 0, 0, 0.08)';">
                    <div style="width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 22px; color: white; background: linear-gradient(135deg, #ef4444, #dc2626);">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <p style="font-size: 11px; color: #64748b; text-transform: uppercase; letter-spacing: 0.4px; font-weight: 600; margin: 0;">User</p>
                        <h3 style="font-size: 28px; font-weight: 700; color: #1e293b; margin: 4px 0 0 0;">{{ $totalUser }}</h3>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Barang Terbaru Table -->
    <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden; margin-top: 30px;">
        <div style="background: linear-gradient(135deg, #0056b3, #0066cc); color: white; padding: 20px 24px;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-1 fw-bold" style="display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-star"></i> Barang Terbaru
                    </h5>
                    <small class="opacity-75">5 Barang terakhir yang ditambahkan</small>
                </div>
                <a href="{{ route('barang.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-right me-1"></i> Lihat Semua
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="border: none;">
                    <thead style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <tr>
                            <th style="color: #003d82; font-weight: 700; padding: 16px; width: 60px;">No</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Nama Barang</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Tag Number</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px;">Serial Number</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px; text-align: center;">Status</th>
                            <th style="color: #003d82; font-weight: 700; padding: 16px; text-align: center; width: 240px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($barangTerbaru as $index => $barang)
                            <tr style="border-bottom: 1px solid #e2e8f0; transition: all 0.2s ease;" onmouseover="this.style.backgroundColor='#f8fafc';" onmouseout="this.style.backgroundColor='white';">
                                <td style="padding: 16px; color: #64748b; font-weight: 600;">{{ $index + 1 }}</td>
                                <td style="padding: 16px; color: #1e293b; font-weight: 600;">{{ $barang->nama_barang }}</td>
                                <td style="padding: 16px; color: #64748b;">{{ $barang->tag_number ?? '-' }}</td>
                                <td style="padding: 16px; color: #64748b;">{{ $barang->serial_number ?? '-' }}</td>
                                <td style="padding: 16px; text-align: center;">
                                    @if($barang->monitoring && $barang->monitoring->count() > 0)
                                        <span class="badge" style="background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 6px 12px; border-radius: 8px; font-weight: 600; font-size: 11px;">
                                            <i class="fas fa-check-circle me-1"></i> Sudah Monitoring
                                        </span>
                                    @else
                                        <span class="badge" style="background: #f1f5f9; color: #64748b; padding: 6px 12px; border-radius: 8px; font-weight: 600; font-size: 11px;">
                                            <i class="fas fa-clock me-1"></i> Belum Monitoring
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 16px; text-align: center;">
                                    <div style="display: flex; gap: 6px; justify-content: center;">
                                        <!-- Detail Button -->
                                        <button type="button" class="btn btn-sm btn-info detail-barang-btn" data-barang-data='@json($barang)' title="Lihat Detail" style="border-radius: 8px;">
                                            <i class="fas fa-eye"></i>
                                        </button>

                                        <!-- Monitoring Button -->
                                        <a href="{{ route('barang.index') }}#barang-{{ $barang->id_barang }}" class="btn btn-sm btn-success" title="Monitoring Barang" style="border-radius: 8px;">
                                            <i class="fas fa-clipboard-list"></i>
                                        </a>

                                        <!-- Edit Button -->
                                        <a href="{{ route('barang.index') }}" class="btn btn-sm btn-warning" title="Edit Barang" style="border-radius: 8px;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding: 60px 20px; text-align: center; color: #94a3b8;">
                                    <i class="fas fa-inbox fa-3x mb-3" style="opacity: 0.3;"></i>
                                    <p class="mb-0">Belum ada data barang</p>
                                </td>
                            </tr>
                        @endforelse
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
    // DETAIL BARANG Modal
    document.querySelectorAll('.detail-barang-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const barangData = JSON.parse(this.getAttribute('data-barang-data'));
            showDetailBarangModal(barangData);
        });
    });
});

// Modal Detail Barang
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
                                <p style="font-weight: 600; margin: 4px 0 0 0; color: #1e293b;">${barangData.id_barang}</p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Tag Number</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0; color: #1e293b;">${barangData.tag_number ?? '-'}</p>
                            </div>
                            <div class="col-12">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Nama Barang</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0; color: #1e293b;">${barangData.nama_barang}</p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Merk / Tipe</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0; color: #1e293b;">${barangData.merk_tipe ?? '-'}</p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Serial Number</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0; color: #1e293b;">${barangData.serial_number ?? '-'}</p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Warna</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0; color: #1e293b;">${barangData.warna ?? '-'}</p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted" style="font-weight: 600; text-transform: uppercase;">Ukuran</small>
                                <p style="font-weight: 600; margin: 4px 0 0 0; color: #1e293b;">${barangData.ukuran ?? '-'}</p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0" style="background-color: #f8fafc;">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <a href="{{ route('barang.index') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-right me-2"></i>Kelola Barang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    removeExistingModal('detailBarangModal');
    document.body.insertAdjacentHTML('beforeend', modal);
    new bootstrap.Modal(document.getElementById('detailBarangModal')).show();
}

// Utility function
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

    .btn-sm {
        padding: 6px 12px;
        font-size: 13px;
        transition: all 0.2s ease;
    }

    .btn-sm:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .badge {
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    small.text-muted {
        font-size: 12px;
        color: #64748b !important;
    }

    @media (max-width: 1200px) {
        .col-xl-2 {
            flex: 1 1 calc(33.333% - 10px) !important;
            min-width: 140px;
        }
    }

    @media (max-width: 768px) {
        .table {
            font-size: 12px;
        }

        .btn-sm {
            padding: 4px 8px;
            font-size: 11px;
        }

        .col-xl-2 {
            flex: 1 1 calc(50% - 6px) !important;
            min-width: 140px;
        }

        h1.display-5 {
            font-size: 1.5rem !important;
        }
    }

    @media (max-width: 576px) {
        .col-xl-2 {
            flex: 1 1 100% !important;
            min-width: 100%;
        }
    }
</style>
@endsection