<?php

namespace App\Http\Controllers\Admin;

use App\Helper\CustomController;
use App\Models\Slider;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SliderController extends CustomController
{
    /** Batas ukuran gambar (KB) — batas server pemerintahan 2 MB. */
    private const MAKS_GAMBAR_KB = 2048;
    private const DISK = 'sliderImage';
    private const PREFIX_PATH = '/assets/slider/';

    public function index()
    {
        $slides = Slider::orderBy('id')->get()->map(fn($s) => $this->infoSlide($s));
        return view('admin.customize.customize_slider', ['slides' => $slides]);
    }

    /** Unggah satu gambar slider (dipanggil per file dari halaman admin). */
    public function store()
    {
        $v = Validator::make(request()->all(), [
            'file' => 'required|file|image|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:' . self::MAKS_GAMBAR_KB,
        ], [
            'file.required' => 'Pilih gambar terlebih dahulu.',
            'file.image' => 'File harus berupa gambar.',
            'file.mimes' => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'file.mimetypes' => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'file.max' => 'Ukuran gambar maksimal 2 MB.',
            'file.uploaded' => 'Gambar gagal diunggah. Pastikan ukurannya tidak lebih dari 2 MB.',
        ]);
        if ($v->fails()) {
            return response()->json(['message' => $v->errors()->first()], 422);
        }

        try {
            $file = request()->file('file');
            // Ekstensi ditentukan dari isi file, bukan dari nama file pengguna
            $ext = match ($file->getMimeType()) {
                'image/png' => 'png',
                'image/webp' => 'webp',
                default => 'jpg',
            };
            $nama = $this->uuidGenerator() . '.' . $ext;
            Storage::disk(self::DISK)->putFileAs('', $file, $nama);
            $slide = Slider::create(['image' => self::PREFIX_PATH . $nama]);

            $nomor = Slider::where('id', '<=', $slide->id)->count();
            return response()->json([
                'message' => 'Gambar ditambahkan.',
                'html' => view('admin.customize.partials.kartu-slider', [
                    's' => $this->infoSlide($slide),
                    'nomor' => $nomor,
                ])->render(),
            ]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['message' => 'Gambar gagal diunggah. Silakan coba lagi.'], 500);
        }
    }

    public function destroy(Slider $slider)
    {
        try {
            $path = $slider->image;
            $slider->delete();
            $this->hapusFile($path);
            return response()->json(['message' => 'Gambar dihapus.']);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['message' => 'Gambar gagal dihapus. Silakan coba lagi.'], 500);
        }
    }

    /** Dipakai halaman publik (route image.slider). */
    public function image_slider()
    {
        return Slider::select(['image'])->orderBy('id')->get();
    }

    // ---------------------------------------------------------------------

    /** Data tampilan kartu: url, ukuran file, dimensi & peringatan kualitas. */
    private function infoSlide(Slider $s): array
    {
        $file = $this->pathAman($s->image) ? public_path(ltrim($s->image, '/')) : null;
        $ada = $file && is_file($file);
        $dim = $ada ? @getimagesize($file) : false;
        $lebar = $dim[0] ?? null;
        $tinggi = $dim[1] ?? null;

        $peringatan = [];
        if (!$ada) {
            $peringatan[] = 'File tidak ditemukan';
        } elseif ($lebar && $tinggi) {
            if ($tinggi >= $lebar) $peringatan[] = 'Gambar tegak, banyak terpotong';
            elseif ($lebar < 1280) $peringatan[] = 'Resolusi rendah';
        }

        return [
            'id' => $s->id,
            'url' => asset($s->image),
            'ada' => $ada,
            'lebar' => $lebar,
            'tinggi' => $tinggi,
            'ukuran' => $ada ? $this->formatUkuran(filesize($file)) : null,
            'peringatan' => $peringatan,
        ];
    }

    private function formatUkuran(int $byte): string
    {
        return $byte >= 1048576
            ? number_format($byte / 1048576, 1, ',', '.') . ' MB'
            : number_format(max(1, round($byte / 1024)), 0, ',', '.') . ' KB';
    }

    /** Path harus berada langsung di /assets/slider/ (cegah path traversal). */
    private function pathAman(?string $path): bool
    {
        if (!$path || !str_starts_with($path, self::PREFIX_PATH)) return false;
        $nama = substr($path, strlen(self::PREFIX_PATH));
        return $nama !== '' && $nama === basename($nama) && !str_contains($nama, '..');
    }

    private function hapusFile(?string $path): void
    {
        if (!$this->pathAman($path)) return;
        try {
            Storage::disk(self::DISK)->delete(basename($path));
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
