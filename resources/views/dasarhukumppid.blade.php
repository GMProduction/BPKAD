@extends('base')

@section('content')
    <x-page-header>
        <a class="font-bold text-white  text-4xl">Dasar Hukum PPID </a> <br>
        <a class="font-bold text-white">Dasar Hukum PPID BPKAD Surakarta</a>
    </x-page-header>
    <x-panel-content title="Dasar Hukum PPID" cardStyle="margin-bottom: 10px; margin-top: 50px;">
        <div class="panel-isi">
            <div class="sk-wadah mx-auto" style="width: min(100%, 80%); --sk-tinggi: 80vh"
                data-sk-label="Memuat dokumen Dasar Hukum PPID...">
                <iframe title="Dokumen Dasar Hukum PPID" src="https://drive.google.com/file/d/1ruBBFTSUJAZ45sZnz8xUI2IW3RDxsyKb/preview" style="height: 80vh; width: 100%; border: 0"
                    allow="autoplay"></iframe>
            </div>
        </div>
    </x-panel-content>
@endsection

@section('morejs')
    <script></script>
@endsection
