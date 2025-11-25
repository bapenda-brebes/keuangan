<?php
//require_once 'koneksi.php';
//require_once 'fungsi.php';
include'datediff.php';
//print_r($_POST);

		$lembur=$_POST['lembur'];//09-09-2016
		$tahun=$_POST['tahun'];//09-09-2016
		$noagenda=$_POST['noagenda'];//09-09-2016
		$nip=$_POST['nip'];//09-09-2016
		$nama=$_POST['nama'];//09-09-2016
		$tglberangkat=$_POST['tgl_berangkat'];
		$kodebagian=$_POST['kodebagian'];
		$nogabungan=$_POST['nogabungan'];
		$cari=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_data where NIPBARU2='$nip'"));
		$cari2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_gol where kd_gol='$cari[kd_gol]'"));
		$cari3=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jabatan where kd_jabatan='$cari[kd_jabatan]'"));

		$hasil=dateDiff("$tglsk", "$tglsk1")."\n";
				$sql_simpan21=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bantu_pengikut values ('$noagenda','$nip','$tahun','$cari[NAMA]','$tglberangkat', '$lembur', '', '$cari2[gol]', '$cari2[pangkat]', '$cari[jabatan]', '$cari[eselon]', '$kodebagian','$nogabungan')");
			header("location:?modul=sppd&file=pengikutlembur&nogabungan=$nogabungan&tanggal=$tglberangkat");
?>