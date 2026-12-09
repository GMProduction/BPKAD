# AGENTS.md — Panduan untuk agent yang melanjutkan pekerjaan admin BPKAD

Dokumen ini untuk **agent AI / developer** yang melanjutkan perbaikan panel admin website BPKAD Kota Surakarta.
Tujuannya: modul berikutnya (**Sejarah → FAQ**) dikerjakan dengan **cara, keamanan, dan tampilan yang sama**
seperti modul yang sudah selesai (Dashboard, Informasi Publik, Artikel, Slider).

Baca seluruh dokumen sebelum mengubah kode. Bila ragu, **contoh nyata selalu menang**: tiru file referensi
di bagian 5, jangan membuat gaya baru.

---

## 1. Ringkasan proyek

| Hal | Nilai |
|---|---|
| Framework | Laravel 10, Blade (anonymous components), Bootstrap 5.3, jQuery (dari layout admin) |
| Tabel | DataTables **2.3.2** bs5 (server-side via Yajra) |
| Notifikasi | SweetAlert2 (`//cdn.jsdelivr.net/npm/sweetalert2@11`) |
| Editor teks | Summernote bs5 lokal: `public/js/admin/summernote-bs5.min.js` |
| Ikon | Material Symbols Outlined (`<span class="material-symbols-outlined">nama_ikon</span>`) |
| Font | Poppins |
| Bahasa UI & penamaan | **Bahasa Indonesia** (teks, nama variabel baru, nama class CSS baru, komentar) |
| Pengguna | Pegawai pemerintah, bukan orang teknis → pesan harus jelas & ramah |
| Deploy | **FTPS, copy file manual** — tidak ada CI, tidak bisa `composer install`/`migrate` dengan mudah |

Struktur penting:

```
app/Http/Controllers/Admin/        controller admin
app/Helper/CustomController.php    base controller lama (helper upload LAMA — JANGAN dipakai, lihat §6)
app/Support/BersihkanHtml.php      penyaring HTML (wajib untuk isi dari editor)
app/Services/PengingatData.php     badge pengingat data kosong di sidebar/dashboard
resources/views/admin/base.blade.php           layout admin (sidebar, navbar, ADM_DT_BAHASA, ADM_DT_TATA)
resources/views/admin/customize/base.blade.php layout halaman Kustomisasi (tab atas SUDAH DIHAPUS)
resources/views/components/admin/  komponen: panel, tombol, lencana, kosong
public/css/admin-komponen.css      semua gaya komponen admin (prefix adm-)
config/filesystems.php             disk upload (homeImage, sectorImage, applicationImage, serviceImage, dll)
routes/web.php                     semua route (grup admin: prefix 'admin', middleware 'auth')
docs/DEPLOY-CHANGES.md             CATATAN DEPLOY — wajib diisi (lihat §2)
```

---

## 2. Aturan WAJIB (dari pemilik proyek — tidak boleh dilanggar)

1. **Catat setiap perubahan di `docs/DEPLOY-CHANGES.md`.** Server memakai FTPS & copy manual, jadi pemilik
   harus tahu file mana yang di-upload. Format ada di §9. Entri terbaru **di paling atas** (setelah `---`
   pertama), nomor "Perubahan N" naik terus (cek nomor terakhir di baris `## ...` paling atas file).
   **Cara menyisipkan:** cari teks judul entri teratas yang lengkap (mis. `## 2026-11-24 — Perubahan 35:`)
   lalu sisipkan entri baru + `---` tepat sebelumnya. **Jangan** mencari-ganti string `---` saja — string itu
   juga ada di setiap pemisah tabel `|---|---|`, dan pernah membuat satu entri tersalin 67× ke tengah
   tabel entri lain. Setelah menulis, pastikan setiap judul `## ` hanya muncul sekali.
2. **Jangan pernah membuat garis aksen tebal berwarna di sisi kiri** (`border-left: 3px solid ...`,
   `border-l-4`, dsb.) pada kartu, alert, item list, maupun state aktif. Pakai latar lembut, border tipis
   di semua sisi, atau ikon.
