<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PublicService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicServiceController extends Controller
{
    private const MAKS_FILE_KB = 2048;
    private const DISK = 'publicService';
    private const PREFIX_PATH = '/assets/public-service/';

    /**
     * Ambil seluruh data SKM per tahun atau tangani request simpan tahun.
     */
    public function getData(): mixed
    {
        if (request()->isMethod('POST')) {
            return $this->saveYear();
        }

        return PublicService::orderBy('year', 'DESC')->get();
    }

    /**
     * Tambah tahun baru untuk Survei Kepuasan Masyarakat.
     */
    public function saveYear(): JsonResponse
    {
        request()->validate([
            'year' => 'required|integer|digits:4|between:2000,2100|unique:public_services,year',
        ], [
            'year.required' => 'Tahun harus diisi.',
            'year.integer' => 'Tahun harus berupa 4 angka tahun.',
            'year.digits' => 'Tahun harus 4 digit angka.',
            'year.between' => 'Tahun harus antara 2000 sampai 2100.',
            'year.unique' => 'Data untuk tahun tersebut sudah ada.',
        ]);

        try {
            $year = (string) request('year');
            $created = PublicService::create([
                'year' => $year,
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Tahun ' . $year . ' berhasil ditambahkan.',
                'data' => $created,
            ]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['message' => 'Gagal menambahkan tahun. Silakan coba lagi.'], 500);
        }
    }

    /**
     * Unggah atau ganti berkas gambar triwulan SKM.
     */
    public function saveFile(): JsonResponse
    {
        request()->validate([
            'id' => 'required|exists:public_services,id',
            'name' => 'required|in:quarter_1,quarter_2,quarter_3,quarter_4',
            'file' => 'required|file|image|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:' . self::MAKS_FILE_KB,
        ], [
            'id.required' => 'ID data SKM tidak valid.',
            'id.exists' => 'Data tahun SKM tidak ditemukan.',
            'name.required' => 'Pilihan triwulan tidak valid.',
            'name.in' => 'Triwulan harus salah satu dari Triwulan I - IV.',
            'file.required' => 'Berkas gambar wajib diunggah.',
            'file.file' => 'Berkas yang diunggah tidak valid.',
            'file.image' => 'Berkas harus berupa gambar (JPG, PNG, atau WEBP).',
            'file.mimes' => 'Format gambar yang diizinkan: JPG, PNG, atau WEBP.',
            'file.mimetypes' => 'Format gambar yang diizinkan: JPG, PNG, atau WEBP.',
            'file.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        DB::beginTransaction();
        try {
            $id = request('id');
            $col = request('name');
            $publicService = PublicService::findOrFail($id);

            $file = request()->file('file');
            $ext = match ($file->getMimeType()) {
                'image/png' => 'png',
                'image/webp' => 'webp',
                default => 'jpg',
            };
            $namaBaru = Str::uuid()->toString() . '.' . $ext;

            Storage::disk(self::DISK)->putFileAs('', $file, $namaBaru);

            // Bersihkan file lama jika ada
            $this->hapusFile($publicService->$col);

            $publicService->$col = self::PREFIX_PATH . $namaBaru;
            $publicService->save();

            DB::commit();

            return response()->json([
                'status' => 200,
                'message' => 'Berkas triwulan berhasil disimpan.',
                'url' => $publicService->$col,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return response()->json(['message' => 'Gagal mengunggah berkas. Silakan coba lagi.'], 500);
        }
    }

    /**
     * Hapus berkas triwulan tertentu atau seluruh baris tahun beserta berkas-berkasnya.
     */
    public function deleteData(): JsonResponse
    {
        request()->validate([
            'id' => 'required|exists:public_services,id',
            'name' => 'nullable|in:quarter_1,quarter_2,quarter_3,quarter_4',
        ], [
            'id.required' => 'ID data SKM tidak valid.',
            'id.exists' => 'Data tahun SKM tidak ditemukan.',
            'name.in' => 'Pilihan triwulan tidak valid.',
        ]);

        DB::beginTransaction();
        try {
            $id = request('id');
            $name = request('name');
            $publicService = PublicService::findOrFail($id);

            if (!empty($name)) {
                // Hapus satu file triwulan saja
                $this->hapusFile($publicService->$name);
                $publicService->$name = null;
                $publicService->save();

                DB::commit();
                return response()->json([
                    'status' => 200,
                    'message' => 'Berkas triwulan berhasil dihapus.',
                ]);
            }

            // Hapus seluruh tahun beserta 4 file triwulan
            foreach (['quarter_1', 'quarter_2', 'quarter_3', 'quarter_4'] as $col) {
                $this->hapusFile($publicService->$col);
            }

            $tahun = $publicService->year;
            $publicService->delete();

            DB::commit();
            return response()->json([
                'status' => 200,
                'message' => 'Data tahun ' . $tahun . ' beserta seluruh berkasnya berhasil dihapus.',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return response()->json(['message' => 'Gagal menghapus data. Silakan coba lagi.'], 500);
        }
    }

    /**
     * Hapus file secara aman dari disk publicService (mencegah directory traversal).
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
}
