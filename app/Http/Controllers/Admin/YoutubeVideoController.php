<?php

namespace App\Http\Controllers\Admin;

use App\Helper\CustomController;
use App\Models\YoutubeVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class YoutubeVideoController extends CustomController
{
    public function index()
    {
        $totalVideos = YoutubeVideo::count();
        return view('admin.customize.customize_youtube_video', compact('totalVideos'));
    }

    public function datatable()
    {
        $data = YoutubeVideo::query()->orderBy('id', 'desc');

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('thumbnail_preview', function ($row) {
                $videoId = $this->ekstrakYoutubeId($row->url);
                if ($videoId) {
                    $thumb = "https://img.youtube.com/vi/{$videoId}/mqdefault.jpg";
                    return '<div class="yt-thumb-box">'
                        . '<img src="' . e($thumb) . '" alt="Thumbnail Video" loading="lazy" />'
                        . '<span class="yt-play-icon material-symbols-outlined" aria-hidden="true">play_circle</span>'
                        . '</div>';
                }
                return '<div class="yt-thumb-box yt-thumb-box--kosong"><span class="material-symbols-outlined">smart_display</span></div>';
            })
            ->addColumn('video_info', function ($row) {
                $videoId = $this->ekstrakYoutubeId($row->url);
                $watchUrl = $videoId ? "https://www.youtube.com/watch?v={$videoId}" : $row->url;

                $html = '<div class="d-flex flex-column gap-1">';
                if ($videoId) {
                    $html .= '<div class="d-flex align-items-center gap-2">'
                        . '<span class="adm-lencana adm-lencana--merah font-monospace">ID: ' . e($videoId) . '</span>'
                        . '</div>';
                }
                $html .= '<a href="' . e($watchUrl) . '" target="_blank" rel="noopener" class="adm-tabel__sub text-decoration-none d-inline-flex align-items-center gap-1 text-primary">'
                    . '<span class="material-symbols-outlined" style="font-size:14px;">open_in_new</span> ' . e($row->url)
                    . '</a>';
                $html .= '</div>';

                return $html;
            })
            ->addColumn('action', function ($row) {
                $videoId = $this->ekstrakYoutubeId($row->url);
                $watchUrl = $videoId ? "https://www.youtube.com/watch?v={$videoId}" : $row->url;
                $editUrl = route('customize.youtube.form', ['q' => $row->id]);
                $destroyUrl = route('customize.youtube.destroy', $row->id);

                return '<div class="d-flex align-items-center gap-1 justify-content-end">'
                    . '<a href="' . e($watchUrl) . '" target="_blank" rel="noopener" class="adm-tombol adm-tombol--hantu adm-tombol--kecil adm-tombol--ikon" title="Tonton di YouTube" aria-label="Tonton di YouTube">'
                    . '<span class="material-symbols-outlined" aria-hidden="true">open_in_new</span>'
                    . '</a>'
                    . '<a href="' . $editUrl . '" class="adm-tombol adm-tombol--hantu adm-tombol--kecil adm-tombol--ikon" title="Ubah Video" aria-label="Ubah Video">'
                    . '<span class="material-symbols-outlined" aria-hidden="true">edit</span>'
                    . '</a>'
                    . '<button type="button" class="adm-tombol adm-tombol--hantu-bahaya adm-tombol--kecil adm-tombol--ikon btn-hapus-video" data-id="' . $row->id . '" data-url="' . $destroyUrl . '" title="Hapus Video" aria-label="Hapus Video">'
                    . '<span class="material-symbols-outlined" aria-hidden="true">delete</span>'
                    . '</button>'
                    . '</div>';
            })
            ->rawColumns(['thumbnail_preview', 'video_info', 'action'])
            ->make(true);
    }

    public function getYoutubeVideo()
    {
        return response()->json(YoutubeVideo::all());
    }

    public function form(Request $request)
    {
        $id = $request->query('q') ?? $request->query('id');
        $data = $id ? YoutubeVideo::find($id) : null;

        if ($request->isMethod('post')) {
            return $this->patch_data($request, $data);
        }

        return view('admin.customize.customize_youtube_video_form', compact('data'));
    }

    public function patch_data(Request $request, ?YoutubeVideo $data)
    {
        $inputField = $request->has('url') ? 'url' : 'iframe';

        $v = Validator::make($request->all(), [
            $inputField => 'required|string|max:1000',
        ], [
            $inputField . '.required' => 'Tautan atau kode embed video YouTube wajib diisi.',
            $inputField . '.max'      => 'Tautan video maksimal 1.000 karakter.',
        ]);

        if ($v->fails()) {
            return back()->withErrors($v)->withInput();
        }

        $rawInput = (string) $request->input($inputField);
        $videoId = $this->ekstrakYoutubeId($rawInput);

        if (!$videoId) {
            return back()->withErrors([
                $inputField => 'Format tautan atau kode embed YouTube tidak valid. Gunakan format URL YouTube (contoh: https://www.youtube.com/watch?v=... atau https://youtu.be/...).'
            ])->withInput();
        }

        try {
            $embedUrl = 'https://www.youtube.com/embed/' . $videoId;
            $isNew = !$data;

            if ($isNew) {
                $data = new YoutubeVideo();
            }

            $data->url = $embedUrl;
            $data->save();

            $aksi = $isNew ? 'ditambahkan' : 'diperbarui';
            return redirect()->route('customize.youtube')
                ->with('success', "Video YouTube berhasil {$aksi}.");
        } catch (\Throwable $e) {
            report($e);
            return back()->with('failed', 'Gagal menyimpan video YouTube. Silakan coba lagi.')->withInput();
        }
    }

    public function destroy(YoutubeVideo $youtube)
    {
        try {
            $youtube->delete();
            return response()->json([
                'status' => 200,
                'message' => 'Video YouTube berhasil dihapus.',
            ]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'status' => 500,
                'message' => 'Terjadi kesalahan server saat menghapus video.',
            ], 500);
        }
    }

    /**
     * Mengekstrak 11 karakter ID video YouTube dari berbagai format tautan atau tag iframe.
     */
    public function ekstrakYoutubeId(string $input): ?string
    {
        $input = trim($input);
        if ($input === '') return null;

        // Jika berbentuk iframe, ekstrak nilai atribut src
        if (preg_match('/<iframe[^>]*\s+src=["\']([^"\']+)["\']/i', $input, $srcMatch)) {
            $input = $srcMatch[1];
        }

        // Tangani format youtube.com/watch?v=, youtu.be/, youtube.com/embed/, shorts/, live/
        $pattern = '/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?(?:.*&)?v=|shorts\/|live\/))([a-zA-Z0-9_-]{11})/i';
        if (preg_match($pattern, $input, $matches)) {
            return $matches[1];
        }

        return null;
    }
}