3. **Batas upload file 2 MB** (batas server pemerintahan). Validasi di server **dan** di browser.
4. **Admin tetap putih & bersih.** Latar halaman abu sangat muda, panel putih, aksen oranye `#ff4400`.
   Jangan menambah warna/tema baru.
5. **Tombol, panel, tabel, label memakai komponen bersama** (§4) agar konsisten. Jangan membuat tombol
   Bootstrap mentah (`btn btn-primary`) atau tabel dengan gaya sendiri.
6. **Cek bug & keamanan DULU, baru ubah tampilan.** Laporkan temuan bug ke pengguna.
7. **Tidak ada tab menu di atas halaman Kustomisasi** — navigasi lewat sidebar saja.
8. Hindari **migrasi database** kecuali benar-benar perlu (server sulit menjalankannya). Bila terpaksa,
   tulis jelas di catatan deploy.
9. Jangan commit / push kecuali pemilik meminta.

---

## 3. Alur kerja per modul (ikuti urutan ini)

1. **Baca** controller, view, route, model, dan halaman publik yang memakai data modul itu.
2. **Audit bug & keamanan** dengan checklist §7. Catat temuan.
3. **Perbaiki backend**: validasi, simpan file aman, hapus file aman, pesan error tanpa detail teknis.
4. **Tulis ulang tampilan** memakai komponen §4 dan pola §5.
5. **Uji di browser headless** (§8): alur normal, input berbahaya, tampilan desktop (1440px), laptop kecil
   (1100px), HP (390px), dan **0 error JavaScript**. Lihat screenshot-nya, perbaiki yang janggal.
6. **Bersihkan data uji** (user sementara, record uji, file uji, kunjungan, server lokal).
7. **Catat di `docs/DEPLOY-CHANGES.md`**.
8. **Lapor ke pengguna** dalam Bahasa Indonesia (§10).

---

## 4. Komponen & kelas CSS bersama

### 4.1 Komponen Blade (`resources/views/components/admin/`)

```blade
{{-- Panel / kartu. tanpa-jarak = isi tanpa padding (untuk tabel penuh) --}}
<x-admin.panel judul="Daftar Artikel" ikon="newspaper" deskripsi="Keterangan singkat." tanpa-jarak>
    <x-slot:aksi>
        <x-admin.tombol varian="garis" ikon="open_in_new" href="{{ url('/') }}" target="_blank" rel="noopener">Lihat</x-admin.tombol>
        <x-admin.tombol varian="utama" ikon="add" href="{{ route('...') }}">Tambah</x-admin.tombol>
    </x-slot:aksi>
    ...isi...
</x-admin.panel>

{{-- Tombol. varian: utama | garis | bahaya | hantu | hantu-bahaya ; ukuran: sedang | kecil --}}
<x-admin.tombol varian="utama" ikon="save" type="submit">Simpan</x-admin.tombol>
<x-admin.tombol varian="hantu" ukuran="kecil" ikon="edit" label="Ubah dokumen" hanya-ikon />
{{-- atribut lain (id, hidden, data-*, target) diteruskan ke elemen --}}

{{-- Label kecil. warna: abu | oranye | biru | hijau | merah --}}
<x-admin.lencana warna="hijau" ikon="check">Aktif</x-admin.lencana>

{{-- Keadaan kosong --}}
<x-admin.kosong ikon="folder_off" judul="Belum ada dokumen">Teks bantuan.</x-admin.kosong>
```

Di JavaScript (baris DataTables), render tombol dengan class yang sama:
`adm-tombol adm-tombol--hantu adm-tombol--kecil adm-tombol--ikon` (+ `aria-label` & `title`).
Lihat fungsi `ikonTombol()` / `ikonTautan()` di `resources/views/admin/artikel/artikel.blade.php`.

### 4.2 Kelas CSS (`public/css/admin-komponen.css`)

