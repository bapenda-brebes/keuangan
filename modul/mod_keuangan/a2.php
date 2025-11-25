<?php
//print_r($_SESSION);
//$kode_user=$_SESSION['kode_user'];
//echo $kode_user;
?>
<HTML>
<HEAD>    
</HEAD>
<BODY>
<?php
//print_r($_SESSION);
$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where tahun='".$_SESSION['tahun']."' and kode_user='".$_SESSION['kode_user']."' and jenisbelanja='1'");
	$jumlah_record=mysqli_num_rows($hitung);
$hitung3=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where tahun='".$_SESSION['tahun']."' and kode_user='".$_SESSION['kode_user']."' and jenisbelanja='3'");
	$jumlah_record3=mysqli_num_rows($hitung3);
$hitung2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where tahun='".$_SESSION['tahun']."' and kode_user='".$_SESSION['kode_user']."' and jenisbelanja='2'");
	$jumlah_record2=mysqli_num_rows($hitung2);

?>

    <section class="content"><br><br>
      <!-- Small boxes (Stat box) -->
      <div class="row">
      	<div class="col-lg-2 col-xs-12"></div>
        <div class="col-lg-4 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
              <?php  $hasil=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_jenisbelanja where nourut='1'"));?>	
              <h3>Record : <?php echo $jumlah_record;?></h3>
              <p><?php echo $hasil['jenisbelanja'];?></p>
            </div>
            <a href="?modul=keuangan&file=dokumen2&keuangan=jenisa2&jenisbelanja=1" class="small-box-footer">Eksekusi <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div><!-- ./col -->

        <div class="col-lg-4 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-purple">
            <div class="inner">
              <?php  $hasil=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_jenisbelanja where nourut='2'"));?>	
              <h3>Record : <?php echo $jumlah_record2;?></h3>
              <p><?php echo $hasil['jenisbelanja'];?></p>
            </div>
            <a href="?modul=keuangan&file=dokumen2&keuangan=jenisa2&jenisbelanja=2" class="small-box-footer">Eksekusi <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div><!-- ./col -->

      </div><br><br>
      <div class="row">
      	<div class="col-lg-2 col-xs-12"></div>
        <div class="col-lg-4 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
              <?php  $hasil=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_jenisbelanja where nourut='3'"));?>	
              <h3>Record : <?php echo $jumlah_record3;?></h3>
              <p><?php echo $hasil['jenisbelanja'];?></p>
            </div>
            <a href="?modul=keuangan&file=dokumen2&keuangan=jenisa2&jenisbelanja=3" class="small-box-footer">Eksekusi <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div><!-- ./col -->

        <div class="col-lg-4 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
              <?php  $hasil=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_jenisbelanja where nourut='4'"));?>	
              <h3>REALISASI</h3>
              <p>ANGGARAN TAHUN <?php echo $_SESSION['tahun'];?></p>
            </div>
            <a data-toggle="modal" href="#kp" class="small-box-footer">View <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div><!-- ./col -->

      </div>
    </section>    
<!-- KELUAR -->
<div class="modal fade" id="keluar" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                </button>
                Anda Yakin Mau Keluar Dari Program Ini ?
            </div>
            <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                  <a href="logout.php"><button type="button" class="btn btn-success">Yes</button></a>
            </div>
        </div>
    </div>
</div>                              
	<!--modal Cetak A2-->
        <div class="modal fade" id="kp" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        Cetak Realisasi Anggaran Tahun <?php echo $_SESSION['tahun'];?>
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="dokumenbidang.php" target="_blank">
                    <input type="hidden" id="kdbidang" name="kdbidang" value="<?php echo $_SESSION['kodebagian'];?>" />
                    <input type="hidden" id="tahun" name="tahun" value="<?php echo $_SESSION['tahun'];?>" />
                    <div class="panel-body">
                        <div class="form-group">
                            <div class="col-sm-12">
	                        	<label>Cetak Realisasi Anggaran Tahun <?php echo $_SESSION['tahun'];?></label>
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
    
</BODY>
</HTML>