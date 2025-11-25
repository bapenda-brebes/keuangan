<?php
require_once'../../koneksi.php';
//require_once 'fungsi.php';
//include'datediff.php';
$ttd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_tahun where posisi='Aktif'"));
$ttd2=$ttd['nourut'];
//$kodebagian=$hakakses['kodebagian'];
//print_r($_POST);
$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where tahun='".$_GET['tahun']."' and kode_user='".$_GET['kode_user']."' and jenisbelanja='".$_GET['jenisbelanja']."'");
$jumlah_record=mysqli_num_rows($hitung);
			$no=($jumlah_record)+1;
			if (strlen($no)==1) {
				$no="0000".$no;
			}elseif (strlen($no)==2) {
				$no="000".$no;
			}elseif (strlen($no)==3) {
				$no="00".$no;
			}elseif (strlen($no)==4) {
				$no="0".$no;
			}elseif (strlen($no)==5) {
				$no=$no;
			}

		$kodebagian=$_GET['kodebagian'];//09-09-2016
		$tahun=$_GET['tahun'];//09-09-2016
		$kode_user=$_GET['kode_user'];//09-09-2016
		$tglpost=$_GET['tgla22'];
			$tgl=substr($tglpost,0,2);
			$bln=substr($tglpost,3,2);
			$thn=substr($tglpost,6,4);
			$tgla2 = $thn."-".$bln."-".$tgl;
		$alamat=$_GET['alamat2'];//09-09-2016
		$pptk=$_GET['pptk2'];//09-09-2016
		$peruntukan=$_GET['peruntukan2'];//09-09-2016
		$keperluan=$_GET['keperluan2'];//09-09-2016
		$penerima=$_GET['penerima2'];//09-09-2016
		$pemeriksa=$_GET['pemeriksa2'];//09-09-2016
		$jenisbelanja=$_GET['jenisbelanja'];//09-09-2016
		$kodegabungana2=$kode_user.$tahun.$no.$jenisbelanja.$kodebagian;
		
		$sql_simpan21=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_a2 values ('', '$kode_user', '$tahun', '$no', '$tgla2', '$peruntukan', '$keperluan', '$penerima', '$pemeriksa', '$jenisbelanja', '$ttd2', '$kodebagian', '$kodegabungana2','$pptk', '', 'Draft','$alamat')");
			//header("location:?modul=keuangan&file=dokumen2&keuangan=jenisa2&jenisbelanja=$jenisbelanja");
?>