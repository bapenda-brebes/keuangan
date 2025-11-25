<?php
//print_r($_GET);
require_once'../../koneksi.php';
$kdkegiatan = $_GET['kdkegiatankartu'];
//$tahun = $_GET['tahun'];
//$kode_user = $_GET['kode_user'];
$cari = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM jenisgu2 WHERE kdkegiatan='".$kdkegiatan."' group by kdsubkegiatan order by kdsubkegiatan");
echo "<option value=''>-- Pilih Sub Kegiatan --</option>";
while($k = mysqli_fetch_array($cari)){
	$cari2 = mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_subkegiatan WHERE kdsubkegiatan='".$k['kdsubkegiatan']."' order by kdsubkegiatan"));
echo "<option value=\"".$cari2['kdsubkegiatan']."\">".$cari2['subkegiatan']."</option>\n";
}
?>
