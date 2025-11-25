<!DOCTYPE html>
<html>
<head>
		<script type="text/javascript" language="javascript" >
			
			var dTable;
			// #Example adalah id pada table
			$(document).ready(function() {
				dTable = $('#example').DataTable( {
					"bProcessing": true,
					//"bServerSide": true,
					"bJQueryUI": false,
					"responsive": true,
					//"sAjaxSource": "", // Load Data
					//"sServerMethod": "POST",
					"columnDefs": [
					{ "orderable": true, "targets": 0, "searchable": true },
					{ "orderable": true, "targets": 1, "searchable": true },
					{ "orderable": true, "targets": 2, "searchable": true },
					{ "orderable": true, "targets": 3, "searchable": true },
					{ "orderable": false, "targets": 4, "searchable": false }
					]
				} );
				
				$('#example').removeClass( 'display' ).addClass('table table-striped table-bordered');
				$('#example tfoot th').each( function () {
					
					//Agar kolom Action Tidak Ada Tombol Pencarian
					if( $(this).text() != "Action" ){
						var title = $('#example thead th').eq( $(this).index() ).text();
						$(this).html( '<input type="text" placeholder="Search '+title+'" class="form-control" />' );
					}
				} );
				
				// Untuk Pencarian, di kolom paling bawah
				/*dTable.columns().every( function () {
					var that = this;
					
					$( 'input', this.footer() ).on( 'keyup change', function () {
						that
						.search( this.value )
						.draw();
					} );
				} );*/
			} );
			
			
		</script>
</head>
<body class="skin-blue sidebar-mini">
<?php
//print_r($_POST);
$hakakses=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_hak_akses where kode_user='".$_SESSION['kode_user']."'"));
$kodebagian=$hakakses['kodebagian'];
//$hakakses['kodebagian'];
if(isset($_POST['tahun'])){
	$tahun_sppd=$_POST['tahun'];
}elseif(isset($_GET['tahun'])){
	$tahun_sppd=$_GET['tahun'];
}

?>
<!-- /form modal -->
<form  class="form-horizontal" name="f1" method="post" action="?modul=berkala&file=simpannomorgol1">
<section class="header">
  <ol class="breadcrumb">
    <li><a href="#"><i class="glyphicon glyphicon-user"></i> SPPD BAGIAN UMUM SETDA KABUPATEN BREBES</a></li>
  </ol>