| Kelas | Dipakai untuk |
|---|---|
| `adm-halaman` | pembungkus isi halaman (selalu jadi elemen terluar `@section('content')`) |
| `adm-tabel` (+ `adm-tabel__nama`, `adm-tabel__sub`, `adm-kol-no`, `adm-kol-aksi`) | tabel data |
| `adm-tab` | tab segmen di dalam halaman (bila sungguh perlu, mis. Informasi Publik) |
| `modal fade adm-modal` + `adm-form` | modal & form |
| `adm-pilihan` | pilihan segmen radio (mis. Link / File PDF) |
| `adm-catatan` | catatan info kecil |
| Variabel | `--adm-aksen #ff4400`, `--adm-aksen-lembut #fff1ea`, `--adm-teks`, `--adm-teks-2`, `--adm-garis`, `--adm-garis-2`, `--adm-latar`, `--adm-radius 14px` |

Gaya khusus satu halaman ditaruh di `@section('css')` halaman itu dengan **prefix pendek per modul**
(contoh: `art-` untuk Artikel, `sl-` untuk Slider). Pakai variabel `--adm-*`, bukan warna baru.
Bila sebuah gaya ternyata dibutuhkan ≥ 2 halaman, pindahkan ke `admin-komponen.css`.

### 4.3 DataTables (selalu seperti ini)

```html
<link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.3.2/datatables.min.css" rel="stylesheet"
      integrity="sha384-oy6ZmHnH9nTuDaccEOUPX5BSJbGKwDpz3u3XiFJBdNXDpAAZh28v/4zfMCU7o63p" crossorigin="anonymous">
<script src="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.3.2/datatables.min.js"
        integrity="sha384-F5wD4YVHPFcdPbOt91vfXz6ZUTjeWsy4mJlvR4duPvlQdnq704Bh6DxV1BJy3gA2" crossorigin="anonymous"></script>
```
```js
$('#table').DataTable({
    processing: true, serverSide: true, ajax: @json(route('...datatable')),
    language: Object.assign({}, window.ADM_DT_BAHASA, { searchPlaceholder: 'Cari ...' }),
    layout: window.ADM_DT_TATA,
    columns: [ /* render teks SELALU lewat esc() */ ]
});
```
Hapus DataTables versi lama `1.10.19` dan `jquery.dataTables.min.css` bila ditemukan.

---

## 5. File referensi (tiru dari sini)

| Pola | File contoh |
|---|---|
| Daftar + tabel server-side + filter + hapus dengan konfirmasi | `resources/views/admin/artikel/artikel.blade.php`, `ArticleController::datatable()` |
| Form tambah/ubah 2 kolom (isi kiri, pengaturan + gambar + tombol simpan kanan, sticky) | `resources/views/admin/artikel/artikel-form.blade.php` |
| Editor Summernote + upload gambar editor + sanitasi HTML | `artikel-form.blade.php`, `ArticleController::uploadEditorImage()`, `app/Support/BersihkanHtml.php` |
| Galeri gambar (kartu, unggah banyak + progress, seret-lepas, hapus) | `resources/views/admin/customize/customize_slider.blade.php`, `partials/kartu-slider.blade.php`, `SliderController` |
| Tab + beberapa tabel dokumen + modal tambah/ubah | `resources/views/admin/informasi/informasi.blade.php`, `partials/tabel-dokumen.blade.php` |
| Notifikasi hasil simpan/validasi (flash session → SweetAlert) | `resources/views/admin/informasi/partials/notifikasi.blade.php` (`@include` di atas `adm-halaman`) |
| Controller lengkap (validasi, simpan/hapus file aman, pesan Indonesia) | `app/Http/Controllers/Admin/ArticleController.php`, `SliderController.php`, `InformationController.php` |

Pola visual yang harus sama:
- Satu `x-admin.panel` utama per halaman dengan ikon (sama dengan ikon menu sidebar — lihat `$menuKustom`
  di `admin/base.blade.php`), judul, deskripsi satu kalimat yang menjelaskan **di mana data tampil di website**.
- Tombol aksi utama (oranye) di kanan atas panel; "Lihat di website" sebagai tombol `garis` bila relevan.
- Tips/aturan file (format, maks 2 MB, ukuran disarankan) ditampilkan dekat area upload.
- Tampilkan **keadaan kosong** yang jelas dan peringatan bila data kosong akan membuat bagian website kosong.
- Aksi baris: ikon saja (Lihat / Ubah / Hapus) dengan `aria-label`; hapus **selalu** pakai konfirmasi Swal.
- Judul tab & navbar diatur otomatis dari `$menuKustom`; untuk sub-halaman pakai `@section('judul', '...')`.
- Responsif: cek 390px — grid jadi 1–2 kolom, tabel boleh digeser horizontal di dalam panel.

