# Catatan Perubahan untuk Deploy (FTPS)

Server masih memakai FTPS, jadi file harus dicopy manual.
Setiap perubahan dicatat di sini: file apa saja yang **ditambah / diubah / dihapus**,
plus langkah tambahan di server (migrasi, clear cache, dll) bila ada.

Keterangan status:
- **[BARU]** file baru, upload ke server
- **[UBAH]** file diubah, timpa file di server
- **[HAPUS]** file dihapus, hapus juga di server

---

## 2026-11-24 — Perubahan 37: Keterangan Pengingat Data Halaman Admin (Penjelasan Badge Angka Sidebar)

**Bug yang diperbaiki & Masalah Pengguna:**
- **Angka badge di sidebar membingungkan pengguna:** Sebelumnya terdapat angka-angka badge pada menu sidebar admin (misalnya: Dashboard 13, Informasi Publik 5, Artikel 2, Layanan 2, Aduan 3, Produk Hukum 1), namun ketika pengguna mengeklik dan masuk ke halaman modul tersebut, sama sekali tidak ada keterangan atau penjelasan mengenai apa arti angka tersebut dan data apa saja yang perlu dilengkapi. Kini setiap halaman modul yang memiliki badge secara otomatis menampilkan kartu **Keterangan Pengingat Data** di bagian paling atas halaman.
- **Tautan tab SKM Layanan pada PengingatData sebelumnya tidak tepat:** Tautan pengingat survei SKM sebelumnya mengarah ke hash `#setiapsaat` (peninggalan lama sebelum Perubahan 32), kini diperbaiki ke `#skm` sehingga ketika tombol aksi diklik langsung membuka tab Survei Kepuasan Masyarakat (SKM).

**Fitur Baru & Tampilan Admin:**
- **Komponen Bersama `<x-admin.pengingat-halaman />`:**
  - Menampilkan panel elegan di atas konten halaman dengan judul **Keterangan Pengingat Data**, badge angka yang selaras dengan sidebar, dan pil jumlah tingkatan prioritas (*Segera* [merah], *Perlu Dilengkapi* [oranye], dan *Kerapian Data* [biru]).
  - Menjelaskan dengan bahasa ramah: *"Angka badge N pada menu [Nama Modul] di sidebar menandakan ada N hal yang perlu Anda lengkapi atau periksa pada modul ini agar informasi di website selalu mutakhir."*
  - Daftar item pengingat memuat ikon status, judul, penjelasan batas waktu/rincian, daftar tautan sub-kategori (pada laporan PPID), dan tombol aksi langsung (mis. *Unggah dokumen*, *Tulis artikel*, *Tambah tahun*, *Unggah SK*, *Isi rekap*, *Periksa*).
  - Tombol **Sembunyikan / Tampilkan Rincian** (accordion) yang otomatis mengingat preferensi pengguna selama sesi browser (`sessionStorage`).
  - Dukungan navigasi hash instan: jika tombol aksi mengarah ke tab di halaman yang sama (mis. tab `#skm` di Layanan, atau `#grafik` di Aduan), klik tombol langsung mengaktifkan tab tersebut dan melakukan scroll halus (*smooth scroll*) tanpa perlu memuat ulang halaman.
  - Bersih dan aman: jika suatu menu tidak memiliki pengingat (jumlah 0, mis. Slider, Profil, Sejarah, Bidang, FAQ saat data lengkap), komponen ini tidak memakan ruang sama sekali (*0 byte*).
- **Penjelasan Badge pada Dashboard:**
  - Kartu "Perlu Dilengkapi" pada Dashboard kini dilengkapi keterangan jelas bahwa angka badge (13) pada menu Dashboard di sidebar merupakan total seluruh data yang perlu dilengkapi atau dirapikan dari seluruh modul website.
- **Penyempurnaan Tooltip Sidebar:**
  - Atribut `title` pada badge menu sidebar kini lebih informatif: *"Ada N data perlu dilengkapi / diperiksa (klik menu untuk melihat rincian)"*.

| Status | File |
|---|---|
| [BARU] | `resources/views/components/admin/pengingat-halaman.blade.php` |
| [UBAH] | `app/Services/PengingatData.php` |
| [UBAH] | `public/css/admin-komponen.css` |
| [UBAH] | `resources/views/admin/partials/sidebar.blade.php` |
| [UBAH] | `resources/views/admin/dashboard.blade.php` |
| [UBAH] | `resources/views/admin/informasi/informasi.blade.php` |
| [UBAH] | `resources/views/admin/artikel/artikel.blade.php` |
| [UBAH] | `resources/views/admin/customize/customize_layanan.blade.php` |
| [UBAH] | `resources/views/admin/customize/customize_aduan.blade.php` |
| [UBAH] | `resources/views/admin/customize/produkhukum.blade.php` |
| [UBAH] | `resources/views/admin/customize/customize_slider.blade.php` |
| [UBAH] | `resources/views/admin/customize/customize_beranda.blade.php` |
| [UBAH] | `resources/views/admin/customize/customize_profil.blade.php` |
| [UBAH] | `resources/views/admin/customize/customize_bidang.blade.php` |
| [UBAH] | `resources/views/admin/customize/customize_aplikasi_online.blade.php` |
| [UBAH] | `resources/views/admin/customize/customize_contact_profile.blade.php` |
| [UBAH] | `resources/views/admin/customize/customize_youtube_video.blade.php` |
| [UBAH] | `resources/views/admin/customize/customize_faq.blade.php` |

Total: 1 file baru + 17 file diubah.
Tidak ada file dihapus, tidak ada migrasi database.

**Langkah di server:** buka `/clear-cache` di browser, lalu Ctrl+F5.

---

## 2026-11-24 — Perubahan 36: Kustomisasi Standar Pelayanan (Link & Gambar Kartu Ilustrasi)

**Bug yang diperbaiki:**
- **Kartu Standar Pelayanan sebelumnya statis (hardcoded):** Sebelumnya 5 kartu ilustrasi Standar Pelayanan di halaman publik `/layanan/standarpelayanan` (Sekretariat, Anggaran, Perbendaharaan dan Akuntansi, Aset, UPTD) ditulis statis di dalam view Blade tanpa bisa diatur oleh admin melalui panel Kustomisasi Layanan. Kini data kartu, gambar ilustrasi, dan link tautan/dokumennya dikelola secara dinamis dari tabel `services` (`service_type` = 2).
- **Pembersihan skrip error peninggalan pada halaman publik:** Menghapus fungsi mati `short_image()` pada view publik `resources/views/sp.blade.php` yang sebelumnya mencoba mencari elemen `#aImage` yang tidak ada sehingga memicu `TypeError: Cannot read properties of null (reading 'setAttribute')`.
- **Dukungan gambar kartu ilustrasi tanpa migrasi database:** Untuk menjaga kompatibilitas deploy manual FTPS tanpa perlu migrasi/perubahan struktur database, penyimpanan link tujuan dan gambar kartu dikemas secara cerdas (JSON fallback) pada kolom `url` yang bertipe `TEXT`, dengan accessor otomatis di model `Service` (`destination_url`, `image_card_url`, `custom_image`).

**Keamanan:**
- Validasi gambar kartu ilustrasi di sisi klien dan server: format wajib JPG, PNG, atau WEBP, tipe MIME divalidasi, dan ukuran berkas dibatasi maksimal 2 MB.
- Penyimpanan berkas menggunakan UUID acak dengan ekstensi dari MIME type isi file pada disk `serviceImage`.
- Penghapusan gambar kartu lama secara aman saat gambar diganti atau record dihapus, dengan penjagaan ketat awalan prefix path (`/assets/service/`) dan proteksi dari serangan directory traversal (`../`).
- Validasi tautan URL mencegah skema berbahaya (`javascript:`) dan validasi panjang string maksimal.

**Tampilan Admin & Fitur Baru:**
- **Pembaruan Tabel Standar Pelayanan (Admin):**
  - Menambahkan kolom **Gambar** dengan pratinjau thumbnail (60×42 px) kartu ilustrasi masing-masing bidang.
  - Aksi Ubah dan Hapus berbasis tombol ikon standar Material Symbols Outlined.
- **Modal Tambah & Ubah Standar Pelayanan Dirapikan:**
  - Lebar modal diperluas proporsional (550px) agar tidak sempit dan nyaman dibaca.
  - Penambahan input **Gambar Kartu Ilustrasi** dengan tombol kustom berikon `upload` ("Pilih Gambar Kartu...") menggantikan input file mentah browser yang kaku, dilengkapi thumbnail berukuran 88×60 px, nama berkas terpilih, dan pratinjau langsung.
  - Pilihan **Bentuk Konten** menggunakan segmented toggle `adm-pilihan` dengan ikon Material Symbols (`link` dan `upload_file`) yang rapi dan konsisten dengan modul lainnya, menggantikan radio button yang berantakan.
  - Pilihan **Tautan URL** dilengkapi ikon link di kiri dan tombol **Uji** di kanan untuk menguji tautan langsung di tab baru.
  - Validasi ukuran file instan 2 MB dengan SweetAlert2 di browser sebelum pengunggahan.
- **Halaman Publik `/layanan/standarpelayanan`:**
  - Menampilkan kartu ilustrasi responsif dengan judul bidang, gambar kartu, dan tautan aktif sesuai data admin.
  - Fallback anggun (*graceful fallback*) ke 5 kartu ilustrasi bawaan jika tabel belum terisi data.

| Status | File |
|---|---|
| [UBAH] | `app/Models/Service.php` |
| [UBAH] | `routes/web.php` |
| [UBAH] | `resources/views/sp.blade.php` |
| [UBAH] | `app/Http/Controllers/Admin/CustomizeServiceController.php` |
| [UBAH] | `resources/views/admin/customize/customize_layanan.blade.php` |

Total: 0 file baru, 5 file diubah.
Tidak ada file dihapus, tidak ada migrasi database.

**Langkah di server:** buka `/clear-cache` (**wajib** karena ada view dan route), lalu Ctrl+F5 di browser.

> Catatan data: Data 5 standar pelayanan bawaan (Sekretariat, Anggaran, Perbendaharaan dan Akuntansi, Aset, UPTD) telah disinkronkan dengan tautan resmi Google Drive dan ilustrasi masing-masing.

---

## 2026-11-24 — Perubahan 35: Kustomisasi FAQ BPKAD (Frequently Asked Questions)

**Bug yang diperbaiki:**
- **Pembersihan kode mati dan kebocoran `console.log`:** Halaman admin FAQ lama berisi potongan kode salinan dari modul lain (seperti judul `'Tahun Layanan'` dan upload gambar profil berprogres yang tidak relevan dengan FAQ), serta `console.log('asdasdas')`. Seluruh view ditulis ulang secara bersih dan rapi.
- **Respons controller tidak standar:** Controller lama mengembalikan teks mentah `'success'` saat menyimpan data alih-alih JSON `{status, message}` yang valid, dan mengembalikan string error mentah `$e->getMessage()` saat gagal menghapus data. Kini seluruh pesan direspons menggunakan JSON terstruktur ramah pengguna dalam Bahasa Indonesia dan pengecualian server dicatat ke log melalui `report($e)`.
- **Validasi dan sanitasi input:** Sebelumnya pertanyaan dan jawaban hanya divalidasi `required` tanpa batasan panjang teks maupun pembersihan tag berbahaya. Kini divalidasi ketat `question: required|string|max:500` dan `answer: required|string|max:5000`, serta dibersihkan dari tag HTML berbahaya untuk mencegah injeksi skrip.
- **Pembaruan DataTables & antarmuka aksi:** Mengganti DataTables 1.10.19 dan pustaka usang dengan DataTables 2.3.2 bs5 terstandar, layout `ADM_DT_TATA`, bahasa Indonesia `ADM_DT_BAHASA`, serta tombol aksi Ubah dan Hapus berbasis ikon Material Symbols Outlined.

**Keamanan:**
- Validasi ketat teks pertanyaan dan jawaban mencegah string kosong atau data meluap (*overflow*).
- Sanitasi HTML pada konten tanya jawab untuk mencegah potensi stored XSS.
- Kolom pertanyaan dan jawaban di-escape secara aman pada DataTables server-side.
- Seluruh aksi simpan dan hapus diverifikasi melalui middleware `auth` dan proteksi token CSRF.

**Tampilan Admin & Fitur Baru:**
- **Panel Terpadu Kustomisasi FAQ:**
  - Menggunakan komponen standar `x-admin.panel` (ikon `quiz`), `x-admin.tombol`, dan `x-admin.kosong`.
  - Tombol **Lihat di Website** yang membuka halaman publik `/faq` di tab baru.
  - Tombol **Tambah FAQ** di kanan atas panel untuk memunculkan modal pembuatan data baru.
  - Tabel DataTables 2.3.2 bs5 dengan kolom nomor, pertanyaan, cuplikan jawaban (dengan tombol interaktif "Selengkapnya" / "Tutup" untuk jawaban panjang), serta tombol aksi Ubah dan Hapus.
- **Modal Tambah & Ubah FAQ:**
  - Form terpadu untuk tambah baru maupun ubah data dengan textarea yang luas dan nyaman untuk pertanyaan dan jawaban multi-baris.
  - Penyimpanan asinkron via AJAX dengan pembaruan instan pada tabel tanpa memuat ulang (*reload*) halaman penuh.
  - Konfirmasi hapus terintegrasi SweetAlert2.
