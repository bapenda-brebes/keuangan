<?php
$hasilnama=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM userbkd where kode_user='".$_GET['kode_user']."'"));
	if($_SESSION['level']=='admin'){	
?>
<!DOCTYPE html>
<html>
<head>
</head>
<body>
          <ol class="breadcrumb">
            <li><a href="?modul=keuangan&content=user&file=user"><i class="glyphicon glyphicon-arrow-left"></i> Kembali</a></li>
            <li class="active">Hak Akses Username : <?php echo $hasilnama['username'];?></li>
          </ol>
              <div class="box box-solid box-warning">
                <div class="box-header">
                  <h3 class="box-title"><i class="fa fa-pencil"></i> Buat Hak Akses Username : <?php echo $hasilnama['username'];?></h3>
                </div><!-- /.box-header -->
                <div class="box-body"><br/>
						<form class="form-horizontal" id="form1">
                        <input type="hidden" value="<?php echo $_GET['kode_user'];?>" name="kode_user" id="kode_user"/>
							<div class="form-group">
                            	<label for="perihal" class="col-sm-3 control-label">Tahun</label>
                            <div class="col-sm-3">
                                <select class="form-control" name="tahun" id="tahun"/>
                                <option value="">Pilih Tahun</option>
								<?php
                                    $tahun=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT distinct(tahun) FROM tb_tahun where tahun='".$_SESSION['tahun']."' order by tahun");
                                    while($array_tahun=mysqli_fetch_array($tahun)){
                                      echo "<option value=\"$array_tahun[tahun]\">$array_tahun[tahun]</option>\n";
                                    }
                                ?>
                                </select>
                            </div>
						</form>
                  </div>
               </div>
			<div id="tabel_range"></div>
<script>
 $('select[id=tahun]').change(function(){
  get_ambildata();
 });

  function get_ambildata(){
	  //alert('masuk');
  //var a = $('#cabang').val();
  var tahun = $('#tahun').val();
  var kode_user = $('#kode_user').val();

  $.ajax({
   type: 'POST',
   url: "modul/mod_keuangan/get_data.php",
   data : "tahun="+tahun+"&kode_user="+kode_user,
   success: function(info) {
    $("#tabel_range").html(info);   }
  });
  return false;
 }
</script>

<?PHP
	}else{
		echo"<h1>404 Error Page</h1>";
	}
