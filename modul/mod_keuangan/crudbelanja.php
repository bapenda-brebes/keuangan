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
			
			$SQL = mysqli_query($con, "SELECT * FROM tb_belanja WHERE nourut='".$_POST['nourut']."'");
			$return = mysqli_fetch_array($SQL,MYSQLI_ASSOC);
			echo json_encode($return);
			break;
		
		//Tambah Data	
		case "new":		
			$kdkegiatan=$_POST['kdkegiatan'];
			$kdsubkegiatan=$_POST['kdsubkegiatan'];
			$kdbelanja=$_POST['kdbelanja'];
			$gabungan=$kdsubkegiatan.'.'.$kdbelanja;
			$belanja = mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_koderekening WHERE kdbelanja='".$_POST['kdbelanja']."'"));
			$SQL = mysqli_query($con, 
									"INSERT INTO tb_belanja SET 
										nourut='',
										kdkegiatan='".$kdkegiatan."', 
										kdsubkegiatan='".$kdsubkegiatan."', 
										kdbelanja='".$_POST['kdbelanja']."', 
										belanja='".$belanja['belanja']."',
										kdgabungan='".$gabungan."'
								");
			if($SQL){
				echo json_encode("OK");
			}
			break;
			
		//Edit Data	
		case "edit":
			$kdkegiatan=$_POST['kdkegiatan'];
			$kdsubkegiatan=$_POST['kdsubkegiatan'];
			$kdbelanja=$_POST['kdbelanja'];
			$gabungan=$kdsubkegiatan.'.'.$kdbelanja;
			$belanja = mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_koderekening WHERE kdbelanja='".$_POST['kdbelanja']."'"));
			$SQL = mysqli_query($con, 
									"UPDATE tb_belanja SET 
										kdkegiatan='".$kdkegiatan."',
										kdsubkegiatan='".$kdsubkegiatan."',
										kdbelanja='".$_POST['kdbelanja']."', 
										belanja='".$belanja['belanja']."',
										kdgabungan='".$gabungan."'
									WHERE nourut='".$_POST['nourut']."'
								");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
			
		//Hapus Data	
		case "delete":
			
			$SQL = mysqli_query($con, "DELETE FROM tb_belanja WHERE nourut='".$_POST['nourut']."'");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
	} 
	
?>
