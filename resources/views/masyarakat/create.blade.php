@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4>Tambah Data Masyarakat</h4>
                <a href="{{ route('masyarakat.index') }}" class="btn btn-secondary btn-sm">
                    ← Kembali
                </a>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">

                    {{-- action mengarah ke route masyarakat.store (POST /masyarakat) --}}
                    <form action="{{ route('masyarakat.store') }}" method="POST">
                        {{-- @csrf wajib ada di setiap form POST untuk keamanan --}}
                        @csrf

                        {{-- Nomor KK --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nomor KK</label>
                            {{-- old('nomor_kk') → kembalikan nilai lama jika validasi gagal --}}
                            <input type="text"
                                   name="nomor_kk"
                                   value="{{ old('nomor_kk') }}"
                                   class="form-control @error('nomor_kk') is-invalid @enderror"
                                   placeholder="16 digit nomor KK"
                                   maxlength="16">
                            {{-- Tampilkan pesan error validasi jika ada --}}
                            @error('nomor_kk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Nomor KTP --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nomor KTP</label>
                            <input type="text"
                                   name="nomor_ktp"
                                   value="{{ old('nomor_ktp') }}"
                                   class="form-control @error('nomor_ktp') is-invalid @enderror"
                                   placeholder="16 digit NIK"
                                   maxlength="16">
                            @error('nomor_ktp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Nama --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text"
                                   name="nama"
                                   value="{{ old('nama') }}"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   placeholder="Nama lengkap">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Alamat --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat</label>
                            <textarea name="alamat"
                                      rows="3"
                                      class="form-control @error('alamat') is-invalid @enderror"
                                      placeholder="Alamat lengkap">{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Jenis Kelamin --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jenis Kelamin</label>
                            <select name="jenis_kelamin"
                                    class="form-select @error('jenis_kelamin') is-invalid @enderror">
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki"
                                    {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>
                                <option value="Perempuan"
                                    {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>
                            @error('jenis_kelamin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Simpan Data
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection