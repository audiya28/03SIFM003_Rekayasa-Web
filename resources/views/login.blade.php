<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('toastr/toastr.min.css') }}">
     <style>
    body {
        background: linear-gradient(rgba(0, 0, 0, 0.45), rgba(0, 0, 0, 0.45)),
            url('{{ asset('images/unpam.jpg') }}') center / cover no-repeat fixed;
    }
    </style>
</head>

<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 85vh;">
        <div class="card shadow p-4" style="width: 400px;">
            <h2 class="text-center text-primary mb-4">Login Admin</h2>
            @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
            @endif
            <form action="{{ route('actionlogin') }}" method="post">
                @csrf
                <div class="form-group mb-3">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group mb-3">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
            </form>
            <a href="{{ url('/') }}" class="btn btn-link w-100 mt-2">&larr; Kembali ke Home</a>
        </div>
    </div>

    {{-- Toastr (butuh jQuery) --}}
    <script src="{{ asset('DataTables/DataTables/jquery-3.6.1.js') }}"></script>
    <script src="{{ asset('toastr/toastr.min.js') }}"></script>
    @include('partials.toastr')
</body>

</html>
