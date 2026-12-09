<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class FaqController extends Controller
{
    /**
     * Endpoint DataTables server-side untuk daftar FAQ.
     */
    public function dataTable(): JsonResponse
    {
        $query = Faq::query()->select(['id', 'question', 'answer', 'created_at'])->orderBy('id', 'desc');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('aksi', function ($row) {
                return '<div class="d-inline-flex gap-1">' .
                    '<button type="button" class="adm-tombol adm-tombol--hantu adm-tombol--kecil adm-tombol--ikon btn-edit-faq" ' .
                    'data-id="' . $row->id . '" data-question="' . htmlspecialchars($row->question, ENT_QUOTES, 'UTF-8') . '" ' .
                    'data-answer="' . htmlspecialchars($row->answer, ENT_QUOTES, 'UTF-8') . '" title="Ubah FAQ">' .
                    '<span class="material-symbols-outlined">edit</span>' .
                    '</button>' .
                    '<button type="button" class="adm-tombol adm-tombol--hantu-bahaya adm-tombol--kecil adm-tombol--ikon btn-drop-faq" ' .
                    'data-id="' . $row->id . '" data-question="' . htmlspecialchars(mb_strimwidth($row->question, 0, 50, '...'), ENT_QUOTES, 'UTF-8') . '" title="Hapus FAQ">' .
                    '<span class="material-symbols-outlined">delete</span>' .
                    '</button>' .
                    '</div>';
            })
            ->rawColumns(['aksi'])
            ->escapeColumns(['question', 'answer'])
            ->make(true);
    }

    /**
     * Tampilkan halaman kelola FAQ.
     */
    public function index(Request $request): View|JsonResponse|RedirectResponse
    {
        if ($request->isMethod('post')) {
            return $this->postData($request);
        }

        return view('admin.customize.customize_faq');
    }

    /**
     * Simpan data FAQ (tambah baru atau ubah).
     */
    public function postData(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate([
            'id' => 'nullable|integer|exists:faqs,id',
            'question' => 'required|string|max:500',
            'answer' => 'required|string|max:5000',
        ], [
            'id.exists' => 'Data FAQ yang dipilih tidak ditemukan.',
            'question.required' => 'Pertanyaan FAQ wajib diisi.',
            'question.string' => 'Pertanyaan FAQ harus berupa teks.',
            'question.max' => 'Pertanyaan FAQ maksimal 500 karakter.',
            'answer.required' => 'Jawaban FAQ wajib diisi.',
            'answer.string' => 'Jawaban FAQ harus berupa teks.',
            'answer.max' => 'Jawaban FAQ maksimal 5.000 karakter.',
        ]);

        try {
            $id = $request->input('id');
            $question = trim(strip_tags((string) $request->input('question')));
            $answer = trim(strip_tags((string) $request->input('answer')));

            if ($id) {
                $faq = Faq::findOrFail($id);
                $faq->update([
                    'question' => $question,
                    'answer' => $answer,
                ]);
                $pesan = 'Data FAQ berhasil diperbarui.';
            } else {
                Faq::create([
                    'question' => $question,
                    'answer' => $answer,
                ]);
                $pesan = 'Data FAQ baru berhasil ditambahkan.';
            }

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 200,
                    'message' => $pesan,
                ]);
            }

            return redirect()->route('customize.faq')->with('success', $pesan);
        } catch (\Throwable $e) {
            report($e);
            $pesan = 'Gagal menyimpan data FAQ. Silakan coba lagi.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => $pesan], 500);
            }

            return back()->with('failed', $pesan)->withInput();
        }
    }

    /**
     * Hapus data FAQ secara aman.
     */
    public function destroy(Faq $faq): JsonResponse|RedirectResponse
    {
        try {
            $faq->delete();
            $pesan = 'Data FAQ berhasil dihapus.';

            if (request()->expectsJson() || request()->ajax()) {
                return response()->json([
                    'status' => 200,
                    'message' => $pesan,
                ]);
            }

            return redirect()->route('customize.faq')->with('success', $pesan);
        } catch (\Throwable $e) {
            report($e);
            $pesan = 'Gagal menghapus data FAQ. Silakan coba lagi.';

            if (request()->expectsJson() || request()->ajax()) {
                return response()->json(['message' => $pesan], 500);
            }

            return back()->with('failed', $pesan);
        }
    }
}
