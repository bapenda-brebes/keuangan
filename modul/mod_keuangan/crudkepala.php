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
			
			$SQL = mysqli_query($con, "SELECT * FROM tb_tahun WHERE nourut='".$_POST['nourut']."'");
			$return = mysqli_fetch_array($SQL,MYSQLI_ASSOC);
			echo json_encode($return);
			break;
		
		//Tambah Data	
		case "new":
			//$ceklokasi=mysql_num_rows(mysql_query("SELECT * FROM tb_tahun WHERE tahun='".$_POST['tahun']."'"));
			//if($ceklokasi==0){
			$SQL = mysqli_query($con, 
									"INSERT INTO tb_tahun SET 
										nourut='', 
										tahun='".$_POST['tahun']."',
										namapa='".$_POST['namapa']."',
										nippa='".$_POST['nippa']."',
										namappk='".$_POST['namappk']."',
										nipppk='".$_POST['nipppk']."',
										namabendahara='".$_POST['namabendahara']."',
										nipbendahara='".$_POST['nipbendahara']."',
										posisi='".$_POST['posisi']."'
								");
			//}else{
			/*echo "<script>alert(\"Data Sudah Ada\")</script>";*/
				//alert ('Nama SKPD Sudah Ada');
				//$SQL = mysqli_query($con, "select * FROM tb_tahun where tahun='".$_POST['tahun']."'");
			//}
			if($SQL){
				echo json_encode("OK");
			}
			break;
			
		//Edit Data	
		case "edit":
			$SQL = mysqli_query($con, 
									"UPDATE tb_tahun SET 
										tahun='".$_POST['tahun']."',
										namapa='".$_POST['namapa']."',
										nippa='".$_POST['nippa']."',
										namappk='".$_POST['namappk']."',
										nipppk='".$_POST['nipppk']."',
										namabendahara='".$_POST['namabendahara']."',
										nipbendahara='".$_POST['nipbendahara']."',
										posisi='".$_POST['posisi']."'
									WHERE nourut='".$_POST['nourut']."'
								");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
			
		//Hapus Data	
		case "delete":
			
			$SQL = mysqli_query($con, "DELETE FROM tb_tahun WHERE nourut='".$_POST['nourut']."'");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
	} 
	
?>
