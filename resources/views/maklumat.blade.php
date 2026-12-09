@extends('base')

@section('content')
    <div class="page-content">
        <div class="background-overlay">
            <div class="overlay-text">
                <a class="font-bold text-white  text-4xl">MAKLUMAT PELAYANAN </a> <br>
                <a class="font-bold text-white">Maklumat Pelayanan bpkad surakarta</a>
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
                        <div class="card-header">Maklumat Pelayanan</div>
                        <div class="card-body">
                            <div class="sk-wadah mx-auto" id="skMaklumat" style="width: min(100%, 80%); --sk-tinggi: 420px"
                                data-sk-label="Memuat maklumat pelayanan...">
                                <a id="aImage" target="_blank" rel="noopener" title="Buka gambar ukuran penuh">
                                    <img id="srcImg" class="block w-full h-auto"
                                        alt="Maklumat Pelayanan BPKAD Kota Surakarta" />
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
    </section>
@endsection

@section('morejs')
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            short_image()
        });

        function short_image() {
            fetch('{{ route('maklumat.json') }}')
                .then((response) => response.json())
                .then((data) => {
                    if (!data?.url) {
                        return shimmerKosong(document.getElementById('skMaklumat'),
                            'Maklumat pelayanan belum tersedia.');
                    }
                    const href = window.location.origin + data.url;
                    document.getElementById('aImage').setAttribute('href', href)
                    document.getElementById('srcImg').setAttribute('src', href)
                })
                .catch(() => shimmerKosong(document.getElementById('skMaklumat'),
                    'Maklumat pelayanan gagal dimuat. Silakan muat ulang halaman.'))

        }
    </script>
@endsection
