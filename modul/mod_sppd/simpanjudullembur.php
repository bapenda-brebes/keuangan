<?php
//print_r($_POST);
//include'datediff.php';
$lembur=$_POST['lembur'];
$tahun=$_POST['tahun'];
$kodebagian=$_POST['kodebagian'];
/*$hitung=mysql_query("select * from tb_bantu where tahun='$tahun'");
$jumlah_record=mysql_num_rows($hitung);
	$no=($jumlah_record)+1;
	if (strlen($no)==1) {
		$no="000".$no;
	}elseif (strlen($no)==2) {
		$no="00".$no;
	}elseif (strlen($no)==3) {
		$no="0".$no;
	}elseif (strlen($no)==4) {
		$no=$no;
	}*/
		$sql_simpan2=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bantu values ('','$tahun', '$lembur','$kodebagian')") ;
		header("location:?modul=sppd&file=daftarlembur&tahun=$tahun");
?>
