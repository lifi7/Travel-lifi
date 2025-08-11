<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use Carbon\Carbon;
use Midtrans\Snap;
use App\Models\Rute;
use App\Models\Paket;
use App\Models\Barang;
use App\Models\Pesanan;
use App\Models\Pelanggan;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rutes = Rute::all();

        return view('user.form_travel', compact('rutes'));
    }

    public function indexBarang()
    {
        $pakets = Paket::all();

        return view('user.form_barang', compact('pakets'));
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
        // Validasi input
        $request->validate([
            'keberangkatan' => 'required|string',
            'tujuan' => 'required|string',
            'tanggal_keberangkatan' => 'required|date',
            'waktu' => 'required',
            'name' => 'required|array',
            'phone' => 'required|array',
            'alamat_keberangkatan' => 'required|array',
            'alamat_tujuan' => 'required|array',
            'catatan' => 'nullable|array',
        ]);

        // Ambil data rute yang cocok
        $rute = Rute::where('keberangkatan', $request->keberangkatan)
            ->where('tujuan', $request->tujuan)
            ->where('waktu', 'like', $request->waktu . '%')
            ->firstOrFail();

        // Generate ID pesanan unik
        $pesananId = 'TRVL-' . time();

        // Gabungkan tanggal + waktu
        $waktuKeberangkatan = Carbon::parse($request->tanggal_keberangkatan . ' ' . $request->waktu . ':00');

        // Hitung total harga
        $totalHarga = $rute->harga * count($request->name);

        // Simpan ke tabel pesanans
        $pesanan = Pesanan::create([
            'pesanan_id' => $pesananId,
            'user_id' => Auth::id(),
            'rute_id' => $rute->id,
            'armada_id' => $rute->armada_id,
            'driver_id' => $rute->driver_id,
            'paket_id' => $rute->paket_id,
            'keberangkatan' => $request->keberangkatan,
            'tujuan' => $request->tujuan,
            'waktu_keberangkatan' => $waktuKeberangkatan,
            'total_harga' => $totalHarga,
            'status' => 'pending',
            'payment_status' => 'pending',
            'book_date' => now(),
        ]);

        // Simpan data semua penumpang
        foreach ($request->name as $index => $nama) {
            Pelanggan::create([
                'pesanan_id' => $pesanan->pesanan_id,
                'name' => $nama,
                'phone' => $request->phone[$index],
                'alamat_keberangkatan' => $request->alamat_keberangkatan[$index],
                'alamat_tujuan' => $request->alamat_tujuan[$index],
                'catatan' => $request->catatan[$index] ?? null,
            ]);
        }

        \Midtrans\Config::$serverKey = config('midtrans.serverKey');
        \Midtrans\Config::$isProduction = config('midtrans.isProduction');
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        // Generate Snap Token
        $params = [
            'transaction_details' => [
                'order_id' => $pesanan->pesanan_id,
                'gross_amount' => $pesanan->total_harga,
            ],
            'customer_details' => [
                'first_name' => Auth::user()->name,
                'last_name' => '',
                'email' => Auth::user()->email,
                'phone' => Auth::user()->phone,
            ],
        ];

        $snapToken = Snap::getSnapToken($params);
        $pesanan->update(['snap_token' => $snapToken]);

        // Ambil ulang relasi pelanggan untuk ditampilkan di view
        $pesanan->load(['pelanggan', 'barang']);

        return view('user.detail_pesanan', [
            'pesanan' => $pesanan,
            'snapToken' => $snapToken,
        ]);
    }
    public function storeBarang(Request $request)
    { {

            // Validasi input
            $request->validate([
                'keberangkatan' => 'required|string',
                'tujuan' => 'required|string',
                'tanggal_pengiriman' => 'required|date',
                'waktu' => 'required',
                'nama_pengirim' => 'required|string',
                'alamat_pengirim' => 'required|string',
                'no_pengirim' => 'required',
                'nama_penerima' => 'required',
                'alamat_penerima' => 'required',
                'no_penerima' => 'required',
                'ukuran_paket' => 'required',
            ]);

            // Ambil data rute yang cocok
            $paket = Paket::where('keberangkatan', $request->keberangkatan)
                ->where('tujuan', $request->tujuan)
                ->where('waktu', 'like', $request->waktu . '%')
                ->firstOrFail();

            // Generate ID pesanan unik
            $pesananId = 'PKT-' . time();

            // Gabungkan tanggal + waktu untuk `waktu_keberangkatan`
            $waktuPengiriman = Carbon::parse($request->tanggal_pengiriman . ' ' . $request->waktu . ':00');


            // Simpan ke tabel pesanans
            $pesanan = Pesanan::create([
                'pesanan_id' => $pesananId,
                'user_id' => Auth::id(),
                'rute_id' => $paket->rute_id,
                'armada_id' => $paket->armada_id,
                'driver_id' => $paket->driver_id,
                'paket_id' => $paket->id,
                'keberangkatan' => $request->keberangkatan,
                'tujuan' => $request->tujuan,
                'waktu_keberangkatan' => $waktuPengiriman,
                'total_harga' => $paket->harga,
                'status' => 'pending',
                'payment_status' => 'pending',
                'book_date' => now(),
            ]);

            // Simpan data barang ke tabel barang
            Barang::create([
                'pesanan_id' => $pesanan->pesanan_id,
                'nama_pengirim' => $request->nama_pengirim,
                'alamat_pengirim' => $request->alamat_pengirim,
                'no_pengirim' => $request->no_pengirim,
                'nama_penerima' => $request->nama_penerima,
                'alamat_penerima' => $request->alamat_penerima,
                'no_penerima' => $request->no_penerima,
                'ukuran_paket' => $request->ukuran_paket,
            ]);

            \Midtrans\Config::$serverKey = config('midtrans.serverKey');
            \Midtrans\Config::$isProduction = config('midtrans.isProduction');
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;

            // Generate Snap Token
            $params = [
                'transaction_details' => [
                    'order_id' => $pesanan->pesanan_id,
                    'gross_amount' => $paket->harga,
                ],
                'customer_details' => [
                    'first_name' => Auth::user()->name,
                    'last_name' => '',
                    'email' => Auth::user()->email,
                    'phone' => Auth::user()->phone,
                ],
            ];

            $snapToken = Snap::getSnapToken($params);
            $pesanan->update(['snap_token' => $snapToken]);

            // Ambil ulang relasi pelanggan untuk ditampilkan di view
            $pesanan->load(['pelanggan', 'barang']);

            return view('user.detail_pesanan', [
                'pesanan' => $pesanan,
                'snapToken' => $snapToken,
            ]);


            return redirect()->route('pesanan.show', $pesanan->pesanan_id)->with('success', 'Pesanan berhasil dibuat.');
        }
    }
    public function midtransCallback(Request $request)
    {
        try {
            Log::info('Midtrans Callback Received:', $request->all());

            // Ambil server key dari .env atau config
            $serverKey = config('midtrans.server_key') ?? env('MIDTRANS_SERVER_KEY');

            // Buat hash signature untuk verifikasi
            $hashed = hash('sha512', $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

            // Verifikasi signature key
            if ($hashed !== $request->signature_key) {
                Log::warning('Invalid Signature Key');
                return response()->json(['message' => 'Invalid signature key'], 403);
            }

            // Cari order di database
            $pesanan = Pesanan::where('pesanan_id', $request->order_id)->first();
            if (!$pesanan) {
                Log::error('Order Not Found: ' . $request->order_id);
                return response()->json(['message' => 'Order not found'], 404);
            }

            // Ambil metode pembayaran
            $paymentType = $request->payment_type;
            $bank = $request->va_numbers[0]['bank'] ?? null; // Bank jika bank_transfer
            $vaNumber = $request->va_numbers[0]['va_number'] ?? null;
            $store = $request->store ?? null; // Untuk convenience store
            $wallet = $request->payment_type ?? null; // Untuk e-wallet

            // Tentukan metode pembayaran yang akan disimpan
            $paymentMethod = $paymentType;
            if ($paymentType === 'bank_transfer' && $bank) {
                $paymentMethod = strtoupper($bank) . ' VA'; // Misalnya "BCA VA"
            } elseif ($paymentType === 'cstore' && $store) {
                $paymentMethod = strtoupper($store); // Misalnya "INDOMARET"
            } elseif ($paymentType === 'gopay') {
                $paymentMethod = 'GoPay';
            } elseif ($paymentType === 'shopeepay') {
                $paymentMethod = 'ShopeePay';
            }

            // Update status pembayaran di database
            switch ($request->transaction_status) {
                case 'capture':
                case 'settlement':
                    $pesanan->update([
                        'status' => 'processing',
                        'payment_status' => 'paid',
                        'payment_method' => $paymentMethod
                    ]);
                    break;
                case 'pending':
                    $pesanan->update([
                        'payment_status' => 'pending',
                        'payment_method' => $paymentMethod
                    ]);
                    break;
                case 'deny':
                case 'expire':
                case 'cancel':
                    $pesanan->update([
                        'payment_status' => 'failed',
                        'payment_method' => $paymentMethod
                    ]);
                    break;
            }

            return response()->json([
                'message' => 'Notification processed',
                'payment_type' => $paymentType,
                'payment_method_saved' => $paymentMethod
            ], 200);
        } catch (\Exception $e) {
            Log::error('Midtrans Callback Error: ' . $e->getMessage());
            return response()->json(['message' => 'Internal Server Error'], 500);
        }
    }

    public function paymentSuccess()
    {
        return redirect()->route('pesanan.index')->with('success', 'Pembayaran berhasil!');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pesanan = Pesanan::with(['pelanggan', 'barang']) // pastikan relasi `pelanggan` dan `barang` didefinisikan di model
            ->where('pesanan_id', $id)
            ->firstOrFail();

        return view('user.detail_pesanan', [
            'pesanan' => $pesanan,
            'snapToken' => $pesanan->snap_token, // gunakan token yang sudah tersimpan saat store()
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
      
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
