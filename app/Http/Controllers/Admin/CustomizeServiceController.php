<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;

class CustomizeServiceController extends Controller
{
    private const MAKS_FILE_KB = 2048;
    private const DISK = 'serviceImage';
    private const PREFIX_PATH = '/assets/service/';

    /**
     * Tampilkan halaman kustomisasi layanan atau proses simpan form.
     */
    public function index()
    {
        if (request()->isMethod('POST')) {
            return $this->saveData();
        }

        $berkala = Service::where('service_type', 1)->first();
        $layanan = Service::where('service_type', 5)->first();

        return view('admin.customize.customize_layanan', compact('berkala', 'layanan'));
    }

    /**
     * Simpan data layanan (Maklumat = 1, Standar Pelayanan = 2, Informasi Layanan = 5).
     */
    public function saveData(): JsonResponse|RedirectResponse
    {
        $serviceType = (int) request('service_type', 1);

        if (!in_array($serviceType, [1, 2, 5], true)) {
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json(['message' => 'Tipe layanan tidak valid.'], 422);
            }
            return back()->with('failed', 'Tipe layanan tidak valid.')->withInput();
        }

        try {
            if ($serviceType === 1 || $serviceType === 5) {
                return $this->simpanGambarTunggal($serviceType);
            }

            return $this->simpanStandarPelayanan();
        } catch (\Illuminate\Validation\ValidationException $e) {
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json([
                    'message' => $e->validator->errors()->first(),
                    'errors' => $e->validator->errors(),
                ], 422);
            }
            return back()->withErrors($e->validator)->withInput()->with('tab', $this->tabName($serviceType));
        } catch (\Throwable $e) {
            report($e);
            $pesan = 'Data gagal disimpan. Silakan coba lagi.';
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json(['message' => $pesan], 500);
            }
            return back()->with('failed', $pesan)->withInput()->with('tab', $this->tabName($serviceType));
        }
    }

    /**
     * Simpan gambar tunggal untuk Maklumat Pelayanan (1) atau Informasi Layanan (5).
     */
    private function simpanGambarTunggal(int $serviceType): JsonResponse|RedirectResponse
    {
        $service = Service::where('service_type', $serviceType)->first();
        $adaBerkas = $service && !empty($service->url);

        $rules = [
            'url' => ($adaBerkas ? 'nullable' : 'required') . '|file|image|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:' . self::MAKS_FILE_KB,
        ];
        $messages = [
            'url.required' => 'Berkas gambar wajib diunggah.',
            'url.file' => 'Berkas yang diunggah tidak valid.',
            'url.image' => 'Berkas harus berupa gambar (JPG, PNG, atau WEBP).',
            'url.mimes' => 'Format gambar yang diizinkan: JPG, PNG, atau WEBP.',
            'url.mimetypes' => 'Format gambar yang diizinkan: JPG, PNG, atau WEBP.',
            'url.max' => 'Ukuran gambar maksimal 2 MB.',
        ];

        request()->validate($rules, $messages);

        if (!$service) {
            $service = new Service();
            $service->service_type = $serviceType;
            $service->type_file = 1;
        }

        if (request()->hasFile('url')) {
            $file = request()->file('url');
            $ext = match ($file->getMimeType()) {
                'image/png' => 'png',
                'image/webp' => 'webp',
                default => 'jpg',
            };
            $namaBaru = Str::uuid()->toString() . '.' . $ext;
            Storage::disk(self::DISK)->putFileAs('', $file, $namaBaru);

            $this->hapusFile($service->url);
            $service->url = self::PREFIX_PATH . $namaBaru;
        }

        $service->type_file = 1;
        $service->save();

        $namaLayanan = ($serviceType === 1) ? 'Maklumat Pelayanan' : 'Informasi Layanan';
        $pesan = $namaLayanan . ' berhasil disimpan.';

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'status' => 200,
                'message' => $pesan,
                'url' => $service->url,
            ]);
        }

        return redirect()->route('customize.layanan')
            ->with('success', $pesan)
            ->with('tab', $this->tabName($serviceType));
    }

    /**
     * Simpan data Standar Pelayanan (service_type = 2).
     */
    private function simpanStandarPelayanan(): JsonResponse|RedirectResponse
    {
        $id = request('id');
        $service = $id ? Service::where('id', $id)->where('service_type', 2)->first() : null;

        $typeFile = (int) request('type_file', 2);
        if (!in_array($typeFile, [1, 2], true)) {
            $typeFile = 2;
        }

        $adaBerkas = $service && (int)$service->type_file === 1 && !empty($service->destination_url);

        $rules = [
            'sector' => 'required|string|max:150',
            'type_file' => 'required|in:1,2',
            'image_card' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:' . self::MAKS_FILE_KB,
        ];
        $messages = [
            'sector.required' => 'Nama bidang atau unit kerja harus diisi.',
            'sector.max' => 'Nama bidang maksimal 150 karakter.',
            'type_file.required' => 'Pilih jenis konten (tautan atau berkas).',
            'type_file.in' => 'Jenis konten tidak valid.',
            'image_card.image' => 'Berkas gambar kartu harus berupa gambar.',
            'image_card.mimes' => 'Format gambar kartu harus JPG, PNG, atau WEBP.',
            'image_card.mimetypes' => 'Format gambar kartu harus JPG, PNG, atau WEBP.',
            'image_card.max' => 'Ukuran gambar kartu maksimal 2 MB.',
        ];

        if ($typeFile === 2) {
            $rules['url'] = 'required|url:http,https|max:500';
            $messages['url.required'] = 'Tautan URL harus diisi.';
            $messages['url.url'] = 'Tautan harus berupa URL yang valid (diawali http:// atau https://).';
            $messages['url.max'] = 'Tautan URL maksimal 500 karakter.';
        } else {
            $rules['file'] = ($adaBerkas ? 'nullable' : 'required') . '|file|mimes:pdf,jpg,jpeg,png,webp|mimetypes:application/pdf,image/jpeg,image/png,image/webp|max:' . self::MAKS_FILE_KB;
            $messages['file.required'] = 'Berkas PDF atau dokumen wajib diunggah.';
            $messages['file.file'] = 'Berkas yang diunggah tidak valid.';
            $messages['file.mimes'] = 'Format berkas harus PDF, JPG, PNG, atau WEBP.';
            $messages['file.mimetypes'] = 'Format berkas harus PDF, JPG, PNG, atau WEBP.';
            $messages['file.max'] = 'Ukuran berkas maksimal 2 MB.';
        }

        request()->validate($rules, $messages);

        if (!$service) {
            $service = new Service();
            $service->service_type = 2;
        }

        $service->sector = trim((string) request('sector'));
        $service->type_file = $typeFile;

        // 1. Tentukan Link / Dokumen tujuan
        if ($typeFile === 2) {
            $oldDest = $service->destination_url;
            if ($oldDest && str_starts_with($oldDest, self::PREFIX_PATH) && $oldDest !== $service->custom_image) {
                $this->hapusFile($oldDest);
            }
            $linkPath = trim((string) request('url'));
        } else {
            if (request()->hasFile('file')) {
                $file = request()->file('file');
                $ext = match ($file->getMimeType()) {
                    'application/pdf' => 'pdf',
                    'image/png' => 'png',
                    'image/webp' => 'webp',
                    default => 'jpg',
                };
                $namaBaru = Str::uuid()->toString() . '.' . $ext;
                Storage::disk(self::DISK)->putFileAs('', $file, $namaBaru);

                $oldDest = $service->destination_url;
                if ($oldDest && str_starts_with($oldDest, self::PREFIX_PATH) && $oldDest !== $service->custom_image) {
                    $this->hapusFile($oldDest);
                }
                $linkPath = self::PREFIX_PATH . $namaBaru;
            } else {
                $linkPath = $service->destination_url ?: '';
            }
        }

        // 2. Tentukan Gambar Kartu Ilustrasi
        $imagePath = $service->custom_image;
        if (request()->hasFile('image_card')) {
            $imgFile = request()->file('image_card');
            $imgExt = match ($imgFile->getMimeType()) {
                'image/png' => 'png',
                'image/webp' => 'webp',
                default => 'jpg',
            };
            $namaImgBaru = Str::uuid()->toString() . '.' . $imgExt;
            Storage::disk(self::DISK)->putFileAs('', $imgFile, $namaImgBaru);

            if ($imagePath && str_starts_with($imagePath, self::PREFIX_PATH) && $imagePath !== $linkPath) {
                $this->hapusFile($imagePath);
            }
            $imagePath = self::PREFIX_PATH . $namaImgBaru;
        }

        // 3. Simpan data (jika ada gambar kustom, simpan JSON)
        if ($imagePath) {
            $service->url = json_encode([
                'link' => $linkPath,
                'image' => $imagePath,
            ]);
        } else {
            $service->url = $linkPath;
        }

        $service->save();

        $pesan = 'Standar Pelayanan berhasil disimpan.';

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'status' => 200,
                'message' => $pesan,
                'data' => $service,
            ]);
        }

        return redirect()->route('customize.layanan')
            ->with('success', $pesan)
            ->with('tab', 'standar');
    }

    /**
     * Endpoint DataTables untuk Standar Pelayanan (service_type = 2).
     */
    public function dataTable()
    {
        $data = Service::where('service_type', 2)->orderBy('id', 'asc');

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('gambar', function ($item) {
                $imgUrl = e($item->image_card_url);
                return '<div style="width:60px;height:42px;border-radius:8px;overflow:hidden;background:#f8fafc;display:flex;align-items:center;justify-content:center;border:1px solid var(--adm-garis);box-shadow:0 1px 2px rgba(0,0,0,0.05);">' .
                       '<img src="' . $imgUrl . '" alt="" style="width:100%;height:100%;object-fit:cover;">' .
                       '</div>';
            })
            ->editColumn('sector', function ($item) {
                return '<span class="fw-semibold text-dark">' . e($item->sector) . '</span>';
            })
            ->editColumn('type_file', function ($item) {
                if ((int) $item->type_file === 1) {
                    return '<span class="adm-lencana adm-lencana--biru"><span class="material-symbols-outlined" style="font-size:14px;vertical-align:middle;margin-right:2px;">description</span> Berkas</span>';
                }
                return '<span class="adm-lencana adm-lencana--abu"><span class="material-symbols-outlined" style="font-size:14px;vertical-align:middle;margin-right:2px;">link</span> Tautan URL</span>';
            })
            ->editColumn('url', function ($item) {
                $dest = e($item->destination_url);
                $isBerkas = ((int) $item->type_file === 1);
                $label = $isBerkas ? 'Buka Berkas Dokumen' : $dest;

                return '<a href="' . $dest . '" target="_blank" rel="noopener" class="text-decoration-none text-primary d-inline-flex align-items-center gap-1" title="' . $dest . '">' .
                       '<span class="material-symbols-outlined" style="font-size:16px;">open_in_new</span>' .
                       '<span class="text-truncate" style="max-width: 240px;">' . $label . '</span>' .
                       '</a>';
            })
            ->addColumn('action', function ($item) {
                $payload = htmlspecialchars(json_encode([
                    'id' => $item->id,
                    'sector' => $item->sector,
                    'type_file' => (int) $item->type_file,
                    'url' => $item->destination_url,
                    'image_url' => $item->image_card_url,
                    'custom_image' => $item->custom_image,
                ]), ENT_QUOTES, 'UTF-8');

                return '
                    <div class="d-inline-flex gap-1">
                        <button type="button" class="adm-tombol adm-tombol--hantu adm-tombol--kecil adm-tombol--ikon btn-edit-sp" data-payload="' . $payload . '" title="Ubah Standar Pelayanan" aria-label="Ubah Standar Pelayanan">
                            <span class="material-symbols-outlined">edit</span>
                        </button>
                        <button type="button" class="adm-tombol adm-tombol--hantu-bahaya adm-tombol--kecil adm-tombol--ikon btn-delete-sp" data-id="' . $item->id . '" data-sector="' . e($item->sector) . '" title="Hapus Standar Pelayanan" aria-label="Hapus Standar Pelayanan">
                            <span class="material-symbols-outlined">delete</span>
                        </button>
                    </div>';
            })
            ->rawColumns(['gambar', 'sector', 'type_file', 'url', 'action'])
            ->make(true);
    }

    /**
     * Hapus data Standar Pelayanan beserta file fisiknya jika ada.
     */
    public function deleteData(Request $request): JsonResponse
    {
        $id = $request->input('id');
        $service = Service::where('id', $id)->where('service_type', 2)->first();

        if (!$service) {
            return response()->json(['message' => 'Data Standar Pelayanan tidak ditemukan.'], 404);
        }

        try {
            if ($service->custom_image) {
                $this->hapusFile($service->custom_image);
            }
            if ((int) $service->type_file === 1) {
                $this->hapusFile($service->destination_url);
            }
            $service->delete();

            return response()->json([
                'status' => 200,
                'message' => 'Standar Pelayanan berhasil dihapus.',
            ]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['message' => 'Gagal menghapus Standar Pelayanan.'], 500);
        }
    }

    /**
     * Hapus file aman dari disk serviceImage (mencegah directory traversal).
     */
    private function hapusFile(?string $path): void
    {
        if (!$path || !str_starts_with($path, self::PREFIX_PATH)) {
            return;
        }

        $nama = substr($path, strlen(self::PREFIX_PATH));
        if ($nama === '' || $nama !== basename($nama)) {
            return;
        }

        try {
            Storage::disk(self::DISK)->delete($nama);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /**
     * Nama tab helper untuk redirect.
     */
    private function tabName(int $serviceType): string
    {
        return match ($serviceType) {
            1 => 'maklumat',
            2 => 'standar',
            5 => 'informasi',
            default => 'maklumat',
        };
    }
}
