<?php
 
namespace App\Http\Controllers;
 
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;
 
class AuthController extends Controller
{
    private function safeDashboardUrl(User $user): string
    {
        $target = $user->dashboardRouteName();
        if (Route::has($target)) {
            return route($target);
        }
        if (in_array($user->role, [User::ROLE_ADMIN, User::ROLE_MANAGEMENT], true) && Route::has('internal.packages.index')) {
            return route('internal.packages.index');
        }
 
        return route('home');
    }
 
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->to($this->safeDashboardUrl(Auth::user()));
        }
 
        return view('auth.login');
    }
 
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);
 
        $remember = $request->boolean('remember');
 
        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi yang Anda masukkan salah.']);
        }
 
        $request->session()->regenerate();
 
        $user = Auth::user();
 
        if ($user->role === User::ROLE_VISITOR) {
            return redirect()->intended($this->safeDashboardUrl($user))
                ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }
 
        return redirect()->to($this->safeDashboardUrl($user))
            ->with('success', 'Berhasil masuk sebagai ' . $user->roleLabel() . '.');
    }
 
    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->to($this->safeDashboardUrl(Auth::user()));
        }
 
        return view('auth.register');
    }
 
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'not_regex:/@/'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone_number' => ['required', 'string', 'min:10', 'max:20'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.not_regex' => 'Nama lengkap tidak boleh berisi alamat email. Masukkan nama asli Anda.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan login.',
            'phone_number.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'phone_number.min' => 'Nomor WhatsApp minimal 10 digit.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);
 
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'password' => Hash::make($validated['password']),
            'role' => User::ROLE_VISITOR,
        ]);
 
        Auth::login($user);
        $request->session()->regenerate();
 
        return redirect()->intended($this->safeDashboardUrl($user))
            ->with('success', 'Pendaftaran berhasil! Selamat datang di Bhumi Bambu Baturraden.');
    }
 
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
 
        return redirect()->route('home')
            ->with('success', 'Anda telah berhasil keluar dari akun.');
    }
}
