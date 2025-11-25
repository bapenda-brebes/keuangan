<?php
//print_r($_SESSION['tahun']);
$tahun=$_SESSION['tahun'];
?>
        <div class="box box-solid box-danger">
          <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-pencil"></i> Create Dokumen Per Tahun</h3>
          </div><!-- /.box-header -->
                <!-- form start -->
                <form class="form-horizontal" role="form" method="post" action="?modul=keuangan&file=ekspor">
                  <div class="box-body">
                    <div class="form-group">
                      <label for="inputPassword3" class="col-sm-2 control-label">Create Untuk Tahun</label>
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
                      <label for="inputPassword3" class="col-sm-2 control-label"></label>
        	              <div class="col-sm-2">
    	    	              <button type="submit" class="btn btn-success pull-left">Create <i class="fa fa-pencil"></i></button> 
						  </div>
                    </div>       	
                  </div><!-- /.box-footer -->
                </form>
         </div><!-- /.box -->
