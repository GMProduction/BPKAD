{{--
    Gambar artikel 16:9. Jika cover kosong atau gagal dimuat (404),
    yang tampil adalah sampul otomatis bergaya BPKAD (bukan ikon "tidak ada gambar").
    Parameter: $article, $tanggal (string tanggal terformat)
--}}
<div class="kb-thumb">
    <div class="kb-sampul" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
            stroke-linejoin="round">
            <path d="M4 5h13a1 1 0 0 1 1 1v12a2 2 0 0 0 2 2H6a2 2 0 0 1-2-2V5z" />
            <path d="M18 9h2v9a2 2 0 0 1-2 2" />
            <path d="M7 9h8M7 13h8M7 17h5" />
        </svg>
        <span class="kb-sampul-nama">BPKAD Surakarta</span>
        <span class="kb-sampul-tanggal">Berita &amp; Informasi</span>
    </div>
    @if (!empty($article->cover))
        <img src="{{ asset($article->cover) }}" alt="{{ $article->title }}" loading="lazy" data-no-fallback
            onerror="this.remove()">
    @endif
</div>