- Responsif penuh di desktop (1440px), laptop (1100px), dan ponsel (390px).

| Status | File |
|---|---|
| [UBAH] | `app/Http/Controllers/Admin/FaqController.php` |
| [UBAH] | `resources/views/admin/customize/customize_faq.blade.php` |

Total: 0 file baru, 2 file diubah.
Tidak ada file dihapus, tidak ada migrasi database.

**Langkah di server:** buka `/clear-cache`, lalu Ctrl+F5 di browser.

---

## 2026-11-24 — Perubahan 34: Kustomisasi Produk Hukum BPKAD (PERDA & PERWALI)

**Bug yang diperbaiki:**
- **Kerentanan kritis penghapusan publik tanpa autentikasi:** Route penghapusan data PERDA (`DELETE /produk-hukum/perda/delete/{id}`) dan PERWALI (`DELETE /produk-hukum/perwali/delete/{id}`) sebelumnya diletakkan pada grup route publik tanpa middleware `auth` pada controller landing page. Setiap pengguna anonim di internet bisa menghapus peraturan resmi. Route publik tersebut telah dihapus, dan fungsi penghapusan kini dilindungi secara aman di dalam route admin dengan middleware `auth` dan proteksi CSRF.
- **Tanpa validasi input sama sekali (0 validasi):** Controller lama menyimpan input tanpa validasi, memungkinkan data kosong atau format tautan berbahaya seperti `javascript:`. Kini diterapkan validasi ketat server-side untuk nama (`required|string|max:255`), jenis konten (`required|in:link,file`), dan tautan URL (`required_if|url:http,https|max:500`).
- **Upload berkas tanpa validasi MIME dan ekstensi dari nama kiriman pengguna:** Sebelumnya berkas disimpan dengan ekstensi kiriman pengguna (`$file->getClientOriginalExtension()`) tanpa memvalidasi MIME type maupun batasan ukuran 2 MB. Kini divalidasi ketat `mimes:pdf,jpg,jpeg,png,webp`, `mimetypes:...`, `max:2048` dan nama berkas disimpan acak dengan UUID serta ekstensi dari deteksi MIME type isi berkas.
- **Kebocoran exception dan dd() pada controller:** Kode controller lama memanggil `dd($e->getMessage())` pada blok catch jika terjadi kegagalan server. Diganti dengan penanganan exception ramah pengguna dalam Bahasa Indonesia, dan detail teknis dicatat ke log server melalui `report($e)`.
- **Tidak ada fitur ubah (edit) data:** Sebelumnya admin hanya bisa menambah dan menghapus tanpa bisa mengoreksi nama, tautan, atau berkas yang salah unggah. Kini tersedia fitur edit lengkap dengan modal intuitif.
- **Penghapusan berkas fisik saat data dihapus/diubah:** Sebelumnya saat record dihapus atau diganti, berkas lama ditinggalkan menjadi file yatim di server. Kini ditambahkan helper `hapusFile()` dengan verifikasi path awalan (`/assets/region-law/` dan `/assets/mayor-law/`) serta pencegahan directory traversal `../`.
- **Pembersihan pustaka usang:** Menghapus DataTables 1.10.19 dan CSS usang, digantikan dengan DataTables 2.3.2 bs5 terstandar.

**Keamanan:**
- Endpoint penghapusan dilindungi middleware `auth` dan token CSRF.
- Validasi berkas dokumen maks 2 MB di sisi server dan peramban, menolak SVG, PHP, dan berkas eksekusi.
- Penghapusan berkas fisik terlindung dari eksploitasi directory traversal.
- Disk `regionLaw` (`assets/region-law/`) dan `mayorLaw` (`assets/mayor-law/`) terkonfigurasi pada `config/filesystems.php`.

**Tampilan Admin & Fitur Baru:**
- **Panel Terpadu Kustomisasi Produk Hukum:**
  - Menggunakan komponen standar `x-admin.panel` (ikon `gavel`), `x-admin.tombol`, `x-admin.lencana`, dan `x-admin.kosong`.
  - Navigasi 2 tab terpadu: **Peraturan Daerah (PERDA)** dan **Peraturan Walikota (PERWALI)**, terintegrasi URL parameter `?tab=perda|perwali` dan badge jumlah data aktif.
  - Tombol **Lihat di Website** yang membuka halaman publik terkait di tab baru.
  - Tabel DataTables 2.3.2 bs5 dengan kolom nomor, nama peraturan, lencana jenis konten dokumen (`Tautan URL` / `Berkas Dokumen`), tanggal, serta tombol aksi Ubah dan Hapus.
- **Modal Tambah & Ubah Produk Hukum:**
  - Pemilih jenis konten segmented (`adm-pilihan`) antara Tautan URL dan Unggah Berkas.
  - Input tautan dilengkapi tombol **Uji Tautan** untuk memverifikasi URL sebelum disimpan.
  - Input berkas menampilkan info berkas aktif saat mode edit, serta validasi ukuran 2 MB di peramban.
  - Konfirmasi hapus terintegrasi SweetAlert2.
- Responsif penuh di desktop (1440px), laptop (1100px), dan ponsel (390px).

| Status | File |
|---|---|
| [UBAH] | `config/filesystems.php` |
| [UBAH] | `routes/web.php` |
| [UBAH] | `app/Http/Controllers/Admin/ProdukHukumController.php` |
| [UBAH] | `app/Http/Controllers/LandingPage/ProdukHukumController.php` |
| [UBAH] | `resources/views/admin/customize/produkhukum.blade.php` |

Total: 0 file baru (folder `public/assets/mayor-law/` dipastikan ada di server), 5 file diubah.
Tidak ada file dihapus, tidak ada migrasi database.

**Langkah di server:** buka `/clear-cache` (**wajib** karena ada perubahan route dan konfigurasi disk), lalu Ctrl+F5 di browser.

---

## 2026-11-24 — Perubahan 33: Kustomisasi Aduan BPKAD

**Bug yang diperbaiki:**
- **Pembersihan kode mati dan modal rusak:** Halaman lama berisi sekitar 200 baris kode salinan dari modul lain (seperti dropdown peraturan dan modal standar pelayanan yang tidak terpakai), serta pustaka usang. Seluruh view ditulis ulang menjadi bersih dan terstruktur.
- **Upload berkas tanpa disk terkonfigurasi dan tanpa sanitasi traversal:** Controller lama menggunakan `$file->move()` langsung ke folder tanpa disk `complaint` terdaftar dan tanpa pemeriksaan directory traversal `../`. Ditambahkan disk `'complaint'` di `config/filesystems.php` dan proteksi penghapusan berkas aman `hapusFile()`.
- **Validasi tahun dan statistik longgar:** Penambahan tahun dan pengubahan nilai statistik sebelumnya minim validasi sehingga rawan nilai negatif atau non-numerik. Kini divalidasi ketat (`year: digits:4|between:2000,2100|unique`, `value: integer|min:0|max:999999`, whitelist kolom `$field: total,process,finish`).
- **Kebocoran exception database:** Pengembalian error mentah `$e->getMessage()` ke pengguna diganti dengan penanganan exception ramah pengguna dalam Bahasa Indonesia, dan detail teknis dicatat ke log server melalui `report($e)`.
- **Integrasi tab dan tautan pengingat data:** Halaman mendukung perpindahan tab berbasis hash (`#pengelola-aduan` dan `#grafik`) yang sinkron dengan badge peringatan di sidebar/dashboard (`PengingatData`).

**Keamanan:**
- Validasi berkas lampiran SK Pengelola Aduan maks 2 MB di server dan di peramban (`mimes:pdf,jpg,jpeg,png,webp`, `mimetypes:...`, `max:2048`), menolak berkas berbahaya seperti PHP/SVG/skrip.
- Ekstensi berkas dihasilkan dari deteksi MIME type isi berkas dengan nama UUID acak.
- Penghapusan berkas lampiran diverifikasi memiliki awalan `/assets/complaint/` dan nama berkas tunggal (mencegah directory traversal).
- Validasi ketat nama kolom triwulan (`in:1,2,3,4,quarter_1..4`) dan nama kolom statistik (`in:total,process,finish`).

**Tampilan Admin & Fitur Baru:**
- **Panel Terpadu Kustomisasi Aduan:**
  - Menggunakan komponen standar `x-admin.panel` (ikon `campaign`), `x-admin.tombol`, `x-admin.lencana`, dan `x-admin.kosong`.
  - Sistem 2 tab modern (`.adu-nav-tabs`): **SK Pengelola Aduan** dan **Grafik & Rekap Aduan**.
- **Tab SK Pengelola Aduan:**
  - Tabel DataTables 2.3.2 bs5 menampilkan daftar dokumen SK per tahun, lencana berkas aktif dengan tombol **Lihat Dokumen SK** (ikon `open_in_new`), tombol **Unggah/Ganti Berkas**, tombol **Hapus Berkas**, dan tombol **Hapus Seluruh Tahun**.
  - Modal **Tambah Tahun SK** dan Modal **Unggah Berkas SK** terintegrasi SweetAlert2.
- **Tab Grafik & Rekap Aduan:**
  - Tabel DataTables 2.3.2 bs5 menampilkan statistik tahunan: Total Aduan, Sedang Diproses, Selesai Ditangani, dan Belum Diproses (dihitung otomatis secara proporsional).
  - Lencana statistik dengan warna informatif (`adu-stat-badge`).
  - Modal **Ubah Statistik Aduan** untuk memperbarui data total, sedang diproses, dan selesai ditangani secara aman.
  - Tombol aksi Ubah Statistik dan Hapus Tahun dengan konfirmasi SweetAlert2.
- Responsif penuh di desktop (1440px), laptop (1100px), dan ponsel (390px).

| Status | File |
|---|---|
| [UBAH] | `config/filesystems.php` |
| [UBAH] | `app/Http/Controllers/Admin/AduanController.php` |
| [UBAH] | `resources/views/admin/customize/customize_aduan.blade.php` |

Total: 0 file baru, 3 file diubah.
Tidak ada file dihapus, tidak ada migrasi database.

**Langkah di server:** buka `/clear-cache` (**wajib** untuk memperbarui konfigurasi disk `complaint`), lalu Ctrl+F5 di browser.

---

## 2026-11-24 — Perubahan 32: Kustomisasi Layanan BPKAD

**Bug yang diperbaiki:**
- **Upload berkas tanpa validasi ketat:** Controller lama menggunakan `generateImageName` dan `uploadImage` dari helper lama tanpa memvalidasi MIME type berkas, hanya mengecek `max:2000`, sehingga berkas berbahaya (seperti PHP/SVG/skrip) dapat diunggah. Diganti dengan validasi ketat server-side (`mimes:jpg,jpeg,png,webp`, `mimetypes:...`, `max:2048`) dan nama UUID acak dengan ekstensi dari MIME berkas asli.
- **Penghapusan berkas rentan traversal path:** Kode lama menggunakan fungsi raw `unlink(public_path() . $path)` tanpa verifikasi awalan folder maupun sanitasi `../`. Diganti dengan helper `hapusFile()` yang memverifikasi path awalan (`/assets/service/` dan `/assets/public-service/`) serta mencegah directory traversal.
- **Tautan Standar Pelayanan tanpa validasi format:** Sebelumnya tautan URL Standar Pelayanan tidak divalidasi dengan format URL, memungkinkan injeksi skrip `javascript:`. Kini divalidasi ketat `url:http,https|max:500`.
- **Bug edit Standar Pelayanan tanpa unggah berkas baru:** Pada controller lama, validasi `required` selalu diterapkan pada input berkas saat edit sehingga pengguna dipaksa mengunggah berkas baru setiap kali hanya ingin memperbarui nama bidang. Kini berkas lama tetap dipertahankan jika tidak ada berkas baru yang diunggah.
- **Kebocoran exception database:** Pesan error mentah PHP/SQL (`$e->getMessage()`) ke antarmuka pengguna diganti dengan penanganan exception ramah pengguna dalam Bahasa Indonesia, dan detail teknis dicatat ke log server melalui `report($e)`.
- **Query Maklumat Pelayanan publik lebih presisi:** Endpoint publik `ProfileController::maklumat_data()` diperbaiki dari sebelumnya mengambil sembarang baris pertama `Service::first()` menjadi secara spesifik mengambil data `Service::where('service_type', 1)->first()`.
- **Pembersihan pustaka ganda dan usang:** View admin lama sepanjang hampir 1.000 baris dengan inline JavaScript yang bercampur, HTML tidak standar, dan pustaka usang ditulis ulang menjadi rapi, bersih, dan konsisten.

**Keamanan:**
- Validasi berkas gambar dan PDF maks 2 MB di server dan di browser.
- Ekstensi berkas dihasilkan dari deteksi MIME type isi berkas, bukan dari nama kiriman pengguna.
- Penyimpanan berkas menggunakan disk `serviceImage` (`assets/service/`) dan `publicService` (`assets/public-service/`).
- Validasi nama kolom parameter triwulan SKM (`in:quarter_1,quarter_2,quarter_3,quarter_4`), mencegah modifikasi kolom tak berwenang.

**Tampilan Admin & Fitur Baru:**
- **Panel Terpadu Kustomisasi Layanan:**
  - Menggunakan komponen standar `x-admin.panel` (ikon `support_agent`), `x-admin.tombol`, `x-admin.lencana`, dan `x-admin.kosong`.
  - Sistem navigasi 4 tab modern (`.lyn-nav-tabs`): **Maklumat Pelayanan**, **Standar Pelayanan**, **Survei Kepuasan (SKM)**, dan **Informasi Layanan**, terintegrasi dengan URL query parameter `?tab=...` dan hash `#...` serta kompatibel penuh dengan `PengingatData`.
