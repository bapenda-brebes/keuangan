<?php
require_once'../../koneksi.php';
require_once'../../datediff.php';
		$ab=$_POST['tgl_berangkat'];//09-09-2016
			$tgl11=substr($ab,0,2);
			$bln11=substr($ab,3,2);
			$thn11=substr($ab,6,4);
			$tglberangkat = $thn11."-".$bln11."-".$tgl11;

$sql=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_ceksppd where tgl_berangkat='$tglberangkat' and nip='".$_POST['nip']."'");
	$cocok=mysqli_num_rows($sql);
	echo $cocok;
$sql2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pengikut where tgl_berangkat='$tglberangkat' and nip='".$_POST['nip']."'");
	$cocok2=mysqli_num_rows($sql2);
	echo $cocok2;
$sql3=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_bantu_pengikut where tgl_berangkat='$tglberangkat' and nip='".$_POST['nip']."'");
	$cocok3=mysqli_num_rows($sql3);
	echo $cocok3;
?>