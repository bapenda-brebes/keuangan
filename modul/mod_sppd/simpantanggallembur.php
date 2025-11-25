<?php
//print_r($_POST);
//include'datediff.php';
$kodebagian=$_POST['kodebagian'];
$noagenda=$_POST['noagenda'];
$tahun=$_POST['tahun'];
$tanggal_lembur=$_POST['tanggallembur'];
$tgl=substr($tanggal_lembur,0,2);
$bln=substr($tanggal_lembur,3,2);
$thn=substr($tanggal_lembur,6,4);
$tglsk = $thn."-".$bln."-".$tgl;
		$sql_simpan2=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bantu_tanggal values ('$tahun', '$noagenda', '$tglsk','$kodebagian','$tahun$noagenda$kodebagian')") ;
		header("location:?modul=sppd&file=daftarlembur&tahun=$tahun");
?>