- **Tab Maklumat Pelayanan & Informasi Layanan:**
  - Area pratinjau gambar aktif berlatar bersih dengan border dashed yang proporsional.
  - Pratinjau langsung di peramban (*live client-side preview*) saat berkas baru dipilih.
  - Tombol pintas **Lihat di Website** untuk membuka halaman publik terkait di tab baru.
  - Dialog konfirmasi penyimpanan menggunakan SweetAlert2.
- **Tab Standar Pelayanan (SP):**
  - Tabel DataTables 2.3.2 bs5 dengan kolom nomor, bidang/layanan, lencana jenis konten (`Berkas` / `Tautan URL`), tautan/berkas dengan ikon `open_in_new`, dan tombol aksi ikonik Ubah & Hapus.
  - Modal Tambah & Ubah dengan pemilih jenis konten (`Tautan URL` atau `Unggah Berkas`), tombol **Uji Tautan**, dan penyimpanan via AJAX tanpa reload halaman penuh.
- **Tab Survei Kepuasan Masyarakat (SKM):**
  - Tabel per tahun yang menampilkan status infografis Triwulan I hingga IV lengkap dengan thumbnail gambar, tombol **Ubah/Unggah**, dan tombol **Hapus Berkas**.
  - Modal **Tambah Tahun** dengan pilihan dropdown tahun yang intuitif.
  - Modal **Unggah Berkas SKM** dengan pratinjau gambar dan validasi 2 MB di sisi peramban.
  - Tombol hapus seluruh tahun dengan konfirmasi SweetAlert2.
- Responsif penuh di desktop (1440px), laptop (1100px), dan ponsel (390px).

| Status | File |
|---|---|
| [UBAH] | `app/Http/Controllers/Admin/CustomizeServiceController.php` |
| [UBAH] | `app/Http/Controllers/Admin/PublicServiceController.php` |
| [UBAH] | `app/Http/Controllers/LandingPage/ProfileController.php` |
| [UBAH] | `resources/views/admin/customize/customize_layanan.blade.php` |

Total: 0 file baru + 4 file diubah.
Tidak ada file dihapus, tidak ada migrasi database.

**Langkah di server:** buka `/clear-cache` (opsional — cache view), lalu Ctrl+F5 di browser.

---
## 2026-11-23 — Perubahan 31: Kustomisasi Video YouTube

**Bug yang diperbaiki:**
- Bug parser regex tautan YouTube: controller lama hanya mencocokkan tautan dengan pola kaku `watch?v=`, sehingga jika pengguna memasukkan tautan pendek `youtu.be/`, YouTube Shorts, maupun kode tag `<iframe ...>` seperti yang diminta di instruksi form lama, `preg_match` gagal dan fungsi tidak merespons apa pun (*blank response* tanpa pesan error). Ditambahkan fungsi parser pintar `ekstrakYoutubeId()` yang mampu mengekstrak 11 karakter ID video YouTube dari semua varian URL resmi (watch, share youtu.be, shorts, live, maupun tag iframe).
- Potensi celah XSS dari raw output `{!! $data ? $data->url : '' !!}` pada form lama dibersihkan.
- Pustaka ganda dan usang dibersihkan: jQuery 3.4.1 (dimuat ulang), Alpine.js, dan DataTables versi 1.10.19 dihapus. Diganti dengan DataTables 2.3.2 bs5 terpadu.
- Pesan error teknis database (`$e->getMessage()`) saat gagal menghapus video diganti dengan respons ramah berbahasa Indonesia dan dicatat ke log server.

**Keamanan:**
- Penguncian URL kanonik aman (`https://www.youtube.com/embed/{VIDEO_ID}`): hanya ID 11 karakter alfanumerik yang diekstrak dan dibentuk menjadi URL embed resmi YouTube. Hal ini mutlak mencegah injeksi tautan berbahaya atau skrip `javascript:` pada atribut `src` iframe pemutar video di halaman Beranda website.
- Validasi input string maksimal 1.000 karakter menolak masukan sampah atau string tak berujung.

**Tampilan Admin & Fitur Baru:**
- **Tabel Video YouTube:**
  - Memakai komponen bersama `x-admin.panel`, `x-admin.tombol`, `x-admin.lencana`, dan DataTables 2.3.2 (`window.ADM_DT_TATA` & `window.ADM_DT_BAHASA`).
  - Kolom thumbnail video berasio 16:9 (`img.youtube.com/vi/{id}/mqdefault.jpg`) lengkap dengan ikon putar (*play icon overlay*).
  - Label ID video YouTube unik dengan lencana merah dan tautan langsung ke video di YouTube.
  - Tombol aksi ikonik: Buka di YouTube, Ubah Tautan, dan Hapus Video dengan dialog konfirmasi SweetAlert2.
- **Form Tambah & Ubah Video:**
  - Tata letak 2 kolom: kolom input URL/kode embed di kiri dan kartu pratinjau pemutar video (*live YouTube player*) di kanan.
  - Pratinjau video interaktif otomatis: saat admin mengetik atau menempelkan tautan/iframe YouTube, pemutar video di sisi kanan langsung memuat video tersebut sehingga admin bisa langsung menguji kebenaran video sebelum menyimpan.
  - Tombol aksi **Buka di YouTube** untuk mengetes video di tab baru.
  - Tips panduan format tautan yang didukung.
- Responsif penuh di desktop (1440px), laptop (1100px), dan ponsel (390px).

| Status | File |
|---|---|
| [UBAH] | `app/Http/Controllers/Admin/YoutubeVideoController.php` |
| [UBAH] | `resources/views/admin/customize/customize_youtube_video.blade.php` |
| [UBAH] | `resources/views/admin/customize/customize_youtube_video_form.blade.php` |

Total: 0 file baru + 3 file diubah.
Tidak ada file dihapus, tidak ada migrasi database.

**Langkah di server:** buka `/clear-cache` (opsional — cache view), lalu Ctrl+F5 di browser.

---
---
## 2026-11-23 — Perubahan 30: Kustomisasi Kontak Profil BPKAD

**Bug yang diperbaiki:**
- Bagian form Akun Media Sosial sebelumnya disembunyikan paksa (`style="display: none"`) karena controller lama dan model salah memetakan kolom database `social_media` (bertipe JSON) sebagai kolom tabel tersendiri (`$data->$field`). Akun media sosial (Instagram, Facebook, Twitter/X, YouTube) kini dimunculkan kembali dengan pemetaan otomatis JSON yang aman dan dua arah.
- Perbaikan TypeError fatal pada rute `customize.contact.profile` metode POST: method `index()` sebelumnya memanggil `patch_data($data)` dengan argumen berupa model bukannya instance `Request`, menyebabkan TypeError di PHP 8 saat form disubmit ke route indeks.
- Penghapusan log keliru pada controller lama: `Log::error('Gagal update contact profile: ')` yang tercatat justru saat operasi berhasil (`DB update/create sukses`).
- Penulisan aturan validasi yang salah letak di dalam atribut `$fillable` model `ContactProfile` dibersihkan.
- Dependensi Alpine.js yang usang dan tidak terpakai dihapus dari tampilan.

**Keamanan:**
- Pencegahan Stored XSS pada footer website: input teks `address` dan `office_hours` yang ditampilkan via `innerHTML` di skrip footer publik seluruh halaman website disaring wajib dengan `strip_tags()` untuk membuang tag `<script>` atau event handler `onerror` berbahaya.
- Validasi ketat tautan URL Google Maps (`location`) dan seluruh akun media sosial (`url:http,https`) mencegah serangan XSS melalui tautan `javascript:`.
- Validasi format email resmi kedinasan (`required|email|max:150`) dan nomor telepon (`required|string|max:50`).

**Tampilan Admin & Fitur Baru:**
- Memakai komponen bersama `x-admin.panel`, `x-admin.tombol`, dan tata letak per seksi terstruktur rapi:
  1. **Informasi Kontak Utama:** Email resmi, nomor telepon operasional, alamat kantor, dan jam pelayanan kantor.
  2. **Peta Lokasi Google Maps:** Input tautan Google Maps lengkap dengan tombol **Uji Peta** untuk langsung memverifikasi titik lokasi di tab baru sebelum disimpan.
  3. **Akun Media Sosial Resmi:** Kolom tautan terpisah untuk Instagram, Facebook, Twitter/X, dan YouTube, masing-masing dilengkapi tombol **Uji Tautan** interaktif.
- Tombol **Lihat di Footer Website** di kanan atas panel untuk langsung membuka bagian kontak di website publik.
- Tombol **Simpan Perubahan** di bagian atas dan bawah form dengan indikator *loading spinner*.
- Responsif penuh di desktop (1440px), laptop (1100px), dan ponsel (390px).

| Status | File |
|---|---|
| [UBAH] | `app/Http/Controllers/Admin/ContactProfileController.php` |
| [UBAH] | `app/Models/ContactProfile.php` |
| [UBAH] | `resources/views/admin/customize/customize_contact_profile.blade.php` |

Total: 0 file baru + 3 file diubah.
Tidak ada file dihapus, tidak ada migrasi database.

**Langkah di server:** buka `/clear-cache` (opsional — cache view), lalu Ctrl+F5 di browser.

---
---
## 2026-11-23 — Perubahan 29: Kustomisasi Aplikasi Online

**Bug yang diperbaiki:**
- Controller `OnlineApplicationController` sebelumnya menggunakan helper unggah lama (`generateImageName` & `uploadImage`) yang mengekstrak ekstensi dari nama file kiriman klien tanpa validasi MIME asli di server. Sekarang diganti dengan upload aman: validasi MIME asli, batas ukuran ketat 2 MB, nama file acak UUID, dan ekstensi dari isi file.
- File logo/icon lama tidak pernah terhapus saat diganti dengan logo baru maupun saat data aplikasi dihapus, menyebabkan penumpukan file yatim (*orphaned files*) di folder `assets/application/`. Sekarang file logo lama otomatis dihapus saat diganti atau saat record aplikasi dihapus.
- Celah keamanan penghapusan file lama `deleteImg` diganti dengan `pathAman()` yang memvalidasi prefix `/assets/application/` dan mencegah traversal `../`.
- Pustaka ganda dan usang dihapus dari tampilan: jQuery 3.4.1 (dimuat ulang di view padahal sudah ada di layout), Alpine.js, dan DataTables versi 1.10.19. Diganti dengan DataTables 2.3.2 bs5 terpadu.
- Pesan error teknis database (`$e->getMessage()`) yang sebelumnya bocor langsung ke respons JSON saat gagal hapus diganti dengan pesan ramah berbahasa Indonesia dan pelaporan ke Laravel log via `report($e)`.

**Keamanan:**
- Validasi ketat format URL aplikasi (`required|url:http,https|max:500`) — secara mutlak mencegah celah keamanan XSS melalui tautan `javascript:` pada tombol tautan aplikasi di halaman publik Beranda.
- Validasi tipe file dan ukuran pada upload icon (`mimes:jpg,jpeg,png,webp|max:2048`) menolak executable, file teks, atau skrip PHP.
- Seluruh teks input (`name`, `short_description`, `description`) divalidasi batas panjangnya dan di-escape aman dengan fungsi `e()` sebelum ditampilkan ke tabel.

**Tampilan Admin & Fitur Baru:**
- **Tabel Aplikasi Online:**
  - Memakai komponen bersama `x-admin.panel`, `x-admin.tombol`, dan DataTables 2.3.2 dengan standar tata letak `window.ADM_DT_TATA` dan bahasa Indonesia `window.ADM_DT_BAHASA`.
  - Pratinjau thumbnail logo aplikasi (44×44 px) dengan fallback ikon jika gambar gagal dimuat.
  - Tautan nama aplikasi langsung dilengkapi tombol kecil "Buka Tautan" ke tab baru.
  - Aksi baris berupa tombol ikon terpadu: Buka Website, Ubah Data, dan Hapus Aplikasi dengan dialog konfirmasi SweetAlert2.
- **Form Tambah & Ubah Aplikasi:**
  - Tata letak 2 kolom profesional: kolom kiri untuk informasi aplikasi (nama, URL, deskripsi singkat, deskripsi panjang) dan kolom kanan (sticky) untuk unggah logo & aksi simpan.
  - Fitur **Uji Tautan**: tombol praktis untuk langsung mengetes apakah URL aplikasi dapat dibuka di tab baru sebelum disimpan.
  - Kotak pratinjau logo instan dengan validasi ukuran file di sisi klien (peringatan langsung jika melebihi 2 MB).
  - Indikator *loading spinner* pada tombol simpan untuk mencegah *double submit*.
- Responsif penuh di desktop (1440px), laptop (1100px), dan ponsel (390px).

| Status | File |
|---|---|
| [UBAH] | `app/Http/Controllers/Admin/OnlineApplicationController.php` |
| [UBAH] | `resources/views/admin/customize/customize_aplikasi_online.blade.php` |
| [UBAH] | `resources/views/admin/customize/customize_aplikasi_online_form.blade.php` |

Total: 0 file baru + 3 file diubah.
Tidak ada file dihapus, tidak ada migrasi database.

**Langkah di server:** buka `/clear-cache` (opsional — cache route/view), lalu Ctrl+F5 di browser.

---
---
## 2026-11-23 — Perubahan 28: Kustomisasi Bidang BPKAD (Sekretariat, Anggaran, Perbendaharaan, Aset, UPTD)

**Bug yang diperbaiki:**
- Bug duplikasi data bidang: controller sebelumnya melakukan looping pada seluruh record `Sector::all()`, sehingga variabel bidang tertimpa oleh record duplikat terakhir di tabel database, sedangkan halaman publik mengambil baris pertama (`Sector::where('type', $type)->first()`). Sekarang pencarian dan pembaruan data bidang selalu menggunakan baris kanonik yang sama persis dengan halaman publik.
- Controller `bidang()` sebelumnya tanpa validasi sama sekali dan membocorkan exception teknis database ke antarmuka pengguna (`gagal merubah data...`). Sekarang divalidasi ketat dengan pesan ramah berbahasa Indonesia.
- Unggah foto kegiatan bidang sebelumnya menggunakan helper lama yang rentan (ekstensi dari nama file kiriman klien, tanpa batas ukuran 2 MB, tanpa validasi MIME). Sekarang menggunakan validasi MIME asli di server, batas ketat 2 MB, dan nama file acak UUID.
- Penghapusan foto sebelumnya menggunakan `unlink()` langsung tanpa perlindungan directory traversal (`../`). Sekarang dilindungi fungsi `pathAmanSector()` dengan pencegahan traversal dan pengecekan prefix folder `assets/sector/`.
- Dependensi lama Dropzone CSS/JS, jQuery ganda, serta skrip usang/kode mati (`alert('gambar dihapus')`, `console.log`) dihapus total dari halaman admin bidang.

**Keamanan:**
- Validasi tipe bidang (`in:secretarial,budget,financial,asset,uptd`) mencegah injeksi tipe bidang tak dikenal.
- Seluruh teks input dari editor Summernote (`job`, `sub_sector`, `sub_sector_job`) disaring wajib menggunakan `BersihkanHtml::bersihkan()` untuk mencegah serangan XSS tersimpan (*Stored XSS*).
- Validasi ketat unggah gambar di sisi server menolak file berbahaya (skrip PHP, SVG bereksekusi, executable) dan membatasi ukuran maksimal 2048 KB (2 MB).
- Penghapusan gambar menggunakan model binding / ID database terverifikasi, bukan path kiriman langsung dari pengguna.

**Tampilan Admin & Fitur Baru:**
- Memakai komponen bersama `x-admin.panel`, `x-admin.tombol`, `x-admin.lencana`, dan `x-admin.kosong`.
- Navigasi tab interaktif modern untuk 5 bidang BPKAD (Sekretariat, Bidang Anggaran, Bidang Perbendaharaan & Akuntansi, Bidang Aset, dan UPTD) lengkap dengan ikon dan lencana jumlah foto tersimpan secara dinamis.
- Pengunggah foto mandiri dengan antarmuka seret-lepas (*drag & drop*), indikator progres unggah per file, pratinjau instan kartu foto, dan dukungan memilih banyak foto sekaligus.
- Galeri foto kegiatan bidang interaktif: pratinjau thumbnail berasio 16:10, deteksi otomatis file fisik rusak/hilang, informasi dimensi resolusi dan ukuran file, tombol buka ukuran penuh di tab baru, serta tombol hapus dengan konfirmasi SweetAlert2.
- Editor teks kaya Summernote yang nyaman dengan tinggi yang memadai untuk Tugas Pokok Bidang (220 px), Daftar Sub Bidang (180 px), dan Tugas Pokok Sub Bidang (280 px).
- Tombol dropdown "Lihat di Website" di kanan atas panel untuk membuka langsung halaman masing-masing bidang di tab baru.
- Responsif penuh di desktop (1440px), laptop (1100px), dan ponsel (390px).

| Status | File |
|---|---|
| [UBAH] | `app/Http/Controllers/Admin/CustomizeController.php` |
| [UBAH] | `app/Http/Controllers/LandingPage/SectorController.php` |
| [UBAH] | `routes/web.php` |
| [UBAH] | `resources/views/admin/customize/customize_bidang.blade.php` |

Total: 0 file baru + 4 file diubah.
Tidak ada file dihapus, tidak ada migrasi database.

**Langkah di server:** buka `/clear-cache` (**wajib** — ada route baru untuk upload & destroy foto bidang), lalu Ctrl+F5 di browser.

> Catatan data: Ditemukan baris duplikat lama pada tabel `sectors` (id 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16) yang dibuat oleh controller lama. Controller baru sekarang secara konsisten mengarahkan pembaruan ke baris kanonik yang digunakan oleh halaman publik (id 1, 2, 3, 4, 17) tanpa mengubah data historis yang ada.

---
---
## 2026-11-23 — Perubahan 27: Kustomisasi Profil BPKAD (Visi, Misi, Motto, Struktur, SK Pengelola Web)

**Bug yang diperbaiki:**
- Controller profil sebelumnya sama sekali tanpa validasi: teks kosong bisa tersimpan, URL tidak divalidasi, dan error exception teknis dibocorkan langsung ke layar (`$e->getMessage()`). Sekarang seluruh input divalidasi dengan pesan Indonesia ramah.
- Helper unggah gambar lama (`generateImageName` & `uploadImage`) diganti dengan upload aman: validasi MIME asli di server, batas ukuran 2 MB, nama file acak UUID, ekstensi dari isi file.
- File gambar struktur lama tidak pernah terhapus saat diganti, meninggalkan sampah file di folder publik `assets/structure/`. Sekarang file lama otomatis dihapus saat diganti atau dihapus oleh admin.
- Opsi hapus gambar struktur organisasi: admin kini dapat mencentang "Hapus Gambar" bila bagan struktur sedang diperbarui/belum siap.
- Teks Motto di database sebelumnya tercemar 37 KB sampah markup Microsoft Word XML (`<!--[if gte mso 9]>`). Ditambahkan pembersih komentar & XML Word otomatis pada `BersihkanHtml`.
- Kode mati JavaScript (`check()`, `console.log`, fungsi Alpine `showImage()`) dihapus dari tampilan. Summernote diinisialisasi aman di dalam `$(function(){...})`.

**Keamanan:**
- Validasi ketat pada tautan SK Pengelola Website (`nullable|url:http,https|max:500`) — mencegah potensi celah XSS via `javascript:` pada tag `<iframe>` di halaman publik.
- Seluruh input Summernote (`vision`, `mission`, `motto`) disaring wajib dengan `BersihkanHtml::bersihkan()` untuk membuang skrip berbahaya (`<script>`, atribut `onerror`, event listener).
- Validasi file gambar struktur organisasi menolak ekstensi berbahaya (PHP, executable, SVG berisi skrip).

**Tampilan Admin & Fitur Baru:**
- Memakai komponen bersama `x-admin.panel`, `x-admin.tombol`, dan tata letak terstruktur per bagian:
  1. **Visi & Misi BPKAD:** Editor visual Summernote (format tebal, miring, daftar poin/penomoran; tinggi Misi diperluas 260 px) dengan tautan langsung ke halaman publik.
  2. **Motto Organisasi:** Editor Summernote diperluas tinggi tampilannya menjadi 360 px (sebelumnya 120 px) agar seluruh butir penjelasan motto & nilai integritas terbaca luas dan nyaman diedit tanpa scrolling di area sempit. Tautan langsung ke halaman publik.
  3. **Bagan Struktur Organisasi:** Pratinjau gambar saat ini, tombol lihat ukuran penuh, opsi hapus gambar, dan area unggah seret-lepas (*drag & drop*) dengan pratinjau instan & deteksi batas 2 MB di klien.
  4. **Dokumen SK Pengelola Website:** Input URL dengan tombol **Uji Tautan** untuk langsung menguji kelayakan link di tab baru.
- Menu dropdown **Lihat di Website** di kanan atas panel untuk membuka langsung halaman Visi Misi, Motto, Struktur Organisasi, atau SK Pengelola Web.
- Tombol **Simpan Perubahan** di atas & bawah form dengan indikator *loading* saat memproses.
- Responsif penuh di desktop (1440px), laptop (1100px), dan ponsel (390px).

| Status | File |
|---|---|
| [UBAH] | `app/Http/Controllers/Admin/CustomizeController.php` |
| [UBAH] | `app/Support/BersihkanHtml.php` |
| [UBAH] | `routes/web.php` |
| [UBAH] | `resources/views/admin/customize/customize_profil.blade.php` |

Total: 0 file baru + 4 file diubah.
Tidak ada file dihapus, tidak ada migrasi database.

**Langkah di server:** buka `/clear-cache` (**wajib** — ada pembaruan route), lalu Ctrl+F5 di browser.

> Catatan data (lokal): di `public/assets/structure/` ditemukan 4 file lama yang tidak terdaftar di database (tersisa 1 file aktif). File sampah lama di server dapat dicek dan dibersihkan manual jika diperlukan.

---
---
## 2026-11-23 — Perubahan 26: Kustomisasi Sejarah BPKAD (Admin & Publik)

**Bug yang diperbaiki:**
- Form teks sejarah sebelumnya sama sekali tidak memiliki validasi di server — input kosong atau spasi bisa tersimpan tanpa peringatan. Sekarang divalidasi minimal 10 karakter dan maksimal 20.000 karakter dengan pesan ramah.
- Alpine.js dimuat dari CDN luar meski tidak digunakan sama sekali di halaman admin Sejarah → dihapus (mengurangi dependensi luar & mempercepat buka halaman).
- Tampilan notifikasi sebelumnya memakai class Tailwind campuran yang berantakan; error handling membocorkan status rollback internal. Sekarang memakai SweetAlert standar admin dengan pesan bahasa Indonesia yang jelas.
- Teks sejarah di halaman publik sebelumnya tidak memformat baris baru (line breaks) jika ditulis tanpa tag HTML. Sekarang baris baru dan paragraf otomatis tersusun rapi.

**Keamanan:**
- Penyaringan XSS wajib via `BersihkanHtml::bersihkan()` di controller sebelum disimpan ke database, mencegah injeksi skrip berbahaya (`<script>`, atribut `onerror`, tautan `javascript:`).
- Di halaman publik `sejarah.blade.php`, teks yang tidak memiliki tag HTML diproses aman dengan `nl2br(e($data->history))`, memastikan seluruh karakter khusus di-escape sempurna dari serangan XSS.

**Tampilan Admin & Fitur Baru:**
- Memakai komponen bersama `x-admin.panel`, `x-admin.tombol`, dan kelas CSS standar `adm-halaman`.
- Tata letak 2 kolom responsif:
  - **Kolom Kiri:** Area form teks sejarah dengan textarea yang nyaman, status perubahan data (*Belum diubah / Ada perubahan*), penghitung live (jumlah karakter, jumlah kata, estimasi waktu baca), tombol Reset teks ke isi semula, serta tips penulisan paragraf.
  - **Kolom Kanan:** Pratinjau ganda langsung (*real-time*): pratinjau tampilan di **Halaman Profil Sejarah** dan pratinjau potongan 6 baris di **Ringkasan Footer Website** sesuai tampilan website publik sebenarnya.
- Tombol aksi: **Lihat di Website** (membuka `/profil/sejarah` di tab baru) dan **Simpan Perubahan** (atas & bawah, dengan proteksi loading saat menyimpan serta peringatan bila meninggalkan halaman sebelum menyimpan).
- Desain responsif sempurna di layar lebar (1440px), laptop (1100px), dan ponsel (390px).

| Status | File |
|---|---|
| [UBAH] | `app/Http/Controllers/Admin/CustomizeController.php` |
| [UBAH] | `routes/web.php` |
| [UBAH] | `resources/views/admin/customize/customize_beranda.blade.php` |
| [UBAH] | `resources/views/sejarah.blade.php` |

Total: 0 file baru + 4 file diubah.
Tidak ada file dihapus, tidak ada migrasi database.

**Langkah di server:** buka `/clear-cache` (**wajib** — ada pembaruan route), lalu Ctrl+F5 di browser.

---
---
## 2026-11-23 — Perubahan 25: Kustomisasi Website — hapus tab atas + Slider Utama baru

**Tab menu di atas semua halaman Kustomisasi Website dihapus** (navigasi cukup lewat sidebar).

**Keamanan Slider (penting):**
- Sebelumnya server **tidak memeriksa file yang diunggah** dan memakai ekstensi dari nama file pengguna —
  file `.php` bisa diunggah ke folder publik. Sekarang hanya JPG/PNG/WEBP, maks **2 MB**, isi file dicek,
  nama & ekstensi dibuat server.
- Sebelumnya hapus gambar memakai path file kiriman browser (bisa dipakai menghapus file lain di server,
  mis. `/../.env`). Sekarang hapus berdasarkan ID dan path dicek harus di dalam `/assets/slider/`.
- Pesan error tidak lagi menampilkan detail teknis server.

**Tampilan Slider Utama:**
- Kartu gambar dengan rasio sama seperti di Beranda (terlihat bagian yang terpotong), nomor urut slide,
  ukuran piksel & ukuran file, label **Ukuran sesuai / Resolusi rendah / Gambar tegak**.
- Tambah gambar: klik atau seret, bisa beberapa sekaligus, dengan progress per gambar; file yang salah
  format / > 2 MB langsung diberi tahu tanpa menggagalkan gambar lain.
