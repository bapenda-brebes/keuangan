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
			
			$SQL = mysqli_query($con, "SELECT * FROM tb_rinciana2 WHERE nourut='".$_POST['nourut']."'");
			$return = mysqli_fetch_array($SQL,MYSQLI_ASSOC);
			echo json_encode($return);
			break;
		
		//Tambah Data	
			
		//Edit Data	
		case "edit":

		$sqlcari = mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"],  "SELECT * FROM linkmaster2 WHERE kdkegiatan='".$_POST['kdkegiatan']."' and kdsubkegiatan='".$_POST['kdsubkegiatan']."' and kdbelanja='".$_POST['kdbelanja']."' and kode_user='".$_POST['kode_user']."' and tahun='".$_POST['tahun']."'"));
			$carikodegabungana2=$_POST['kdsubkegiatan'].'.'.$_POST['kdbelanja'];
			$carijmlharga=$sqlcari['tri1']+$sqlcari['tri2']+$sqlcari['tri3']+$sqlcari['tri4'];
				if($_POST['jmlharga']<=$carijmlharga){
					$SQL = mysqli_query($con, 
											"UPDATE tb_rinciana2 SET 
												kdkegiatan='".$_POST['kdkegiatan']."',
												kdsubkegiatan='".$_POST['kdsubkegiatan']."',
												kdbelanja='".$_POST['kdbelanja']."',
												kdgabungan='".$_POST['kdsubkegiatan'].'.'.$_POST['kdbelanja']."',
												volume='".$_POST['volume']."',
												satuan='".$_POST['satuan']."',
												harga='".$_POST['harga']."',
												jmlharga='".$_POST['jmlharga']."',
												ppn='".$_POST['ppn']."',
												pph='".$_POST['pph']."',
												jenispph='".$_POST['jenispph']."',
												daerah='".$_POST['daerah']."',
												lainnya='".$_POST['lainnya']."',
												pembayaran='".$_POST['pembayaran']."',
												kodegabungana2='".$_POST['kodegabungana2']."'
											WHERE nourut='".$_POST['nourut']."'
										");
				$jenisbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_a2 where kodegabungana2='".$_POST['kodegabungana2']."'"));
					$jenisbelanja2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_jenisbelanja where nourut='".$jenisbelanja['jenisbelanja']."'"));
					$nomora2=$jenisbelanja['nomora2'].'/'.$jenisbelanja2['keterangan'].'/'.$jenisbelanja['kodebagian'].'/'.$jenisbelanja['tahun'];

					$hapus = mysqli_query($con, "DELETE FROM tb_bku WHERE kdgabungan='".$carikodegabungana2."' and kodegabungana2='".$_POST['kodegabungana2']."'");

						$sql_simpan2=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bku values ('', '".$jenisbelanja['tgla2']."', '".$nomora2."', '".$jenisbelanja['keperluan']."', '".$_POST['kdbelanja']."', '', '".$_POST['jmlharga']."', '".$carikodegabungana2."', '".$_POST['kodegabungana2']."', '', 'Draft')") ;

					if($_POST['pph']>0){
						$carikdgabungan=$_POST['kdsubkegiatan'].'.'.$_POST['kdbelanja'];
					$namapph=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_rinciana2 where kdgabungan='".$carikdgabungan."' and kodegabungana2='".$_POST['kodegabungana2']."'"));
					$namajenispph=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_pph where nourut='".$namapph['jenispph']."'"));
						$sql_simpan2=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bku values ('', '".$jenisbelanja['tgla2']."', '".$nomora2."', '".$namajenispph['jenispph']."', '".$_POST['kdbelanja']."', '".$_POST['pph']."', '', '".$carikodegabungana2."', '".$_POST['kodegabungana2']."', '', 'Draft')") ;
					}
				}else{
					$SQL = mysqli_query($con, "select * FROM tb_rinciana2 where nourut='".$_POST['nourut']."'");				
				}

				if($SQL){
					echo json_encode("OK");
				}			
				break;
		//Hapus Data	
		case "delete":
			
			$carikodegabungana2=$_POST['kdsubkegiatan'].'.'.$_POST['kdbelanja'];
			$hapus2 = mysqli_query($con, "DELETE FROM tb_bku WHERE kdgabungan='".$carikodegabungana2."' and kodegabungana2='".$_POST['kodegabungana2']."'");
			$SQL = mysqli_query($con, "DELETE FROM tb_rinciana2 WHERE nourut='".$_POST['nourut']."'");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
	} 
	
?>
