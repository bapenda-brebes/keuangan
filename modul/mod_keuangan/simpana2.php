<?php
require_once'../../koneksi.php';
require_once'../../fungsi.php';
//alert("masuk");
//print_r($_POST);
//echo ("Sukses ... !!!");
$tahun=$_GET['tahun'];
$kode_user=$_GET['kode_user'];
$kdkegiatan=$_GET['kdkegiatan2'];
$kdsubkegiatan=$_GET['kdsubkegiatan2'];
$kdbelanja=$_GET['kdbelanja2'];
$kdgabungan=$_GET['kdgabungan2'];
$volume=str_replace(".","",$_GET['volume2']);
$satuan=$_GET['satuan2'];
$harga=str_replace(".","",$_GET['harga2']);
$jmlharga=$_GET['jmlhargalempar'];
$ppn=str_replace(".","",$_GET['ppn2']);
$pph=str_replace(".","",$_GET['pph2']);
$daerah=str_replace(".","",$_GET['daerah2']);
$lainnya=str_replace(".","",$_GET['lainnya2']);
$pembayaran=$_GET['pembayaran2'];
$kodegabungana2=$_GET['kodegabungana2'];
$realisasi=$_GET['realisasi2'];
$jenispph=$_GET['jenispph2'];
$hasil3=terbilang($jmlharga).' Rupiah';
	
	$namapph=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_rinciana2 where kdgabungan='".$kdgabungan."' and kodegabungana2='".$kodegabungana2."'"));
	$namajenispph=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_pph where nourut='".$namapph['jenispph']."'"));
	
	$jenisbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_a2 where kodegabungana2='".$kodegabungana2."'"));
		$jenisbelanja2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_jenisbelanja where nourut='".$jenisbelanja['jenisbelanja']."'"));
		$nomora2=$jenisbelanja['nomora2'].'/'.$jenisbelanja2['keterangan'].'/'.$jenisbelanja['kodebagian'].'/'.$tahun;

	if($jmlharga>$realisasi){
		echo "<input type='hidden' name='komen' id='komen' value='Tidak Cukup'>";
	}else{
			//$sql_simpan2=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bku values ('', '".$jenisbelanja['tgla2']."', '".$nomora2."', '".$jenisbelanja['keperluan']."', '".$kdbelanja."', '', '".$jmlharga."', '$kdgabungan', '$kodegabungana2', '', 'Draft')") ;
			$sql_simpan=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_rinciana2 values ('', '$kode_user', '$tahun', '$kdkegiatan', '$kdsubkegiatan', '$kdbelanja', '$kdgabungan', '$volume', '$satuan', '$harga', '$jmlharga', '$ppn', '$pph', '$daerah', '$lainnya', '$pembayaran', '$kodegabungana2', '$jenispph')") ;
		/*if($pph>0){
			$namapph=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_rinciana2 where kdgabungan='".$kdgabungan."' and kodegabungana2='".$kodegabungana2."'"));
			$namajenispph=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_pph where nourut='".$namapph['jenispph']."'"));
			$sql_simpan2=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bku values ('', '".$jenisbelanja['tgla2']."', '".$nomora2."', '".$namajenispph['jenispph']."', '".$kdbelanja."', '".$pph."', '', '$kdgabungan', '$kodegabungana2', '', 'Draft')") ;
		}*/
	}
?>