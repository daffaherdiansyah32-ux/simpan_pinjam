<?php

namespace App\Http\Controllers;

use App\Models\Pinjaman;
use App\Models\Simpanan;
use FPDF;

class LaporanController extends Controller
{
    private function buatPDF($judul, $headers, $rows, $filename)
    {
        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();

        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, $judul, 0, 1, 'C');

        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(0, 8, 'Tanggal Cetak: '.date('d-m-Y'), 0, 1);
        $pdf->Ln(5);

        $widths = $headers[1];

        $pdf->SetFont('Arial', 'B', 10);
        foreach ($headers[0] as $i => $header) {
            $pdf->Cell($widths[$i], 9, $this->pdfText($header), 1, 0, 'C');
        }
        $pdf->Ln();

        $pdf->SetFont('Arial', '', 9);

        foreach ($rows as $row) {
            foreach ($row as $i => $value) {
                $pdf->Cell($widths[$i], 8, $this->pdfText(substr((string) $value, 0, 35)), 1);
            }
            $pdf->Ln();
        }

        $pdf->Ln(5);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 8, 'Jumlah Data: '.count($rows), 0, 1);

        return response($pdf->Output('S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
        ]);
    }

    private function pdfText(string $text): string
    {
        return iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $text);
    }

    public function anggota()
    {
        $data = auth()->user()->anggotas()->get();

        $rows = $data->map(fn ($a) => [
            $a->nomor_anggota,
            $a->nama,
            $a->alamat,
            $a->telepon,
        ])->toArray();

        return $this->buatPDF(
            'LAPORAN DATA ANGGOTA',
            [
                ['Nomor Anggota', 'Nama', 'Alamat', 'Telepon'],
                [45, 60, 110, 55],
            ],
            $rows,
            'laporan-anggota.pdf'
        );
    }

    public function simpanan()
    {
        $data = Simpanan::with('anggota')
            ->whereHas('anggota', fn ($query) => $query->where('user_id', auth()->id()))
            ->get();

        $rows = $data->map(fn ($s) => [
            $s->anggota->nama,
            $s->tanggal,
            'Rp '.number_format($s->jumlah, 0, ',', '.'),
            $s->keterangan ?? '-',
        ])->toArray();

        return $this->buatPDF(
            'LAPORAN DATA SIMPANAN',
            [
                ['Nama Anggota', 'Tanggal', 'Jumlah', 'Keterangan'],
                [65, 40, 55, 110],
            ],
            $rows,
            'laporan-simpanan.pdf'
        );
    }

    public function pinjaman()
    {
        $data = Pinjaman::with('anggota')
            ->whereHas('anggota', fn ($query) => $query->where('user_id', auth()->id()))
            ->get();

        $rows = $data->map(fn ($p) => [
            $p->anggota->nama,
            $p->tanggal,
            'Rp '.number_format($p->jumlah, 0, ',', '.'),
            $p->status,
        ])->toArray();

        return $this->buatPDF(
            'LAPORAN DATA PINJAMAN',
            [
                ['Nama Anggota', 'Tanggal', 'Jumlah', 'Status'],
                [65, 40, 85, 80],
            ],
            $rows,
            'laporan-pinjaman.pdf'
        );
    }
}