---

## 6. Pola backend

### 6.1 Validasi file (gambar) — JANGAN pakai `generateImageName()` / `uploadImage()` / `deleteImg()` lama

Helper lama di `CustomController` memakai **ekstensi dari nama file pengguna** (bisa unggah `.php`) dan
`deleteImg()` menghapus **path kiriman browser** (bisa menghapus file apa pun). Ganti dengan pola ini:

```php
private const MAKS_GAMBAR_KB = 2048;
private const DISK = 'sectorImage';           // sesuaikan dengan config/filesystems.php
private const PREFIX_PATH = '/assets/sector/'; // path yang disimpan di database

$v = Validator::make(request()->all(), [
    'file' => 'required|file|image|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:' . self::MAKS_GAMBAR_KB,
], [ /* pesan Indonesia, termasuk 'file.uploaded' => '... maksimal 2 MB.' */ ]);

// Simpan: ekstensi dari ISI file, nama acak
$ext = match ($file->getMimeType()) { 'image/png' => 'png', 'image/webp' => 'webp', default => 'jpg' };
$nama = $this->uuidGenerator() . '.' . $ext;
Storage::disk(self::DISK)->putFileAs('', $file, $nama);
$path = self::PREFIX_PATH . $nama;

// Hapus: hanya file langsung di dalam PREFIX_PATH (cegah ../)
private function hapusFile(?string $path): void {
    if (!$path || !str_starts_with($path, self::PREFIX_PATH)) return;
    $nama = substr($path, strlen(self::PREFIX_PATH));
    if ($nama === '' || $nama !== basename($nama)) return;
    try { Storage::disk(self::DISK)->delete($nama); } catch (\Throwable $e) { report($e); }
}
```
- PDF: `mimes:pdf|mimetypes:application/pdf|max:2048`. **SVG tidak boleh** (bisa berisi script).
- Saat mengganti file: simpan baru → update DB → hapus file lama. Saat menghapus record: hapus filenya juga.
- Hapus data berdasarkan **ID / route model binding** (`destroy(Model $m)`), bukan nama file dari request.

### 6.2 Validasi lain
- Teks: `required|string|max:255` dsb. URL: `url:http,https` (tolak `javascript:`). Tanggal:
  `date_format:Y-m-d` (+ `before_or_equal:today` bila relevan). Pilihan: `in:...`. Unik: `Rule::unique()->where()`.
- Pesan & nama atribut dalam Bahasa Indonesia (lihat `ArticleController::post_data()`).
- Isi dari editor HTML **wajib** disaring: `BersihkanHtml::bersihkan($html)` sebelum disimpan, dan cek tidak
  kosong setelah tag dibuang.
- Nilai filter/parameter dari request: cek dengan whitelist, abaikan yang tidak dikenal.

### 6.3 Respons & error
```php
try { ... } catch (\Throwable $e) {
    report($e);                                   // detail hanya ke log
    return back()->with('failed', 'Data gagal disimpan. Silakan coba lagi.')->withInput();
    // atau JSON: response()->json(['message' => '...'], 500);
}
```
Jangan pernah `'gagal ' . $err` / `$e->getMessage()` ke pengguna (pola lama ini masih ada di modul sisa).
Form biasa: sukses → `redirect()->route(...)->with('success', '...')`; validasi gagal →
`back()->withErrors($v)->withInput()`. AJAX: JSON `{message}` + status 200/422/500.

### 6.4 Route
- Pisahkan `GET` (tampil) dan `POST` (simpan) bila memungkinkan; hapus pakai `POST .../destroy/{model}`.
- Setelah mengubah route **lokal**: jalankan `php artisan route:cache` (proyek memakai route cache).
- Di server cukup buka `/clear-cache` — tulis "**wajib**" di catatan deploy bila route berubah.

---

