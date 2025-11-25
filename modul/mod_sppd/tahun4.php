<?php
$hakakses=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_hak_akses where kode_user='".$_SESSION['kode_user']."'"));
$kodebagian=$hakakses['kodebagian'];
//echo $kodebagian;
?>
<section class="header">
  <ol class="breadcrumb">
    <li><a href="#"><i class="glyphicon glyphicon-user"></i> SPPD BAGIAN UMUM SETDA KABUPATEN BREBES</a></li>
  </ol>
</section>

        <div class="box box-solid box-info">
          <div class="box-header with-border">
            <h3 class="box-title"><i class="glyphicon glyphicon-user"></i> Input Lembur</h3>
          </div><br/><!-- /.box-header -->
                <!-- form start -->
                <form class="form-horizontal" role="form" method="post" action="?modul=sppd&file=daftarlembur">
                <input type="hidden" name="kodebagian" value="<?php echo $kodebagian;?>" />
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
                  </div><!-- /.box-body -->
                  <div class="box-footer">
                     <a href="?modul=arsip&file=daftarsuratkeluar"><button class="btn btn-flat btn-primary pull-right" type="submit"  title="Lanjut">Lanjut <i class="fa fa-paper-plane"></i></button></a>
                  </div><!-- /.box-footer -->
                </form>
              </div><!-- /.box -->
