{{--
    Tabel dokumen per tahun (dipakai tab Serta Merta / Setiap Saat / Dikecualikan & halaman Informasi Berkala).
    Parameter: $idTabel, $data (InformationDetail + information_category), $jenis (opsional, untuk modal ubah)
--}}
@php $tahunIni = (int) now()->format('Y'); @endphp
<table class="adm-tabel" id="{{ $idTabel }}">
    <thead>
        <tr>
            <th class="adm-kol-no">#</th>
            <th>Nama Informasi</th>
            <th>Tahun</th>
            <th>Lampiran</th>
            <th class="adm-kol-aksi">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $v)
            <tr>
                <td class="adm-kol-no">{{ $loop->iteration }}</td>
                <td class="adm-tabel__nama">{{ $v->information_category->name ?? '-' }}</td>
                <td data-order="{{ $v->year }}">
                    @if ((int) $v->year > $tahunIni)
                        <x-admin.lencana warna="merah" ikon="error" title="Tahun melebihi tahun berjalan — perbaiki lewat tombol Ubah">{{ $v->year }}</x-admin.lencana>
                    @else
                        <x-admin.lencana warna="abu">{{ $v->year }}</x-admin.lencana>
                    @endif
                </td>
                <td>
                    <a href="{{ $v->target }}" target="_blank" rel="noopener" class="text-decoration-none">
                        @if ((int) $v->type === 1)
                            <x-admin.lencana warna="merah" ikon="picture_as_pdf">PDF</x-admin.lencana>
                        @else
                            <x-admin.lencana warna="biru" ikon="link">Link</x-admin.lencana>
                        @endif
                        <span class="visually-hidden">(membuka tab baru)</span>
                    </a>
                </td>
                <td class="adm-kol-aksi">
                    <x-admin.tombol varian="hantu" ukuran="kecil" ikon="edit" hanya-ikon
                        label="Ubah {{ $v->information_category->name ?? 'dokumen' }} {{ $v->year }}"
                        class="btn-edit" data-id="{{ $v->id }}" data-jenis="{{ $jenis ?? '' }}"
                        data-type="{{ $v->type }}" data-link="{{ $v->target }}"
                        data-category="{{ $v->information_category_id }}" data-year="{{ $v->year }}" />
                    <x-admin.tombol varian="hantu-bahaya" ukuran="kecil" ikon="delete" hanya-ikon
                        label="Hapus {{ $v->information_category->name ?? 'dokumen' }} {{ $v->year }}"
                        class="btn-hapus-detail btn-delete" data-id="{{ $v->id }}" />
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
