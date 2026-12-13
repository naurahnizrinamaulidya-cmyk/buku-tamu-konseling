<?php
include "koneksi.php";
include "header.php";
?>

<table>

<tr>
    <th>No</th>
    <th>Nama Hewan</th>
    <th>Jenis</th>
    <th>Umur</th>
    <th>Pemilik</th>
    <th>Hapus</th>
</tr>

<?php

$no=1;

$data=mysqli_query($koneksi,"SELECT * FROM hewan");

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['nama_hewan']; ?></td>

<td><?= $d['jenis_hewan']; ?></td>

<td><?= $d['umur']; ?></td>

<td><?= $d['pemilik']; ?></td>

<td>
        <a href="hapus.php?id=<?= $d['id']; ?>" class="hapus"
        onclick="return confirm('Yakin ingin menghapus data ini?')">
            Hapus
        </a>
    </td>
</tr>

<?php } ?>

</table>
<link rel="stylesheet" href="style.css">