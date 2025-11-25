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
			
			$SQL = mysqli_query($con, "SELECT * FROM tb_bku2_pajak WHERE nourut='".$_POST['nourut']."'");
			$return = mysqli_fetch_array($SQL,MYSQLI_ASSOC);
			echo json_encode($return);
			break;
		
		//Tambah Data	
		case "new":
			$tgl=substr($_POST['tglvalidasi'],0,2);
			$bln=substr($_POST['tglvalidasi'],3,2);
			$thn=substr($_POST['tglvalidasi'],6,4);
			$tglvalidasi = $thn."-".$bln."-".$tgl;
			$carisaldo=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_saldo order by tgl2 desc limit 1"));
				$keluar=$_POST['nominal'];
				$saldo=$carisaldo['saldo']-$keluar;
				$nobukti=$_POST['nobukti'];
				$uraian=$_POST['uraian'];
				
				$sql_hasil2=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bku2 values('', '', '', '".$keluar."', '".$saldo."', '', '".$nobukti."', '', '".$uraian."', '".$tglvalidasi."')");
				$SQL = mysqli_query($con, "UPDATE tb_saldo SET saldo='".$saldo."' WHERE tgl2='".$carisaldo['tgl2']."'");
			//$ceklokasi=mysql_num_rows(mysql_query("SELECT * FROM tb_tahun WHERE tahun='".$_POST['tahun']."'"));
			//if($ceklokasi==0){
			$SQL = mysqli_query($con, 
									"INSERT INTO tb_bku2_pajak SET 
										nourut='', 
										tglvalidasi='".$tglvalidasi."',
										nobukti='".$_POST['nobukti']."',
										uraian='".$_POST['uraian']."',
										nominal='".$_POST['nominal']."'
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
			$tgl=substr($_POST['tglvalidasi'],0,2);
			$bln=substr($_POST['tglvalidasi'],3,2);
			$thn=substr($_POST['tglvalidasi'],6,4);
			$tglvalidasi = $thn."-".$bln."-".$tgl;
			$SQL = mysqli_query($con, 
									"UPDATE tb_bku2_pajak SET 
										tglvalidasi='".$tglvalidasi."',
										nobukti='".$_POST['nobukti']."',
										uraian='".$_POST['uraian']."',
										nominal='".$_POST['nominal']."'
									WHERE nourut='".$_POST['nourut']."'
								");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
			
		//Hapus Data	
		case "delete":
			
			$SQL = mysqli_query($con, "DELETE FROM tb_bku2_pajak WHERE nourut='".$_POST['nourut']."'");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
	} 
	
?>
