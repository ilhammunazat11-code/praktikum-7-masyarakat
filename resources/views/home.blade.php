@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Card Dashboard --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header">Dashboard</div>
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    You are logged in!
                </div>
            </div>

            {{-- Card Menu Navigasi --}}
            <div class="card shadow-sm">
                <div class="card-header fw-semibold">Menu</div>
                <div class="card-body d-flex gap-2">
                    <a href="{{ route('masyarakat.index') }}" class="btn btn-primary">
                        📋 Data Masyarakat
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection