<?php
//print_r($_POST);
include'datediff.php';
$nip=$_POST['tahun'];
$nama=$_POST['nama'];
$kd_gol=$_POST['gol'];
$jabatan=$_POST['pangkat'];
$eselon=$_POST['jabatan'];
	if($eselon=="II/a"){
		$tingkat="Tingkat B";
	}else{
		$tingkat="Tingkat C";
	}
$cek3=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_data where NIPBARU2='$nip'"));
	if($cek2){
		header("location:?modul=sppd&file=pns");
	}else{
		$cek=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_jabatan where jabatan='$jabatan'"));
			if($cek){
				$sql_simpan=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_data values ('$nama', '$nip', '$gol', '$cek[kd_jabatan]')") ;
			}else{
				$sql_simpan2=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_jabatan values ('', '$jabatan', '$eselon', '$tingkat')") ;
					$cek2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_jabatan where jabatan='$jabatan'"));
				$sql_simpan3=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_data values ('$nama', '$nip', '$gol', '$cek2[kd_jabatan]')") ;
			}
	}
		header("location:?modul=sppd&file=pns");
?>
