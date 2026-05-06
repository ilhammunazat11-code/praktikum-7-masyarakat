{{-- Layout utama menggunakan template Bootstrap dari Laravel UI --}}
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            {{-- Header halaman --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Data Masyarakat</h4>
                {{-- Tombol menuju form tambah data --}}
                <a href="{{ route('masyarakat.create') }}" class="btn btn-primary btn-sm">
                    + Tambah Data
                </a>
            </div>

            {{-- Pesan sukses setelah tambah / edit / hapus --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Tabel daftar masyarakat --}}
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Nomor KTP</th>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>Jenis Kelamin</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Loop setiap data masyarakat --}}
                            @forelse($masyarakats as $index => $item)
                            <tr>
                                {{-- Nomor urut yang benar meski paginasi --}}
                                <td>{{ $masyarakats->firstItem() + $index }}</td>
                                <td>{{ $item->nomor_ktp }}</td>
                                <td>{{ $item->nama }}</td>
                                {{-- Potong alamat agar tidak terlalu panjang --}}
                                <td>{{ Str::limit($item->alamat, 40) }}</td>
                                <td>
                                    <span class="badge {{ $item->jenis_kelamin == 'Laki-laki' ? 'bg-primary' : 'bg-danger' }}">
                                        {{ $item->jenis_kelamin }}
                                    </span>
                                </td>
                                <td>
                                    {{-- Tombol Detail --}}
                                    <a href="{{ route('masyarakat.show', $item->id) }}"
                                       class="btn btn-info btn-sm text-white">Detail</a>

                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('masyarakat.edit', $item->id) }}"
                                       class="btn btn-warning btn-sm">Edit</a>

                                    {{-- Tombol Hapus --}}
                                    {{-- Form dengan method DELETE karena HTML hanya support GET dan POST --}}
                                    <form action="{{ route('masyarakat.destroy', $item->id) }}"
                                          method="POST"
                                          style="display:inline;"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        {{-- _method DELETE memberi tahu Laravel ini adalah request DELETE --}}
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                                {{-- Tampil jika tidak ada data sama sekali --}}
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Belum ada data masyarakat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Navigasi halaman (pagination) --}}
                @if($masyarakats->hasPages())
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            Menampilkan {{ $masyarakats->firstItem() }}–{{ $masyarakats->lastItem() }}
                            dari {{ $masyarakats->total() }} data
                        </small>
                        {{ $masyarakats->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection