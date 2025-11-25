<?php
//print_r($_GET);
//$nomor=$_GET['nomor'];
$nogabungan=$_GET['nogabungan'];
$tahun=$_GET['tahun'];
$nip=$_GET['nip'];
	$sql_hapus=mysqli_query($GLOBALS["___mysqli_ston"], "delete from tb_pengikut_sppd where nogabungan='$nogabungan' and nip='$nip'");
	$sql_hapus2=mysqli_query($GLOBALS["___mysqli_ston"], "delete from tb_pengikut where nogabungan='$nogabungan' and nip='$nip'");
	header("location:?modul=sppd&file=pengikut&nogabungan=$nogabungan");
?>	
