<?php
require_once 'koneksi.php';
require_once 'fungsi.php';
include'datediff.php';

		$tahun=$_POST['tahun'];//09-09-2016
		$noagenda=$_POST['noagenda'];//09-09-2016
		$nip=$_POST['nip'];//09-09-2016
		$ab=$_POST['tgl_berangkat'];//09-09-2016

				$sql=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pengikut where tgl_berangkat='$ab' and nip='".$_POST['nip']."' and kode='Tutup'");
				$cocok=mysqli_num_rows($sql);
				echo $cocok;

				$sql2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_ceksppd where tgl_berangkat='$ab' and nip='".$_POST['nip']."' and kode='Tutup'");
				$cocok2=mysqli_num_rows($sql2);
				echo $cocok2;

				$sql2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_bantu_pengikut where tgl_berangkat='$ab' and nip='".$_POST['nip']."'");
					$cocok2=mysqli_num_rows($sql2);
					echo $cocok2;
?>