{{-- Berita utama. Parameter: $article --}}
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
        260,
    );
@endphp
<article class="kb-utama">
    <a href="{{ route('article.detail', [$article->slug]) }}" tabindex="-1" aria-hidden="true">
        @include('partials.berita.thumb', ['article' => $article, 'tanggal' => $tanggal])
    </a>
    <div class="kb-utama-isi">
        <span class="kb-label">Berita Utama</span>
        @if ($tanggal)
            <span class="kb-meta">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="16" rx="2" />
                    <path d="M16 3v4M8 3v4M3 10h18" />
                </svg>
                <time datetime="{{ $article->date }}">{{ $tanggal }}</time>
            </span>
        @endif
        <h2><a href="{{ route('article.detail', [$article->slug]) }}">{{ $article->title }}</a></h2>
        @if ($ringkasan)
            <p class="kb-ringkasan">{{ $ringkasan }}</p>
        @endif
        <a class="kb-tombol" href="{{ route('article.detail', [$article->slug]) }}">
            Baca Selengkapnya <span aria-hidden="true">&rarr;</span>
            <span class="sr-only">: {{ $article->title }}</span>
        </a>
    </div>
</article>
