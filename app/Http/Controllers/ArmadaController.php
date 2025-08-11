<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArmadaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $armadas=Armada::latest()->paginate(10);
        return view('admin.data_armada.index',compact('armadas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.data_armada.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image.*'         => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'nama_armada'   => 'required|string|max:255',
            'jenis_tahun'   => 'required|string|max:255',
            'plat_nomor'    => 'required|string|max:20',
            'jumlah_kursi'  => 'required|integer|min:1',
            'status'        => 'required|in:Tersedia,Dalam Perjalanan,Dalam Perbaikan',
        ]);
    
        $image = $request->file('image');
        $image->storeAs('public/armadas', $image->hashName());
    
        Armada::create([
            'image'         => $image->hashName(),
            'nama_armada'   => $request->nama_armada,
            'jenis_tahun'   => $request->jenis_tahun,
            'plat_nomor'    => $request->plat_nomor,
            'jumlah_kursi'  => $request->jumlah_kursi,
            'status'        => $request->status,
        ]);
    
        return redirect()->route('armadas.index')->with(['success' => 'Data Armada Berhasil Disimpan!']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $armada=Armada::findOrFail($id);
        return view('admin.data_armada.show',compact('armada'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $armada=Armada::findOrFail($id);
        return view('admin.data_armada.edit',compact('armada'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'image'         => 'image|mimes:jpeg,jpg,png|max:2048',
            'nama_armada'   => 'required|string|max:255',
            'jenis_tahun'   => 'required|string|max:255',
            'plat_nomor'    => 'required|string|max:20',
            'jumlah_kursi'  => 'required|integer|min:1',
            'status'        => 'required|in:Tersedia,Dalam Perjalanan,Dalam Perbaikan',
        ]);
    
        $armada = Armada::findOrFail($id);
    
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $image->storeAs('public/armadas', $image->hashName());
    
            // Hapus gambar lama
            Storage::delete('public/armadas/' . $armada->image);
    
            $armada->update([
                'image'         => $image->hashName(),
                'nama_armada'   => $request->nama_armada,
                'jenis_tahun'   => $request->jenis_tahun,
                'plat_nomor'    => $request->plat_nomor,
                'jumlah_kursi'  => $request->jumlah_kursi,
                'status'        => $request->status,
            ]);
        } else {
            $armada->update([
                'nama_armada'   => $request->nama_armada,
                'jenis_tahun'   => $request->jenis_tahun,
                'plat_nomor'    => $request->plat_nomor,
                'jumlah_kursi'  => $request->jumlah_kursi,
                'status'        => $request->status,
            ]);
        }
    
        return redirect()->route('armadas.index')->with(['success' => 'Data Armada Berhasil Diubah!']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $armada = Armada::findOrFail($id);

       
        Storage::delete('public/armadas/'. $armada->image);

    
        $armada->delete();
        return redirect()->route('armadas.index')->with(['success' => 'Data Armada Berhasil Dihapus!']);
    }
}
