<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.sign-in');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
    
        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
    
            $user = Auth::user();
    
          
            if ($user->role === 'user' && !$user->is_verified) {
                Auth::logout();
                return back()->with('Gagal', 'Akun Anda belum diverifikasi melalui email.');
            }
    
            // Redirect sesuai role
            return $user->role === 'admin'
                ? redirect('/admin/dashboard')
                : redirect()->route('home');
        }
    
        return back()->withErrors([
            'email' => 'Email atau password salah',
        ])->withInput();
    }
    
    
  
    public function signup(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'confirm_password' => 'required|same:password',
        ]);

        $otp = rand(100000, 999999);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'otp' => $otp,
            'is_verified' => false,
        ]);

        // Kirim OTP via email
        Mail::send([], [], function ($message) use ($request, $otp) {
            $html = "
            <html>
            <body style='font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 30px;'>
                <div style='max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);'>
                    <h2 style='color: #333;'>Verifikasi Email Anda</h2>
                    <p style='font-size: 16px; color: #555;'>
                        Halo <strong>{$request->name}</strong>,<br><br>
                        Berikut adalah <strong>Kode OTP</strong> untuk memverifikasi email Anda:
                    </p>
                    <div style='text-align: center; margin: 30px 0;'>
                        <span style='font-size: 32px; font-weight: bold; letter-spacing: 5px; color: #2c3e50; background: #eaf1fb; padding: 10px 20px; border-radius: 8px; display: inline-block;'>
                            $otp
                        </span>
                    </div>
                    <p style='font-size: 14px; color: #888;'>
                        Jangan berikan kode ini kepada siapa pun. Kode OTP ini hanya berlaku selama 10 menit.
                    </p>
                    <p style='font-size: 14px; color: #888;'>
                        Salam,<br><strong>Travel Banyu Bancar</strong>
                    </p>
                </div>
            </body>
            </html>
            ";
            $message->to($request->email)
                    ->subject('Kode OTP Verifikasi Email Anda')
                    ->html($html);
        });

        return redirect()->route('verify.otp', ['email' => $request->email])->with('success', 'Kode OTP telah dikirimkan melalui email.');
    }

    public function showOtpForm(Request $request)
    {
        $email = $request->query('email');
        return view('auth.verify-otp', ['email' => $email]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
        ]);

        $user = User::where('email', $request->email)
                    ->where('otp', $request->otp)
                    ->first();

        if (!$user) {
            return back()->withErrors(['otp' => 'OTP salah atau tidak ditemukan.']);
        }

        // Update status verifikasi
        $user->update([
            'otp' => null,
            'is_verified' => true,
        ]);

        return redirect()->route('login')->with('success', 'Akun berhasil diverifikasi dan login!');
    }


    public function showSignUpForm()
    {
        return view('auth.sign-up');
    }

    // Menangani proses sign-up
  
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        // Generate OTP
        $otp = mt_rand(100000, 999999);

        // Find the user by email
        $user = User::where('email', $request->email)->first();

        // Store the OTP in the database
        $user->update([
            'otp' => $otp,
            'otp_expired_at' => now()->addMinutes(10), 
        ]);

        Mail::send([], [], function ($message) use ($request, $otp) {
            $html = "
            <html>
            <body style='font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 30px;'>
                <div style='max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);'>
                    <h2 style='color: #333;'>Reset Password</h2>
                    <p style='font-size: 16px; color: #555;'>
                        Halo <strong>{$request->name}</strong>,<br><br>
                        Berikut adalah <strong>Kode OTP</strong> untuk reset password akun Anda:
                    </p>
                    <div style='text-align: center; margin: 30px 0;'>
                        <span style='font-size: 32px; font-weight: bold; letter-spacing: 5px; color: #2c3e50; background: #eaf1fb; padding: 10px 20px; border-radius: 8px; display: inline-block;'>
                            $otp
                        </span>
                    </div>
                    <p style='font-size: 14px; color: #888;'>
                        Jangan berikan kode ini kepada siapa pun. Kode OTP ini hanya berlaku selama 10 menit.
                    </p>
                    <p style='font-size: 14px; color: #888;'>
                        Jika Anda tidak merasa melakukan permintaan reset password, abaikan email ini atau hubungi admin.
                    </p>
                    <p style='font-size: 14px; color: #888;'>
                        Salam,<br><strong>Travel Banyu Bancar</strong>
                    </p>
                </div>
            </body>
            </html>
            ";
            $message->to($request->email)
                    ->subject('Kode OTP Reset Password')
                    ->html($html);
        });
        // Arahkan ke form verifikasi OTP
        return redirect()->route('password.reset')->with('email', $request->email);
    }

    public function showResetForm(Request $request)
    {
        $email = session('email');
        if (!$email) return redirect()->route('password.request');

        return view('auth.reset-password', compact('email'));
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
            'password' => 'required|min:8|confirmed',
        ]);

        // Cek apakah OTP masih valid
        $user = User::where('email', $request->email)
                    ->where('otp', $request->otp)
                    ->where('otp_expired_at', '>', now())
                    ->first();

        if (!$user) {
            return back()->withErrors(['otp' => 'OTP salah atau sudah kedaluwarsa.']);
        }

        // Reset password dan hapus OTP
        $user->update([
            'password' => Hash::make($request->password),
            'otp' => null,
            'otp_expired_at' => null,
        ]);

        // Redirect ke halaman login setelah password direset
        return redirect()->route('login')->with('success', 'Password berhasil direset! Silakan login.');
    }
}