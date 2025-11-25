<?php
//print_r($_GET);
require_once'../../koneksi.php';
$volume = $_GET['volume'];
$harga = $_GET['harga'];
$jmlharga=$volume*$harga;
?>
<div class="form-group">
  <label for="inputEmail3" class="col-sm-3 control-label">Jumlah Harga</label>
  <div class="col-sm-9">
  	<input type="text" readonly="readonly" name="jmlharga" id="jmlharga" class="form-control" value="<?php echo $jmlharga ;?>">
  </div>
</div>                                    
