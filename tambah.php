<?php

include 'partials/header.php';

include 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jk = $_POST['jk'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $jurusan = $_POST['jurusan'];
    $alamat = $_POST['alamat'];

    $foto = $_FILES['file']['name'];
    $tmp = $_FILES['file']['tmp_name'];
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $fotoname = basename($foto);
    $target_file = $target_dir . $fotoname;

    if (move_uploaded_file($tmp, $target_file)){
        $query = "INSERT INTO tb_mahasiswa (nim, nama, jk, tgl_lahir, jurusan, alamat,gambar) VALUES ('$nim', '$nama',
        '$jk', '$tgl_lahir', '$jurusan', '$alamat', '$fotoname')";
        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Data berhasil disimpan'); window.location.href='mahasiswa.php';</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($koneksi) . "');</script>";
        } 
    } else {
        echo "<script>alert('Eror: Gagal mengunggah gambar');</script>";
    }
}
?>
<div class="main-content">
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-lg-12">
                <header class="py-2">
                    <h1>Tambah Data Mahasiswa</h1>
                </header>
                <form action="" method="post" id="myform" enctype="multipart/form-data">
                    <div class="row py-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nm">NIM</label>
                                <input type="text" name="nim" id="nim" class="form-control" require>
                            </div>
                            <div class="form-group">
                                <label for="nama">Nama</label>
                                <input type="text" name="nama" id="nama" class="form-control" require>
                            </div>
                            <div class="form-group">
                                <label for="jk">Jneis Kelamain</label><br>
                                <input type="radio" name="jk" id="jk" value="L"> Laki-laki
                                <input type="radio" name="jk" id="jk" value="P"> Perempuan
                            </div>
                            <div class="form-group">
                                <label for="tgl_lahir">Tanggal Lahir</label>
                                <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control" require>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jurusan">Jurursan</label>
                                <select name="jurusan" id="jurusan" class="foem-control" require>
                                    <option value="">Pilih Jurusan</option>
                                    <option value="Teknik Informatika">Teknik Informasi</option>
                                    <option value="Sistem Informasi">Sistem Informasi</option>
                                    <option value="Manajemen Informasi">Manajemen informasi</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <textarea name="alamat" id="alamat" class="form-control" rows="4" cols="20" require></textarea>
                            </div>
                            <div class="form-group">
                                <label for="file">Foto</label>
                                <input type="file" name="file" id="file" class="form-control" require>
                                <br>
                                <img id="preview" src="#" alt="Preview Gambar" style="display: none; max-width: 100px;">
                            </div>
                        </div>
                        <div class="col-md-12"></div>
                        <footer class="py-3">
                            <button type="submit" class="btn btn-primary">Simpan</button>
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