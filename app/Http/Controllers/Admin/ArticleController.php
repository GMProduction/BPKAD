<?php

namespace App\Http\Controllers\Admin;

use App\Helper\CustomController;
use App\Models\Article;
use App\Support\BersihkanHtml;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;

class ArticleController extends CustomController
{
    /** Batas ukuran gambar (KB) — batas server pemerintahan 2 MB. */
    private const MAKS_GAMBAR_KB = 2048;
    private const DISK = 'articleImage';
    private const PREFIX_PATH = '/assets/article/';
    private const TIPE_LINK = 1;
    private const TIPE_TULIS = 2;

    // =====================================================================
    // Daftar
    // =====================================================================

    public function index()
    {
        return view('admin/artikel/artikel');
    }

    /** Data tabel (server-side). Kolom dikirim mentah; tampilan & escape dilakukan di sisi tabel. */
    public function datatable()
    {
        $data = Article::with('autor:id,name')
            ->select(['id', 'title', 'cover', 'is_highline', 'type_article', 'slug', 'date', 'author_id']);

        // ---- Filter (semua nilai dicek dulu; nilai yang tidak dikenal diabaikan) ----
        $dari = $this->tanggalFilter(request('dari'));
        $sampai = $this->tanggalFilter(request('sampai'));
        if ($dari && $sampai && $dari > $sampai) {
            [$dari, $sampai] = [$sampai, $dari];
        }
        $jenis = (string) request('jenis');
        $headline = (string) request('headline');
        $cover = (string) request('cover');

        $data
            ->when($dari, fn($q) => $q->whereDate('date', '>=', $dari))
            ->when($sampai, fn($q) => $q->whereDate('date', '<=', $sampai))
            ->when(in_array($jenis, ['1', '2'], true), fn($q) => $q->where('type_article', (int) $jenis))
            ->when($headline === '1', fn($q) => $q->where('is_highline', 1))
            ->when($headline === '0', fn($q) => $q->where(fn($w) => $w->where('is_highline', 0)->orWhereNull('is_highline')))
            ->when($cover === 'ada', fn($q) => $q->whereNotNull('cover')->where('cover', '!=', ''))
            ->when($cover === 'tanpa', fn($q) => $q->where(fn($w) => $w->whereNull('cover')->orWhere('cover', '')));

        return DataTables::of($data)
            ->addColumn('url_ubah', fn($a) => route('admin.article.form', ['q' => $a->id]))
            ->addColumn('url_lihat', fn($a) => $a->slug ? route('article.detail', $a->slug) : null)
            ->addColumn('url_cover', fn($a) => $a->cover ? asset($a->cover) : null)
            ->editColumn('date', fn($a) => $a->date ? Carbon::parse($a->date)->format('Y-m-d') : null)
            // Data dikirim apa adanya (tidak di-escape server) karena tabel sudah meng-escape setiap teks
            // saat ditampilkan; server tidak mengirim kolom HTML sehingga tetap aman dari XSS.
            ->escapeColumns([])
            ->make(true);
    }

