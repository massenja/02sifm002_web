<?php

require_once('vendor/autoload.php');
$pdf = new TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetTitle('Laporan Data Mahasiswa');
$pdf->SetHeaderData('', 0, 'Laporan Data Mahasiswa', 'Universitas Pamulang');
$pdf->SetMargins(15, 27, 15);
$pdf->AddPage();

include 'koneksi.php';
$query = "SELECT * FROM tb_mahasiswa";
$result = mysqli_query($koneksi, $query);

$html = '<h1 style="text-align: center;">Laporan Data Mahasiswa</h1>';
$html .= '<table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Tanggal Lahir</th>
                <th>Jurusan</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>';

$no = 1;
while ($row = mysqli_fetch_assoc($result)) {
    $html .= '<tr>
                <td>' . $no++ . '</td>
                <td><img  src="uploads/'.$row['gambar'].'"width="100"></td>
                <td>' . $row['nim'] . '</td>
                <td>' . $row['nama'] . '</td>
                <td>' . $row['jk'] . '</td>
                <td>' . $row['tgl_lahir'] . '</td>
                <td>' . $row['jurusan'] . '</td>
                <td>' . $row['alamat'] . '</td>
            </tr>';
}
$html .= '</tbody></table>';    
$pdf->writeHTML($html, false, true, false, '' );
$pdf->Output('laporan_mahasiswa.pdf', 'I'); //i untku previwe dan y buat unduh bg 
