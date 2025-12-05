<?php
include 'koneksi.php';
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=data_mahasiswa.xls");

$result = mysqli_query($conn, "SELECT * FROM TabelMahasiswa");
echo "<table border=1>
<tr><th>ID</th><th>Nama</th><th>NPM</th><th>Jurusan</th></tr>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['nama']}</td>
        <td>{$row['NPM']}</td>
        <td>{$row['jurusan']}</td>
    </tr>";
}
echo "</table>";
?>
