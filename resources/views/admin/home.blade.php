@extends('admin.template')

@section('title', 'Halaman Home')

@section('content')

<div class="d-flex justify-content-end mb-3">
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
    </form>
</div>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body">
                <h5>Selamat datang di halaman admin</h5>
                <p>Ini halaman admin untuk kelola data project</p>
            </div>
        </div>
    </div>
</div>

@endsection
