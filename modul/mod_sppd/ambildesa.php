<?php
//print_r($_GET);
require_once'../../koneksi.php';
$nip = $_GET['nip'];
//$kec = $_GET['kec'];
//$desa = $_GET['desa'];
$desa1 = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_data WHERE NIPBARU2='$nip'");
$k = mysqli_fetch_array($desa1);
$gol = mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_gol WHERE kd_gol='$k[kd_gol]'"));
$jabatan = mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_jabatan WHERE kd_jabatan='$k[kd_jabatan]'"));

?>
<div class="form-group">	
    <div class="col-sm-3">
          <input type="text" readonly="readonly" name="nip" class="form-control" value="<?php echo $k['NIPBARU2'] ;?>">
    </div>
    <div class="col-sm-2">
          <input type="text" readonly="readonly" name="gol" id="gol" class="form-control" value="<?php echo $gol['gol'] ;?>">
    </div>
    <div class="col-sm-7">
          <input type="text" readonly="readonly" name="jabatan" class="form-control" value="<?php echo $k['jabatan'] ;?>">
    </div>
</div>
<div class="form-group">	
    <div class="col-sm-3">
          <input type="hidden" name="eselon" id="eselon" class="form-control" value="<?php echo $k['eselon'] ;?>">
    </div>
</div>
