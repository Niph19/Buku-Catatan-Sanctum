<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        try {
            $response = Http::withHeaders(['Accept' => 'application/json'])
                ->post($this->apiUrl('/register'), $request->only('name', 'email', 'password', 'password_confirmation'));
        } catch (ConnectionException) {
            return back()->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Layanan tidak dapat dihubungi. Coba lagi sebentar.');
        }

        if ($response->status() === 422) {
            return back()->withErrors($response->json('errors', []))
                ->withInput($request->except('password', 'password_confirmation'));
        }

        if (! $response->successful()) {
            return back()->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Pendaftaran belum berhasil. Coba lagi.');
        }

        return redirect()->route('login')->with('status', $response->json('message'));
    }

    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        try {
            $response = Http::withHeaders(['Accept' => 'application/json'])
                ->post($this->apiUrl('/login'), $request->only('email', 'password'));
        } catch (ConnectionException) {
            return back()->withInput($request->only('email'))
                ->with('error', 'Layanan tidak dapat dihubungi. Coba lagi sebentar.');
        }

        if ($response->status() === 422) {
            return back()->withErrors($response->json('errors', []))->withInput($request->only('email'));
        }

        if ($response->unauthorized()) {
            return back()->withInput($request->only('email'))
                ->with('error', $response->json('message', 'Email atau password salah.'));
        }

        if (! $response->successful() || ! $response->json('data.token')) {
            return back()->withInput($request->only('email'))
                ->with('error', 'Login belum berhasil. Coba lagi.');
        }

        $request->session()->regenerate();
        $request->session()->put('api_token', $response->json('data.token'));

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        $message = 'Kamu sudah logout.';

        try {
            $response = Http::withHeaders(['Accept' => 'application/json'])
                ->withToken($request->session()->get('api_token'))
                ->post($this->apiUrl('/logout'));

            if (! $response->successful()) {
                $message = 'Sesi website diakhiri, tetapi token API belum dapat dicabut. Hubungi pengelola aplikasi.';
            }
        } catch (ConnectionException) {
            $message = 'Sesi website diakhiri, tetapi layanan API tidak terhubung sehingga token belum dapat dicabut.';
        }

        $request->session()->flush();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', $message);
    }

    private function apiUrl(string $path): string
    {
        return rtrim(config('services.api.base_url'), '/').$path;
    }
}
