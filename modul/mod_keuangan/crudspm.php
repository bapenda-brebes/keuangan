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
			
			$SQL = mysqli_query($con, "SELECT * FROM tb_spm WHERE nourut='".$_POST['nourut']."'");
			$return = mysqli_fetch_array($SQL,MYSQLI_ASSOC);
			echo json_encode($return);
			break;
		
		//Tambah Data	
		case "new":
			$tgl1=substr($_POST['tglspm'],0,2);
			$bln1=substr($_POST['tglspm'],3,2);
			$thn1=substr($_POST['tglspm'],6,4);
			$tglspm = $thn1."-".$bln1."-".$tgl1;

 			$ttd=mysqli_fetch_array(mysqli_query($con,  "SELECT * FROM tb_tahun WHERE tahun='".$_POST['tahun']."' and posisi='Aktif'"));
			//if($ceklokasi==0){
			$SQL = mysqli_query($con, 
									"INSERT INTO tb_spm SET 
										nourut='', 
										tahun='".$_POST['tahun']."',
										peruntukan='".$_POST['peruntukan']."',
										kodegabungana2='".$_POST['kodegabungana2']."',
										kodedpa='".$_POST['kodedpa']."',
										nospm='".$_POST['nospm']."',
										tglspm='".$tglspm."',
										sumberdana='".$_POST['sumberdana']."',
										keperluan='".$_POST['keperluan']."',
										penerima='".$_POST['penerima']."',
										ttd='".$ttd['nourut']."'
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
			$tgl1=substr($_POST['tglspm'],0,2);
			$bln1=substr($_POST['tglspm'],3,2);
			$thn1=substr($_POST['tglspm'],6,4);
			$tglspm = $thn1."-".$bln1."-".$tgl1;

			$ttd=mysqli_fetch_array(mysqli_query($con,  "SELECT * FROM tb_tahun WHERE tahun='".$_POST['tahun']."' and posisi='Aktif'"));
			$SQL = mysqli_query($con, 
									"UPDATE tb_spm SET 
										peruntukan='".$_POST['peruntukan']."',
										kodegabungana2='".$_POST['kodegabungana2']."',
										kodedpa='".$_POST['kodedpa']."',
										nospm='".$_POST['nospm']."',
										tglspm='".$tglspm."',
										sumberdana='".$_POST['sumberdana']."',
										keperluan='".$_POST['keperluan']."',
										penerima='".$_POST['penerima']."',
										ttd='".$ttd['nourut']."'
									WHERE nourut='".$_POST['nourut']."'
								");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
			
		//Hapus Data	
		case "delete":
			
			$SQL = mysqli_query($con, "DELETE FROM tb_spm WHERE nourut='".$_POST['nourut']."'");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
	} 
	
?>
