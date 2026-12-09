{{-- Kartu satu gambar slider. $s = data dari SliderController::infoSlide(), $nomor = urutan tampil. --}}
<article class="sl-kartu" data-slide="{{ $s['id'] }}">
    <div class="sl-kartu__gambar">
        @if ($s['ada'])
            <img src="{{ $s['url'] }}" alt="Slide {{ $nomor }}" loading="lazy">
        @else
            <div class="sl-kartu__hilang">
                <span class="material-symbols-outlined" aria-hidden="true">broken_image</span>
            </div>
        @endif
        <span class="sl-kartu__nomor">Slide <b data-nomor>{{ $nomor }}</b></span>
        <div class="sl-kartu__aksi">
            @if ($s['ada'])
                <a href="{{ $s['url'] }}" target="_blank" rel="noopener" class="sl-ikon" title="Lihat ukuran penuh"
                    aria-label="Lihat slide {{ $nomor }} ukuran penuh">
                    <span class="material-symbols-outlined" aria-hidden="true">open_in_full</span>
                </a>
            @endif
            <button type="button" class="sl-ikon sl-ikon--hapus" data-hapus="{{ $s['id'] }}" title="Hapus"
                aria-label="Hapus slide {{ $nomor }}">
                <span class="material-symbols-outlined" aria-hidden="true">delete</span>
            </button>
        </div>
    </div>
    <div class="sl-kartu__info">
        <span class="sl-kartu__meta">
            @if ($s['lebar'])
                {{ $s['lebar'] }} × {{ $s['tinggi'] }} px · {{ $s['ukuran'] }}
            @elseif ($s['ada'])
                {{ $s['ukuran'] }}
            @else
                —
            @endif
        </span>
        @foreach ($s['peringatan'] as $p)
            <x-admin.lencana warna="{{ $s['ada'] ? 'oranye' : 'merah' }}">{{ $p }}</x-admin.lencana>
        @endforeach
        @if ($s['ada'] && !$s['peringatan'])
            <x-admin.lencana warna="hijau">Ukuran sesuai</x-admin.lencana>
        @endif
    </div>
</article>
