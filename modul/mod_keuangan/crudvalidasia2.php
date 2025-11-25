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
		case "edit":
			$tgl1=substr($_POST['tglvalidasi'],0,2);
			$bln1=substr($_POST['tglvalidasi'],3,2);
			$thn1=substr($_POST['tglvalidasi'],6,4);
			$tglvalidasi = $thn1."-".$bln1."-".$tgl1;
	
			if($_POST['status']=="Final"){
				$cari=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_a2 where nourut='".$_POST['nourut']."'"));
					$caridatabkulama=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_bku_lama where kodegabungana2='".$cari['kodegabungana2']."'"));
						if($caridatabkulama){
							$SQL = mysqli_query($GLOBALS["___mysqli_ston"], "UPDATE tb_bku_lama SET tglvalidasi='".$tglvalidasi."' WHERE kodegabungana2='".$cari['kodegabungana2']."'");
						}else{
							$jenisbelanja=mysqli_fetch_array(mysqli_query($con, "select * from tb_jenisbelanja where nourut='".$cari['jenisbelanja']."'"));
							$nomora2=$cari['nomora2'].'/'.$jenisbelanja['keterangan'].'/'.$cari['kodebagian'].'/'.$cari['tahun'];
							
							$sumjumlah=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga, sum(ppn) as sumppn, sum(pph) as sumpph FROM tb_rinciana2 WHERE kodegabungana2='".$cari['kodegabungana2']."'");
								$sum_kodegabungana2=mysqli_fetch_array($sumjumlah);
									$terima=$sum_kodegabungana2['sumjmlharga'];
									$ppn=$sum_kodegabungana2['sumppn'];
									$pph=$sum_kodegabungana2['sumpph'];
									$ppnpph=$ppn+$pph;
										if($cari['jenisbelanja']=="1"){
											$sql_hasil=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bku_lama values('', '".$nomora2."', '".$cari['keperluan']."', '".$cari['kodegabungana2']."', '".$tglvalidasi."', '".$terima."', '', '".$terima."', '".$cari['jenisbelanja']."', '')");
											$SQL = mysqli_query($GLOBALS["___mysqli_ston"], "UPDATE tb_a2 SET status='Final' WHERE nourut='".$_POST['nourut']."'");
										}else{
											$sql_hasil=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bku_lama values('', '".$nomora2."', '".$cari['keperluan']."', '".$cari['kodegabungana2']."', '".$tglvalidasi."', '', '', '', '".$cari['jenisbelanja']."', '')");
											$SQL = mysqli_query($con, "UPDATE tb_a2 SET status='Final' WHERE nourut='".$_POST['nourut']."'");
										}
						}
			}else{
				$cari=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_a2 where nourut='".$_POST['nourut']."'"));
				$caridatabkulama=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_bku_lama where kodegabungana2='".$cari['kodegabungana2']."'"));
				if($caridatabkulama){
					$SQL = mysqli_query($con, "DELETE FROM tb_bku_lama WHERE kodegabungana2='".$cari['kodegabungana2']."'");
					$SQL = mysqli_query($GLOBALS["___mysqli_ston"], "UPDATE tb_a2 SET status='Draft' WHERE nourut='".$_POST['nourut']."'");
				}
			}

			$tgl1=substr($_POST['tglvalidasi'],0,2);
			$bln1=substr($_POST['tglvalidasi'],3,2);
			$thn1=substr($_POST['tglvalidasi'],6,4);
			$tglvalidasi = $thn1."-".$bln1."-".$tgl1;

			$tgl11=substr($_POST['tglspm'],0,2);
			$bln11=substr($_POST['tglspm'],3,2);
			$thn11=substr($_POST['tglspm'],6,4);
			$tglspm = $thn11."-".$bln11."-".$tgl11;

			$SQL = mysqli_query($con, 
									"UPDATE tb_a2 SET 
											tglvalidasi='".$tglvalidasi."',
											status='".$_POST['status']."',
											peruntukan='".$_POST['peruntukan']."',
											jenisbelanja='".$_POST['jenisbelanja']."'
									WHERE nourut='".$_POST['nourut']."'
								");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
			
		//Hapus Data	
		case "delete":
			
			$SQL = mysqli_query($con, "DELETE FROM tb_bku WHERE nourut='".$_POST['nourut']."'");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
	} 
	
?>
