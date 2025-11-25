<?php
//print_r($_POST);
$tahun=$_POST['tahun'];
		$cek=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_belanja order by kdkegiatan, kdsubkegiatan, kdbelanja");
			while($array_cek=mysqli_fetch_array($cek)){ 
				$cektabelpertahun=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_dokumenpertahun where tahun='".$_POST['tahun']."' and kdkegiatan='".$array_cek['kdkegiatan']."' and kdsubkegiatan='".$array_cek['kdsubkegiatan']."' and kdbelanja='".$array_cek['kdbelanja']."'"));
				if($cektabelpertahun){
				}else{
				$sql_hasil=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_dokumenpertahun values('', '".$array_cek['kdkegiatan']."', '".$array_cek['kdsubkegiatan']."', '".$array_cek['kdbelanja']."', '".$array_cek['belanja']."', '".$array_cek['kdgabungan']."', '".$tahun."', '', '', '', '')");
				}
			}
		header("location:?modul=keuangan&content=create&file=create");
?>