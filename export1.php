<?php 
function xlsBOF() {
echo pack("ssssss", 0x809, 0x8, 0x0, 0x10, 0x0, 0x0);
return;
}
 
function xlsEOF() {
echo pack("ss", 0x0A, 0x00);
return;
}
 
function xlsWriteNumber($Row, $Col, $Value) {
echo pack("sssss", 0x203, 14, $Row, $Col, 0x0);
echo pack("d", $Value);
return;
}
 
function xlsWriteLabel($Row, $Col, $Value ) {
$L = strlen($Value);
echo pack("ssssss", 0x204, 8 + $L, $Row, $Col, 0x0, $L);
echo $Value;
return;
}
	$output1 = array(
    //"sEcho"                => intval($input['sEcho']),
    //"iTotalRecords"        => $iTotal,
    //"iTotalDisplayRecords" => $iFilteredTotal,
    "aaData1"               => array(),
	);
 
//koneksi ke database dan jalankan query
require_once 'koneksi.php';
require_once 'fungsi.php';
//ini_set('max_execution_time',900);
//print_r($_POST);
$kdkegiatan=$_POST['kdkegiatan'];
$kdsubkegiatan=$_POST['kdsubkegiatan'];
$kdbelanja=$_POST['kdbelanjakartu'];
$tahun=$_POST['tahun'];
$status=$_POST['status'];	

	$tgl=substr($_POST['tgldari'],0,2);
	$bln=substr($_POST['tgldari'],3,2);
	$thn=substr($_POST['tgldari'],6,4);
	$tgldari = $thn."-".$bln."-".$tgl;
	$tgl1=substr($_POST['tglsampai'],0,2);
	$bln1=substr($_POST['tglsampai'],3,2);
	$thn1=substr($_POST['tglsampai'],6,4);
	$tglsampai = $thn1."-".$bln1."-".$tgl1;//

$carikdkegiatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kegiatan where kdkegiatan='".$_POST['kdkegiatan']."'"));
		$carikdsubkegiatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_subkegiatan where kdkegiatan='".$_POST['kdkegiatan']."' and kdsubkegiatan='".$_POST['kdsubkegiatan']."'"));
		$carikdbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_belanja where kdkegiatan='".$_POST['kdkegiatan']."' and kdsubkegiatan='".$_POST['kdsubkegiatan']."' and kdbelanja='".$_POST['kdbelanjakartu']."'"));

if($kdkegiatan=="" && $kdsubkegiatan==""){

	$result=mysqli_query($GLOBALS["___mysqli_ston"], "select * from orderdokumenpertahun where tahun='".$_POST['tahun']."' group by kdkegiatan order by kdkegiatan");
	//$result = mysqli_query($con, "SELECT * from bankgaransi order by no");
	//$result = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT eps_mastfip.B_02, eps_mastfip.B_03A, eps_mastfip.B_03, eps_mastfip.B_03B, eps_tgolru.NAMA, eps_mastfip.E_05, eps_mastfip.G_05B FROM eps_mastfip INNER JOIN eps_tgolru ON eps_mastfip.F_07 = eps_tgolru.KODE where ".$aksesskpd." and eps_mastfip.B_08<>'3'");
	!$result?die(mysqli_error($GLOBALS["___mysqli_ston"])):'';	
//pengaturan nama file
$namaFile = "hasilekspor.xls";
//pengaturan judul data
$judul = "RINCIAN KARTU KENDALI STATUS : ".ucwords(strtoupper($_POST['status'])).'<br>'.'Per : '.tgl_indonesia($tglsampai);
//baris berapa header tabel di tulis
$tablehead = 2;
//baris berapa data mulai di tulis
$tablebody = 3;
//no urut data
$nourut = 1;
 
//penulisan header
header("Pragma: public");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0,pre-check=0");
header("Content-Type: application/force-download");
header("Content-Type: application/octet-stream");
header("Content-Type: application/download");
header("Content-Disposition: attachment;filename=".$namaFile."");
header("Content-Transfer-Encoding: binary ");
 
 
xlsBOF();
 
xlsWriteLabel(0,0,$judul);  
 
$kolomhead = 0;
xlsWriteLabel($tablehead,$kolomhead++,"NO URUT");              
xlsWriteLabel($tablehead,$kolomhead++,"NIP");             
xlsWriteLabel($tablehead,$kolomhead++,"GELAR DEPAN");             
xlsWriteLabel($tablehead,$kolomhead++,"NAMA");             
xlsWriteLabel($tablehead,$kolomhead++,"GELAR BELAKANG");             
xlsWriteLabel($tablehead,$kolomhead++,"GOLONGAN");
xlsWriteLabel($tablehead,$kolomhead++,"TMT GOL");
xlsWriteLabel($tablehead,$kolomhead++,"JABATAN");
 
while ($data = mysqli_fetch_array($result))
{
$kolombody = 0;
 
//gunakan xlsWriteNumber untuk penulisan nomor dan xlsWriteLabel untuk penulisan string
xlsWriteNumber($tablebody,$kolombody++,$nourut);
xlsWriteLabel($tablebody,$kolombody++,$data['kdkegiatan']);
xlsWriteLabel($tablebody,$kolombody++,$data['kegiatan']);
 
$tablebody++;
$nourut++;
}
 
xlsEOF();
exit();
}?>