<?php
include "layout/header.php";
?>

<h2>Form Data Mahasiswa</h2>

<form action="hasil.php" method="POST">

<label>Nama</label>
<input type="text" name="nama" required>

<label>NIM</label>
<input type="text" name="nim" required>

<label>Program Studi</label>
<input type="text" name="prodi" required>

<label>Semester</label>
<select name="semester" required>
    <option value="">Pilih Semester</option>
    <option value="1">Semester 1</option>
    <option value="2">Semester 2</option>
    <option value="3">Semester 3</option>
    <option value="4">Semester 4</option>
    <option value="5">Semester 5</option>
    <option value="6">Semester 6</option>
    <option value="7">Semester 7</option>
    <option value="8">Semester 8</option>
</select>

<label>Email</label>
<input type="email" name="email" required>

<button type="submit">
Kirim
</button>

</form>

<?php
include "layout/footer.php";
?>