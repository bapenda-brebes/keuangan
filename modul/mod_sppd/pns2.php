<?php
$hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_data order by kd_gol");
?>
<!DOCTYPE html>
<html>
<head>
		<script type="text/javascript" language="javascript" >
			
			var dTable;
			// #Example adalah id pada table
			$(document).ready(function() {
				dTable = $('#example').DataTable( {
					"bProcessing": true,
					"oLanguage": {
						"sProcessing": "<img src='img/loading.gif'>"
					},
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
					{ "orderable": true, "targets": 4, "searchable": true },
					{ "orderable": true, "targets": 5, "searchable": true },
					{ "orderable": false, "targets": 6, "searchable": false }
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
<body>
<div class="box box-solid box-success">
  <div class="box-header">
    <h3 class="box-title"><i class="fa fa-user"></i> Data PNS</h3>
      <div class="box-tools pull-right">
          <a data-toggle="modal" href="#baru" title="Simpan Data"><button type="button" class="btn btn-flat btn-success"><i class="fa fa-plus"></i> PNS</button></a>
      </div>
  </div><!-- /.box-header -->
  <div class="box-body">
      <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
	     <thead>
	      <tr>
            <th><center>No</center></th>
            <th><center>NIP</center></th>
            <th><center>Nama</center></th>
            <th><center>Gol</center></th>
            <th><center>Jabatan</center></th>
            <th><center>Eselon</center></th>
            <th><center>Tingkat</center></th>
            <th style="width:100px;"><center>Action</center></th>
           </tr> 
          </thead>
<?php
$no=1;
while($baris_data=mysqli_fetch_array($hasil)){
$cek_gol=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_gol where kd_gol='".$baris_data['kd_gol']."'"));
$cek_jabatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_jabatan where kd_jabatan='".$baris_data['kd_jabatan']."'"));
//$cek_pangkat=$cek_gol[KODE];
//echo $baris_data[E_04];
?>        
		<tr>
            <td align="center"><?php echo $no;?></td>
            <td><?php echo $baris_data['NIPBARU2'];?></td>
            <td><?php echo $baris_data['NAMA'];?></td>
            <td><?php echo $cek_gol['gol'];?></td>
            <td><?php echo $cek_jabatan['jabatan'];?></td>
            <td><?php echo $cek_jabatan['eselon'];?></td>
            <td><?php echo $cek_jabatan['tingkat'];?></td>
            <td><a data-toggle="modal" href="#baru2" title="Edit Data"><button type="button" class="btn btn-xs btn-success"><i class="fa fa-pencil"></i> Edit</button></a>
				<a data-toggle="modal" href="#baru3" title="Hapus Data"><button type="button" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i> Hapus</button></a>            
            </td>
            </tr>
	<?php $no++; 
	} 
//}
	?>
	</table>
    </div>
</div>    
<!-- /form modal -->
<div class="modal fade" id="baru" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                </button>
                Tambah PNS
            </div>
            <form  class="form-horizontal" name="postform" id="modal" method="post" action="?modul=sppd&file=simpanpns">
            <div class="panel-body">
                <div class="form-group">
                    <div class="col-sm-2">
                        NIP 
                    </div>    
                    <div class="col-sm-10">
		                <input type="text" class="form-control" placeholder="NIP PNS" name="nip" autocomplete="off"/>
                    </div>                                  
                </div>
                <div class="form-group">
                    <div class="col-sm-2">
                        Nama 
                    </div>    
                    <div class="col-sm-10">
		                <input type="text" class="form-control" placeholder="Nama PNS" name="nama" autocomplete="off"/>
                    </div>                                  
                </div>
                <div class="form-group">
                    <div class="col-sm-2">
                        Gol 
                    </div>    
                    <div class="col-sm-10">
                        <select class="form-control select2" name="kd_gol"/>
                        <option>Pilih</option>
							<?php
                                $gol=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_gol order by kd_gol");
                                while($array_gol=mysqli_fetch_array($gol)){
                                  echo "<option value=\"$array_gol[kd_gol]\">$array_gol[gol]</option>\n";
                                }
                            ?>
                        </select>
                    </div>       
                </div>                
                <div class="form-group">
                    <div class="col-sm-2">
                        Jabatan 
                    </div>    
                    <div class="col-sm-10">
		                <textarea rows="2" type="text" class="form-control" placeholder="Jabatan PNS" name="jabatan"></textarea>
                    </div>                                  
                </div>
                <div class="form-group">
                    <div class="col-sm-2">
                        Eselon 
                    </div>    
                    <div class="col-sm-10">
                        <select class="form-control select2" name="eselon"/>
	                        <option value="">Pilih</option>
	                        <option value="II/a">II/a</option>
	                        <option value="II/b">II/b</option>
	                        <option value="III/a">III/a</option>
	                        <option value="III/b">III/b</option>
	                        <option value="IV/a">IV/a</option>
	                        <option value="IV/b">IV/b</option>
	                        <option value="Non Eselon">Non Eselon</option>
                        </select>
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
$hasil2=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_data where NIPBARU2='".$_GET['NIPBARU2']."'");
while($baris_data2=mysqli_fetch_array($hasil2)){ ?>
<div class="modal fade" id="baru2" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                </button>
                Tambah PNS
            </div>
            <form  class="form-horizontal" name="postform" id="modal" method="post" action="?modul=sppd&file=simpanpns">
            <input type="text" value="<?php echo $baris_data2['NIPBARU2'];?>" name="nip">
            <div class="panel-body">
                <div class="form-group">
                    <div class="col-sm-2">
                        NIP 
                    </div>    
                    <div class="col-sm-10">
		                <input type="text" class="form-control" placeholder="NIP PNS" name="nip" autocomplete="off"/>
                    </div>                                  
                </div>
                <div class="form-group">
                    <div class="col-sm-2">
                        Nama 
                    </div>    
                    <div class="col-sm-10">
		                <input type="text" class="form-control" placeholder="Nama PNS" name="nama" autocomplete="off"/>
                    </div>                                  
                </div>
                <div class="form-group">
                    <div class="col-sm-2">
                        Gol 
                    </div>    
                    <div class="col-sm-10">
                        <select class="form-control select2" name="kd_gol"/>
                        <option>Pilih</option>
							<?php
                                $gol=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_gol order by kd_gol");
                                while($array_gol=mysqli_fetch_array($gol)){
                                  echo "<option value=\"$array_gol[kd_gol]\">$array_gol[gol]</option>\n";
                                }
                            ?>
                        </select>
                    </div>       
                </div>                
                <div class="form-group">
                    <div class="col-sm-2">
                        Jabatan 
                    </div>    
                    <div class="col-sm-10">
		                <textarea rows="2" type="text" class="form-control" placeholder="Jabatan PNS" name="jabatan"></textarea>
                    </div>                                  
                </div>
                <div class="form-group">
                    <div class="col-sm-2">
                        Eselon 
                    </div>    
                    <div class="col-sm-10">
                        <select class="form-control select2" name="eselon"/>
	                        <option value="">Pilih</option>
	                        <option value="II/a">II/a</option>
	                        <option value="II/b">II/b</option>
	                        <option value="III/a">III/a</option>
	                        <option value="III/b">III/b</option>
	                        <option value="IV/a">IV/a</option>
	                        <option value="IV/b">IV/b</option>
	                        <option value="Non Eselon">Non Eselon</option>
                        </select>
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
<?php } ?>
</body>
</html>