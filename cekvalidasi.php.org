<?php
require_once 'koneksi.php';
require_once 'fungsi.php';
$kd_lokasi=$_POST['kd_lokasi'];//09-09-2016
$sql=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_lokasi where kd_lokasi='$kd_lokasi'");
	$cocok=mysqli_num_rows($sql);
	echo $cocok;
?>