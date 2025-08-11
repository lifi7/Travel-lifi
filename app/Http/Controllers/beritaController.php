<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class beritaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $beritas = Berita::latest()->paginate(10);

        if (Auth::check() && Auth::user()->role === 'admin') {
            return view('admin.berita.index', compact('beritas'));
        } else {
            return view('user.berita', compact('beritas'));
        }
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.berita.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       
        $request->validate([
            'image'         => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'judul'          => 'required|string|max:255',
            'isi'         => 'required|string|min:10',
        ]);
        $image = $request->file('image');
        $image->storeAs('public/beritas/', $image->hashName());

        //create berita
        Berita::create([
            'image'         => $image->hashName(),
            'judul'          => $request->judul,
            'isi'         => $request->isi,
        ]);

        return redirect()->route('beritas.index')->with(['success' => 'Data Berita Berhasil Disimpan!']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $berita=Berita::findOrFail($id);
        return view('admin.berita.show',compact('berita'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $berita=Berita::findOrFail($id);
        return view('admin.berita.edit',compact('berita'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        {
            $request->validate([
                'image'         => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
                'judul'          => 'required|string|max:255',
                'isi'         => 'required|string|min:10',
            ]);
            $berita = Berita::findOrFail($id);
    
            
            if ($request->hasFile('image')) {
    
             
                $image = $request->file('image');
                $image->storeAs('public/beritas/', $image->hashName());
    
                //delete old image
                Storage::delete('public/beritas/'.$berita->image);
    
                $berita->update([
                    'image'         => $image->hashName(),
                    'judul'          => $request->judul,
                    'isi'         => $request->isi,
                ]);
    
            } else {
    
                $berita->update([
                   'judul'          => $request->judul,
                    'isi'         => $request->isi,
                ]);
            }
    
            return redirect()->route('beritas.index')->with(['success' => 'Data Berita Berhasil Diubah!']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $berita = Berita::findOrFail($id);

       
        Storage::delete('public/beritas/'. $berita->image);


        $berita->delete();
        return redirect()->route('beritas.index')->with(['success' => 'Data Berita Berhasil Dihapus!']);
    }
}
