@extends('admin.template')
@section('title', 'Halaman User')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Data Users</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" id="btnAdd" type="button">Tambah Data</button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered w-100" id="tb_users">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah / Edit User -->
<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="userForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="userModalLabel">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="user_id">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password">
                        <small class="text-muted" id="passwordHelp">Minimal 8 karakter.</small>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone">
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <input type="text" class="form-control" id="address" name="address">
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <input type="text" class="form-control" id="role" name="role" placeholder="admin / user">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSave">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    const apiHeaders = {
        'Accept': 'application/json',
        'Authorization': 'Bearer ' + API_TOKEN
    };

    const userModalEl = document.getElementById('userModal');
    const userModal = new window.bootstrap.Modal(userModalEl);

    const table = $('#tb_users').DataTable({
        ajax: {
            url: '{{ route("users.index") }}',
            type: 'GET',
            dataSrc: 'data',
            headers: apiHeaders,
            error: function () {
                toastr.error('Gagal memuat data user. Coba login ulang.', 'Gagal');
            }
        },
        columns: [
            {
                data: null,
                render: function (data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            { data: 'name', render: $.fn.dataTable.render.text() },
            { data: 'email', render: $.fn.dataTable.render.text() },
            { data: 'phone', defaultContent: '-', render: $.fn.dataTable.render.text() },
            { data: 'address', defaultContent: '-', render: $.fn.dataTable.render.text() },
            { data: 'role', defaultContent: '-', render: $.fn.dataTable.render.text() },
            {
                data: null,
                orderable: false,
                render: function (data, type, row) {
                    return `
                        <button class="btn btn-warning btn-sm btn-edit" data-id="${row.id}">Edit</button>
                        <button class="btn btn-danger btn-sm btn-delete" data-id="${row.id}">Hapus</button>
                    `;
                }
            }
        ]
    });

    // Tambah user
    $('#btnAdd').on('click', function () {
        $('#userForm')[0].reset();
        $('#user_id').val('');
        $('#password').prop('required', true);
        $('#passwordHelp').text('Minimal 8 karakter.');
        $('#userModalLabel').text('Tambah User');
        userModal.show();
    });

    // Edit user - ambil data dari API lalu isi modal
    $('#tb_users').on('click', '.btn-edit', function () {
        const id = $(this).data('id');
        $.ajax({
            url: '{{ url("/api/users") }}/' + id,
            type: 'GET',
            headers: apiHeaders,
            success: function (res) {
                const user = res.data;
                $('#user_id').val(user.id);
                $('#name').val(user.name);
                $('#email').val(user.email);
                $('#password').val('').prop('required', false);
                $('#passwordHelp').text('Kosongkan jika tidak ingin mengganti password.');
                $('#phone').val(user.phone || '');
                $('#address').val(user.address || '');
                $('#role').val(user.role || '');
                $('#userModalLabel').text('Edit User');
                userModal.show();
            },
            error: function () {
                toastr.error('Gagal mengambil data user.', 'Gagal');
            }
        });
    });

    // Simpan (tambah / edit)
    $('#userForm').on('submit', function (e) {
        e.preventDefault();
        const id = $('#user_id').val();
        const isEdit = Boolean(id);

        $.ajax({
            url: isEdit ? '{{ url("/api/users") }}/' + id : '{{ route("users.store") }}',
            type: isEdit ? 'PUT' : 'POST',
            headers: apiHeaders,
            data: {
                name: $('#name').val(),
                email: $('#email').val(),
                password: $('#password').val(),
                phone: $('#phone').val(),
                address: $('#address').val(),
                role: $('#role').val()
            },
            success: function (res) {
                userModal.hide();
                toastr.success(res.message, 'Berhasil');
                table.ajax.reload(null, false);
            },
            error: function (xhr) {
                let pesan = 'Terjadi kesalahan.';
                if (xhr.responseJSON) {
                    if (xhr.responseJSON.errors) {
                        pesan = Object.values(xhr.responseJSON.errors).flat().join(' ');
                    } else if (xhr.responseJSON.message) {
                        pesan = xhr.responseJSON.message;
                    }
                }
                toastr.error(pesan, 'Gagal');
            }
        });
    });

    // Hapus user lewat API: DELETE /api/users/{id}
    $('#tb_users').on('click', '.btn-delete', function () {
        const id = $(this).data('id');
        if (!confirm('Apakah data user ini dihapus?')) {
            return;
        }

        $.ajax({
            url: '{{ url("/api/users") }}/' + id,
            type: 'DELETE',
            headers: apiHeaders,
            success: function (res) {
                toastr.success(res.message, 'Berhasil');
                table.ajax.reload(null, false);
            },
            error: function (xhr) {
                const pesan = xhr.responseJSON ? xhr.responseJSON.message : 'Terjadi kesalahan.';
                toastr.error(pesan, 'Gagal');
            }
        });
    });
});
</script>
@endpush
