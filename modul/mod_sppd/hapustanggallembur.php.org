<?php
//print_r($_GET);
$tanggal=$_POST['tanggal'];
$noagenda=$_POST['noagenda'];
$tahun=$_POST['tahun'];
//$nip=$_GET['nip'];
//$tgl_berangkat=$_GET['tgl_berangkat'];
	//$sql_hapus=mysql_query("delete from tb_pengikut_sppd where nomor='$nomor'");
	$sql_hapus=mysqli_query($GLOBALS["___mysqli_ston"], "delete from tb_bantu_pengikut where noagenda='$noagenda' and tgl_berangkat='$tanggal' and tahun='$tahun'");
	$sql_hapus2=mysqli_query($GLOBALS["___mysqli_ston"], "delete from tb_bantu_tanggal where noagenda='$noagenda' and tanggal='$tanggal' and tahun='$tahun'");
	header("location:?modul=sppd&file=daftarlembur&tahun=$tahun");
?>	
