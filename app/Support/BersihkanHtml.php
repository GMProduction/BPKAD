<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMXPath;

/**
 * Penyaring HTML sederhana untuk isi artikel dari editor (Summernote).
 * - Membuang elemen berbahaya: script, style, object, embed, form, input, dll.
 * - Membuang atribut event (onclick, onerror, ...) dan atribut style yang memuat expression/url(javascript:).
 * - Membuang tautan/sumber berbahaya (javascript:, vbscript:, data: selain gambar).
 * - <iframe> hanya diizinkan dari YouTube & Google Maps/Drive.
 * Tidak memerlukan paket tambahan (memakai DOMDocument bawaan PHP).
 */
class BersihkanHtml
{
    private const ELEMEN_DIBUANG = [
        'script', 'style', 'object', 'embed', 'applet', 'form', 'input', 'button', 'select', 'textarea',
        'meta', 'link', 'base', 'frame', 'frameset', 'svg', 'math', 'template', 'noscript',
    ];

    private const IFRAME_DIIZINKAN = [
        'www.youtube.com', 'youtube.com', 'www.youtube-nocookie.com', 'player.vimeo.com',
        'www.google.com', 'maps.google.com', 'drive.google.com', 'docs.google.com',
    ];

    public static function bersihkan(?string $html): string
    {
        $html = (string) $html;
        if (trim($html) === '') {
            return '';
        }

        // Buang komentar Microsoft Word, style internal, dan XML debris
        $html = (string) preg_replace('/<!--\[if[\s\S]*?<!\[endif\]-->/i', '', $html);
        $html = (string) preg_replace('/<!--[\s\S]*?-->/', '', $html);
        $html = (string) preg_replace('/<style[\s\S]*?<\/style>/i', '', $html);
        $html = (string) preg_replace('/<xml[\s\S]*?<\/xml>/i', '', $html);

        $dom = new DOMDocument('1.0', 'UTF-8');
        $lama = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8"><div id="__akar">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($lama);

        $xpath = new DOMXPath($dom);

        // 1. Buang elemen berbahaya beserta isinya
        foreach (self::ELEMEN_DIBUANG as $tag) {
            foreach (iterator_to_array($dom->getElementsByTagName($tag)) as $el) {
                $el->parentNode?->removeChild($el);
            }
        }

        // 2. iframe hanya dari sumber tepercaya
        foreach (iterator_to_array($dom->getElementsByTagName('iframe')) as $el) {
            $host = strtolower((string) parse_url((string) $el->getAttribute('src'), PHP_URL_HOST));
            if (!in_array($host, self::IFRAME_DIIZINKAN, true)) {
                $el->parentNode?->removeChild($el);
            }
        }

        // 3. Atribut berbahaya
        foreach ($xpath->query('//*') as $el) {
            if (!$el instanceof DOMElement) continue;
            foreach (iterator_to_array($el->attributes) as $attr) {
                $nama = strtolower($attr->name);
                $nilai = trim(html_entity_decode($attr->value, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $nilaiRapat = strtolower(preg_replace('/[\s\x00-\x1f]+/', '', $nilai));

                if (str_starts_with($nama, 'on') || in_array($nama, ['formaction', 'srcdoc'], true)) {
                    $el->removeAttribute($attr->name);
                    continue;
                }
                if (in_array($nama, ['href', 'src', 'action', 'xlink:href', 'poster', 'background', 'data'], true)) {
                    $aman = preg_match('#^(https?:|mailto:|tel:|/|\#|\.\.?/)#', $nilaiRapat)
                        || preg_match('#^data:image/(png|jpe?g|gif|webp);base64,#', $nilaiRapat)
                        || !preg_match('#^[a-z][a-z0-9+.\-]*:#', $nilaiRapat); // tautan relatif tanpa skema
                    if (!$aman) {
                        $el->removeAttribute($attr->name);
                    }
                    continue;
                }
                if ($nama === 'style' && preg_match('/expression\s*\(|javascript:|url\s*\(\s*[\'"]?\s*(javascript|vbscript|data:(?!image))/i', $nilai)) {
                    $el->removeAttribute($attr->name);
                }
            }
            // tautan keluar dibuka aman
            if (strtolower($el->tagName) === 'a' && $el->getAttribute('target') === '_blank') {
                $el->setAttribute('rel', 'noopener noreferrer');
            }
        }

        $akar = $dom->getElementById('__akar');
        $hasil = '';
        foreach ($akar ? iterator_to_array($akar->childNodes) : [] as $node) {
            $hasil .= $dom->saveHTML($node);
        }
        return $hasil;
    }
}
