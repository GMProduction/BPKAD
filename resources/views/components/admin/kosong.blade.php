{{-- Keadaan kosong: <x-admin.kosong ikon="folder_off" judul="Belum ada dokumen">Teks bantuan</x-admin.kosong> --}}
@props(['ikon' => 'inbox', 'judul' => 'Belum ada data'])
<div {{ $attributes->merge(['class' => 'adm-kosong']) }}>
    <span class="material-symbols-outlined" aria-hidden="true">{{ $ikon }}</span>
    <p class="adm-kosong__judul">{{ $judul }}</p>
    @if (trim($slot))<p class="adm-kosong__teks">{{ $slot }}</p>@endif
</div>
