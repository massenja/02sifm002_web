<?php

include 'partials/header.php';

include 'koneksi.php';
if (isset($_GET['id'])) {
    $nim = $_GET['id'];
    $query = "SELECT * FROM tb_mahasiswa WHERE nim='$nim'";
    $result = mysqli_query($koneksi, $query);
    $row = mysqli_fetch_assoc($result);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jk = $_POST['jk'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $jurusan = $_POST['jurusan'];
    $alamat = $_POST['alamat'];


    if (!empty($_FILES['foto']['name'])) {
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        move_uploaded_file($tmp, 'uploads/' . $foto);
        $query = "UPDATE tb_mahasiswa SET nama='$nama', jk='$jk', tgl_lahir='$tgl_lahir', jurusan='$jurusan', alamat='$alamat', gambar='$foto' WHERE nim='$nim'";
    } else {
        $query = "UPDATE tb_mahasiswa SET nama='$nama', jk='$jk', tgl_lahir='$tgl_lahir', jurusan='$jurusan', alamat='$alamat' WHERE nim='$nim'";
    }

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil diubah'); window.location.href='mahasiswa.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($koneksi) . "');</script>";
    }
}

?>
<div class="main-content">
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-lg-12">
                <header class="py-2">
                    <h1>Ubah Data Mahasiswa</h1>
                </header>
                <form action="" method="post" id="myform" enctype="multipart/form-data">
                    <div class="row py-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nm">NIM</label>
                                <input type="text" name="nim" id="nim" value="<?php echo $row['nim']; ?>" class="form-control" require>
                            </div>
                            <div class="form-group">
                                <label for="nama">Nama</label>
                                <input type="text" name="nama" id="nama" class="form-control" value="<?php echo $row['nama']; ?>" require>
                            </div>
                            <div class="form-group">
                                <label for="jk">Jneis Kelamain</label><br>
                                <input type="radio" name="jk" id="jk" value="L" <?php echo ($row['jk'] === 'L') ? 'checked' : ''; ?>> Laki-laki
                                <input type="radio" name="jk" id="jk" value="P" <?php echo ($row['jk'] === 'P') ? 'checked' : ''; ?>> Perempuan
                            </div>
                            <div class="form-group">
                                <label for="tgl_lahir">Tanggal Lahir</label>
                                <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control" value="<?php echo $row['tgl_lahir']; ?>" require>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jurusan">Jurursan</label>
                                <select name="jurusan" id="jurusan" class="foem-control" require>
                                    <option value="Teknik Informatika"
                                        <?php echo ($row['jurusan'] === 'Teknik Informatika') ? 'selected' : ''; ?>>
                                        Teknik Informatika</option>
                                    <option value="Sistem Informasi"
                                        <?php echo ($row['jurusan'] === 'Sistem Informasi') ? 'selected' : ''; ?>>Sistem
                                        Informasi</option>
                                    <option value="Manajemen Informatika"
                                        <?php echo ($row['jurusan'] === 'Manajemen Informatika') ? 'selected' : ''; ?>>
                                        Manajemen Informatika</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <textarea name="alamat" id="alamat" class="form-control" rows="4" cols="20"><?php echo $row['alamat']; ?></textarea>
                            </div>
                            <div class="form-group">
                                <label for="foto">Foto</label>
                                <input type="file" name="foto" id="foto" class="form-control" required>
                                <br>
                                <img id="preview" src="uploads/<?php echo $row['gambar']; ?>php" alt="Preview Gambar"
                                    style="display: none; max-width: 100px;">
                            </div>
                        </div>
                        <div class="col-md-12"></div>
                        <footer class="py-3">
                            <button type="submit" class="btn btn-primary">Ubah</button>
                            <a href="mahasiswa.php" class="btn btn-secondary">Kembali</a>
                        </footer>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    document.getElementById('file').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('preview');
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
</script>
<?php include 'partials/footer.php'; ?>