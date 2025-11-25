        <div class="box box-solid box-info">
          <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-envelope"></i> Pilih Tahun Untuk Melihat Rekap SPPD Per Bidang</h3>
          </div><br/><!-- /.box-header -->
                <!-- form start -->
                <form class="form-horizontal" role="form" method="post" action="cetakrekapbidang.php" target="_blank">
                  <div class="box-body">
                    <div class="form-group">
                      <label for="inputPassword3" class="col-sm-2 control-label">Pilih Tahun</label>
                      <div class="col-sm-2">
                          <select data-placeholder="Pilih Tahun ..." class="form-control select2" name="tahun" style="width:100%">
                            <?php
                                $tahun=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT distinct(tahun) FROM tb_tahun order by tahun");
                                while($array_tahun=mysqli_fetch_array($tahun)){
                                  echo "<option value=\"$array_tahun[tahun]\">$array_tahun[tahun]</option>\n";
                                }
                            ?>
                        </select>
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="inputPassword3" class="col-sm-2 control-label">Pilih Bagian</label>
                      <div class="col-sm-8">
                          <select data-placeholder="Pilih Bidang ..." class="form-control select2" name="bagian" style="width:100%">
                            <?php
                                $bidang=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_bagian order by kodebagian");
                                while($array_bidang=mysqli_fetch_array($bidang)){
                                  echo "<option value=\"$array_bidang[kodebagian]\">$array_bidang[bagian]</option>\n";
                                }
                            ?>
                        </select>
                      </div>
                    </div>
                  </div><!-- /.box-body -->
                  <div class="box-footer">
                     <a href="?modul=arsip&file=daftarsuratmasuk"><button class="btn btn-flat btn-primary pull-right" type="submit"  title="Lanjut">Lanjut <i class="fa fa-paper-plane"></i></button></a>
                  </div><!-- /.box-footer -->
                </form>
              </div><!-- /.box -->
