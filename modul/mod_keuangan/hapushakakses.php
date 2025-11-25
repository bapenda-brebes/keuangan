<?php
$aa=$_POST['nourut'];
$ab=$_POST['kode_user'];
	$sql_hapus=mysqli_query($GLOBALS["___mysqli_ston"], "delete from tb_hak_akses where nourut='$aa'");
	header("location:?modul=keuangan&file=lihathak_akses&kode_user=$ab");
?>	
