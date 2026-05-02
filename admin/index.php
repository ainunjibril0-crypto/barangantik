<?php
include '../config/koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM produk");
?>

<h1>Data Produk</h1>
<a href="tambah.php">Tambah Produk</a>

<table border="1">
<tr>
    <th>Nama</th>
    <th>Harga</th>
    <th>Aksi</th>
</tr>

<?php while($row=mysqli_fetch_assoc($data)){ ?>
<tr>
<td><?= $row['nama_barang'] ?></td>
<td><?= $row['harga'] ?></td>
<td>
<a href="edit.php?id=<?= $row['id'] ?>">Edit</a>
<a href="hapus.php?id=<?= $row['id'] ?>">Hapus</a>
</td>
</tr>
<?php } ?>
</table>