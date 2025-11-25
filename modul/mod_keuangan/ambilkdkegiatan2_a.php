<?php
//print_r($_GET);
require_once'../../koneksi.php';
require_once'../../fungsi.php';
$kdkegiatan = $_GET['kdkegiatan2'];
$kdsubkegiatan = $_GET['kdsubkegiatan2'];
//$kdgabungan=
$tahun = $_GET['tahun'];
$kode_user = $_GET['kode_user'];
//$cari = mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_dokumenpertahun WHERE kdkegiatan='".$kdkegiatan."' and kdsubkegiatan='".$kdsubkegiatan."' and tahun='".$tahun."'"));


$cari = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM linkmaster2 WHERE kdkegiatan='".$kdkegiatan."' and kdsubkegiatan='".$kdsubkegiatan."' and kode_user='".$kode_user."' and tahun='".$tahun."' ORDER BY kdbelanja");
echo "<option value=''>-- Pilih Belanja --</option>";
while($k = mysqli_fetch_array($cari)){
echo "<option value=\"".$k['kdbelanja']."\">".$k['belanja']."</option>\n";
}
?>
<!--<div class="form-group">
  <label for="inputEmail3" class="col-sm-3 control-label">Rekening</label>
  <div class="col-sm-9">
  	<input type="text" readonly="readonly" name="kdgabungan" class="form-control" value="<?php echo $_GET['kdgabungan'] ;?>">
  </div>
</div>                                    
<div class="form-group">
  <label for="inputEmail3" class="col-sm-3 control-label">Sisa</label>
  <div class="col-sm-9">
  	<input type="text" readonly="readonly" name="sisa" class="form-control" value="<?php echo rupiah($cari['tri1']) ;?>" style="text-align:right">
  </div>
</div>                                    
<div class="form-group">
  <div class="col-sm-9">
  	<input type="hidden" name="kdgabungan2" id="kdgabungan2" class="form-control" value="<?php echo $cari['kdgabungan'] ;?>" style="text-align:right">
  </div>
</div>                                    
