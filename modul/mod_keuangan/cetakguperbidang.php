<?php
//print_r($_SESSION);
$tahun=$_SESSION['tahun'];
?>
        <div class="box box-solid box-danger">
          <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-pencil"></i> Cetak GU Per Bidang Tahun <?php echo $tahun;?></h3>
          </div><!-- /.box-header -->
                <!-- form start -->
                <form class="form-horizontal" role="form" method="post" action="cetakguperbidang.php" target="_blank">
                <input type="hidden" name="tahun" value="<?php echo $tahun;?>"/>
                  <div class="box-body"><br />
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-2 control-label">Bidang</label>
                          <div class="col-sm-10">
                              <select class="form-control select2" name="kodebagian" id="kodebagian"/>
                              <option value="">-- Pilih Bidang --</option>
                                  <?php
                                      $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_bagian where kodebagian='".$_SESSION['kodebagian']."'");
                                      while($array_jenis=mysqli_fetch_array($jenis)){
                                        echo "<option value=\"$array_jenis[kodebagian]\">$array_jenis[bagian]</option>\n";
                                      }
                                  ?>
                              </select>
                          </div>
                        </div>                                    
                    <div class="form-group">
                      <label for="inputPassword3" class="col-sm-2 control-label">Peruntukan</label>
                      <div class="col-sm-10">
                          <select class="form-control select2" name="peruntukan" id="peruntukan"/>
                          <option value="">-- Pilih Jenis Peruntukan --</option>
                              <?php
                                  $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_peruntukan order by nourut");
                                  while($array_jenis=mysqli_fetch_array($jenis)){
                                    echo "<option value=\"$array_jenis[nourut]\">$array_jenis[peruntukan]</option>\n";
                                  }
                              ?>
                          </select>
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="inputPassword3" class="col-sm-2 control-label">Status</label>
                      <div class="col-sm-10">
                          <select class="form-control select2" name="status" id="status"/>
                          <option value="">-- Pilih Jenis Status --</option>
                          <option value="Final">Final</option>
                          <option value="Draft">Draft</option>
                          </select>
                      </div>
                    </div>
                  </div><!-- /.box-body -->
                  <div class="box-footer">
                    <div class="form-group">
                      <label for="inputPassword3" class="col-sm-2 control-label"></label>
        	              <div class="col-sm-2">
    	    	              <button type="submit" class="btn btn-success pull-left">Cetak <i class="fa fa-print"></i></button> 
						  </div>
                    </div>       	
                  </div><!-- /.box-footer -->
                </form>
         </div><!-- /.box -->
