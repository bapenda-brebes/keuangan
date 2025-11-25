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
			
			$SQL = mysqli_query($con, "SELECT * FROM tb_koderekening WHERE nourut='".$_POST['nourut']."'");
			$return = mysqli_fetch_array($SQL,MYSQLI_ASSOC);
			echo json_encode($return);
			break;
		
		//Tambah Data	
		case "new":
			$ceklokasi=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_koderekening WHERE kdbelanja='".$_POST['kdbelanja']."'"));
			if($ceklokasi==0){
			$SQL = mysqli_query($con, 
									"INSERT INTO tb_koderekening SET 
										nourut='', 
										kdbelanja='".$_POST['kdbelanja']."',
										belanja='".$_POST['belanja']."'
								");
			}else{
			/*echo "<script>alert(\"Data Sudah Ada\")</script>";*/
				//alert ('Nama SKPD Sudah Ada');
				$SQL = mysqli_query($con, "select * FROM tb_koderekening where kdbelanja='".$_POST['kdbelanja']."'");
			}
			if($SQL){
				echo json_encode("OK");
			}
			break;
			
		//Edit Data	
		case "edit":
			$SQL = mysqli_query($con, 
									"UPDATE tb_koderekening SET 
										kdbelanja='".$_POST['kdbelanja']."',
										belanja='".$_POST['belanja']."'
									WHERE nourut='".$_POST['nourut']."'
								");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
			
		//Hapus Data	
		case "delete":
			
			$SQL = mysqli_query($con, "DELETE FROM tb_koderekening WHERE nourut='".$_POST['nourut']."'");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
	} 
	
?>
