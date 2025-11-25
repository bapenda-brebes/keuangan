<?php
	//Connection Database
	require_once'../../koneksi.php';
	if (mysqli_connect_errno())
	{
		echo "Failed to connect to mysql: " . mysqli_connect_error();
	}
	
	switch ($_POST['type']) {
		
		//Tampilkan Data 
		case "get":
			
			$SQL = mysqli_query($con, "SELECT * FROM tb_nopol WHERE kd_nopol='".$_POST['kd_nopol']."'");
			$return = mysqli_fetch_array($SQL,MYSQLI_ASSOC);
			echo json_encode($return);
			break;
		
		//Tambah Data	
		case "new":
			$ceklokasi=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_nopol WHERE kendaraan='".$_POST['kendaraan']."'"));
			if($ceklokasi==0){
			$SQL = mysqli_query($con, 
									"INSERT INTO tb_nopol SET 
										kd_nopol='', 
										kendaraan='".$_POST['kendaraan']."',
										aktif='".$_POST['aktif']."'
								");
			}else{
			/*echo "<script>alert(\"Data Sudah Ada\")</script>";*/
				//alert ('Nama SKPD Sudah Ada');
				$SQL = mysqli_query($con, "select * FROM tb_nopol where kendaraan='".$_POST['kendaraan']."'");
			}
			if($SQL){
				echo json_encode("OK");
			}
			break;
			
		//Edit Data	
		case "edit":
			$SQL = mysqli_query($con, 
									"UPDATE tb_nopol SET 
										kendaraan='".$_POST['kendaraan']."',
										aktif='".$_POST['aktif']."'
									WHERE kd_nopol='".$_POST['kd_nopol']."'
								");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
			
		//Hapus Data	
		case "delete":
			
			$SQL = mysqli_query($con, "DELETE FROM tb_nopol WHERE kd_nopol='".$_POST['kd_nopol']."'");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
	} 
	
?>
