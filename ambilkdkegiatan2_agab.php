<?php
//print_r($_GET);
require_once'koneksi.php';
require_once'fungsi.php';
$kdkegiatan = $_POST['kdkegiatan2'];
$kdsubkegiatan = $_POST['kdsubkegiatan2'];
$kdbelanja = $_POST['kdbelanja2'];
$tahun = $_POST['tahun'];
$kode_user = $_POST['kode_user'];
$kodegabungana2 = $_POST['kodegabungana2'];
$kdgabungan=$kdsubkegiatan.'.'.$kdbelanja;

$cari = mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM linkmaster2 WHERE kdkegiatan='".$kdkegiatan."' and kdsubkegiatan='".$kdsubkegiatan."' and kdbelanja='".$kdbelanja."' and kode_user='".$kode_user."' and tahun='".$tahun."'"));
	$total=$cari['tri1']+$cari['tri2']+$cari['tri3']+$cari['tri4'];


	$sql=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_rinciana2 WHERE kodegabungana2='".$kodegabungana2."' and kdgabungan='".$kdgabungan."'");
	$cocok=mysqli_num_rows($sql);
	echo $cocok;

//$cari3 = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_rinciana2 WHERE kodegabungana2='".$kodegabungana2."' and kdgabungan='".$kdgabungan."'"));
	//echo $cari3;

$cari2 = mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_rinciana2 WHERE kdkegiatan='".$kdkegiatan."' and kdsubkegiatan='".$kdsubkegiatan."' and kdbelanja='".$kdbelanja."' and kode_user='".$kode_user."' and tahun='".$tahun."'"));
	//echo $cari2;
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
  <label for="inputEmail3" class="col-sm-3 control-label">Rekening / Sisa</label>
  <div class="col-sm-6">
  	<input type="text" name="campuran" disabled="disabled" class="form-control" value="<?php echo $cari['kdgabungan'] ;?>">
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
    <input type="text" disabled="disabled" name="sisaanggaran" id="sisaanggaran" class="form-control" value="<?php echo rupiah2($hasil2) ;?>" style="text-align:right">
    <?php }else{?>
    <input type="text" disabled="disabled" name="sisaanggaran" id="sisaanggaran" class="form-control" value="<?php echo rupiah2($total) ;?>" style="text-align:right">
    <?php }?>
  </div>
</div>                                    
