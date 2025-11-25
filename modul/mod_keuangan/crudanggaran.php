<?php
	//Connection Database
	require_once'../../koneksi.php';
	require_once'../../fungsi.php';
	if (mysqli_connect_errno())
	{
		echo "Failed to connect to mysql: " . mysqli_connect_error();
	}
	
	switch ($_POST['type']) {
		
		//Tampilkan Data 
		case "get":
			
			$SQL = mysqli_query($con, "SELECT * FROM tb_dokumenpertahun WHERE nourut='".$_POST['nourut']."'");
			$return = mysqli_fetch_array($SQL,MYSQLI_ASSOC);
			echo json_encode($return);
			break;
		
		//Tambah Data	
		//Edit Data	
		case "edit":
		$tri1=str_replace(".","",$_POST['tri1']);
		$tri2=str_replace(".","",$_POST['tri2']);
		$tri3=str_replace(".","",$_POST['tri3']);
		$tri4=str_replace(".","",$_POST['tri4']);
			$SQL = mysqli_query($con, 
									"UPDATE tb_dokumenpertahun SET 
										belanja='".$_POST['belanja']."',
										tri1='".$tri1."',
										tri2='".$tri2."',
										tri3='".$tri3."',
										tri4='".$tri4."'
									WHERE nourut='".$_POST['nourut']."'
								");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
			
		//Hapus Data	
		case "delete":
			
			$SQL = mysqli_query($con, "DELETE FROM tb_dokumenpertahun WHERE nourut='".$_POST['nourut']."'");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
	} 
	
?>
