<?php

namespace App\Exports;

use App\Models\RekapKehadiran;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class RekapKehadiranExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $tanggal;

    public function __construct($tanggal = null)
    {
        $this->tanggal = $tanggal;
    }

    public function collection(): Enumerable
    {
        $query = RekapKehadiran::with(['siswa', 'rombel'])->orderBy('tanggal', 'desc');

        if ($this->tanggal) {
            $query->whereDate('tanggal', $this->tanggal);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return ['No', 'Tanggal', 'Nama Murid', 'Rombel', 'Konfirmasi', 'Kegiatan yang Dilakukan'];
    }

    public function map($rekap): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $rekap->tanggal,
            $rekap->siswa->nama_siswa ?? '-',
            $rekap->rombel->nama_rombel ?? '-',
            $rekap->konfirmasi ? 'Hadir / Terkonfirmasi' : 'Belum',
            $rekap->kegiatan_dilakukan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): ?array
    {
        $highestRow = $sheet->getHighestRow();

        // Styling Header Tabel (Baris 1: Hijau Tua + Teks Putih Tebal)
        $sheet->getStyle('A1:F1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '18381E'],
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center',
            ],
        ]);

        // Garis Border Kotak-kotak untuk Seluruh Tabel
        $sheet->getStyle('A1:F' . $highestRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        // Rata tengah untuk kolom No, Tanggal, Rombel, Konfirmasi
        if ($highestRow > 1) {
            $sheet->getStyle('A2:E' . $highestRow)->getAlignment()->setHorizontal('center');
        }

        return [];
    }
}