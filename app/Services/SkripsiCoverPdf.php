<?php

namespace App\Services;

use TCPDF;

class SkripsiCoverPdf
{
    public const SPINE_WIDTH_MM = 30.0;

    public const PAGE_WIDTH_MM = 210.0;

    public const PAGE_HEIGHT_MM = 297.0;

    public const BACKGROUND_RGB = [255, 255, 255];

    public const TEXT_RGB = [0, 0, 0];

    public const FRONT_MARGIN_LEFT_MM = 40.0;

    public const FRONT_MARGIN_RIGHT_MM = 30.0;

    public const FRONT_MARGIN_TOP_MM = 30.0;

    public const FRONT_MARGIN_BOTTOM_MM = 40.0;

    public const FRONT_LOGO_WIDTH_MM = 48.0;

    /**
     * Buat dokumen PDF cover (depan, pinggir, belakang) untuk satu atau banyak skripsi.
     *
     * @param  array<int, array<string, mixed>>  $items
     */
    public function make(array $items): TCPDF
    {
        $pdf = new TCPDF('P', 'mm', [self::PAGE_WIDTH_MM, self::PAGE_HEIGHT_MM], true, 'UTF-8', false);

        $pdf->SetCreator('Perpustakaan Ibrahimy');
        $pdf->SetAuthor('Perpustakaan Ibrahimy');
        $pdf->SetTitle('Cover Skripsi - Perpustakaan Ibrahimy');
        $pdf->SetSubject('Cover Hard Cover Skripsi');
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(false);
        $pdf->SetAutoPageBreak(false, 0);
        $pdf->SetMargins(0, 0, 0);
        $pdf->SetHeaderMargin(0);
        $pdf->SetFooterMargin(0);
        $pdf->SetCellPadding(0);
        $pdf->setImageScale(1);

        foreach ($items as $item) {
            $this->addCoverPages($pdf, $item);
        }

        return $pdf;
    }

    /**
     * Tambahkan 3 halaman cover: cover depan, cover pinggir (punggung buku), cover belakang.
     *
     * @param  array<string, mixed>  $item
     */
    public function addCoverPages(TCPDF $pdf, array $item): void
    {
        $this->drawFrontCover($pdf, $item);
        $this->drawSpine($pdf, $item);
        $this->drawBackCover($pdf);
    }

    /**
     * @param  array<string, mixed>  $item
     */
    private function drawFrontCover(TCPDF $pdf, array $item): void
    {
        $pageWidth = self::PAGE_WIDTH_MM;
        $pageHeight = self::PAGE_HEIGHT_MM;

        $pdf->AddPage('P', [$pageWidth, $pageHeight]);
        $this->paintBackground($pdf, $pageWidth, $pageHeight);

        $left = self::FRONT_MARGIN_LEFT_MM;
        $right = self::FRONT_MARGIN_RIGHT_MM;
        $top = self::FRONT_MARGIN_TOP_MM;
        $bottomMargin = self::FRONT_MARGIN_BOTTOM_MM;
        $width = $pageWidth - $left - $right;
        $contentCenterX = $left + ($width / 2);
        $y = $top;

        $pdf->SetTextColor(...self::TEXT_RGB);
        $pdf->setCellHeightRatio(1.25);

        // Judul skripsi
        $pdf->SetFont('times', 'B', 14);
        $judul = mb_strtoupper(trim((string) ($item['judul'] ?? '-')));
        $pdf->MultiCell($width, 7, $judul, 0, 'C', false, 2, $left, $y, true, 0, false, true, 0, 'T', false);
        $titleBottom = $pdf->GetY();

        // Logo Universitas Ibrahimy, diletakkan di tengah cover
        $logoPath = public_path('images/logo-ibrahimy.jpg');
        if (! is_file($logoPath)) {
            $logoPath = public_path('images/logo-ibrahimy-gold.png');
        }

        $logoWidth = self::FRONT_LOGO_WIDTH_MM;
        $logoHeight = $logoWidth;
        $logoY = ($pageHeight / 2) - ($logoHeight / 2);

        if (is_file($logoPath)) {
            $imageSize = @getimagesize($logoPath);
            $logoHeight = ($imageSize && $imageSize[0] > 0)
                ? $logoWidth * ($imageSize[1] / $imageSize[0])
                : $logoWidth;
            $logoY = ($pageHeight / 2) - ($logoHeight / 2);
        }

        $logoX = $contentCenterX - ($logoWidth / 2);

        // Tulisan "S K R I P S I" selalu tepat di tengah antara judul dan logo
        $skripsiHeight = 10.0;
        $skripsiY = (($titleBottom + $logoY) / 2) - ($skripsiHeight / 2);

        $pdf->SetFont('times', 'B', 20);
        $pdf->SetXY($left, $skripsiY);
        $pdf->Cell($width, $skripsiHeight, 'S K R I P S I', 0, 0, 'C', false, '', 0, false, 'T', 'M');

        if (is_file($logoPath)) {
            $pdf->Image(
                $logoPath,
                $logoX,
                $logoY,
                $logoWidth,
                $logoHeight,
                'JPG',
                '',
                '',
                true,
                300,
                '',
                false,
                false,
                0,
                false,
                false,
                false
            );

            $y = $logoY + $logoHeight + 9;
        } else {
            $y = $logoY + 17;
        }

        // Oleh
        $pdf->SetFont('times', '', 12);
        $pdf->SetXY($left, $y);
        $pdf->Cell($width, 6, 'Oleh:', 0, 1, 'C');
        $y += 8;

        // Nama penulis (bold + underline)
        $pdf->SetFont('times', 'BU', 12);
        $nama = mb_strtoupper(trim((string) ($item['pengarang'] ?? '-')));
        $pdf->MultiCell($width, 6, $nama, 0, 'C', false, 2, $left, $y, true, 0, false, true, 0, 'T', false);
        $y = $pdf->GetY() + 1;

        // NPM
        $pdf->SetFont('times', 'B', 12);
        $pdf->SetXY($left, $y);
        $pdf->Cell($width, 6, 'NPM: '.trim((string) ($item['nim'] ?? '-')), 0, 1, 'C');

        // Identitas: prodi, fakultas, universitas, alamat, tahun (menempel di bagian bawah cover)
        $prodi = trim((string) ($item['prodi'] ?? ''));
        $fakultas = trim((string) ($item['fakultas'] ?? ''));
        $lulusan = trim((string) ($item['lulusan'] ?? ''));

        $bottomLines = [
            'PROGRAM STUDI '.mb_strtoupper($prodi !== '' && $prodi !== '-' ? $prodi : '-'),
            'FAKULTAS '.mb_strtoupper($fakultas !== '' && $fakultas !== '-' ? $fakultas : '-'),
            'UNIVERSITAS IBRAHIMY',
            'SUKOREJO - SITUBONDO',
            mb_strtoupper($lulusan !== '' ? $lulusan : '-'),
        ];

        $lineHeight = 6.5;
        $startY = $pageHeight - $bottomMargin - (count($bottomLines) * $lineHeight);

        $pdf->SetFont('times', 'B', 12);
        $pdf->SetXY($left, $startY);
        foreach ($bottomLines as $line) {
            $pdf->MultiCell($width, $lineHeight, $line, 0, 'C', false, 2, $left, $pdf->GetY(), true, 0, false, true, 0, 'T', false);
        }
    }

