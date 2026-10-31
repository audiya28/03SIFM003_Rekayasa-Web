@extends('admin.template')

@section('title', 'Data Project')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5>Data Project</h5>

            <a href="{{ route('admin.projects.create') }}"
               class="btn btn-primary">
                Tambah Data
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped w-100"
                   id="tb_project">

                <thead>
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
                    @forelse ($projects as $index => $project)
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
                                <a href="{{ route('admin.projects.edit', $project->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('admin.projects.destroy', $project->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Apakah data ini akan dihapus?')"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data project.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#tb_project').DataTable();
    });
</script>
@endpush
