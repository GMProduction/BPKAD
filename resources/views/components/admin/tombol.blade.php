{{--
    Tombol admin yang konsisten.
    <x-admin.tombol varian="utama" ikon="add">Tambah</x-admin.tombol>
    <x-admin.tombol varian="garis" href="/admin/..." ikon="arrow_back">Kembali</x-admin.tombol>
    <x-admin.tombol varian="hantu" ukuran="kecil" ikon="edit" label="Ubah dokumen" hanya-ikon />

    Props:
      varian   : utama | garis | bahaya | hantu | hantu-bahaya   (default: garis)
      ukuran   : kecil | sedang                                   (default: sedang)
      ikon     : nama ikon Material Symbols (opsional)
      href     : bila diisi, dirender sebagai <a>
      type     : button | submit (untuk <button>, default: button)
      hanyaIkon: tampilkan ikon saja (teks/label dipakai sebagai aria-label & title)
      label    : label aksesibel (wajib bila hanyaIkon)
--}}
@props([
    'varian' => 'garis',
    'ukuran' => 'sedang',
    'ikon' => null,
    'href' => null,
    'type' => 'button',
    'hanyaIkon' => false,
    'label' => null,
])
@php
    $kelas = 'adm-tombol adm-tombol--' . $varian . ' adm-tombol--' . $ukuran . ($hanyaIkon ? ' adm-tombol--ikon' : '');
    $aria = $hanyaIkon ? ['aria-label' => $label, 'title' => $label] : [];
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $kelas] + $aria) }}>
        @if ($ikon)<span class="material-symbols-outlined" aria-hidden="true">{{ $ikon }}</span>@endif
        @unless ($hanyaIkon)<span>{{ $slot }}</span>@endunless
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $kelas] + $aria) }}>
        @if ($ikon)<span class="material-symbols-outlined" aria-hidden="true">{{ $ikon }}</span>@endif
        @unless ($hanyaIkon)<span>{{ $slot }}</span>@endunless
    </button>
@endif
