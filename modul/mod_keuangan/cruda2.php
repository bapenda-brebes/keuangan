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
			
			$SQL = mysqli_query($con, "SELECT * FROM tb_a2 WHERE nourut='".$_POST['nourut']."'");
			$return = mysqli_fetch_array($SQL,MYSQLI_ASSOC);
			echo json_encode($return);
			break;
		
		//Tambah Data	
			
		//Edit Data	
		case "edit":
			$tgl=substr($_POST['tgla2'],0,2);
			$bln=substr($_POST['tgla2'],3,2);
			$thn=substr($_POST['tgla2'],6,4);
			$tgla2 = $thn."-".$bln."-".$tgl;
			$SQL = mysqli_query($con, 
									"UPDATE tb_a2 SET 
										tgla2='".$tgla2."',
										peruntukan='".$_POST['peruntukan']."',
										keperluan='".$_POST['keperluan']."',
										penerima='".$_POST['penerima']."',
										alamat='".$_POST['alamat']."',
										pemeriksa='".$_POST['pemeriksa']."',
										pptk='".$_POST['pptk']."'
									WHERE nourut='".$_POST['nourut']."'
								");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
			
		//Hapus Data	
		case "delete":
			
			$SQL = mysqli_query($con, "DELETE FROM tb_a2 WHERE nourut='".$_POST['nourut']."'");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
	} 
	
?>
