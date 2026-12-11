<?php

namespace App\Controllers;

use App\Models\TransaksiModel;
use App\Models\AkunModel;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class Export extends BaseController
{
    protected TransaksiModel $transaksiModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
    }

    /* ──────────────────────────────────────────
       HELPERS
    ────────────────────────────────────────── */

    private function getFilters(): array
    {
        return [
            'tanggal_awal'  => $this->request->getGet('tanggal_awal'),
            'tanggal_akhir' => $this->request->getGet('tanggal_akhir'),
            'search'        => $this->request->getGet('search'),
            'akun'          => $this->request->getGet('akun'),
            'jenis_akun'    => $this->request->getGet('jenis_akun') ?? 'semua',
        ];
    }

    private function periodeLabel(array $filters): string
    {
        $awal  = $filters['tanggal_awal'] ?? null;
        $akhir = $filters['tanggal_akhir'] ?? null;
        if ($awal && $akhir) {
            return date('d/m/Y', strtotime($awal)) . ' - ' . date('d/m/Y', strtotime($akhir));
        }
        if ($awal) {
            return 'Dari ' . date('d/m/Y', strtotime($awal));
        }
        if ($akhir) {
            return 'Sampai ' . date('d/m/Y', strtotime($akhir));
        }
        return 'Semua Periode';
    }

    private function renderPdf(string $html, string $filename): \CodeIgniter\HTTP\ResponseInterface
    {
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'sans-serif');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($dompdf->output());
    }

    /**
     * Apply standard styling to a PhpSpreadsheet worksheet.
     * Returns the next available row after the header block.
     */
    private function applyExcelHeader(
        \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet,
        string $title,
        string $periode,
        int $totalCols
    ): int {
        $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($totalCols);

        // Row 1: Company name
        $sheet->setCellValue('A1', 'Dimsum Yummyy');
        $sheet->mergeCells("A1:{$lastCol}1");
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('1F4ACC'));
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Row 2: Subtitle
        $sheet->setCellValue('A2', 'Sistem Pencatatan Keuangan');
        $sheet->mergeCells("A2:{$lastCol}2");
        $sheet->getStyle('A2')->getFont()->setSize(10)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('64748B'));
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Row 3: Report title
        $sheet->setCellValue('A3', $title);
        $sheet->mergeCells("A3:{$lastCol}3");
        $sheet->getStyle('A3')->getFont()->setBold(true)->setSize(13);
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getRowDimension(3)->setRowHeight(22);

        // Row 4: Period + print date
        $sheet->setCellValue('A4', 'Periode: ' . $periode . '    |    Dicetak: ' . date('d F Y'));
        $sheet->mergeCells("A4:{$lastCol}4");
        $sheet->getStyle('A4')->getFont()->setSize(9)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('64748B'));
        $sheet->getStyle('A4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Row 5: empty spacer
        return 6; // table header starts at row 6
    }

    private function styleExcelTableHeader(
        \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet,
        int $row,
        int $totalCols
    ): void {
        $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($totalCols);
        $range   = "A{$row}:{$lastCol}{$row}";

        $sheet->getStyle($range)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F4ACC']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
        ]);
        $sheet->getRowDimension($row)->setRowHeight(22);
    }

    private function styleExcelDataRange(
        \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet,
        int $startRow,
        int $endRow,
        int $totalCols
    ): void {
        $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($totalCols);
        $range   = "A{$startRow}:{$lastCol}{$endRow}";

        $sheet->getStyle($range)->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);

        // Zebra striping
        for ($r = $startRow; $r <= $endRow; $r++) {
            if (($r - $startRow) % 2 === 0) {
                $sheet->getStyle("A{$r}:{$lastCol}{$r}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('F8FAFF');
            }
        }
    }

    private function styleExcelFooter(
        \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet,
        int $row,
        int $totalCols
    ): void {
        $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($totalCols);
        $range   = "A{$row}:{$lastCol}{$row}";

        $sheet->getStyle($range)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '1F4ACC']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E8F0FE']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
        ]);
    }

    /**
     * Convert column number (1-based) + row to cell coordinate, e.g. cell(1, 6) = 'A6'.
     * PhpSpreadsheet v5 removed all *ByColumnAndRow() methods.
     */
    private function cell(int $col, int $row): string
    {
        return \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col) . $row;
    }

    private function autoSizeColumns(
        \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet,
        int $totalCols
    ): void {
        for ($c = 1; $c <= $totalCols; $c++) {
            $col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($c);
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }

    private function streamExcel(Spreadsheet $spreadsheet, string $filename): \CodeIgniter\HTTP\ResponseInterface
    {
        $writer = new Xlsx($spreadsheet);

        ob_start();
        $writer->save('php://output');
        $content = ob_get_clean();

        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setBody($content);
    }

    /* ══════════════════════════════════════════
       JURNAL UMUM
    ══════════════════════════════════════════ */

    private function getJurnalData(): array
    {
        $filters = $this->getFilters();
        $jurnal  = $this->transaksiModel->getJurnal($filters);

        $totalDebet = $totalKredit = 0;
        foreach ($jurnal as $item) {
            $totalDebet  += (float) $item['jumlah_nominal'];
            $totalKredit += (float) $item['jumlah_nominal'];
        }

        return [
            'title'        => 'Jurnal Umum',
            'nama_laporan' => 'Jurnal Umum',
            'periode'      => $this->periodeLabel($filters),
            'tanggal_cetak'=> date('d F Y'),
            'jurnal'       => $jurnal,
            'total_debet'  => $totalDebet,
            'total_kredit' => $totalKredit,
            'seimbang'     => abs($totalDebet - $totalKredit) < 0.01,
        ];
    }

    public function jurnalPdf()
    {
        $data = $this->getJurnalData();
        $html = view('export/jurnal_report', $data);
        return $this->renderPdf($html, 'jurnal-umum-' . date('Y-m-d') . '.pdf');
    }

    public function jurnalExcel()
    {
        $data = $this->getJurnalData();
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Jurnal Umum');

        $cols = 6; // Tanggal, No. Ref, Deskripsi, Akun, Debet, Kredit
        $headerRow = $this->applyExcelHeader($sheet, 'Jurnal Umum', $data['periode'], $cols);

        // Column headers
        $headers = ['Tanggal', 'No. Ref', 'Deskripsi', 'Akun', 'Debet (Rp)', 'Kredit (Rp)'];
        foreach ($headers as $i => $h) {
            $sheet->setCellValue($this->cell($i + 1, $headerRow), $h);
        }
        $this->styleExcelTableHeader($sheet, $headerRow, $cols);

        // Data rows
        $row = $headerRow + 1;
        $dataStartRow = $row;
        foreach ($data['jurnal'] as $j) {
            // Debet row
            $sheet->setCellValueExplicit($this->cell(1, $row), date('d/m/Y', strtotime($j['tanggal_transaksi'])), DataType::TYPE_STRING);
            $sheet->setCellValueExplicit($this->cell(2, $row), 'AUTO-' . $j['id_transaksi'], DataType::TYPE_STRING);
            $sheet->setCellValueExplicit($this->cell(3, $row), $j['deskripsi_transaksi'], DataType::TYPE_STRING);
            $sheet->setCellValueExplicit($this->cell(4, $row), $j['kode_akun_debet'] . ' - ' . $j['nama_akun_debet'], DataType::TYPE_STRING);
            $sheet->setCellValue($this->cell(5, $row), (float) $j['jumlah_nominal']);
            $sheet->setCellValueExplicit($this->cell(6, $row), '-', DataType::TYPE_STRING);
            $sheet->getStyle($this->cell(5, $row))->getNumberFormat()->setFormatCode('#,##0');
            $row++;

            // Kredit row
            $sheet->setCellValueExplicit($this->cell(1, $row), '', DataType::TYPE_STRING);
            $sheet->setCellValueExplicit($this->cell(2, $row), '', DataType::TYPE_STRING);
            $sheet->setCellValueExplicit($this->cell(3, $row), '', DataType::TYPE_STRING);
            $sheet->setCellValueExplicit($this->cell(4, $row), '    ' . $j['kode_akun_kredit'] . ' - ' . $j['nama_akun_kredit'], DataType::TYPE_STRING);
            $sheet->setCellValueExplicit($this->cell(5, $row), '-', DataType::TYPE_STRING);
            $sheet->setCellValue($this->cell(6, $row), (float) $j['jumlah_nominal']);
            $sheet->getStyle($this->cell(6, $row))->getNumberFormat()->setFormatCode('#,##0');
            $row++;
        }
        $dataEndRow = max($row - 1, $dataStartRow);

        if ($dataStartRow <= $dataEndRow) {
            $this->styleExcelDataRange($sheet, $dataStartRow, $dataEndRow, $cols);
        }

        // Footer
        $sheet->setCellValue("A{$row}", 'TOTAL KESELURUHAN');
        $sheet->mergeCells("A{$row}:D{$row}");
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->setCellValue($this->cell(5, $row), $data['total_debet']);
        $sheet->setCellValue($this->cell(6, $row), $data['total_kredit']);
        $sheet->getStyle($this->cell(5, $row))->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle($this->cell(6, $row))->getNumberFormat()->setFormatCode('#,##0');
        $this->styleExcelFooter($sheet, $row, $cols);

        $this->autoSizeColumns($sheet, $cols);

        return $this->streamExcel($spreadsheet, 'jurnal-umum-' . date('Y-m-d') . '.xlsx');
    }

    public function jurnalPrint()
    {
        $data = $this->getJurnalData();
        return view('export/jurnal_report', array_merge($data, ['is_print' => true, 'auto_close' => true]));
    }

    /* ══════════════════════════════════════════
       BUKU BESAR
    ══════════════════════════════════════════ */

    private function getBukuBesarData(): array
    {
        $filters  = $this->getFilters();
        $kodeAkun = $filters['akun'] ?? null;
        $bukuBesar = $this->transaksiModel->getBukuBesar($kodeAkun, $filters);

        return [
            'title'         => 'Buku Besar',
            'nama_laporan'  => 'Buku Besar',
            'periode'       => $this->periodeLabel($filters),
            'tanggal_cetak' => date('d F Y'),
            'buku_besar'    => $bukuBesar,
        ];
    }

    public function bukubesarPdf()
    {
        $data = $this->getBukuBesarData();
        $html = view('export/bukubesar_report', $data);
        return $this->renderPdf($html, 'buku-besar-' . date('Y-m-d') . '.pdf');
    }

    public function bukubesarExcel()
    {
        $data = $this->getBukuBesarData();
        $bb   = $data['buku_besar'];
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $akunTerpilih = $bb['akun_terpilih'] ?? null;
        $sheetTitle   = $akunTerpilih ? ('Buku Besar - ' . $akunTerpilih['nama_akun']) : 'Buku Besar';
        $sheet->setTitle(mb_substr(preg_replace('/[\\\\\\/?*\\[\\]:]+/', '', $sheetTitle), 0, 31));

        $cols = $akunTerpilih ? 6 : 6;
        $headerRow = $this->applyExcelHeader($sheet, $sheetTitle, $data['periode'], $cols);

        if (!empty($bb['is_grouped'])) {
            $row = $headerRow + 1;
            
            if (empty($bb['grouped_data'])) {
                $sheet->setCellValue("A{$row}", 'Belum ada transaksi pada periode ini.');
                $sheet->mergeCells("A{$row}:F{$row}");
                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            } else {
                foreach ($bb['grouped_data'] as $group) {
                    // Print Account Info Header
                    $sheet->setCellValue("A{$row}", "Akun: " . $group['akun']['kode_akun'] . ' - ' . $group['akun']['nama_akun']);
                    $sheet->mergeCells("A{$row}:C{$row}");
                    $sheet->getStyle("A{$row}")->getFont()->setBold(true);
                    
                    $sheet->setCellValue("D{$row}", "Saldo Akhir: Rp " . number_format($group['saldo_akhir'], 0, ',', '.') . " (" . ucfirst($group['saldo_akhir_sisi']) . ")");
                    $sheet->mergeCells("D{$row}:F{$row}");
                    $sheet->getStyle("D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle("D{$row}")->getFont()->setBold(true);
                    
                    $row++;
                    
                    // Print Table Headers
                    $headers = ['Tanggal', 'No. Ref', 'Deskripsi', 'Debet (Rp)', 'Kredit (Rp)', 'Saldo (Rp)'];
                    foreach ($headers as $i => $h) {
                        $sheet->setCellValue($this->cell($i + 1, $row), $h);
                    }
                    $this->styleExcelTableHeader($sheet, $row, $cols);
                    $row++;
                    
                    $dataStartRow = $row;
                    if (empty($group['jurnal'])) {
                        $sheet->setCellValue("A{$row}", 'Belum ada transaksi.');
                        $sheet->mergeCells("A{$row}:F{$row}");
                        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $row++;
                    } else {
                        foreach ($group['jurnal'] as $item) {
                            $sheet->setCellValueExplicit($this->cell(1, $row), date('d/m/Y', strtotime($item['tanggal_transaksi'])), DataType::TYPE_STRING);
                            $sheet->setCellValueExplicit($this->cell(2, $row), 'AUTO', DataType::TYPE_STRING);
                            $sheet->setCellValueExplicit($this->cell(3, $row), $item['deskripsi_transaksi'], DataType::TYPE_STRING);

                            if ($item['debet'] > 0) {
                                $sheet->setCellValue($this->cell(4, $row), (float) $item['debet']);
                                $sheet->getStyle($this->cell(4, $row))->getNumberFormat()->setFormatCode('#,##0');
                            } else {
                                $sheet->setCellValueExplicit($this->cell(4, $row), '-', DataType::TYPE_STRING);
                            }

                            if ($item['kredit'] > 0) {
                                $sheet->setCellValue($this->cell(5, $row), (float) $item['kredit']);
                                $sheet->getStyle($this->cell(5, $row))->getNumberFormat()->setFormatCode('#,##0');
                            } else {
                                $sheet->setCellValueExplicit($this->cell(5, $row), '-', DataType::TYPE_STRING);
                            }

                            $sheet->setCellValue($this->cell(6, $row), (float) $item['saldo']);
                            $sheet->getStyle($this->cell(6, $row))->getNumberFormat()->setFormatCode('#,##0');
                            $row++;
                        }
                    }
                    
                    $dataEndRow = max($row - 1, $dataStartRow);
                    if ($dataStartRow <= $dataEndRow) {
                        $this->styleExcelDataRange($sheet, $dataStartRow, $dataEndRow, $cols);
                    }
                    
                    // Table Footer
                    $sheet->setCellValue("A{$row}", 'TOTAL');
                    $sheet->mergeCells("A{$row}:C{$row}");
                    $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    $sheet->setCellValue($this->cell(4, $row), (float) $group['total_debet']);
                    $sheet->setCellValue($this->cell(5, $row), (float) $group['total_kredit']);
                    $sheet->setCellValue($this->cell(6, $row), (float) $group['saldo_akhir']);
                    for ($c = 4; $c <= 6; $c++) {
                        $sheet->getStyle($this->cell($c, $row))->getNumberFormat()->setFormatCode('#,##0');
                    }
                    $this->styleExcelFooter($sheet, $row, $cols);
                    $row += 2; // spacing before next table
                }
            }
        } else {
            // Single Account Format
            $headers = $akunTerpilih ? ['Tanggal', 'No. Ref', 'Deskripsi', 'Debet (Rp)', 'Kredit (Rp)', 'Saldo (Rp)'] : ['Tanggal', 'No. Ref', 'Deskripsi', 'Debet (Rp)', 'Kredit (Rp)'];
            $cols = $akunTerpilih ? 6 : 5;
            
            if ($akunTerpilih) {
                $row = $headerRow + 1;
                $sheet->setCellValue("A{$row}", "Akun: " . $akunTerpilih['kode_akun'] . ' - ' . $akunTerpilih['nama_akun']);
                $sheet->mergeCells("A{$row}:C{$row}");
                $sheet->getStyle("A{$row}")->getFont()->setBold(true);
                
                $sheet->setCellValue("D{$row}", "Saldo Akhir: Rp " . number_format($bb['saldo_akhir'], 0, ',', '.') . " (" . ucfirst($bb['saldo_akhir_sisi']) . ")");
                $sheet->mergeCells("D{$row}:F{$row}");
                $sheet->getStyle("D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("D{$row}")->getFont()->setBold(true);
                $headerRow += 2;
            }

            foreach ($headers as $i => $h) {
                $sheet->setCellValue($this->cell($i + 1, $headerRow), $h);
            }
            $this->styleExcelTableHeader($sheet, $headerRow, $cols);

            $row = $headerRow + 1;
            $dataStartRow = $row;
            if (empty($bb['jurnal'])) {
                $sheet->setCellValue("A{$row}", 'Belum ada transaksi.');
                $sheet->mergeCells("A{$row}:" . $this->cell($cols, $row));
                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $row++;
            } else {
                foreach ($bb['jurnal'] as $item) {
                    $sheet->setCellValueExplicit($this->cell(1, $row), date('d/m/Y', strtotime($item['tanggal_transaksi'])), DataType::TYPE_STRING);
                    $sheet->setCellValueExplicit($this->cell(2, $row), 'AUTO', DataType::TYPE_STRING);
                    $sheet->setCellValueExplicit($this->cell(3, $row), $item['deskripsi_transaksi'], DataType::TYPE_STRING);

                    if ($item['debet'] > 0) {
                        $sheet->setCellValue($this->cell(4, $row), (float) $item['debet']);
                        $sheet->getStyle($this->cell(4, $row))->getNumberFormat()->setFormatCode('#,##0');
                    } else {
                        $sheet->setCellValueExplicit($this->cell(4, $row), '-', DataType::TYPE_STRING);
                    }

                    if ($item['kredit'] > 0) {
                        $sheet->setCellValue($this->cell(5, $row), (float) $item['kredit']);
                        $sheet->getStyle($this->cell(5, $row))->getNumberFormat()->setFormatCode('#,##0');
                    } else {
                        $sheet->setCellValueExplicit($this->cell(5, $row), '-', DataType::TYPE_STRING);
                    }

                    if ($akunTerpilih) {
                        $sheet->setCellValue($this->cell(6, $row), (float) $item['saldo']);
                        $sheet->getStyle($this->cell(6, $row))->getNumberFormat()->setFormatCode('#,##0');
                    }
                    $row++;
                }
            }
            $dataEndRow = max($row - 1, $dataStartRow);
            if ($dataStartRow <= $dataEndRow) {
                $this->styleExcelDataRange($sheet, $dataStartRow, $dataEndRow, $cols);
            }

            // Footer
            $sheet->setCellValue("A{$row}", 'TOTAL');
            $sheet->mergeCells("A{$row}:C{$row}");
            $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->setCellValue($this->cell(4, $row), (float) $bb['total_debet']);
            $sheet->setCellValue($this->cell(5, $row), (float) $bb['total_kredit']);
            if ($akunTerpilih) {
                $sheet->setCellValue($this->cell(6, $row), (float) $bb['saldo_akhir']);
            }
            for ($c = 4; $c <= $cols; $c++) {
                $sheet->getStyle($this->cell($c, $row))->getNumberFormat()->setFormatCode('#,##0');
            }
            $this->styleExcelFooter($sheet, $row, $cols);
        }
        $this->autoSizeColumns($sheet, 6);

        return $this->streamExcel($spreadsheet, 'buku-besar-' . date('Y-m-d') . '.xlsx');
    }

    public function bukubesarPrint()
    {
        $data = $this->getBukuBesarData();
        return view('export/bukubesar_report', array_merge($data, ['is_print' => true, 'auto_close' => true]));
    }

    /* ══════════════════════════════════════════
       NERACA SALDO
    ══════════════════════════════════════════ */

    private function getNeracaData(): array
    {
        $filters = $this->getFilters();
        $neraca  = $this->transaksiModel->getNeracaSaldo($filters);

        return [
            'title'         => 'Neraca Saldo',
            'nama_laporan'  => 'Neraca Saldo',
            'periode'       => $this->periodeLabel($filters),
            'tanggal_cetak' => date('d F Y'),
            'neraca'        => $neraca,
        ];
    }

    public function neracaPdf()
    {
        $data = $this->getNeracaData();
        $html = view('export/neraca_report', $data);
        return $this->renderPdf($html, 'neraca-saldo-' . date('Y-m-d') . '.pdf');
    }

    public function neracaPrint()
    {
        $data = $this->getNeracaData();
        return view('export/neraca_report', array_merge($data, ['is_print' => true]));
    }

    public function neracaExcel()
    {
        $data = $this->getNeracaData();
        $neraca = $data['neraca'];
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Neraca Saldo');

        $cols = 5; // No, Kode Akun, Nama Akun, Debet, Kredit
        $headerRow = $this->applyExcelHeader($sheet, 'Neraca Saldo', $data['periode'], $cols);

        $headers = ['No.', 'Kode Akun', 'Nama Akun', 'Debet (Rp)', 'Kredit (Rp)'];
        foreach ($headers as $i => $h) {
            $sheet->setCellValue($this->cell($i + 1, $headerRow), $h);
        }
        $this->styleExcelTableHeader($sheet, $headerRow, $cols);

        $row = $headerRow + 1;
        $dataStartRow = $row;
        foreach ($neraca['akun'] as $index => $akun) {
            $sheet->setCellValue($this->cell(1, $row), $index + 1);
            $sheet->setCellValueExplicit($this->cell(2, $row), (string) $akun['kode_akun'], DataType::TYPE_STRING);
            $sheet->setCellValueExplicit($this->cell(3, $row), $akun['nama_akun'], DataType::TYPE_STRING);

            if ($akun['saldo_debet'] > 0) {
                $sheet->setCellValue($this->cell(4, $row), (float) $akun['saldo_debet']);
                $sheet->getStyle($this->cell(4, $row))->getNumberFormat()->setFormatCode('#,##0');
            } else {
                $sheet->setCellValueExplicit($this->cell(4, $row), '-', DataType::TYPE_STRING);
            }

            if ($akun['saldo_kredit'] > 0) {
                $sheet->setCellValue($this->cell(5, $row), (float) $akun['saldo_kredit']);
                $sheet->getStyle($this->cell(5, $row))->getNumberFormat()->setFormatCode('#,##0');
            } else {
                $sheet->setCellValueExplicit($this->cell(5, $row), '-', DataType::TYPE_STRING);
            }
            $row++;
        }
        $dataEndRow = max($row - 1, $dataStartRow);
        if ($dataStartRow <= $dataEndRow) {
            $this->styleExcelDataRange($sheet, $dataStartRow, $dataEndRow, $cols);
        }

        // Footer
        $sheet->setCellValue("A{$row}", 'TOTAL KESELURUHAN');
        $sheet->mergeCells("A{$row}:C{$row}");
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->setCellValue($this->cell(4, $row), (float) $neraca['total_debet']);
        $sheet->setCellValue($this->cell(5, $row), (float) $neraca['total_kredit']);
        $sheet->getStyle($this->cell(4, $row))->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle($this->cell(5, $row))->getNumberFormat()->setFormatCode('#,##0');
        $this->styleExcelFooter($sheet, $row, $cols);

        // Status row
        $row++;
        $sheet->setCellValue("A{$row}", 'STATUS NERACA');
        $sheet->mergeCells("A{$row}:C{$row}");
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("A{$row}")->getFont()->setBold(true);
        $statusText = $neraca['seimbang'] ? 'Seimbang' : 'Tidak Seimbang';
        $sheet->setCellValue("D{$row}", $statusText);
        $sheet->mergeCells("D{$row}:E{$row}");
        $sheet->getStyle("D{$row}")->getFont()->setBold(true)->setColor(
            new \PhpOffice\PhpSpreadsheet\Style\Color($neraca['seimbang'] ? '198754' : 'DC3545')
        );

        $this->autoSizeColumns($sheet, $cols);

        return $this->streamExcel($spreadsheet, 'neraca-saldo-' . date('Y-m-d') . '.xlsx');
    }

    /* ══════════════════════════════════════════
       LAPORAN KEUANGAN
    ══════════════════════════════════════════ */

    private function getLaporanData(): array
    {
        $filters = $this->getFilters();
        $laporan = $this->transaksiModel->getLaporanKeuangan($filters);

        return [
            'title'         => 'Laporan Keuangan',
            'nama_laporan'  => 'Laporan Keuangan',
            'periode'       => $this->periodeLabel($filters),
            'tanggal_cetak' => date('d F Y'),
            'laporan'       => $laporan,
        ];
    }

    public function laporanPdf()
    {
        $data = $this->getLaporanData();
        $html = view('export/laporan_report', $data);
        return $this->renderPdf($html, 'laporan-keuangan-' . date('Y-m-d') . '.pdf');
    }

    public function laporanPrint()
    {
        $data = $this->getLaporanData();
        return view('export/laporan_report', array_merge($data, ['is_print' => true, 'auto_close' => true]));
    }

    public function laporanExcel()
    {
        $data = $this->getLaporanData();
        $laporan = $data['laporan'];
        
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Keuangan');

        $cols = 3; // Account Name, Value
        $row = $this->applyExcelHeader($sheet, 'Laporan Keuangan', $data['periode'], $cols);

        // --- 1. LABA RUGI ---
        $sheet->setCellValue($this->cell(1, $row), 'LAPORAN LABA RUGI');
        $sheet->mergeCells($this->cell(1, $row) . ':' . $this->cell($cols, $row));
        $sheet->getStyle($this->cell(1, $row))->getFont()->setBold(true)->setSize(12);
        $row++;

        // Pendapatan
        $sheet->setCellValue($this->cell(1, $row), 'PENDAPATAN');
        $sheet->getStyle($this->cell(1, $row))->getFont()->setBold(true);
        $row++;
        foreach (($laporan['kelompok']['pendapatan'] ?? []) as $item) {
            $sheet->setCellValue($this->cell(1, $row), '  ' . $item['nama_akun']);
            $sheet->setCellValue($this->cell(3, $row), (float) $item['saldo_nominal']);
            $sheet->getStyle($this->cell(3, $row))->getNumberFormat()->setFormatCode('#,##0');
            $row++;
        }
        $sheet->setCellValue($this->cell(1, $row), 'Total Pendapatan');
        $sheet->setCellValue($this->cell(3, $row), (float) $laporan['total_pendapatan']);
        $sheet->getStyle($this->cell(1, $row) . ':' . $this->cell(3, $row))->getFont()->setBold(true);
        $sheet->getStyle($this->cell(3, $row))->getNumberFormat()->setFormatCode('#,##0');
        $row += 2;

        // Beban
        $sheet->setCellValue($this->cell(1, $row), 'BEBAN');
        $sheet->getStyle($this->cell(1, $row))->getFont()->setBold(true);
        $row++;
        foreach (($laporan['kelompok']['beban'] ?? []) as $item) {
            $sheet->setCellValue($this->cell(1, $row), '  ' . $item['nama_akun']);
            $sheet->setCellValue($this->cell(3, $row), (float) $item['saldo_nominal']);
            $sheet->getStyle($this->cell(3, $row))->getNumberFormat()->setFormatCode('#,##0');
            $row++;
        }
        $sheet->setCellValue($this->cell(1, $row), 'Total Beban');
        $sheet->setCellValue($this->cell(3, $row), (float) $laporan['total_beban']);
        $sheet->getStyle($this->cell(1, $row) . ':' . $this->cell(3, $row))->getFont()->setBold(true);
        $sheet->getStyle($this->cell(3, $row))->getNumberFormat()->setFormatCode('#,##0');
        $row++;
        
        $sheet->setCellValue($this->cell(1, $row), 'LABA (RUGI) BERSIH');
        $sheet->setCellValue($this->cell(3, $row), (float) $laporan['laba_bersih']);
        $sheet->getStyle($this->cell(1, $row) . ':' . $this->cell(3, $row))->getFont()->setBold(true)->getColor()->setRGB('198754');
        $sheet->getStyle($this->cell(3, $row))->getNumberFormat()->setFormatCode('#,##0');
        $row += 3;

        // --- 2. NERACA ---
        $sheet->setCellValue($this->cell(1, $row), 'LAPORAN POSISI KEUANGAN (NERACA)');
        $sheet->mergeCells($this->cell(1, $row) . ':' . $this->cell($cols, $row));
        $sheet->getStyle($this->cell(1, $row))->getFont()->setBold(true)->setSize(12);
        $row++;

        // Aset
        $sheet->setCellValue($this->cell(1, $row), 'ASET');
        $sheet->getStyle($this->cell(1, $row))->getFont()->setBold(true);
        $row++;
        foreach (($laporan['kelompok']['aset'] ?? []) as $item) {
            $sheet->setCellValue($this->cell(1, $row), '  ' . $item['nama_akun']);
            $sheet->setCellValue($this->cell(3, $row), (float) $item['saldo_nominal']);
            $sheet->getStyle($this->cell(3, $row))->getNumberFormat()->setFormatCode('#,##0');
            $row++;
        }
        $sheet->setCellValue($this->cell(1, $row), 'TOTAL ASET');
        $sheet->setCellValue($this->cell(3, $row), (float) $laporan['total_aset']);
        $sheet->getStyle($this->cell(1, $row) . ':' . $this->cell(3, $row))->getFont()->setBold(true);
        $sheet->getStyle($this->cell(3, $row))->getNumberFormat()->setFormatCode('#,##0');
        $row += 2;

        // Kewajiban & Ekuitas
        $sheet->setCellValue($this->cell(1, $row), 'KEWAJIBAN & MODAL');
        $sheet->getStyle($this->cell(1, $row))->getFont()->setBold(true);
        $row++;
        foreach (($laporan['kelompok']['kewajiban'] ?? []) as $item) {
            $sheet->setCellValue($this->cell(1, $row), '  ' . $item['nama_akun']);
            $sheet->setCellValue($this->cell(3, $row), (float) $item['saldo_nominal']);
            $sheet->getStyle($this->cell(3, $row))->getNumberFormat()->setFormatCode('#,##0');
            $row++;
        }
        $sheet->setCellValue($this->cell(1, $row), 'Total Kewajiban');
        $sheet->setCellValue($this->cell(3, $row), (float) $laporan['total_kewajiban']);
        $sheet->getStyle($this->cell(1, $row) . ':' . $this->cell(3, $row))->getFont()->setBold(true);
        $sheet->getStyle($this->cell(3, $row))->getNumberFormat()->setFormatCode('#,##0');
        $row++;
        
        foreach (($laporan['kelompok']['ekuitas'] ?? []) as $item) {
            $sheet->setCellValue($this->cell(1, $row), '  ' . $item['nama_akun']);
            $sheet->setCellValue($this->cell(3, $row), (float) $item['saldo_nominal']);
            $sheet->getStyle($this->cell(3, $row))->getNumberFormat()->setFormatCode('#,##0');
            $row++;
        }
        $sheet->setCellValue($this->cell(1, $row), '  Laba Periode Berjalan');
        $sheet->setCellValue($this->cell(3, $row), (float) $laporan['laba_bersih']);
        $sheet->getStyle($this->cell(3, $row))->getNumberFormat()->setFormatCode('#,##0');
        $row++;

        $sheet->setCellValue($this->cell(1, $row), 'TOTAL KEWAJIBAN & MODAL');
        $sheet->setCellValue($this->cell(3, $row), (float) $laporan['sisi_kanan']);
        $sheet->getStyle($this->cell(1, $row) . ':' . $this->cell(3, $row))->getFont()->setBold(true);
        $sheet->getStyle($this->cell(3, $row))->getNumberFormat()->setFormatCode('#,##0');
        
        $row++;
        $statusText = $laporan['seimbang'] ? 'Status: ✓ Seimbang' : 'Status: ✗ Tidak Seimbang';
        $sheet->setCellValue($this->cell(1, $row), $statusText);
        $sheet->getStyle($this->cell(1, $row))->getFont()->setBold(true)->getColor()->setRGB($laporan['seimbang'] ? '198754' : 'DC3545');
        $row += 3;

        // --- 3. ARUS KAS ---
        $sheet->setCellValue($this->cell(1, $row), 'LAPORAN ARUS KAS');
        $sheet->mergeCells($this->cell(1, $row) . ':' . $this->cell($cols, $row));
        $sheet->getStyle($this->cell(1, $row))->getFont()->setBold(true)->setSize(12);
        $row++;
        
        $arusKas = $laporan['arus_kas'] ?? ['kas_masuk' => 0, 'kas_keluar' => 0, 'kas_bersih' => 0];
        
        $sheet->setCellValue($this->cell(1, $row), 'Penerimaan Kas');
        $sheet->setCellValue($this->cell(3, $row), (float) $arusKas['kas_masuk']);
        $sheet->getStyle($this->cell(3, $row))->getNumberFormat()->setFormatCode('#,##0');
        $row++;
        
        $sheet->setCellValue($this->cell(1, $row), 'Pengeluaran Kas');
        $sheet->setCellValue($this->cell(3, $row), -(float) $arusKas['kas_keluar']);
        $sheet->getStyle($this->cell(3, $row))->getNumberFormat()->setFormatCode('#,##0');
        $row++;
        
        $sheet->setCellValue($this->cell(1, $row), 'KAS BERSIH DARI AKTIVITAS OPERASIONAL');
        $sheet->setCellValue($this->cell(3, $row), (float) $arusKas['kas_bersih']);
        $sheet->getStyle($this->cell(1, $row) . ':' . $this->cell(3, $row))->getFont()->setBold(true);
        $sheet->getStyle($this->cell(3, $row))->getNumberFormat()->setFormatCode('#,##0');
        $row += 2;
        
        $sheet->setCellValue($this->cell(1, $row), 'KENAIKAN (PENURUNAN) KAS BERSIH');
        $sheet->setCellValue($this->cell(3, $row), (float) $arusKas['kas_bersih']);
        $sheet->getStyle($this->cell(1, $row) . ':' . $this->cell(3, $row))->getFont()->setBold(true);
        $sheet->getStyle($this->cell(3, $row))->getNumberFormat()->setFormatCode('#,##0');

        $this->autoSizeColumns($sheet, $cols);
        $sheet->getColumnDimension('A')->setWidth(45);

        return $this->streamExcel($spreadsheet, 'laporan-keuangan-' . date('Y-m-d') . '.xlsx');
    }

    /* ══════════════════════════════════════════
       DAFTAR AKUN
    ══════════════════════════════════════════ */

    private function getAkunData(): array
    {
        $akunModel = new AkunModel();
        return [
            'title'         => 'Daftar Akun',
            'nama_laporan'  => 'Daftar Akun',
            'tanggal_cetak' => date('d F Y'),
            'akun'          => $akunModel->findAll()
        ];
    }

    public function akunPdf()
    {
        $data = $this->getAkunData();
        $html = view('export/akun_report', $data);
        return $this->renderPdf($html, 'daftar-akun-' . date('Y-m-d') . '.pdf');
    }

    public function akunPrint()
    {
        $data = $this->getAkunData();
        return view('export/akun_report', array_merge($data, ['is_print' => true]));
    }

    public function akunExcel()
    {
        $data = $this->getAkunData();
        $akun = $data['akun'];
        
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Daftar Akun');

        $cols = 4; // No, Kode Akun, Nama Akun, Tipe Akun
        $headerRow = $this->applyExcelHeader($sheet, 'Daftar Akun', 'Semua Data', $cols);

        $headers = ['No.', 'Kode Akun', 'Nama Akun', 'Tipe Akun'];
        foreach ($headers as $i => $h) {
            $sheet->setCellValue($this->cell($i + 1, $headerRow), $h);
        }
        $this->styleExcelTableHeader($sheet, $headerRow, $cols);

        $row = $headerRow + 1;
        $dataStartRow = $row;
        foreach ($akun as $index => $item) {
            $sheet->setCellValue($this->cell(1, $row), $index + 1);
            $sheet->setCellValueExplicit($this->cell(2, $row), (string) $item['kode_akun'], DataType::TYPE_STRING);
            $sheet->setCellValueExplicit($this->cell(3, $row), $item['nama_akun'], DataType::TYPE_STRING);
            $sheet->setCellValueExplicit($this->cell(4, $row), $item['tipe_akun'], DataType::TYPE_STRING);
            $row++;
        }
        $dataEndRow = max($row - 1, $dataStartRow);
        
        if ($dataStartRow <= $dataEndRow) {
            $this->styleExcelDataRange($sheet, $dataStartRow, $dataEndRow, $cols);
        }

        $this->autoSizeColumns($sheet, $cols);

        return $this->streamExcel($spreadsheet, 'daftar-akun-' . date('Y-m-d') . '.xlsx');
    }
}
