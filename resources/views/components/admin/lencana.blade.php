{{-- Label kecil: <x-admin.lencana warna="biru" ikon="link">Link</x-admin.lencana>  warna: abu | oranye | biru | hijau | merah --}}
@props(['warna' => 'abu', 'ikon' => null])
<span {{ $attributes->merge(['class' => 'adm-lencana adm-lencana--' . $warna]) }}>
    @if ($ikon)<span class="material-symbols-outlined" aria-hidden="true">{{ $ikon }}</span>@endif{{ $slot }}
</span>
