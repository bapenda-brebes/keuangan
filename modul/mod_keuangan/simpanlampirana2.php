<?php
require_once'../../koneksi.php';
//require_once 'fungsi.php';
//include'datediff.php';

		$kodegabungana2=$_GET['kodegabungana2'];//09-09-2016
		$nip=$_GET['nip2'];//09-09-2016
		$uang=str_replace(".","",$_GET['uang2']);//09-09-2016
		$nomora2=$_GET['nomora2'];//09-09-2016
			$caripph=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_pns where nip='".$_GET['nip2']."'"));
				if($caripph['gol']=="4"){
					$pph=$uang*0.15;
				}elseif($caripph['gol']=="3"){
					$pph=$uang*0.05;
				}else{
					$pph=$uang*0;
				}
		
		$sql_simpan21=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_lampirana2 values ('', '$kodegabungana2', '$nip', '$uang', '$nomora2', '$pph')");
			//header("location:?modul=keuangan&file=dokumen2&keuangan=jenisa2&jenisbelanja=$jenisbelanja");
?>