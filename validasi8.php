<?php
require_once 'koneksi.php';
require_once 'fungsi.php';
include'datediff.php';

		//$tahun=$_POST['tahun'];//09-09-2016
		//$no_agenda=$_POST['no_agenda'];//09-09-2016
		$nip=$_POST['nip'];//09-09-2016
		$ab=$_POST['tgl_berangkat'];//09-09-2016
			$tgl11=substr($ab,0,2);
			$bln11=substr($ab,3,2);
			$thn11=substr($ab,6,4);
			$tglawal2 = $thn11."-".$bln11."-".$tgl11;
			
		$ac=$_POST['tgl_kembali'];//09-09-2016
			$tgl=substr($ac,0,2);
			$bln=substr($ac,3,2);
			$thn=substr($ac,6,4);
			$tglawal = $thn."-".$bln."-".$tgl;

$sql=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_ceksppd where tgl_berangkat='$tglawal2' and nip='".$_POST['nip']."' and kode='Tutup'");
	$cocok=mysqli_num_rows($sql);
	echo $cocok;
$sql2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pengikut where tgl_berangkat='$tglawal2' and nip='".$_POST['nip']."' and kode='Tutup'");
	$cocok2=mysqli_num_rows($sql2);
	echo $cocok2;
$sql3=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_bantu_pengikut where tgl_berangkat='$tglawal2' and nip='".$_POST['nip']."'");
	$cocok3=mysqli_num_rows($sql3);
	echo $cocok3;
?>