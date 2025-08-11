<?php

namespace App\Exports;

use App\Models\Pesanan;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class TransaksiExport implements FromView, WithColumnFormatting
{
    protected $tglawal, $tglakhir, $jenis;

    public function __construct($tglawal, $tglakhir)
    {
        $this->tglawal = $tglawal;
        $this->tglakhir = $tglakhir;
    }

    public function view(): View
    {
        $pesanans = Pesanan::with(['user', 'pelanggan', 'barang'])
        ->whereBetween('waktu_keberangkatan', [$this->tglawal, $this->tglakhir])->get();

    return view('admin.data_transaksi.export', [
        'pesanans' => $pesanans,
        'tglawal' => $this->tglawal,
        'tglakhir' => $this->tglakhir,
    ]);
    }

    public function columnFormats(): array
    {
        return [
            'J' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, 
        ];
    }
}
