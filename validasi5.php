<?php
require_once 'koneksi.php';
require_once 'fungsi.php';
		$ab=$_POST['tgl_berangkat'];//09-09-2016
			$tgl11=substr($ab,0,2);
			$bln11=substr($ab,3,2);
			$thn11=substr($ab,6,4);
			$tglawal211 = $thn11."-".$bln11."-".$tgl11;
		$ac=$_POST['tgl_kembali'];//09-09-2016
			$tgl=substr($ac,0,2);
			$bln=substr($ac,3,2);
			$thn=substr($ac,6,4);
			$tglawal = $thn."-".$bln."-".$tgl;

$sql=mysql_query("select * from tb_ceksppd where tgl_berangkat='$tglawal211' and nip='".$_POST['nip']."'");
	$cocok=mysql_num_rows($sql);
	echo $cocok;
$sql2=mysql_query("select * from tb_pengikut where tgl_berangkat='$tglawal211' and nip='".$_POST['nip']."'");
	$cocok2=mysql_num_rows($sql2);
	echo $cocok2;
?>