<?php
//require_once 'koneksi.php';
//require_once 'fungsi.php';
include'datediff.php';
$hakakses=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_hak_akses where kode_user='".$_SESSION['kode_user']."'"));
$kodebagian=$hakakses['kodebagian'];
//print_r($_POST);

		$tahun=$_POST['tahun'];//09-09-2016
		$no_agenda=$_POST['no_agenda'];//09-09-2016
		$nogabungan=$_POST['nogabungan'];//09-09-2016
		$nip=$_POST['nip'];//09-09-2016
		$kd=$_POST['kd'];//09-09-2016
		$tglberangkat=$_POST['tgl_berangkat'];
			$tgl=substr($tglberangkat,0,2);
			$bln=substr($tglberangkat,3,2);
			$thn=substr($tglberangkat,6,4);
			$tglsk = $thn."-".$bln."-".$tgl;
		
		$tglkembali=$_POST['tgl_kembali'];
			$tgl1=substr($tglkembali,0,2);
			$bln1=substr($tglkembali,3,2);
			$thn1=substr($tglkembali,6,4);
			$tglsk1 = $thn1."-".$bln1."-".$tgl1;
		$cari=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_data where NIPBARU2='$nip'"));
		$cari2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_gol where kd_gol='$cari[kd_gol]'"));
		$caridaerah=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_sppd where nogabungan='$nogabungan'"));

		$hasil=dateDiff("$tglsk", "$tglsk1")."\n";
		//echo $hasil;
			for($a=0;$a<=$hasil;$a++){
			$cek=date('Y-m-d', strtotime($a.' day', strtotime($tglsk)));
				//echo $cek;
				$sql_simpan21=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_pengikut values ('$no_agenda','$nip','$tahun','$cari[NAMA]','$cek', '', '', '$cari2[gol]', '$cari2[pangkat]', '$cari[jabatan]', '$cari[eselon]', '$kodebagian', '$nogabungan','Tutup')");
			}
			//$sql_hapus=mysql_query("delete from tb_pengikut where tgl_berangkat='0000-00-00'");
			$sql_simpan=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_pengikut_sppd values ('$no_agenda','$nip','$tahun','$cari[NAMA]','$tglsk', '$tglsk1', '', '$cari2[gol]', '$cari2[pangkat]', '$cari[jabatan]', '$cari[eselon]',  '$kodebagian', '$nogabungan')");

			//header echo "masuk";
			header("location:?modul=sppd&file=pengikut&nogabungan=$nogabungan");
			//echo "Masuk";
?>