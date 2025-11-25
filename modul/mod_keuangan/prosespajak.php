<?php
//print_r($_SESSION);
//$hakakses=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_hak_akses where kode_user='".$_SESSION['kode_user']."'"));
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
					"sAjaxSource": "modul/mod_keuangan/serverSidepajak.php", // Load Data
					"sServerMethod": "POST",
						"fnServerData": function ( sSource, aoData, fnCallback ) {
								aoData.push(
									{ "name": "table", "value": "<?php echo $_SESSION['tahun'] ;?>" }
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
    <li><a href="#"><i class="glyphicon glyphicon-user"></i> KEUANGAN BKPSDMD KABUPATEN BREBES</a></li>
  </ol>
</section>
              <div class="box box-solid box-success">
                <div class="box-header">
                  <h3 class="box-title"><i class="glyphicon glyphicon-user"></i> Data Setoran Pajak</h3>
                    <div class="box-tools pull-right">
                        <button onClick="showModals()" class="btn btn-flat btn-default"><i class="fa fa-plus"></i> Setoran Pajak</button>
                    </div>
                </div><!-- /.box-header -->
                <div class="box-body">
				    <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
						<thead>
							<tr>
                                <th><center>Tanggal Validasi</center></th>
                                <th><center>Nomor Bukti</center></th>
                                <th><center>Uraian</center></th>
                                <th><center>Nominal</center></th>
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
						<h4 class="modal-title" id="myModalLabel">Tambah Nama PNS</h4>
					</div>
					<div class="modal-body">
						
						<form class="form-horizontal" id="formUser">
							
							<input type="hidden" class="form-control" id="nourut" name="nourut">
							<input type="hidden" class="form-control" id="type" name="type">
							
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-3 control-label">Tanggal Setor</label>
                              <div class="col-sm-9">
                                <input type="text" name="tglvalidasi" class="form-control" id="tglvalidasi" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask disabled/>
                              </div>
                            </div>                                    
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">Nomor A2/Bukti</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" id="nobukti" name="nobukti" autocomplete="off"/>
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">Uraian</label>
								<div class="col-sm-9">
									<textarea type="text" class="form-control" id="uraian" name="uraian" rows="4"></textarea>
								</div>
							</div>
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-3 control-label">Nominal</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="nominal" id="nominal" style="text-align:right" onKeyPress="return hanyaAngka(event)" autocomplete="off">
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
						url: "modul/mod_keuangan/crudpajak.php",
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
					$("#myModalLabel").html("Tambah PNS");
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
				var tahun=data.tglvalidasi.substr(0,4)//2015
				var bulan=data.tglvalidasi.substr(5,2)//01-12
				var tanggal=data.tglvalidasi.substr(8,2)//01-31
				$("#tglvalidasi").val(tanggal+"-"+bulan+"-"+tahun);
				$("#nobukti").val(data.nobukti);
				$("#uraian").val(data.uraian);
				$("#nominal").val(data.nominal);
				$("#myModals").modal("show");
			}
			
			//Submit Untuk Eksekusi Tambah/Edit/Hapus Data 
			function submitUser()
			{
				var formData = $("#formUser").serialize();
				waitingDialog.show();
				$.ajax({
					type: "POST",
					url: "modul/mod_keuangan/crudpajak.php",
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
					url: "modul/mod_keuangan/crudpajak.php",
					dataType: 'json',
					data: {nourut:nourut,type:"get"},
					success: function(data) {
						$("#removeWarning").show();
						$("#myModalLabel").html("Hapus Data");
						$("#nourut").val(data.nourut);
						var tahun=data.tglvalidasi.substr(0,4)//2015
						var bulan=data.tglvalidasi.substr(5,2)//01-12
						var tanggal=data.tglvalidasi.substr(8,2)//01-31
						$("#tglvalidasi").val(tanggal+"-"+bulan+"-"+tahun).attr("disabled","true");
						$("#nobukti").val(data.nobukti).attr("disabled","true");
						$("#uraian").val(data.uraian).attr("disabled","true");
						$("#nominal").val(data.nominal).attr("disabled","true");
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
				$("#tglvalidasi").val("").removeAttr( "disabled" );
				$("#nobukti").val("").removeAttr( "disabled" );
				$("#uraian").val("").removeAttr( "disabled" );
				$("#nominal").val("").removeAttr( "disabled" );
			}
			
		function hanyaAngka(evt) {
		  var charCode = (evt.which) ? evt.which : event.keyCode
		   if (charCode > 31 && (charCode < 48 || charCode > 57))
 
		    return false;
		  return true;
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