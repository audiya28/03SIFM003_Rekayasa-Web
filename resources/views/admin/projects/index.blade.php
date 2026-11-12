@extends('admin.template')
@section('title', 'halaman home')
@section('content')

<div class="card border-0 shadow-sm p-4 bg-white rounded">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Project</h4>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.projects.pdf') }}"
                class="btn btn-danger" target="_blank"> Export PDF
            </a>
            <a href="{{ route('admin.projects.create') }}"
                class="btn btn-primary">
                Tambah Data
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="table-responsive">

        <table id="myTable"
            class="table table-striped table-bordered align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Teknologi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @foreach($projects as $index => $project)

                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>
                        @if ($project->image)
                                    <img src="{{ asset('images/' . $project->image) }}"
                                         class="img-thumbnail"
                                         style="width: 80px; height: 50px; object-fit: cover;">
                                @else
                        -
                        @endif
                    </td>

                    <td>{{ $project->title }}</td>

                    <td>{{ $project->description }}</td>

                    <td>{{ $project->teknologi }}</td>

                    <td>{{ $project->status }}</td>

                    <td>
                        <div class="d-flex gap-1">

                            <a href="{{ route('admin.projects.edit', $project->id) }}"
                                class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('admin.projects.destroy', $project->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus project ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="btn btn-danger btn-sm">
                                    Hapus
                                </button>

                            </form>

                        </div>
                    </td>
                </tr>

                @endforeach

            </tbody>

        </table>

    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new DataTable('#myTable', {
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            searching: true,
            ordering: true,
            paging: true,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Data tidak ditemukan",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            }
        });
    });
</script>
@endpush