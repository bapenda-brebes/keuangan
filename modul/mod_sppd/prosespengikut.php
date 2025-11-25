<?php
//print_r($_GET);
//$kode_user=$_SESSION['kode_user'];
//echo $kode_user;
?>
<HTML>
	<HEAD>
		
		<script type="text/javascript" language="javascript" >
			
			var dTable;
			// #example adalah id pada table
			$(document).ready(function() {
				dTable = $('#example').DataTable( {
					"bProcessing": true,
					"oLanguage": {
						"sProcessing": "<img src='img/loading.gif'>"
					},
					"bServerSide": true,
					"searching": false,
					"bJQueryUI": false,
					"responsive": true,
					"sAjaxSource": "modul/mod_jaga/serverSidekp.php", // Load Data
					"sServerMethod": "POST",
					"fnServerData": function ( sSource, aoData, fnCallback ) {
							aoData.push(
								{ "name": "table", "value": "<?php echo $_GET['nip'] ;?>" },
								{ "name": "sql", "value": "SELECT [nourut], [varCode], [varLocation]" }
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
					{ "orderable": false, "targets": 7, "searchable": true }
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
              <div class="box box-solid box-success">
                <div class="box-header">
                  <h3 class="box-title">Riwayat Kepangkatan</h3>
                    <div class="box-tools pull-right">
                        <button onClick="showModals()" class="btn btn-flat btn-info"><i class="fa fa-plus"></i> Pangkat</button>
                    </div>
                </div><!-- /.box-header -->
                <div class="box-body">
				    <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
						<thead>
                            <tr style="font-size:12px">
								<th><center>No</center></th>
								<th><center>Pejabat</center></th>
								<th><center>Gol</center></th>
								<th><center>No SK</center></th>
								<th><center>Tgl SK</center></th>
								<th><center>TMT SK</center></th>
								<th><center>Ms Kerja</center></th>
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
						<h4 class="modal-title" id="myModalLabel">Tambah Data</h4>
					</div>
					<div class="modal-body">
						<form class="form-horizontal" id="formUser">
							
							<input type="hidden" class="form-control" id="nourut" name="nourut">
							<input type="hidden" class="form-control" name="nip" value="<?php echo $_GET['nip'];?>">
							<input type="hidden" class="form-control" id="type" name="type">
							
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">Pejabat</label>
								<div class="col-sm-9">
                                    <select class="form-control" id="kd_pejabat" name="kd_pejabat"/>
                                    <?php
                                        $hasil21=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_rpangkat where nip='".$_GET['nip']."'"));
                                        $arrayskpd=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_pejabat order by kd_pejabat");
                                        while($array_skpd=mysqli_fetch_array($arrayskpd)){
                                        echo($array_skpd['kd_pejabat']==$hasil21['kd_pejabat'])?"<option value='$array_skpd[kd_pejabat]' selected>$array_skpd[pejabat]</option>":"<option value='$array_skpd[kd_pejabat]'>$array_skpd[pejabat]</option>";
                                        }
                                      ?>
                                    </select>
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">Golongan</label>
								<div class="col-sm-9">
                                      <select class="form-control" id="kd_gol" name="kd_gol"/>
                                      <?php
                                          $hasil211=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_rpangkat where nip='".$_GET['nip']."'"));
                                          $arrayskpd1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_gol order by KD_GOL");
                                          while($array_skpd1=mysqli_fetch_array($arrayskpd1)){
										  echo($array_skpd1['KD_GOL']==$hasil211['kd_gol'])?"<option value='$array_skpd1[KD_GOL]' selected>$array_skpd1[GOL]</option>":"<option value='$array_skpd1[KD_GOL]'>$array_skpd1[GOL]</option>";
                                          }
                                        ?>
                                      </select>
								</div>
							</div>
							<div class="form-group">
								<label for="nousul" class="col-sm-3 control-label">Nomor SK</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" id="nosk" name="nosk" autocomplete="off">
								</div>
							</div>
							<div class="form-group">
								<label for="tglusul" class="col-sm-3 control-label">Tanggal SK</label>
								<div class="col-sm-9">
									<input type="text" class="form-control"  id="tgl" name="tgl" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>
								</div>
							</div>
							<div class="form-group">
								<label for="tglusul" class="col-sm-3 control-label">Masa Kerja Tahun</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" id="msthn" name="msthn" autocomplete="off">
								</div>
							</div>
							<div class="form-group">
								<label for="tglusul" class="col-sm-3 control-label">Masa Kerja Bulan</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" id="msbln" name="msbln" autocomplete="off">
								</div>
							</div>
							<div class="form-group">
								<label for="tglusul" class="col-sm-3 control-label">TMT SK</label>
								<div class="col-sm-9">
									<input type="text" class="form-control"  id="tmt" name="tmt" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>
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
						url: "modul/mod_jaga/crudkp.php",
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
					$("#myModalLabel").html("Tambah Data");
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
				$("#kd_pejabat").val(data.kd_pejabat);				
				$("#kd_gol").val(data.kd_gol);
				$("#nosk").val(data.nosk);
				var tahun=data.tgl.substr(0,4)//2015
				var bulan=data.tgl.substr(5,2)//01-12
				var tanggal=data.tgl.substr(8,2)//01-31
				$("#tgl").val(tanggal+"-"+bulan+"-"+tahun);
				$("#msthn").val(data.msthn);
				$("#msbln").val(data.msbln);
				var tahun1=data.tmt.substr(0,4)//2015
				var bulan1=data.tmt.substr(5,2)//01-12
				var tanggal1=data.tmt.substr(8,2)//01-31
				$("#tmt").val(tanggal1+"-"+bulan1+"-"+tahun1);
				$("#myModals").modal("show");
			}
			
			//Submit Untuk Eksekusi Tambah/Edit/Hapus Data 
			function submitUser()
			{
				var formData = $("#formUser").serialize();
				waitingDialog.show();
				$.ajax({
					type: "POST",
					url: "modul/mod_jaga/crudkp.php",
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
					url: "modul/mod_jaga/crudkp.php",
					dataType: 'json',
					data: {nourut:nourut,type:"get"},
					success: function(data) {
						$("#removeWarning").show();
						$("#myModalLabel").html("Hapus Data");
						$("#nourut").val(data.nourut);
						$("#kd_pejabat").val(data.kd_pejabat).attr("disabled","true");
						$("#kd_gol").val(data.kd_gol).attr("disabled","true");
						$("#nosk").val(data.nosk).attr("disabled","true");
							var tahun=data.tgl.substr(0,4)//2015
							var bulan=data.tgl.substr(5,2)//01-12
							var tanggal=data.tgl.substr(8,2)//01-31
							$("#tgl").val(tanggal+"-"+bulan+"-"+tahun).attr("disabled","true");
						$("#msthn").val(data.msthn).attr("disabled","true");
						$("#msbln").val(data.msbln).attr("disabled","true");
							var tahun1=data.tmt.substr(0,4)//2015
							var bulan1=data.tmt.substr(5,2)//01-12
							var tanggal1=data.tmt.substr(8,2)//01-31
							$("#tmt").val(tanggal1+"-"+bulan1+"-"+tahun1).attr("disabled","true");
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
				$("#kd_pejabat").val("").removeAttr( "disabled" );
				$("#kd_gol").val("").removeAttr( "disabled" );
				$("#nosk").val("").removeAttr( "disabled" );
				$("#tgl").val("").removeAttr( "disabled" );
				$("#msthn").val("").removeAttr( "disabled" );
				$("#msbln").val("").removeAttr( "disabled" );
				$("#tmt").val("").removeAttr( "disabled" );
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