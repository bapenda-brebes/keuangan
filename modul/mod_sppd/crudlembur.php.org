<?php
	//Connection Database
	$date=date("Y");
	require_once'../../koneksi.php';
	if (mysqli_connect_errno())
	{
		echo "Failed to connect to mysql: " . mysqli_connect_error();
	}
	
	switch ($_POST['type']) {
		
		//Tampilkan Data 
		case "get":
			
			$SQL = mysqli_query($con, "SELECT * FROM tb_bantu WHERE noagenda='".$_POST['noagenda']."'");
			$return = mysqli_fetch_array($SQL,MYSQLI_ASSOC);
			echo json_encode($return);
			break;
		
		//Tambah Data	
		case "new":
		//$querytablokb=$db->query("SELECT *FROM tb_lokasi WHERE kd_lokasi='$ae'");
		//$array_tablokb=$querytablokb->fetch_assoc();

		$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_bantu where tahun='$date'");
		$jumlah_record=mysqli_num_rows($hitung);
			$no=($jumlah_record)+1;
			if (strlen($no)==1) {
				$no="000".$no;
			}elseif (strlen($no)==2) {
				$no="00".$no;
			}elseif (strlen($no)==3) {
				$no="0".$no;
			}elseif (strlen($no)==4) {
				$no=$no;
			}
			$SQL = mysqli_query($con, 
									"INSERT INTO tb_bantu SET 
										noagenda='', 
										tahun='$date',
										lembur='".$_POST['lembur']."',
										no_agenda='$no'										
								");
			if($SQL){
				echo json_encode("OK");
			}
			break;
			
		//Edit Data	
		case "edit":
			$SQL = mysqli_query($con, 
									"UPDATE tb_bantu SET 
										lembur='".$_POST['lembur']."'
									WHERE noagenda='".$_POST['noagenda']."'
								");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
			
		//Hapus Data	
		case "delete":
			
			$SQL = mysqli_query($con, "DELETE FROM tb_bantu WHERE noagenda='".$_POST['noagenda']."'");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
	} 
	
?>
