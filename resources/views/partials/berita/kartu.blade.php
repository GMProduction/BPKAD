{{-- Kartu berita. Parameter: $article --}}
@php
    // Siapkan tanggal (bahasa Indonesia) & ringkasan teks polos dari isi artikel
    $tanggal = '';
    try {
        $tanggal = $article->date ? \Carbon\Carbon::parse($article->date)->translatedFormat('d F Y') : '';
    } catch (\Throwable $e) {
        $tanggal = '';
    }
    $ringkasan = \Illuminate\Support\Str::limit(
        trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $article->description), ENT_QUOTES, 'UTF-8'))),
        140,
    );
@endphp
<a class="kb-kartu" href="{{ route('article.detail', [$article->slug]) }}">
    @include('partials.berita.thumb', ['article' => $article, 'tanggal' => $tanggal])
    <div class="kb-kartu-isi">
        @if ($tanggal)
            <span class="kb-meta">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="16" rx="2" />
                    <path d="M16 3v4M8 3v4M3 10h18" />
                </svg>
                <time datetime="{{ $article->date }}">{{ $tanggal }}</time>
            </span>
        @endif
        <h3>{{ $article->title }}</h3>
        @if ($ringkasan)
            <p class="kb-ringkasan">{{ $ringkasan }}</p>
        @endif
        <span class="kb-baca" aria-hidden="true">Baca selengkapnya &rarr;</span>
    </div>
</a>
