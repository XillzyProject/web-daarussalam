<?php

namespace App\Services;

use App\Models\PendaftaranSiswa;
use App\Models\TahunAjaran;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;

class ExcelExportService
{
    /**
     * @param  array<string, mixed>  $filters  q, kelas, status, status_berkas, gelombang_id, jalur_daftar
     */
    public function generateRegistrationList(TahunAjaran $tahunAjaran, array $filters = []): string
    {
        $kelas = $filters['kelas'] ?? null;
        $status = $filters['status'] ?? null;

        $pendaftarans = PendaftaranSiswa::where('tahun_ajaran_id', $tahunAjaran->id)
            ->filtered($filters)
            ->with(['orangTua', 'gelombang'])
            ->orderBy('kelompok_belajar')
            ->orderBy('nama_lengkap')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Title
        $sheet->mergeCells('A1:P1');
        $sheet->setCellValue('A1', "Daftar Pendaftar PPDB {$tahunAjaran->nama_tahun}");
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Subtitle
        $sheet->mergeCells('A2:P2');
        $subtitle = [];
        if ($kelas) {
            $subtitle[] = "Kelas: {$kelas}";
        }
        if ($status) {
            $subtitle[] = "Status: {$status}";
        }
        $sheet->setCellValue('A2', implode(' | ', $subtitle));
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Headers
        $headers = [
            'No',
            'No Pendaftaran',
            'Nama Lengkap',
            'Nama Panggilan',
            'NIK Anak',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Agama',
            'Alamat',
            'Kelompok Belajar',
            'Jalur Daftar',
            'Ukuran Seragam',
            'Status Berkas',
            'Status Pendaftaran',
            'Gelombang',
        ];

        $headerRow = 4;
        foreach ($headers as $colIndex => $header) {
            $col = $this->getColumnLetter($colIndex + 1);
            $sheet->setCellValue("{$col}{$headerRow}", $header);
        }

        // Style headers
        $lastCol = $this->getColumnLetter(count($headers));
        $sheet->getStyle("A{$headerRow}:{$lastCol}{$headerRow}")
            ->getFont()->setBold(true)
            ->getColor()->setRGB('FFFFFF');
        $sheet->getStyle("A{$headerRow}:{$lastCol}{$headerRow}")
            ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('2563EB');
        $sheet->getStyle("A{$headerRow}:{$lastCol}{$headerRow}")
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle("A{$headerRow}:{$lastCol}{$headerRow}")
            ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Data rows
        $row = $headerRow + 1;
        $no = 1;
        foreach ($pendaftarans as $pendaftaran) {
            $col = 1;
            $sheet->setCellValue($this->getColumnLetter($col++) . $row, $no++);
            $sheet->setCellValue($this->getColumnLetter($col++) . $row, $pendaftaran->no_pendaftaran);
            $sheet->setCellValue($this->getColumnLetter($col++) . $row, $pendaftaran->nama_lengkap);
            $sheet->setCellValue($this->getColumnLetter($col++) . $row, $pendaftaran->nama_panggilan);
            $sheet->setCellValue($this->getColumnLetter($col++) . $row, $pendaftaran->nik_anak);
            $sheet->setCellValue($this->getColumnLetter($col++) . $row, $pendaftaran->tempat_lahir);
            $sheet->setCellValue($this->getColumnLetter($col++) . $row, $pendaftaran->tanggal_lahir?->format('d-m-Y') ?? '-');
            $sheet->setCellValue($this->getColumnLetter($col++) . $row, $pendaftaran->jenis_kelamin);
            $sheet->setCellValue($this->getColumnLetter($col++) . $row, $pendaftaran->agama ?? '-');
            $sheet->setCellValue($this->getColumnLetter($col++) . $row, $pendaftaran->alamat_lengkap);
            $sheet->setCellValue($this->getColumnLetter($col++) . $row, $pendaftaran->kelompok_belajar);
            $sheet->setCellValue($this->getColumnLetter($col++) . $row, $pendaftaran->jalur_daftar);
            $sheet->setCellValue($this->getColumnLetter($col++) . $row, $pendaftaran->ukuran_seragam);
            $sheet->setCellValue($this->getColumnLetter($col++) . $row, $pendaftaran->status_berkas);
            $sheet->setCellValue($this->getColumnLetter($col++) . $row, $pendaftaran->status_pendaftaran);
            $sheet->setCellValue($this->getColumnLetter($col++) . $row, $pendaftaran->gelombang?->nomor_gelombang ?? '-');

            // Style data row
            $sheet->getStyle("A{$row}:{$lastCol}{$row}")
                ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $sheet->getStyle("A{$row}:{$lastCol}{$row}")
                ->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

            $row++;
        }

        // Auto-size columns
        foreach (range('A', $lastCol) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Add summary row
        $summaryRow = $row + 1;
        $sheet->mergeCells("A{$summaryRow}:{$lastCol}{$summaryRow}");
        $sheet->setCellValue("A{$summaryRow}", "Total Pendaftar: " . $pendaftarans->count());
        $sheet->getStyle("A{$summaryRow}")->getFont()->setBold(true);

        $writer = new Xlsx($spreadsheet);
        $tempFile = tempnam(sys_get_temp_dir(), 'export_');
        $writer->save($tempFile);
        $content = file_get_contents($tempFile);
        unlink($tempFile);

        return $content;
    }

    public function downloadRegistrationList(TahunAjaran $tahunAjaran, array $filters = [])
    {
        $kelas = $filters['kelas'] ?? null;
        $status = $filters['status'] ?? null;
        $content = $this->generateRegistrationList($tahunAjaran, $filters);
        $filename = "daftar-pendaftar-{$tahunAjaran->nama_tahun}";
        if ($kelas) {
            $filename .= "-kelas-{$kelas}";
        }
        if ($status) {
            $filename .= "-{$status}";
        }
        $filename .= ".xlsx";

        return response($content)
            ->header('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    /**
     * Payment recap sheet for one academic year.
     */
    public function generatePaymentRecap(TahunAjaran $tahunAjaran, $pembayaran): string
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->mergeCells('A1:G1');
        $sheet->setCellValue('A1', "Rekap Pembayaran PPDB {$tahunAjaran->nama_tahun}");
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $headers = ['No', 'No Pendaftaran', 'Nama Pendaftar', 'Kategori', 'Tahap', 'Nominal', 'Tanggal Bayar'];
        foreach ($headers as $colIndex => $header) {
            $sheet->setCellValue($this->getColumnLetter($colIndex + 1).'3', $header);
        }

        $lastCol = $this->getColumnLetter(count($headers));
        $sheet->getStyle("A3:{$lastCol}3")->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle("A3:{$lastCol}3")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('2563EB');

        $row = 4;
        $no = 1;
        foreach ($pembayaran as $bayar) {
            $sheet->setCellValue("A{$row}", $no++);
            $sheet->setCellValue("B{$row}", $bayar->pendaftaran?->no_pendaftaran);
            $sheet->setCellValue("C{$row}", $bayar->pendaftaran?->nama_lengkap);
            $sheet->setCellValue("D{$row}", $bayar->kategori_pembayaran);
            $sheet->setCellValue("E{$row}", $bayar->tahap_ke);
            $sheet->setCellValue("F{$row}", $bayar->nominal);
            $sheet->setCellValue("G{$row}", $bayar->tanggal_bayar?->format('d-m-Y'));
            $row++;
        }

        $sheet->setCellValue("E{$row}", 'Total');
        $sheet->setCellValue("F{$row}", (int) collect($pembayaran)->sum('nominal'));
        $sheet->getStyle("E{$row}:F{$row}")->getFont()->setBold(true);

        foreach (range('A', $lastCol) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $tempFile = tempnam(sys_get_temp_dir(), 'export_');
        $writer->save($tempFile);
        $content = file_get_contents($tempFile);
        unlink($tempFile);

        return $content;
    }

    public function downloadPaymentRecap(TahunAjaran $tahunAjaran, $pembayaran)
    {
        return response($this->generatePaymentRecap($tahunAjaran, $pembayaran))
            ->header('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->header('Content-Disposition', "attachment; filename=\"rekap-pembayaran-{$tahunAjaran->nama_tahun}.xlsx\"");
    }

    private function getColumnLetter(int $col): string
    {
        $letter = '';
        while ($col > 0) {
            $col--;
            $letter = chr(65 + ($col % 26)) . $letter;
            $col = (int)($col / 26);
        }
        return $letter;
    }
}