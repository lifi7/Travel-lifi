<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Rute;
use Dotenv\Util\Str;
use Illuminate\Http\Request;

class RuteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rutes=Rute::latest()->paginate(10);

        return view('admin.data_rute.index',compact('rutes'));
    }

    public function indexPaket(){
        $pakets=Paket::latest()->paginate(10);

        return view('admin.data_paket.index',compact('pakets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.data_rute.create');
    }

    public function createPaket(){
        
        return view('admin.data_paket.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      
        $request->validate([
            'keberangkatan'  => 'required|string|max:255',
            'tujuan'  => 'required|string|max:255',
            'waktu' => 'required|date_format:H:i',
            'deskripsi'=>'required|min:10', 
            'harga' => 'required|numeric',
        ]);
    
        Rute::create([
            'keberangkatan'  => $request->keberangkatan,
            'tujuan'  => $request->tujuan,
            'waktu' => $request->waktu,
            'deskripsi'=>$request->deskripsi,
            'harga' => $request->harga,
        ]);
    
        return redirect()->route('rutes.index')->with('success', 'Data Rute Berhasil Disimpan!');
    }
    public function storePaket(Request $request)
    {
      
        $request->validate([
            'keberangkatan'  => 'required|string|max:255',
            'tujuan'  => 'required|string|max:255',
            'waktu' => 'required|date_format:H:i', 
            'harga' => 'required|numeric',
        ]);
    
        Paket::create([
            'keberangkatan'  => $request->keberangkatan,
            'tujuan'  => $request->tujuan,
            'waktu' => $request->waktu,
            'harga' => $request->harga,
        ]);
    
        return redirect()->route('pakets.index')->with('success', 'Data Rute Berhasil Disimpan!');
    }
    

    /**
     * Display the specified resource.
     */
    public function show(String $id)
    {
        $rute=Rute::findOrFail($id);
        return view('admin.data_rute.show',compact('rute'));
    }
    public function showPaket(String $id)
    {
        $paket=Paket::findOrFail($id);
        return view('admin.data_paket.show',compact('paket'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(String $id)
    {
        $rute=Rute::findOrFail($id);
        return view('admin.data_rute.edit',compact('rute'));
    }
    public function editPaket(String $id)
    {
        $paket=Paket::findOrFail($id);
        return view('admin.data_paket.edit',compact('paket'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, String $id)
    {
        $request->validate([
            'keberangkatan'  => 'required|string|max:255',
            'tujuan'  => 'required|string|max:255',
            'waktu' => 'required|date_format:H:i', 
            'deskripsi'=>'required|min:10',
            'harga' => 'required|numeric',
        ]);

        $rute=Rute::findOrFail($id);
        $rute->update([
            'keberangkatan'  => $request->keberangkatan,
            'tujuan'  => $request->tujuan,
            'waktu' => $request->waktu,
            'deskripsi'=>$request->deskripsi,
            'harga' => $request->harga,
        ]);

        return redirect()->route('rutes.index')->with([
            'success' => 'Data Rute Berhasil Diubah!'
        ]);
    }
    public function updatePaket(Request $request, String $id)
    {
        $request->validate([
            'keberangkatan'  => 'required|string|max:255',
            'tujuan'  => 'required|string|max:255',
            'waktu' => 'required|date_format:H:i', 
            'harga' => 'required|numeric',
        ]);

        $paket=Paket::findOrFail($id);
        $paket->update([
            'keberangkatan'  => $request->keberangkatan,
            'tujuan'  => $request->tujuan,
            'waktu' => $request->waktu,
            'harga' => $request->harga,
        ]);

        return redirect()->route('pakets.index')->with([
            'success' => 'Data Rute Berhasil Diubah!'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(String $id)
    {
        $rute=Rute::findOrFail($id);
        $rute->delete();
        return redirect()->route('rutes.index')->with(['success' => 'Data Rute Berhasil Dihapus!']);
    }
    public function destroyPaket(String $id)
    {
        $paket=Paket::findOrFail($id);
        $paket->delete();
        return redirect()->route('pakets.index')->with(['success' => 'Data Rute Berhasil Dihapus!']);
    }
}
