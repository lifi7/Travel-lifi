<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
     
            // Ambil jumlah total pesanan
            $totalPesanan = Pesanan::count();
    
            // Ambil jumlah pesanan per kota tujuan
            $dataKota = Pesanan::select('tujuan', DB::raw('count(*) as total'))
                ->groupBy('tujuan')
                ->get();
    
            // Hitung persentase
            $hasil = $dataKota->map(function ($item) use ($totalPesanan) {
                return [
                    'tujuan' => $item->tujuan,
                    'persen' => round(($item->total / $totalPesanan) * 100)
                ];
            });

            $bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

            // Travel per bulan
            $travelPerBulan = Pesanan::select(
                    DB::raw("MONTH(book_date) as bulan"),
                    DB::raw("SUM(total_harga) as total")
                )
                ->where('pesanan_id', 'like', 'TRVL%')
                ->where('payment_status', 'paid')
                ->groupBy(DB::raw("MONTH(book_date)"))
                ->pluck('total', 'bulan');
    
            // Paket per bulan
            $paketPerBulan = Pesanan::select(
                    DB::raw("MONTH(book_date) as bulan"),
                    DB::raw("SUM(total_harga) as total")
                )
                ->where('pesanan_id', 'like', 'PKT%')
                ->where('payment_status', 'paid')
                ->groupBy(DB::raw("MONTH(book_date)"))
                ->pluck('total', 'bulan');
    
            // Format array 12 bulan (Jan - Dec)
            $travelChartData = [];
            $paketChartData = [];
    
            for ($i = 1; $i <= 12; $i++) {
                $travelChartData[] = $travelPerBulan[$i] ?? 0;
                $paketChartData[] = $paketPerBulan[$i] ?? 0;
            }
    
        return view('admin.dashboard', compact(
            'hasil',
            'bulanLabels',
            'travelChartData',
            'paketChartData'
        ));
        }

}

