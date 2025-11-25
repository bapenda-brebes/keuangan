<?php
//print_r($_GET);
require_once'../../koneksi.php';
require_once'../../fungsi.php';
$kdkegiatan = $_GET['kdkegiatankartu'];
$kdsubkegiatan = $_GET['kdsubkegiatankartu'];
//$kdgabungan=
//$tahun = $_GET['tahun'];
//$kode_user = $_GET['kode_user'];
//$cari = mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_dokumenpertahun WHERE kdkegiatan='".$kdkegiatan."' and kdsubkegiatan='".$kdsubkegiatan."' and tahun='".$tahun."'"));


$cari = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM jenisgu2 WHERE kdkegiatan='".$kdkegiatan."' and kdsubkegiatan='".$kdsubkegiatan."' group by kdbelanja order by kdbelanja");
echo "<option value=''>-- Pilih Belanja --</option>";
while($k = mysqli_fetch_array($cari)){
	$cari2 = mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_belanja WHERE kdbelanja='".$k['kdbelanja']."' order by kdbelanja"));

echo "<option value=\"".$cari2['kdbelanja']."\">".$cari2['belanja']."</option>\n";
}
?>
