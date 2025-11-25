<?php
//print_r($_GET);
require_once'../../koneksi.php';
require_once'../../fungsi.php';
//$tri1=str_replace(".","",$_POST['tri1']);
$volume2=str_replace(".","",$_GET['volume2']);
$harga2 = str_replace(".","",$_GET['harga2']);
$jmlharga2=$volume2*$harga2;
//$kode_user = $_GET['kode_user'];
//$cari = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM linkmaster2 WHERE kdkegiatan='".$kdkegiatan."' and kode_user='".$kode_user."' and tahun='".$tahun."' group by kdsubkegiatan order by nourut");
//echo "<option value=''>-- Pilih Sub Kegiatan --</option>";
//while($k = mysqli_fetch_array($cari)){
//echo "<option value=\"".$k['kdsubkegiatan']."\">".$k['subkegiatan']."</option>\n";/
//}
echo "<input type='hidden' name='jmlhargalempar' id='jmlhargalempar' value=\"".$jmlharga2."\">";
?>

<div class="form-group">
  <label for="inputEmail3" class="col-sm-5 control-label">Jumlah Harga</label>
  <div class="col-sm-7"><b>
	<input type="text" name="jmlharga2" id="jmlharga2" class="form-control" value="<?php echo rupiah2($jmlharga2) ;?>" style="text-align:right; font-size:14px" disabled="disabled"/></b>
  </div>
</div>                       

