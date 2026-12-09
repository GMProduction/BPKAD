@extends('admin.customize.base')

@section('judul', 'Kontak Profil BPKAD')

@section('css')
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .cp-seksi {
            background: #ffffff;
            border: 1px solid var(--adm-garis-2);
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 24px;
        }

        .cp-seksi__judul {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--adm-garis-2);
        }

        .cp-seksi__judul .material-symbols-outlined {
            font-size: 22px;
            color: var(--adm-aksen);
        }

        .cp-seksi__judul h3 {
            font-size: 15px;
            font-weight: 600;
            color: var(--adm-teks);
            margin: 0;
        }

        .cp-input-group {
            display: flex;
            gap: 8px;
        }

        .cp-input-group input {
            flex: 1;
        }

        .cp-form-aksi {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            padding-top: 16px;
            margin-top: 8px;
            border-top: 1px solid var(--adm-garis-2);
        }

        @media (max-width: 768px) {
            .cp-form-aksi {
                flex-direction: column-reverse;
                width: 100%;
            }

            .cp-form-aksi > * {
                width: 100%;
            }
        }
    </style>
@endsection

@section('content-customize')
    <div class="adm-halaman">
        @include('admin.informasi.partials.notifikasi')

        <x-admin.pengingat-halaman />

        <form action="{{ route('customize.contact.profile.patch') }}" method="POST" id="form-contact">
            @csrf

            <x-admin.panel judul="Kontak Profil BPKAD" ikon="contact_phone"
                deskripsi="Kelola alamat kantor, nomor telepon, email resmi, jam operasional, tautan Google Maps, serta akun media sosial resmi BPKAD Kota Surakarta.">
                <x-slot:aksi>
                    <x-admin.tombol varian="garis" ikon="open_in_new" href="{{ url('/#kontak') }}" target="_blank" rel="noopener">
                        Lihat di Footer Website
                    </x-admin.tombol>
                    <x-admin.tombol varian="utama" ikon="save" type="submit" id="btn-simpan-atas">
                        Simpan Perubahan
                    </x-admin.tombol>
                </x-slot:aksi>

                {{-- Seksi 1: Informasi Kontak Utama --}}
                <div class="cp-seksi">
                    <div class="cp-seksi__judul">
                        <span class="material-symbols-outlined" aria-hidden="true">call</span>
                        <h3>Informasi Kontak Utama</h3>
                    </div>

                    <div class="row g-3">
                        {{-- Email --}}
                        <div class="col-12 col-md-6">
                            <label for="email" class="form-label fw-semibold">
                                Email Resmi <span class="text-danger">*</span>
                            </label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $data?->email) }}"
                                   placeholder="bpkad@surakarta.go.id"
                                   maxlength="150"
                                   required>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Alamat surat elektronik resmi untuk korespondensi kedinasan.</div>
                        </div>

                        {{-- Telepon --}}
                        <div class="col-12 col-md-6">
                            <label for="phone" class="form-label fw-semibold">
                                Nomor Telepon / Fax <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="phone"
                                   name="phone"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone', $data?->phone) }}"
                                   placeholder="(0271) 642020"
                                   maxlength="50"
                                   required>
                            @error('phone')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Nomor telepon layanan operasional BPKAD.</div>
                        </div>

                        {{-- Alamat Kantor --}}
                        <div class="col-12">
                            <label for="address" class="form-label fw-semibold">
                                Alamat Kantor <span class="text-danger">*</span>
                            </label>
                            <textarea id="address"
                                      name="address"
                                      rows="3"
                                      class="form-control @error('address') is-invalid @enderror"
                                      placeholder="Jalan Jendral Sudirman No. 2 Komplek Balaikota Surakarta"
                                      maxlength="500"
                                      required>{{ old('address', $data?->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Alamat fisik kantor yang tampil pada footer seluruh halaman website.</div>
                        </div>

                        {{-- Jam Operasional --}}
                        <div class="col-12">
                            <label for="office_hours" class="form-label fw-semibold">
                                Jam Kerja / Jam Pelayanan <span class="text-danger">*</span>
                            </label>
                            <textarea id="office_hours"
                                      name="office_hours"
                                      rows="2"
                                      class="form-control @error('office_hours') is-invalid @enderror"
                                      placeholder="Senin - Kamis (07.30 - 16.30 WIB) Jumat (07.30 - 14.30 WIB)"
                                      maxlength="500"
                                      required>{{ old('office_hours', $data?->office_hours) }}</textarea>
                            @error('office_hours')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Jadwal hari dan jam operasional pelayanan kantor BPKAD.</div>
                        </div>
                    </div>
                </div>

                {{-- Seksi 2: Peta Lokasi Google Maps --}}
                <div class="cp-seksi">
                    <div class="cp-seksi__judul">
                        <span class="material-symbols-outlined" aria-hidden="true">map</span>
                        <h3>Peta Lokasi Kantor (Google Maps)</h3>
                    </div>

                    <div class="mb-2">
                        <label for="location" class="form-label fw-semibold">
                            Tautan Google Maps <span class="text-danger">*</span>
                        </label>
                        <div class="cp-input-group">
                            <input type="url"
                                   id="location"
                                   name="location"
                                   class="form-control @error('location') is-invalid @enderror"
                                   value="{{ old('location', $data?->location) }}"
                                   placeholder="https://www.google.com/maps/place/..."
                                   maxlength="1000"
                                   required>
                            <button type="button" class="adm-tombol adm-tombol--garis btn-uji-tautan text-nowrap"
                                    data-target="location">
                                <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span>
                                <span>Uji Peta</span>
                            </button>
                        </div>
                        @error('location')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            Tautan Google Maps lokasi kantor BPKAD Kota Surakarta. Digunakan pada tautan 'Lihat Peta' di footer website.
                        </div>
                    </div>
                </div>

                {{-- Seksi 3: Akun Media Sosial Resmi --}}
                <div class="cp-seksi">
                    <div class="cp-seksi__judul">
                        <span class="material-symbols-outlined" aria-hidden="true">share</span>
                        <h3>Akun Media Sosial Resmi BPKAD</h3>
                    </div>

                    <p class="text-muted small mb-3">
                        Tautan profil media sosial resmi BPKAD Kota Surakarta. Ikon media sosial pada footer website akan otomatis mengarah ke tautan di bawah ini.
                    </p>

                    <div class="row g-3">
                        {{-- Instagram --}}
                        <div class="col-12 col-md-6">
                            <label for="instagram" class="form-label fw-semibold">
                                Instagram
                            </label>
                            <div class="cp-input-group">
                                <input type="url"
                                       id="instagram"
                                       name="instagram"
                                       class="form-control @error('instagram') is-invalid @enderror"
                                       value="{{ old('instagram', $socialMedia['instagram'] ?? '') }}"
                                       placeholder="https://www.instagram.com/bpkad.surakarta/"
                                       maxlength="255">
                                <button type="button" class="adm-tombol adm-tombol--garis btn-uji-tautan" data-target="instagram" title="Uji Tautan Instagram">
                                    <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span>
                                </button>
                            </div>
                            @error('instagram')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Facebook --}}
                        <div class="col-12 col-md-6">
                            <label for="facebook" class="form-label fw-semibold">
                                Facebook
                            </label>
                            <div class="cp-input-group">
                                <input type="url"
                                       id="facebook"
                                       name="facebook"
                                       class="form-control @error('facebook') is-invalid @enderror"
                                       value="{{ old('facebook', $socialMedia['facebook'] ?? '') }}"
                                       placeholder="https://www.facebook.com/..."
                                       maxlength="255">
                                <button type="button" class="adm-tombol adm-tombol--garis btn-uji-tautan" data-target="facebook" title="Uji Tautan Facebook">
                                    <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span>
                                </button>
                            </div>
                            @error('facebook')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Twitter / X --}}
                        <div class="col-12 col-md-6">
                            <label for="twitter" class="form-label fw-semibold">
                                Twitter / X
                            </label>
                            <div class="cp-input-group">
                                <input type="url"
                                       id="twitter"
                                       name="twitter"
                                       class="form-control @error('twitter') is-invalid @enderror"
                                       value="{{ old('twitter', $socialMedia['twitter'] ?? '') }}"
                                       placeholder="https://twitter.com/BpkadSolo"
                                       maxlength="255">
                                <button type="button" class="adm-tombol adm-tombol--garis btn-uji-tautan" data-target="twitter" title="Uji Tautan Twitter">
                                    <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span>
                                </button>
                            </div>
                            @error('twitter')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- YouTube --}}
                        <div class="col-12 col-md-6">
                            <label for="youtube" class="form-label fw-semibold">
                                YouTube
                            </label>
                            <div class="cp-input-group">
                                <input type="url"
                                       id="youtube"
                                       name="youtube"
                                       class="form-control @error('youtube') is-invalid @enderror"
                                       value="{{ old('youtube', $socialMedia['youtube'] ?? '') }}"
                                       placeholder="https://www.youtube.com/channel/..."
                                       maxlength="255">
                                <button type="button" class="adm-tombol adm-tombol--garis btn-uji-tautan" data-target="youtube" title="Uji Tautan YouTube">
                                    <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span>
                                </button>
                            </div>
                            @error('youtube')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Tombol Aksi Bawah --}}
                <div class="cp-form-aksi">
                    <x-admin.tombol varian="garis" ikon="refresh" type="reset">
                        Batal Perubahan
                    </x-admin.tombol>
                    <x-admin.tombol varian="utama" ikon="save" type="submit" id="btn-simpan-bawah">
                        Simpan Perubahan Kontak
                    </x-admin.tombol>
                </div>
            </x-admin.panel>
        </form>
    </div>
@endsection

@section('morejs')
    <script>
        $(function() {
            // Uji Tautan di Tab Baru
            $('.btn-uji-tautan').on('click', function() {
                const targetId = $(this).data('target');
                const url = $(`#${targetId}`).val().trim();

                if (!url) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Tautan Kosong',
                        text: 'Silakan isi tautan terlebih dahulu sebelum menguji.'
                    });
                    return;
                }

                if (!/^https?:\/\//i.test(url)) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Tautan Tidak Valid',
                        text: 'URL harus diawali dengan http:// atau https://'
                    });
                    return;
                }

                window.open(url, '_blank', 'noopener,noreferrer');
            });

            // Loading state saat simpan
            $('#form-contact').on('submit', function() {
                $('#btn-simpan-atas, #btn-simpan-bawah').prop('disabled', true).html(`
                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                    Menyimpan...
                `);
            });
        });
    </script>
@endsection
