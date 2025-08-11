<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\Driver;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use App\Exports\TransaksiExport;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class transaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $pesanans = Pesanan::with(['user', 'driver', 'armada', 'rute', 'paket', 'barang', 'pelanggan'])
            ->orderBy('book_date', 'desc')
            ->paginate(10);
            if ($request->has('search')) {
                $search = $request->search;
            
                $pesanans = Pesanan::with(['barang', 'pelanggan', 'user'])
                    ->where('pesanan_id', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($query) use ($search) {
                        $query->where('name', 'like', '%' . $search . '%');
                    })
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);
            } else {
                $pesanans = Pesanan::with(['barang', 'pelanggan', 'user'])
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);
            }
            
    $newOrderCount = Pesanan::where('status', 'processing')->count();
        return view('admin.data_transaksi.index', compact('pesanans', 'newOrderCount', 'request'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $pesanan_id)
    {
        $pesanan = Pesanan::with(['user', 'driver', 'armada', 'rute', 'paket', 'barang', 'pelanggan'])
            ->find($pesanan_id);

        return view('admin.data_transaksi.show', compact('pesanan'));
    }
    public function showInvoice(string $id)
    {
        $pesanan = Pesanan::with(['user', 'driver', 'armada', 'rute', 'paket', 'barang', 'pelanggan'])
            ->find($id);

        return view('admin.data_transaksi.invoice', compact('pesanan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $pesanan = Pesanan::findOrFail($id);

        // Ambil daftar nilai ENUM dari kolom `status` pada tabel `pesanans`
        $enumValues = DB::select("SHOW COLUMNS FROM pesanans WHERE Field = 'status'");

        // Parsing ENUM dari string seperti "enum('pending','processing','shipped','completed','cancelled')"
        preg_match("/^enum\(\'(.*)\'\)$/", $enumValues[0]->Type, $matches);
        $statuses = explode("','", $matches[1]);
        $armadas = Armada::where('status', 'tersedia')->get();
        $drivers = Driver::all();

        return view('admin.data_transaksi.edit', compact('pesanan', 'statuses', 'armadas', 'drivers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'armada_id' => 'nullable|exists:armadas,id',
            'driver_id' => 'nullable|exists:drivers,id',
            'status'    => 'required|in:pending,processing,shipped,completed,cancelled',
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update([
            'armada_id' => $request->armada_id,
            'driver_id' => $request->driver_id,
            'status'    => $request->status,
        ]);

        return redirect()->route('transaksis.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->delete();

        return redirect()->route('transaksis.index')->with('success', 'Data berhasil dihapus');
    }
    public function exportTransaksi($tglawal, $tglakhir)
    {
     
        $filename=now()->format('d-m-Y_H.i.s');
        $pesanans = Pesanan::with(['user', 'pelanggan', 'barang'])
        ->whereBetween('waktu_keberangkatan', [$tglawal,$tglakhir])->get();
    
        return Excel::download(
            new TransaksiExport($tglawal, $tglakhir),
            'transaksi-' . $filename . '.xlsx'
        );
    }
    
}
