{{--
    Partial notifikasi Toastr.
    Dipanggil di admin/template.blade.php dan login.blade.php (setelah jQuery & toastr.min.js dimuat).

    Cara memicu notifikasi dari controller:
        return redirect()->route('...')->with('success', 'Pesan sukses');
        return redirect()->route('...')->with('error', 'Pesan gagal');
        (juga tersedia: 'warning' dan 'info')
    Error validasi ($errors) otomatis ditampilkan juga.
--}}
<script>
    toastr.options = {
        closeButton: true,
        progressBar: true,
        newestOnTop: true,
        positionClass: 'toast-top-right',
        timeOut: 4000,
    };

    @if (session('success'))
        toastr.success(@json(session('success')), 'Berhasil');
    @endif

    @if (session('error'))
        toastr.error(@json(session('error')), 'Gagal');
    @endif

    @if (session('warning'))
        toastr.warning(@json(session('warning')), 'Peringatan');
    @endif

    @if (session('info'))
        toastr.info(@json(session('info')), 'Info');
    @endif

    @if ($errors->any())
        @foreach ($errors->all() as $pesan)
            toastr.error(@json($pesan), 'Validasi gagal');
        @endforeach
    @endif
</script>