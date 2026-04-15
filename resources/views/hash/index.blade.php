<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hashing & Verifikasi Integritas Data – SHA-3 (Keccak)</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

{{-- ================================================================
     HEADER
================================================================ --}}
<header>
    <h1><svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg> Hashing &amp; Verifikasi Integritas Data</h1>
    <p>Menggunakan algoritma Keccak / SHA-3 &nbsp;|&nbsp; PHP <code>hash()</code> &nbsp;|&nbsp; Laravel 12</p>
</header>

<div class="container">

    {{-- ============================================================
         KONSEP SINGKAT
    ============================================================ --}}
    <div class="info-box">
        <strong><svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg> Konsep Singkat</strong>
        <b>Hashing</b> adalah proses mengubah data (teks/file) menjadi string heksadesimal dengan panjang tetap
        menggunakan fungsi satu arah. Data yang sama <em>selalu</em> menghasilkan hash yang sama; data yang berbeda
        (meski 1 karakter) menghasilkan hash yang berbeda — inilah dasar dari <b>verifikasi integritas</b>.<br><br>
        <b>SHA-3 (Keccak)</b> adalah standar hashing terbaru dari NIST. PHP mendukungnya secara bawaan sejak versi 7.1
        melalui fungsi <code>hash('sha3-256', $data)</code>. Contoh penggunaan nyata: verifikasi checksum file download.
    </div>

    {{-- ============================================================
         TAB BUTTONS
    ============================================================ --}}
    <div class="tabs">
        <button type="button" class="tab-btn {{ ($tab ?? 'generate') === 'generate' ? 'active' : '' }}"
                onclick="switchTab('generate')" id="btn-generate">
            <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3L15.5 7.5z"></path></svg> Generate Hash
        </button>
        <button type="button" class="tab-btn {{ ($tab ?? '') === 'verify' ? 'active' : '' }}"
                onclick="switchTab('verify')" id="btn-verify">
            <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg> Verify Integrity
        </button>
    </div>

    <div class="card">

        {{-- ============================================================
             TAB 1: GENERATE HASH
        ============================================================ --}}
        <div class="tab-panel {{ ($tab ?? 'generate') === 'generate' ? 'active' : '' }}" id="panel-generate">

            <h2 style="font-size:1.1rem; margin-bottom:18px; color:#2b6cb0;">Generate Hash dari Teks / File</h2>

            {{-- Error generate --}}
            @if ($errors->has('input') && ($tab ?? 'generate') === 'generate')
                <div class="error-msg"><svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg> {{ $errors->first('input') }}</div>
            @endif

            <form method="POST" action="{{ route('hash.generate') }}" enctype="multipart/form-data">
                @csrf

                {{-- Pilih algoritma --}}
                <div class="form-group">
                    <label for="algo-gen">Algoritma SHA-3 (Keccak)</label>
                    <select name="algorithm" id="algo-gen">
                        @foreach ($algorithms as $key => $value)
                            <option value="{{ $key }}"
                                {{ (old('algorithm', $algorithm ?? 'sha3-256') === $key) ? 'selected' : '' }}>
                                {{ strtoupper($key) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Input teks --}}
                <div class="form-group">
                    <label for="input-text-gen">
                        Input Teks <span class="optional">(isi salah satu: teks atau file)</span>
                    </label>
                    <textarea name="input_text" id="input-text-gen"
                              placeholder="Ketik teks di sini…">{{ old('input_text') }}</textarea>
                </div>

                <div class="divider">— atau upload file —</div>

                {{-- Upload file --}}
                <div class="form-group">
                    <label for="input-file-gen">Upload File <span class="optional">(maks. 10 MB)</span></label>
                    <input type="file" name="input_file" id="input-file-gen">
                </div>

                <button type="submit" class="btn-submit"><svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3L15.5 7.5z"></path></svg> Hitung Hash</button>
            </form>

            {{-- ---- Hasil Generate ---- --}}
            @if(!empty($hashValue))
            <div class="result-box">
                <h3>Hasil Hash</h3>
                <div class="result-source">Sumber data: {{ $sourceLabel }}</div>
                <div class="algo-badge">{{ $algorithm ?? 'sha3-256' }}</div>
                <div class="hash-output">{{ $hashValue }}</div>
                <p style="color:#718096; font-size:0.78rem; margin-top:10px;">
                    <svg class="icon" style="color:#ecc94b" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6"></path><path d="M10 22h4"></path><path d="M12 2a7 7 0 0 0-7 7c0 2.38 1.19 4.47 3 5.74V17a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2v-2.26c1.81-1.27 3-3.36 3-5.74a7 7 0 0 0-7-7z"></path></svg> Salin nilai hash di atas dan gunakan di tab <strong>Verify Integrity</strong> sebagai hash pembanding.
                </p>
            </div>
            @endif

        </div>{{-- /panel-generate --}}

        {{-- ============================================================
             TAB 2: VERIFY INTEGRITY
        ============================================================ --}}
        <div class="tab-panel {{ ($tab ?? '') === 'verify' ? 'active' : '' }}" id="panel-verify">

            <h2 style="font-size:1.1rem; margin-bottom:18px; color:#2b6cb0;">Verifikasi Integritas Data</h2>

            {{-- Error verify --}}
            @if ($errors->has('input_verify') && ($tab ?? '') === 'verify')
                <div class="error-msg"><svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg> {{ $errors->first('input_verify') }}</div>
            @endif

            <form method="POST" action="{{ route('hash.verify') }}" enctype="multipart/form-data">
                @csrf

                {{-- Pilih algoritma --}}
                <div class="form-group">
                    <label for="algo-ver">Algoritma SHA-3 (Keccak)</label>
                    <select name="algorithm" id="algo-ver">
                        @foreach ($algorithms as $key => $value)
                            <option value="{{ $key }}"
                                {{ (old('algorithm', $algorithm ?? 'sha3-256') === $key) ? 'selected' : '' }}>
                                {{ strtoupper($key) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Hash pembanding --}}
                <div class="form-group">
                    <label for="hash-pembanding">Hash Pembanding (Expected Hash)</label>
                    <input type="text" name="hash_pembanding" id="hash-pembanding"
                           placeholder="Tempel nilai hash di sini (heksadesimal)…"
                           value="{{ old('hash_pembanding', $hashPembanding ?? '') }}">
                </div>

                {{-- Input teks --}}
                <div class="form-group">
                    <label for="input-text-ver">
                        Input Teks / Data <span class="optional">(isi salah satu: teks atau file)</span>
                    </label>
                    <textarea name="input_text" id="input-text-ver"
                              placeholder="Ketik teks yang ingin diverifikasi…">{{ old('input_text') }}</textarea>
                </div>

                <div class="divider">— atau upload file —</div>

                <div class="form-group">
                    <label for="input-file-ver">Upload File <span class="optional">(maks. 10 MB)</span></label>
                    <input type="file" name="input_file" id="input-file-ver">
                </div>

                <button type="submit" class="btn-submit"><svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg> Verifikasi Sekarang</button>
            </form>

            {{-- ---- Hasil Verify ---- --}}
            @if($isValid !== null)
            <div class="result-box">
                <h3>Hasil Verifikasi</h3>
                <div class="result-source">Sumber data: {{ $sourceLabel }}</div>
                <div class="algo-badge">{{ $algorithm ?? 'sha3-256' }}</div>

                @if ($isValid)
                    {{-- VALID --}}
                    <div class="verdict-valid">
                        <div class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        </div>
                        <div>
                            <div class="label">Valid — Data Tidak Berubah</div>
                            <div class="desc">Hash cocok. Integritas data terjaga; tidak ada modifikasi yang terdeteksi.</div>
                        </div>
                    </div>
                @else
                    {{-- TIDAK VALID --}}
                    <div class="verdict-invalid">
                        <div class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                        </div>
                        <div>
                            <div class="label">Tidak Valid — Data Telah Dimodifikasi</div>
                            <div class="desc">Hash tidak cocok. Data kemungkinan telah berubah atau rusak.</div>
                        </div>
                    </div>
                @endif

                {{-- Tabel perbandingan hash --}}
                <table class="compare-table">
                    <thead>
                        <tr>
                            <th style="width:28%">Keterangan</th>
                            <th>Nilai Hash</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Hash Dihitung</td>
                            <td>{{ $hashDihitung }}</td>
                        </tr>
                        <tr>
                            <td>Hash Pembanding</td>
                            <td>{{ $hashPembanding }}</td>
                        </tr>
                        <tr>
                            <td>Cocok?</td>
                            <td class="{{ $isValid ? 'match-yes' : 'match-no' }}">
                                {!! $isValid
                                    ? '<svg class="icon match-yes" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg> Ya'
                                    : '<svg class="icon match-no" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg> Tidak'
                                !!}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            @endif

        </div>{{-- /panel-verify --}}

    </div>{{-- /card --}}

</div>{{-- /container --}}

{{-- ============================================================
     JAVASCRIPT — Tab switching
============================================================ --}}
<script>
    function switchTab(tab) {
        document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById('panel-' + tab).classList.add('active');
        document.getElementById('btn-' + tab).classList.add('active');
    }
</script>

</body>
</html>