- Hapus dengan konfirmasi (ada pratinjau gambar). Tombol "Lihat di Beranda".
- Tips ukuran gambar (±1920 × 850 px) & peringatan bila slider kosong.
- Urutan slide di Beranda kini pasti sesuai urutan unggah (sebelumnya tanpa urutan).
- Library lama yang tidak perlu dihapus dari halaman ini (Dropzone, Alpine, Slick, jQuery ganda).

| Status | File |
|---|---|
| [BARU] | `resources/views/admin/customize/partials/kartu-slider.blade.php` |
| [UBAH] | `app/Http/Controllers/Admin/SliderController.php` |
| [UBAH] | `app/Http/Controllers/LandingPage/HomeController.php` |
| [UBAH] | `routes/web.php` |
| [UBAH] | `resources/views/admin/customize/base.blade.php` |
| [UBAH] | `resources/views/admin/customize/customize_slider.blade.php` |

Total: 1 file baru (buat folder `resources/views/admin/customize/partials/` di server) + 5 file diubah.
Tidak ada file dihapus, tidak ada migrasi database.

**Langkah di server:** buka `/clear-cache` (**wajib** — ada perubahan route), lalu Ctrl+F5 di browser.

> Catatan data (lokal): di `public/assets/slider/` ada 12 file tetapi hanya 1 yang terdaftar di database —
> sisanya file lama yang tidak terpakai. Cek juga di server sebelum dibersihkan.

---
---
## 2026-11-23 — Perubahan 24: Filter di daftar Artikel (admin)

Bilah filter baru di atas tabel artikel (menggantikan kotak cari bawaan tabel):
- **Cari** judul artikel.
- **Tanggal dari – sampai** (tidak bisa memilih tanggal setelah hari ini; bila terbalik, server menukar otomatis).
- **Jenis**: Ketik artikel / Link.
- **Headline**: Headline / Bukan headline.
- **Cover**: Ada cover / Tanpa cover.
- Tombol **Reset** muncul bila ada filter aktif; filter yang dipakai diberi latar oranye lembut.
- Filter diproses di server (berlaku untuk semua halaman tabel, bukan hanya halaman yang tampil).
  Nilai filter yang tidak valid diabaikan.
- Filter tetap tersimpan saat kembali dari halaman Ubah Artikel (selama tab browser masih terbuka).
- Bila hasil kosong, muncul pesan "Tidak ada artikel yang cocok dengan filter" + tautan Reset filter.
- Tata letak: 1 baris di layar lebar, 2 baris di laptop kecil/tablet, 2 kolom di HP.

| Status | File |
|---|---|
| [UBAH] | `app/Http/Controllers/Admin/ArticleController.php` |
| [UBAH] | `resources/views/admin/artikel/artikel.blade.php` |

Tidak ada file baru/dihapus, tidak ada migrasi database.

**Langkah di server:** buka `/clear-cache`, lalu Ctrl+F5 di browser.

> Kedua file juga ada di Perubahan 23 — bila belum di-upload, cukup upload versi terbaru sekali saja.

---
---
## 2026-11-23 — Perubahan 23: Perbaikan bug, keamanan & tampilan baru modul Artikel (admin)

**Bug yang diperbaiki:**
- Penulis asli artikel tertimpa nama admin yang terakhir mengubah → sekarang penulis asli tetap.
- Alamat (slug) artikel berubah setiap disimpan sehingga tautan yang sudah dibagikan rusak → slug tetap.
- Cover lama tidak pernah dihapus saat diganti/artikel dihapus → file lama ikut dihapus (sampah file berkurang).
- Pratinjau cover & pesan gagal unggah gambar tidak jalan (Alpine & SweetAlert tidak dimuat) → diperbaiki.
- Pilihan "Ketik artikel / Link" hilang setelah validasi gagal → tetap terpilih.
- Link & tanggal tidak divalidasi (ada artikel bertanggal "Invalid date") → tanggal wajib, tidak boleh
  melewati hari ini; link wajib diawali http:// atau https://.
- Isi artikel kosong (`<p><br></p>`) bisa tersimpan → ditolak.
- Tidak ada notifikasi berhasil di daftar artikel → ditambahkan.
- Pratinjau cover tampil sebagai ikon gambar rusak bila file cover tidak ada di server → tampil area kosong.
- Artikel jenis Link di website publik hanya menampilkan URL mentah → sekarang ada kotak
  "Artikel ini dipublikasikan di situs …" + tombol **Baca di sumber asli**.

**Keamanan:**
- Cover hanya boleh JPG/PNG/WEBP, maks **2 MB**, isi file dicek (bukan hanya nama); nama & ekstensi file dibuat server.
- Gambar di editor: maks 2 MB (sebelumnya 5 MB), SVG ditolak (bisa berisi script).
- Isi artikel disaring di server (`app/Support/BersihkanHtml.php`): script, form, event `onclick/onerror`,
  tautan `javascript:` dll dibuang; iframe hanya dari YouTube/Vimeo/Google. Sudah dicek: tidak ada artikel
  lama yang berubah tampilannya.
- Judul artikel di tabel tidak lagi bisa menyisipkan HTML/script (XSS).
- Pesan error tidak lagi menampilkan detail teknis server.

**Tampilan:**
- Daftar artikel: panel + tabel komponen admin, thumbnail cover, label Headline / Link, nama penulis,
  tanggal berbahasa Indonesia, tombol Lihat / Ubah / Hapus berikon, konfirmasi hapus.
- Form: 2 kolom — isi artikel di kiri; Pengaturan (tanggal, headline), Cover (klik/seret gambar) dan
  tombol simpan di kanan. Pilihan jenis konten berupa kartu besar.

| Status | File |
|---|---|
| [BARU] | `app/Support/BersihkanHtml.php` |
| [UBAH] | `app/Http/Controllers/Admin/ArticleController.php` |
| [UBAH] | `resources/views/admin/artikel/artikel.blade.php` |
| [UBAH] | `resources/views/admin/artikel/artikel-form.blade.php` |
| [UBAH] | `resources/views/admin/base.blade.php` |
| [UBAH] | `resources/views/artikel-detail.blade.php` |

Total: 1 file baru (buat folder `app/Support/` di server) + 5 file diubah.
Tidak ada file dihapus, tidak ada migrasi database.

**Langkah di server:** buka `/clear-cache`, lalu Ctrl+F5 di browser.

> Catatan data: artikel #12312 (judul "12312", slug "/slug") tampaknya data sampah — sebaiknya dihapus
> lewat admin bila memang tidak dipakai.

---
---
## 2026-11-23 — Perubahan 22: Komponen admin + tampilan baru Informasi Publik

**Komponen admin baru (dipakai ulang di halaman admin berikutnya agar konsisten):**
- `<x-admin.panel>` — panel/kartu dengan judul, deskripsi, ikon, slot tombol aksi.
- `<x-admin.tombol>` — tombol seragam: varian `utama` | `garis` | `bahaya` | `hantu` | `hantu-bahaya`,
  ukuran `sedang` | `kecil`, ikon, otomatis `<a>` bila ada `href`, mode ikon-saja dengan label aksesibel.
- `<x-admin.lencana>` — label kecil berwarna (abu, oranye, biru, hijau, merah).
- `<x-admin.kosong>` — tampilan saat data kosong.
- Class `adm-tabel` untuk tabel + gaya DataTables seragam, `adm-tab` untuk tab, `adm-modal` & `adm-form`
  untuk modal/form, `adm-pilihan` untuk pilihan segmen (Link / File PDF). Semua di `public/css/admin-komponen.css`.
- Bahasa Indonesia DataTables untuk semua halaman admin: `DataTable({ language: ADM_DT_BAHASA })`.
- Tata letak DataTables seragam: `DataTable({ layout: ADM_DT_TATA })` — pencarian di atas; pilihan jumlah
  baris, info, dan nomor halaman sebaris di bawah tabel. (Revisi: angka pada pilihan jumlah baris sempat
  menabrak ikon panah — sudah diperbaiki.)

**Tampilan Informasi Publik:**
- Tab bergaya segmen dengan jumlah data per tab; breadcrumb ganda di dalam halaman dihapus (sudah ada di navbar).
  (Revisi: kontras tab tidak aktif ditingkatkan — teks lebih gelap, label jumlah berlatar putih, efek sorot &
  kursor tangan; tab aktif berwarna oranye.)
- Tab Berkala: tiap kategori menampilkan jumlah sub-kategori, jumlah dokumen, tahun terbaru, tombol "Kelola".
- Tabel dokumen: tahun sebagai label (merah bila tahun tidak wajar), lampiran sebagai label **PDF** / **Link**,
  tombol aksi berikon (Ubah / Hapus), pencarian & paging berbahasa Indonesia.
- Halaman detail kategori & Profil Badan Publik: tombol kembali, panel dengan ringkasan jumlah, tombol
  "Kelola Nama Informasi" & "Tambah Dokumen".
- Modal tambah/ubah lebih rapi; pilihan Link/File PDF berupa tombol segmen.
- DataTables disamakan ke satu versi di ketiga halaman (sebelumnya campur versi lama & baru).
- Di HP tabel bisa digeser ke samping di dalam panel.

| Status | File |
|---|---|
| [BARU] | `resources/views/components/admin/panel.blade.php` |
| [BARU] | `resources/views/components/admin/tombol.blade.php` |
| [BARU] | `resources/views/components/admin/lencana.blade.php` |
| [BARU] | `resources/views/components/admin/kosong.blade.php` |
| [BARU] | `resources/views/admin/informasi/partials/tabel-dokumen.blade.php` |
| [BARU] | `public/css/admin-komponen.css` |
| [UBAH] | `resources/views/admin/base.blade.php` |
| [UBAH] | `resources/views/admin/informasi/informasi.blade.php` |
| [UBAH] | `resources/views/admin/informasi/informasi-detail-byyear.blade.php` |
| [UBAH] | `resources/views/admin/informasi/informasi-detail.blade.php` |
| [UBAH] | `resources/views/admin/informasi/partials/kelola-kategori.blade.php` |
| [UBAH] | `app/Http/Controllers/Admin/InformationController.php` |

Total: 6 file baru (buat folder `resources/views/components/admin/` di server) + 6 file diubah.
Tidak ada file dihapus, tidak ada migrasi database.

> Sebagian file juga ada di Perubahan 21 — cukup upload versi terbaru sekali saja.

**Langkah tambahan di server:** buka `/clear-cache`, lalu Ctrl + F5.

---
---
## 2026-11-23 — Perubahan 21: Perbaikan bug & keamanan modul Informasi Publik (admin)

**Bug yang diperbaiki (sebelumnya fitur tidak bisa dipakai):**
- Tambah sub-kategori di halaman PPID Berkala **selalu gagal** ("kategori tidak ditemukan") — logika terbalik.
- Tambah dokumen bertipe **Link** di PPID Berkala **selalu error** ("Terjadi kesalahan server...3").
- Tombol **Ubah** di tab Serta Merta / Setiap Saat / Dikecualikan **tidak berfungsi** (error JS, modal tidak ada)
  — kini ada modal Ubah + tombol **Hapus** (sebelumnya tidak ada).
- Ubah dokumen di **Profil Badan Publik** diam-diam mengubah link menjadi tipe "file".
- PPID Berkala: input file form Tambah & Edit ber-id sama sehingga file kadang tidak ikut terkirim;
  sisa debug `alert('test')` saat menyimpan kategori dihapus.

**Validasi & alur:**
- File wajib **PDF asli** (dicek isinya, bukan hanya nama) dan **maksimal 2 MB**; nama file disimpan dengan
  ekstensi `.pdf` dari server. Dicek juga di browser sebelum diunggah.
- Link wajib diawali `http://` / `https://` (menolak `javascript:` dsb.).
- Tahun wajib dipilih, 2018 s.d. tahun berjalan (tidak bisa lagi memilih tahun masa depan / "Pilih Tahun").
- Dokumen dobel (sub-kategori + tahun sama) ditolak dengan pesan jelas.
- Setelah simpan **kembali ke halaman asal** (bukan selalu ke indeks; tab yang sama dibuka kembali).
- Semua pesan error tampil lengkap dalam bahasa Indonesia (sebelumnya sebagian error tidak tampil sama sekali).
- **Kelola Kategori** baru: ubah nama & hapus sub-kategori (hapus hanya bila tidak ada dokumennya).
- Mengganti/menghapus dokumen kini ikut **menghapus file PDF lama** di server.

**Keamanan:**
- XSS: nama dokumen Profil Badan Publik ditampilkan tanpa escape (`{!! !!}`) → diperbaiki; pilihan
  kategori dirender dengan aman.
- Pesan error tidak lagi membocorkan detail teknis (exception) ke browser.
- **Login dibatasi 5 percobaan gagal per menit** (per username + IP) untuk mencegah tebak password.
- **Session di-regenerate setelah login** (cegah session fixation) dan **dihapus penuh saat logout**.

| Status | File |
|---|---|
| [BARU] | `resources/views/admin/informasi/partials/notifikasi.blade.php` |
| [BARU] | `resources/views/admin/informasi/partials/kelola-kategori.blade.php` |
| [UBAH] | `app/Http/Controllers/Admin/InformationController.php` |
| [UBAH] | `app/Http/Controllers/AuthController.php` |
| [UBAH] | `routes/web.php` |
| [UBAH] | `resources/views/admin/informasi/informasi.blade.php` |
| [UBAH] | `resources/views/admin/informasi/informasi-detail-byyear.blade.php` |
| [UBAH] | `resources/views/admin/informasi/informasi-detail.blade.php` |

