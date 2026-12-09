<?php

namespace App\Http\Controllers\Admin;

use App\Helper\CustomController;
use App\Models\AssetSector;
use App\Models\BudgetSector;
use App\Models\FinancialSector;
use App\Models\HomeSetting;
use App\Models\SecretarialSector;
use App\Models\Sector;
use App\Models\SectorImage;
use App\Models\VisionSettings;
use App\Support\BersihkanHtml;
use Illuminate\Support\Facades\DB;
use Illuminate\Filesystem\chmod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CustomizeController extends CustomController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function home()
    {
        if (request()->isMethod('post')) {
            return $this->simpan_home();
        }

        $data = HomeSetting::first();

        return view('admin.customize.customize_beranda', compact('data'));
    }

    public function simpan_home()
    {
        $v = Validator::make(request()->all(), [
            'history' => 'required|string|min:10|max:20000',
        ], [
            'history.required' => 'Teks sejarah BPKAD wajib diisi.',
            'history.string'   => 'Format teks sejarah tidak valid.',
            'history.min'      => 'Teks sejarah terlalu pendek (minimal :min karakter).',
            'history.max'      => 'Teks sejarah terlalu panjang (maksimal :max karakter).',
        ]);

        if ($v->fails()) {
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json(['message' => $v->errors()->first(), 'errors' => $v->errors()], 422);
            }
            return back()->withErrors($v)->withInput();
        }

        try {
            $history = trim((string) request('history'));
            $history = BersihkanHtml::bersihkan($history);

            if (trim(strip_tags($history)) === '') {
                $pesan = 'Teks sejarah tidak boleh kosong.';
                if (request()->expectsJson() || request()->ajax()) {
                    return response()->json(['message' => $pesan], 422);
                }
                return back()->withErrors(['history' => $pesan])->withInput();
            }

            $data = HomeSetting::first();
            if ($data) {
                $data->update(['history' => $history]);
            } else {
                HomeSetting::create([
                    'history' => $history,
                    'image'   => '-',
                ]);
            }

            if (request()->expectsJson() || request()->ajax()) {
                return response()->json(['message' => 'Data sejarah BPKAD berhasil disimpan.']);
            }

            return redirect()->route('customize.home')->with('success', 'Data sejarah BPKAD berhasil disimpan.');
        } catch (\Throwable $e) {
            report($e);
            $pesan = 'Data sejarah gagal disimpan. Silakan coba lagi.';
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json(['message' => $pesan], 500);
            }
            return back()->with('failed', $pesan)->withInput();
        }
    }

    private const DISK_STRUKTUR = 'structureImage';
    private const PREFIX_STRUKTUR = '/assets/structure/';
    private const MAKS_STRUKTUR_KB = 2048;

    public function profile()
    {
        if (request()->isMethod('post')) {
            return $this->simpan_profile();
        }

        $data = VisionSettings::first();

        return view('admin.customize.customize_profil', compact('data'));
    }

    public function simpan_profile()
    {
        $v = Validator::make(request()->all(), [
            'vision'    => 'required|string',
            'mission'   => 'required|string',
            'motto'     => 'required|string',
            'url'       => 'nullable|url:http,https|max:500',
            'structure' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:' . self::MAKS_STRUKTUR_KB,
        ], [
            'vision.required'     => 'Visi BPKAD wajib diisi.',
            'vision.string'       => 'Format visi tidak valid.',
            'mission.required'    => 'Misi BPKAD wajib diisi.',
            'mission.string'      => 'Format misi tidak valid.',
            'motto.required'      => 'Motto BPKAD wajib diisi.',
            'motto.string'        => 'Format motto tidak valid.',
            'url.url'             => 'Alamat tautan SK Pengelola Website harus berupa URL yang valid (diawali http:// atau https://).',
            'url.max'             => 'Alamat tautan terlalu panjang (maksimal :max karakter).',
            'structure.file'      => 'File struktur organisasi tidak valid.',
            'structure.image'     => 'File struktur organisasi harus berupa gambar.',
            'structure.mimes'     => 'Format gambar struktur organisasi harus JPG, JPEG, PNG, atau WEBP.',
            'structure.mimetypes' => 'Format file yang diunggah tidak valid.',
            'structure.max'       => 'Ukuran gambar struktur organisasi maksimal 2 MB.',
            'structure.uploaded'  => 'Gambar struktur organisasi gagal diunggah atau melebihi batas 2 MB.',
        ]);

        if ($v->fails()) {
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json(['message' => $v->errors()->first(), 'errors' => $v->errors()], 422);
            }
            return back()->withErrors($v)->withInput();
        }

        try {
            $vision = BersihkanHtml::bersihkan((string) request('vision'));
            $mission = BersihkanHtml::bersihkan((string) request('mission'));
            $motto = BersihkanHtml::bersihkan((string) request('motto'));

            if (trim(strip_tags($vision)) === '') {
                $msg = 'Visi BPKAD tidak boleh kosong.';
                if (request()->expectsJson() || request()->ajax()) {
                    return response()->json(['message' => $msg], 422);
                }
                return back()->withErrors(['vision' => $msg])->withInput();
            }

            if (trim(strip_tags($mission)) === '') {
                $msg = 'Misi BPKAD tidak boleh kosong.';
                if (request()->expectsJson() || request()->ajax()) {
                    return response()->json(['message' => $msg], 422);
                }
                return back()->withErrors(['mission' => $msg])->withInput();
            }

            if (trim(strip_tags($motto)) === '') {
                $msg = 'Motto BPKAD tidak boleh kosong.';
                if (request()->expectsJson() || request()->ajax()) {
                    return response()->json(['message' => $msg], 422);
                }
                return back()->withErrors(['motto' => $msg])->withInput();
            }

            $data = VisionSettings::first();

            $dataRequest = [
                'vision'  => $vision,
                'mission' => $mission,
                'motto'   => $motto,
                'url'     => request('url') ? trim((string) request('url')) : null,
            ];

            // Hapus gambar jika diminta admin
            if (request()->boolean('hapus_structure')) {
                if ($data && $data->structure) {
                    $this->hapusFileStruktur($data->structure);
                }
                $dataRequest['structure'] = null;
            }

            // Unggah gambar baru
            if (request()->hasFile('structure')) {
                $file = request()->file('structure');
                $ext = match ($file->getMimeType()) {
                    'image/png'  => 'png',
                    'image/webp' => 'webp',
                    default      => 'jpg',
                };
                $namaFile = Str::uuid() . '.' . $ext;
                Storage::disk(self::DISK_STRUKTUR)->putFileAs('', $file, $namaFile);
                $pathBaru = self::PREFIX_STRUKTUR . $namaFile;

                // Hapus gambar lama jika ada
                if ($data && $data->structure) {
                    $this->hapusFileStruktur($data->structure);
                }

                $dataRequest['structure'] = $pathBaru;
            }

            if ($data) {
                $data->update($dataRequest);
            } else {
                VisionSettings::create($dataRequest);
            }

            if (request()->expectsJson() || request()->ajax()) {
                return response()->json(['message' => 'Data profil BPKAD berhasil disimpan.']);
            }

            return redirect()->route('customize.profile')->with('success', 'Data profil BPKAD berhasil disimpan.');
        } catch (\Throwable $e) {
            report($e);
            $pesan = 'Data profil gagal disimpan. Silakan coba lagi.';
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json(['message' => $pesan], 500);
            }
            return back()->with('failed', $pesan)->withInput();
        }
    }

    private function hapusFileStruktur(?string $path): void
    {
        if (!$path || !str_starts_with($path, self::PREFIX_STRUKTUR)) {
            return;
        }
        $nama = substr($path, strlen(self::PREFIX_STRUKTUR));
        if ($nama === '' || $nama !== basename($nama)) {
            return;
        }
        try {
            Storage::disk(self::DISK_STRUKTUR)->delete($nama);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    private const MAKS_GAMBAR_KB = 2048;
    private const DISK_SECTOR = 'sectorImage';
    private const PREFIX_PATH_SECTOR = '/assets/sector/';

    public const SECTOR_TYPES = [
        'secretarial' => [
            'nama' => 'Sekretariat',
            'url' => '/bidang/sekretariat',
            'deskripsi' => 'Pengelolaan administrasi umum, kepegawaian, keuangan internal, perencanaan, evaluasi, dan pelaporan BPKAD Kota Surakarta.',
            'ikon' => 'assignment_ind',
        ],
        'budget' => [
            'nama' => 'Bidang Anggaran',
            'url' => '/bidang/anggaran',
            'deskripsi' => 'Perumusan kebijakan teknis dan pelaksanaan penganggaran daerah Kota Surakarta.',
            'ikon' => 'payments',
        ],
        'financial' => [
            'nama' => 'Bidang Perbendaharaan & Akuntansi',
            'url' => '/bidang/perbendaharaan',
            'deskripsi' => 'Pengelolaan perbendaharaan daerah, akuntansi, dan pelaporan keuangan pemerintah daerah.',
            'ikon' => 'account_balance',
        ],
        'asset' => [
            'nama' => 'Bidang Aset',
            'url' => '/bidang/aset',
            'deskripsi' => 'Pengelolaan, penatausahaan, inventarisasi, dan pengamanan barang milik daerah.',
            'ikon' => 'home_work',
        ],
        'uptd' => [
            'nama' => 'UPTD',
            'url' => '/bidang/uptd',
            'deskripsi' => 'Unit Pelaksana Teknis Daerah penunjang operasional BPKAD Kota Surakarta.',
            'ikon' => 'domain_add',
        ],
    ];

    public function bidang()
    {
        if (request()->isMethod('post')) {
            return $this->simpan_bidang(request());
        }

        $sectors = [];
        foreach (self::SECTOR_TYPES as $type => $meta) {
            $sector = Sector::where('type', $type)->first();
            if (!$sector) {
                $sector = Sector::create(['type' => $type]);
            }
            $images = SectorImage::where('sector_id', $sector->id)->orderBy('id', 'desc')->get();
            $sectors[$type] = [
                'meta' => $meta,
                'data' => $sector,
                'images' => $images->map(fn($img) => $this->infoImage($img))->values()->all(),
            ];
        }

        $tabAktif = request()->query('tab', 'secretarial');
        if (!array_key_exists($tabAktif, self::SECTOR_TYPES)) {
            $tabAktif = 'secretarial';
        }

        return view('admin.customize.customize_bidang', [
            'sectors' => $sectors,
            'tabAktif' => $tabAktif,
            'data_secretarial_sector' => $sectors['secretarial']['data'] ?? null,
            'data_budget_sector'      => $sectors['budget']['data'] ?? null,
            'data_financial_sector'   => $sectors['financial']['data'] ?? null,
            'data_asset_sector'       => $sectors['asset']['data'] ?? null,
            'data_uptd_sector'        => $sectors['uptd']['data'] ?? null,
        ]);
    }

    public function simpan_bidang(Request $request)
    {
        $v = Validator::make($request->all(), [
            'type' => ['required', 'string', Rule::in(array_keys(self::SECTOR_TYPES))],
            'job' => 'nullable|string',
            'sub_sector' => 'nullable|string',
            'sub_sector_job' => 'nullable|string',
        ], [
            'type.required' => 'Bidang wajib dipilih.',
            'type.in' => 'Bidang yang dipilih tidak terdaftar.',
        ]);

        if ($v->fails()) {
            return back()->withErrors($v)->withInput();
        }

        $type = $request->input('type');
        $namaBidang = self::SECTOR_TYPES[$type]['nama'] ?? 'Bidang';

        try {
            $sector = Sector::where('type', $type)->first();
            if (!$sector) {
                $sector = new Sector();
                $sector->type = $type;
            }

            $sector->job = BersihkanHtml::bersihkan($request->input('job') ?? '');
            $sector->sub_sector = BersihkanHtml::bersihkan($request->input('sub_sector') ?? '');
            $sector->sub_sector_job = BersihkanHtml::bersihkan($request->input('sub_sector_job') ?? '');
            $sector->save();

            return redirect()->route('customize.bidang', ['tab' => $type])
                ->with('success', 'Data ' . $namaBidang . ' berhasil disimpan.');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('failed', 'Data ' . $namaBidang . ' gagal disimpan. Silakan coba lagi.')->withInput();
        }
    }

    public function upload_sector_image(Request $request)
    {
        $fileKey = $request->hasFile('image') ? 'image' : ($request->hasFile('file') ? 'file' : 'image');

        $v = Validator::make($request->all(), [
            'type' => ['required', 'string', Rule::in(array_keys(self::SECTOR_TYPES))],
            $fileKey => 'required|file|image|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:' . self::MAKS_GAMBAR_KB,
        ], [
            'type.required' => 'Bidang wajib dipilih.',
            'type.in' => 'Bidang tidak valid.',
            $fileKey . '.required' => 'Pilih file gambar terlebih dahulu.',
            $fileKey . '.file' => 'File yang diunggah tidak valid.',
            $fileKey . '.image' => 'File harus berupa gambar.',
            $fileKey . '.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            $fileKey . '.mimetypes' => 'Format file gambar tidak valid.',
            $fileKey . '.max' => 'Ukuran gambar maksimal 2 MB.',
            $fileKey . '.uploaded' => 'Ukuran gambar melebihi batas upload server (maksimal 2 MB).',
        ]);

        if ($v->fails()) {
            return response()->json([
                'status' => 422,
                'message' => $v->errors()->first(),
                'errors' => $v->errors(),
            ], 422);
        }

        try {
            $type = $request->input('type');
            $sector = Sector::where('type', $type)->first();
            if (!$sector) {
                $sector = Sector::create(['type' => $type]);
            }

            $file = $request->file($fileKey);
            $ext = match ($file->getMimeType()) {
                'image/png' => 'png',
                'image/webp' => 'webp',
                default => 'jpg',
            };
            $nama = Str::uuid()->toString() . '.' . $ext;

            Storage::disk(self::DISK_SECTOR)->putFileAs('', $file, $nama);
            $pathDb = self::PREFIX_PATH_SECTOR . $nama;

            $image = SectorImage::create([
                'sector_id' => $sector->id,
                'image' => $pathDb,
            ]);

            $info = $this->infoImage($image);

            return response()->json([
                'status' => 200,
                'message' => 'Foto kegiatan berhasil diunggah.',
                'payload' => $info,
            ]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'status' => 500,
                'message' => 'Gagal mengunggah gambar. Silakan coba lagi.',
            ], 500);
        }
    }

    public function destroy_sector_image(Request $request, SectorImage $image)
    {
        try {
            $path = $image->image;
            $image->delete();
            $this->hapusFileSector($path);

            return response()->json([
                'status' => 200,
                'message' => 'Foto kegiatan berhasil dihapus.',
            ]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'status' => 500,
                'message' => 'Gagal menghapus gambar. Silakan coba lagi.',
            ], 500);
        }
    }

    public function patch_image(Request $request)
    {
        if ($request->isMethod('get')) {
            return $this->get_image();
        }

        if ($request->input('action') == 2 || $request->input('action') === 'delete') {
            $image = SectorImage::find($request->input('id'));
            if (!$image) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Gambar tidak ditemukan.',
                ], 404);
            }
            return $this->destroy_sector_image($request, $image);
        }

        return $this->upload_sector_image($request);
    }

    public function get_image()
    {
        try {
            $type = request('type', 'secretarial');
            $sector = Sector::where('type', $type)->first();
            $data = [];
            if ($sector) {
                $images = SectorImage::where('sector_id', $sector->id)->orderBy('id', 'desc')->get();
                foreach ($images as $img) {
                    $info = $this->infoImage($img);
                    if ($info['ada']) {
                        $data[] = $info;
                    }
                }
            }
            return response()->json([
                'status' => 200,
                'message' => 'success',
                'payload' => $data,
            ]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'status' => 500,
                'message' => 'Gagal memuat daftar gambar.',
                'payload' => [],
            ], 500);
        }
    }

    private function pathAmanSector(?string $path): bool
    {
        if (!$path) return false;
        $norm = '/' . ltrim($path, '/');
        if (!str_starts_with($norm, self::PREFIX_PATH_SECTOR)) return false;
        $nama = substr($norm, strlen(self::PREFIX_PATH_SECTOR));
        return $nama !== '' && $nama === basename($nama) && !str_contains($nama, '..');
    }

    private function hapusFileSector(?string $path): void
    {
        if (!$this->pathAmanSector($path)) return;
        $norm = '/' . ltrim($path, '/');
        $nama = substr($norm, strlen(self::PREFIX_PATH_SECTOR));
        try {
            Storage::disk(self::DISK_SECTOR)->delete($nama);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    private function infoImage(SectorImage $img): array
    {
        $pathRel = '/' . ltrim($img->image, '/');
        $file = $this->pathAmanSector($img->image) ? public_path(ltrim($pathRel, '/')) : null;
        $ada = $file && is_file($file);
        $dim = $ada ? @getimagesize($file) : false;
        $lebar = $dim[0] ?? null;
        $tinggi = $dim[1] ?? null;
        $byte = $ada ? (filesize($file) ?: 0) : 0;

        return [
            'id' => $img->id,
            'image' => asset(ltrim($pathRel, '/')),
            'url' => asset(ltrim($pathRel, '/')),
            'path' => $img->image,
            'ada' => $ada,
            'lebar' => $lebar,
            'tinggi' => $tinggi,
            'byte' => $byte,
            'size' => $byte,
            'ukuran' => $this->formatUkuranSector($byte),
        ];
    }

    private function formatUkuranSector(int $byte): string
    {
        return $byte >= 1048576
            ? number_format($byte / 1048576, 1, ',', '.') . ' MB'
            : number_format(max(1, round($byte / 1024)), 0, ',', '.') . ' KB';
    }
}
