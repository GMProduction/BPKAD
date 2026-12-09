<?php


namespace App\Http\Controllers\Admin;


use App\Helper\CustomController;
use App\Models\Category;
use App\Models\InformationCategory;
use App\Models\InformationDetail;
use App\Models\PublicAgencyInformation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class InformationController extends CustomController
{
    /** Ukuran maksimal file PDF (KB) — batas server pemerintahan 2 MB. */
    private const MAKS_FILE_KB = 2048;

    /** Tahun paling awal yang boleh diisi. */
    private const TAHUN_AWAL = 2018;

    /** Disk penyimpanan file (config/filesystems.php) & awalan path yang disimpan di database. */
    private const DISK = 'publicInformation';
    private const PREFIX_PATH = '/assets/information/';

    /** Slug kategori yang dikelola langsung di halaman indeks (non-berkala). */
    private const SLUG_NON_BERKALA = ['informasi-serta-merta', 'informasi-setiap-saat', 'informasi-di-kecualikan'];

    /** Slug kategori "Profil Badan Publik" (dulu dikenali dari id === 1). */
    private const SLUG_PROFIL = 'informasi-tentang-profil-badan-publik';

    public function __construct()
    {
        parent::__construct();
    }

    // =====================================================================
    // Halaman
    // =====================================================================

    public function index()
    {
        // Ringkasan tiap kategori berkala: jumlah sub-kategori, dokumen, dan tahun terbaru
        $berkala = Category::where('type', '=', 0)->orderBy('id')->get();
        foreach ($berkala as $kat) {
            if ($this->isProfil($kat)) {
                $kat->jumlah_sub = null;
                $kat->jumlah_dokumen = PublicAgencyInformation::count();
                $kat->tahun_terbaru = null;
                continue;
            }
            $sub = InformationCategory::where('category_id', $kat->id)->pluck('id');
            $kat->jumlah_sub = $sub->count();
            $kat->jumlah_dokumen = InformationDetail::whereIn('information_category_id', $sub)->count();
            $kat->tahun_terbaru = InformationDetail::whereIn('information_category_id', $sub)
                ->whereRaw("year <= ?", [(string) Carbon::now()->format('Y')])->max('year');
        }
        $data = ['data_berkala' => $berkala];

        $kunci = [
            'informasi-serta-merta' => 'serta_merta',
            'informasi-setiap-saat' => 'setiap_saat',
            'informasi-di-kecualikan' => 'dikecualikan',
        ];
        foreach ($kunci as $slug => $k) {
            $data['categories_' . $k] = $this->subKategori($slug);
            $data['data_' . $k] = InformationDetail::with(['information_category'])
                ->whereHas('information_category.category', fn($q) => $q->where('slug', '=', $slug))
                ->orderByDesc('year')->orderByDesc('id')
                ->get();
        }
        $data['tahun_pilihan'] = $this->pilihanTahun();

        return view('admin.informasi.informasi')->with($data);
    }

    public function periodic_information($slug)
    {
        $category = Category::where('slug', '=', $slug)->first();
        if (!$category) {
            abort(404);
        }

        if ($this->isProfil($category)) {
            if ($this->request->method() === 'POST') {
                return $this->post_public_information();
            }
            $data = PublicAgencyInformation::orderByDesc('id')->get();
            return view('admin.informasi.informasi-detail')->with(['data' => $data, 'slug' => $slug]);
        }

        if ($this->request->method() === 'POST') {
            return $this->post_information();
        }
        $data = InformationDetail::with(['information_category'])
            ->whereHas('information_category', fn($q) => $q->where('category_id', '=', $category->id))
            ->orderBy('year', 'DESC')->orderByDesc('id')
            ->get();

        return view('admin.informasi.informasi-detail-byyear')->with([
            'category' => $category,
            'data' => $data,
            'information_categories' => $this->subKategori($category->slug),
            'tahun_pilihan' => $this->pilihanTahun(),
        ]);
    }

    // =====================================================================
    // Sub-kategori (nama dokumen)
    // =====================================================================

    /** Tambah sub-kategori pada halaman informasi berkala. */
    public function add_information_category($id)
    {
        $category = Category::find($id);
        if (!$category) { // sebelumnya terbalik (if ($category)) sehingga selalu gagal
            return $this->jsonResponse('Kategori tidak ditemukan.', 404);
        }
        return $this->simpanSubKategori($category);
    }

    /** Tambah sub-kategori untuk Serta Merta / Setiap Saat / Dikecualikan. */
    public function add_category_non_periodic()
    {
        $category = Category::where('slug', '=', $this->postField('slug'))->first();
        if (!$category) {
            return $this->jsonResponse('Kategori tidak ditemukan.', 404);
        }
        return $this->simpanSubKategori($category);
    }

    /** Ubah nama sub-kategori. */
    public function rename_information_category($id)
    {
        $sub = InformationCategory::find($id);
        if (!$sub) {
            return $this->jsonResponse('Sub-kategori tidak ditemukan.', 404);
        }
        $nama = trim((string) $this->postField('information_category_name'));
        $v = Validator::make(['nama' => $nama], [
            'nama' => ['required', 'max:255', Rule::unique('information_categories', 'name')
                ->where('category_id', $sub->category_id)->ignore($sub->id)],
        ], $this->pesanSubKategori());
        if ($v->fails()) {
            return $this->jsonResponse($v->errors()->first(), 422);
        }
        $sub->update(['name' => $nama]);
        return $this->jsonResponse('Nama berhasil diubah.', 200, $this->subKategori($sub->category->slug ?? null, $sub->category_id));
    }

    /** Hapus sub-kategori — hanya bila belum punya dokumen. */
    public function delete_information_category($id)
    {
        $sub = InformationCategory::withCount('details')->find($id);
        if (!$sub) {
            return $this->jsonResponse('Sub-kategori tidak ditemukan.', 404);
        }
        if ($sub->details_count > 0) {
            return $this->jsonResponse("Tidak bisa dihapus: masih ada {$sub->details_count} dokumen. Hapus dokumennya terlebih dahulu.", 422);
        }
        $categoryId = $sub->category_id;
        $sub->delete();
        return $this->jsonResponse('Sub-kategori dihapus.', 200, $this->subKategori(null, $categoryId));
    }

    private function simpanSubKategori(Category $category)
    {
        $nama = trim((string) $this->postField('information_category_name'));
        $v = Validator::make(['nama' => $nama], [
            'nama' => ['required', 'max:255', Rule::unique('information_categories', 'name')->where('category_id', $category->id)],
        ], $this->pesanSubKategori());
        if ($v->fails()) {
            return $this->jsonResponse($v->errors()->first(), 422);
        }
        InformationCategory::create(['category_id' => $category->id, 'name' => $nama]);
        return $this->jsonResponse('Kategori berhasil ditambahkan.', 200, $this->subKategori(null, $category->id));
    }

    private function pesanSubKategori(): array
    {
        return [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.max' => 'Nama kategori maksimal 255 karakter.',
            'nama.unique' => 'Nama kategori sudah ada.',
        ];
    }

    /** Daftar sub-kategori + jumlah dokumennya (untuk pilihan & kelola kategori). */
    private function subKategori(?string $slug, ?int $categoryId = null)
    {
        $q = InformationCategory::withCount('details')->orderBy('name');
        if ($categoryId) {
            $q->where('category_id', $categoryId);
        } else {
            $q->whereHas('category', fn($c) => $c->where('slug', '=', $slug));
        }
        return $q->get(['id', 'category_id', 'name']);
    }

    // =====================================================================
    // Dokumen per tahun (berkala & non-berkala)
    // =====================================================================

    private function post_information()
    {
        $jenis = $this->jenisKonten('tr-konten');
        $v = Validator::make($this->request->all() + ['jenis' => $jenis], array_merge(
            $this->aturanKategoriTahun('category', 'year'),
            $this->aturanKonten($jenis, 'link', 'file', true)
        ), $this->pesanValidasi(), $this->atributValidasi());

        $v->after(function ($v) {
            if ($this->dokumenDobel($this->postField('category'), $this->postField('year'))) {
                $v->errors()->add('year', 'Dokumen untuk kategori dan tahun tersebut sudah ada. Gunakan tombol "Ubah" untuk menggantinya.');
            }
        });
        if ($v->fails()) {
            return $this->kembali()->withErrors($v)->withInput();
        }

        try {
            $data = [
                'information_category_id' => (int) $this->postField('category'),
                'year' => (string) (int) $this->postField('year'),
            ] + $this->simpanKonten($jenis, 'link', 'file');
            InformationDetail::create($data);
            return $this->kembali()->with('success', 'Dokumen berhasil ditambahkan.');
        } catch (\Throwable $e) {
            report($e);
            return $this->kembali()->with('failed', 'Dokumen gagal disimpan. Silakan coba lagi.')->withInput();
        }
    }

    public function add_non_periodic_information()
    {
        return $this->post_information();
    }

    public function information_patch()
    {
        $data = InformationDetail::find($this->postField('id'));
        if (!$data) {
            return $this->kembali()->with('failed', 'Data tidak ditemukan.');
        }
        $jenis = $this->jenisKonten('er-konten');
        $butuhFileBaru = $jenis === 'file' && !$this->adalahFileLokal($data);

        $v = Validator::make($this->request->all() + ['jenis' => $jenis], array_merge(
            $this->aturanKategoriTahun('category_edit', 'year_edit'),
            $this->aturanKonten($jenis, 'e-link-edit', 'file-edit', $butuhFileBaru)
        ), $this->pesanValidasi(), $this->atributValidasi());

        $v->after(function ($v) use ($data) {
            if ($this->dokumenDobel($this->postField('category_edit'), $this->postField('year_edit'), $data->id)) {
                $v->errors()->add('year_edit', 'Dokumen untuk kategori dan tahun tersebut sudah ada.');
            }
        });
        if ($v->fails()) {
            return $this->kembali()->withErrors($v)->withInput();
        }

        try {
            $baru = [
                'information_category_id' => (int) $this->postField('category_edit'),
                'year' => (string) (int) $this->postField('year_edit'),
            ] + $this->simpanKonten($jenis, 'e-link-edit', 'file-edit', $data);
            $lama = $data->target;
            $data->update($baru);
            if ($lama !== $data->target) $this->hapusFile($lama);
            return $this->kembali()->with('success', 'Dokumen berhasil diubah.');
        } catch (\Throwable $e) {
            report($e);
            return $this->kembali()->with('failed', 'Dokumen gagal diubah. Silakan coba lagi.')->withInput();
        }
    }

    public function deleteDetail(Request $request)
    {
        $data = InformationDetail::find($request->id);
        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan.'], 404);
        }
        try {
            $target = $data->target;
            $data->delete();
            $this->hapusFile($target);
            return response()->json(['success' => true]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['success' => false, 'message' => 'Gagal menghapus data.'], 500);
        }
    }

    // =====================================================================
    // Profil Badan Publik
    // =====================================================================

    private function post_public_information()
    {
        $jenis = $this->jenisKonten('tr-konten');
        $v = Validator::make($this->request->all() + ['jenis' => $jenis], array_merge(
            ['information' => 'required|string|max:255'],
            $this->aturanKonten($jenis, 'link', 'file', true)
        ), $this->pesanValidasi(), $this->atributValidasi());
        if ($v->fails()) {
            return $this->kembali()->withErrors($v)->withInput();
        }

        try {
            PublicAgencyInformation::create(['information' => trim($this->postField('information'))]
                + $this->simpanKonten($jenis, 'link', 'file'));
            return $this->kembali()->with('success', 'Dokumen berhasil ditambahkan.');
        } catch (\Throwable $e) {
            report($e);
            return $this->kembali()->with('failed', 'Dokumen gagal disimpan. Silakan coba lagi.')->withInput();
        }
    }

    public function public_information_patch()
    {
        $data = PublicAgencyInformation::find($this->postField('id'));
        if (!$data) {
            return $this->kembali()->with('failed', 'Data tidak ditemukan.');
        }
        $jenis = $this->jenisKonten('er-konten');
        $butuhFileBaru = $jenis === 'file' && !$this->adalahFileLokal($data);

        $v = Validator::make($this->request->all() + ['jenis' => $jenis], array_merge(
            ['information-edit' => 'required|string|max:255'],
            $this->aturanKonten($jenis, 'e-link-edit', 'file-edit', $butuhFileBaru)
        ), $this->pesanValidasi(), $this->atributValidasi());
        if ($v->fails()) {
            return $this->kembali()->withErrors($v)->withInput();
        }

        try {
            $lama = $data->target;
            $data->update(['information' => trim($this->postField('information-edit'))]
                + $this->simpanKonten($jenis, 'e-link-edit', 'file-edit', $data));
            if ($lama !== $data->target) $this->hapusFile($lama);
            return $this->kembali()->with('success', 'Dokumen berhasil diubah.');
        } catch (\Throwable $e) {
            report($e);
            return $this->kembali()->with('failed', 'Dokumen gagal diubah. Silakan coba lagi.')->withInput();
        }
    }

    public function delete(Request $request)
    {
        $data = PublicAgencyInformation::find($request->id);
        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan.'], 404);
        }
        try {
            $target = $data->target;
            $data->delete();
            $this->hapusFile($target);
            return response()->json(['success' => true]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['success' => false, 'message' => 'Gagal menghapus data.'], 500);
        }
    }

    // =====================================================================
    // Bantuan validasi & file
    // =====================================================================

    /** Pilihan tahun: tahun berjalan s.d. TAHUN_AWAL (tidak ada tahun masa depan). */
    private function pilihanTahun(): array
    {
        return range((int) Carbon::now()->format('Y'), self::TAHUN_AWAL);
    }

    /** Nilai radio dari berbagai form ('link', 'tr-link', 'er-link', 'file', ...) disamakan. */
    private function jenisKonten(string $field): string
    {
        $nilai = (string) $this->postField($field);
        return str_contains($nilai, 'link') ? 'link' : 'file';
    }

    private function aturanKategoriTahun(string $fKategori, string $fTahun): array
    {
        return [
            $fKategori => 'required|integer|exists:information_categories,id',
            $fTahun => 'required|integer|between:' . self::TAHUN_AWAL . ',' . Carbon::now()->format('Y'),
        ];
    }

    private function aturanKonten(string $jenis, string $fLink, string $fFile, bool $fileWajib): array
    {
        if ($jenis === 'link') {
            // hanya http/https — mencegah tautan javascript: dan sejenisnya
            return [$fLink => 'required|string|max:500|url:http,https'];
        }
        return [$fFile => ($fileWajib ? 'required' : 'nullable') . '|file|mimes:pdf|mimetypes:application/pdf|max:' . self::MAKS_FILE_KB];
    }

    private function pesanValidasi(): array
    {
        $mb = self::MAKS_FILE_KB / 1024;
        return [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute tidak valid.',
            'exists' => ':attribute tidak ditemukan.',
            'between' => ':attribute harus antara :min dan :max.',
            'url' => ':attribute harus berupa alamat website yang diawali http:// atau https://',
            'max' => ':attribute maksimal :max karakter.',
            'file.required' => 'File PDF wajib dipilih.',
            'file-edit.required' => 'Pilih file PDF baru (dokumen sebelumnya berupa link).',
            'mimes' => 'File harus berformat PDF.',
            'mimetypes' => 'File harus berformat PDF.',
            'file.max' => "Ukuran file maksimal {$mb} MB.",
            'file-edit.max' => "Ukuran file maksimal {$mb} MB.",
            'uploaded' => "File gagal diunggah. Pastikan ukurannya tidak lebih dari {$mb} MB.",
        ];
    }

    /** Nama kolom yang ramah di pesan error. */
    protected function atributValidasi(): array
    {
        return [
            'category' => 'Kategori informasi', 'category_edit' => 'Kategori informasi',
            'year' => 'Tahun', 'year_edit' => 'Tahun',
            'link' => 'Link', 'e-link-edit' => 'Link',
            'file' => 'File', 'file-edit' => 'File',
            'information' => 'Nama informasi', 'information-edit' => 'Nama informasi',
        ];
    }

    /** Simpan link / file → ['type' => 0|1, 'target' => ...]. Bila file tidak diganti, pakai file lama. */
    private function simpanKonten(string $jenis, string $fLink, string $fFile, $lama = null): array
    {
        if ($jenis === 'link') {
            return ['type' => 0, 'target' => trim($this->postField($fLink))];
        }
        if ($this->request->hasFile($fFile)) {
            $nama = $this->uuidGenerator() . '.pdf'; // ekstensi ditentukan server, bukan dari nama file pengguna
            Storage::disk(self::DISK)->putFileAs('', $this->request->file($fFile), $nama);
            return ['type' => 1, 'target' => self::PREFIX_PATH . $nama];
        }
        return ['type' => 1, 'target' => $lama->target]; // tetap memakai file lama
    }

    private function dokumenDobel($kategoriId, $tahun, $kecualiId = null): bool
    {
        if (!$kategoriId || !$tahun) return false;
        return InformationDetail::where('information_category_id', $kategoriId)
            ->where('year', (string) (int) $tahun)
            ->when($kecualiId, fn($q) => $q->where('id', '!=', $kecualiId))
            ->exists();
    }

    private function adalahFileLokal($model): bool
    {
        return (int) $model->type === 1 && str_starts_with((string) $model->target, self::PREFIX_PATH);
    }

    /** Hapus file PDF lama dari server (hanya file milik folder informasi). */
    private function hapusFile(?string $target): void
    {
        if (!$target || !str_starts_with($target, self::PREFIX_PATH)) return;
        $nama = basename($target);
        if ($nama === '' || $nama !== ltrim(substr($target, strlen(self::PREFIX_PATH)), '/')) return; // tolak path bersarang/../
        try {
            Storage::disk(self::DISK)->delete($nama);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    private function isProfil(Category $category): bool
    {
        return $category->slug === self::SLUG_PROFIL || (int) $category->id === 1;
    }

    /** Kembali ke halaman asal (bukan selalu ke indeks); bawa #tab bila dikirim form. */
    private function kembali()
    {
        $tab = preg_replace('/[^a-z0-9\-]/i', '', (string) $this->postField('tab'));
        $url = strtok(url()->previous(), '#') ?: route('admin.information.index');
        return redirect()->to($url . ($tab ? '#' . $tab : ''));
    }
}
