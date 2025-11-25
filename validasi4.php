<?php
require_once 'koneksi.php';
require_once 'fungsi.php';
include'datediff.php';

		$ab=$_POST['tgl_berangkat'];//09-09-2016
			$tgl11=substr($ab,0,2);
			$bln11=substr($ab,3,2);
			$thn11=substr($ab,6,4);
			$tglberangkat = $thn11."-".$bln11."-".$tgl11;
		$ac=$_POST['tgl_kembali'];//09-09-2016
			$tgl=substr($ac,0,2);
			$bln=substr($ac,3,2);
			$thn=substr($ac,6,4);
			$tglkembali = $thn."-".$bln."-".$tgl;

		/*$ab=$_POST['tgl_berangkat'];//09-09-2016
			$tgl11=substr($ab,0,2);
			$bln11=substr($ab,3,2);
			$thn11=substr($ab,6,4);
			$tglawal211 = $thn11."-".$bln11."-".$tgl11;
		$ac=$_POST['tgl_kembali'];//09-09-2016
			$tgl=substr($ac,0,2);
			$bln=substr($ac,3,2);
			$thn=substr($ac,6,4);
			$tglawal = $thn."-".$bln."-".$tgl;*/
		$kendaraan=$_POST['kendaraan'];
		
		if($kendaraan=="Umum" || $kendaraan=="Pribadi"){
		}else{


		/*$sql=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_ceksppd where tgl_berangkat='$tglawal211' and kendaraan='$kendaraan'");
		$cocok=mysqli_num_rows($sql);
		echo $cocok;*/
				$hasil2=dateDiff("$tglberangkat", "$tglkembali")."\n";
					for($aa=0;$aa<=$hasil2;$aa++){
					$cek2=date('Y-m-d', strtotime($aa.' day', strtotime($tglberangkat)));
						$sqla=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_ceksppd where tgl_berangkat='$cek2' and kendaraan='".$_POST['kendaraan']."' and kode='Tutup'");
						$cocoka=mysqli_num_rows($sqla);
						echo $cocoka;
						//$sqllain=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_ceksppd where tgl_berangkat='$tglberangkat' and nip='".$_POST['nip']."'");
							//$cocoklain=mysqli_num_rows($sqllain);
							//echo $cocoklain;
					}
		}
?>