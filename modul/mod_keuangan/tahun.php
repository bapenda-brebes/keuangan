<?php
//print_r($_SESSION);
$tahun=$_SESSION['tahun'];
?>
<section class="header">
  <ol class="breadcrumb">
    <li><a href="#"><i class="glyphicon glyphicon-user"></i> KEUANGAN BKPSDMD KABUPATEN BREBES</a></li>
  </ol>
</section>
        <div class="box box-solid box-danger">
          <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-pencil"></i> Input Anggaran Dokumen Per Tahun</h3>
          </div><!-- /.box-header -->
                <!-- form start -->
                <form class="form-horizontal" role="form" method="post" action="?modul=keuangan&file=anggaran">
                  <div class="box-body">
                    <div class="form-group">
                      <label for="inputPassword3" class="col-sm-3 control-label">Anggaran Dokumen Per Tahun</label>
                      <div class="col-sm-2">
                          <select data-placeholder="Pilih Tahun ..." class="form-control select2" name="tahun" style="width:100%">
                            <?php
                                $tahun=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT distinct(tahun) FROM tb_tahun where tahun='".$tahun."'");
                                while($array_tahun=mysqli_fetch_array($tahun)){
                                  echo "<option value=\"$array_tahun[tahun]\">$array_tahun[tahun]</option>\n";
                                }
                            ?>
                        </select>
                      </div>
                    </div>
                  </div><!-- /.box-body -->
                  <div class="box-footer">
                    <div class="form-group">
        	              <div class="col-sm-12">
    	    	              <button type="submit" class="btn btn-success pull-right">View <i class="glyphicon glyphicon-search"></i></button> 
						  </div>
                    </div>       	
                  </div><!-- /.box-footer -->
                </form>
         </div><!-- /.box -->