Total: 2 file baru (buat folder `resources/views/admin/informasi/partials/` di server) + 6 file diubah.
Tidak ada file dihapus, **tidak ada migrasi database**.

**Langkah tambahan di server (WAJIB):**
1. Buka `/clear-cache` (route berubah).
2. Pastikan di `.env` server: `APP_DEBUG=false` dan `APP_ENV=production` (di lokal `true` — jika di server juga
   `true`, detail error & potongan kode bisa terlihat publik saat terjadi error).
3. Pastikan PHP server `upload_max_filesize` ≥ 2M dan `post_max_size` ≥ 8M.

**Data yang perlu dirapikan lewat admin:** 2 dokumen PPID bertahun 2028 & 2030 (saat diubah, tahun wajib
dipilih ulang), 1 dokumen dobel, dan sub-kategori uji coba ("12312", "sfsdf", dll.) — kini bisa dihapus lewat **Kelola**.

---
---
## 2026-11-23 — Perubahan 20: Hapus garis aksen tebal di kiri

**Ringkasan:**
- Garis tebal berwarna di sisi kiri dihapus dari: kartu "Perlu Dilengkapi" di dashboard, item FAQ yang
  sedang dibuka, dan menu aktif di sidebar admin. Tingkat/status kini ditandai warna ikon, latar lembut,
  dan bingkai tipis.

| Status | File |
|---|---|
| [UBAH] | `public/css/admin-dashboard.css` |
| [UBAH] | `public/css/admin-sidebar.css` |
| [UBAH] | `resources/views/faq.blade.php` |

Total: 3 file diubah. Tidak ada file baru/dihapus, tidak ada migrasi database.

> Ketiga file juga ada di perubahan sebelumnya — cukup upload versi terbaru sekali saja.

**Langkah tambahan di server:** buka `/clear-cache`, lalu Ctrl + F5.

---
---
## 2026-11-23 — Perubahan 19: Dashboard admin + pengingat data kosong

**Ringkasan:**
- **Dashboard baru** — setelah login (dan saat membuka `/admin` / `/admin/dashboard`) admin kini
  masuk ke Dashboard, bukan lagi ke halaman Slider. Menu **Dashboard** ditambahkan paling atas di sidebar.
- Isi dashboard:
  - Sapaan + tombol cepat: Tambah Artikel, Unggah Dokumen PPID, Lihat Website.
  - 4 angka ringkasan: pengunjung hari ini (vs kemarin), pengunjung bulan ini (vs periode sama bulan
    lalu), jumlah artikel (+ "terakhir X hari lalu"), jumlah dokumen PPID (+ jumlah tahun berjalan).
  - **Perlu Dilengkapi** — pengecekan otomatis, bisa disaring per tingkat (Segera / Perlu dilengkapi /
    Kerapian data), tiap item punya tombol langsung ke halaman pengisiannya (membuka tab yang tepat):
    - Survei Kepuasan Masyarakat: tahun berjalan belum dibuat / triwulan yang sudah lewat 1 bulan belum diunggah
    - SK Pengelola Aduan: dokumen tahun berjalan & tahun lalu belum diunggah, tahun tercatat dobel
    - Rekap/grafik aduan tahun lalu belum diisi
    - PPID laporan tahunan (Program & Kegiatan, Laporan Keuangan, Pengadaan, Kinerja, Laporan Akses
      Informasi): sub-dokumen tahun lalu belum lengkap (terlambat setelah 31 Maret), tahun berjalan belum ada
    - Dokumen PPID bertahun di masa depan (salah ketik)
    - Tidak ada artikel baru > 30 hari
    - Data yang tampak uji coba (judul angka acak, tautan tidak valid)
  - Grafik kunjungan 30 hari terakhir.
  - 5 artikel terbaru (lihat / ubah).
  - Halaman paling sering dibuka (30 hari; terisi seiring waktu).
- **Badge di sidebar**: jumlah pengingat di menu Dashboard, Informasi Publik, Artikel, Layanan, Aduan,
  Produk Hukum (merah bila ada yang mendesak; di mode lipat menjadi titik).
- Tautan berakhiran `#tab` (mis. `/admin/kustomisasi-aduan#grafik`) kini otomatis membuka tab tersebut.
- Aturan pengecekan ada di `app/Services/PengingatData.php` (mudah diubah: daftar kategori PPID tahunan,
  batas hari artikel, dll.).

| Status | File |
|---|---|
| [BARU] | `app/Services/PengingatData.php` |
| [BARU] | `app/Http/Controllers/Admin/DashboardController.php` |
| [BARU] | `public/css/admin-dashboard.css` |
| [UBAH] | `routes/web.php` |
| [UBAH] | `resources/views/admin/dashboard.blade.php` |
| [UBAH] | `resources/views/admin/base.blade.php` |
| [UBAH] | `resources/views/admin/partials/sidebar.blade.php` |
| [UBAH] | `public/css/admin-sidebar.css` |

Total: 3 file baru (buat folder baru `app/Services/` di server) + 5 file diubah.
Tidak ada file dihapus, **tidak ada migrasi database**.

> Beberapa file juga ada di perubahan sebelumnya — cukup upload versi terbaru sekali saja.

**Langkah tambahan di server (WAJIB):** buka `/clear-cache` (route berubah & ada class baru),
lalu Ctrl + F5. Grafik memakai Chart.js dari `cdnjs.cloudflare.com` (perlu koneksi internet di browser admin).

---
---
## 2026-11-23 — Perubahan 18: Judul halaman di navbar admin

**Ringkasan:**
- Navbar atas kini menampilkan **ikon + judul menu yang sedang dibuka** dan breadcrumb kecil,
  mis. "**Slider**", "Konten › Artikel › **Tambah Artikel**",
  "Konten › Informasi Publik › **Informasi Berkala**", "Video YouTube › **Tambah Data**".
- Kata "Tampilan Website" dihapus: di navbar tidak lagi muncul, dan di sidebar tombol grup
  "Tampilan Website" dihapus — ke-11 menu kustomisasi langsung tampil di bawah judul "KUSTOMISASI WEBSITE".
- Judul tab browser ikut berubah, mis. "Slider · BPKAD Admin" (sebelumnya selalu "BPKAD || Admin Page").
- Navbar menempel di atas saat halaman di-scroll; garis bawah tipis menggantikan bayangan.
- Daftar menu kustomisasi dipindah ke `admin/base.blade.php` dan dipakai bersama sidebar & navbar
  (cukup diubah di satu tempat).
- Halaman bisa menimpa judul sendiri dengan `@section('judul', 'Judul Lain')` bila perlu.

| Status | File |
|---|---|
| [UBAH] | `resources/views/admin/base.blade.php` |
| [UBAH] | `resources/views/admin/partials/sidebar.blade.php` |
| [UBAH] | `public/css/admin-sidebar.css` |

Total: 3 file diubah. Tidak ada file baru/dihapus, tidak ada migrasi database.

> Ketiga file juga ada di Perubahan 17 — cukup upload versi terbaru sekali saja.

**Langkah tambahan di server:** buka `/clear-cache`, lalu Ctrl + F5.

---
---
## 2026-11-23 — Perubahan 17: Sidebar panel admin baru

**Ringkasan:**
- Sidebar **putih bersih**: logo dalam kotak bergaris tipis + "BPKAD Admin"; menu aktif berlatar
  oranye lembut dengan teks oranye & garis penanda kecil di kiri.
  (Revisi: sempat bertema navy gelap, diganti putih sesuai permintaan — file tetap sama.)
- Menu dikelompokkan: **KONTEN** (Informasi Publik, Artikel) dan **KUSTOMISASI WEBSITE** — grup
  "Tampilan Website" yang bisa dibuka-tutup berisi ke-11 halaman (Slider, Sejarah, Profil, Bidang,
  Aplikasi Online, Kontak Profil, Video YouTube, Layanan, Aduan, Produk Hukum, FAQ) lengkap dengan ikon.
- Menu aktif berwarna oranye, juga di sub-halaman (sebelumnya Information/Artikel tidak menyala di
  halaman turunannya).
- Bawah sidebar: "Lihat Website ↗" + kartu pengguna (nama, peran) dengan tombol Keluar.
- **Mode lipat** (tombol panah di atas) tetap berfungsi: hanya ikon + tooltip label; status lipat
  **diingat** browser.
- **HP/tablet**: sidebar menjadi menu geser (tombol ☰), sebelumnya di HP sidebar disembunyikan
  tanpa pengganti sehingga admin tidak punya navigasi.

| Status | File |
|---|---|
| [BARU] | `resources/views/admin/partials/sidebar.blade.php` |
| [BARU] | `public/css/admin-sidebar.css` |
| [UBAH] | `resources/views/admin/base.blade.php` |

Total: 2 file baru (buat folder `resources/views/admin/partials/` di server) + 1 file diubah.
Tidak ada file dihapus, tidak ada migrasi database.

**Langkah tambahan di server:** buka `/clear-cache`, lalu Ctrl + F5.

---
---
## 2026-11-23 — Perubahan 16: Tampilan halaman login admin baru

**Ringkasan:**
- **Logo tidak gepeng lagi**: logo BPKAD (asli 428×301, melebar) sebelumnya dipaksa 60×69.
  Kini tinggi tetap 52px dan lebar mengikuti proporsi asli (Pemkot 45×52, BPKAD 74×52).
- Desain baru: kartu bersudut dengan bayangan lembut; gambar gedung diberi gradasi navy + label
  "Panel Admin – BPKAD Kota Surakarta"; judul "Masuk ke Panel Admin"; input berikon; tombol
  **lihat/sembunyikan password**; peringatan **Caps Lock**; tombol oranye dengan status
  "Memproses..." saat dikirim; pesan "Login gagal" yang jelas; tautan "Kembali ke website".
- Responsif: di HP gambar menjadi banner di atas form.
- Aksesibilitas & keamanan kecil: label terhubung ke input, `autocomplete` username/password,
  `noindex` agar halaman login tidak muncul di Google.
- Alur login **tidak berubah** (field & alamat kirim sama: POST `/auth`).
- `public/css/appstyle/login.css` (lama) tidak dipakai lagi oleh halaman ini — dibiarkan, tidak dihapus.

| Status | File |
|---|---|
| [BARU] | `public/css/masuk.css` |
| [UBAH] | `resources/views/auth/login.blade.php` |

Total: 1 file baru + 1 file diubah. Tidak ada file dihapus, tidak ada migrasi database.

**Langkah tambahan di server:** buka `/clear-cache`, lalu Ctrl + F5.

---
---
## 2026-11-23 — Perubahan 15: Alamat /login & /admin menuju halaman login (/auth)

**Ringkasan:**
- **Baru**: `/login` → dialihkan ke `/auth` (sebelumnya 404).
- `/admin` saat belum login → `/auth` (sudah berjalan, tidak diubah). Saat sudah login tetap ke
  dashboard admin — **sengaja dipertahankan**, karena setelah login berhasil sistem mengarah ke `/admin`.
- **Bug lama diperbaiki**: admin yang sudah login lalu membuka `/auth` (atau `/login`) tadinya
  dialihkan ke `/home` yang tidak ada (404). Kini langsung ke dashboard `/admin`.

| Status | File |
|---|---|
| [UBAH] | `routes/web.php` |
| [UBAH] | `app/Providers/RouteServiceProvider.php` |

Total: 2 file diubah. Tidak ada file baru/dihapus, tidak ada migrasi database.

> `routes/web.php` juga ada di Perubahan 1 & 2 — cukup upload versi terbaru sekali saja.

**Langkah tambahan di server (WAJIB):** buka `/clear-cache` (route berubah — tanpa ini `/login` tetap 404).

---
---
## 2026-11-23 — Perubahan 14: FAQ lebih modern & ringkas

**Ringkasan:**
- Accordion FAQ diganti daftar ringkas dalam satu kotak bergaris pemisah (sebelumnya kotak-kotak
  besar terpisah): nomor urut, pertanyaan, ikon panah; padding jauh lebih kecil.
- Item yang dibuka diberi aksen oranye di kiri, nomor oranye, dan latar lembut; jawaban menjorok
  sejajar teks pertanyaan dan mempertahankan baris baru dari isian admin.
- **Kotak pencarian** "Cari pertanyaan..." + jumlah hasil ("4 dari 8 pertanyaan").
- Memakai elemen HTML bawaan `<details>/<summary>` — bisa dipakai dengan keyboard & pembaca layar
  tanpa bergantung pada script Flowbite.
- **HP (semua halaman berpanel)**: padding bertumpuk di dalam kartu dikurangi sehingga isi lebih
  lebar (sebelumnya ±68px hilang di tiap sisi).

| Status | File |
|---|---|
| [UBAH] | `resources/views/faq.blade.php` |
| [UBAH] | `public/css/tabel.css` |

Total: 2 file diubah. Tidak ada file baru/dihapus, tidak ada migrasi database.

> Kedua file juga ada di perubahan sebelumnya — cukup upload versi terbaru sekali saja.

**Langkah tambahan di server:** buka `/clear-cache`, lalu Ctrl + F5.

---
---
## 2026-11-23 — Perubahan 13: Cukup 1 panel (hapus panel bertumpuk)

**Ringkasan:**
- Panel putih ber-bayangan di dalam kartu (`bg-white p-10 shadow-md`) dihapus di 10 halaman,
  sehingga isi tampil langsung di kartu luar: 5 halaman tabel PPID, Produk Hukum Perda & Perwali,
  Grafik Aduan, Dasar Hukum PPID, Informasi Publik.
