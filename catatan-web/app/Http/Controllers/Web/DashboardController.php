<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        try {
            $api = Http::withHeaders(['Accept' => 'application/json'])
                ->withToken($request->session()->get('api_token'));
            $profile = $api->get($this->apiUrl('/profil'));

            if ($profile->unauthorized()) {
                return $this->expiredSession($request);
            }

            if (! $profile->successful()) {
                return view('dashboard', [
                    'user' => [],
                    'catatan' => [],
                    'notesAvailable' => false,
                    'loadError' => 'Catatan belum dapat dimuat. Coba muat ulang halaman.',
                ]);
            }

            $notes = $api->get($this->apiUrl('/catatan'));

            if ($notes->unauthorized()) {
                return $this->expiredSession($request);
            }

            return view('dashboard', [
                'user' => $profile->json('data', []),
                'catatan' => $notes->successful() ? $notes->json('data', []) : [],
                'notesAvailable' => $notes->successful(),
                'loadError' => $notes->successful() ? null : 'Catatan belum dapat dimuat. Coba muat ulang halaman.',
            ]);
        } catch (ConnectionException) {
            return view('dashboard', [
                'user' => [],
                'catatan' => [],
                'notesAvailable' => false,
                'loadError' => 'Layanan tidak dapat dihubungi. Pastikan API sedang berjalan.',
            ]);
        }
    }

    public function store(Request $request)
    {
        try {
            $response = Http::withHeaders(['Accept' => 'application/json'])
                ->withToken($request->session()->get('api_token'))
                ->post($this->apiUrl('/catatan'), $request->only('judul', 'isi'));
        } catch (ConnectionException) {
            return back()->withInput()->with('error', 'Layanan tidak dapat dihubungi. Catatan belum tersimpan.');
        }

        if ($response->unauthorized()) {
            return $this->expiredSession($request);
        }

        if ($response->status() === 422) {
            return back()->withErrors($response->json('errors', []))->withInput();
        }

        if (! $response->successful()) {
            return back()->withInput()->with('error', 'Catatan belum tersimpan. Coba lagi.');
        }

        return redirect()->route('dashboard')->with('status', $response->json('message'));
    }

    private function expiredSession(Request $request)
    {
        $request->session()->flush();

        return redirect()->route('login')->with('status', 'Sesi berakhir. Silakan login kembali.');
    }

    private function apiUrl(string $path): string
    {
        return rtrim(config('services.api.base_url'), '/').$path;
    }
}
