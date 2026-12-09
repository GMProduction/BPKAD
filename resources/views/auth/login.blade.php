<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk Admin | BPKAD Kota Surakarta</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/masuk.css') }}" rel="stylesheet">
</head>

<body class="mk">
    <main class="mk-kartu">
        {{-- Sisi gambar --}}
        <div class="mk-gambar" aria-hidden="true">
            <img src="{{ asset('assets/local/gedung.png') }}" alt="">
            <div class="mk-gambar-teks">
                <span class="mk-lencana">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M12 3 4 6v6c0 4.5 3.4 8.3 8 9 4.6-.7 8-4.5 8-9V6l-8-3z" />
                    </svg>
                    Panel Admin
                </span>
                <h2>BPKAD Kota Surakarta</h2>
                <p>Kelola konten website: berita, informasi publik, layanan, dan data pengaduan dalam satu tempat.</p>
            </div>
        </div>

        {{-- Sisi form --}}
        <div class="mk-form-sisi">
            <a href="{{ url('/') }}" class="mk-kembali">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 12H5m6 6-6-6 6-6" />
                </svg>
                Kembali ke website
            </a>

            <div class="mk-isi">
                <div class="mk-logo">
                    <img src="{{ asset('assets/local/logosurakarta.png') }}" alt="Logo Pemerintah Kota Surakarta">
                    <span class="mk-pemisah" aria-hidden="true"></span>
                    <img src="{{ asset('assets/local/logobpkad.png') }}" alt="Logo BPKAD Kota Surakarta">
                </div>

                <h1>Masuk ke Panel Admin</h1>
                <p class="mk-sub">Silakan masukkan username dan password akun pengelola website.</p>

                @if (\Illuminate\Support\Facades\Session::has('failed'))
                    <div class="mk-alert" role="alert">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 8v5m0 3h.01" />
                        </svg>
                        <div>
                            <strong>Login gagal</strong>
                            {{ \Illuminate\Support\Facades\Session::get('failed') }}
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" id="mkForm" novalidate>
                    @csrf
                    <div class="mk-field">
                        <label for="username">Username</label>
                        <div class="mk-input">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M4 21a8 8 0 0 1 16 0" />
                            </svg>
                            <input type="text" id="username" name="username" placeholder="Masukkan username"
                                autocomplete="username" autocapitalize="none" spellcheck="false" required autofocus>
                        </div>
                    </div>

                    <div class="mk-field">
                        <label for="password">Password</label>
                        <div class="mk-input">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="4" y="10" width="16" height="11" rx="2" />
                                <path d="M8 10V7a4 4 0 0 1 8 0v3" />
                            </svg>
                            <input type="password" id="password" name="password" placeholder="Masukkan password"
                                autocomplete="current-password" required>
                            <button type="button" class="mk-lihat" id="mkLihat" aria-label="Tampilkan password"
                                aria-pressed="false">
                                <svg class="ikon-lihat" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg class="ikon-sembunyi" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                                    hidden>
                                    <path
                                        d="M3 3l18 18M10.6 10.6a3 3 0 0 0 4.2 4.2M9.9 5.2A10.5 10.5 0 0 1 12 5c6.5 0 10 7 10 7a17.6 17.6 0 0 1-3.1 4.1M6.6 6.6C3.9 8.4 2 12 2 12s3.5 7 10 7a10 10 0 0 0 5.4-1.6" />
                                </svg>
                            </button>
                        </div>
                        <p class="mk-caps" id="mkCaps" hidden>Caps Lock sedang aktif.</p>
                    </div>

                    <button type="submit" class="mk-tombol" id="mkTombol">
                        <span class="mk-teks">Masuk</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </button>
                </form>
            </div>

            <p class="mk-kaki">&copy; {{ date('Y') }} BPKAD Kota Surakarta</p>
        </div>
    </main>

    <script>
        (function() {
            const form = document.getElementById('mkForm');
            const pass = document.getElementById('password');
            const lihat = document.getElementById('mkLihat');
            const caps = document.getElementById('mkCaps');
            const tombol = document.getElementById('mkTombol');

            // Tampilkan / sembunyikan password
            lihat.addEventListener('click', function() {
                const tampil = pass.type === 'password';
                pass.type = tampil ? 'text' : 'password';
                lihat.setAttribute('aria-pressed', tampil ? 'true' : 'false');
                lihat.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
                lihat.querySelector('.ikon-lihat').toggleAttribute('hidden', tampil);
                lihat.querySelector('.ikon-sembunyi').toggleAttribute('hidden', !tampil);
                pass.focus();
            });

            // Peringatan Caps Lock
            pass.addEventListener('keyup', function(e) {
                if (e.getModifierState) caps.hidden = !e.getModifierState('CapsLock');
            });

            // Validasi sederhana + status memproses
            form.addEventListener('submit', function(e) {
                const kosong = Array.from(form.querySelectorAll('input[required]')).find((i) => !i.value.trim());
                if (kosong) {
                    e.preventDefault();
                    kosong.focus();
                    kosong.setCustomValidity('Wajib diisi');
                    kosong.reportValidity();
                    kosong.addEventListener('input', () => kosong.setCustomValidity(''), {
                        once: true
                    });
                    return;
                }
                tombol.disabled = true;
                tombol.innerHTML = '<span class="mk-putar" aria-hidden="true"></span><span>Memproses...</span>';
            });
        })();
    </script>
</body>

</html>
