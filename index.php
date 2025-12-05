<?php
include 'koneksi.php';
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Data Mahasiswa</h2>

<p>Login sebagai: <?= $_SESSION['username'] ?> (<?= $_SESSION['role'] ?>) | 
<a href="logout.php">Logout</a></p>

<?php if ($_SESSION['role'] == 'admin'): ?>
    <a href="tambah.php" class="btn">Tambah Data</a>
    <a href="export_excel.php" class="btn">Export Excel</a>
    <a href="statistik.php" class="btn">Statistik Jurusan</a>
<?php endif; ?>

<form method="GET" style="margin-top:10px;">
    <input type="text" name="cari" placeholder="Cari nama atau NPM...">
    <select name="jurusan">
        <option value="">-- Semua Jurusan --</option>
        <option value="Teknik Informatika">Teknik Informatika</option>
        <option value="Sistem Informasi">Sistem Informasi</option>
        <option value="Ekonomi">Ekonomi</option>
        <option value="Sastra Indonesia">Sastra Indonesia</option>
    </select>
    <input type="submit" value="Cari">
</form>

<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NPM</th>
        <th>Jurusan</th>
        <th>Foto</th>
        <?php if ($_SESSION['role'] == 'admin'): ?>
        <th>Aksi</th>
        <?php endif; ?>
    </tr>
    <?php
    $limit = 5;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $start = ($page - 1) * $limit;

    $cari = isset($_GET['cari']) ? $_GET['cari'] : '';
    $jurusan = isset($_GET['jurusan']) ? $_GET['jurusan'] : '';

    $where = "1=1";
    if ($cari != '') {
        $where .= " AND (nama LIKE '%$cari%' OR NPM LIKE '%$cari%')";
    }
    if ($jurusan != '') {
        $where .= " AND jurusan='$jurusan'";
    }

    $result = mysqli_query($conn, "SELECT * FROM tabelmahasiswa WHERE $where LIMIT $start,$limit");
    $total  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tabelmahasiswa WHERE $where"));

    $no = $start + 1;
    while ($row = mysqli_fetch_assoc($result)) {
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['NPM'] ?></td>
        <td><?= $row['jurusan'] ?></td>
        <td>
            <?php if (!empty($row['foto']) && file_exists("uploads/" . $row['foto'])): ?>
                <img src="uploads/<?= htmlspecialchars($row['foto']) ?>" width="50">
            <?php else: ?>
                -
            <?php endif; ?>
        </td>
        <?php if ($_SESSION['role'] == 'admin'): ?>
        <td>
            <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
        </td>
        <?php endif; ?>
    </tr>
    <?php } ?>
</table>

<div class="pagination">
    <?php
    $pages = ceil($total / $limit);
    for ($i = 1; $i <= $pages; $i++) {
        $active = ($i == $page) ? "style='font-weight:bold;'" : "";
        echo "<a href='index.php?page=$i".($cari ? "&cari=$cari" : "").($jurusan ? "&jurusan=$jurusan" : "")."' $active>$i</a> ";
    }
    ?>
</div>

</body>
</html>