- **Bug dari Perubahan 12 diperbaiki**: tabel PPID sempat ikut dibungkus bingkai sebelum DataTables
  siap, sehingga pencarian & tombol halaman ikut masuk bingkai. Kini hanya tabelnya yang berbingkai.

| Status | File |
|---|---|
| [UBAH] | `public/css/tabel.css` |
| [UBAH] | `resources/views/base.blade.php` |
| [UBAH] | `resources/views/dasarhukumppid.blade.php` |
| [UBAH] | `resources/views/grafikaduan.blade.php` |
| [UBAH] | `resources/views/informasi.blade.php` |
| [UBAH] | `resources/views/informasi-by-year.blade.php` |
| [UBAH] | `resources/views/informasi-di-kecualikan.blade.php` |
| [UBAH] | `resources/views/informasi-serta-merta.blade.php` |
| [UBAH] | `resources/views/informasi-setiap-saat.blade.php` |
| [UBAH] | `resources/views/informasipublik.blade.php` |
| [UBAH] | `resources/views/produkhukumperda.blade.php` |
| [UBAH] | `resources/views/produkhukumperwali.blade.php` |

Total: 12 file diubah. Tidak ada file baru/dihapus, tidak ada migrasi database.

> Semua file ini juga ada di perubahan sebelumnya — cukup upload versi terbaru sekali saja.

**Langkah tambahan di server:** buka `/clear-cache`, lalu Ctrl + F5.

**Temuan konten:** dokumen Google Drive di halaman Dasar Hukum PPID & Informasi Publik
(`drive.google.com/file/d/1ruBBFTSUJAZ45sZnz8xUI2IW3RDxsyKb`) **tidak ada / 404**, juga di server
produksi. Link ini ditulis langsung di file view, jadi perlu ID file Drive yang benar untuk diganti.

---
---
## 2026-11-23 — Perubahan 12: Tampilan tabel modern di semua halaman

**Ringkasan:**
- **Gaya tabel seragam** (`public/css/tabel.css`) untuk 10 tabel publik: SK Aduan, Grafik Aduan,
  Standar Pelayanan, Produk Hukum Perda & Perwali, dan 5 tabel dokumen PPID.
  Kartu bersudut, judul kolom kecil kapital, hover baris, tahun sebagai badge.
- **Tombol aksi**: tautan "Download/Document" → tombol oranye **Unduh**; "Link" → tombol **Buka**
  (otomatis, tanpa mengubah data). Isi "-" → label abu-abu **"Belum tersedia"**.
- **HP**: tabel biasa berubah jadi kartu bertumpuk (tahun/nomor sebagai kepala kartu,
  isi lain berpasangan label–nilai) — tidak perlu geser ke samping.
- **Tabel PPID (DataTables)**: pencarian, pilihan jumlah baris & tombol halaman diberi gaya baru;
  semua teks **bahasa Indonesia** ("Cari dokumen...", "Menampilkan 1–10 dari 14 data", dst.);
  baris detail di HP (tombol "+") ikut bergaya tombol.
- **Poin 6 pengecekan awal selesai**: ikon urutan tabel PPID yang diblokir Content-Security-Policy
  diganti ikon CSS — aturan CSP tidak perlu dilonggarkan.
- Untuk tabel baru: cukup tambahkan class `tbl-modern` pada `<table>`.

| Status | File |
|---|---|
| [BARU] | `public/css/tabel.css` |
| [UBAH] | `resources/views/base.blade.php` |
| [UBAH] | `resources/views/skaduan.blade.php` |
| [UBAH] | `resources/views/grafikaduan.blade.php` |
| [UBAH] | `resources/views/sp.blade.php` |
| [UBAH] | `resources/views/produkhukumperda.blade.php` |
| [UBAH] | `resources/views/produkhukumperwali.blade.php` |
| [UBAH] | `resources/views/informasi.blade.php` |
| [UBAH] | `resources/views/informasi-by-year.blade.php` |
| [UBAH] | `resources/views/informasi-di-kecualikan.blade.php` |
| [UBAH] | `resources/views/informasi-serta-merta.blade.php` |
| [UBAH] | `resources/views/informasi-setiap-saat.blade.php` |

Total: 1 file baru + 11 file diubah. Tidak ada file dihapus, tidak ada migrasi database.

> Sebagian file ini juga ada di perubahan sebelumnya — cukup upload versi terbaru sekali saja.

**Langkah tambahan di server:** buka `/clear-cache`, lalu Ctrl + F5 (supaya `tabel.css` termuat).

**Catatan data (panel admin):** di SK Pengelola Aduan, tahun 2025 tercatat dua kali (satu kosong).

---
---
## 2026-11-23 — Perubahan 11: Semua tautan eksternal dibuka di tab baru

**Ringkasan:**
- **Script global** di `base.blade.php`: setiap tautan ke domain lain otomatis diberi
  `target="_blank"` + `rel="noopener"` — termasuk tautan di konten dari database (isi artikel, FAQ,
  tabel PPID, Aplikasi Online, Produk Hukum) dan tautan yang muncul belakangan.
- Untuk pengguna pembaca layar ditambahkan keterangan tersembunyi "(membuka tab baru)".
- Tautan internal (domain sendiri) tidak diubah.
- 5 tautan statis di menu yang sebelumnya terbuka di tab yang sama kini `_blank`:
  Simonik (menu mobile & desktop), SP4N Lapor, ULAS, Lapor Mas Wali (WhatsApp).

| Status | File |
|---|---|
| [UBAH] | `resources/views/base.blade.php` |

Total: 1 file diubah. Tidak ada file baru/dihapus, tidak ada migrasi database.

> `base.blade.php` juga ada di perubahan sebelumnya — cukup upload versi terbaru sekali saja.

**Langkah tambahan di server:** buka `/clear-cache`, lalu Ctrl + F5.

---
---
## 2026-11-23 — Perubahan 10: Shimmer saat memuat di semua halaman

**Ringkasan:**
- **Sistem shimmer global** (`public/css/shimmer.css` + script kecil di `base.blade.php`):
  - **Semua gambar** di website otomatis berkilau selama dimuat — termasuk gambar yang ditambahkan
    belakangan (Muat Lebih Banyak) atau yang `src`-nya diisi lewat JavaScript.
  - **Gambar besar & iframe** dibungkus kotak shimmer berlabel sampai selesai dimuat, lalu muncul
    dengan efek fade: Maklumat Pelayanan, Informasi Layanan, slider dokumentasi 5 halaman Bidang,
    dokumen Google Drive (SK Pengelola Website, Dasar Hukum PPID, Informasi Publik),
    video YouTube di Beranda, dan peta di footer (shimmer versi gelap).
  - Jika konten kosong/gagal dimuat tampil pesan (mis. "Maklumat pelayanan belum tersedia")
    — shimmer tidak berkilau terus.
- Cara pakai di halaman baru: bungkus gambar/iframe dengan
  `<div class="sk-wadah" data-sk-label="Memuat ...">…</div>`.
- Lebar dokumen PPID/SK kini 80% kartu (sebelumnya bisa tertahan 500px oleh aturan CSS global iframe).

| Status | File |
|---|---|
| [BARU] | `public/css/shimmer.css` |
| [UBAH] | `resources/views/base.blade.php` |
| [UBAH] | `resources/views/beranda.blade.php` |
| [UBAH] | `resources/views/maklumat.blade.php` |
| [UBAH] | `resources/views/informasilayanan.blade.php` |
| [UBAH] | `resources/views/skpengelolaanweb.blade.php` |
| [UBAH] | `resources/views/dasarhukumppid.blade.php` |
| [UBAH] | `resources/views/informasipublik.blade.php` |
| [UBAH] | `resources/views/anggaran.blade.php` |
| [UBAH] | `resources/views/aset.blade.php` |
| [UBAH] | `resources/views/perbendaharaan.blade.php` |
| [UBAH] | `resources/views/sekretariat.blade.php` |
| [UBAH] | `resources/views/uptd.blade.php` |

Total: 1 file baru + 12 file diubah. Tidak ada file dihapus, tidak ada migrasi database.

> Sebagian besar file ini juga ada di perubahan sebelumnya — cukup upload versi terbaru sekali saja.

**Langkah tambahan di server:** buka `/clear-cache`, lalu Ctrl + F5 (supaya `shimmer.css` termuat).

---
---
## 2026-11-23 — Perubahan 9: Shimmer saat memuat gambar Struktur Organisasi

**Ringkasan:**
- Halaman Profil → Struktur Organisasi: selama data & gambar bagan dimuat tampil kotak shimmer
  bertuliskan "Memuat bagan struktur organisasi..."; setelah gambar selesai dimuat, gambar muncul
  dengan efek fade.
- Jika data bagan kosong / gagal dimuat tampil pesan "Bagan struktur organisasi belum tersedia";
  jika file gambar 404 tampil gambar "Tidak ada gambar".
- Di HP gambar memakai lebar penuh.

| Status | File |
|---|---|
| [UBAH] | `resources/views/struktur.blade.php` |

Total: 1 file diubah. Tidak ada file baru/dihapus, tidak ada migrasi database.

> `struktur.blade.php` juga ada di Perubahan 1 — cukup upload versi terbaru sekali saja.

**Langkah tambahan di server:** buka `/clear-cache`, lalu Ctrl + F5.

---
---
## 2026-11-23 — Perubahan 8: Footer modern + hapus celah putih di atas footer

**Ringkasan:**
- **Footer baru** (semua halaman): latar navy bergradasi + garis aksen oranye di atas; 4 kolom
  (Identitas & sejarah singkat + sosial media | Kontak berikon | Tautan cepat | Peta lokasi);
  statistik kunjungan dalam satu baris rapi; bar bawah "© {tahun berjalan} BPKAD Kota Surakarta".
  Responsif: 4 kolom → 2 kolom (tablet) → 1 kolom (HP).
- Sejarah singkat dipotong 6 baris + tautan "Profil selengkapnya"; email & telepon bisa diklik;
  shimmer saat data dimuat; tautan "Buka di Google Maps".
- **Error JS footer di semua halaman diperbaiki** (`#frameLocation` / `#href_facebook` tidak ada).
  Link Instagram/YouTube/Maps kini diambil dari data kontak admin (kolom `social_media`/`location`)
  bila URL-nya valid; jika kosong tetap memakai link bawaan.
- **Celah putih di atas footer (Beranda) dihilangkan**: gambar latar bagian Aspirasi kini menutup
  penuh section-nya.

| Status | File |
|---|---|
| [BARU] | `public/css/footer.css` |
| [UBAH] | `resources/views/base.blade.php` |
| [UBAH] | `resources/views/beranda.blade.php` |

Total: 1 file baru + 2 file diubah. Tidak ada file dihapus, tidak ada migrasi database.

> `base.blade.php` & `beranda.blade.php` juga ada di perubahan sebelumnya — cukup upload versi terbaru sekali saja.

**Langkah tambahan di server:** buka `/clear-cache`, lalu Ctrl + F5 (supaya `footer.css` termuat).

---
---
## 2026-11-23 — Perubahan 7: Latar "Video Terbaru" memudar di atas & bawah

**Ringkasan:**
- Gambar latar kota di section Video Terbaru kini memudar halus ke putih di tepi atas & bawah
  (sebelumnya terpotong tegas saat berganti section). Di HP area pudarnya disesuaikan.

| Status | File |
|---|---|
| [UBAH] | `resources/views/beranda.blade.php` |

Total: 1 file diubah. Tidak ada file baru/dihapus, tidak ada migrasi database.

> `beranda.blade.php` juga ada di Perubahan 1, 4, 5 & 6 — cukup upload versi terbaru sekali saja.

**Langkah tambahan di server:** buka `/clear-cache`, lalu Ctrl + F5.

---
---
## 2026-11-23 — Perubahan 6: Tampilan modern "Aplikasi Online" di Beranda

**Ringkasan:**
- Kartu putih bersih bergaya "app tile" (menggantikan latar gambar peach `bg-onlineapps.png`).
- Logo diperkecil ke kotak 56px di kiri atas; jika logo gagal dimuat tampil inisial
  (HIBAH ONLINE → HO, SINTA → SN, SIKENDIS → SK, SIPERON → SP).
- Nama + subjudul di samping logo, deskripsi maks. 3 baris (kontras lebih tinggi).
- Footer kartu: alamat situs + "Buka ↗" agar jelas membuka situs lain di tab baru; hover: kartu terangkat,
  garis tepi oranye.
- Judul bagian disamakan dengan "Berita Terkini" + kalimat pengantar.
- Grid: 4 kolom desktop, 2 kolom tablet, 1 kolom HP.
- Aksesibilitas: `aria-label` "(membuka tab baru)" dan `rel="noopener"`.
- **Bug lama diperbaiki**: `</div>` penutup grid ada di dalam blok `@empty`, sehingga bagian
  "Aspirasi" di bawahnya ikut masuk ke dalam section Aplikasi Online.

| Status | File |
|---|---|
| [UBAH] | `resources/views/beranda.blade.php` |

Total: 1 file diubah. Tidak ada file baru/dihapus, tidak ada migrasi database.

> `beranda.blade.php` juga ada di Perubahan 1, 4 & 5 — cukup upload versi terbaru sekali saja.

**Langkah tambahan di server:** buka `/clear-cache`, lalu Ctrl + F5.

