<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * HashController
 *
 * Controller ini menangani dua fitur utama:
 *   1. generate() → Menghitung nilai hash (SHA-3) dari teks atau file yang diupload.
 *   2. verify()   → Memverifikasi integritas data dengan membandingkan hash yang
 *                   dihitung ulang terhadap hash yang diberikan oleh pengguna.
 *
 * Algoritma yang digunakan: Keccak / SHA-3 (sha3-256 atau sha3-512)
 * Fungsi PHP: hash('sha3-256', $data)  →  tersedia sejak PHP 7.1
 *
 * Pola yang digunakan: PRG (Post → Redirect → Get)
 * Tujuan: mencegah error "405 Method Not Allowed" saat pengguna me-refresh
 * halaman hasil, karena setelah POST kita selalu redirect ke GET /.
 */
class HashController extends Controller
{
    /**
     * Daftar algoritma SHA-3 yang didukung aplikasi.
     */
    private array $algorithms = [
        'sha3-256' => 'sha3-256',
        'sha3-512' => 'sha3-512',
    ];

    // -------------------------------------------------------------------------
    // 1. INDEX — Tampilkan halaman utama (GET /)
    // -------------------------------------------------------------------------

    /**
     * Menampilkan halaman utama. Data hasil generate/verify dibaca dari
     * session flash yang dikirim oleh generate() atau verify() lewat redirect.
     */
    public function index(Request $request)
    {
        return view('hash.index', [
            'algorithms' => $this->algorithms,

            // Flash data dari generate()
            'tab'         => session('tab', 'generate'),
            'hashValue'   => session('hashValue'),
            'sourceLabel' => session('sourceLabel'),
            'algorithm'   => session('algorithm', 'sha3-256'),

            // Flash data dari verify()
            'isValid'        => session('isValid'),        // null = belum pernah verify
            'hashDihitung'   => session('hashDihitung'),
            'hashPembanding' => session('hashPembanding'),
        ]);
    }

    // -------------------------------------------------------------------------
    // 2. GENERATE — Hitung hash dari teks atau file (POST /generate)
    // -------------------------------------------------------------------------

    /**
     * Menerima teks atau file, menghitung hash SHA-3-nya,
     * lalu menyimpan hasilnya ke session flash dan redirect ke GET /.
     *
     * Mengapa redirect? → Pola PRG mencegah duplikasi form submission
     * dan error 405 saat pengguna me-refresh halaman hasil.
     */
    public function generate(Request $request)
    {
        // --- Validasi ---
        $request->validate([
            'algorithm'  => ['required', 'in:sha3-256,sha3-512'],
            'input_text' => ['nullable', 'string'],
            'input_file' => ['nullable', 'file', 'max:10240'], // maks 10 MB
        ]);

        if (empty($request->input_text) && !$request->hasFile('input_file')) {
            return back()
                ->withErrors(['input' => 'Masukkan teks atau upload file terlebih dahulu.'])
                ->withInput();
        }

        $algorithm = $request->input('algorithm', 'sha3-256');

        // --- Ambil data mentah ---
        if ($request->hasFile('input_file')) {
            $file        = $request->file('input_file');
            $data        = file_get_contents($file->getRealPath());
            $sourceLabel = 'File: ' . $file->getClientOriginalName()
                           . ' (' . number_format($file->getSize() / 1024, 2) . ' KB)';
        } else {
            $data        = $request->input('input_text');
            $sourceLabel = 'Teks';
        }

        // --- Hitung hash (fungsi bawaan PHP) ---
        $hashValue = hash($algorithm, $data);

        // --- Simpan hasil ke session flash, lalu redirect ke GET / ---
        return redirect()->route('home')->with([
            'tab'         => 'generate',
            'hashValue'   => $hashValue,
            'algorithm'   => $algorithm,
            'sourceLabel' => $sourceLabel,
        ]);
    }

    // -------------------------------------------------------------------------
    // 3. VERIFY — Verifikasi integritas data (POST /verify)
    // -------------------------------------------------------------------------

    /**
     * Menghitung ulang hash dari input, membandingkan dengan hash pembanding,
     * lalu menyimpan hasilnya ke session flash dan redirect ke GET /.
     *
     * Perbandingan menggunakan hash_equals() agar aman terhadap timing attack.
     */
    public function verify(Request $request)
    {
        // --- Validasi ---
        $request->validate([
            'algorithm'       => ['required', 'in:sha3-256,sha3-512'],
            // hash pembanding harus berupa string heksadesimal valid
            'hash_pembanding' => ['required', 'string', 'regex:/^[a-fA-F0-9]+$/'],
            'input_text'      => ['nullable', 'string'],
            'input_file'      => ['nullable', 'file', 'max:10240'],
        ]);

        if (empty($request->input_text) && !$request->hasFile('input_file')) {
            return back()
                ->withErrors(['input_verify' => 'Masukkan teks atau upload file untuk diverifikasi.'])
                ->withInput();
        }

        $algorithm      = $request->input('algorithm', 'sha3-256');
        $hashPembanding = strtolower(trim($request->input('hash_pembanding')));

        // --- Ambil data ---
        if ($request->hasFile('input_file')) {
            $file        = $request->file('input_file');
            $data        = file_get_contents($file->getRealPath());
            $sourceLabel = 'File: ' . $file->getClientOriginalName();
        } else {
            $data        = $request->input('input_text');
            $sourceLabel = 'Teks';
        }

        // --- Hitung ulang hash ---
        $hashDihitung = hash($algorithm, $data);

        // --- Bandingkan (hash_equals → aman dari timing attack) ---
        // hash_equals() membandingkan dua string dalam waktu konstan
        // sehingga tidak rentan terhadap timing attack
        $isValid = hash_equals($hashDihitung, $hashPembanding);

        // --- Simpan hasil ke session flash, lalu redirect ke GET / ---
        return redirect()->route('home')->with([
            'tab'            => 'verify',
            'isValid'        => $isValid,
            'hashDihitung'   => $hashDihitung,
            'hashPembanding' => $hashPembanding,
            'algorithm'      => $algorithm,
            'sourceLabel'    => $sourceLabel,
        ]);
    }
}
