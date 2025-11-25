<?php
//print_r($_POST);
require_once 'koneksi.php';
require_once 'fungsi.php';
//$hakakses=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_hak_akses where kode_user='".$_SESSION['kode_user']."'"));
		$kodebagian=$_POST['kodebagian'];
		$nip=$_POST['nip'];
		$ab=$_POST['tgl_surat'];//09-09-2016
			$tgl11=substr($ab,0,2);
			$bln11=substr($ab,3,2);
			$thn11=substr($ab,6,4);
			$tglberangkat = $thn11."-".$bln11."-".$tgl11;
			
		$ac=$_POST['tgl_kembali'];//09-09-2016
			$tgl=substr($ac,0,2);
			$bln=substr($ac,3,2);
			$thn=substr($ac,6,4);
			$tglawal = $thn."-".$bln."-".$tgl;
            	//$sql=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_data where NIPBARU2='".$nip."' and kodebagian='".$kodebagian."' and posisi='Aktif'");
				//$cari=mysqli_num_rows($sql);
				//echo $cari;
				
					if($_POST['eselon']=='II/a'){
						$sql=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_ceksppd where tgl_berangkat='".$tglberangkat."' and eselon='II/a' and kode='Tutup'");
						$cocok=mysqli_num_rows($sql);
						echo $cocok;
					}elseif($_POST['eselon']=='II/b'){
						$sql=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_ceksppd where tgl_berangkat='".$tglberangkat."' and eselon='II/a' and kode='Tutup'");
						$cocok=mysqli_num_rows($sql);
						echo $cocok;
					}elseif($_POST['eselon']=='III/a'){
						$sql=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_ceksppd where tgl_berangkat='".$tglberangkat."' and eselon='III/a' and kode='Tutup'");
						$cocok=mysqli_num_rows($sql);
						echo $cocok;
					}elseif($_POST['eselon']=='Bupati'){
						$sql=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_ceksppd where tgl_berangkat='".$tglberangkat."' and eselon='Bupati' and kode='Tutup'");
						$cocok=mysqli_num_rows($sql);
						echo $cocok;
					}elseif($_POST['eselon']=='Wk Bupati'){
						$sql=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_ceksppd where tgl_berangkat='".$tglberangkat."' and eselon='Bupati' and kode='Tutup'");
						$cocok=mysqli_num_rows($sql);
						echo $cocok;
					}elseif($_POST['eselon']=='IV/a'){
						$sql=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_ceksppd where tgl_berangkat='".$tglberangkat."' and eselon='III/a' and kode='Tutup'");
						$cocok=mysqli_num_rows($sql);
						echo $cocok;
					}elseif($_POST['eselon']=='Non Eselon'){
						$sql=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_ceksppd where tgl_berangkat='".$tglberangkat."' and eselon='III/a' and kode='Tutup'");
						$cocok=mysqli_num_rows($sql);
						echo $cocok;
					}
$sql2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_bantu_pengikut where tgl_berangkat='$tglberangkat'");
$cocok2=mysqli_num_rows($sql2);
echo $cocok2;
?>