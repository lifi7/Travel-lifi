<?php

namespace App\Http\Controllers;

use App\Models\faq;
use App\Models\Rute;
use App\Models\About;
use App\Models\memesan;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FrontController extends Controller
{
    public function index()
    {
        $abouts = About::first();
        $caras = memesan::all();
        $faqs = faq::all();
        $rutes = Rute::where('keberangkatan', 'Malang')->get();
        $groupedRutes = $rutes->groupBy(function ($item) {
     return $item->keberangkatan . '-' . $item->tujuan;
    });
        return view('landing_page', compact('abouts', 'caras', 'faqs','rutes','groupedRutes'));
    }
    // about
    public function indexAbout()
    {
        $abouts = About::latest()->paginate(10);
        return view('admin.tentang_kami.index', compact('abouts'));
    }
    // public function createAbout()
    // {
    //     return view('admin.tentang_kami.create');
    // }


    // public function storeAbout(Request $request)
    // {

    //     $request->validate([
    //         'image'         => 'required|image|mimes:jpeg,jpg,png|max:2048',
    //         'isi'         => 'required|string|min:10',
    //     ]);
    //     $image = $request->file('image');
    //     $image->storeAs('public/abouts/', $image->hashName());


    //     About::create([
    //         'image'         => $image->hashName(),
    //         'description'         => $request->isi,
    //     ]);

    //     return redirect()->route('abouts.index')->with(['success' => 'Data Tentang Kami Berhasil Disimpan!']);
    // }
    // public function showAbout(string $id)
    // {
    //     $about = About::findOrFail($id);
    //     return view('admin.tentang_kami.show', compact('about'));
    // }
    public function editAbout(string $id)
    {
        $about = About::findOrFail($id);
        return view('admin.tentang_kami.edit', compact('about'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateAbout(Request $request, string $id)
    {

        $request->validate([
            'image'         => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'isi'         => 'required|string|min:10',
        ]);
        $about = About::findOrFail($id);


        if ($request->hasFile('image')) {


            $image = $request->file('image');
            $image->storeAs('public/abouts/', $image->hashName());

            //delete old image
            Storage::delete('public/abouts/' . $about->image);

            $about->update([
                'image'         => $image->hashName(),
                'description'         => $request->isi,

            ]);
        } else {

            $about->update([
                'description'         => $request->isi,
            ]);
        }

        return redirect()->route('abouts.index')->with(['success' => 'Data Tentang Kami Berhasil Diubah!']);
    }

    /**
     * Remove the specified resource from storage.
     */
    // public function destroyAbout(string $id)
    // {
    //     $about = About::findOrFail($id);


    //     Storage::delete('public/abouts/' . $about->image);


    //     $about->delete();
    //     return redirect()->route('abouts.index')->with(['success' => 'Data Tentang Kami Berhasil Dihapus!']);
    // }
    // cara memesan
    public function indexOrder()
    {
        $caras = memesan::latest()->paginate(10);
        return view('admin.cara_pesan.index', compact('caras'));
    }
    // public function createOrder()
    // {
    //     return view('admin.cara_pesan.create');
    // }

    // public function storeOrder(Request $request)
    // {

    //     $request->validate([
    //         'icon'         => 'required|string|max:255',
    //         'judul'          => 'required|string|max:255',
    //         'isi'         => 'required|string|min:10',
    //     ]);


    //     memesan::create([
    //         'icon'         => $request->icon,
    //         'judul'          => $request->judul,
    //         'isi'         => $request->isi,
    //     ]);

    //     return redirect()->route('caras.index')->with(['success' => 'Data Cara Pesan Berhasil Disimpan!']);
    // }
    // public function showOrder(string $id)
    // {
    //     $cara = memesan::findOrFail($id);
    //     return view('admin.cara_pesan.show', compact('cara'));
    // }
    public function editOrder(string $id)
    {
        $cara = memesan::findOrFail($id);
        return view('admin.cara_pesan.edit', compact('cara'));
    }
    public function updateOrder(Request $request, string $id)
    {

        $request->validate([
            'icon'         => 'required|string|max:255',
            'judul'          => 'required|string|max:255',
            'isi'         => 'required|string|min:10',
        ]);
        $memesan = memesan::findOrFail($id);

        $memesan->update([
            'icon'         => $request->icon,
            'judul'          => $request->judul,
            'isi'         => $request->isi,
        ]);


        return redirect()->route('caras.index')->with(['success' => 'Data Cara Pesan Berhasil Diubah!']);
    }


    // public function destroyOrder(string $id)
    // {
    //     $cara = memesan::findOrFail($id);


    //     $cara->delete();
    //     return redirect()->route('caras.index')->with(['success' => 'Data Cara Pesan Berhasil Dihapus!']);
    // }
    // FAQ
    public function indexFAQ()
    {
        $faqs = faq::latest()->paginate(10);
        return view('admin.FAQ.index', compact('faqs'));
    }
    public function createFAQ()
    {
        return view('admin.FAQ.create');
    }

    public function storeFAQ(Request $request)
    {

        $request->validate([
            'pertanyaan'         => 'required|string|max:255',
            'jawaban'          => 'required|string|max:255',
        ]);


        faq::create([
            'pertanyaan'         => $request->pertanyaan,
            'jawaban'          => $request->jawaban,
        ]);

        return redirect()->route('faqs.index')->with(['success' => 'Data FAQ Berhasil Disimpan!']);
    }
    public function showFAQ(string $id)
    {
        $faq = faq::findOrFail($id);
        return view('admin.FAQ.show', compact('faq'));
    }
    public function editFAQ(string $id)
    {
        $faq = faq::findOrFail($id);
        return view('admin.FAQ.edit', compact('faq'));
    }
    public function updateFAQ(Request $request, string $id)
    {

        $request->validate([
            'pertanyaan'         => 'required|string|max:255',
            'jawaban'          => 'required|string|max:255',
        ]);
        $faq = faq::findOrFail($id);

        $faq->update([
            'pertanyaan'         => $request->pertanyaan,
            'jawaban'          => $request->jawaban,
        ]);

        return redirect()->route('faqs.index')->with(['success' => 'Data FAQ Berhasil Diubah!']);
    }


    public function destroyFAQ(string $id)
    {
        $faq = faq::findOrFail($id);


        $faq->delete();
        return redirect()->route('faqs.index')->with(['success' => 'Data Cara Pesan Berhasil Dihapus!']);
    }

    public function showInvoice(string $id)
    {
       $pesanan= Pesanan::with(['user', 'driver', 'armada', 'rute', 'paket', 'barang', 'pelanggan'])
       ->find($id);

       return view('user.e_ticket', compact('pesanan'));
    }
    public function indexRiwayat(){
        $userId = Auth::id();
        $pesanans = Pesanan::with(['user', 'driver', 'armada', 'rute', 'paket', 'barang', 'pelanggan'])
        ->where('user_id', $userId)
        ->orderBy('book_date', 'desc')
        ->paginate(10);
        return view('user.riwayatpemesanan', compact('pesanans'));
    }
    public function destroyPesanan( $id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->delete();
    
        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}
