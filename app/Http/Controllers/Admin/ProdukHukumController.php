<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MayorLawProduct;
use App\Models\RegionLawProduct;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProdukHukumController extends Controller
{
    private const MAKS_FILE_KB = 2048; // 2 MB
    private const DISK_REGION = 'regionLaw';
    private const PREFIX_REGION = '/assets/region-law/';
    private const DISK_MAYOR = 'mayorLaw';
    private const PREFIX_MAYOR = '/assets/mayor-law/';

    /**
     * Tampilkan halaman kelola Produk Hukum (PERDA dan PERWALI).
     */
    public function index(): View
    {
        $regions = RegionLawProduct::orderBy('created_at', 'DESC')->get();
        $mayors = MayorLawProduct::orderBy('created_at', 'DESC')->get();

        return view('admin.customize.produkhukum', compact('regions', 'mayors'));
    }

    /**
     * Tambah atau perbarui data Produk Hukum (PERDA atau PERWALI).
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $category = (string) $request->input('category', $request->input('type', 'region'));
        if (!in_array($category, ['region', 'mayor'], true)) {
            $category = 'region';
        }

        $id = $request->input('id');
        $isEdit = !empty($id);
        $contentType = (string) $request->input('content_type', 'link');

        $rules = [
            'category' => 'required|in:region,mayor',
            'name' => 'required|string|max:255',
            'content_type' => 'required|in:link,file',
        ];

        if ($contentType === 'link') {
            $rules['url'] = 'required|url:http,https|max:500';
        } else {
            // Berkas wajib diisi saat tambah baru, atau opsional saat edit bila sudah punya berkas
            if (!$isEdit) {
                $rules['file'] = 'required|file|mimes:pdf,jpg,jpeg,png,webp|mimetypes:application/pdf,image/jpeg,image/png,image/webp|max:' . self::MAKS_FILE_KB;
            } else {
                $rules['file'] = 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|mimetypes:application/pdf,image/jpeg,image/png,image/webp|max:' . self::MAKS_FILE_KB;
            }
        }

        $label = $category === 'mayor' ? 'PERWALI' : 'PERDA';

        $messages = [
            'category.required' => 'Kategori produk hukum wajib dipilih.',
            'category.in' => 'Kategori produk hukum tidak valid.',
            'name.required' => 'Nama produk hukum ' . $label . ' wajib diisi.',
            'name.string' => 'Nama produk hukum ' . $label . ' harus berupa teks.',
            'name.max' => 'Nama produk hukum ' . $label . ' maksimal 255 karakter.',
            'content_type.required' => 'Jenis konten (Tautan atau Berkas) wajib dipilih.',
            'content_type.in' => 'Pilihan jenis konten tidak valid.',
            'url.required' => 'Tautan URL dokumen ' . $label . ' wajib diisi.',
            'url.url' => 'Format tautan URL tidak valid (harus diawali http:// atau https://).',
            'url.max' => 'Tautan URL maksimal 500 karakter.',
            'file.required' => 'Berkas dokumen ' . $label . ' wajib diunggah.',
            'file.file' => 'Berkas yang diunggah tidak valid.',
            'file.mimes' => 'Format berkas harus PDF, JPG, PNG, atau WEBP.',
            'file.mimetypes' => 'Format berkas harus PDF, JPG, PNG, atau WEBP.',
            'file.max' => 'Ukuran berkas maksimal 2 MB.',
        ];

        $request->validate($rules, $messages);

        $disk = $category === 'mayor' ? self::DISK_MAYOR : self::DISK_REGION;
        $prefix = $category === 'mayor' ? self::PREFIX_MAYOR : self::PREFIX_REGION;
        $modelClass = $category === 'mayor' ? MayorLawProduct::class : RegionLawProduct::class;

        DB::beginTransaction();
        try {
            if ($isEdit) {
                $item = $modelClass::findOrFail($id);

                if ($contentType === 'link') {
                    // Jika sebelumnya berkas fisik, hapus berkas lama
                    if ((int) $item->type === 2) {
                        $this->hapusFile($item->link, $disk, $prefix);
                    }
                    $item->link = $request->input('url');
                    $item->type = 1;
                } else {
                    if ($request->hasFile('file')) {
                        // Hapus file lama jika ada
                        $this->hapusFile($item->link, $disk, $prefix);

                        $file = $request->file('file');
                        $ext = match ($file->getMimeType()) {
                            'application/pdf' => 'pdf',
                            'image/png' => 'png',
                            'image/webp' => 'webp',
                            default => 'jpg',
                        };
                        $namaBaru = Str::uuid()->toString() . '.' . $ext;
                        Storage::disk($disk)->putFileAs('', $file, $namaBaru);
                        $item->link = $prefix . $namaBaru;
                        $item->type = 2;
                    } elseif (empty($item->link)) {
                        // Tidak ada file lama dan tidak ada file baru
                        return back()->with('failed', 'Berkas dokumen ' . $label . ' wajib diunggah.')->withInput();
                    }
                }

                $item->name = $request->input('name');
                $item->save();
                $pesan = 'Data produk hukum ' . $label . ' berhasil diperbarui.';
            } else {
                $link = '';
                $typeVal = 1;

                if ($contentType === 'link') {
                    $link = $request->input('url');
                    $typeVal = 1;
                } else {
                    $file = $request->file('file');
                    $ext = match ($file->getMimeType()) {
                        'application/pdf' => 'pdf',
                        'image/png' => 'png',
                        'image/webp' => 'webp',
                        default => 'jpg',
                    };
                    $namaBaru = Str::uuid()->toString() . '.' . $ext;
                    Storage::disk($disk)->putFileAs('', $file, $namaBaru);
                    $link = $prefix . $namaBaru;
                    $typeVal = 2;
                }

                $modelClass::create([
                    'name' => $request->input('name'),
                    'link' => $link,
                    'type' => $typeVal,
                ]);
                $pesan = 'Data produk hukum ' . $label . ' berhasil ditambahkan.';
            }

            DB::commit();

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 200,
                    'message' => $pesan,
                ]);
            }

            return redirect()->route('customize.produkhukum')
                ->with('success', $pesan)
                ->with('tab', $category);
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            $pesan = 'Gagal menyimpan data produk hukum. Silakan coba lagi.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => $pesan], 500);
            }

            return back()->with('failed', $pesan)->withInput();
        }
    }

    /**
     * Hapus data PERDA secara aman.
     */
    public function destroyPerda($id): JsonResponse|RedirectResponse
    {
        $item = RegionLawProduct::where('id', $id)->first();
        if (!$item) {
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json(['message' => 'Data PERDA tidak ditemukan.'], 404);
            }
            return back()->with('failed', 'Data PERDA tidak ditemukan.');
        }

        try {
            if ((int) $item->type === 2) {
                $this->hapusFile($item->link, self::DISK_REGION, self::PREFIX_REGION);
            }

            $nama = $item->name;
            $item->delete();

            $pesan = 'Data PERDA "' . $nama . '" berhasil dihapus.';

            if (request()->expectsJson() || request()->ajax()) {
                return response()->json(['status' => 200, 'message' => $pesan]);
            }

            return redirect()->route('customize.produkhukum')
                ->with('success', $pesan)
                ->with('tab', 'region');
        } catch (\Throwable $e) {
            report($e);
            $pesan = 'Gagal menghapus data PERDA. Silakan coba lagi.';

            if (request()->expectsJson() || request()->ajax()) {
                return response()->json(['message' => $pesan], 500);
            }

            return back()->with('failed', $pesan);
        }
    }

    /**
     * Hapus data PERWALI secara aman.
     */
    public function destroyPerwali($id): JsonResponse|RedirectResponse
    {
        $item = MayorLawProduct::where('id', $id)->first();
        if (!$item) {
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json(['message' => 'Data PERWALI tidak ditemukan.'], 404);
            }
            return back()->with('failed', 'Data PERWALI tidak ditemukan.');
        }

        try {
            if ((int) $item->type === 2) {
                $this->hapusFile($item->link, self::DISK_MAYOR, self::PREFIX_MAYOR);
            }

            $nama = $item->name;
            $item->delete();

            $pesan = 'Data PERWALI "' . $nama . '" berhasil dihapus.';

            if (request()->expectsJson() || request()->ajax()) {
                return response()->json(['status' => 200, 'message' => $pesan]);
            }

            return redirect()->route('customize.produkhukum')
                ->with('success', $pesan)
                ->with('tab', 'mayor');
        } catch (\Throwable $e) {
            report($e);
            $pesan = 'Gagal menghapus data PERWALI. Silakan coba lagi.';

            if (request()->expectsJson() || request()->ajax()) {
                return response()->json(['message' => $pesan], 500);
            }

            return back()->with('failed', $pesan);
        }
    }

    /**
     * Hapus file secara aman dari disk tertentu (mencegah directory traversal).
     */
    private function hapusFile(?string $path, string $disk, string $prefix): void
    {
        if (!$path || !str_starts_with($path, $prefix)) {
            return;
        }

        $nama = substr($path, strlen($prefix));
        if ($nama === '' || $nama !== basename($nama)) {
            return;
        }

        try {
            Storage::disk($disk)->delete($nama);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