    /** Ambil tanggal filter berformat Y-m-d yang benar-benar valid, selain itu null. */
    private function tanggalFilter($nilai): ?string
    {
        if (!is_string($nilai) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $nilai)) return null;
        [$y, $m, $d] = array_map('intval', explode('-', $nilai));
        return checkdate($m, $d, $y) ? $nilai : null;
    }

    // =====================================================================
    // Form tambah / ubah
    // =====================================================================

    public function detail()
    {
        if (request()->method() == 'POST') {
            return $this->post_data();
        }
        $data = request('q') ? Article::find(request('q')) : null;
        if (request('q') && !$data) {
            return redirect()->route('admin.article')->with('failed', 'Artikel tidak ditemukan.');
        }
        return view('admin/artikel/artikel-form', ['data' => $data]);
    }

    public function post_data()
    {
        $article = request('q') ? Article::find(request('q')) : null;
        if (request('q') && !$article) {
            return redirect()->route('admin.article')->with('failed', 'Artikel tidak ditemukan.');
        }

        $tipe = (int) request('type_article');
        $v = Validator::make(request()->all(), [
            'title' => 'required|string|max:255',
            'date' => 'required|date_format:Y-m-d|after_or_equal:2000-01-01|before_or_equal:today',
            'type_article' => 'required|in:' . self::TIPE_LINK . ',' . self::TIPE_TULIS,
            'cover' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:' . self::MAKS_GAMBAR_KB,
            'link' => $tipe === self::TIPE_LINK ? 'required|string|max:500|url:http,https' : 'nullable',
            'description' => $tipe === self::TIPE_TULIS ? 'required|string' : 'nullable',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'date_format' => ':attribute tidak valid.',
            'after_or_equal' => ':attribute tidak valid.',
            'before_or_equal' => ':attribute tidak boleh melewati hari ini.',
            'in' => ':attribute tidak valid.',
            'url' => ':attribute harus berupa alamat website yang diawali http:// atau https://',
            'cover.image' => 'Cover harus berupa gambar.',
            'cover.mimes' => 'Cover harus berformat JPG, PNG, atau WEBP.',
            'cover.mimetypes' => 'Cover harus berformat JPG, PNG, atau WEBP.',
            'cover.max' => 'Ukuran cover maksimal 2 MB.',
            'cover.uploaded' => 'Cover gagal diunggah. Pastikan ukurannya tidak lebih dari 2 MB.',
        ], [
            'title' => 'Judul', 'date' => 'Tanggal', 'type_article' => 'Jenis konten',
            'cover' => 'Cover', 'link' => 'Link', 'description' => 'Isi artikel',
        ]);

        // Isi artikel tidak boleh kosong setelah tag HTML dibuang (mis. hanya "<p><br></p>")
        $v->after(function ($v) use ($tipe) {
            if ($tipe === self::TIPE_TULIS) {
                $isi = BersihkanHtml::bersihkan(request('description'));
                $adaTeks = trim(html_entity_decode(strip_tags($isi), ENT_QUOTES, 'UTF-8')) !== '';
                if (!$adaTeks && !preg_match('/<(img|iframe)\b/i', $isi)) {
                    $v->errors()->add('description', 'Isi artikel wajib diisi.');
                }
            }
        });

        if ($v->fails()) {
            return back()->withErrors($v)->withInput();
        }

        try {
            $field = [
                'title' => trim(request('title')),
                'date' => request('date'),
                'type_article' => $tipe,
                'is_highline' => request()->boolean('is_highline'),
                'description' => $tipe === self::TIPE_LINK
                    ? trim(request('link'))
                    : BersihkanHtml::bersihkan(request('description')), // saring HTML berbahaya
            ];

            $coverLama = $article?->cover;
            if (request()->hasFile('cover')) {
                $field['cover'] = $this->simpanGambar(request()->file('cover'));
            }

            if ($article) {
                // Penulis asli & slug (alamat artikel) tidak diubah agar tautan yang sudah dibagikan tetap berlaku
                $article->update($field);
                if (isset($field['cover']) && $coverLama !== $field['cover']) {
                    $this->hapusGambar($coverLama);
                }
                $pesan = 'Artikel berhasil diperbarui.';
            } else {
                $field['author_id'] = auth()->id();
                $article = Article::create($field);
                $article->update(['slug' => Str::slug(Str::limit($field['title'], 120, '') . ' ' . $article->id, '-')]);
                $pesan = 'Artikel berhasil diterbitkan.';
            }

            return redirect()->route('admin.article')->with('success', $pesan);
        } catch (\Throwable $e) {
            report($e);
            return back()->with('failed', 'Artikel gagal disimpan. Silakan coba lagi.')->withInput();
        }
    }

    /** Unggah gambar dari editor isi artikel. */
    public function uploadEditorImage()
    {
        $v = Validator::make(request()->all(), [
            // SVG sengaja tidak diizinkan (dapat berisi script)
            'file' => 'required|file|image|mimes:jpg,jpeg,png,webp,gif|mimetypes:image/jpeg,image/png,image/webp,image/gif|max:' . self::MAKS_GAMBAR_KB,
        ], [
            'file.required' => 'Pilih gambar terlebih dahulu.',
            'file.image' => 'File harus berupa gambar.',
            'file.mimes' => 'Gambar harus berformat JPG, PNG, WEBP, atau GIF.',
            'file.mimetypes' => 'Gambar harus berformat JPG, PNG, WEBP, atau GIF.',
            'file.max' => 'Ukuran gambar maksimal 2 MB.',
            'file.uploaded' => 'Gambar gagal diunggah. Pastikan ukurannya tidak lebih dari 2 MB.',
        ]);
        if ($v->fails()) {
            return response()->json(['error' => $v->errors()->first()], 422);
        }

        try {
            $path = $this->simpanGambar(request()->file('file'));
            return response()->json(['url' => asset($path)]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['error' => 'Gambar gagal diunggah. Silakan coba lagi.'], 500);
        }
    }

    public function destroy(Article $article)
    {
        try {
            $cover = $article->cover;
            $article->delete();
            $this->hapusGambar($cover);
            return $this->jsonResponse('Artikel dihapus.', 200);
        } catch (\Throwable $e) {
            report($e);
            return $this->jsonResponse('Artikel gagal dihapus. Silakan coba lagi.', 500);
        }
    }

    // =====================================================================
    // Bantuan file
    // =====================================================================

    /** Simpan gambar dengan nama acak & ekstensi dari isi file (bukan dari nama file pengguna). */
    private function simpanGambar($file): string
    {
        $ext = match ($file->getMimeType()) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
            default => 'jpg',
        };
        $nama = $this->uuidGenerator() . '.' . $ext;
        Storage::disk(self::DISK)->putFileAs('', $file, $nama);
        return self::PREFIX_PATH . $nama;
    }

    private function hapusGambar(?string $path): void
    {
        if (!$path || !str_starts_with($path, self::PREFIX_PATH)) return;
        $nama = basename($path);
        if ($nama === '' || $nama !== ltrim(substr($path, strlen(self::PREFIX_PATH)), '/')) return;
        try {
            Storage::disk(self::DISK)->delete($nama);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
