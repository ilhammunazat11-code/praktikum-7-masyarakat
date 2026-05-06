@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4>Edit Data Masyarakat</h4>
                <a href="{{ route('masyarakat.index') }}" class="btn btn-secondary btn-sm">
                    ← Kembali
                </a>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">

                    {{-- action ke route masyarakat.update dengan method PUT --}}
                    <form action="{{ route('masyarakat.update', $masyarakat->id) }}" method="POST">
                        @csrf
                        {{-- @method('PUT') memberi tahu Laravel ini adalah request UPDATE --}}
                        @method('PUT')

                        {{-- Nomor KK --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nomor KK</label>
                            {{-- old() dipakai dulu, jika tidak ada pakai data dari database --}}
                            <input type="text"
                                   name="nomor_kk"
                                   value="{{ old('nomor_kk', $masyarakat->nomor_kk) }}"
                                   class="form-control @error('nomor_kk') is-invalid @enderror"
                                   maxlength="16">
                            @error('nomor_kk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Nomor KTP --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nomor KTP</label>
                            <input type="text"
                                   name="nomor_ktp"
                                   value="{{ old('nomor_ktp', $masyarakat->nomor_ktp) }}"
                                   class="form-control @error('nomor_ktp') is-invalid @enderror"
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
                                   value="{{ old('nama', $masyarakat->nama) }}"
                                   class="form-control @error('nama') is-invalid @enderror">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Alamat --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat</label>
                            <textarea name="alamat"
                                      rows="3"
                                      class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $masyarakat->alamat) }}</textarea>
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
                                    {{ old('jenis_kelamin', $masyarakat->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>
                                <option value="Perempuan"
                                    {{ old('jenis_kelamin', $masyarakat->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>
                            @error('jenis_kelamin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-warning">
                            Perbarui Data
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection