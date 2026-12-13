<?php
include "koneksi.php";
include "header.php";
?>

<div class="container">

<div class="card">

<?php
include "koneksi.php";

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $jenis = $_POST['jenis'];
    $umur = $_POST['umur'];
    $pemilik = $_POST['pemilik'];

    mysqli_query($koneksi, "INSERT INTO hewan (nama_hewan, jenis_hewan, umur, pemilik)
    VALUES ('$nama','$jenis','$umur','$pemilik')");

    header("Location: lihat.php");
    exit;
}
?>
<form method="POST">
<label>Nama Hewan</label>
<input type="text" name="nama">

<label>Jenis Hewan</label>

<select name="jenis" required>
    <option value="">Pilih Hewan</option>
    <option value="Kucing">Kucing</option>
    <option value="Anjing">Anjing</option>
    <option value="Kelinci">Kelinci</option>
    <option value="Burung">Burung</option>
    <option value="Ikan">Ikan</option>
    <option value="Hamster">Hamster</option>
</select>

<label>Umur</label>
<input type="number" name="umur">

<label>Nama Pemilik</label>
<input type="text" name="pemilik">
<button type="submit" name="simpan">Simpan</button>
</form>
