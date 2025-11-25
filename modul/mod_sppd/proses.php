<?php
//print_r($_SESSION);
$hakakses=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_hak_akses where kode_user='".$_SESSION['kode_user']."'"));
$kodebagian=$hakakses['kodebagian'];
//$hakakses['kodebagian'];
if(isset($_POST['tahun'])){
	$tahun_sppd=$_POST['tahun'];
}elseif(isset($_GET['tahun'])){
	$tahun_sppd=$_GET['tahun'];
}
$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_sppd where kodebagian2='$tahun_sppd$kodebagian'");
$jumlah_record=mysqli_num_rows($hitung);
$no=$jumlah_record;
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
					"sAjaxSource": "modul/mod_sppd/serverSide.php", // Load Data
					"sServerMethod": "POST",
					"fnServerData": function ( sSource, aoData, fnCallback ) {
							aoData.push(
								{ "name": "table", "value": "<?php echo $tahun_sppd ;?>" },
								{ "name": "table2", "value": "<?php echo $kodebagian;?>" }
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
					{ "orderable": false, "targets": 6, "searchable": false },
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
                  <h3 class="box-title"><i class="glyphicon glyphicon-user"></i> Data SPPD Tahun <?php echo $tahun_sppd;?></h3>
                    <div class="box-tools pull-right">
				        <a href="#"><button type="button" title="Back" class="btn btn-success">Jumlah Data : <?php echo $no;?></button></a>
				        <a href="?modul=sppd&file=inputsppd&tahun=<?php echo $tahun_sppd;?>"><button type="button" title="SPPD Baru" class="btn btn-info"><i class="fa fa-plus"></i> SPPD Baru</button></a>
                    </div>
                </div><!-- /.box-header -->
                <div class="box-body">
				    <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
						<thead>
							<tr style="font-family:Arial, Helvetica, sans-serif; font-size:12px">
                                <th><center>No</center></th>
                                <th width="160px"><center>Nama<br>NIP<br>Jabatan</center></th>
                                <th><center>Tujuan</center></th>
                                <th width="100px"><center>Pengikut</center></th>
                                <th><center>Kendaraan<br>Berangkat<br>Kembali</center></th>
                                <th><center>Maksud Perjalanan</center></th>
                                <th style="width:100px;"><center>Aksi</center></th>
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
						<h4 class="modal-title" id="myModalLabel">Hapus Data</h4>
					</div>
					<div class="modal-body">
						
						<div class="alert alert-danger" role="alert" id="removeWarning">
							<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
							<span class="sr-only">Error:</span>
							Anda yakin ingin menghapus Data ini .. ?
						</div>
						<br>
						<form class="form-horizontal" id="formUser">
							
							<input type="hidden" class="form-control" id="nomor" name="nomor">
							<input type="hidden" class="form-control" id="type" name="type">
							
							<div class="form-group">
								<label for="perihal" class="col-sm-2 control-label">NIP</label>
								<div class="col-sm-10">
									<input type="text" class="form-control" id="nip" name="nip"/>
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-2 control-label">Nama</label>
								<div class="col-sm-10">
									<input type="text" class="form-control" id="nama" name="nama"/>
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
			function showModals( nomor )
			{
				waitingDialog.show();
				clearModals();
				
				// Untuk Eksekusi Data Yang Ingin di Edit atau Di Hapus 
				if( nomor )
				{
					$.ajax({
						type: "POST",
						url: "modul/mod_sppd/crudhapuspengikut.php",
						dataType: 'json',
						data: {nomor:nomor, type:"get"},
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
					$("#myModalLabel").html("Tambah SKPD");
					$("#type").val("new"); 
					waitingDialog.hide();
				}
			}
			
			//Data Yang Ingin Di Tampilkan Pada Modal Ketika Di Edit 
			function setModalData( data )
			{
				$("#myModalLabel").html("Edit Data");
				$("#nomor").val(data.nomor);
				$("#type").val("edit");
				$("#nip").val(data.nip);
				$("#nama").val(data.nama);
				$("#myModals").modal("show");
			}
			
			//Submit Untuk Eksekusi Tambah/Edit/Hapus Data 
			function submitUser()
			{
				var formData = $("#formUser").serialize();
				waitingDialog.show();
				$.ajax({
					type: "POST",
					url: "modul/mod_sppd/crudhapuspengikut.php",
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
			function deleteUser( nomor )
			{
				waitingDialog.show();
				clearModals();
				$.ajax({
					type: "POST",
					url: "modul/mod_sppd/crudhapuspengikut.php",
					dataType: 'json',
					data: {nomor:nomor,type:"get"},
					success: function(data) {
						$("#removeWarning").show();
						$("#myModalLabel").html("Hapus Data");
						$("#nomor").val(data.nomor);
						$("#nip").val(data.nip).attr("disabled","true");
						$("#nama").val(data.nama).attr("disabled","true");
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
				$("#nomor").val("").removeAttr( "disabled" );
				$("#type").val("");
				$("#nip").val("").removeAttr( "disabled" );
				$("#nama").val("").removeAttr( "disabled" );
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