<?php
//require_once 'koneksi.php';
//require_once 'fungsi.php';
		$ab=$_POST['tgl_berangkat'];//09-09-2016
			$tgl11=substr($ab,0,2);
			$bln11=substr($ab,3,2);
			$thn11=substr($ab,6,4);
			$tglawal211 = $thn11."-".$bln11."-".$tgl11;

$sql=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_sppd where tgl_berangkat='$tglawal211' and nip9='".$_POST['nip']."'");
$cocok=mysqli_num_rows($sql);
echo $cocok;
?>