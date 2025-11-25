<?php
//print_r($_SESSION);
include'../../fungsi.php';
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
					"sAjaxSource": "modul/mod_keuangan/serverSidevalidasia2.php", // Load Data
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
              <div class="box box-solid box-info">
                <div class="box-header">
                  <h3 class="box-title"><i class="fa fa-book"></i> Validasi A2 Tahun : <?php echo $_SESSION['tahun'];?></h3>
                    <div class="box-tools pull-right">
                        <!--<div class="box-tools pull-right">
                          	<a data-toggle="modal" data-target="#kp2" title="Cetak BKU"><button type="button" class="btn btn-info"><i class="glyphicon glyphicon-print"></i> Cetak BKU</button></a>
                          	<a data-toggle="modal" data-target="#kp" title="Cetak Halaman Depan"><button type="button" class="btn btn-info"><i class="glyphicon glyphicon-print"></i> Eksekusi Gaji</button></a>
                        	<button onClick="showModals()" class="btn btn-flat btn-default"><i class="fa fa-plus"></i> Uang Masuk</button>
                        </div>-->    
                    </div>
                </div><!-- /.box-header -->
                <div class="box-body">
				    <table id="example" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%">
						<thead>
							<tr>
								<th><center>Nomor A2<br>Jenis GU</center></th>
								<th><center>Tgl A2<br/>Jenis Belanja</center></th>
								<th><center>Uraian</center></th>
								<th><center>Bidang<br>Nilai A2</center></th>
								<th><center>Tgl Validasi</center></th>
								<th><center>Status</center></th>
						        <th style="width:100px;"><center>Action</center></th>
							</tr>
						</thead>
						<tbody>
						</tbody>
						<?php 
							$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where status='Final' and tahun='".$_SESSION['tahun']."'");
								$jumlah_record=mysqli_num_rows($hitung);
						//$tba2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT  FROM tb_a2 where status='Final Eksekusi'"));
								echo '<span class="pull-left badge bg-red"><b><div style="color:#FFF">'.'JUMLAH DATA STATUS FINAL : '.$jumlah_record.'<br></b></span>';
							?>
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
	<!--modal Cetak A2-->
        <div class="modal fade" id="kp" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        Cetak BKU
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="bku.php" target="_blank">
                    <div class="panel-body">
                        <div class="form-group">
                            <label for="perihal" class="col-sm-3 control-label">Dari Tanggal</label>
                            <div class="col-sm-9">
                                <input type="text" name="tgldari" class="form-control" id="tgldari" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="perihal" class="col-sm-3 control-label">Sampai Tanggal</label>
                            <div class="col-sm-9">
                                <input type="text" name="tglsampai" class="form-control" id="tglsampai" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>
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

	<!--modal Cetak A2-->
        <div class="modal fade" id="kp2" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        Cetak Persyaratan Pengajuan SPM
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="spmls.php" target="_blank">
					<input type="hidden" class="form-control" id="nourut2" name="nourut2">
                    <div class="panel-body">
                        <div class="form-group">
                            <label for="perihal" class="col-sm-3 control-label">Nomor SPM</label>
                            <div class="col-sm-9">
                                <input type="text" name="nospm2" class="form-control" id="nospm2"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="perihal" class="col-sm-3 control-label">Tanggal SPM</label>
                            <div class="col-sm-9">
                                <input type="text" name="tglspm2" class="form-control" id="tglspm2" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Cetak</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    </div>
					</form>
				</div>
			</div>
		</div> 

		<!-- Modal Popup -->
        <div class="modal fade" id="myModals" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title" id="myModalLabel">Tambah Uang Masuk</h4>
					</div>
					<div class="modal-body">
						
						<div class="alert alert-danger" role="alert" id="removeWarning">
							<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
							<span class="sr-only">Error:</span>
							Anda yakin ingin menghapus Validasi A2 ini .. ?
						</div>
						<br>
						<form class="form-horizontal" id="formUser">
							
							<input type="hidden" class="form-control" id="nourut" name="nourut">
							<input type="hidden" class="form-control" id="kodegabungana2" name="kodegabungana2">
							<input type="hidden" class="form-control" id="type" name="type">
							
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">Tanggal Validasi A2</label>
								<div class="col-sm-9">
									<input type="text" name="tglvalidasi" class="form-control" id="tglvalidasi" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">Status</label>
								<div class="col-sm-9">
                                      <select class="form-control" id="status" name="status"/>
										<option value="Draft">Draft</option>
										<option value="Final">Final</option>
                                      </select>
								</div>
							</div>                            
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-3 control-label">Peruntukan</label>
                              <div class="col-sm-9">
                                  <select class="form-control" name="peruntukan" id="peruntukan"/>
                                  <option value="">-- Pilih Peruntukan --</option>
                                      <?php
                                          $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_peruntukan order by nourut");
                                          while($array_jenis=mysqli_fetch_array($jenis)){
                                            echo "<option value=\"$array_jenis[nourut]\">$array_jenis[peruntukan]</option>\n";
                                          }
                                      ?>
                                  </select>
                              </div>
                            </div>                                    
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-3 control-label">Jenis Belanja</label>
                              <div class="col-sm-9">
                                  <select class="form-control" name="jenisbelanja" id="jenisbelanja"/>
                                  <option value="">-- Pilih Jenis Belanja --</option>
                                      <?php
                                          $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_jenisbelanja where jenisbelanja!='KELUAR' order by nourut");
                                          while($array_jenis=mysqli_fetch_array($jenis)){
                                            echo "<option value=\"$array_jenis[nourut]\">$array_jenis[jenisbelanja]</option>\n";
                                          }
                                      ?>
                                  </select>
                              </div>
                            </div>                                    
						</form>
						
					</div>
					<div class="modal-footer">
						<button type="button" onClick="submitUser()" class="btn btn-success" data-dismiss="modal">Simpan</button>
						<button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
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
						url: "modul/mod_keuangan/crudvalidasia2.php",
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
					$("#myModalLabel").html("Tambah UP");
					$("#type").val("new"); 
					waitingDialog.hide();
				}
			}
			
			//Data Yang Ingin Di Tampilkan Pada Modal Ketika Di Edit 
			function setModalData( data )
			{
				$("#myModalLabel").html("Edit Data");
				$("#nourut").val(data.nourut);
				$("#kodegabungana2").val(data.kodegabungana2);
				$("#type").val("edit");
				var tahun1=data.tglvalidasi.substr(0,4)//2015
				var bulan1=data.tglvalidasi.substr(5,2)//01-12
				var tanggal1=data.tglvalidasi.substr(8,2)//01-31
				$("#tglvalidasi").val(tanggal1+"-"+bulan1+"-"+tahun1);
				$("#status").val(data.status);
				$("#peruntukan").val(data.peruntukan);
				$("#jenisbelanja").val(data.jenisbelanja);
				$("#myModals").modal("show");
			}
			
			//Submit Untuk Eksekusi Tambah/Edit/Hapus Data 
			function submitUser()
			{
				var formData = $("#formUser").serialize();
				waitingDialog.show();
				$.ajax({
					type: "POST",
					url: "modul/mod_keuangan/crudvalidasia2.php",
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
					url: "modul/mod_keuangan/crudvalidasia2.php",
					dataType: 'json',
					data: {nourut:nourut,type:"get"},
					success: function(data) {
						$("#removeWarning").show();
						$("#myModalLabel").html("Hapus Data");
						$("#nourut").val(data.nourut);
						$("#nobukti").val(data.nobukti).attr("disabled","true");
						$("#uraian").val(data.uraian).attr("disabled","true");
						$("#terima").val(data.terima).attr("disabled","true");
						$("#keluar").val(data.keluar).attr("disabled","true");
						var tahun=data.tgl.substr(0,4)//2015
						var bulan=data.tgl.substr(5,2)//01-12
						var tanggal=data.tgl.substr(8,2)//01-31
						$("#tgl").val(tanggal+"-"+bulan+"-"+tahun).attr("disabled","true");
						var tahun1=data.tglvalidasi.substr(0,4)//2015
						var bulan1=data.tglvalidasi.substr(5,2)//01-12
						var tanggal1=data.tglvalidasi.substr(8,2)//01-31
						$("#tglvalidasi").val(tanggal1+"-"+bulan1+"-"+tahun1).attr("disabled","true");
						$("#status").val(data.status).attr("disabled","true");
						$("#peruntukan").val(data.peruntukan).attr("disabled","true");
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
				$("#kodegabungana2").val("").removeAttr( "disabled" );
				$("#type").val("");
				$("#tgl").val("").removeAttr( "disabled" );
				$("#nobukti").val("").removeAttr( "disabled" );
				$("#uraian").val("").removeAttr( "disabled" );
				$("#terima").val("").removeAttr( "disabled" );
				$("#keluar").val("").removeAttr( "disabled" );
				$("#tglstatus").val("").removeAttr( "disabled" );
				$("#status").val("").removeAttr( "disabled" );
				$("#peruntukan").val("").removeAttr( "disabled" );
				$("#jenisbelanja").val("").removeAttr( "disabled" );
			}
			
			function Tampil( nourut2, nospm2, tglspm2 )
			{
				waitingDialog.show();
				clearkp();
				$("#nourut2").val(nourut2);
				$("#nospm2").val(nospm2).attr("disabled","true");
				$("#tglspm2").val(tglspm2).attr("disabled","true");
				$("#kp2").modal("show");
				waitingDialog.hide();			
			}

			function clearkp()
			{
				$("#removeWarning").hide();
				$("#nourut2").val("").removeAttr( "disabled" );
				$("#type").val("");
				$("#nospm2").val("").removeAttr( "disabled" );
				$("#tglspm2").val("").removeAttr( "disabled" );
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