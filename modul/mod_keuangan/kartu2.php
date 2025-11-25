<?php
//print_r($_SESSION['tahun']);
$tahun=$_SESSION['tahun'];
$kodebagian=$_SESSION['kodebagian'];
$akses=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_hak_akses where tahun='".$_SESSION['tahun']."' and kodebagian='".$_SESSION['kodebagian']."'"));
?>
        <div class="box box-solid box-danger">
          <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-pencil"></i> Cetak Kartu Kendali Tahun <?php echo $tahun;?></h3>
          </div><!-- /.box-header -->
            <form enctype="multipart/form-data" class="form-horizontal" method="post" name="form" action="cetakkartukeuangan2.php" target="_blank"/>
            <input type="hidden" id="tahun" name="tahun" value="<?php echo $tahun;?>" />
            <input type="hidden" name="kodebagian" value="<?php echo $_SESSION['kodebagian'];?>"/>
                <div class="row">
                    <div class="col-md-12">
                        <div class="box-body">
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-2 control-label">Kegiatan</label>
                              <div class="col-sm-10">
                                  <select class="form-control" name="kdkegiatan" id="kdkegiatan"/>
                                  <option value="">-- Pilih Kegiatan --</option>
                                      <?php
                                          $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM jenisgu2 where tahun='".$tahun."' and kodebagian='".$kodebagian."' group by kdkegiatan order by kdkegiatan");
                                          while($array_jenis=mysqli_fetch_array($jenis)){
                                              $kegiatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kegiatan where kdkegiatan='".$array_jenis['kdkegiatan']."' order by kdkegiatan"));
                                            echo "<option value=\"$kegiatan[kdkegiatan]\">$kegiatan[kegiatan]</option>\n";
                                          }
                                      ?>
                                  </select>
                              </div>
                            </div>                                    
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-2 control-label">Sub Kegiatan</label>
                                <div class="col-sm-10">
                                    <select class="form-control" name="kdsubkegiatan" id="kdsubkegiatan"/>
                                    </select>
                                </div>
                            </div>
                            <!--<div class="form-group">
                              <label for="inputEmail3" class="col-sm-2 control-label">Belanja</label>
                                <div class="col-sm-10">
                                    <select class="form-control" name="kdbelanjakartu" id="kdbelanjakartu"/>
                                    </select>
                                </div>
                            </div>-->
                            <div class="form-group">
                                <label for="perihal" class="col-sm-2 control-label">Dari Periode</label>
                                <div class="col-sm-10">
                                    <input type="text" name="tgldari" class="form-control" id="tgldari" value="<?php echo '01-01-'.$tahun;?>"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="perihal" class="col-sm-2 control-label">Sampai Periode</label>
                                <div class="col-sm-10">
                                    <input type="text" name="tglsampai" class="form-control" id="tglsampai" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>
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

                        </div>
                    </div>
                </div>            
              <div class="box-footer">
                <div class="form-group">
                  <label for="inputPassword3" class="col-sm-2 control-label"></label>
                      <div class="col-sm-2">
                          <button type="submit" class="btn btn-success pull-left"><i class="fa fa-print"></i> Cetak &nbsp;<i class="fa fa-file-excel-o"></i> Export Excel</button>
                      </div>
                </div>       	
              </div><!-- /.box-footer -->

            </form>                            
		</div>            