## 7. Checklist audit bug & keamanan

- [ ] Upload: tipe & ukuran divalidasi server? ekstensi dari isi file? SVG/PHP ditolak?
- [ ] Hapus file: berdasarkan ID? path dijaga dari `../`? file lama ikut terhapus saat diganti/dihapus?
- [ ] XSS: teks dari DB ditampilkan dengan `{{ }}` / `esc()` di JS? `{!! !!}` hanya untuk HTML yang sudah
      disaring `BersihkanHtml`? kolom Yajra: escape di klien + `->escapeColumns([])`, atau biarkan Yajra escape.
- [ ] Pesan error tidak membocorkan exception / path / SQL.
- [ ] Validasi semua input (wajib, panjang, format URL/tanggal, pilihan).
- [ ] CSRF ada di semua POST (`@csrf` atau header `X-CSRF-TOKEN`).
- [ ] Library ganda/usang dihapus: **jQuery dimuat ulang** di halaman (merusak plugin Bootstrap), Alpine,
      Dropzone, Slick, DataTables 1.10.19, `console.log`, kode mati, `moment@latest` tanpa versi.
- [ ] Data yang tampil di website publik masih benar (urutan, gambar hilang, tautan).
- [ ] Tidak ada `border-left` tebal (aturan §2.2).

---

## 8. Cara uji (wajib sebelum lapor)

### 8.1 Persiapan (Git Bash di Windows)
```bash
cd /c/PROJECT/WEBSITE/BPKAD
# user admin sementara — HAPUS lagi setelah selesai
php artisan tinker --execute="\$u=new App\Models\User; \$u->forceFill(['username'=>'uji_sidebar_tmp','name'=>'Uji Sidebar','password'=>bcrypt('UjiSidebar#2026'),'role'=>'admin'])->save();"
php artisan route:cache && php artisan view:clear
php artisan serve --port=8123      # jalankan di background
```
Data uji beri penanda `__UJI__` di judul agar mudah dihapus.

### 8.2 Browser headless (Node 22 + Chrome, tanpa library tambahan)
Simpan skrip di folder sementara (bukan di repo). Kerangka:
```js
import { spawn } from 'node:child_process'; import { writeFileSync } from 'node:fs';
const out = process.argv[2];
const proc = spawn('C:/Program Files/Google/Chrome/Application/chrome.exe', ['--headless=new','--disable-gpu','--remote-debugging-port=9370',`--user-data-dir=${out}/prof`,'about:blank'], {stdio:'ignore'});
const sleep = ms => new Promise(r => setTimeout(r, ms)); let ws;
for (let i=0;i<30;i++){ try{ const p=(await (await fetch('http://127.0.0.1:9370/json/list')).json()).find(t=>t.type==='page'); if(p){ws=new WebSocket(p.webSocketDebuggerUrl);break;} }catch{} await sleep(300); }
await new Promise(r => ws.onopen = r);
let id=0; const pend=new Map(), errors=[];
ws.onmessage = m => { const d=JSON.parse(m.data); if(d.id&&pend.has(d.id)){pend.get(d.id)(d);pend.delete(d.id);} if(d.method==='Runtime.exceptionThrown') errors.push(d.params.exceptionDetails.exception?.description?.split('\n')[0]); };
const send=(method,params={})=>new Promise(r=>{const i=++id;pend.set(i,r);ws.send(JSON.stringify({id:i,method,params}));});
const ev=async e=>(await send('Runtime.evaluate',{expression:e,awaitPromise:true,returnByValue:true})).result?.result?.value;
const vp=(w,h)=>send('Emulation.setDeviceMetricsOverride',{width:w,height:h,deviceScaleFactor:1,mobile:w<600});
const shot=async n=>{const r=await send('Page.captureScreenshot',{format:'png'}); writeFileSync(`${out}/${n}.png`,Buffer.from(r.result.data,'base64'));};
const go=async u=>{await send('Page.navigate',{url:'http://127.0.0.1:8123'+u}); await sleep(3500);};
const ok=(label,v)=>console.log((v?'LULUS ':'GAGAL ')+label);
await send('Runtime.enable'); await send('Page.enable'); await vp(1440,900);
await go('/auth');
await ev(`document.getElementById('username').value='uji_sidebar_tmp';document.getElementById('password').value='UjiSidebar#2026';document.getElementById('mkForm').submit()`); await sleep(3500);
// ... uji di sini: go(), ev(), ok(), shot() ...
console.log('errors:', [...new Set(errors)].join(' | ') || 'none');
ws.close(); proc.kill(); process.exit(0);
```
Jalankan: `MSYS_NO_PATHCONV=1 node skrip.mjs "<folder-output>"`.

