<?php

include 'partials/main.php';
include 'koneksi.php';
$query = "SELECT * FROM tb_mahasiswa";
$result = mysqli_query($koneksi, $query);

?>
<div class="main-content py-5">
    <div class="container mt-5">
        <h2>Data Mahasiswa</h2>
        <div class="row">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="col-md-4">
                    <div class="card mb-4">
                        <img src="uploads/<?php echo $row['gambar']; ?>" class="card-img-top" alt="<?php echo $row['nama']; ?>" style="height: 200px; object-fit:cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $row['nama']; ?></h5>
                            <p class="card-text">NIM: <?php echo $row['nim']; ?></p>
                            <p class="card-text">Jurusan: <?php echo $row['jurusan']; ?></p>
                            <a href="detail.php?id=<?php echo $row['nim']; ?>" class="btn btn-primary w-100">Detail</a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
<?php include 'partials/footer.php'; ?>
