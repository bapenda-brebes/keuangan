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
			
			$SQL = mysqli_query($con, "SELECT * FROM tb_bku WHERE nourut='".$_POST['nourut']."'");
			$return = mysqli_fetch_array($SQL,MYSQLI_ASSOC);
			echo json_encode($return);
			break;
		
			//Tambah Data	
		case "new":
			$tgl1=substr($_POST['tglvalidasi'],0,2);
			$bln1=substr($_POST['tglvalidasi'],3,2);
			$thn1=substr($_POST['tglvalidasi'],6,4);
			$tglvalidasi = $thn1."-".$bln1."-".$tgl1;
			$terima=str_replace(".","",$_POST['terima']);
			$keluar=str_replace(".","",$_POST['keluar']);
			$saldo=$terima-$keluar;
			$SQL = mysqli_query($con, 
									"INSERT INTO tb_bku SET 
											nourut='',
											tahun='".$_POST['tahun']."',
											nomora2='".$_POST['nomora2']."',
											keperluan='".$_POST['keperluan']."',
											koderek='',
											terima='".$terima."',
											keluar='".$keluar."',
											saldo='".$saldo."',
											kodegabungana2='',
											tglvalidasi='".$tglvalidasi."',
											peruntukan='".$_POST['peruntukan']."'
								");
			if($SQL){
				echo json_encode("OK");
			}
			break;
		//edit
		case "edit":

			$tgl1=substr($_POST['tglvalidasi'],0,2);
			$bln1=substr($_POST['tglvalidasi'],3,2);
			$thn1=substr($_POST['tglvalidasi'],6,4);
			$tglvalidasi = $thn1."-".$bln1."-".$tgl1;
			$terima=str_replace(".","",$_POST['terima']);
			$keluar=str_replace(".","",$_POST['keluar']);
			$saldo=$terima-$keluar;
			$SQL = mysqli_query($con, 
									"UPDATE tb_bku SET 
											nomora2='".$_POST['nomora2']."',
											tglvalidasi='".$tglvalidasi."',
											keperluan='".$_POST['keperluan']."',
											terima='".$terima."',
											keluar='".$keluar."',
											saldo='".$saldo."',
											peruntukan='".$_POST['peruntukan']."'
									WHERE nourut='".$_POST['nourut']."'
								");
			$SQL = mysqli_query($con, 
									"UPDATE tb_bku_lama SET 
											nomora2='".$_POST['nomora2']."',
											tglvalidasi='".$tglvalidasi."',
											keperluan='".$_POST['keperluan']."',
											terima='".$terima."',
											keluar='".$keluar."',
											saldo='".$saldo."'
									WHERE nobku='".$_POST['nourut']."'
								");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
			
		//Hapus Data	
		case "delete":
			
			$SQL = mysqli_query($con, "DELETE FROM tb_bku WHERE nourut='".$_POST['nourut']."'");
			$SQL = mysqli_query($con, "DELETE FROM tb_bku_lama WHERE nobku='".$_POST['nourut']."'");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
	} 
	
?>
