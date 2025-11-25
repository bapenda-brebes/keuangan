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
		//$kd=$_POST['ket'];
		/*$ac=$_POST['tgl_kembali'];//09-09-2016
			$tgl=substr($ac,0,2);
			$bln=substr($ac,3,2);
			$thn=substr($ac,6,4);
			$tglawal = $thn."-".$bln."-".$tgl;*/
		//if($kd=='2'){
		
				$hasil2=dateDiff("$tglberangkat", "$tglkembali")."\n";
					for($aa=0;$aa<=$hasil2;$aa++){
					$cek2=date('Y-m-d', strtotime($aa.' day', strtotime($tglberangkat)));
						$sqla=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_ceksppd where tgl_berangkat='$cek2' and nip='".$_POST['nip']."' and kode='Tutup'");
						$cocoka=mysqli_num_rows($sqla);
						echo $cocoka;
						//$sqllain=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_ceksppd where tgl_berangkat='$tglberangkat' and nip='".$_POST['nip']."'");
							//$cocoklain=mysqli_num_rows($sqllain);
							//echo $cocoklain;
					}
			
			$hasil=dateDiff("$tglberangkat", "$tglkembali")."\n";
				for($a=0;$a<=$hasil;$a++){
				$cek=date('Y-m-d', strtotime($a.' day', strtotime($tglberangkat)));
					$sql=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_bantu_pengikut where tgl_berangkat='$cek' and nip='".$_POST['nip']."'");
					$cocok=mysqli_num_rows($sql);
					echo $cocok;
				}

				$hasil3=dateDiff("$tglberangkat", "$tglkembali")."\n";
					for($ab=0;$ab<=$hasil3;$ab++){
					$cek3=date('Y-m-d', strtotime($ab.' day', strtotime($tglberangkat)));
						$sql3=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pengikut where tgl_berangkat='$cek3' and nip='".$_POST['nip']."' and kode='Tutup'");
						$cocok3=mysqli_num_rows($sql3);
						echo $cocok3;
					}
			//$sqllain=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_ceksppd where tgl_berangkat='$tglberangkat' and nip='".$_POST['nip']."'");
				//$cocoklain=mysqli_num_rows($sqllain);
				//echo $cocoklain;

/*$sql=mysql_query("select * from tb_ceksppd where tgl_berangkat='$tglawal' and nip='".$_POST['nip']."'");
	$cocok=mysql_num_rows($sql);
	echo $cocok;
$sql2=mysql_query("select * from tb_pengikut where tgl_berangkat='$tglawal' and nip='".$_POST['nip']."'");
	$cocok2=mysql_num_rows($sql2);
	echo $cocok2;*/
			
?>