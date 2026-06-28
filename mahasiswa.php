<?php include 'partials/header.php'; ?>
<div class="main-content">
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-lg-12">
                <header class="py-2">
                    <h1>Data Mahasiswa</h1>
                    <div class="text=end">
                        <a href="tambah.php" class="btn btn-primary">Tambah Mahasiswa</a>
                        <a href="report.php" class="btn btn-danger" target="_blank" >Cetak Laporan</a>
                    </div>
                </header>
                <table class="table table-bordered w-100" id="tabel_mhs">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nim</th>
                            <th>Nama</th>
                            <th>Jenis kelamnin</th>
                            <th>Tanggal Lahir</th>
                            <th>Jurusan</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include 'koneksi.php';
                        $query = "SELECT * FROM tb_mahasiswa";
                        $result = mysqli_query($koneksi, $query);
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td><img src='uploads/" . $row['gambar'] . "' alt='" . $row['nama'] . "' style='width: 
                        100px; height: auto;'></td>";
                            echo "<td>" . $row['nim'] . "</td>";
                            echo "<td>" . $row['nama'] . "</td>";
                            echo "<td>" . $row['jk'] . "</td>";
                            echo "<td>" . $row['tgl_lahir'] . "</td>";
                            echo "<td>" . $row['jurusan'] . "</td>";
                            echo "<td>" . $row['alamat'] . "</td>";
                            echo "<td>";
                            echo "<a href='edit.php?id=" . $row['nim'] . "' class='btn btn-sm btn-warning'>Edit</a> ";
                            echo "<a href='hapus.php?id=" . $row['nim'] . "' class='btn btn-sm btn-danger' 
                        onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\")'>Hapus</a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('#tabel_mhs').DataTable();
    });
</script>

<?php include 'partials/footer.php'; ?>