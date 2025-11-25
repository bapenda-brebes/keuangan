<?php
//print_r($_GET);
$hasilkode_user=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM userbkd where kode_user='".$_GET['kode_user']."'"));
?>
<!DOCTYPE html>
<html>
<head>
</head>
<body>
          <ol class="breadcrumb">
            <li><a href="?modul=sppd&content=user&file=user"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Hak Akses Username : <?php echo $hasilkode_user['username'];?></li>
          </ol>
<div class="box box-solid box-primary">
  <div class="box-header">
    <h3 class="box-title"><i class="glyphicon glyphicon-user"></i> Hak Akses Atas Nama : <?php echo $hasilkode_user['username'];?></h3>
    <div class="box-tools pull-right">
        <a href="?modul=sppd&content=user&file=user"><button type="button" title="Back" class="btn btn-primary"><i class="glyphicon glyphicon-arrow-left"></i> Kembali</button></a>
    </div>    
  </div><!-- /.box-header -->
  <div class="box-body">
    <table id="example2" class="table table-striped table-bordered" cellspacing="0" width="100%">
		<thead>
          <tr style="font-size:16px">
          	<th><center>Username</center></th>
          	<th><center>Bagian</center></th>
          	<th><center>Akasi</center></th>
          </tr>
        </thead>  
            <?php
            $cekdisposisi=mysqli_query($con, "SELECT * FROM tb_hak_akses where kode_user='".$_GET['kode_user']."' order by nourut");
                  while($cekdis=mysqli_fetch_array($cekdisposisi)){
					$hasilnama=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_bagian where kodebagian='".$cekdis['kodebagian']."'"));
                    ?>
                    <tr style="font-size:16px">
                    <td><?php echo $hasilkode_user['username'];?></td>
                    <td><?php echo $hasilnama['bagian'];?></td>
                    <td><center><a data-toggle="modal" data-target="#<?php echo $cekdis['nourut'];?>"><button type="button" class="btn btn-danger btn-xs"> Hapus</button></a></center>
                    </td>
                    </tr>
                <?php } ?>
      </table>
	</div>  
</div>    
    <?PHP
    $hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_hak_akses");
	while($baris_data=mysqli_fetch_array($hasil)){ 
		$bagian=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_bagian where kodebagian='".$baris_data['kodebagian']."'"));
		$username=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM userbkd where kode_user='".$baris_data['kode_user']."'"));
	?>
        <!--modal hapus-->
        <div class="modal fade" id="<?php echo $baris_data['nourut'];?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        Hapus Data
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="?modul=sppd&file=hapushakakses">
                    <input type="hidden" value="<?php echo $baris_data['nourut'];?>" name="nourut">
                    <input type="hidden" value="<?php echo $baris_data['kode_user'];?>" name="kode_user">
                    <div class="panel-body">
                        <div class="form-group">
                            <div class="col-sm-6">
                                Anda Yakin Hapus Hak Akses Kelas<br>  
                            	Username : <?php echo $username['username'];?><br>
                                Bagian : <?php echo $bagian['bagian'];?>
                            </div>                                  
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Yes</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    </div>
					</form>
				</div>
			</div>
		</div> 
        <?PHP } ?>

</body>
</html>