    /**
     * @param  array<string, mixed>  $item
     */
    private function drawSpine(TCPDF $pdf, array $item): void
    {
        $spineWidth = self::SPINE_WIDTH_MM;
        $pageHeight = self::PAGE_HEIGHT_MM;

        $pdf->AddPage('P', [$spineWidth, $pageHeight]);
        $this->paintBackground($pdf, $spineWidth, $pageHeight);

        $pdf->SetTextColor(...self::TEXT_RGB);
        $pdf->setCellHeightRatio(1.25);

        $centerX = $spineWidth / 2;
        $name = mb_strtoupper(trim((string) ($item['pengarang'] ?? '-')));
        $npm = trim((string) ($item['nim'] ?? '-'));
        $tahun = trim((string) ($item['lulusan'] ?? '-'));

        // Bagian atas: nama mahasiswa
        $nameFontSize = 12.0;
        $pdf->SetFont('times', 'B', $nameFontSize);
        $nameLength = $pdf->GetStringWidth($name);
        $maxNameLength = 102.0; // ruang dari 24mm sampai sebelum NPM di tengah

        while ($nameLength > $maxNameLength && $nameFontSize > 8.0) {
            $nameFontSize -= 0.5;
            $pdf->SetFont('times', 'B', $nameFontSize);
            $nameLength = $pdf->GetStringWidth($name);
        }

        $nameLength = min($nameLength, $maxNameLength);
        $this->drawVerticalText($pdf, $name, $centerX, 24.0 + ($nameLength / 2), $nameFontSize, 'B');

        // Bagian tengah: NPM
        $this->drawVerticalText($pdf, $npm, $centerX, ($pageHeight / 2), 12.0, 'B');

        // Bagian bawah: tahun lulusan
        $pdf->SetFont('times', 'B', 12);
        $tahunLength = $pdf->GetStringWidth($tahun);
        $this->drawVerticalText($pdf, $tahun, $centerX, 273.0 - ($tahunLength / 2), 12.0, 'B');
    }

    private function drawBackCover(TCPDF $pdf): void
    {
        $pdf->AddPage('P', [self::PAGE_WIDTH_MM, self::PAGE_HEIGHT_MM]);
        $this->paintBackground($pdf, self::PAGE_WIDTH_MM, self::PAGE_HEIGHT_MM);
        // Cover belakang sengaja dibiarkan kosong.
    }

    private function paintBackground(TCPDF $pdf, float $width, float $height): void
    {
        $pdf->SetFillColor(...self::BACKGROUND_RGB);
        $pdf->Rect(0, 0, $width, $height, 'F');
    }

    /**
     * Gambar teks vertikal (diputar 90 derajat searah jarum jam) yang berpusat di ($centerX, $centerY).
     */
    private function drawVerticalText(
        TCPDF $pdf,
        string $text,
        float $centerX,
        float $centerY,
        float $fontSize,
        string $style
    ): void {
        $pdf->SetFont('times', $style, $fontSize);

        $length = $pdf->GetStringWidth($text) + 2.0;
        $thickness = $fontSize * 0.352778 * 1.6;

        $pdf->StartTransform();
        $pdf->Rotate(-90, $centerX, $centerY);
        $pdf->setAbsXY($centerX - ($length / 2), $centerY - ($thickness / 2));
        $pdf->Cell($length, $thickness, $text, 0, 0, 'C', false, '', 0, false, 'T', 'M');
        $pdf->StopTransform();
    }
}
