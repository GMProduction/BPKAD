@extends('base')

@section('content')
    <div class="page-content">
        <div class="background-overlay">
            <div class="overlay-text">
                <a class="title">SEJARAH</a> <br>
                <a>Profil BPKAD Surakarta</a>
            </div>
        </div>
        <img class="background-image" src="{{ asset('assets/local/visimisi.png') }}" alt=""
            style="object-position: center top;" />
    </div>

    <section class="sejarah-section">
        <div class="sejarah-isi">
            <h1 class="sejarah-judul">Sejarah Singkat BPKAD Kota Surakarta</h1>

            @if ($data && $data->image && $data->image !== '-')
                <img class="sejarah-gambar" src="{{ asset($data->image) }}" alt="BPKAD Kota Surakarta">
            @endif

            <div class="sejarah-teks">
                @if ($data && trim(strip_tags($data->history ?? '')) !== '')
                    {!! str_contains($data->history, '<p') || str_contains($data->history, '<br')
                        ? \App\Support\BersihkanHtml::bersihkan($data->history)
                        : nl2br(e($data->history)) !!}
                @else
                    <p>Informasi sejarah belum tersedia.</p>
                @endif
            </div>

            <nav class="sejarah-lanjut" aria-label="Profil lainnya">
                <a href="{{ route('visimisi') }}">Visi &amp; Misi</a>
                <a href="{{ route('structure') }}">Struktur Organisasi</a>
                <a href="{{ route('motto') }}">Motto</a>
            </nav>
        </div>
    </section>

    <style>
        .sejarah-section {
            padding: 56px 16px 72px;
            background: #fff;
        }

        .sejarah-isi {
            max-width: 860px;
            margin: 0 auto;
            color: #1f2937;
            font-size: 16px;
            line-height: 1.8;
        }

        .sejarah-judul {
            margin: 0 0 24px;
            font-size: 28px;
            line-height: 1.3;
            font-weight: 700;
            color: #090541;
        }

        .sejarah-gambar {
            display: block;
            width: 100%;
            max-height: 420px;
            object-fit: cover;
            border-radius: 14px;
            margin: 0 0 28px;
        }

        .sejarah-teks p {
            margin: 0 0 16px;
        }

        .sejarah-teks img {
            max-width: 100%;
            height: auto;
        }

        .sejarah-lanjut {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 36px;
            padding-top: 24px;
            border-top: 1px solid #e5e7eb;
        }

        .sejarah-lanjut a {
            padding: 8px 16px;
            border: 1px solid #d1d5db;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
            color: #090541;
            text-decoration: none;
        }

        .sejarah-lanjut a:hover,
        .sejarah-lanjut a:focus-visible {
            border-color: #090541;
            background: #090541;
            color: #fff;
        }

        @media (max-width: 640px) {
            .sejarah-section {
                padding: 40px 16px 56px;
            }

            .sejarah-judul {
                font-size: 22px;
            }
        }
    </style>
@endsection