</section>
<div class="box box-solid box-success">
  <div class="box-header">
    <h3 class="box-title"><i class="fa fa-user"></i> Data Lembur Tahun <?php echo $tahun_sppd;?></h3>
      <div class="box-tools pull-right">
          <a data-toggle="modal" data-target="#tambah"><button type="button" class="btn btn-success"><i class="fa fa-plus"></i> Judul Lembur</button></a>
      </div>
  </div><!-- /.box-header -->
  <div class="box-body">
      <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
           <thead>
            <tr style="font-size:12px">
              <th><center>Tambah Tanggal</center></th>
              <th><center>Tahun</center></th>
              <th><center>Judul Lembur</center></th>
              <th style="width:200px"><center>Tanggal Lembur</center></th>
              <th><center>Aksi</center></th>
             </tr> 
            </thead>
                  <?php
                  $no=1;
                  $hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_bantu where tahun='".$tahun_sppd."' and kodebagian='".$kodebagian."' order by noagenda desc");
                  while($baris_data=mysqli_fetch_array($hasil)){
                      ?>        
                      <tr style="font-size:12px">
                          <td><center><a data-toggle="modal" data-target="#<?php echo $baris_data['noagenda'];?>"><button type="button" class="btn btn-info btn-xs"><i class="fa fa-plus"></i> Tanggal</button></a></center></td>
                      
                          <td><?php echo $baris_data['tahun'];?></td>
                          <td><?php echo $baris_data['lembur'];?></td>
                          <td>
                          <?php
                              $hasil2=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_bantu_tanggal where tahun='$baris_data[tahun]' and noagenda='$baris_data[noagenda]' order by tanggal");
                              while($baris_data2=mysqli_fetch_array($hasil2)){
								  $hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_bantu_pengikut where nogabungan='$baris_data2[nogabungan]' and tgl_berangkat='$baris_data2[tanggal]'");
								  $jumlah_record=mysqli_num_rows($hitung);
								  $hitung2=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_bantu_tanggal where nogabungan='$baris_data2[nogabungan]'");
								  $jumlah_record2=mysqli_num_rows($hitung2);
								  ?>
                              <?php echo tgl_indonesia2($baris_data2['tanggal']);?>
                              <?php if($jumlah_record>0){?>
                              <a data-toggle="modal" data-target="#"><button type="button" class="btn btn-danger btn-xs" title="Hapus Tanggal" disabled><i class="fa fa-trash"></i> </button></a>
                              <?php }else{?>
                              <a data-toggle="modal" data-target="#<?php echo $baris_data2['tanggal'];?>AAA"><button type="button" class="btn btn-danger btn-xs" title="Hapus Tanggal"><i class="fa fa-trash"></i></button></a>
                              <?php }?>
                              <a href="?modul=sppd&file=pengikutlembur&nogabungan=<?php echo $baris_data2['nogabungan'];?>&tanggal=<?php echo $baris_data2['tanggal'];?>"><button title="Data PNS Lembur" type="button" class="btn btn-warning btn-xs"><i class="fa fa-plus"></i> PNS Lembur <span class="pull-right badge bg-green"><?php echo $jumlah_record;?></span></button></a><br/><br/>
                              <?php } ?>
                          </td>                                         
                          <td>
                          <?php if($jumlah_record>0){?>
                          <center><a data-toggle="modal" data-target="#<?php echo $baris_data['noagenda'];?>AAAA"><button type="button" class="btn btn-success btn-xs"><i class="fa fa-print"></i> </button></a>
                          <?php } else { ?>
                          <center><a data-toggle="modal" data-target="#<?php echo $baris_data['noagenda'];?>AAAA"><button type="button" class="btn btn-danger btn-xs" disabled><i class="fa fa-print"></i> </button></a>
                          <?php } ?>
						  
						  
                          <?php if($jumlah_record2>0){?>
                              <a data-toggle="modal" data-target="#"><button type="button" class="btn btn-danger btn-xs" disabled><i class="fa fa-check"></i> </button></a></center>
                          <?php } else { ?>
                              <a data-toggle="modal" data-target="#<?php echo $baris_data['noagenda'];?>AAA"><button type="button" class="btn btn-success btn-xs"><i class="fa fa-trash"></i> </button></a></center>
                          <?php } ?>
                          </td>
                      </tr>
                      <?php $no++; 
                      } 
                      ?>
      </table>
   </div>
