@extends('base')

@section('content')
    <div class="page-content">
        <div class="background-overlay">
            <div class="overlay-text">
                <a class="font-bold text-white  text-4xl">SK Pengelola Website </a> <br>
                <a class="font-bold text-white">SK Pengelola Website BPKAD Surakarta</a>
            </div>
        </div>
        <img class="background-image" src="{{ asset('assets/local/skweb.png') }}" alt="" />
    </div>




    <section class="visi-misi-section">
        <img class="background" src="{{ asset('assets/local/ornament2.png') }}" alt="" />

        <div class="container">
            <div class="visi-misi-wrapper">

                <!-- Kiri: Kartu Visi & Misi -->
                <div class="visi-misi-cards">

                    <!-- Card Visi -->
                    <div class="card-visimisi first">
                        <div class="card-header">SK Pengelola Website </div>
                        <div class="card-body">
                            @if ($data && $data->url)
                                <div class="sk-wadah mx-auto" style="width: min(100%, 80%); --sk-tinggi: 80vh"
                                    data-sk-label="Memuat dokumen SK Pengelola Website...">
                                    <iframe title="Dokumen SK Pengelola Website" src="{{ $data->url }}" style="height: 80vh; width: 100%; border: 0"
                                        allow="autoplay"></iframe>
                                </div>
                            @else
                                <p class="sk-kosong">Dokumen SK Pengelola Website belum tersedia.</p>
                            @endif
                        </div>
                    </div>
                </div>
    </section>
@endsection

@section('morejs')
    <script></script>
@endsection
