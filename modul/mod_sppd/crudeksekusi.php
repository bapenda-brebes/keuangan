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
			
			$SQL = mysqli_query($con, "SELECT * FROM pimpinan WHERE noceksppd='".$_POST['noceksppd']."'");
			$return = mysqli_fetch_array($SQL,MYSQLI_ASSOC);
			echo json_encode($return);
			break;
		
		//Tambah Data	
		case "new":
			$ceklokasi=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_lokasi WHERE lokasi='".$_POST['lokasi']."'"));
			if($ceklokasi==0){
			$SQL = mysqli_query($con, 
									"INSERT INTO tb_lokasi SET 
										nourut='', 
										lokasi='".$_POST['lokasi']."'
								");
			}else{
			/*echo "<script>alert(\"Data Sudah Ada\")</script>";*/
				//alert ('Nama SKPD Sudah Ada');
				$SQL = mysqli_query($con, "select * FROM tb_lokasi where lokasi='".$_POST['lokasi']."'");
			}
			if($SQL){
				echo json_encode("OK");
			}
			break;
			
		//Edit Data	
		case "edit":
			$SQL = mysqli_query($con, 
									"UPDATE pimpinan SET 
										kode='".$_POST['kode']."'
									WHERE noceksppd='".$_POST['noceksppd']."'
								");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
			
		//Hapus Data	
		case "delete":
			
			$SQL = mysqli_query($con, "DELETE FROM tb_lokasi WHERE nourut='".$_POST['nourut']."'");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
	} 
	
?>
