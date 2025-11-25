<?php
//print_r($_SESSION['kode_user']);
$hakakses=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_hak_akses where kode_user='".$_SESSION['kode_user']."'"));
//echo $hakakses['kodebagian'];
?>
<section class="header">
  <ol class="breadcrumb">
    <li><a href="#"><i class="glyphicon glyphicon-user"></i> SPPD BAGIAN UMUM SETDA KABUPATEN BREBES</a></li>
  </ol>
</section>
        <div class="box box-solid box-info">
          <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-envelope"></i> Pilih Tahun Untuk Melihat Data SPPD</h3>
          </div><br/><!-- /.box-header -->
                <!-- form start -->
                <form class="form-horizontal" role="form" method="post" action="?modul=sppd&file=proses">
                  <div class="box-body">
                    <div class="form-group">
                      <label for="inputPassword3" class="col-sm-2 control-label">Pilih Tahun</label>
                      <div class="col-sm-2">
                          <select data-placeholder="Pilih Tahun ..." class="form-control select2" name="tahun" style="width:100%">
                            <?php
                                $tahun=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT distinct(tahun), kodebagian FROM tb_tahun where kodebagian='".$hakakses['kodebagian']."' order by tahun");
                                while($array_tahun=mysqli_fetch_array($tahun)){
                                  echo "<option value=\"$array_tahun[tahun]\">$array_tahun[tahun]</option>\n";
                                }
                            ?>
                        </select>
                      </div>
                    </div>
                  </div><!-- /.box-body -->
                  <div class="box-footer">
                     <button class="btn btn-primary pull-right" type="submit"  title="Lanjut">Lanjut <i class="fa fa-paper-plane"></i></button>
                  </div><!-- /.box-footer -->
                </form>
              </div><!-- /.box -->
