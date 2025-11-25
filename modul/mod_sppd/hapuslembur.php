<?php
//print_r($_GET);
$nomor=$_GET['nomor'];
	//$sql_hapus=mysql_query("delete from tb_pengikut_sppd where nomor='$nomor'");
	$cari=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_bantu_pengikut where nomor='$nomor'"));
		$nogabungan=$cari['nogabungan'];
	$sql_hapus2=mysqli_query($GLOBALS["___mysqli_ston"], "delete from tb_bantu_pengikut where nomor='$nomor'");
	header("location:?modul=sppd&file=pengikutlembur&nogabungan=$nogabungan&tanggal=$cari[tgl_berangkat]");
?>	
