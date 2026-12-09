@extends('base')

@section('content')
    <div class="page-content">
        <div class="background-overlay">
            <div class="overlay-text">
                <a class="font-bold text-white  text-4xl">INFORMASI LAYANAN </a> <br>
                <a class="font-bold text-white">Informasi Layanan bpkad surakarta</a>
            </div>
        </div>
        <img class="background-image" src="{{ asset('assets/local/layanan.png') }}" alt="" />
    </div>

    <section class="visi-misi-section">
        <img class="background" src="{{ asset('assets/local/ornament2.png') }}" alt="" />

        <div class="container">
            <div class="visi-misi-wrapper">

                <!-- Kiri: Kartu Visi & Misi -->
                <div class="visi-misi-cards">

                    <!-- Card Visi -->
                    <div class="card-visimisi ">
                        <div class="card-header">Informasi Layanan</div>
                        <div class="card-body">
                            @if ($data && $data->url)
                                <div class="sk-wadah mx-auto" style="width: min(100%, 80%); --sk-tinggi: 420px"
                                    data-sk-label="Memuat informasi layanan...">
                                    <a id="aImage" href="{{ $data->url }}" target="_blank" rel="noopener"
                                        title="Buka gambar ukuran penuh">
                                        <img id="srcImg" src="{{ $data->url }}" class="block w-full h-auto"
                                            alt="Informasi Layanan BPKAD Kota Surakarta" />
                                    </a>
                                </div>
                            @else
                                <p class="sk-kosong">Informasi layanan belum tersedia.</p>
                            @endif
                        </div>
                    </div>
                </div>
    </section>
@endsection

@section('morejs')
    <script>
        {{-- document.addEventListener("DOMContentLoaded", () => { --}}
        {{--    short_image() --}}
        {{-- }); --}}

        {{-- function short_image() { --}}
        {{--    fetch('{{ route('maklumat.json') }}') --}}
        {{--        .then((response) => response.json()) --}}
        {{--        .then((data) => { --}}
        {{--            let href = "https://bpkad.surakarta.go.id" + data.url; --}}
        {{--            href = href.replace('/dataimage', data?.structure) --}}
        {{--            document.getElementById('aImage').setAttribute('href', href) --}}
        {{--            document.getElementById('srcImg').setAttribute('src', href) --}}

        {{--            console.log("data " + data.url) --}}
        {{--        }) --}}

        {{-- } --}}
    </script>
@endsection
