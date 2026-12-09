{{-- Notifikasi hasil simpan / validasi (semua pesan error ditampilkan, bukan hanya beberapa kolom) --}}
@php
    $notif = null;
    if (session()->has('success')) {
        $notif = ['icon' => 'success', 'title' => 'Berhasil', 'html' => e(session('success'))];
    }
    if (session()->has('failed')) {
        $notif = ['icon' => 'error', 'title' => 'Gagal', 'html' => e(session('failed'))];
    }
    if ($errors->any()) {
        $daftar = collect($errors->all())->unique()->map(fn($m) => '<li>' . e($m) . '</li>')->implode('');
        $notif = [
            'icon' => 'error',
            'title' => 'Data belum bisa disimpan',
            'html' => '<ul style="text-align:left;margin:0;padding-left:18px">' . $daftar . '</ul>',
        ];
    }
@endphp
@if ($notif)
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire(@json($notif));
        });
    </script>
@endif
