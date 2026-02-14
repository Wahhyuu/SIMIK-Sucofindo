<?php

namespace App\Exports;

use App\Models\MonPeralatan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MonitoringExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return MonPeralatan::with(['barang', 'unit', 'lembaga'])->get();
    }

    public function map($row): array
    {
        return [
            $row->barang->nama_barang ?? '-',
            $row->barang->tag_number ?? '-',
            $row->barang->merk_tipe ?? '-',
            $row->barang->serial_number ?? '-',
            $row->barang->warna ?? '-',
            $row->barang->ukuran ?? '-',
            $row->kondisi ?? '-',
            $row->status ?? '-',
            $row->no_sertifikat_kalibrasi ?? '-',
            $row->interval_kalibrasi ?? '-',
            $row->tanggal_kalibrasi ?? '-',
            $row->tanggal_berakhir_kalibrasi ?? '-',
            optional($row->unit)->nama_unit ?? '-',
            optional($row->lembaga)->nama_lembaga ?? '-',
            $row->jenis_kalibrasi ?? '-',
            $row->range_kapasitas ?? '-',
            $row->faktor_koreksi ?? '-',
            $row->signifikan ?? '-',
        ];
    }

    public function headings(): array
    {
        return [
            'Nama Barang',
            'Tag Number',
            'Merk/Tipe',
            'Serial Number',
            'Warna',
            'Ukuran',
            'Kondisi',
            'Status',
            'No Sertifikat Kalibrasi',
            'Interval Kalibrasi',
            'Tanggal Kalibrasi',
            'Tanggal Berakhir Kalibrasi',
            'Unit Kerja Pemilik',
            'Lembaga Kalibrasi',
            'Jenis Kalibrasi',
            'Range/Kapasitas',
            'Faktor Koreksi',
            'Signifikan',
        ];
    }
}