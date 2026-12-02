<?php

namespace App\Exports;

use App\Models\PiketToilet;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PiketToiletExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected string $tanggal;
    protected int $rowNumber = 0;

    public function __construct(string $tanggal)
    {
        $this->tanggal = $tanggal;
    }

    public function collection(): Collection
    {
        return PiketToilet::with(['petugas.rombel', 'lokasi'])
            ->whereDate('tanggal', $this->tanggal)
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Petugas',
            'Rombel',
            'Lokasi Toilet',
            'Status',
            'Nama Murid Piket',
        ];
    }

    public function map($piket): array
    {
        $this->rowNumber++;

        $rawLokasi = $piket->lokasi ?? '';
        if (is_array($rawLokasi)) {
            $namaLokasi = $rawLokasi['nama_lokasi'] ?? '-';
        } elseif (is_object($rawLokasi)) {
            $namaLokasi = $rawLokasi->nama_lokasi ?? '-';
        } elseif (is_string($rawLokasi) && str_starts_with(trim($rawLokasi), '{')) {
            $decoded = json_decode($rawLokasi, true);
            $namaLokasi = $decoded['nama_lokasi'] ?? '-';
        } else {
            $namaLokasi = ($rawLokasi !== null && $rawLokasi !== '') ? (string) $rawLokasi : '-';
        }

        $namaPetugas = $piket->petugas->nama_petugas ?? $piket->nama_petugas ?? '-';
        $namaRombel  = $piket->petugas->rombel->nama_rombel ?? $piket->rombel->nama_rombel ?? '-';
        $statusVal   = $piket->status ?? 'Blm Diisi';
        $namaMurid   = (!empty($piket->keterangan) && $piket->keterangan !== '-')
            ? $piket->keterangan
            : ($piket->nama_murid ?? '-');

        return [
            $this->rowNumber,
            $namaPetugas,
            $namaRombel,
            $namaLokasi,
            $statusVal,
            $namaMurid,
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 8,
            'B' => 26,
            'C' => 18,
            'D' => 30,
            'E' => 16,
            'F' => 26,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $dataCount = max(1, $this->rowNumber);
        $sheet->insertNewRowBefore(1, 2);

        $headerRow = 3;
        $dataStart = 4;
        $lastRow   = $dataStart + $dataCount - 1;

        $sheet->setCellValue('A1', 'REKAP DATA PIKET TOILET - KOCLEAN');
        $sheet->setCellValue('A2', 'Tanggal: ' . Carbon::parse($this->tanggal)->format('d/m/Y'));

        $sheet->mergeCells('A1:F1');
        $sheet->mergeCells('A2:F2');

        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->getColor()->setARGB('FF18381E');
        $sheet->getStyle('A2')->getFont()->setSize(10)->getColor()->setARGB('FF4B5563');

        $sheet->getStyle("A{$headerRow}:F{$headerRow}")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF18381E'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
        $sheet->getRowDimension($headerRow)->setRowHeight(26);

        $sheet->getStyle("A{$headerRow}:F{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF9CA3AF'],
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet->getStyle("A{$dataStart}:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("C{$dataStart}:C{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("E{$dataStart}:E{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        for ($row = $dataStart; $row <= $lastRow; $row++) {
            $sheet->getRowDimension($row)->setRowHeight(22);
            $status = trim((string) $sheet->getCell("E{$row}")->getValue());

            if ($status === 'Baik') {
                $sheet->getStyle("E{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFDCFCE7');
                $sheet->getStyle("E{$row}")->getFont()->setBold(true)->getColor()->setARGB('FF166534');
            } elseif ($status === 'Cukup') {
                $sheet->getStyle("E{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFEDD5');
                $sheet->getStyle("E{$row}")->getFont()->setBold(true)->getColor()->setARGB('FF9A3412');
            } elseif ($status === 'Kurang') {
                $sheet->getStyle("E{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFEE2E2');
                $sheet->getStyle("E{$row}")->getFont()->setBold(true)->getColor()->setARGB('FF991B1B');
            }
        }

        return [];
    }
}