<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintCalculation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AduanController extends Controller
{
    private const MAKS_FILE_KB = 2048;
    private const DISK = 'complaint';
    private const PREFIX_PATH = '/assets/complaint/';

    /**
     * Tampilkan halaman kustomisasi aduan atau tangani simpan tahun SK baru.
     */
    public function index()
    {
        if (request()->isMethod('POST')) {
            return $this->store();
        }

        $data = Complaint::orderBy('year', 'DESC')->get();
        $dataCharts = ComplaintCalculation::orderBy('year', 'DESC')->get();

        return view('admin.customize.customize_aduan', compact('data', 'dataCharts'));
    }

    /**
     * Tambah tahun untuk SK Pengelola Aduan.
     */
    public function store(): JsonResponse|RedirectResponse
    {
        request()->validate([
            'year' => 'required|integer|digits:4|between:2000,2100|unique:complaints,year',
        ], [
            'year.required' => 'Tahun harus diisi.',
            'year.integer' => 'Tahun harus berupa 4 angka tahun.',
            'year.digits' => 'Tahun harus 4 digit angka.',
            'year.between' => 'Tahun harus antara 2000 sampai 2100.',
            'year.unique' => 'Data SK untuk tahun tersebut sudah ada.',
        ]);

        try {
            $year = (string) request('year');
            $created = Complaint::create([
                'year' => $year,
            ]);

            $pesan = 'Tahun ' . $year . ' berhasil ditambahkan ke SK Pengelola Aduan.';

            if (request()->expectsJson() || request()->ajax()) {
                return response()->json([
                    'status' => 200,
                    'message' => $pesan,
                    'data' => $created,
                ]);
            }

            return redirect()->route('customize.aduan')
                ->with('success', $pesan)
                ->with('tab', 'pengelola-aduan');
        } catch (\Throwable $e) {
            report($e);
            $pesan = 'Gagal menyimpan tahun. Silakan coba lagi.';
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json(['message' => $pesan], 500);
            }
            return back()->with('failed', $pesan)->with('tab', 'pengelola-aduan');
        }
    }

    /**
     * Unggah atau perbarui berkas lampiran SK Pengelola Aduan (PDF / Gambar).
     */
    public function changeAttachment(): JsonResponse|RedirectResponse
    {
        request()->validate([
            'id' => 'required|exists:complaints,id',
            'name' => 'required|in:1,2,3,4,quarter_1,quarter_2,quarter_3,quarter_4',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,webp|mimetypes:application/pdf,image/jpeg,image/png,image/webp|max:' . self::MAKS_FILE_KB,
        ], [
            'id.required' => 'ID data tidak valid.',
            'id.exists' => 'Data tahun tidak ditemukan.',
            'name.required' => 'Pilihan periode triwulan tidak valid.',
            'name.in' => 'Pilihan triwulan harus salah satu dari Triwulan I - IV.',
            'file.required' => 'Berkas lampiran wajib diunggah.',
            'file.file' => 'Berkas yang diunggah tidak valid.',
            'file.mimes' => 'Format berkas harus PDF, JPG, PNG, atau WEBP.',
            'file.mimetypes' => 'Format berkas harus PDF, JPG, PNG, atau WEBP.',
            'file.max' => 'Ukuran berkas maksimal 2 MB.',
        ]);

        DB::beginTransaction();
        try {
            $id = request('id');
            $rawName = (string) request('name');
            $col = str_starts_with($rawName, 'quarter_') ? $rawName : 'quarter_' . $rawName;

            $complaint = Complaint::findOrFail($id);

            $file = request()->file('file');
            $ext = match ($file->getMimeType()) {
                'application/pdf' => 'pdf',
                'image/png' => 'png',
                'image/webp' => 'webp',
                default => 'jpg',
            };
            $namaBaru = Str::uuid()->toString() . '.' . $ext;

            Storage::disk(self::DISK)->putFileAs('', $file, $namaBaru);

            // Bersihkan file lama jika ada
            $this->hapusFile($complaint->$col);

            $complaint->$col = self::PREFIX_PATH . $namaBaru;
            $complaint->save();

            DB::commit();

            $pesan = 'Berkas SK Pengelola Aduan berhasil disimpan.';

            if (request()->expectsJson() || request()->ajax()) {
                return response()->json([
                    'status' => 200,
                    'message' => $pesan,
                    'url' => $complaint->$col,
                ]);
            }

            return redirect()->route('customize.aduan')
                ->with('success', $pesan)
                ->with('tab', 'pengelola-aduan');
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            $pesan = 'Gagal menyimpan berkas. Silakan coba lagi.';
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json(['message' => $pesan], 500);
            }
            return back()->with('failed', $pesan)->with('tab', 'pengelola-aduan');
        }
    }

    /**
     * Hapus berkas lampiran triwulan SK Pengelola Aduan.
     */
    public function dropAttachment($id, $quarter): JsonResponse
    {
        $rawQuarter = (string) $quarter;
        $col = str_starts_with($rawQuarter, 'quarter_') ? $rawQuarter : 'quarter_' . $rawQuarter;

        if (!in_array($col, ['quarter_1', 'quarter_2', 'quarter_3', 'quarter_4'], true)) {
            return response()->json(['status' => 422, 'message' => 'Pilihan triwulan tidak valid.'], 422);
        }

        $complaint = Complaint::where('id', $id)->first();
        if (!$complaint) {
            return response()->json(['status' => 404, 'message' => 'Data tidak ditemukan.'], 404);
        }

        try {
            $this->hapusFile($complaint->$col);
            $complaint->$col = null;
            $complaint->save();

            return response()->json([
                'status' => 200,
                'message' => 'Berkas berhasil dihapus.',
                'data' => null,
            ]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['status' => 500, 'message' => 'Gagal menghapus berkas.'], 500);
        }
    }

    /**
     * Hapus baris tahun SK Pengelola Aduan beserta seluruh berkasnya.
     */
    public function dropYear($id): JsonResponse
    {
        $complaint = Complaint::where('id', $id)->first();
        if (!$complaint) {
            return response()->json(['status' => 404, 'message' => 'Data tidak ditemukan.'], 404);
        }

        try {
            foreach (['quarter_1', 'quarter_2', 'quarter_3', 'quarter_4'] as $col) {
                $this->hapusFile($complaint->$col);
            }

            $tahun = $complaint->year;
            $complaint->delete();

            return response()->json([
                'status' => 200,
                'message' => 'Data tahun ' . $tahun . ' beserta seluruh berkasnya berhasil dihapus.',
                'data' => null,
            ]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['status' => 500, 'message' => 'Gagal menghapus data tahun.'], 500);
        }
    }

    /**
     * Tambah tahun baru untuk Rekap / Grafik Aduan.
     */
    public function chart(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate([
            'year' => 'required|integer|digits:4|between:2000,2100|unique:complaint_calculations,year',
        ], [
            'year.required' => 'Tahun harus diisi.',
            'year.integer' => 'Tahun harus berupa 4 angka tahun.',
            'year.digits' => 'Tahun harus 4 digit angka.',
            'year.between' => 'Tahun harus antara 2000 sampai 2100.',
            'year.unique' => 'Data grafik untuk tahun tersebut sudah ada.',
        ]);

        try {
            $year = (string) $request->input('year');
            $created = ComplaintCalculation::create([
                'year' => $year,
                'total' => (int) $request->input('total', 0),
                'process' => (int) $request->input('process', 0),
                'finish' => (int) $request->input('finish', 0),
            ]);

            $pesan = 'Tahun ' . $year . ' berhasil ditambahkan ke Grafik Aduan.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 200,
                    'message' => $pesan,
                    'data' => $created,
                ]);
            }

            return redirect()->route('customize.aduan')
                ->with('success', $pesan)
                ->with('tab', 'grafik');
        } catch (\Throwable $e) {
            report($e);
            $pesan = 'Gagal menyimpan tahun grafik. Silakan coba lagi.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => $pesan], 500);
            }
            return back()->with('failed', $pesan)->with('tab', 'grafik');
        }
    }

    /**
     * Ubah satu kolom data statistik grafik (total, process, finish).
     */
    public function changeChart($id, $field): JsonResponse
    {
        if (!in_array($field, ['total', 'process', 'finish'], true)) {
            return response()->json(['status' => 422, 'message' => 'Kolom statistik tidak valid.'], 422);
        }

        request()->validate([
            'value' => 'required|integer|min:0|max:999999',
        ], [
            'value.required' => 'Nilai jumlah harus diisi.',
            'value.integer' => 'Nilai jumlah harus berupa angka.',
            'value.min' => 'Nilai jumlah tidak boleh bernilai negatif.',
            'value.max' => 'Nilai jumlah maksimal 999.999.',
        ]);

        try {
            $calc = ComplaintCalculation::where('id', $id)->first();
            if (!$calc) {
                return response()->json(['status' => 404, 'message' => 'Data tidak ditemukan.'], 404);
            }

            $calc->$field = (int) request('value');
            $calc->save();

            return response()->json([
                'status' => 200,
                'message' => 'Jumlah berhasil diperbarui.',
                'data' => $calc,
            ]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['status' => 500, 'message' => 'Gagal mengubah data statistik.'], 500);
        }
    }

    /**
     * Hapus data tahun Rekap / Grafik Aduan.
     */
    public function dropChart($id): JsonResponse
    {
        $calc = ComplaintCalculation::where('id', $id)->first();
        if (!$calc) {
            return response()->json(['status' => 404, 'message' => 'Data tidak ditemukan.'], 404);
        }

        try {
            $tahun = $calc->year;
            $calc->delete();

            return response()->json([
                'status' => 200,
                'message' => 'Data grafik tahun ' . $tahun . ' berhasil dihapus.',
                'data' => null,
            ]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['status' => 500, 'message' => 'Gagal menghapus data grafik.'], 500);
        }
    }

    /**
     * Hapus file secara aman dari disk complaint (mencegah directory traversal).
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
