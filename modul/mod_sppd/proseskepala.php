<?php
$hakakses=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_hak_akses where kode_user='".$_SESSION['kode_user']."'"));
//echo $hakakses['kodebagian'];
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
					"sAjaxSource": "modul/mod_sppd/serverSidekepala.php", // Load Data
					"sServerMethod": "POST",
					"fnServerData": function ( sSource, aoData, fnCallback ) {
							aoData.push(
								{ "name": "table", "value": "<?php echo $hakakses['kodebagian'];?>" }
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
					{ "orderable": true, "targets": 6, "searchable": true },
					{ "orderable": true, "targets": 7, "searchable": true },
					{ "orderable": false, "targets": 8, "searchable": false }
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
                  <h3 class="box-title"><i class="glyphicon glyphicon-user"></i> Data Nama Kepala</h3>
                    <div class="box-tools pull-right">
                        <button onClick="showModals()" class="btn btn-flat btn-default"><i class="fa fa-plus"></i> Nama Pejabat</button>
                    </div>
                </div><!-- /.box-header -->
                <div class="box-body">
				    <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
						<thead>
							<tr>
                                <th><center>Tahun</center></th>
                                <th><center>NIP</center></th>
                                <th><center>Nama Kepala</center></th>
                                <th><center>Pangkat/Gol.Ruang</center></th>
                                <th><center>Bagian</center></th>
                                <th><center>Jabatan</center></th>
                                <th><center>Jabatan Sebenarnya</center></th>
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
						<h4 class="modal-title" id="myModalLabel">Tambah Nama Kepala</h4>
					</div>
					<div class="modal-body">
						
						<form class="form-horizontal" id="formUser">
							
							<input type="hidden" class="form-control" id="nourut" name="nourut">
							<input type="hidden" class="form-control" id="type" name="type">
							<input type="hidden" class="form-control" id="kodebagian" name="kodebagian" value="<?php echo $hakakses['kodebagian'];?>">
							
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">Tahun</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" id="tahun" name="tahun"/>
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">NIP</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" id="nomor" name="nomor"/>
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">Nama</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" id="bupati" name="bupati"/>
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">Pangkat</label>
								<div class="col-sm-9">
									<input rows="2" type="text" class="form-control" id="pangkat" name="pangkat"/>
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">Jabatan</label>
								<div class="col-sm-9">
									<textarea rows="2" type="text" class="form-control" id="jabatan" name="jabatan"></textarea>
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">Jabatan Sebenarnya</label>
								<div class="col-sm-9">
									<textarea rows="2" type="text" class="form-control" id="jabatan2" name="jabatan2"></textarea>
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
						url: "modul/mod_sppd/crudkepala.php",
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
					$("#myModalLabel").html("Tambah Nama Pejabat");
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
				$("#tahun").val(data.tahun);
				$("#nomor").val(data.nomor);
				$("#bupati").val(data.bupati);
				$("#pangkat").val(data.pangkat);
				$("#jabatan").val(data.jabatan);
				$("#jabatan2").val(data.jabatan2);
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
					url: "modul/mod_sppd/crudkepala.php",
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
					url: "modul/mod_sppd/crudkepala.php",
					dataType: 'json',
					data: {nourut:nourut,type:"get"},
					success: function(data) {
						$("#removeWarning").show();
						$("#myModalLabel").html("Hapus Data");
						$("#nourut").val(data.nourut);
						$("#tahun").val(data.tahun).attr("disabled","true");
						$("#nomor").val(data.nomor).attr("disabled","true");
						$("#bupati").val(data.bupati).attr("disabled","true");
						$("#pangkat").val(data.pangkat).attr("disabled","true");
						$("#jabatan").val(data.jabatan).attr("disabled","true");
						$("#jabatan2").val(data.jabatan2).attr("disabled","true");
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
				$("#tahun").val("").removeAttr( "disabled" );
				$("#nomor").val("").removeAttr( "disabled" );
				$("#bupati").val("").removeAttr( "disabled" );
				$("#pangkat").val("").removeAttr( "disabled" );
				$("#jabatan").val("").removeAttr( "disabled" );
				$("#jabatan2").val("").removeAttr( "disabled" );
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