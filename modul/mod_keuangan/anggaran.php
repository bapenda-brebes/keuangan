<?php
//print_r($_POST);
//$kdkegiatan=$_GET['kdkegiatan'];
//$kdsubkegiatan=$_GET['kdsubkegiatan'];
//$caritri1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri1) as jmltri1 FROM tb_dokumenpertahun where tahun='".$_SESSION['tahun']."'");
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
					"sAjaxSource": "modul/mod_keuangan/serverSideanggaran.php", // Load Data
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
              <div class="box box-solid box-info">
                <div class="box-header">
                  <h3 class="box-title"><i class="fa fa-book"></i> Anggaran Dokumen Tahun : <?php echo $_SESSION['tahun'];?></h3>
                    <div class="box-tools pull-right">
                        <div class="box-tools pull-right">
                        	<a data-toggle="modal" data-target="#kp2" title="Cetak Realisasi Per Bidang"><button type="button" class="btn btn-info"><i class="glyphicon glyphicon-print"></i> Cetak Realisasi Per Bidang</button></a>
                          	<a data-toggle="modal" data-target="#kp" title="Cetak Halaman Depan"><button type="button" class="btn btn-info"><i class="glyphicon glyphicon-print"></i> Cetak Dokumen</button></a>
                        </div>    
                    </div>
                </div><!-- /.box-header -->
                <div class="box-body">
				    <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
						<thead>
							<tr>
								<th><center>Kode Kegiatan</center></th>
								<th><center>Kode Sub Kegiatan</center></th>
								<th><center>Kode Belanja</center></th>
								<th><center>Triwulan 1</center></th>
								<th><center>Triwulan 2</center></th>
								<th><center>Triwulan 3</center></th>
								<th><center>Triwulan 4</center></th>
								<th><center>Jumlah</center></th>
						        <th style="width:100px;"><center>Action</center></th>
							</tr>
						</thead>
						<tbody>
						</tbody>
						<?php 
						$jmltri1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri1) as sumtri1 FROM tb_dokumenpertahun WHERE tahun='".$_SESSION['tahun']."'");
							$arraytri1=mysqli_fetch_array($jmltri1);
								$jmlarraytri1=$arraytri1['sumtri1'];

						$jmltri2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri2) as sumtri2 FROM tb_dokumenpertahun WHERE tahun='".$_SESSION['tahun']."'");
							$arraytri2=mysqli_fetch_array($jmltri2);
								$jmlarraytri2=$arraytri2['sumtri2'];
								
						$jmltri3=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri3) as sumtri3 FROM tb_dokumenpertahun WHERE tahun='".$_SESSION['tahun']."'");
							$arraytri3=mysqli_fetch_array($jmltri3);
								$jmlarraytri3=$arraytri3['sumtri3'];

						$jmltri4=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri4) as sumtri4 FROM tb_dokumenpertahun WHERE tahun='".$_SESSION['tahun']."'");
							$arraytri4=mysqli_fetch_array($jmltri4);
								$jmlarraytri4=$arraytri4['sumtri4'];

						$jumlahtotal=$jmlarraytri1+$jmlarraytri2+$jmlarraytri3+$jmlarraytri4;
						//$sisaup=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(penerimaan FROM tb_saldo order by tgl2 desc limit 1"));
								echo 'Pagu Anggaran : '.'<b>'.rupiah($jumlahtotal).'<br></b>';
								echo '<i>'.'<b>'.ucfirst(strtolower(terbilang($jumlahtotal))).' rupiah'.'</b>'.'</i>'.'<br>'.'<br>';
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
        <div class="modal fade" id="kp2" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        Cetak Dokumen
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="dokumen2.php" target="_blank">
                    <input type="hidden" id="tahun" name="tahun" value="<?php echo $_SESSION['tahun'];?>"/>
                    <div class="panel-body">
                        <div class="form-group">
                            <div class="col-sm-12">
	                        	<label>Cetak Realisasi Per Bidang Tahun</label> : <?php echo $_SESSION['tahun'];?>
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
        <div class="modal fade" id="kp" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        Cetak Dokumen
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="dokumen.php" target="_blank">
                    <input type="hidden" id="tahun" name="tahun" value="<?php echo $_SESSION['tahun'];?>"/>
                    <div class="panel-body">
                        <div class="form-group">
                            <div class="col-sm-12">
	                        	<label>Cetak Dokumen Tahun</label> : <?php echo $_SESSION['tahun'];?>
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

		<!-- Modal Popup -->
        <div class="modal fade" id="myModals" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title" id="myModalLabel">Sub Kegiatan</h4>
					</div>
					<div class="modal-body">
						
						<div class="alert alert-danger" role="alert" id="removeWarning">
							<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
							<span class="sr-only">Error:</span>
							Anda yakin ingin menghapus Sub Kegiatan ini .. ?
						</div>
						<br>
						<form class="form-horizontal" id="formUser">
							
							<input type="hidden" class="form-control" id="nourut" name="nourut">
							<input type="hidden" class="form-control" id="type" name="type">
							
							<div class="form-group">
								<label for="perihal" class="col-sm-2 control-label">Belanja</label>
								<div class="col-sm-10">
									<textarea type="text" class="form-control" id="belanja" name="belanja" rows="5"></textarea>
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-2 control-label">Triwulan 1</label>
								<div class="col-sm-10">
									<input type="text" class="form-control" id="tri1" name="tri1" style="text-align:right" autocomplete="off">
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-2 control-label">Triwulan 2</label>
								<div class="col-sm-10">
									<input type="text" class="form-control" id="tri2" name="tri2" style="text-align:right" autocomplete="off">
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-2 control-label">Triwulan 3</label>
								<div class="col-sm-10">
									<input type="text" class="form-control" id="tri3" name="tri3" style="text-align:right" autocomplete="off">
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-2 control-label">Triwulan 4</label>
								<div class="col-sm-10">
									<input type="text" class="form-control" id="tri4" name="tri4" style="text-align:right" autocomplete="off">
								</div>
							</div>
						</form>
						
					</div>
					<div class="modal-footer">
						<button type="button" onClick="submitUser()" class="btn btn-success" data-dismiss="modal">Ya</button>
						<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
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
						url: "modul/mod_keuangan/crudanggaran.php",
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
					$("#myModalLabel").html("Tambah Belanja");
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
				$("#belanja").val(data.belanja);
				$("#tri1").val(data.tri1);
				$("#tri2").val(data.tri2);
				$("#tri3").val(data.tri3);
				$("#tri4").val(data.tri4);
				$("#myModals").modal("show");
			}
			
			//Submit Untuk Eksekusi Tambah/Edit/Hapus Data 
			function submitUser()
			{
				var formData = $("#formUser").serialize();
				waitingDialog.show();
				$.ajax({
					type: "POST",
					url: "modul/mod_keuangan/crudanggaran.php",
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
					url: "modul/mod_keuangan/crudanggaran.php",
					dataType: 'json',
					data: {nourut:nourut,type:"get"},
					success: function(data) {
						$("#removeWarning").show();
						$("#myModalLabel").html("Hapus Data");
						$("#nourut").val(data.nourut);
						$("#belanja").val(data.belanja).attr("disabled","true");
						$("#tri1").val(data.tri1).attr("disabled","true");
						$("#tri2").val(data.tri2).attr("disabled","true");
						$("#tri3").val(data.tri3).attr("disabled","true");
						$("#tri4").val(data.tri4).attr("disabled","true");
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
				$("#belanja").val("").removeAttr( "disabled" );
				$("#tri1").val("").removeAttr( "disabled" );
				$("#tri2").val("").removeAttr( "disabled" );
				$("#tri3").val("").removeAttr( "disabled" );
				$("#tri4").val("").removeAttr( "disabled" );
			}
			
		var tri1 = document.getElementById('tri1');
		tri1.addEventListener('keyup', function(e)
		{
			tri1.value = formatRupiah(this.value);
		});
	
		var tri2 = document.getElementById('tri2');
		tri2.addEventListener('keyup', function(e)
		{
			tri2.value = formatRupiah(this.value);
		});

		var tri3 = document.getElementById('tri3');
		tri3.addEventListener('keyup', function(e)
		{
			tri3.value = formatRupiah(this.value);
		});

		var tri4 = document.getElementById('tri4');
		tri4.addEventListener('keyup', function(e)
		{
			tri4.value = formatRupiah(this.value);
		});

		/* Dengan Rupiah */
		var dengan_rupiah = document.getElementById('dengan-rupiah');
		dengan_rupiah.addEventListener('keyup', function(e)
		{
			dengan_rupiah.value = formatRupiah(this.value, 'Rp. ');
		});
		
		/* Fungsi */
		function formatRupiah(angka, prefix)
		{
			var number_string = angka.replace(/[^,\d]/g, '').toString(),
				split    = number_string.split(','),
				sisa     = split[0].length % 3,
				rupiah     = split[0].substr(0, sisa),
				ribuan     = split[0].substr(sisa).match(/\d{3}/gi);
				
			if (ribuan) {
				separator = sisa ? '.' : '';
				rupiah += separator + ribuan.join('.');
			}
			
			rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
			return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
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