Yang diuji minimal:
- tambah / ubah / hapus lewat UI asli (klik tombol, `Swal.clickConfirm()`), data benar di DB & halaman publik;
- input berbahaya langsung ke endpoint lewat `fetch` + `FormData` (file PHP, PHP bernama `.png`, SVG,
  file > 2 MB, URL `javascript:`, HTML `<script>`/`onerror`, id tidak ada) → harus ditolak dengan pesan Indonesia;
- file lama terhapus dari disk saat diganti/dihapus;
- screenshot 1440 / 1100 / 390 px dan **lihat gambarnya**; `errors: none`.
Gambar uji asli bisa dibuat di browser dengan `<canvas>` → `toBlob()`.

### 8.3 Bersih-bersih (wajib)
```bash
php artisan tinker --execute="App\Models\User::where('username','uji_sidebar_tmp')->delete(); App\Models\Visit::where('ip_address','127.0.0.1')->where('created_at','>',now()->subHours(3))->delete();"
# hapus record __UJI__ + file-nya, matikan server port 8123 (taskkill //PID <pid> //F), hapus folder profil Chrome
```

### 8.4 Jebakan yang sudah pernah terjadi
- **Git Bash mengubah argumen yang diawali `/`** menjadi path Windows → pakai `MSYS_NO_PATHCONV=1`, dan
  jangan menyimpan path `/assets/...` lewat `tinker --execute` dari Bash (tulis skrip PHP kecil saja).
- Skrip berisi backslash/regex → tulis file dengan editor/Write tool, bukan heredoc/`node -e`.
- **Summernote/plugin jQuery harus di-inisialisasi di dalam `$(function(){ ... })`** — Bootstrap 5 baru
  mendaftarkan plugin jQuery saat DOMContentLoaded (error: `tooltip is not a function`).
- **Jangan memuat jQuery lagi** di halaman; layout sudah memuatnya.
- Yajra meng-escape kolom secara default; jika klien juga meng-escape → teks jadi `&lt;img…`. Pilih salah satu.
- `@json()` meng-escape `/` pada URL; perhatikan saat membandingkan string di uji.
- Elemen dengan `hidden` + class yang punya `display:flex` tetap tampil → tambahkan `[hidden]{display:none!important}`.
- `aspect-ratio` pada pembungkus gambar butuh `overflow:hidden` + `img{position:absolute;inset:0}`.
- Pesan "kosong" DataTables untuk hasil filter: `emptyTable` tetap dipakai bila filter bukan pencarian bawaan
  → ganti teksnya di `drawCallback` (contoh di artikel.blade.php).
- `$this->request` di `CustomController` dibuat dari globals (tanpa session) → pakai `request()`.
- Diagnostik IDE "Undefined method putFileAs" adalah salah deteksi (facade), abaikan.

---

## 9. Format catatan deploy (`docs/DEPLOY-CHANGES.md`)

Sisipkan **di atas** entri terakhir:

```markdown
## YYYY-MM-DD — Perubahan N: <judul singkat>

**Bug yang diperbaiki:** (poin-poin, bahasa awam: masalah → sekarang bagaimana)

**Keamanan:** (poin-poin)

**Tampilan:** (poin-poin)

| Status | File |
|---|---|
| [BARU] | `path/file` |
| [UBAH] | `path/file` |
| [HAPUS] | `path/file` |

Total: X file baru (sebut folder baru yang harus dibuat di server) + Y file diubah.
Tidak ada file dihapus, tidak ada migrasi database.   ← sesuaikan

**Langkah di server:** buka `/clear-cache` (tulis **wajib** bila route berubah), lalu Ctrl+F5 di browser.

> Catatan data: (data aneh/sampah/file yatim yang ditemukan — jangan dihapus sendiri, laporkan)
```
Cantumkan **semua** file yang berubah, termasuk `routes/web.php`, controller publik, dan partial baru.