**Pengingat data (panel admin):** link SINTA (`/sinta`) & SIKENDIS (`/sikendis/`) masih 404 di server.

---
---
## 2026-11-23 — Perubahan 5: Kotak kontak di Beranda dirapikan

**Ringkasan:**
- Ikon dipindah ke kiri & diperkecil (64px → 40px), teks rata kiri di sebelah ikon.
- Tiap kolom diberi label kecil: **Email, Alamat, Telepon, Jam Layanan**.
- Email bisa diklik (membuka aplikasi email), telepon bisa diklik (langsung menelepon di HP).
- Responsif: 4 kolom di desktop, 2×2 di tablet, 1 kolom bertumpuk di HP.
- **Shimmer saat loading**: selama data kontak dimuat tampil garis abu-abu berkilau; jika gagal dimuat
  tampil "-" (shimmer berhenti).

| Status | File |
|---|---|
| [UBAH] | `resources/views/beranda.blade.php` |

Total: 1 file diubah. Tidak ada file baru/dihapus, tidak ada migrasi database.

> `beranda.blade.php` juga ada di Perubahan 1 & 4 — cukup upload versi terbaru sekali saja.

**Langkah tambahan di server:** buka `/clear-cache`, lalu Ctrl + F5.

---
---
## 2026-11-23 — Perubahan 4: Tampilan baru daftar berita (Beranda & Artikel)

**Ringkasan:**
- **Kartu berita baru**: gambar + tanggal + judul (maks. 2 baris) + ringkasan + "Baca selengkapnya" dalam
  satu kartu putih, rasio gambar seragam 16:9, efek terangkat saat hover, tanpa garis bawah judul.
- **Sampul otomatis**: artikel tanpa gambar / gambar 404 menampilkan sampul gradasi biru
  "BPKAD Surakarta · Berita & Informasi" (bukan ikon "Tidak ada gambar").
- **Berita utama**: label "BERITA UTAMA", tanggal, ringkasan, tombol langsung di bawah teks
  (tidak ada ruang kosong); di HP gambar di atas & teks di bawah.
- **Muat Lebih Banyak**: kartu skeleton (abu-abu berkilau) saat memuat; kartu baru sama persis dengan
  kartu awal; teks akhir "Semua berita sudah ditampilkan".
- **Beranda**: memakai kartu yang sama; urutan berita kini berdasarkan **tanggal berita** (sebelumnya
  tanggal input), sama dengan halaman Artikel.

| Status | File |
|---|---|
| [BARU] | `public/css/berita.css` |
| [BARU] | `resources/views/partials/berita/thumb.blade.php` |
| [BARU] | `resources/views/partials/berita/utama.blade.php` |
| [BARU] | `resources/views/partials/berita/kartu.blade.php` |
| [UBAH] | `resources/views/base.blade.php` |
| [UBAH] | `resources/views/artikel.blade.php` |
| [UBAH] | `resources/views/beranda.blade.php` |
| [UBAH] | `app/Http/Controllers/LandingPage/HomeController.php` |

Total: 4 file baru (buat folder baru `resources/views/partials/berita/` di server) + 4 file diubah.
Tidak ada file dihapus, tidak ada migrasi database.

> `base.blade.php`, `artikel.blade.php`, `beranda.blade.php`, `HomeController.php` juga ada di perubahan
> sebelumnya — cukup upload versi terbaru sekali saja.

**Langkah tambahan di server:** buka `/clear-cache`, lalu Ctrl + F5 (supaya `berita.css` baru termuat).

---
---
## 2026-11-23 — Perubahan 3: Gambar "Tidak ada gambar" untuk gambar yang 404

**Ringkasan:**
- Gambar pengganti baru `no-image.svg` (abu-abu netral, tulisan "Tidak ada gambar").
- Berlaku **otomatis untuk semua gambar** di halaman publik yang gagal dimuat (404/rusak) atau `src`
  kosong — bukan hanya artikel. Jika ada gambar yang tidak ingin diganti, beri atribut `data-no-fallback`.
- Cadangan logo Pemkot di halaman detail artikel & tombol "Muat Lebih Banyak" diganti gambar ini.

| Status | File |
|---|---|
| [BARU] | `public/assets/local/no-image.svg` |
| [UBAH] | `resources/views/base.blade.php` |
| [UBAH] | `resources/views/artikel-detail.blade.php` |
| [UBAH] | `resources/views/artikel.blade.php` |

Total: 1 file baru + 3 file diubah. Tidak ada file dihapus, tidak ada migrasi database.

> Ketiga file [UBAH] juga ada di Perubahan 1/2 — cukup upload versi terbaru sekali saja.

**Langkah tambahan di server:** buka `/clear-cache` (membersihkan cache view), lalu Ctrl + F5.

---
---
## 2026-11-23 — Perubahan 2: Perbaikan bug tampilan pengunjung

**Ringkasan:**
- **Artikel → "Muat Lebih Banyak"**: link artikel tambahan tadinya 404 (`/artikel/{slug}` → sekarang
  `/artikel/detail/{slug}`), gambar tadinya rusak (`//assets/...`), artikel ke-7 tadinya muncul dobel
  (offset meleset 1), urutan dibuat stabil (tanggal lalu id), tombol berubah jadi "Tidak ada artikel lagi"
  saat habis, judul aman dari HTML injection.
- **Artikel**: hapus kode lama yang error (`artikelHighLine is not defined`) beserta jQuery/Slick/Moment
  yang tidak terpakai.
- **Menu**: dropdown mobile sekarang menutup menu lain & menutup saat klik di luar; tombol mobile
  "Produk Hukum" tadinya rusak (tag `/button>` tanpa `<`, submenu tidak bisa diklik); menu desktop
  kini bisa dibuka dengan keyboard (Tab/Enter, tutup dengan Esc); id ganda `dropdownNavbarLink` dihapus.
- **Penghitung kunjungan**: kunjungan dicatat di halaman publik mana pun (1x per sesi per hari, bot &
  endpoint JSON tidak dihitung) lewat middleware baru; "Kunjungan Bulan Ini" tadinya ikut menghitung bulan
  yang sama di tahun-tahun sebelumnya; kolom `page` kini terisi; `/track-visit` tadinya error 500
  (kolom `visit_date` tidak ada di tabel); query statistik hanya dijalankan sekali per halaman.
- **Favicon** tadinya 404 di semua halaman selain beranda (path relatif).

| Status | File |
|---|---|
| [BARU] | `app/Http/Middleware/CatatKunjungan.php` |
| [UBAH] | `routes/web.php` |
| [UBAH] | `resources/views/base.blade.php` |
| [UBAH] | `resources/views/artikel.blade.php` |
| [UBAH] | `app/Http/Controllers/LandingPage/ArticleController.php` |
| [UBAH] | `app/Http/Controllers/LandingPage/HomeController.php` |
| [UBAH] | `app/Http/Controllers/LandingPage/VisitController.php` |
| [UBAH] | `app/Models/Visit.php` |
| [UBAH] | `app/Providers/ViewComposerServiceProvider.php` |

Total: 1 file baru + 8 file diubah. Tidak ada file dihapus, **tidak ada migrasi database**.

> Catatan: `routes/web.php`, `resources/views/base.blade.php`, dan `resources/views/artikel.blade.php`
> juga ada di Perubahan 1. Kalau Perubahan 1 belum diupload, cukup upload versi terbaru sekali saja.

**Langkah tambahan di server (WAJIB):**
1. Bersihkan cache route, view, & config karena `routes/web.php` berubah (middleware baru).
   Tanpa SSH: buka `https://bpkad.surakarta.go.id/clear-cache` di browser (menjalankan
   `php artisan optimize:clear`). Dengan SSH: `php artisan optimize:clear`.
2. Cek cepat: buka `/artikel` → klik "Muat Lebih Banyak" → klik salah satu artikel baru (harus terbuka,
   bukan 404). Di HP: buka menu → "Produk Hukum" → submenu muncul.

**Belum dikerjakan (sesuai keputusan):**
- Error JS footer kontak (`#frameLocation` tidak ada) — dilewati, link sosmed di server sudah benar.
- CSP memblokir ikon urutan tabel PPID — dicek lebih dalam nanti.
- Link 404 dari data admin (Informasi Badan Publik, Aplikasi Online `/sinta` & `/sikendis/`,
  Produk Hukum Perda `http://12312.123123`, beberapa link Google Drive) — perbaiki lewat panel admin.

---
---
## 2026-11-23 — Perubahan 1: Perbaikan fitur aksesibilitas disabilitas

**Ringkasan:**
- Toolbar aksesibilitas lama (CDN `mickidum/acc_toolbar`, berbahasa Inggris) diganti toolbar baru yang
  disimpan lokal di server, berbahasa Indonesia, dan punya **Pembaca Teks (text-to-speech)**.
  Fitur: pembaca teks (baca halaman / klik untuk dibacakan / teks yang disorot, atur kecepatan),
  ukuran teks, kontras (gelap/terang/warna terbalik), saturasi & abu-abu, font mudah dibaca,
  jarak huruf, tinggi baris, rata kiri, sorot tautan, sorot judul, kursor besar, panduan baca,
  sembunyikan gambar, hentikan animasi, atur ulang. Pintasan keyboard **Alt + A**.
- Halaman baru **Pernyataan Aksesibilitas** di `/aksesibilitas` (ditautkan dari footer & toolbar).
- Layout: tautan "Lewati ke konten utama", tag `<main>`, `aria-expanded` pada menu mobile & dropdown,
  Escape menutup dropdown/modal gambar, garis fokus keyboard yang jelas, label pada ikon
  Instagram/YouTube, judul pada iframe peta, alt logo "Bangga" diperbaiki.
- Semua gambar di halaman publik diberi `alt` yang sesuai (gambar dekoratif dikosongkan supaya
  tidak dibacakan), semua iframe diberi `title`, gambar dokumentasi di halaman bidang bisa
  dibuka dengan keyboard.

| Status | File |
|---|---|
| [BARU] | `public/js/aksesibilitas.js` |
| [BARU] | `resources/views/aksesibilitas.blade.php` |
| [UBAH] | `routes/web.php` |
| [UBAH] | `resources/views/base.blade.php` |
| [UBAH] | `resources/views/beranda.blade.php` |
| [UBAH] | `resources/views/artikel.blade.php` |
| [UBAH] | `resources/views/artikel-detail.blade.php` |
| [UBAH] | `resources/views/anggaran.blade.php` |
| [UBAH] | `resources/views/aset.blade.php` |
| [UBAH] | `resources/views/perbendaharaan.blade.php` |
| [UBAH] | `resources/views/sekretariat.blade.php` |
| [UBAH] | `resources/views/uptd.blade.php` |
| [UBAH] | `resources/views/dasarhukumppid.blade.php` |
| [UBAH] | `resources/views/grafikaduan.blade.php` |
| [UBAH] | `resources/views/informasi.blade.php` |
| [UBAH] | `resources/views/informasilayanan.blade.php` |
| [UBAH] | `resources/views/informasipublik.blade.php` |
| [UBAH] | `resources/views/maklumat.blade.php` |
| [UBAH] | `resources/views/motto.blade.php` |
| [UBAH] | `resources/views/skaduan.blade.php` |
| [UBAH] | `resources/views/skm.blade.php` |
| [UBAH] | `resources/views/skpengelolaanweb.blade.php` |
| [UBAH] | `resources/views/sp.blade.php` |
| [UBAH] | `resources/views/struktur.blade.php` |
| [UBAH] | `resources/views/visimisi.blade.php` |
| [UBAH] | `resources/views/components/page-header.blade.php` |
| [UBAH] | `resources/views/components/page-headerfaq.blade.php` |
| [UBAH] | `resources/views/components/page-headerhukum.blade.php` |
| [UBAH] | `resources/views/components/panel-content.blade.php` |

Total: 2 file baru + 28 file diubah. Tidak ada file yang dihapus, tidak ada migrasi database.

> Revisi (2026-11-23): tampilan halaman `resources/views/aksesibilitas.blade.php` dirapikan
> (jarak atas, kontras tombol keyboard, bayangan teks judul). File-nya sama dengan daftar di atas,
> jadi cukup upload versi terbaru file tersebut.

**Langkah tambahan di server (WAJIB):**
1. **Bersihkan cache route**, karena ada route baru `/aksesibilitas`. Kalau server memakai route cache,
   halaman ini akan 404 tanpa langkah ini. Jalankan `php artisan route:clear` (atau `php artisan route:cache`
   bila server memang memakai cache), lalu `php artisan view:clear`.
   Jika tidak ada akses terminal/SSH: hapus file `bootstrap/cache/routes-v7.php` di server
   (aman, nanti dibuat ulang otomatis bila perlu), dan isi folder `storage/framework/views/` (kecuali `.gitignore`).
2. Setelah upload, buka website dengan **Ctrl + F5** supaya browser memuat JS terbaru.
3. Cek cepat: tombol bulat biru di kanan bawah muncul → klik "Baca Halaman" → terdengar suara;
   buka `/aksesibilitas` → halaman tampil.

---
---
<!-- Entri terbaru di paling atas. Format:

## YYYY-MM-DD — Judul perubahan

**Ringkasan:** ...

| Status | File |
|---|---|
| [UBAH] | `app/Http/Controllers/...` |

**Langkah tambahan di server:** (mis. `php artisan migrate`, `php artisan view:clear`) atau "Tidak ada".

-->
