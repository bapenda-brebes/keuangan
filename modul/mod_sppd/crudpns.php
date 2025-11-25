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
			
			$SQL = mysqli_query($con, "SELECT * FROM tb_data WHERE nourut='".$_POST['nourut']."'");
			$return = mysqli_fetch_array($SQL,MYSQLI_ASSOC);
			echo json_encode($return);
			break;
		
		//Tambah Data	
		case "new":
			$ceklokasi=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_data WHERE NIPBARU2='".$_POST['NIPBARU2']."' and kodebagian='".$_POST['kodebagian']."'"));
			if($ceklokasi==0){
			$SQL = mysqli_query($con, 
									"INSERT INTO tb_data SET 
										nourut='', 
										NIPBARU2='".$_POST['NIPBARU2']."',
										NAMA='".$_POST['NAMA']."',
										kd_gol='".$_POST['kd_gol']."',
										jabatan='".$_POST['jabatan']."',
										eselon='".$_POST['eselon']."',
										kodebagian='".$_POST['kodebagian']."',
										posisi='".$_POST['posisi']."'
								");
			}else{
			/*echo "<script>alert(\"Data Sudah Ada\")</script>";*/
				//alert ('Nama SKPD Sudah Ada');
				$SQL = mysqli_query($con, "select * FROM tb_data where NIPBARU2='".$_POST['NIPBARU2']."'");
			}
			if($SQL){
				echo json_encode("OK");
			}
			break;
			
		//Edit Data	
		case "edit":
			$SQL = mysqli_query($con, 
									"UPDATE tb_data SET 
										NIPBARU2='".$_POST['NIPBARU2']."',
										NAMA='".$_POST['NAMA']."',
										kd_gol='".$_POST['kd_gol']."',
										jabatan='".$_POST['jabatan']."',
										eselon='".$_POST['eselon']."',
										kodebagian='".$_POST['kodebagian']."',
										posisi='".$_POST['posisi']."'
									WHERE nourut='".$_POST['nourut']."'
								");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
			
		//Hapus Data	
		case "delete":
			
			$SQL = mysqli_query($con, "DELETE FROM tb_data WHERE nourut='".$_POST['nourut']."'");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
	} 
	
?>
