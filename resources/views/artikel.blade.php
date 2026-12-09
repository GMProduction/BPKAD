@extends('base')

@section('css')

    <style>
        #slider {
            opacity: 1;
            transition: opacity 1s;
        }

        #slider.fadeOut {
            opacity: 0;
        }
    </style>
@endsection

@section('content')
    <div class="page-content">
        <div class="background-overlay">
            <div class="overlay-text">
                <a class="font-bold text-white  text-4xl">Artikel </a> <a class="font-bold text-4xl text-white">BPKAD</a>
                <br>
                <a class="sm:font-bold text-white sm:text-md text-md font-light">Artikel terbaru dari kami</a>
            </div>
        </div>
        <img class="background-image" src="{{ asset('assets/local/artikel.png') }}" alt="" />
    </div>

    <section class="py-12 px-4 sm:px-10 bg-white mt-16 mb-16">
        <div class="kb-wrap">
            @if ($firstarticle)
                @include('partials.berita.utama', ['article' => $firstarticle])
            @endif

            <h2 class="kb-subjudul">Berita Lainnya</h2>
            <div class="kb-grid" id="article-container" aria-live="polite">
                @foreach ($articles as $article)
                    @include('partials.berita.kartu', ['article' => $article])
                @endforeach
            </div>

            <div class="kb-aksi">
                <a href="{{ route('articles.load_more') }}" role="button" id="load-more" class="kb-tombol-garis"
                    data-offset="{{ count($articles) + ($firstarticle ? 1 : 0) }}">
                    Muat Lebih Banyak
                </a>
            </div>
        </div>
    </section>
@endsection

@section('morejs')
    <script>
        (function() {
            const button = document.getElementById('load-more');
            const container = document.getElementById('article-container');
            if (!button || !container) return;

            const detailBase = @json(url('artikel/detail'));
            const assetBase = @json(rtrim(asset('/'), '/'));
            const endpoint = @json(route('articles.load_more'));
            const perPage = 6;
            let loading = false;

            const ICON_KALENDER =
                '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>';
            const ICON_KORAN =
                '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h13a1 1 0 0 1 1 1v12a2 2 0 0 0 2 2H6a2 2 0 0 1-2-2V5z"/><path d="M18 9h2v9a2 2 0 0 1-2 2"/><path d="M7 9h8M7 13h8M7 17h5"/></svg>';

            function el(tag, cls, text) {
                const e = document.createElement(tag);
                if (cls) e.className = cls;
                if (text != null) e.textContent = text;
                return e;
            }

            function coverUrl(cover) {
                if (!cover) return '';
                if (/^https?:\/\//i.test(cover)) return cover;
                return assetBase + '/' + String(cover).replace(/^\/+/, '');
            }

            function formatTanggal(value) {
                if (!value) return '';
                const d = new Date(String(value).slice(0, 10) + 'T00:00:00');
                if (isNaN(d)) return '';
                return d.toLocaleDateString('id-ID', {
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric'
                });
            }

            function ringkasan(html, max) {
                const text = (new DOMParser().parseFromString(String(html || ''), 'text/html').body.textContent || '')
                    .replace(/\s+/g, ' ').trim();
                return text.length > max ? text.slice(0, max).trimEnd() + '...' : text;
            }

            // Sama dengan partials/berita/kartu.blade.php
            function buatKartu(article) {
                const tanggal = formatTanggal(article.date);
                const link = el('a', 'kb-kartu');
                link.href = detailBase + '/' + encodeURIComponent(article.slug);

                const thumb = el('div', 'kb-thumb');
                const sampul = el('div', 'kb-sampul');
                sampul.setAttribute('aria-hidden', 'true');
                sampul.innerHTML = ICON_KORAN;
                sampul.appendChild(el('span', 'kb-sampul-nama', 'BPKAD Surakarta'));
                sampul.appendChild(el('span', 'kb-sampul-tanggal', 'Berita & Informasi'));
                thumb.appendChild(sampul);

                const src = coverUrl(article.cover);
                if (src) {
                    const img = document.createElement('img');
                    img.loading = 'lazy';
                    img.alt = article.title || '';
                    img.setAttribute('data-no-fallback', '');
                    img.onerror = function() {
                        this.remove();
                    };
                    img.src = src;
                    thumb.appendChild(img);
                }
                link.appendChild(thumb);

                const isi = el('div', 'kb-kartu-isi');
                if (tanggal) {
                    const meta = el('span', 'kb-meta');
                    meta.innerHTML = ICON_KALENDER;
                    const time = el('time', null, tanggal);
                    time.setAttribute('datetime', String(article.date).slice(0, 10));
                    meta.appendChild(time);
                    isi.appendChild(meta);
                }
                isi.appendChild(el('h3', null, article.title || ''));
                const r = ringkasan(article.description, 140);
                if (r) isi.appendChild(el('p', 'kb-ringkasan', r));
                const baca = el('span', 'kb-baca', 'Baca selengkapnya →');
                baca.setAttribute('aria-hidden', 'true');
                isi.appendChild(baca);
                link.appendChild(isi);
                return link;
            }

            function buatSkeleton() {
                const card = el('div', 'kb-kartu kb-skeleton');
                card.setAttribute('aria-hidden', 'true');
                card.appendChild(el('div', 'kb-thumb'));
                const isi = el('div', 'kb-kartu-isi');
                isi.appendChild(el('div', 'kb-garis-sk pendek'));
                isi.appendChild(el('div', 'kb-garis-sk'));
                isi.appendChild(el('div', 'kb-garis-sk sedang'));
                card.appendChild(isi);
                return card;
            }

            function selesai(text) {
                button.textContent = text;
                button.setAttribute('aria-disabled', 'true');
            }

            button.addEventListener('click', function(e) {
                e.preventDefault();
                if (loading || button.getAttribute('aria-disabled') === 'true') return;
                loading = true;

                const offset = parseInt(button.getAttribute('data-offset'), 10) || 0;
                const labelAwal = button.textContent;
                button.textContent = 'Memuat...';

                const skeletons = [];
                for (let i = 0; i < 3; i++) {
                    const sk = buatSkeleton();
                    skeletons.push(sk);
                    container.appendChild(sk);
                }

                fetch(endpoint + '?offset=' + offset, {
                        headers: {
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('HTTP ' + response.status);
                        return response.json();
                    })
                    .then(data => {
                        skeletons.forEach(sk => sk.remove());
                        data.forEach(article => container.appendChild(buatKartu(article)));
                        button.setAttribute('data-offset', offset + data.length);

                        if (data.length < perPage) {
                            selesai('Semua berita sudah ditampilkan');
                        } else {
                            button.textContent = labelAwal;
                        }
                    })
                    .catch(() => {
                        skeletons.forEach(sk => sk.remove());
                        button.textContent = 'Gagal memuat, coba lagi';
                    })
                    .finally(() => {
                        loading = false;
                    });
            });
        })();
    </script>
@endsection
