@extends('base')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/import/slick-1.8.1/slick/slick.css') }} " />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/import/slick-1.8.1/slick/slick-theme.css') }} " />

    <style>
        #slider {
            opacity: 1;
            transition: opacity 1s;
        }

        #slider.fadeOut {
            opacity: 0;
        }
    </style>
@endsection

@section('content')
    <div class="page-content">
        <div class="background-overlay">
            <div class="overlay-text">
                <a class="font-bold text-white  text-2xl sm:text-4xl mb-3 inline-block mr-3">BIDANG
                </a> <a class="font-bold text-4xl text-white inline-block ">PERBENDAHARAAN DAN AKUNTANSI</a> <br>
                <a class="sm:font-bold text-white w-[70%] block mx-auto sm:text-md text-md font-light">Bidang Perbendaharaan
                    dan
                    Akuntansi dipimpin oleh seorang Kepala Bidang yang berkedudukan dibawah dan bertanggung jawab kepada
                    Kepala
                    Badan melalui Sekretaris</a>
            </div>
        </div>
        <img class="background-image" src="{{ asset('assets/local/akunting.png') }}" alt="" />
    </div>


    <x-panel-content title="Tugas Perbendaharaan & Akuntansi" cardStyle="margin-bottom: 10px; margin-top: 50px;">
        <p class="text-md   mx-auto">{!! $data ? $data->job : '' !!}</p>
    </x-panel-content>
    <x-panel-content title="Sub Bidang" cardStyle="margin-bottom: 10px; margin-top: 50px;">
        <p class="text-md  md:w-[50%] sm:w-[80%] w-[95%]  mb-3">{!! $data ? $data->sub_sector : '' !!}</p>
    </x-panel-content>
    <x-panel-content title="Tugas Sub Bidang    " cardStyle="margin-bottom: 10px; margin-top: 50px;">
        <p class="text-md   mx-auto mb-3">{!! $data ? $data->sub_sector_job : '' !!}</p>
    </x-panel-content>

    <div>
        <x-panel-content title="Gallery" cardStyle="margin-bottom: 50px; margin-top: 50px; width: 100%">

            @if ($data && $data->images)
                <div class="bg-white">
                    <div class="sm:w-[100%] w-[100%]  mx-auto sk-wadah" style="--sk-tinggi: 420px" data-sk-label="Memuat dokumentasi...">
                        <div class="slider-for dark mb-3">
                            @foreach ($data->images as $d)
                                <img src="{{ asset($d->image) }}" class="max-h-[500px] cursor-pointer"
                                    alt="Dokumentasi Bidang Perbendaharaan dan Akuntansi {{ $loop->iteration }}" tabindex="0" role="button"
                                    aria-label="Perbesar dokumentasi Bidang Perbendaharaan dan Akuntansi {{ $loop->iteration }}"
                                    onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();showModal('{{ asset($d->image) }}')}"
                                    onclick="showModal('{{ asset($d->image) }}')" />
                            @endforeach
                        </div>
                        <div class="slider-nav">
                            @foreach ($data->images as $d)
                                <img src="{{ asset($d->image) }}" class="max-h-[150px]" alt="" />
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </x-panel-content>

    </div>
    <!-- The Modal -->
    <div id="modal"
        class="hidden fixed top-0 left-0 z-80 w-screen h-screen bg-black/70 flex justify-center items-center z-50"
        onclick="closeModal()" role="dialog" aria-modal="true" aria-label="Gambar diperbesar">

        <!-- The close button -->
        <a class="fixed z-90 top-6 right-8 text-white text-5xl font-bold" href="javascript:void(0)"
            onclick="closeModal()" role="button" aria-label="Tutup gambar">&times;</a>

        <!-- A big image will be displayed here -->
        <img id="modal-img" class="max-w-[90%] max-h-[90%]  object-cover" alt="Dokumentasi Bidang Perbendaharaan dan Akuntansi (diperbesar)" />
    </div>
@endsection

@section('morejs')
    <script type="text/javascript" src="//code.jquery.com/jquery-1.11.0.min.js"></script>
    <script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>

    <script type="text/javascript" src="{{ asset('assets/import/slick-1.8.1/slick/slick.min.js') }} "></script>

    <script>
        $('.slider-for').slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: true,
            fade: true,
            asNavFor: '.slider-nav',
            lazyLoad: 'ondemand',
        });
        $('.slider-nav').slick({
            slidesToShow: 5,
            slidesToScroll: 1,
            asNavFor: '.slider-for',
            centerMode: true,
            focusOnSelect: true,
            arrows: true,
            lazyLoad: 'ondemand',
            responsive: [{
                breakpoint: 1200,
                settings: {
                    slidesToShow: 3
                }
            }, ]
        });
    </script>

    <script>
        // Get the modal by id
        var modal = document.getElementById("modal");

        // Get the modal image tag
        var modalImg = document.getElementById("modal-img");

        // this function is called when a small image is clicked
        function showModal(src) {
            modal.classList.remove('hidden');
            modalImg.src = src;
        }

        // this function is called when the close button is clicked
        function closeModal() {
            modal.classList.add('hidden');
        }
    </script>
@endsection