---

## 10. Cara melapor ke pengguna

Bahasa Indonesia, ringkas, tanpa istilah teknis berlebihan:
1. **Bug yang diperbaiki** (masalah → sekarang).
2. **Keamanan** (sebut yang serius dengan jelas).
3. **Tampilan baru** (apa yang berubah bagi admin).
4. Hasil uji ("N uji lulus, tanpa error JavaScript").
5. Temuan data yang perlu keputusan pengguna.
6. Tautan ke `docs/DEPLOY-CHANGES.md` bagian **Perubahan N** + langkah di server.

---

## 11. Status pekerjaan & sisa modul

**Sudah selesai (jadikan acuan):** Login, Sidebar & navbar admin, Dashboard (+ pengingat data kosong),
Informasi Publik (Perubahan 21–22), Artikel (23–24), **Slider** (25), tab atas Kustomisasi dihapus (25),
lalu Sejarah s.d. FAQ (Perubahan 26–35). Tabel di bawah disimpan sebagai riwayat temuan awal.

**Modul Kustomisasi (sudah dikerjakan pada Perubahan 26–35):**

| # | Menu | Route name | Controller | View | Temuan awal (hasil pindai, cek ulang) |
|---|---|---|---|---|---|
| 1 | Sejarah | `customize.home` | `CustomizeController@home` | `customize/customize_beranda.blade.php` | memuat Alpine; tanpa validasi di controller; error bocor |
| 2 | Profil | `customize.profile` | `CustomizeController@profile` | `customize/customize_profil.blade.php` | Summernote (wajib sanitasi `BersihkanHtml`); `console.log` |
| 3 | Bidang | `customize.bidang` (+ `.image`) | `CustomizeController@bidang`, `@patch_image`, `@get_image` | `customize/customize_bidang.blade.php` | Dropzone + upload pakai helper lama (ekstensi klien) + `deleteImg` (path dari klien) — **pola sama seperti Slider lama, perbaiki seperti SliderController** |
| 4 | Aplikasi Online | `customize.aplikasi.online*` | `OnlineApplicationController` | `customize_aplikasi_online(.blade/_form)` | jQuery dimuat ulang 3×, DataTables 1.10.19, Alpine, upload helper lama |
| 5 | Kontak Profil | `customize.contact.profile*` | `ContactProfileController` | `customize_contact_profile.blade.php` | Alpine; error bocor; data dipakai `/contact-profile-json` publik |
| 6 | Video YouTube | `customize.youtube*` | `YoutubeVideoController` | `customize_youtube_video(.blade/_form)` | jQuery 3×, DataTables lama, Alpine, ada `{!! !!}` di form (cek XSS), validasi URL YouTube |
| 7 | Layanan | `customize.layanan*` | `CustomizeServiceController` | `customize_layanan.blade.php` (±1000 baris) | upload helper lama, `console.log` |
| 8 | Aduan | `customize.aduan*` | `AduanController` | `customize_aduan.blade.php` (±800 baris) | upload lampiran, hapus tahun/triwulan, grafik |
| 9 | Produk Hukum | `customize.produkhukum` | `ProdukHukumController` | `customize/produkhukum.blade.php` | **0 validasi** + upload helper lama, jQuery dimuat ulang, DataTables lama |
| 10 | FAQ | `customize.faq*` | `FaqController` | `customize_faq.blade.php` | jQuery dimuat ulang, DataTables lama, `console.log` |

Untuk setiap modul, cek juga halaman publik yang memakai datanya (grep nama model/route di
`resources/views/*.blade.php` dan `app/Http/Controllers/LandingPage/`).

Disk upload yang relevan (`config/filesystems.php`): `homeImage`, `structureImage`, `sectorImage`,
`applicationImage`, `serviceImage`, `publicService`, `sliderImage`, `articleImage`, `publicInformation`.
