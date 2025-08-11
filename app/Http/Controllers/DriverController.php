<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DriverController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $drivers=Driver::latest()->paginate(10);
        return view('admin.data_driver.index',compact('drivers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        return view('admin.data_driver.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image'         => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'name'          => 'required|string|max:255',
            'phone'         => 'required|max:15',
            'nomor_lisensi' => 'required|string|max:15',
        ]);
        $image = $request->file('image');
        $image->storeAs('public/drivers', $image->hashName());

        //create product
        Driver::create([
            'image'         => $image->hashName(),
            'name'          => $request->name,
            'phone'         => $request->phone,
            'nomor_lisensi' => $request->nomor_lisensi,
        ]);

        return redirect()->route('drivers.index')->with(['success' => 'Data Driver Berhasil Disimpan!']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $driver=Driver::findOrFail($id);
        return view('admin.data_driver.show',compact('driver'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $driver=Driver::findOrFail($id);
        return view('admin.data_driver.edit',compact('driver'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'image'         => 'image|mimes:jpeg,jpg,png|max:2048',
            'name'          => 'required|string|max:255',
            'phone'         => 'required|max:15',
            'nomor_lisensi' => 'required|string|max:15',
        ]);
        $driver = Driver::findOrFail($id);

        
        if ($request->hasFile('image')) {

         
            $image = $request->file('image');
            $image->storeAs('public/drivers', $image->hashName());

            //delete old image
            Storage::delete('public/drivers/'.$driver->image);

            $driver->update([
                'image'         => $image->hashName(),
                'name'          => $request->name,
                'phone'         => $request->phone,
                'nomor_lisensi' => $request->nomor_lisensi,
            ]);

        } else {

            $driver->update([
                'name'          => $request->name,
                'phone'         => $request->phone,
                'nomor_lisensi' => $request->nomor_lisensi,
            ]);
        }

        return redirect()->route('drivers.index')->with(['success' => 'Data Driver Berhasil Diubah!']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $driver = Driver::findOrFail($id);

       
        Storage::delete('public/drivers/'. $driver->image);

    
        $driver->delete();
        return redirect()->route('drivers.index')->with(['success' => 'Data Driver Berhasil Dihapus!']);
    }
    
}
