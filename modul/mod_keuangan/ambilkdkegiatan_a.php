<?php
//print_r($_GET);
require_once'../../koneksi.php';
$kdkegiatan = $_GET['kdkegiatan2'];
$tahun = $_GET['tahun'];
$kode_user = $_GET['kode_user'];
$cari = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM linkmaster2 WHERE kdkegiatan='".$kdkegiatan."' and kode_user='".$kode_user."' and tahun='".$tahun."' group by kdsubkegiatan order by nourut");
echo "<option value=''>-- Pilih Sub Kegiatan --</option>";
while($k = mysqli_fetch_array($cari)){
echo "<option value=\"".$k['kdsubkegiatan']."\">".$k['subkegiatan']."</option>\n";
}
?>
