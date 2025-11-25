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
					"sAjaxSource": "modul/mod_keuangan/serverSidespm.php", // Load Data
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
              <div class="box box-solid box-info">
                <div class="box-header">
                  <h3 class="box-title"><i class="fa fa-print"></i> Persyaratan Pengajuan SPM Tahun : <?php echo $_SESSION['tahun'];?></h3>
                    <div class="box-tools pull-right">
                        <button onClick="showModals()" class="btn btn-flat btn-default"><i class="fa fa-plus"></i> Tambah Data</button>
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
								<th><center>Peruntukan<br>Nomor A2</center></th>
								<th><center>Nomor SPM<br>Keperluan</center></th>
								<th><center>Tanggal SPM</center></th>
								<th><center>Nomor DPA<br>Sumber Dana</center></th>
						        <th style="width:150px;"><center>Action</center></th>
							</tr>
						</thead>
						<tbody>
						</tbody>
						<?php 
							//$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where status='Final' and tahun='".$_SESSION['tahun']."'");
								//$jumlah_record=mysqli_num_rows($hitung);
						//$tba2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT  FROM tb_a2 where status='Final Eksekusi'"));
								//echo '<span class="pull-left badge bg-red"><b><div style="color:#FFF">'.'JUMLAH DATA STATUS FINAL : '.$jumlah_record.'<br></b></span>';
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
					<input type="hidden" class="form-control" id="peruntukan2" name="peruntukan2">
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
			<div class="modal-dialog-lg">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title" id="myModalLabel">Tambah Data</h4>
					</div>
					<div class="modal-body">
						
						<form class="form-horizontal" id="formUser">
							
							<input type="hidden" class="form-control" id="nourut" name="nourut">
							<input type="hidden" class="form-control" id="tahun" name="tahun" value="<?php echo $_SESSION['tahun'] ;?>">
							<input type="hidden" class="form-control" id="type" name="type">
							
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-2 control-label">Peruntukan</label>
                              <div class="col-sm-10">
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
                              <label for="inputEmail3" class="col-sm-2 control-label">Keperluan LS</label>
                                <div class="col-sm-10">
                                    <select class="form-control" name="kodegabungana2" id="kodegabungana2"/>
									  <?php
                                          //$cari=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_spm where tahun='".$_SESSION['tahun']."' and kodegabungana2!='' order by kodegabungana2"));
                                                //while($array_jenis2=mysqli_fetch_array($cari)){
                                                    $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_a2 where peruntukan='5' and tahun='".$_SESSION['tahun']."' and status='Final' order by kodegabungana2");
                                                    while($array_jenis=mysqli_fetch_array($jenis)){
														//$jenisbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenisbelanja where nourut='".$array_jenis['jenisbelanja']."'"));
														//$nomora2=$array_jenis['nomora2'].'/'.$jenisbelanja['keterangan'].'/'.$array_jenis['kodebagian'].'/'.$array_jenis['tahun'];
                                                    echo "<option value=\"$array_jenis[kodegabungana2]\">$array_jenis[keperluan]</option>\n";
    
                                                    }
                                                //}
                                      ?>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-2 control-label">Nomor DPA</label>
                              <div class="col-sm-10">
                                  <select class="form-control" name="kodedpa" id="kodedpa"/>
                                  <option value="">-- Pilih Nomor DPA --</option>
                                      <?php
                                          $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_dpa where posisi='Aktif' order by nourut");
                                          while($array_jenis=mysqli_fetch_array($jenis)){
											  $tgldpa=tgl_indonesia($array_jenis['tgldpa']);
                                            echo "<option value=\"$array_jenis[nourut]\">$array_jenis[nomordpa] || $tgldpa</option>\n";
                                          }
                                      ?>
                                  </select>
                              </div>
                            </div>                                    
							<div class="form-group">
								<label for="perihal" class="col-sm-2 control-label">Nomor SPM</label>
								<div class="col-sm-10">
									<input type="text" class="form-control" id="nospm" name="nospm" autocomplete="off"/>
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-2 control-label">Tanggal SPM</label>
								<div class="col-sm-10">
									<input type="text" name="tglspm" class="form-control" id="tglspm" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-2 control-label">Sumber Dana</label>
								<div class="col-sm-10">
									<input type="text" class="form-control" id="sumberdana" name="sumberdana" autocomplete="off"/>
								</div>
                            </div>    
							<div class="form-group">
								<label for="perihal" class="col-sm-2 control-label">Keperluan</label>
								<div class="col-sm-10">
									<textarea type="text" style="color:#F00" class="form-control" id="keperluan" name="keperluan" rows="4" placeholder="Khusus Peruntukan GU"></textarea>
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-2 control-label">Penerima</label>
								<div class="col-sm-10">
									<input type="text" class="form-control" id="penerima" name="penerima" autocomplete="off"/>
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
						url: "modul/mod_keuangan/crudspm.php",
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
				$("#kodegabungana2").val(data.kodegabungana2);
				$("#type").val("edit");
				$("#peruntukan").val(data.peruntukan);
				$("#kodedpa").val(data.kodedpa);
				$("#nospm").val(data.nospm);
				var tahun2=data.tglspm.substr(0,4)//2015
				var bulan2=data.tglspm.substr(5,2)//01-12
				var tanggal2=data.tglspm.substr(8,2)//01-31
				$("#tglspm").val(tanggal2+"-"+bulan2+"-"+tahun2);
				$("#sumberdana").val(data.sumberdana);
				$("#keperluan").val(data.keperluan);
				$("#penerima").val(data.penerima);
				$("#myModals").modal("show");
			}
			
			//Submit Untuk Eksekusi Tambah/Edit/Hapus Data 
			function submitUser()
			{
				var formData = $("#formUser").serialize();
				waitingDialog.show();
				$.ajax({
					type: "POST",
					url: "modul/mod_keuangan/crudspm.php",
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
					url: "modul/mod_keuangan/crudspm.php",
					dataType: 'json',
					data: {nourut:nourut,type:"get"},
					success: function(data) {
						$("#removeWarning").show();
						$("#myModalLabel").html("Hapus Data");
						$("#nourut").val(data.nourut);
						$("#peruntukan").val(data.peruntukan).attr("disabled","true");
						$("#kodedpa").val(data.kodedpa).attr("disabled","true");
						$("#nospm").val(data.nospm).attr("disabled","true");
						var tahun=data.tglspm.substr(0,4)//2015
						var bulan=data.tglspm.substr(5,2)//01-12
						var tanggal=data.tglspm.substr(8,2)//01-31
						$("#tglspm").val(tanggal+"-"+bulan+"-"+tahun).attr("disabled","true");
						$("#sumberdana").val(data.sumberdana).attr("disabled","true");
						$("#keperluan").val(data.keperluan).attr("disabled","true");
						$("#penerima").val(data.penerima).attr("disabled","true");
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
				$("#peruntukan").val("").removeAttr( "disabled" );
				$("#kodedpa").val("").removeAttr( "disabled" );
				$("#nospm").val("").removeAttr( "disabled" );
				$("#tglspm").val("").removeAttr( "disabled" );
				$("#sumberdana").val("").removeAttr( "disabled" );
				$("#keperluan").val("").removeAttr( "disabled" );
				$("#penerima").val("").removeAttr( "disabled" );
			}
			
			function Tampil( nourut2, nospm2, tglspm2, peruntukan2 )
			{
				//alert(peruntukan2);
				waitingDialog.show();
				clearkp();
				$("#nourut2").val(nourut2);
				$("#nospm2").val(nospm2).attr("disabled","true");
				$("#tglspm2").val(tglspm2).attr("disabled","true");
				$("#peruntukan2").val(peruntukan2);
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
				$("#peruntukan2").val("").removeAttr( "disabled" );
			}

		function hanyaAngka(evt) {
		  var charCode = (evt.which) ? evt.which : event.keyCode
		   if (charCode > 31 && (charCode < 48 || charCode > 57))
 
		    return false;
		  return true;
		}

/* Tanpa Rupiah */
    var nominala2 = document.getElementById('nominala2');
    nominala2.addEventListener('keyup', function(e)
    {
        nominala2.value = formatRupiah(this.value);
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