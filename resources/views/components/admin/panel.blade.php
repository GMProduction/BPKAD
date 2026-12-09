{{--
    Panel/kartu admin.
    <x-admin.panel judul="Dokumen" deskripsi="Keterangan singkat">
        <x-slot:aksi> ...tombol... </x-slot:aksi>
        ...isi...
    </x-admin.panel>
    Props: judul, deskripsi, ikon (opsional), tanpaJarak (isi tanpa padding, mis. untuk tabel penuh)
--}}
@props(['judul' => null, 'deskripsi' => null, 'ikon' => null, 'tanpaJarak' => false])
<section {{ $attributes->merge(['class' => 'adm-panel']) }}>
    @if ($judul || isset($aksi))
        <header class="adm-panel__kepala">
            <div class="adm-panel__judul">
                @if ($ikon)
                    <span class="adm-panel__ikon" aria-hidden="true"><span class="material-symbols-outlined">{{ $ikon }}</span></span>
                @endif
                <div>
                    @if ($judul)<h2>{{ $judul }}</h2>@endif
                    @if ($deskripsi)<p>{{ $deskripsi }}</p>@endif
                </div>
            </div>
            @isset($aksi)
                <div class="adm-panel__aksi">{{ $aksi }}</div>
            @endisset
        </header>
    @endif
    <div class="{{ $tanpaJarak ? 'adm-panel__isi adm-panel__isi--rapat' : 'adm-panel__isi' }}">
        {{ $slot }}
    </div>
</section>
