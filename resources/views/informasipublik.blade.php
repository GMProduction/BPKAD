@extends('base')

@section('content')
    <x-page-header>
        <a class="font-bold text-white  text-4xl">DAFTAR INFORMASI PUBLIK </a> <br>
        <a class="font-bold text-white">Dafta Informasi Publik bpkad surakarta</a>
    </x-page-header>

    <x-panel-content title="Daftar Informasi Publik" cardStyle="margin-bottom: 10px; margin-top: 50px;">

        <div class="panel-isi">
            <div class="sk-wadah mx-auto" style="width: min(100%, 80%); --sk-tinggi: 80vh"
                data-sk-label="Memuat dokumen Informasi Publik...">
                <iframe title="Dokumen Informasi Publik" src="https://drive.google.com/file/d/1ruBBFTSUJAZ45sZnz8xUI2IW3RDxsyKb/preview" style="height: 80vh; width: 100%; border: 0"
                    allow="autoplay"></iframe>
            </div>
        </div>
    </x-panel-content>
@endsection

@section('morejs')
    <script></script>
@endsection
