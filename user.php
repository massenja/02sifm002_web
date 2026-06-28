<?php include 'partials/header.php'; ?>
<div class="main-content">
    <div class="container-fluid mt-5">
        <div class="row">
            <header class="py-2">
                <h1>Data User</h1>
                <div class="text=end">
                    <button id="btnTambah" class="btn btn-primary">Tambah User</button>
                </div>
            </header>
            <div class="col-lg-12">
                <table class="table table-bordered w-100" id="tabel_user">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="userModal" tabindex="-1" role="dialog" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="userForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="userModalLabel">Modal title</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="user_id" name="user_id">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" id="username" name="username">
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="btnSimpan">Save changes</button>
                    <button type="button" class="btn btn-success" id="btnUpdate">Update </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#tabel_user').DataTable();

        tampilData();

        function tampilData() {
            $.ajax({
                url: "user/read.php",
                method: 'GET',
                success: function(data) {
                    $('#tabel_user').DataTable().clear().destroy();
                    $('#tabel_user tbody').html(data);
                    $('#tabel_user').DataTable();
                }
            });
        }

        $('#btnTambah').click(function() {
            $('#userModalLabel').text('Tambah User');
            $('#userModal').modal('show');
            $('#userForm')[0].reset();
            $('#btnSimpan').show();
            $('#btnUpdate').hide();
        })

        $('#btnSimpan').click(function() {
            var formData = $('#userForm').serialize();
            $.ajax({
                url: "user/create.php",
                method: "POST",
                data: formData,
                success: function(data) {
                    $('#userModal').modal('hide');
                    tampilData();
                    toastr.success('Data berhasil disimpan');
                },
                error: function() {
                    toastr.error('Data gagal disimpan');
                }
            });
        });

        $('#btnUpdate').click(function() {
            var formData = $('#userForm').serialize();
            $.ajax({
                url: "user/update.php",
                method: "POST",
                data: formData,
                success: function(data) {
                    $('#userModal').modal('hide');
                    tampilData();
                    toastr.success('Data berhasil diupdate');
                },
                error: function() {
                    toastr.error('Data gagal diupdate');
                }
            });
        });

        //edit
        $(document).on('click', '.btnEdit', function() {
            var user_id = $(this).data('id');
            $.ajax({
                url: "user/get.php",
                method: "GET",
                data: {
                    user_id: user_id
                },
                success: function(data) {
                    var user = JSON.parse(data);
                    $('#user_id').val(user.user_id);
                    $('#username').val(user.username);
                    $('#password').val(user.password);
                    $('#userModalLabel').text('Edit User');
                    $('#userModal').modal('show');
                    $('#btnSimpan').hide();
                    $('#btnUpdate').show();
                }
            });
        });

        //delete
        $(document).on('click', '.btnHapus', function() {
            var user_id = $(this).data('id');
            if (confirm("Apakah Anda yakin ingin menghapus data ini?")) {
                $.ajax({
                    url: "user/delete.php",
                    method: "POST",
                    data: {
                        user_id: user_id
                    },
                    success: function(data) {
                        tampilData();
                        toastr.success('Data berhasil dihapus');
                    },
                    error: function() {
                        toastr.error('Data gagal dihapus');
                    }
                });
            }
        });

    });
</script>
<?php include 'partials/footer.php'; ?>