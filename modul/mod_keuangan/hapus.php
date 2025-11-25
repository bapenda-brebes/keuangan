<?php
//print_r($_GET);
//$nomor=$_GET['nomor'];
$kodegabungana2=$_GET['kodegabungana2'];
$nourut=$_GET['nourut'];
	$sql_hapus=mysqli_query($GLOBALS["___mysqli_ston"], "delete from tb_lampirana2 where nourut='$nourut'");
	//$sql_hapus2=mysqli_query($GLOBALS["___mysqli_ston"], "delete from tb_pengikut where nogabungan='$nogabungan' and nip='$nip'");
	header("location:?modul=keuangan&file=dokumen2&keuangan=lampiransppd&kodegabungana2=$kodegabungana2");
?>	
