/*!
 * Toolbar Aksesibilitas BPKAD Kota Surakarta
 * - Tanpa dependensi, berbahasa Indonesia, disimpan lokal (tidak bergantung CDN).
 * - Fitur: pembaca teks (text-to-speech), ukuran teks, kontras, skala abu-abu,
 *   saturasi, font mudah dibaca, jarak huruf, tinggi baris, rata kiri,
 *   sorot tautan, sorot judul, kursor besar, panduan baca, sembunyikan gambar,
 *   hentikan animasi.
 * - Pintasan keyboard: Alt + A untuk membuka/menutup menu.
 * - Pengaturan diingat per-browser (localStorage).
 */
(function () {
    "use strict";

    if (window.__bpkadAcc) return;
    window.__bpkadAcc = true;

    var STORAGE_KEY = "bpkad-aksesibilitas";
    var HOST_ID = "bpkad-acc";
    var docEl = document.documentElement;

    var script = document.currentScript;
    var statementUrl = (script && script.getAttribute("data-statement-url")) || "";
    var mainSelector = (script && script.getAttribute("data-main")) || "#konten-utama";

    /* ------------------------------------------------------------------
     * State
     * ------------------------------------------------------------------ */
    var DEFAULTS = {
        fontScale: 0,       // -2..5 (langkah 10%)
        contrast: 0,        // 0 normal, 1 gelap, 2 terang, 3 invert
        saturation: 0,      // 0 normal, 1 rendah, 2 tinggi, 3 abu-abu
        readableFont: false,
        letterSpacing: 0,   // 0..2
        lineHeight: 0,      // 0..2
        alignLeft: false,
        highlightLinks: false,
        highlightHeadings: false,
        bigCursor: false,
        readingGuide: false,
        hideImages: false,
        stopAnimations: false,
        ttsRate: 1
    };

    var state = load();

    function load() {
        var s = {};
        try {
            var raw = window.localStorage.getItem(STORAGE_KEY);
            if (raw) s = JSON.parse(raw) || {};
        } catch (e) { s = {}; }
        var out = {};
        for (var k in DEFAULTS) out[k] = (k in s) ? s[k] : DEFAULTS[k];
        return out;
    }

    function save() {
        try { window.localStorage.setItem(STORAGE_KEY, JSON.stringify(state)); } catch (e) { /* abaikan */ }
    }

    /* ------------------------------------------------------------------
     * CSS halaman (diterapkan lewat class pada <html>)
     * ------------------------------------------------------------------ */
    var NOT_ACC = ":not(#" + HOST_ID + ")";
    var ALL = "body *" + NOT_ACC;
    var ICONS = ":not(.material-icons):not(.material-symbols-outlined):not(.material-icons-outlined):not([class*='fa-']):not(i)";

    var cursorSvg = "data:image/svg+xml;utf8," + encodeURIComponent(
        '<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48">' +
        '<path d="M6 3 L6 39 L15 30 L21 44 L28 41 L22 27 L35 27 Z" fill="#000" stroke="#fff" stroke-width="3" stroke-linejoin="round"/></svg>'
    );

    var pageCss = [
        // Filter warna: diterapkan ke anak langsung body, kecuali toolbar
        "html.acc-filter body > *" + NOT_ACC + "{filter:var(--acc-filter) !important;}",

        // Kontras gelap
        "html.acc-kontras-gelap body, html.acc-kontras-gelap " + ALL + "{background-color:#000 !important;color:#fff !important;border-color:#fff !important;box-shadow:none !important;text-shadow:none !important;}",
        "html.acc-kontras-gelap a, html.acc-kontras-gelap a *{color:#ffeb3b !important;}",
        "html.acc-kontras-gelap button, html.acc-kontras-gelap input, html.acc-kontras-gelap select, html.acc-kontras-gelap textarea{border:1px solid #fff !important;}",

        // Kontras terang
        "html.acc-kontras-terang body, html.acc-kontras-terang " + ALL + "{background-color:#fff !important;color:#000 !important;border-color:#000 !important;box-shadow:none !important;text-shadow:none !important;}",
        "html.acc-kontras-terang a, html.acc-kontras-terang a *{color:#0000b3 !important;}",
        "html.acc-kontras-terang button, html.acc-kontras-terang input, html.acc-kontras-terang select, html.acc-kontras-terang textarea{border:1px solid #000 !important;}",

        // Font mudah dibaca
        "html.acc-font-baca " + ALL + ICONS + "{font-family:Verdana, Tahoma, Arial, sans-serif !important;}",

        // Jarak huruf
        "html.acc-jarak-1 " + ALL + "{letter-spacing:.06em !important;word-spacing:.12em !important;}",
        "html.acc-jarak-2 " + ALL + "{letter-spacing:.12em !important;word-spacing:.2em !important;}",

        // Tinggi baris
        "html.acc-baris-1 " + ALL + "{line-height:1.8 !important;}",
        "html.acc-baris-2 " + ALL + "{line-height:2.2 !important;}",

        // Rata kiri
        "html.acc-rata-kiri " + ALL + "{text-align:left !important;}",

        // Sorot tautan
        "html.acc-sorot-tautan a, html.acc-sorot-tautan button, html.acc-sorot-tautan [role=button]{outline:3px solid #ff9800 !important;outline-offset:2px !important;text-decoration:underline !important;}",

        // Sorot judul
        "html.acc-sorot-judul h1, html.acc-sorot-judul h2, html.acc-sorot-judul h3, html.acc-sorot-judul h4, html.acc-sorot-judul h5, html.acc-sorot-judul h6{outline:3px dashed #2196f3 !important;outline-offset:3px !important;}",

        // Kursor besar
        "html.acc-kursor, html.acc-kursor *{cursor:url(\"" + cursorSvg + "\") 6 3, auto !important;}",

        // Sembunyikan gambar
        "html.acc-tanpa-gambar img, html.acc-tanpa-gambar video, html.acc-tanpa-gambar picture{visibility:hidden !important;}",
        "html.acc-tanpa-gambar " + ALL + "{background-image:none !important;}",

        // Hentikan animasi
        "html.acc-tanpa-animasi *, html.acc-tanpa-animasi *::before, html.acc-tanpa-animasi *::after{animation:none !important;transition:none !important;scroll-behavior:auto !important;}",
        "html.acc-tanpa-animasi [data-aos]{opacity:1 !important;transform:none !important;}",

        // Elemen yang sedang dibacakan
        ".acc-sedang-dibaca{outline:3px solid #e91e63 !important;outline-offset:2px !important;background-color:rgba(255,235,59,.35) !important;}",
        "html.acc-mode-baca p:hover, html.acc-mode-baca li:hover, html.acc-mode-baca a:hover, html.acc-mode-baca button:hover, html.acc-mode-baca h1:hover, html.acc-mode-baca h2:hover, html.acc-mode-baca h3:hover, html.acc-mode-baca h4:hover, html.acc-mode-baca td:hover, html.acc-mode-baca th:hover, html.acc-mode-baca img:hover{outline:2px dotted #e91e63;cursor:help;}"
    ].join("\n");

    function injectPageCss() {
        var st = document.createElement("style");
        st.id = "bpkad-acc-page-css";
        st.textContent = pageCss;
        (document.head || docEl).appendChild(st);
    }

    /* ------------------------------------------------------------------
     * Ukuran teks (skala nilai px tiap elemen, ikut konten yang dimuat belakangan)
     * ------------------------------------------------------------------ */
    var fontOriginals = new Map(); // el -> {inline, priority}
    var SKIP_TAGS = { SCRIPT: 1, STYLE: 1, NOSCRIPT: 1, BR: 1, IFRAME: 1, SVG: 1, PATH: 1, IMG: 1, VIDEO: 1, CANVAS: 1, META: 1, LINK: 1 };

    function restoreFonts() {
        fontOriginals.forEach(function (orig, el) {
            if (orig.inline) el.style.setProperty("font-size", orig.inline, orig.priority);
            else el.style.removeProperty("font-size");
        });
        fontOriginals.clear();
    }

    function applyFontScale() {
        restoreFonts();
        var scale = 1 + state.fontScale * 0.1;
        if (scale === 1 || !document.body) return;

        var els = document.body.getElementsByTagName("*");
        var list = [];
        for (var i = 0; i < els.length; i++) {
            var el = els[i];
            if (SKIP_TAGS[el.tagName.toUpperCase()] || el.id === HOST_ID) continue;
            var size = parseFloat(window.getComputedStyle(el).fontSize);
            if (size) list.push([el, size]);
        }
        // Ukur semua dulu, baru ubah, supaya ukuran turunan tidak terhitung dua kali
        for (var j = 0; j < list.length; j++) {
            var e = list[j][0];
            fontOriginals.set(e, {
                inline: e.style.getPropertyValue("font-size"),
                priority: e.style.getPropertyPriority("font-size")
            });
            e.style.setProperty("font-size", (list[j][1] * scale).toFixed(2) + "px", "important");
        }
    }

    var mutationTimer = null;
    function watchDom() {
        if (!window.MutationObserver || !document.body) return;
        new MutationObserver(function (records) {
            if (state.fontScale === 0) return;
            for (var i = 0; i < records.length; i++) {
                var t = records[i].target;
                if (t && t.id === HOST_ID) return;
            }
            clearTimeout(mutationTimer);
            mutationTimer = setTimeout(applyFontScale, 300);
        }).observe(document.body, { childList: true, subtree: true });
    }

    /* ------------------------------------------------------------------
     * Terapkan state ke halaman
     * ------------------------------------------------------------------ */
    function setClass(name, on) {
        if (on) docEl.classList.add(name);
        else docEl.classList.remove(name);
    }

    function applyAll() {
        var filters = [];
        if (state.contrast === 3) filters.push("invert(1) hue-rotate(180deg)");
        if (state.saturation === 1) filters.push("saturate(0.4)");
        if (state.saturation === 2) filters.push("saturate(2)");
        if (state.saturation === 3) filters.push("grayscale(1)");
        if (filters.length) {
            docEl.style.setProperty("--acc-filter", filters.join(" "));
            setClass("acc-filter", true);
        } else {
            docEl.style.removeProperty("--acc-filter");
            setClass("acc-filter", false);
        }

        setClass("acc-kontras-gelap", state.contrast === 1);
        setClass("acc-kontras-terang", state.contrast === 2);
        setClass("acc-font-baca", state.readableFont);
        setClass("acc-jarak-1", state.letterSpacing === 1);
        setClass("acc-jarak-2", state.letterSpacing === 2);
        setClass("acc-baris-1", state.lineHeight === 1);
        setClass("acc-baris-2", state.lineHeight === 2);
        setClass("acc-rata-kiri", state.alignLeft);
        setClass("acc-sorot-tautan", state.highlightLinks);
        setClass("acc-sorot-judul", state.highlightHeadings);
        setClass("acc-kursor", state.bigCursor);
        setClass("acc-tanpa-gambar", state.hideImages);
        setClass("acc-tanpa-animasi", state.stopAnimations);

        applyFontScale();
        applyAnimationPause();
        if (ui.guide) ui.guide.hidden = !state.readingGuide;
        updateUi();
    }

    function applyAnimationPause() {
        if (!state.stopAnimations) return;
        try {
            if (window.jQuery && window.jQuery.fn && window.jQuery.fn.slick) {
                window.jQuery(".slick-initialized").slick("slickPause");
            }
        } catch (e) { /* abaikan */ }
        var vids = document.querySelectorAll("video");
        for (var i = 0; i < vids.length; i++) {
            if (vids[i].autoplay) { try { vids[i].pause(); } catch (e) { } }
        }
    }

    /* ------------------------------------------------------------------
     * Pembaca teks (Text-to-Speech)
     * ------------------------------------------------------------------ */
    var synth = window.speechSynthesis || null;
    var tts = {
        queue: [],
        speaking: false,
        paused: false,
        clickMode: false,
        currentEl: null,
        lastClicked: null,
        lastClickedAt: 0
    };

    function pickVoice() {
        if (!synth) return null;
        var voices = synth.getVoices() || [];
        var id = null;
        for (var i = 0; i < voices.length; i++) {
            var l = (voices[i].lang || "").toLowerCase().replace("_", "-");
            if (l === "id-id" || l.indexOf("id") === 0 || l.indexOf("in-") === 0) {
                if (!id || /google|online|natural/i.test(voices[i].name)) id = voices[i];
            }
        }
        return id;
    }

    function splitText(text) {
        text = (text || "").replace(/\s+/g, " ").trim();
        if (!text) return [];
        // Pecah per kalimat lalu gabung sampai ±200 karakter (menghindari batas durasi Chrome)
        var parts = text.match(/[^.!?;:]+[.!?;:]*\s*/g) || [text];
        var chunks = [], buf = "";
        for (var i = 0; i < parts.length; i++) {
            var p = parts[i];
            while (p.length > 220) {
                var cut = p.lastIndexOf(" ", 200);
                if (cut < 50) cut = 200;
                if (buf) { chunks.push(buf.trim()); buf = ""; }
                chunks.push(p.slice(0, cut).trim());
                p = p.slice(cut);
            }
            if ((buf + p).length > 200 && buf) { chunks.push(buf.trim()); buf = ""; }
            buf += p;
        }
        if (buf.trim()) chunks.push(buf.trim());
        return chunks;
    }

    function speak(text, el) {
        if (!synth) {
            announce("Maaf, browser ini tidak mendukung pembaca teks.");
            return;
        }
        stopSpeech(true);
        tts.queue = splitText(text);
        if (!tts.queue.length) {
            announce("Tidak ada teks untuk dibacakan.");
            return;
        }
        markReading(el || null);
        tts.speaking = true;
        tts.paused = false;
        speakNext();
        updateUi();
    }

    function speakNext() {
        if (!tts.queue.length) { finishSpeech(); return; }
        var u = new SpeechSynthesisUtterance(tts.queue.shift());
        u.lang = "id-ID";
        var v = pickVoice();
        if (v) u.voice = v;
        u.rate = state.ttsRate;
        u.onend = function () { if (tts.speaking && !tts.paused) speakNext(); };
        u.onerror = function (ev) {
            if (ev && (ev.error === "interrupted" || ev.error === "canceled")) return;
            finishSpeech();
        };
        synth.speak(u);
    }

    function finishSpeech() {
        tts.speaking = false;
        tts.paused = false;
        tts.queue = [];
        markReading(null);
        updateUi();
    }

    function stopSpeech(silent) {
        if (synth) synth.cancel();
        tts.queue = [];
        tts.speaking = false;
        tts.paused = false;
        markReading(null);
        if (!silent) updateUi();
    }

    function togglePause() {
        if (!synth || !tts.speaking) return;
        if (tts.paused) { synth.resume(); tts.paused = false; }
        else { synth.pause(); tts.paused = true; }
        updateUi();
    }

    function markReading(el) {
        if (tts.currentEl) tts.currentEl.classList.remove("acc-sedang-dibaca");
        tts.currentEl = el;
        if (el) el.classList.add("acc-sedang-dibaca");
    }

    function readableText(el) {
        if (!el) return "";
        if (el.tagName === "IMG") return el.getAttribute("alt") ? "Gambar: " + el.getAttribute("alt") : "";
        var label = el.getAttribute && (el.getAttribute("aria-label") || "");
        var txt = (el.innerText || el.textContent || "").trim();
        if (!txt && el.querySelector) {
            var img = el.querySelector("img[alt]");
            if (img) txt = img.getAttribute("alt");
        }
        if (!txt && (el.tagName === "INPUT" || el.tagName === "TEXTAREA")) {
            txt = el.value || el.getAttribute("placeholder") || "";
        }
        return label && !txt ? label : txt;
    }

    function readPage() {
        var sel = window.getSelection ? String(window.getSelection()).trim() : "";
        if (sel) { speak(sel, null); return; }
        var main = document.querySelector(mainSelector) || document.querySelector("main") || document.body;
        speak(readableText(main), null);
    }

    function isInteractive(el) {
        return !!(el && el.closest && el.closest("a[href], button, [role=button], summary, label"));
    }

    function onDocClickRead(e) {
        if (!tts.clickMode) return;
        var host = document.getElementById(HOST_ID);
        if (host && (e.target === host || host.contains(e.target))) return;
        var el = e.target;
        if (!el || el === document.body || el === docEl) return;
        if (el.closest && el.closest("input, textarea, select, [contenteditable]")) return;

        var interactive = el.closest && el.closest("a[href], button, [role=button], summary");
        var target = interactive ||
            (el.closest && el.closest("p, li, h1, h2, h3, h4, h5, h6, td, th, figcaption, blockquote, dt, dd, label, img")) ||
            el;

        // Klik dari keyboard (Enter/Spasi) tetap dijalankan normal
        if (e.detail === 0) return;

        // Tautan/tombol: klik pertama dibacakan, klik kedua (dalam 6 detik) menjalankan aksi
        if (interactive) {
            var now = Date.now();
            if (tts.lastClicked === interactive && now - tts.lastClickedAt < 6000) {
                tts.lastClicked = null;
                return;
            }
            tts.lastClicked = interactive;
            tts.lastClickedAt = now;
            e.preventDefault();
            e.stopPropagation();
        }
        var text = readableText(target);
        if (interactive && text) text += ". Klik sekali lagi untuk membuka.";
        speak(text, target);
    }

    function onDocFocusRead(e) {
        if (!tts.clickMode) return;
        var host = document.getElementById(HOST_ID);
        if (host && host.contains(e.target)) return;
        if (!isInteractive(e.target) && !(e.target.matches && e.target.matches("input, textarea, select"))) return;
        speak(readableText(e.target), e.target);
    }

    /* ------------------------------------------------------------------
     * Panduan baca (garis yang mengikuti kursor)
     * ------------------------------------------------------------------ */
    function onMouseMoveGuide(e) {
        if (!state.readingGuide || !ui.guide) return;
        ui.guide.style.top = (e.clientY - 6) + "px";
    }

    /* ------------------------------------------------------------------
     * UI (Shadow DOM agar gaya halaman tidak bentrok)
     * ------------------------------------------------------------------ */
    var ui = {};

    var ICON = {
        person: '<svg viewBox="0 0 24 24" width="30" height="30" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2a2 2 0 1 1 0 4 2 2 0 0 1 0-4zm9 7h-6v13h-2v-6h-2v6H9V9H3V7h18v2z"/></svg>',
        close: '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path fill="currentColor" d="M19 6.41 17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>'
    };

    var shadowCss = [
        ":host{all:initial;}",
        "*{box-sizing:border-box;font-family:Verdana,Tahoma,Arial,sans-serif;}",
        ".fab{position:fixed;right:16px;bottom:16px;z-index:2147483000;width:58px;height:58px;border-radius:50%;border:3px solid #fff;background:#0b4a8b;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(0,0,0,.35);}",
        ".fab:hover{background:#08386a;}",
        ".fab:focus-visible, button:focus-visible, a:focus-visible, select:focus-visible{outline:3px solid #ffbf00;outline-offset:2px;}",
        ".panel{position:fixed;right:16px;bottom:84px;z-index:2147483001;width:min(420px, calc(100vw - 32px));max-height:calc(100vh - 110px);overflow:auto;background:#fff;color:#111;border-radius:14px;box-shadow:0 10px 40px rgba(0,0,0,.35);font-size:15px;line-height:1.4;}",
        ".panel[hidden]{display:none;}",
        ".head{position:sticky;top:0;display:flex;align-items:center;justify-content:space-between;padding:14px 16px;background:#0b4a8b;color:#fff;border-radius:14px 14px 0 0;}",
        ".head h2{margin:0;font-size:17px;font-weight:700;}",
        ".close{background:transparent;border:0;color:#fff;cursor:pointer;width:36px;height:36px;display:flex;align-items:center;justify-content:center;border-radius:8px;}",
        ".close:hover{background:rgba(255,255,255,.15);}",
        ".body{padding:14px 16px 16px;}",
        ".sec{margin:0 0 14px;}",
        ".sec h3{margin:0 0 8px;font-size:13px;font-weight:700;color:#444;text-transform:uppercase;letter-spacing:.04em;}",
        ".tts{background:#f1f6fc;border:1px solid #cfe0f3;border-radius:10px;padding:10px;}",
        ".row{display:flex;gap:8px;flex-wrap:wrap;align-items:center;}",
        ".btn{flex:1 1 auto;min-height:42px;padding:8px 10px;border:2px solid #cfd8e3;background:#fff;color:#111;border-radius:10px;cursor:pointer;font-size:14px;font-weight:600;}",
        ".btn:hover{border-color:#0b4a8b;}",
        ".btn[aria-pressed=true]{background:#0b4a8b;border-color:#0b4a8b;color:#fff;}",
        ".btn:disabled{opacity:.45;cursor:not-allowed;}",
        ".grid{display:grid;grid-template-columns:1fr 1fr;gap:8px;}",
        ".tile{display:flex;flex-direction:column;align-items:flex-start;gap:2px;min-height:58px;text-align:left;}",
        ".tile small{font-weight:400;font-size:12px;opacity:.85;}",
        ".size{display:flex;align-items:center;gap:8px;}",
        ".size output{flex:1;text-align:center;font-weight:700;font-size:15px;}",
        ".size .btn{flex:0 0 auto;width:56px;font-size:18px;}",
        "label.rate{display:flex;align-items:center;gap:6px;font-size:13px;}",
        "select{min-height:36px;border:2px solid #cfd8e3;border-radius:8px;padding:2px 6px;font-size:14px;background:#fff;color:#111;}",
        ".note{font-size:12px;color:#555;margin:6px 0 0;}",
        ".foot{display:flex;gap:8px;flex-wrap:wrap;align-items:center;justify-content:space-between;border-top:1px solid #e3e8ef;padding-top:12px;}",
        ".foot a{color:#0b4a8b;font-size:13px;font-weight:600;}",
        ".reset{flex:0 0 auto;background:#b3261e;border-color:#b3261e;color:#fff;}",
        ".reset:hover{background:#8c1d18;border-color:#8c1d18;}",
        ".guide{position:fixed;left:0;right:0;height:12px;top:-100px;z-index:2147482999;pointer-events:none;background:rgba(255,235,59,.55);border-top:2px solid #333;border-bottom:2px solid #333;}",
        ".guide[hidden]{display:none;}",
        ".sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap;}",
        "@media (max-width:480px){.grid{grid-template-columns:1fr;}.panel{bottom:80px;}}",
        "@media (prefers-reduced-motion:no-preference){.btn,.fab{transition:background .15s,border-color .15s;}}"
    ].join("\n");

    var TOGGLES = [
        { key: "contrast", type: "cycle", label: "Kontras", values: ["Normal", "Gelap", "Terang", "Warna Terbalik"] },
        { key: "saturation", type: "cycle", label: "Warna", values: ["Normal", "Saturasi Rendah", "Saturasi Tinggi", "Abu-abu"] },
        { key: "letterSpacing", type: "cycle", label: "Jarak Huruf", values: ["Normal", "Renggang", "Sangat Renggang"] },
        { key: "lineHeight", type: "cycle", label: "Tinggi Baris", values: ["Normal", "Tinggi", "Sangat Tinggi"] },
        { key: "readableFont", type: "bool", label: "Font Mudah Dibaca" },
        { key: "alignLeft", type: "bool", label: "Teks Rata Kiri" },
        { key: "highlightLinks", type: "bool", label: "Sorot Tautan" },
        { key: "highlightHeadings", type: "bool", label: "Sorot Judul" },
        { key: "bigCursor", type: "bool", label: "Kursor Besar" },
        { key: "readingGuide", type: "bool", label: "Panduan Baca" },
        { key: "hideImages", type: "bool", label: "Sembunyikan Gambar" },
        { key: "stopAnimations", type: "bool", label: "Hentikan Animasi" }
    ];

    function el(tag, attrs, html) {
        var e = document.createElement(tag);
        if (attrs) for (var k in attrs) e.setAttribute(k, attrs[k]);
        if (html != null) e.innerHTML = html;
        return e;
    }

    function buildUi() {
        var host = el("div", { id: HOST_ID });
        var root = host.attachShadow ? host.attachShadow({ mode: "open" }) : host;
        var style = el("style");
        style.textContent = shadowCss;
        root.appendChild(style);

        ui.live = el("div", { "class": "sr", "aria-live": "polite", role: "status" });
        root.appendChild(ui.live);

        ui.guide = el("div", { "class": "guide", "aria-hidden": "true" });
        ui.guide.hidden = true;
        root.appendChild(ui.guide);

        ui.fab = el("button", {
            type: "button", "class": "fab",
            "aria-label": "Buka menu aksesibilitas (Alt + A)",
            "aria-expanded": "false", "aria-controls": "acc-panel",
            title: "Menu Aksesibilitas (Alt + A)"
        }, ICON.person);
        root.appendChild(ui.fab);

        ui.panel = el("div", { id: "acc-panel", "class": "panel", role: "dialog", "aria-modal": "false", "aria-labelledby": "acc-title" });
        ui.panel.hidden = true;

        var head = el("div", { "class": "head" });
        head.appendChild(el("h2", { id: "acc-title" }, "Menu Aksesibilitas"));
        ui.close = el("button", { type: "button", "class": "close", "aria-label": "Tutup menu aksesibilitas" }, ICON.close);
        head.appendChild(ui.close);
        ui.panel.appendChild(head);

        var body = el("div", { "class": "body" });

        // --- Pembaca teks
        var secTts = el("section", { "class": "sec tts", "aria-labelledby": "acc-tts-h" });
        secTts.appendChild(el("h3", { id: "acc-tts-h" }, "Pembaca Teks"));
        var r1 = el("div", { "class": "row" });
        ui.ttsRead = el("button", { type: "button", "class": "btn" }, "&#9654; Baca Halaman");
        ui.ttsPause = el("button", { type: "button", "class": "btn" }, "Jeda");
        ui.ttsStop = el("button", { type: "button", "class": "btn" }, "Berhenti");
        r1.appendChild(ui.ttsRead); r1.appendChild(ui.ttsPause); r1.appendChild(ui.ttsStop);
        secTts.appendChild(r1);
        var r2 = el("div", { "class": "row", style: "margin-top:8px" });
        ui.ttsClick = el("button", { type: "button", "class": "btn", "aria-pressed": "false" }, "Klik untuk Dibacakan");
        r2.appendChild(ui.ttsClick);
        var rateLabel = el("label", { "class": "rate" }, "Kecepatan ");
        ui.ttsRate = el("select", { "aria-label": "Kecepatan suara" });
        [["0.75", "Lambat"], ["1", "Normal"], ["1.25", "Cepat"], ["1.5", "Sangat Cepat"]].forEach(function (o) {
            var opt = el("option", { value: o[0] }, o[1]);
            ui.ttsRate.appendChild(opt);
        });
        rateLabel.appendChild(ui.ttsRate);
        r2.appendChild(rateLabel);
        secTts.appendChild(r2);
        ui.ttsNote = el("p", { "class": "note" },
            "Tips: blok/sorot teks lalu tekan <b>Baca Halaman</b> untuk membacakan bagian itu saja.");
        secTts.appendChild(ui.ttsNote);
        body.appendChild(secTts);

        // --- Ukuran teks
        var secSize = el("section", { "class": "sec", "aria-labelledby": "acc-size-h" });
        secSize.appendChild(el("h3", { id: "acc-size-h" }, "Ukuran Teks"));
        var size = el("div", { "class": "size" });
        ui.fontDown = el("button", { type: "button", "class": "btn", "aria-label": "Perkecil teks" }, "A&minus;");
        ui.fontOut = el("output", { "aria-live": "polite" });
        ui.fontUp = el("button", { type: "button", "class": "btn", "aria-label": "Perbesar teks" }, "A+");
        size.appendChild(ui.fontDown); size.appendChild(ui.fontOut); size.appendChild(ui.fontUp);
        secSize.appendChild(size);
        body.appendChild(secSize);

        // --- Tampilan
        var secView = el("section", { "class": "sec", "aria-labelledby": "acc-view-h" });
        secView.appendChild(el("h3", { id: "acc-view-h" }, "Tampilan"));
        var grid = el("div", { "class": "grid" });
        ui.toggles = {};
        TOGGLES.forEach(function (t) {
            var b = el("button", { type: "button", "class": "btn tile", "aria-pressed": "false" });
            b.addEventListener("click", function () {
                if (t.type === "bool") state[t.key] = !state[t.key];
                else state[t.key] = (state[t.key] + 1) % t.values.length;
                save();
                applyAll();
                announce(t.label + ": " + toggleStatus(t));
            });
            ui.toggles[t.key] = b;
            grid.appendChild(b);
        });
        secView.appendChild(grid);
        body.appendChild(secView);

        // --- Kaki
        var foot = el("div", { "class": "foot" });
        if (statementUrl) {
            foot.appendChild(el("a", { href: statementUrl }, "Pernyataan Aksesibilitas"));
        } else {
            foot.appendChild(el("span"));
        }
        ui.reset = el("button", { type: "button", "class": "btn reset" }, "Atur Ulang Semua");
        foot.appendChild(ui.reset);
        body.appendChild(foot);

        ui.panel.appendChild(body);
        root.appendChild(ui.panel);
        document.body.appendChild(host);
        ui.host = host;

        bindUi();
    }

    function toggleStatus(t) {
        if (t.type === "bool") return state[t.key] ? "Aktif" : "Nonaktif";
        return t.values[state[t.key]];
    }

    function bindUi() {
        ui.fab.addEventListener("click", function () { togglePanel(); });
        ui.close.addEventListener("click", function () { togglePanel(false); });

        ui.panel.addEventListener("keydown", function (e) {
            if (e.key === "Escape") { e.preventDefault(); togglePanel(false); }
        });

        ui.fontUp.addEventListener("click", function () {
            if (state.fontScale < 5) { state.fontScale++; save(); applyAll(); }
            announce("Ukuran teks " + fontLabel());
        });
        ui.fontDown.addEventListener("click", function () {
            if (state.fontScale > -2) { state.fontScale--; save(); applyAll(); }
            announce("Ukuran teks " + fontLabel());
        });

        ui.ttsRead.addEventListener("click", readPage);
        ui.ttsPause.addEventListener("click", togglePause);
        ui.ttsStop.addEventListener("click", function () { stopSpeech(false); });
        ui.ttsClick.addEventListener("click", function () {
            tts.clickMode = !tts.clickMode;
            setClass("acc-mode-baca", tts.clickMode);
            if (!tts.clickMode) stopSpeech(false);
            updateUi();
            announce(tts.clickMode
                ? "Mode klik untuk dibacakan aktif. Klik teks apa pun di halaman untuk mendengarkannya."
                : "Mode klik untuk dibacakan nonaktif.");
        });
        ui.ttsRate.addEventListener("change", function () {
            state.ttsRate = parseFloat(ui.ttsRate.value) || 1;
            save();
        });

        ui.reset.addEventListener("click", function () {
            for (var k in DEFAULTS) state[k] = DEFAULTS[k];
            tts.clickMode = false;
            setClass("acc-mode-baca", false);
            stopSpeech(true);
            save();
            applyAll();
            announce("Semua pengaturan aksesibilitas telah dikembalikan.");
        });
    }

    function fontLabel() {
        return Math.round((1 + state.fontScale * 0.1) * 100) + "%";
    }

    function togglePanel(force) {
        var open = typeof force === "boolean" ? force : ui.panel.hidden;
        ui.panel.hidden = !open;
        ui.fab.setAttribute("aria-expanded", open ? "true" : "false");
        if (open) {
            ui.close.focus();
        } else {
            ui.fab.focus();
        }
    }

    function updateUi() {
        if (!ui.panel) return;
        ui.fontOut.textContent = fontLabel();
        ui.fontUp.disabled = state.fontScale >= 5;
        ui.fontDown.disabled = state.fontScale <= -2;

        TOGGLES.forEach(function (t) {
            var b = ui.toggles[t.key];
            var active = t.type === "bool" ? state[t.key] : state[t.key] !== 0;
            b.setAttribute("aria-pressed", active ? "true" : "false");
            b.innerHTML = t.label + (t.type === "cycle" ? "<small>" + t.values[state[t.key]] + "</small>" : "");
        });

        var supported = !!synth;
        ui.ttsRead.disabled = !supported;
        ui.ttsClick.disabled = !supported;
        ui.ttsPause.disabled = !supported || !tts.speaking;
        ui.ttsStop.disabled = !supported || !tts.speaking;
        ui.ttsPause.textContent = tts.paused ? "Lanjutkan" : "Jeda";
        ui.ttsClick.setAttribute("aria-pressed", tts.clickMode ? "true" : "false");
        ui.ttsRate.value = String(state.ttsRate);
        if (!supported) ui.ttsNote.textContent = "Browser ini tidak mendukung pembaca teks. Gunakan Chrome, Edge, Firefox, atau Safari versi terbaru.";
    }

    function announce(msg) {
        if (!ui.live) return;
        ui.live.textContent = "";
        setTimeout(function () { ui.live.textContent = msg; }, 50);
    }

    /* ------------------------------------------------------------------
     * Inisialisasi
     * ------------------------------------------------------------------ */
    function init() {
        injectPageCss();
        buildUi();
        applyAll();
        watchDom();

        document.addEventListener("click", onDocClickRead, true);
        document.addEventListener("focusin", onDocFocusRead, true);
        document.addEventListener("mousemove", onMouseMoveGuide, { passive: true });
        document.addEventListener("keydown", function (e) {
            if (e.altKey && !e.ctrlKey && !e.metaKey && (e.key === "a" || e.key === "A" || e.code === "KeyA")) {
                e.preventDefault();
                togglePanel();
            }
            if (e.key === "Escape" && tts.speaking) stopSpeech(false);
        });

        if (synth && typeof synth.onvoiceschanged !== "undefined") {
            synth.onvoiceschanged = function () { /* memuat daftar suara */ };
        }
        window.addEventListener("beforeunload", function () { if (synth) synth.cancel(); });

        // Terapkan ulang skala teks setelah semua gambar/font selesai dimuat
        window.addEventListener("load", function () { if (state.fontScale !== 0) applyFontScale(); });
    }

    if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", init);
    else init();
})();
