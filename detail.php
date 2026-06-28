<?php

include 'partials/main.php';
include 'koneksi.php';
$id = $_GET['id'];
$query = "SELECT * FROM tb_mahasiswa WHERE nim = '$id'";
$result = mysqli_query($koneksi, $query);
$row = mysqli_fetch_assoc($result);

?>
<div class="main-content py-5">
    <div class="container mt-5">
        <h2 class="text-center"> Detail Data Mahasiswa</h2>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card mb-4">
                    <img src="uploads/<?php echo $row['gambar']; ?>" class="card-img-top" alt="<?php echo $row['nama']; ?>" style="height: 350px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $row['nama']; ?></h5>
                        <p class="card-text">NIM: <?php echo $row['nim']; ?></p>
                        <p class="card-text">Jenis Kelamin: <?php echo $row['jk']; ?></p>
                        <p class="card-text">Jurusan: <?php echo $row['jurusan']; ?></p>
                        <p class="card-text">Tgl Lahir: <?php echo $row['tgl_lahir']; ?></p>
                        <p class="card-text">Alamat: <?php echo $row['alamat']; ?></p>
                        <a href="index.php" class="btn btn-primary w-100">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>
