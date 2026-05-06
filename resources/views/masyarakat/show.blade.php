@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4>Detail Data Masyarakat</h4>
                <a href="{{ route('masyarakat.index') }}" class="btn btn-secondary btn-sm">
                    ← Kembali
                </a>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <table class="table table-bordered mb-0">
                        <tr>
                            <th width="200">ID</th>
                            <td>{{ $masyarakat->id }}</td>
                        </tr>
                        <tr>
                            <th>Nomor KK</th>
                            <td>{{ $masyarakat->nomor_kk }}</td>
                        </tr>
                        <tr>
                            <th>Nomor KTP</th>
                            <td>{{ $masyarakat->nomor_ktp }}</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>{{ $masyarakat->nama }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $masyarakat->alamat }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>
                                <span class="badge {{ $masyarakat->jenis_kelamin == 'Laki-laki' ? 'bg-primary' : 'bg-danger' }}">
                                    {{ $masyarakat->jenis_kelamin }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Dibuat Pada</th>
                            <td>{{ $masyarakat->created_at->format('d M Y, H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Diperbarui Pada</th>
                            <td>{{ $masyarakat->updated_at->format('d M Y, H:i') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer d-flex gap-2">
                    <a href="{{ route('masyarakat.edit', $masyarakat->id) }}"
                       class="btn btn-warning btn-sm">Edit Data</a>

                    <form action="{{ route('masyarakat.destroy', $masyarakat->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus Data</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection