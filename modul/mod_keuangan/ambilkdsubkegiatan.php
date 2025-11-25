<?php
//print_r($_GET);
require_once'../../koneksi.php';
$kd_tahunanggaran2 = $_GET['kd_tahunanggaran2'];
$kode_user = $_GET['kode_user'];
$kd_semester = $_GET['kd_semester'];
$cari = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT distinct(kd_mapel) FROM hak_akses WHERE kode_user='".$kode_user."' and kd_tahunanggaran='".$kd_tahunanggaran2."' and kd_semester='".$kd_semester."' ORDER BY kd_mapel");
echo "<option value=''>-- Pilih Mapel --</option>";
while($k = mysqli_fetch_array($cari)){
	$carimapel = mysqli_fetch_array(mysqli_query($con, "SELECT * FROM tb_mapel WHERE kd_mapel='".$k['kd_mapel']."' ORDER BY kd_mapel"));
	
echo "<option value=\"".$carimapel['kd_mapel']."\">".$carimapel['mapel']."</option>\n";
}
?>
