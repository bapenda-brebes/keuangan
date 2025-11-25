<?php
//print_r($_SESSION);
include'../../fungsi.php';
ini_set('max_execution_time',300);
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
					"sAjaxSource": "modul/mod_keuangan/serverSideup.php", // Load Data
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
                  <h3 class="box-title"><i class="fa fa-book"></i> Uang Persediaan Tahun : <?php echo $_SESSION['tahun'];?></h3>
                    <div class="box-tools pull-right">
                        <div class="box-tools pull-right">
                          	<a data-toggle="modal" data-target="#kp4" title="Cetak BKU"><button type="button" class="btn btn-flat btn-default"><i class="glyphicon glyphicon-print"></i> Cetak Pajak Disetor</button></a>
                          	<a data-toggle="modal" data-target="#kp3" title="Cetak BKU"><button type="button" class="btn btn-flat btn-default"><i class="glyphicon glyphicon-print"></i> Cetak BKU</button></a>
                          	<!--<a data-toggle="modal" data-target="#kp" title="Eksekusi LS"><button type="button" class="btn btn-flat btn-default"><i class="glyphicon glyphicon-check"></i> Eksekusi LS</button></a>-->
                        	<button onClick="showModals()" class="btn btn-flat btn-default"><i class="fa fa-plus"></i> UP dan Setoran Pajak</button>
                        </div>    
                    </div>
                </div><!-- /.box-header -->
                <div class="box-body">
				    <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
						<thead>
							<tr>
								<th><center>Tanggal</center></th>
								<th><center>No Bukti</center></th>
								<th><center>Uraian</center></th>
								<th><center>Penerimaan</center></th>
								<th><center>Pengeluaran</center></th>
								<th><center>Saldo</center></th>
						        <th style="width:150px;"><center>Action</center></th>
							</tr>
						</thead>
						<tbody>
						</tbody>
						<?php 
						//coding asli
						/*$sumsisaup=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(terima) as sumpenerimaan FROM tb_bku WHERE tahun='".$_SESSION['tahun']."'");
							$sumarraysisaup=mysqli_fetch_array($sumsisaup);
								$jmlsisaup=$sumarraysisaup['sumpenerimaan'];
								
						$sumjmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga FROM jenisgu WHERE tahun='".$_SESSION['tahun']."' and jenisbelanja='3'");
							$sumarrayjmlharga=mysqli_fetch_array($sumjmlharga);
								$jmlharga=$sumarrayjmlharga['sumjmlharga'];		
						$sisauptahun=$jmlsisaup-$jmlharga;*/								
						
						$sisaup=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_saldo order by nourut desc limit 1"));
								echo 'Sisa Uang Persediaan : '.'<b>'.rupiah($sisaup['saldo']).'<br></b>';
								echo '<i>'.'<b>'.ucfirst(strtolower(terbilang($sisaup['saldo']))).' rupiah'.'</b>'.'</i>'.'<br>';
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
        <div class="modal fade" id="kp4" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        Cetak Pajak Disetor
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="cetakpajakdisetor.php" target="_blank">
                    <div class="panel-body">
                        <div class="form-group">
                            <label for="perihal" class="col-sm-3 control-label">Dari Tanggal</label>
                            <div class="col-sm-9">
                                <input type="text" name="tgldari4" class="form-control" id="tgldari4" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="perihal" class="col-sm-3 control-label">Sampai Tanggal</label>
                            <div class="col-sm-9">
                                <input type="text" name="tglsampai4" class="form-control" id="tglsampai4" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>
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
        <div class="modal fade" id="kp3" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        Cetak Buku Kas Umum Bulan
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="cetakbku.php" target="_blank">
                    <div class="panel-body">
                        <div class="form-group">
                            <label for="perihal" class="col-sm-3 control-label">Dari Tanggal</label>
                            <div class="col-sm-9">
                                <input type="text" name="tgldari3" class="form-control" id="tgldari3" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="perihal" class="col-sm-3 control-label">Sampai Tanggal</label>
                            <div class="col-sm-9">
                                <input type="text" name="tglsampai3" class="form-control" id="tglsampai3" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>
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
        <div class="modal fade" id="kp" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        Eksekusi Belanja Langsung
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="?modul=keuangan&file=bku">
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
                        Eksekusi BKU
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="?modul=keuangan&file=bku_asli">
					<input type="hidden" class="form-control" id="nourut2" name="nourut2">
                    <div class="panel-body">
                        <div class="form-group">
                            <label for="perihal" class="col-sm-3 control-label">Dari Tanggal</label>
                            <div class="col-sm-9">
                                <input type="text" name="tgldari2" class="form-control" id="tgldari2" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="perihal" class="col-sm-3 control-label">Sampai Tanggal</label>
                            <div class="col-sm-9">
                                <input type="text" name="tglsampai2" class="form-control" id="tglsampai2" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>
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
						<h4 class="modal-title" id="myModalLabel">Tambah Uang Persediaan</h4>
					</div>
					<div class="modal-body">
						
						<div class="alert alert-danger" role="alert" id="removeWarning">
							<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
							<span class="sr-only">Error:</span>
							Anda yakin ingin menghapus Uang Persediaan ini .. ?
						</div>
						<br>
						<form class="form-horizontal" id="formUser">
							
							<input type="hidden" class="form-control" id="nourut" name="nourut">
							<input type="hidden" class="form-control" id="type" name="type">
                            <input type="hidden" class="form-control" id="tahun" name="tahun" value="<?php echo $_SESSION['tahun'] ;?>">
							
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">Tanggal</label>
								<div class="col-sm-9">
									<input type="text" name="tglvalidasi" class="form-control" id="tglvalidasi" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>
								</div>
							</div>
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-3 control-label">No Bukti</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="nomora2" id="nomora2" autocomplete="off">
                                </div>    
                            </div>

                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-3 control-label">Uraian</label>
                                <div class="col-sm-9">
                                    <textarea type="text" class="form-control" name="keperluan" id="keperluan" rows="5"></textarea>
                                </div>    
                            </div>

                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-3 control-label">Penerimaan</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="terima" id="terima" style="text-align:right" onKeyPress="return hanyaAngka(event)" onKeyUp="sum2();" autocomplete="off">
                                </div>    
                            </div>

                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-3 control-label">Pengeluaran</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="keluar" id="keluar" style="text-align:right" onKeyPress="return hanyaAngka(event)" autocomplete="off">
                                </div>    
                            </div>
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-3 control-label">Khusus Tambah UP</label>
                              <div class="col-sm-9">
                                  <select class="form-control" name="peruntukan" id="peruntukan"/>
                                  <option value="">-- Pilih Peruntukan --</option>
                                      <?php
                                          $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_peruntukan order by nourut");
                                          while($array_jenis=mysqli_fetch_array($jenis)){
											  //$tgldpa=tgl_indonesia($array_jenis['tgldpa']);
                                            echo "<option value=\"$array_jenis[nourut]\">$array_jenis[peruntukan]</option>\n";
                                          }
                                      ?>
                                  </select>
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
						url: "modul/mod_keuangan/crudup.php",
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
					$("#myModalLabel").html("Tambah UP Atau Setoran Pajak");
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
				var tahun1=data.tglvalidasi.substr(0,4)//2015
				var bulan1=data.tglvalidasi.substr(5,2)//01-12
				var tanggal1=data.tglvalidasi.substr(8,2)//01-31
				$("#tglvalidasi").val(tanggal1+"-"+bulan1+"-"+tahun1);
				$("#nomora2").val(data.nomora2);
				$("#keperluan").val(data.keperluan);
				$("#terima").val(data.terima);
				$("#keluar").val(data.keluar);
				$("#peruntukan").val(data.peruntukan);
				$("#myModals").modal("show");
			}
			
			//Submit Untuk Eksekusi Tambah/Edit/Hapus Data 
			function submitUser()
			{
				var formData = $("#formUser").serialize();
				waitingDialog.show();
				$.ajax({
					type: "POST",
					url: "modul/mod_keuangan/crudup.php",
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
					url: "modul/mod_keuangan/crudup.php",
					dataType: 'json',
					data: {nourut:nourut,type:"get"},
					success: function(data) {
						$("#removeWarning").show();
						$("#myModalLabel").html("Hapus Data");
						$("#nourut").val(data.nourut);
						$("#tahun").val(data.tahun);
						$("#nomora2").val(data.nomora2).attr("disabled","true");
						$("#keperluan").val(data.keperluan).attr("disabled","true");
						$("#terima").val(data.terima).attr("disabled","true");
						$("#keluar").val(data.keluar).attr("disabled","true");
						var tahun1=data.tglvalidasi.substr(0,4)//2015
						var bulan1=data.tglvalidasi.substr(5,2)//01-12
						var tanggal1=data.tglvalidasi.substr(8,2)//01-31
						$("#tglvalidasi").val(tanggal1+"-"+bulan1+"-"+tahun1).attr("disabled","true");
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
				$("#type").val("");
				//$("#tahun").val("").removeAttr( "disabled" );
				$("#tglvalidasi").val("").removeAttr( "disabled" );
				$("#nomora2").val("").removeAttr( "disabled" );
				$("#keperluan").val("").removeAttr( "disabled" );
				$("#terima").val("").removeAttr( "disabled" );
				$("#keluar").val("").removeAttr( "disabled" );
				$("#peruntukan").val("").removeAttr( "disabled" );
			}
			
			function Tampil( nourut2 )
			{
				waitingDialog.show();
				clearkp();
				$("#nourut2").val(nourut2);
				$("#kp2").modal("show");
				waitingDialog.hide();			
			}

			function clearkp()
			{
				$("#removeWarning").hide();
				$("#nourut").val("").removeAttr( "disabled" );
				$("#type").val("");
				$("#tgldari").val("").removeAttr( "disabled" );
				$("#tglsampai").val("").removeAttr( "disabled" );
			}

		function hanyaAngka(evt) {
		  var charCode = (evt.which) ? evt.which : event.keyCode
		   if (charCode > 31 && (charCode < 48 || charCode > 57))
 
		    return false;
		  return true;
		}


		var terima = document.getElementById('terima');
		terima.addEventListener('keyup', function(e)
		{
			terima.value = formatRupiah(this.value);
		});
	
		var keluar = document.getElementById('keluar');
		keluar.addEventListener('keyup', function(e)
		{
			keluar.value = formatRupiah(this.value);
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