<?php
include 'koneksi.php';
$result = mysqli_query($conn, "SELECT jurusan, COUNT(*) as jumlah FROM TabelMahasiswa GROUP BY jurusan");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Statistik Jurusan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Statistik Mahasiswa per Jurusan</h2>
<table>
<tr><th>Jurusan</th><th>Jumlah</th></tr>
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['jurusan'] ?></td>
    <td><?= $row['jumlah'] ?></td>
</tr>
<?php } ?>
</table>
</body>
</html>
