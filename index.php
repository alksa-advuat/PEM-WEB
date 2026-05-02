<?php
include 'koneksi.php';

if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $npm  = mysqli_real_escape_string($conn, $_POST['npm']);
    mysqli_query($conn, "INSERT INTO mahasiswa (nama, npm) VALUES ('$nama', '$npm')");
    header("Location: index.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id=$id");
    header("Location: index.php");
    exit;
}

if (isset($_POST['update'])) {
    $id   = (int) $_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $npm  = mysqli_real_escape_string($conn, $_POST['npm']);
    mysqli_query($conn, "UPDATE mahasiswa SET nama='$nama', npm='$npm' WHERE id=$id");
    header("Location: index.php");
    exit;
}

$edit_id   = isset($_GET['edit']) ? (int) $_GET['edit'] : null;
$edit_data = null;

if ($edit_id) {
    $result    = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$edit_id");
    $edit_data = mysqli_fetch_assoc($result);
}

$data = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head><title>CRUD Mahasiswa</title></head>
<body>
<h2>Data Mahasiswa</h2>

<form method="POST">
    Nama: <input type="text" name="nama" required>
    NPM:  <input type="text" name="npm"  required>
    <button type="submit" name="tambah">Tambah</button>
</form>
<br>

<table border="1" cellpadding="5">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NPM</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
    <tr>
        <?php if ($edit_data && $edit_data['id'] == $row['id']): ?>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <td><?= $no++ ?></td>
            <td><input type="text" name="nama" value="<?= htmlspecialchars($edit_data['nama']) ?>" required></td>
            <td><input type="text" name="npm"  value="<?= htmlspecialchars($edit_data['npm'])  ?>" required></td>
            <td>
                <button type="submit" name="update">UPDATE</button>
                <a href="index.php">Batal</a>
            </td>
        </form>
        <?php else: ?>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['npm'])  ?></td>
        <td>
            <a href="?edit=<?= $row['id'] ?>">Edit</a> |
            <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
        </td>
        <?php endif; ?>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>