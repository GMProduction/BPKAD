@extends('base')

@section('css')
    <style>
        .faq-wrap {
            max-width: 960px;
            margin: 0 auto;
        }

        /* ---------- Pencarian ---------- */
        .faq-alat {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .faq-cari {
            position: relative;
            flex: 1 1 280px;
            max-width: 420px;
        }

        .faq-cari svg {
            position: absolute;
            left: 13px;
            top: 50%;
            width: 16px;
            height: 16px;
            transform: translateY(-50%);
            color: #94a3b8;
            pointer-events: none;
        }

        .faq-cari input {
            width: 100%;
            padding: 9px 14px 9px 38px;
            border: 1px solid #d5dbe3;
            border-radius: 10px;
            font-size: 14px;
            background: #fff;
            outline: none;
        }

        .faq-cari input:focus {
            border-color: #ff4400;
            box-shadow: 0 0 0 3px rgba(255, 68, 0, .15);
        }

        .faq-jumlah {
            font-size: 13px;
            color: #64748b;
        }

        /* ---------- Daftar pertanyaan ---------- */
        .faq-daftar {
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            overflow: hidden;
            background: #fff;
        }

        .faq-item+.faq-item {
            border-top: 1px solid #eef0f3;
        }

        .faq-item summary {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 18px;
            cursor: pointer;
            list-style: none;
            font-size: 15px;
            font-weight: 500;
            color: #1f2937;
            transition: background .15s ease;
        }

        .faq-item summary::-webkit-details-marker {
            display: none;
        }

        .faq-item summary:hover {
            background: #fff7f3;
        }

        .faq-item summary:focus-visible {
            outline: 3px solid #ffbf00;
            outline-offset: -3px;
        }

        .faq-no {
            flex: none;
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f9;
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            transition: background .15s ease, color .15s ease;
        }

        .faq-tanya {
            flex: 1;
            line-height: 1.45;
        }

        .faq-panah {
            flex: none;
            width: 18px;
            height: 18px;
            color: #94a3b8;
            transition: transform .2s ease, color .2s ease;
        }

        /* Saat terbuka */
        .faq-item[open] {
            background: #fffbf9;
        }

        .faq-item[open] summary {
            color: #0b3a6e;
            font-weight: 600;
        }

        .faq-item[open] .faq-no {
            background: #ff4400;
            color: #fff;
        }

        .faq-item[open] .faq-panah {
            transform: rotate(180deg);
            color: #ff4400;
        }

        .faq-jawab {
            padding: 0 18px 16px 60px;
            font-size: 14.5px;
            line-height: 1.7;
            color: #374151;
            white-space: pre-line;
        }

        .faq-kosong {
            padding: 28px 16px;
            text-align: center;
            color: #64748b;
            font-size: 14px;
        }

        @media (max-width: 640px) {
            .faq-item summary {
                padding: 12px 14px;
                gap: 10px;
                font-size: 14.5px;
            }

            .faq-jawab {
                padding: 0 14px 14px 14px;
            }

            .faq-cari {
                max-width: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .faq-item summary,
            .faq-panah,
            .faq-no {
                transition: none;
            }
        }
    </style>
@endsection

@section('content')
    <x-page-headerfaq>
        <a class="font-bold text-white  text-4xl">FAQ </a> <br>
        <a class="font-bold text-white">(Frequently Asked Questions / Tanya Jawab Umum)</a>
    </x-page-headerfaq>

    <x-panel-content title="FAQ">
        <div class="faq-wrap">
            @if (count($data))
                <div class="faq-alat">
                    <label class="faq-cari">
                        <span class="sr-only">Cari pertanyaan</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                            stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-3.5-3.5" />
                        </svg>
                        <input type="search" id="faqCari" placeholder="Cari pertanyaan..." autocomplete="off">
                    </label>
                    <span class="faq-jumlah" id="faqJumlah" aria-live="polite">{{ count($data) }} pertanyaan</span>
                </div>

                <div class="faq-daftar" id="faqDaftar">
                    @foreach ($data as $d)
                        <details class="faq-item">
                            <summary>
                                <span class="faq-no" aria-hidden="true">{{ $loop->iteration }}</span>
                                <span class="faq-tanya">{{ $d->question }}</span>
                                <svg class="faq-panah" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </summary>
                            <div class="faq-jawab">{{ $d->answer }}</div>
                        </details>
                    @endforeach
                    <p class="faq-kosong" id="faqKosong" hidden>Pertanyaan tidak ditemukan. Coba kata kunci lain.</p>
                </div>
            @else
                <p class="faq-kosong">Belum ada pertanyaan.</p>
            @endif
        </div>
    </x-panel-content>
@endsection

@section('morejs')
    <script>
        (function() {
            const input = document.getElementById('faqCari');
            if (!input) return;
            const items = Array.from(document.querySelectorAll('#faqDaftar .faq-item'));
            const jumlah = document.getElementById('faqJumlah');
            const kosong = document.getElementById('faqKosong');
            const total = items.length;

            input.addEventListener('input', function() {
                const q = input.value.trim().toLowerCase();
                let tampil = 0;
                items.forEach((item) => {
                    const cocok = !q || item.textContent.toLowerCase().includes(q);
                    item.hidden = !cocok;
                    if (cocok) tampil++;
                });
                kosong.hidden = tampil > 0;
                jumlah.textContent = q ? tampil + ' dari ' + total + ' pertanyaan' : total + ' pertanyaan';
            });
        })();
    </script>
@endsection
