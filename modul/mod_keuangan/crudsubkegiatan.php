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
			
			$SQL = mysqli_query($con, "SELECT * FROM tb_subkegiatan WHERE nourut='".$_POST['nourut']."'");
			$return = mysqli_fetch_array($SQL,MYSQLI_ASSOC);
			echo json_encode($return);
			break;
		
		//Tambah Data	
		case "new":		
			$kdkegiatan=$_POST['kdkegiatan'];
			$kdsubkegiatan=$_POST['kdsubkegiatan'];
			$gabungan=$kdkegiatan.'.'.$kdsubkegiatan;
			$SQL = mysqli_query($con, 
									"INSERT INTO tb_subkegiatan SET 
										nourut='',
										kdkegiatan='".$_POST['kdkegiatan']."', 
										kdsubkegiatan='".$_POST['kdsubkegiatan']."', 
										subkegiatan='".$_POST['subkegiatan']."'
								");
			if($SQL){
				echo json_encode("OK");
			}
			break;
			
		//Edit Data	
		case "edit":
			$SQL = mysqli_query($con, 
									"UPDATE tb_subkegiatan SET 
										kdkegiatan='".$_POST['kdkegiatan']."',
										kdsubkegiatan='".$_POST['kdsubkegiatan']."',
										subkegiatan='".$_POST['subkegiatan']."'
									WHERE nourut='".$_POST['nourut']."'
								");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
			
		//Hapus Data	
		case "delete":
			
			$SQL = mysqli_query($con, "DELETE FROM tb_subkegiatan WHERE nourut='".$_POST['nourut']."'");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
	} 
	
?>
