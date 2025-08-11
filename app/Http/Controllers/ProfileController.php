<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = User::with('pesanan')->where('id', Auth::id())->first();
        return view('user.profil', compact('profile'));
    }
    public function update(Request $request)
    {
        try {
            $request->validate([
                'name'  => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . Auth::id(),
                'address' => 'required|string|max:255',
                'phone' => 'required|max:15',
                'img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->validator)
                ->with('error', 'Gagal memperbarui profil. Periksa kembali data yang dimasukkan.')
                ->withInput()
                ->with('showModal', 'editProfileModal');
        }
    
        try {
            $user = User::findOrFail(Auth::id());
    
            if ($request->hasFile('img')) {
                // Hapus gambar lama jika ada
                if ($user->img) {
                    Storage::disk('public')->delete($user->img);
                }
    
                // Simpan gambar baru
                $imagePath = $request->file('img')->store('profile_images', 'public');
                $user->img = $imagePath;
            }
    
            // Update data pengguna (jika ada gambar baru, otomatis sudah diupdate di atas)
            $user->update([
                'name'  => $request->name,
                'email' => $request->email,
                'address'=> $request->address,
                'phone' => $request->phone,
            ]);
    
            return back()->with('success', 'Profil berhasil diperbarui');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat memperbarui profil. Coba lagi.');
        }
    }
    
    public function indexProfile()
    {
        $profile = Auth::user();
        return view('admin.profile.index', compact('profile'));
    }
    public function changePassword(Request $request)
    {
        try {
        
            $request->validate([
                'current_password' => 'required',
                'new_password'     => 'required|min:8|confirmed',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->validator)->with('showModal', 'changePasswordModal');
        }
    
        $user = User::findOrFail(Auth::id());
    
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()
                ->withErrors(['current_password' => 'Kata sandi saat ini salah'])
                ->withInput()
                ->with('showModal', 'changePasswordModal'); 
        }
    
        // Jika lolos semua, update password
        $user->update([
            'password' => Hash::make($request->new_password),
        ]);
    
        return back()->with('success', 'Kata sandi berhasil diperbarui');
    }
}