</div>      
</form>
    <?PHP
    $hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_bantu_tanggal where tahun='$tahun_sppd' and kodebagian='$kodebagian' order by tanggal");
	while($baris_data=mysqli_fetch_array($hasil)){ 
    $carilembur=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_bantu where tahun='$tahun_sppd' and noagenda='$baris_data[noagenda]'"));
	?>	

        <!--modal hapus tanggal-->
        <div class="modal fade" id="<?php echo $baris_data['tanggal'];?>AAA" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Hapus Tanggal Lembur</h4>
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="?modul=sppd&file=hapustanggallembur">
                    <input type="hidden" value="<?php echo $baris_data['noagenda'];?>" name="noagenda">
                    <input type="hidden" value="<?php echo $baris_data['tahun'];?>" name="tahun">
                    <input type="hidden" value="<?php echo $baris_data['tanggal'];?>" name="tanggal">
                    <div class="panel-body">
                      <div class="form-group">	
                          <div class="col-sm-1"></div>	
                          <div style="left:inherit" class="col-sm-3">Tanggal</div>
                          <div class="col-sm-4">
                          <?php echo tgl_indonesia2($baris_data['tanggal']);?>
                          </div>
                      </div>          
                      <div class="form-group">	
                          <div class="col-sm-1"></div>	
                          <div style="left:inherit" class="col-sm-3">Judul Lembur</div>
                          <div class="col-sm-8">
                          <?php echo $carilembur['lembur'];?>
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

    <?PHP
    $hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_bantu where tahun='$tahun_sppd' order by noagenda");
	while($baris_data=mysqli_fetch_array($hasil)){ ?>

        <!--modal tambah tanggal-->
        <div class="modal fade" id="<?php echo $baris_data['noagenda'];?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Tambah Tanggal Lembur</h4>
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="?modul=sppd&file=simpantanggallembur">
                    <input type="hidden" value="<?php echo $baris_data['noagenda'];?>" name="noagenda">
                    <input type="hidden" value="<?php echo $baris_data['tahun'];?>" name="tahun">
                    <input type="hidden" value="<?php echo $kodebagian;?>" name="kodebagian">
                    <div class="panel-body">
                      <div class="form-group">	
                          <div style="left:inherit" class="col-sm-4">Rencana Tanggal Lembur</div>
                          <div class="col-sm-8">
                             <input type="text" name="tanggallembur" class="form-control" id="tanggallembur" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>              </div>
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
        <!--modal tambah judul lembur-->
        <div class="modal fade" id="tambah" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        Tambah Judul Lembur
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="?modul=sppd&file=simpanjudullembur">
                    <input type="hidden" value="<?php echo $tahun_sppd;?>" name="tahun">
                    <input type="hidden" value="<?php echo $kodebagian;?>" name="kodebagian">
                    <div class="panel-body">
                      <div class="form-group">	
                          <div style="left:inherit" class="col-sm-2">Judul Lembur</div>
                          <div class="col-sm-10">
                             <textarea type="text" rows="4" name="lembur" class="form-control"></textarea>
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

    <?PHP
    $hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_bantu where tahun='$tahun_sppd' order by noagenda");
	while($baris_data=mysqli_fetch_array($hasil)){ 
    //$carilembur=mysql_fetch_array(mysql_query("select * FROM tb_bantu where tahun='$tahun_sppd' and noagenda='$baris_data[noagenda]'"));
	?>	

        <!--modal hapus judul lembur-->
        <div class="modal fade" id="<?php echo $baris_data['noagenda'];?>AAA" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Hapus Judul Lembur</h4>
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="?modul=sppd&file=hapusjudullembur">
                    <input type="hidden" value="<?php echo $baris_data['noagenda'];?>" name="noagenda">
                    <input type="hidden" value="<?php echo $tahun_sppd;?>" name="tahun">
                    <div class="panel-body">
                      <div class="form-group">	
                          <div class="col-sm-1"></div>	
                          <div style="left:inherit" class="col-sm-3">Judul Lembur</div>
                          <div class="col-sm-8">
                          <?php echo $baris_data['lembur'];?>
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

    <?PHP
    $hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_bantu where tahun='$tahun_sppd' order by noagenda");
	while($baris_data=mysqli_fetch_array($hasil)){ 
    //$carilembur=mysql_fetch_array(mysql_query("select * FROM tb_bantu where tahun='$tahun_sppd' and noagenda='$baris_data[noagenda]'"));
	?>	

        <!--modal cetak lembur-->
        <div class="modal fade" id="<?php echo $baris_data['noagenda'];?>AAAA" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Cetak Lembur</h4>
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="cetaklembur.php" target="_blank">
                    <input type="hidden" value="<?php echo $baris_data['noagenda'];?>" name="noagenda">
                    <input type="hidden" value="<?php echo $baris_data['tahun'];?>" name="tahun">
                    <div class="panel-body">
                      <div class="form-group">	
                          <div class="col-sm-1"></div>	
                          <div style="left:inherit" class="col-sm-3">Judul Lembur</div>
                          <div class="col-sm-8">
                          <?php echo $baris_data['lembur'];?>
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
