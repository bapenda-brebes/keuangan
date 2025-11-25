<?php
$level=$_SESSION['level'];
//echo $level;
//$hakakses1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_hak_akses where kode_user='".$_SESSION['kode_user']."'");
	//while($hakakses=mysqli_fetch_array($hakakses1)){

$hakakses=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_hak_akses where kode_user='".$_SESSION['kode_user']."'"));
//echo $hakakses['kodebagian'];
	//}
?>
<HTML>
	<HEAD>
		
		<script type="text/javascript" language="javascript" >
			
			var dTable;
			// #Example adalah id pada table
			$(document).ready(function() {
				dTable = $('#example').DataTable( {
					"bProcessing": true,
					"oLanguage": {
						"sProcessing": "<img src='img/loading.gif'>"
					},
					"bServerSide": true,
					"bJQueryUI": false,
					"responsive": true,
					"sAjaxSource": "modul/mod_sppd/serverSidepns.php", // Load Data
					"sServerMethod": "POST",
					"fnServerData": function ( sSource, aoData, fnCallback ) {
							aoData.push(
								{ "name": "table", "value": "<?php echo $hakakses['kodebagian'];?>" },
								{ "name": "table2", "value": "<?php echo $level;?>" }
								);
					
								$.ajax( {"dataType": 'json',
									 "type": "POST",
									 "url": sSource,
									 "data": aoData,
									 "success": fnCallback} );
						},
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
    <style>
	  .loading-circle {
	  display:    none;
	  position:   fixed;
	  z-index:    10000;
	  top:        0;
	  left:       0;
	  height:     100%;
	  width:      100%;
	  background: rgba( 255, 255, 255, .4 ) 
				  url('img/loading.gif') 
				  50% 50% 
				  no-repeat;
	  }
  	</style>
	</HEAD>
	<BODY>
<section class="header">
  <ol class="breadcrumb">
    <li><a href="#"><i class="glyphicon glyphicon-user"></i> SPPD BAGIAN UMUM SETDA KABUPATEN BREBES</a></li>
  </ol>
</section>
              <div class="box box-solid box-success">
                <div class="box-header">
                  <h3 class="box-title"><i class="glyphicon glyphicon-user"></i> Data PNS</h3>
                    <div class="box-tools pull-right">
                        <button onClick="showModals()" class="btn btn-flat btn-default"><i class="fa fa-plus"></i> Nama Orang</button>
                    </div>
                </div><!-- /.box-header -->
                <div class="box-body">
				    <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
						<thead>
							<tr>
                                <th><center>NIP</center></th>
                                <th><center>Nama</center></th>
                                <th><center>Gol</center></th>
                                <th><center>Jabatan</center></th>
                                <th><center>Eselon</center></th>
                                <th><center>Posisi</center></th>
                                <th style="width:100px;"><center>Action</center></th>
							</tr>
						</thead>
						<tbody>
						</tbody>
						<!--<tfoot>
							<th>Userid</th>
							<th>Real Name</th>
							<th>NPM</th>
							<th>KELAS</th>
					        <th style="width:100px;">Action</th>
						</tfoot>-->
					</table>
				</div>
			</div>                
		<!-- Modal Popup -->
        <div class="modal fade" id="myModals" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title" id="myModalLabel">Tambah Nama Orang</h4>
					</div>
					<div class="modal-body">
						
						<div class="alert alert-danger" role="alert" id="removeWarning">
							<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
							<span class="sr-only">Error:</span>
							Anda yakin ingin menghapus Orang ini .. ?
						</div>
						<br>
						<form class="form-horizontal" id="formUser">
							
							<input type="hidden" class="form-control" id="nourut" name="nourut">
							<input type="hidden" class="form-control" id="type" name="type">
							
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">NAMA</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" id="NAMA" name="NAMA"/>
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">NIP</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" id="NIPBARU2" name="NIPBARU2"/>
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">Gol</label>
								<div class="col-sm-9">
                                      <select class="form-control" id="kd_gol" name="kd_gol"/>
                                      <?php
                                          $hasil=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_data where NIPBARU2='".$_GET['NIPBARU2']."'"));
                                          $arrayskpd1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_gol order by kd_gol");
                                          while($array_skpd1=mysqli_fetch_array($arrayskpd1)){
										  echo($array_skpd1['KD_GOL']==$hasil['kd_gol'])?"<option value='$array_skpd1[kd_gol]' selected>$array_skpd1[gol]</option>":"<option value='$array_skpd1[kd_gol]'>$array_skpd1[gol]</option>";
                                          }
                                        ?>
                                      </select>
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">Jabatan</label>
								<div class="col-sm-9">
									<textarea rows="2" type="text" class="form-control" id="jabatan" name="jabatan"></textarea>
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">Eselon</label>
								<div class="col-sm-9">
                                      <select class="form-control" id="eselon" name="eselon"/>
										<option value="">Pilih</option>
										<option value="Bupati">Bupati</option>
										<option value="Wk Bupati">Wakil Bupati</option>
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
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">Bagian</label>
								<div class="col-sm-9">
                                      <select class="form-control" id="kodebagian" name="kodebagian"/>
                                      <?php
                                          $hasil=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_data where NIPBARU2='".$_GET['NIPBARU2']."'"));
                                          $arrayskpd1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_bagian order by kodebagian");
                                          while($array_skpd1=mysqli_fetch_array($arrayskpd1)){
										  echo($array_skpd1['kodebagian']==$hasil['kodebagian'])?"<option value='$array_skpd1[kodebagian]' selected>$array_skpd1[bagian]</option>":"<option value='$array_skpd1[kodebagian]'>$array_skpd1[bagian]</option>";
                                          }
                                        ?>
                                      </select>
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">Posisi</label>
								<div class="col-sm-9">
                                      <select class="form-control" id="posisi" name="posisi"/>
										<option value="">Pilih</option>
										<option value="Aktif">Aktif</option>
										<option value="Pasif">Pasif</option>
                                      </select>
								</div>
							</div>                            
						</form>
						
					</div>
					<div class="modal-footer">
						<button type="button" onClick="submitUser()" class="btn btn-flat btn-success" data-dismiss="modal">Ya</button>
						<button type="button" class="btn btn-flat btn-danger" data-dismiss="modal">Close</button>
					</div>
				</div>
			</div>
		</div>
		<script>
		
		    //Tampilkan Modal 
			function showModals( nourut )
			{
				waitingDialog.show();
				clearModals();
				
				// Untuk Eksekusi Data Yang Ingin di Edit atau Di Hapus 
				if( nourut )
				{
					$.ajax({
						type: "POST",
						url: "modul/mod_sppd/crudpns.php",
						dataType: 'json',
						data: {nourut:nourut, type:"get"},
						success: function(res) {
							waitingDialog.hide();
							setModalData( res );
						}
					});
				}
				// Untuk Tambahkan Data
				else
				{
					$("#myModals").modal("show");
					$("#myModalLabel").html("Tambah Nama Orang");
					$("#type").val("new"); 
					waitingDialog.hide();
				}
			}
			
			//Data Yang Ingin Di Tampilkan Pada Modal Ketika Di Edit 
			function setModalData( data )
			{
				$("#myModalLabel").html("Edit Data");
				$("#nourut").val(data.nourut);
				$("#type").val("edit");
				$("#NAMA").val(data.NAMA);
				$("#NIPBARU2").val(data.NIPBARU2);
				$("#kd_gol").val(data.kd_gol);
				$("#jabatan").val(data.jabatan);
				$("#eselon").val(data.eselon);
				$("#kodebagian").val(data.kodebagian);
				$("#posisi").val(data.posisi);
				$("#myModals").modal("show");
			}
			
			//Submit Untuk Eksekusi Tambah/Edit/Hapus Data 
			function submitUser()
			{
				var formData = $("#formUser").serialize();
				waitingDialog.show();
				$.ajax({
					type: "POST",
					url: "modul/mod_sppd/crudpns.php",
					dataType: 'json',
					data: formData,
					success: function(data) {
						dTable.ajax.reload(); // Untuk Reload Tables secara otomatis
						waitingDialog.hide();	
						//alert('masuk');
					}
				});
			}
			
			//Hapus Data
			function deleteUser( nourut )
			{
				waitingDialog.show();
				clearModals();
				$.ajax({
					type: "POST",
					url: "modul/mod_sppd/crudpns.php",
					dataType: 'json',
					data: {nourut:nourut,type:"get"},
					success: function(data) {
						$("#removeWarning").show();
						$("#myModalLabel").html("Hapus Data");
						$("#nourut").val(data.nourut);
						$("#NAMA").val(data.NAMA).attr("disabled","true");
						$("#NIPBARU2").val(data.NIPBARU2).attr("disabled","true");
						$("#kd_gol").val(data.kd_gol).attr("disabled","true");
						$("#jabatan").val(data.jabatan).attr("disabled","true");
						$("#eselon").val(data.eselon).attr("disabled","true");
						$("#kodebagian").val(data.kodebagian).attr("disabled","true");
						$("#posisi").val(data.posisi).attr("disabled","true");
						$("#type").val("delete");
						$("#myModals").modal("show");
						waitingDialog.hide();			
					}
				});
			}
			
			//Clear Modal atau menutup modal supaya tidak terjadi duplikat modal
			function clearModals()
			{
				$("#removeWarning").hide();
				$("#nourut").val("").removeAttr( "disabled" );
				$("#type").val("");
				$("#NAMA").val("").removeAttr( "disabled" );
				$("#NIPBARU2").val("").removeAttr( "disabled" );
				$("#kd_gol").val("").removeAttr( "disabled" );
				$("#jabatan").val("").removeAttr( "disabled" );
				$("#eselon").val("").removeAttr( "disabled" );
				$("#kodebagian").val("").removeAttr( "disabled" );
				$("#posisi").val("").removeAttr( "disabled" );
			}
			
		</script>
        <div class="loading-circle">
            <!-- Place at bottom of page -->
        </div>
        <script>
            $(document).on({
                ajaxStart : function() {
                    //$body.addClass("loading");    
                    timeOut = setTimeout(function() {
                        $('.loading-circle').fadeIn();
                    }, 200); // Waits for half a second before fading .modal in
                },
                ajaxStop : function() {
                    //$body.removeClass("loading"); 
                    clearTimeout(timeOut); // Cancels if request finished < .5 seconds
                    $('.loading-circle').fadeOut();
                },
    
            });
        </script>

	</BODY>
</HTML>