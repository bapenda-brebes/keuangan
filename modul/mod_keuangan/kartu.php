<?php
//print_r($_SESSION);
$tahun=$_SESSION['tahun'];
?>
        <div class="box box-solid box-danger">
          <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-pencil"></i> Cetak Kartu Kendali Tahun <?php echo $tahun;?></h3>
                <div class="box-tools pull-right">
                    <div class="box-tools pull-right">
                          <!--<a data-toggle="modal" data-target="#kp2" title="Export Excel"><button type="button" class="btn btn-info"><i class="fa fa-file-excel-o"></i> Export Excel</button></a>-->
                    </div>    
                </div>
          </div><!-- /.box-header -->
            <form enctype="multipart/form-data" class="form-horizontal" method="post" name="form" action="cetakkartukeuangan.php" target="_blank"/>
            <input type="hidden" id="tahun" name="tahun" value="<?php echo $tahun;?>" />
                <div class="row">
                    <div class="col-md-12">
                        <div class="box-body">
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-2 control-label">Kegiatan</label>
                              <div class="col-sm-10">
                                  <select class="form-control" name="kdkegiatan" id="kdkegiatan"/>
                                  <option value="">-- Pilih Kegiatan --</option>
                                      <?php
                                          $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM jenisgu2 where tahun='".$tahun."' group by kdkegiatan order by kdkegiatan");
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
                      <div class="col-sm-1">
                          <button type="submit" class="btn btn-success pull-left"><i class="fa fa-print"></i> Cetak &nbsp;<i class="fa fa-file-excel-o"></i> Export Excel</button> 
                      </div>
                </div>       	
              </div><!-- /.box-footer -->
            </form>                            
		</div>            

        <div class="modal fade" id="kp2" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        Export Excell Kartu Kendali
                    </div>
                            <!-- Form inside modal -->
                    <form enctype="multipart/form-data" class="form-horizontal" method="post" name="form" action="ekspor-excel.php" target="_blank"/>
                    <input type="hidden" id="tahun" name="tahun" value="<?php echo $tahun;?>" />
                        <div class="row">
                            <div class="col-md-12">
                                <div class="box-body">
                                    <div class="form-group">
                                      <label for="inputEmail3" class="col-sm-2 control-label">Kegiatan</label>
                                      <div class="col-sm-10">
                                          <select class="form-control" name="kdkegiatanekspor" id="kdkegiatanekspor"/>
                                          <option value="">-- Pilih Kegiatan --</option>
                                              <?php
                                                  $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM jenisgu2 where tahun='".$tahun."' group by kdkegiatan order by kdkegiatan");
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
                                            <select class="form-control" name="kdsubkegiatanekspor" id="kdsubkegiatanekspor"/>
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
                                            <input type="text" name="tgldari2" class="form-control" id="tgldari2" value="<?php echo '01-01-'.$tahun;?>"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="perihal" class="col-sm-2 control-label">Sampai Periode</label>
                                        <div class="col-sm-10">
                                            <input type="text" name="tglsampai2" class="form-control" id="tglsampai2" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                      <label for="inputPassword3" class="col-sm-2 control-label">Status</label>
                                      <div class="col-sm-10">
                                          <select class="form-control" name="status" id="status"/>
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
                              <div class="col-sm-1">
                                  <button type="submit" class="btn btn-success pull-left">Cetak <i class="fa fa-print"></i></button> 
                              </div>
                        </div>       	
                      </div><!-- /.box-footer -->
                    </form>                            
                </div>
            </div>
        </div> 
        