<?php
//print_r($_GET);
require_once'../../koneksi.php';
require_once'../../fungsi.php';
$kdkegiatan = $_GET['kdkegiatan2'];
$kdsubkegiatan = $_GET['kdsubkegiatan2'];
$kdbelanja = $_GET['kdbelanja2'];
$tahun = $_GET['tahun'];
$kode_user = $_GET['kode_user'];
$kodegabungana2 = $_GET['kodegabungana2'];
$caritgla2 = mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_a2 WHERE kodegabungana2='".$kodegabungana2."'"));
	$hasilsubstr=substr($caritgla2['tgla2'],5,2);//2021-03

$cari = mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM linkmaster2 WHERE kdkegiatan='".$kdkegiatan."' and kdsubkegiatan='".$kdsubkegiatan."' and kdbelanja='".$kdbelanja."' and kode_user='".$kode_user."' and tahun='".$tahun."'"));
		
		$total=$cari['tri1']+$cari['tri2']+$cari['tri3']+$cari['tri4'];	

$cari2 = mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_rinciana2 WHERE kdkegiatan='".$kdkegiatan."' and kdsubkegiatan='".$kdsubkegiatan."' and kdbelanja='".$kdbelanja."' and kode_user='".$kode_user."' and tahun='".$tahun."'"));
	if($cari2){
		$sumkodegabungana2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumterbilang FROM tb_rinciana2 WHERE kdkegiatan='".$kdkegiatan."' and kdsubkegiatan='".$kdsubkegiatan."' and kdbelanja='".$kdbelanja."' and kode_user='".$kode_user."' and tahun='".$tahun."'");
			$sum_kodegabungana2=mysqli_fetch_array($sumkodegabungana2);
				$hasil=$sum_kodegabungana2['sumterbilang'];
					$hasil2=$total-$hasil;
					
					echo "<input type='hidden' name='realisasi2' id='realisasi2' value=\"".$hasil2."\">";
					echo "<input type='hidden' name='kdgabungan2' id='kdgabungan2' value=\"".$cari['kdgabungan']."\">";
					echo "<input type='hidden' name='kdbelanja2' id='kdbelanja2' value=\"".$cari['kdbelanja']."\">";
	}else{
		echo "<input type='hidden' name='realisasi2' id='realisasi2' value=\"".$total."\">";
		echo "<input type='hidden' name='kdgabungan2' id='kdgabungan2' value=\"".$cari['kdgabungan']."\">";
		echo "<input type='hidden' name='kdbelanja2' id='kdbelanja2' value=\"".$cari['kdbelanja']."\">";
	}

?>
<div class="form-group">
  <label for="inputEmail3" class="col-sm-3 control-label">Rek/Sisa</label>
  <div class="col-sm-6">
  	<input type="text" name="campuran" id="campuran" disabled="disabled" class="form-control" value="<?php echo $cari['kdgabungan'] ;?>" style="font-size:11px">
  </div>  
  <div class="col-sm-3">
  <?php 
$cari = mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM linkmaster2 WHERE kdkegiatan='".$kdkegiatan."' and kdsubkegiatan='".$kdsubkegiatan."' and kdbelanja='".$kdbelanja."' and kode_user='".$kode_user."' and tahun='".$tahun."'"));

		$total=$cari['tri1']+$cari['tri2']+$cari['tri3']+$cari['tri4'];	

$cari2 = mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_rinciana2 WHERE kdkegiatan='".$kdkegiatan."' and kdsubkegiatan='".$kdsubkegiatan."' and kdbelanja='".$kdbelanja."' and kode_user='".$kode_user."' and tahun='".$tahun."'"));
		$sumkodegabungana2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumterbilang FROM tb_rinciana2 WHERE kdkegiatan='".$kdkegiatan."' and kdsubkegiatan='".$kdsubkegiatan."' and kdbelanja='".$kdbelanja."' and kode_user='".$kode_user."' and tahun='".$tahun."'");
			$sum_kodegabungana2=mysqli_fetch_array($sumkodegabungana2);
				$hasil=$sum_kodegabungana2['sumterbilang'];
					$hasil2=$total-$hasil;
  
  if($cari2){?>
    <input type="text" disabled="disabled" name="sisaanggaran" id="sisaanggaran" class="form-control" value="<?php echo rupiah2($hasil2) ;?>" style="text-align:right; font-size:11px">
    <?php }else{?>
    <input type="text" disabled="disabled" name="sisaanggaran" id="sisaanggaran" class="form-control" value="<?php echo rupiah2($total) ;?>" style="text-align:right; font-size:11px">
    <?php }?>
  </div>
</div>                                    
