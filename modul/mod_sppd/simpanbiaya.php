<?php
//print_r($_POST);
//include'datediff.php';
$kodebagian=$_POST['kodebagian'];
$tahun=$_POST['tahun'];
$nogabungan=$_POST['nogabungan'];
$biaya=$_POST['biaya'];
	$cari=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_biaya where nogabungan='".$_POST['nogabungan']."'"));
	if($cari){
		$sql_simpan=mysqli_query($GLOBALS["___mysqli_ston"], "update tb_biaya set biaya='$biaya' where nogabungan='$nogabungan'")or die (mysqli_error($GLOBALS["___mysqli_ston"]));
		header("location:?modul=sppd&file=biaya&nogabungan=$nogabungan");
	}else{
		$sql_simpan=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_biaya values ('','$kodebagian','$nogabungan', '$biaya', '$tahun')");
		header("location:?modul=sppd&file=biaya&nogabungan=$nogabungan");
	}
?>
