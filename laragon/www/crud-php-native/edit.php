<?php
require_once'config/koneksi.php';

$id=$_GET['id'];

// Ambil data lama
$data= $conn->query("SELECT * FROM tb_absensi WHERE id='$id'")
             ->fetch_assoc();

if (isset($_POST['update'])) {
$nama=$_POST['nama_siswa'];
$ket=$_POST['keterangan'];
$tgl=$_POST['tanggal'];

$query="UPDATE tb_absensi SET
              nama_siswa='$nama',
              keterangan='$ket',
              tanggal='$tgl'
              WHERE id='$id'";

if ($conn->query($query)) {
header("Location: index.php");
    }else {
echo"Gagal update";
    }
}
?>

<h2>Edit Data</h2>

<formmethod="POST">
    Nama:<br>
<inputtype="text"name="nama_siswa"value="<?=$data['nama_siswa'];?>"><br><br>

    Keterangan:<br>
<selectname="keterangan">
<option<?=$data['keterangan']=='Hadir'?'selected':'';?>>Hadir</option>
<option<?=$data['keterangan']=='Izin'?'selected':'';?>>Izin</option>
<option<?=$data['keterangan']=='Sakit'?'selected':'';?>>Sakit</option>
</select><br><br>

    Tanggal:<br>
<inputtype="date"name="tanggal"value="<?=$data['tanggal'];?>"><br><br>

<buttonname="update">Update</button>
</form>