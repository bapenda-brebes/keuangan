<?php
	//Connection Database
	require_once'../../koneksi.php';
	if (mysqli_connect_errno())
	{
		echo "Failed to connect to mysql: " . mysqli_connect_error();
	}
	
		$sqlcari = mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"],  "select * from tb_hak_akses where kode_user='".$_GET['kode_user']."' and kodebagian='".$_GET['nilai']."' and tahun='".$_GET['tahun']."'")); 
	if($sqlcari){
		$SQL = mysqli_query($con, "DELETE FROM tb_hak_akses where kode_user='".$_GET['kode_user']."' and kodebagian='".$_GET['nilai']."'");
	}else{
		$SQL = mysqli_query($GLOBALS["___mysqli_ston"], "INSERT INTO tb_hak_akses (nourut, kode_user, kodebagian, tahun) values('', '".$_GET['kode_user']."', '".$_GET['nilai']."', '".$_GET['tahun']."')");
			//echo 'sss';
	}

