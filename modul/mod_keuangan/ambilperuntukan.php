<?php
//print_r($_GET);
require_once'../../koneksi.php';
$peruntukan = $_GET['peruntukan'];
$tahun = $_GET['tahun'];
//$kode_user = $_GET['kode_user'];
if($peruntukan=="5"){
	//$cari2 = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_spm WHERE peruntukan='".$peruntukan."' and tahun='".$tahun."' order by kodegabungana2");
		//while($k2 = mysqli_fetch_array($cari2)){
			$cari = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_a2 WHERE peruntukan='".$peruntukan."' and tahun='".$tahun."' and status='Final' order by kodegabungana2");
				echo "<option value=''>-- Pilih Keperluan --</option>";
					while($k = mysqli_fetch_array($cari)){
						echo "<option value=\"".$k['kodegabungana2']."\">".$k['nomora2']." || ".$k['keperluan']."</option>\n";
					}
		//}
}
?>
