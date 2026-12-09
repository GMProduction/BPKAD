<?php

namespace App\Http\Controllers\Admin;

use App\Helper\CustomController;
use App\Models\OnlineApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;

class OnlineApplicationController extends CustomController
{
    private const MAKS_ICON_KB = 2048;
    private const DISK = 'applicationImage';
    private const PREFIX_PATH = '/assets/application/';

    public function index()
    {
        $totalApps = OnlineApplication::count();
        return view('admin.customize.customize_aplikasi_online', compact('totalApps'));
    }

    public function datatable()
    {
        $data = OnlineApplication::query()->orderBy('id', 'desc');

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('icon_preview', function ($row) {
                if ($row->image) {
                    $src = asset(ltrim($row->image, '/'));
                    return '<div class="adm-tabel-ikon">'
                        . '<img src="' . e($src) . '" alt="" loading="lazy" onerror="this.parentElement.innerHTML=\'<span class=\\\'material-symbols-outlined\\\'>apps</span>\'" />'
                        . '</div>';
                }
                return '<div class="adm-tabel-ikon"><span class="material-symbols-outlined">apps</span></div>';
            })
            ->addColumn('name_formatted', function ($row) {
                $host = parse_url((string) $row->url, PHP_URL_HOST) ?: $row->url;
                $host = preg_replace('/^www\./', '', (string) $host);
                return '<div class="adm-tabel__nama">' . e($row->name) . '</div>'
                    . '<a href="' . e($row->url) . '" target="_blank" rel="noopener" class="adm-tabel__sub text-decoration-none d-inline-flex align-items-center gap-1 text-primary">'
                    . '<span class="material-symbols-outlined" style="font-size:13px;">open_in_new</span> ' . e($host)
                    . '</a>';
            })
            ->addColumn('action', function ($row) {
                $editUrl = route('customize.aplikasi.online.form', ['q' => $row->id]);
                $destroyUrl = route('customize.aplikasi.online.destroy', $row->id);
                $nameSafe = e($row->name);

                return '<div class="d-flex align-items-center gap-1 justify-content-end">'
                    . '<a href="' . e($row->url) . '" target="_blank" rel="noopener" class="adm-tombol adm-tombol--hantu adm-tombol--kecil adm-tombol--ikon" title="Buka website ' . $nameSafe . '" aria-label="Buka website ' . $nameSafe . '">'
                    . '<span class="material-symbols-outlined" aria-hidden="true">open_in_new</span>'
                    . '</a>'
                    . '<a href="' . $editUrl . '" class="adm-tombol adm-tombol--hantu adm-tombol--kecil adm-tombol--ikon" title="Ubah ' . $nameSafe . '" aria-label="Ubah ' . $nameSafe . '">'
                    . '<span class="material-symbols-outlined" aria-hidden="true">edit</span>'
                    . '</a>'
                    . '<button type="button" class="adm-tombol adm-tombol--hantu-bahaya adm-tombol--kecil adm-tombol--ikon btn-hapus-app" data-id="' . $row->id . '" data-nama="' . $nameSafe . '" data-url="' . $destroyUrl . '" title="Hapus ' . $nameSafe . '" aria-label="Hapus ' . $nameSafe . '">'
                    . '<span class="material-symbols-outlined" aria-hidden="true">delete</span>'
                    . '</button>'
                    . '</div>';
            })
            ->rawColumns(['icon_preview', 'name_formatted', 'action'])
            ->make(true);
    }

    public function form(Request $request)
    {
        $id = $request->query('q') ?? $request->query('id');
        $data = $id ? OnlineApplication::find($id) : null;

        if ($request->isMethod('post')) {
            return $this->patch_data($request, $data);
        }

        return view('admin.customize.customize_aplikasi_online_form', compact('data'));
    }

    public function patch_data(Request $request, ?OnlineApplication $data)
    {
        $rules = [
            'name' => 'required|string|max:150',
            'short_description' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'url' => 'required|url:http,https|max:500',
            'icon' => [
                $data ? 'nullable' : 'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:' . self::MAKS_ICON_KB,
            ],
        ];

        $pesan = [
            'name.required' => 'Nama aplikasi wajib diisi.',
            'name.max' => 'Nama aplikasi maksimal 150 karakter.',
            'short_description.required' => 'Deskripsi pendek wajib diisi.',
            'short_description.max' => 'Deskripsi pendek maksimal 255 karakter.',
            'description.required' => 'Deskripsi lengkap wajib diisi.',
            'description.max' => 'Deskripsi lengkap maksimal 2.000 karakter.',
            'url.required' => 'URL aplikasi wajib diisi.',
            'url.url' => 'Format URL aplikasi harus berupa tautan web yang valid (contoh: https://...).',
            'url.max' => 'URL aplikasi maksimal 500 karakter.',
            'icon.required' => 'Icon / logo aplikasi wajib diunggah.',
            'icon.image' => 'File logo harus berupa gambar.',
            'icon.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'icon.max' => 'Ukuran file gambar maksimal 2 MB.',
            'icon.uploaded' => 'Ukuran file gambar melebihi batas upload server (maksimal 2 MB).',
        ];

        $v = Validator::make($request->all(), $rules, $pesan);

        if ($v->fails()) {
            return back()->withErrors($v)->withInput();
        }

        try {
            $isNew = !$data;
            if ($isNew) {
                $data = new OnlineApplication();
            }

            $data->name = trim($request->input('name'));
            $data->short_description = trim($request->input('short_description'));
            $data->description = trim($request->input('description'));
            $data->url = trim($request->input('url'));

            if ($request->hasFile('icon')) {
                $file = $request->file('icon');
                $ext = match ($file->getMimeType()) {
                    'image/png' => 'png',
                    'image/webp' => 'webp',
                    default => 'jpg',
                };
                $nama = Str::uuid()->toString() . '.' . $ext;

                Storage::disk(self::DISK)->putFileAs('', $file, $nama);

                if (!$isNew && $data->image) {
                    $this->hapusFile($data->image);
                }

                $data->image = self::PREFIX_PATH . $nama;
            }

            $data->save();

            $aksi = $isNew ? 'ditambahkan' : 'diperbarui';
            return redirect()->route('customize.aplikasi.online')
                ->with('success', "Aplikasi online {$data->name} berhasil {$aksi}.");
        } catch (\Throwable $e) {
            report($e);
            return back()->with('failed', 'Data aplikasi online gagal disimpan. Silakan coba lagi.')->withInput();
        }
    }

    public function destroy(OnlineApplication $apps)
    {
        try {
            $path = $apps->image;
            $nama = $apps->name;
            $apps->delete();
            $this->hapusFile($path);

            return response()->json([
                'status' => 200,
                'message' => "Aplikasi {$nama} berhasil dihapus.",
            ]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'status' => 500,
                'message' => 'Terjadi kesalahan server saat menghapus data.',
            ], 500);
        }
    }

    private function pathAman(?string $path): bool
    {
        if (!$path) return false;
        $norm = '/' . ltrim($path, '/');
        if (!str_starts_with($norm, self::PREFIX_PATH)) return false;
        $nama = substr($norm, strlen(self::PREFIX_PATH));
        return $nama !== '' && $nama === basename($nama) && !str_contains($nama, '..');
    }

    private function hapusFile(?string $path): void
    {
        if (!$this->pathAman($path)) return;
        $norm = '/' . ltrim($path, '/');
        $nama = substr($norm, strlen(self::PREFIX_PATH));
        try {
            Storage::disk(self::DISK)->delete($nama);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
