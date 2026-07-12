<?php
include "layout/header.php";

$nama = $_POST['nama'];
$nim = $_POST['nim'];
$prodi = $_POST['prodi'];
$semester = $_POST['semester'];
$email = $_POST['email'];

if($semester <= 2){
    $pesan = "Anda masih mahasiswa tingkat awal.";
}
else{
    $pesan = "Anda sudah memasuki tingkat lanjut.";
}
?>

<h2>Hasil Data Mahasiswa</h2>

<table>

<tr>
<td>Nama</td>
<td><?= $nama ?></td>
</tr>

<tr>
<td>NIM</td>
<td><?= $nim ?></td>
</tr>

<tr>
<td>Program Studi</td>
<td><?= $prodi ?></td>
</tr>

<tr>
<td>Semester</td>
<td><?= $semester ?></td>
</tr>

<tr>
<td>Email</td>
<td><?= $email ?></td>
</tr>

<tr>
<td>Status</td>
<td><?= $pesan ?></td>
</tr>

</table>

<br>

<a href="form.php" class="button">
Kembali
</a>

<?php
include "layout/footer.php";
?>