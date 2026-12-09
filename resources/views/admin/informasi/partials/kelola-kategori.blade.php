{{--
    Modal "Kelola Kategori": ubah nama / hapus sub-kategori (nama dokumen).
    Pemakaian dari JS halaman:
        bukaKelolaKategori(daftarKategori, function (daftarBaru) { ...perbarui pilihan... });
    daftarKategori: [{id, name, details_count}]
--}}
<div class="modal fade" id="modalKelolaKategori" tabindex="-1" aria-labelledby="judulKelolaKategori" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="judulKelolaKategori">Kelola Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">
                    Ubah nama kategori atau hapus kategori yang tidak dipakai. Kategori yang masih memiliki dokumen
                    tidak bisa dihapus — hapus dokumennya terlebih dahulu.
                </p>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th>Nama kategori</th>
                                <th class="text-center" style="width:110px">Dokumen</th>
                                <th class="text-end" style="width:190px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="kelolaKategoriIsi"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    (function() {
        const URL_UBAH = @json(route('admin.information.category.rename', ['id' => '__ID__']));
        const URL_HAPUS = @json(route('admin.information.category.delete', ['id' => '__ID__']));
        let saatBerubah = function() {};

        function el(tag, attrs, teks) {
            const e = document.createElement(tag);
            Object.entries(attrs || {}).forEach(([k, v]) => e.setAttribute(k, v));
            if (teks != null) e.textContent = teks; // aman dari XSS
            return e;
        }

        async function kirim(url, data) {
            const body = new URLSearchParams(data);
            const r = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body
            });
            const json = await r.json().catch(() => ({}));
            if (!r.ok) throw new Error(json.message || 'Terjadi kesalahan.');
            return json;
        }

        function render(daftar) {
            const isi = document.getElementById('kelolaKategoriIsi');
            isi.innerHTML = '';
            if (!daftar.length) {
                const tr = el('tr');
                const td = el('td', {
                    colspan: 3,
                    class: 'text-center text-muted py-4'
                }, 'Belum ada kategori.');
                tr.appendChild(td);
                isi.appendChild(tr);
                return;
            }
            daftar.forEach(function(k) {
                const tr = el('tr');
                const tdNama = el('td');
                const input = el('input', {
                    type: 'text',
                    class: 'form-control form-control-sm',
                    'aria-label': 'Nama kategori',
                    maxlength: 255
                });
                input.value = k.name;
                tdNama.appendChild(input);

                const jumlah = Number(k.details_count || 0);
                const tdJml = el('td', {
                    class: 'text-center'
                }, jumlah ? jumlah + ' dokumen' : '—');

                const tdAksi = el('td', {
                    class: 'text-end text-nowrap'
                });
                const bSimpan = el('button', {
                    type: 'button',
                    class: 'btn btn-sm btn-outline-primary me-1'
                }, 'Simpan nama');
                const bHapus = el('button', {
                    type: 'button',
                    class: 'btn btn-sm btn-outline-danger'
                }, 'Hapus');
                if (jumlah) {
                    bHapus.disabled = true;
                    bHapus.title = 'Masih ada dokumen pada kategori ini';
                }

                bSimpan.addEventListener('click', async function() {
                    try {
                        const res = await kirim(URL_UBAH.replace('__ID__', k.id), {
                            information_category_name: input.value
                        });
                        saatBerubah(res.payload);
                        render(res.payload);
                        Swal.fire({
                            icon: 'success',
                            text: res.message,
                            timer: 1400,
                            showConfirmButton: false
                        });
                    } catch (e) {
                        Swal.fire({
                            icon: 'error',
                            text: e.message
                        });
                    }
                });
                bHapus.addEventListener('click', function() {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Hapus kategori?',
                        text: '"' + k.name + '" akan dihapus.',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, hapus',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#d33'
                    }).then(async function(r) {
                        if (!r.isConfirmed) return;
                        try {
                            const res = await kirim(URL_HAPUS.replace('__ID__', k.id), {});
                            saatBerubah(res.payload);
                            render(res.payload);
                        } catch (e) {
                            Swal.fire({
                                icon: 'error',
                                text: e.message
                            });
                        }
                    });
                });

                tdAksi.appendChild(bSimpan);
                tdAksi.appendChild(bHapus);
                tr.appendChild(tdNama);
                tr.appendChild(tdJml);
                tr.appendChild(tdAksi);
                document.getElementById('kelolaKategoriIsi').appendChild(tr);
            });
        }

        window.bukaKelolaKategori = function(daftar, callback) {
            saatBerubah = typeof callback === 'function' ? callback : function() {};
            render(daftar || []);
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalKelolaKategori')).show();
        };

        // Isi <select> kategori dengan aman (tanpa merangkai HTML dari data)
        window.isiPilihanKategori = function(select, daftar, terpilih) {
            if (!select) return;
            select.innerHTML = '';
            const kosong = el('option', {
                value: ''
            }, 'Pilih Nama Informasi');
            select.appendChild(kosong);
            (daftar || []).forEach(function(k) {
                const o = el('option', {
                    value: k.id
                }, k.name);
                if (String(k.id) === String(terpilih)) o.selected = true;
                select.appendChild(o);
            });
        };
    })();
</script>
