<?php
//print_r($_POST);
//include'datediff.php';
$kodebagian=$_POST['kodebagian'];
$tahun=$_POST['tahun'];
$nogabungan=$_POST['nogabungan'];
$laporan=$_POST['laporan'];
	$cari=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_laporan where nogabungan='".$_POST['nogabungan']."'"));
	if($cari){
		$sql_simpan=mysqli_query($GLOBALS["___mysqli_ston"], "update tb_laporan set laporan='$laporan' where nogabungan='$nogabungan'")or die (mysqli_error($GLOBALS["___mysqli_ston"]));
		header("location:?modul=sppd&file=laporan&nogabungan=$nogabungan");
	}else{
		$sql_simpan=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_laporan values ('','$kodebagian','$nogabungan', '$laporan', '$tahun')");
		header("location:?modul=sppd&file=laporan&nogabungan=$nogabungan");
	}
?>
