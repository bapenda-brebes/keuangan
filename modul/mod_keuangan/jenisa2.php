<html lang="en">
<head>
<script src="js/bootstrap.min.js"></script>
<script src="js/typeahead.min.js"></script>
<script type="text/javascript"></script>
<script>
    $(function(){
		$("#simpan").click(function(){
		  var kodebagian = $("#kodebagian").val();
		  var tahun = $("#tahun").val();
		  var kode_user = $("#kode_user").val();
		  var tgla22 = $("#tgla22").val();
		  var peruntukan2 = $("#peruntukan2").val();
		  var keperluan2 = $("#keperluan2").val();
		  var penerima2 = $("#penerima2").val();
		  var pemeriksa2 = $("#pemeriksa2").val();
		  var jenisbelanja = $("#jenisbelanja").val();
		  var pptk2 = $("#pptk2").val();
		  var alamat2 = $("#alamat2").val();

			if(peruntukan2==""){
				showModalscek();
				$("#pesankonfirmasi").html("Maaf Anda Belum Memilih Peruntukan .. !");
			}else if(keperluan2==""){
				showModalscek();
				$("#pesankonfirmasi").html("Maaf Anda Belum Mengisi Keperluan .. !");
			}else if(penerima2==""){
				showModalscek();
				$("#pesankonfirmasi").html("Maaf Anda Belum Mengisi Penerima .. !");
			}else if(pemeriksa2==""){
				showModalscek();
				$("#pesankonfirmasi").html("Maaf Anda Belum Memilih Pemeriksa .. !");
			}else if(pptk2==""){
				showModalscek();
				$("#pesankonfirmasi").html("Maaf Anda Belum Memilih PPTK .. !");
			}else if(alamat2==""){
				showModalscek();
				$("#pesankonfirmasi").html("Maaf Anda Belum Mengisi Alamat .. !");
			}else{
				$.ajax({
					url: "modul/mod_keuangan/validasi6.php",
					data : "tahun="+tahun+"&kodebagian="+kodebagian+"&kode_user="+kode_user+"&tgla22="+tgla22+"&peruntukan2="+peruntukan2+"&penerima2="+penerima2+"&pemeriksa2="+pemeriksa2+"&jenisbelanja="+jenisbelanja+"&keperluan2="+keperluan2+"&pptk2="+pptk2+"&alamat2="+alamat2,
					cache: false,
					success: function(msg){
					  showModals2();
					  $("#pesankonfirmasi2").html('Data Berhasil Disimpan');
					}
				});
			}
		});
	});

//Tampilkan Modal 
function showModalscek() {
	$("#myModalscek").modal("show");
	waitingDialog.show();
	waitingDialog.hide();
	clearModals();
}
function clearModalscek() {
	$("#removeWarning").hide();
}

function showModals2() {
	$("#myModals2").modal("show");
	waitingDialog.show();
	waitingDialog.hide();
	clearModals2();
}
function clearModals2() {
	$("#removeWarning").hide();
}
</script>
</HEAD>
<BODY>
<?PHP
//print_r($_SESSION);
$date=date("Y");
$jenisbelanja=$_GET['jenisbelanja'];
//$kodegabungana2=$_SESSION['kode_user'].$_SESSION['tahun'].$_SESSION['tahun'];
//echo $jenisbelanja;
//print_r($_GET);
$namabelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_jenisbelanja where nourut='".$jenisbelanja."'"));
//echo $namabelanja['jenisbelanja'];
//$hakakses=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_hak_akses where kode_user='".$_SESSION['kode_user']."'"));
//$kodebagian=$hakakses['kodebagian'];
//$sppd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_sppd where nogabungan='".$_GET['nogabungan']."' and kodebagian='".$kodebagian."'"));
//if($sppd){
//$cari=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_sppd where kodegabungan='$no_agenda$tahun$kodebagian'"));

$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_sppd where tahun='$tahun_sppd'");
$jumlah_record=mysqli_num_rows($hitung);
$no=$jumlah_record;
?>
<!-- Modal Penyimpanan Data -->
<div class="modal fade" id="myModals2" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"></span></button>
                <h4 class="modal-title" id="myModalLabel2">Penyimpanan Data</h4>
            </div>    
                <form  class="form-horizontal" name="f1" method="post" action="?modul=keuangan&file=dokumen2&keuangan=jenisa2&jenisbelanja=<?php echo $jenisbelanja;?>"/>
                    <div class="modal-body with-padding">
                        <div class="form-group">
                            <div class="col-sm-12">
			                    <div id="pesankonfirmasi2"></div>
                            </div>
                        </div>
                    </div>            
                    <div class="modal-footer">
                    	<button type="submit" class="btn btn-success"><i class="glyphicon glyphicon-ok"></i> OK</button>
                    </div>
                </form>
        </div>
    </div>
</div>
<!-- Modal konfirmasi -->
<div class="modal fade" id="myModalscek" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h5 class="modal-title" id="myModalLabel"><div id="pesankonfirmasi"></div></h5>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-flat btn-default" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<form enctype="multipart/form-data" class="form-horizontal" method="post" name="form"/>
<!--<form enctype="multipart/form-data" class="form-horizontal" action="?modul=keuangan&file=validasi6" method="post" onSubmit="return validasi_input(this)"/>-->
<input type="hidden" id="kode_user" name="kode_user" value="<?php echo $_SESSION['kode_user'];?>" />
<input type="hidden" id="tahun" name="tahun" value="<?php echo $_SESSION['tahun'];?>" />
<input type="hidden" id="kodebagian" name="kodebagian" value="<?php echo $_SESSION['kodebagian'];?>" />
<input type="hidden" id="jenisbelanja" name="jenisbelanja" value="<?php echo $_GET['jenisbelanja'];?>" />
        	<div class="row">
            	<div class="col-md-6">
                    <div class="box-body">
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-2 control-label">Tahun</label>
                          <div class="col-sm-4">
                            <input type="text" class="form-control" name="tahun2" id="tahun2" value="<?php echo $_SESSION['tahun'];?>" disabled="disabled">
                          </div>
                        </div>                                    
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-2 control-label">Tanggal</label>
                          <div class="col-sm-5">
                                <div class="input-group">
                            		<input type="text" name="tgla22" class="form-control" id="tgla22" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask value="<?php echo tgl_indonesia2(date("Y-m-d"));?>"/>
                                    <div class="input-group-addon" style="background-color:#CCC">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                </div>    
                          </div>
                        </div>                                    
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-2 control-label">Peruntukan</label>
                          <div class="col-sm-5">
                              <select class="form-control select2" name="peruntukan2" id="peruntukan2"/>
                              <option value="">-- Pilih Jenis A2 --</option>
                                  <?php
                                      $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_peruntukan where posisi='Aktif' order by nourut");
                                      while($array_jenis=mysqli_fetch_array($jenis)){
                                        echo "<option value=\"$array_jenis[nourut]\">$array_jenis[peruntukan]</option>\n";
                                      }
                                  ?>
                              </select>
                          </div>
                        </div>                                    
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-2 control-label">Keperluan</label>
                          <div class="col-sm-10">
                            <textarea type="text" name="keperluan2" id="keperluan2" class="form-control" rows="5"></textarea>
                          </div>
                        </div>                                    
                    </div>
            	</div>
            	<div class="col-md-6">
                    <div class="box-body">
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-2 control-label">Penerima</label>
                          <div class="col-sm-6">
                            <input type="text" class="form-control" name="penerima2" id="penerima2" autocomplete="off">
                          </div>
                        </div>                                    
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-2 control-label">Alamat Penerima</label>
                          <div class="col-sm-10">
                            <textarea type="text" name="alamat2" id="alamat2" class="form-control" rows="3"></textarea>
                          </div>
                        </div>                                    
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-2 control-label">Pemeriksa</label>
                          <div class="col-sm-6">
                              <select class="form-control select2" name="pemeriks2" id="pemeriksa2"/>
                              <option value="">-- Pilih Pemeriksa --</option>
                                  <?php
                                      $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_pemeriksa order by nourut");
                                      while($array_jenis=mysqli_fetch_array($jenis)){
                                        echo "<option value=\"$array_jenis[nourut]\">$array_jenis[pemeriksa]</option>\n";
                                      }
                                  ?>
                              </select>
                          </div>
                        </div>                                    
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-2 control-label">PPTK</label>
                          <div class="col-sm-6">
                              <select class="form-control select2" name="pptk2" id="pptk2"/>
                              <option value="">-- Pilih PPTK --</option>
                                  <?php
                                      $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_pptk where posisi='Aktif' order by nourut");
                                      while($array_jenis=mysqli_fetch_array($jenis)){
                                        echo "<option value=\"$array_jenis[nourut]\">$array_jenis[namapptk]</option>\n";
                                      }
                                  ?>
                              </select>
                          </div>
                        </div>                                    
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-2 control-label"></label>
                          <div class="col-sm-6">
                            <button type="button" id="simpan" name="simpan" class="btn btn-success"/><i class="glyphicon glyphicon-floppy-saved"></i> Simpan</button>
                          </div>
                        </div>                                    
                    </div>
            	</div>
            </div>    
	</form>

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
                                        "bJQueryUI": false,
                                        "responsive": true,
                                        "sAjaxSource": "modul/mod_keuangan/serverSidepengikut.php", // Load Data
                                        "sServerMethod": "POST",
                                        "fnServerData": function ( sSource, aoData, fnCallback ) {
                                                aoData.push(
                                                    { "name": "table", "value": "<?php echo $_SESSION['kode_user'] ;?>" },
                                                    { "name": "table2", "value": "<?php echo $_SESSION['tahun'] ;?>" },
                                                    { "name": "table3", "value": "<?php echo $jenisbelanja ;?>" }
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
                                        { "orderable": false, "targets": 5, "searchable": false }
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
                                  <div class="box box-solid box-success">
                                    <div class="box-header">
                                      <h3 class="box-title"><?php echo $namabelanja['jenisbelanja'];?> BIDANG : <?php echo ucwords(strtoupper($_SESSION['username'])) ;?> TAHUN : <?php echo $_SESSION['tahun'];?></a></h3>
                                    </div><!-- /.box-header -->
                                    <div class="box-body">
                                        <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                            <thead>
                                                <tr style="font-size:12px">
                                                    <th><center>Nomor A2</center></th>
                                                    <th><center>Nominal</center></th>
                                                    <th><center>Keperluan</center></th>
                                                    <th><center>Penerima<br>Alamat</center></th>
                                                    <th><center>Tanggal</center></th>
                                                    <th style="width:50px;"><center>Action</center></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>                
		<!-- Modal Popup -->
        <div class="modal fade" id="myModals" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title" id="myModalLabel">Jenis A2</h4>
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
                              <label for="inputEmail3" class="col-sm-2 control-label">Tanggal</label>
                              <div class="col-sm-10">
                                <input type="text" name="tgla2" class="form-control" id="tgla2" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>
                              </div>
                            </div>                                    
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-2 control-label">Peruntukan</label>
                              <div class="col-sm-10">
                                  <select class="form-control" name="peruntukan" id="peruntukan"/>
                                  <option value="">-- Pilih Jenis A2 --</option>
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
                              <label for="inputEmail3" class="col-sm-2 control-label">Keperluan</label>
                              <div class="col-sm-10">
                                <textarea type="text" name="keperluan" class="form-control" id="keperluan" rows="5"></textarea>
                              </div>
                            </div>                                    
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-2 control-label">Penerima</label>
                              <div class="col-sm-10">
                                <input type="text" class="form-control" name="penerima" id="penerima">
                              </div>
                            </div>                                    
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-2 control-label">Alamat Penerima</label>
                              <div class="col-sm-10">
                                <textarea type="text" name="alamat" id="alamat" class="form-control" rows="3"></textarea>
                              </div>
                            </div>                                    
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-2 control-label">Pemeriksa</label>
                              <div class="col-sm-10">
                                  <select class="form-control" name="pemeriksa" id="pemeriksa"/>
                                  <option value="">-- Pilih Pemeriksa --</option>
                                      <?php
                                          $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_pemeriksa order by nourut");
                                          while($array_jenis=mysqli_fetch_array($jenis)){
                                            echo "<option value=\"$array_jenis[nourut]\">$array_jenis[pemeriksa]</option>\n";
                                          }
                                      ?>
                                  </select>
                              </div>
                            </div>                                    
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-2 control-label">PPTK</label>
                              <div class="col-sm-10">
                                  <select class="form-control" name="pptk" id="pptk"/>
                                  <option value="">-- Pilih PPTK --</option>
                                      <?php
                                          $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_pptk where posisi='Aktif' order by nourut");
                                          while($array_jenis=mysqli_fetch_array($jenis)){
                                            echo "<option value=\"$array_jenis[nourut]\">$array_jenis[namapptk]</option>\n";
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
</BODY>
</HTML>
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
						url: "modul/mod_keuangan/cruda2.php",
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
					$("#myModalLabel").html("Tambah Sub Kegiatan");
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
				var tahun=data.tgla2.substr(0,4)//2015
				var bulan=data.tgla2.substr(5,2)//01-12
				var tanggal=data.tgla2.substr(8,2)//01-31
				$("#tgla2").val(tanggal+"-"+bulan+"-"+tahun);
				$("#peruntukan").val(data.peruntukan);
				$("#keperluan").val(data.keperluan);
				$("#penerima").val(data.penerima);
				$("#alamat").val(data.alamat);
				$("#pemeriksa").val(data.pemeriksa);
				$("#pptk").val(data.pptk);
				$("#myModals").modal("show");
			}
			
			//Submit Untuk Eksekusi Tambah/Edit/Hapus Data 
			function submitUser()
			{
				var formData = $("#formUser").serialize();
				waitingDialog.show();
				$.ajax({
					type: "POST",
					url: "modul/mod_keuangan/cruda2.php",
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
					url: "modul/mod_keuangan/cruda2.php",
					dataType: 'json',
					data: {nourut:nourut,type:"get"},
					success: function(data) {
						$("#removeWarning").show();
						$("#myModalLabel").html("Hapus Data");
						$("#nourut").val(data.nourut);
						var tahun=data.tgla2.substr(0,4)//2015
						var bulan=data.tgla2.substr(5,2)//01-12
						var tanggal=data.tgla2.substr(8,2)//01-31
						$("#tgla2").val(tanggal+"-"+bulan+"-"+tahun).attr("disabled","true");
						$("#peruntukan").val(data.peruntukan).attr("disabled","true");
						$("#keperluan").val(data.keperluan).attr("disabled","true");
						$("#penerima").val(data.penerima).attr("disabled","true");
						$("#alamat").val(data.alamat).attr("disabled","true");
						$("#pemeriksa").val(data.pemeriksa).attr("disabled","true");
						$("#pptk").val(data.pptk).attr("disabled","true");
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
				$("#tgla2").val("").removeAttr( "disabled" );
				$("#peruntukan").val("").removeAttr( "disabled" );
				$("#keperluan").val("").removeAttr( "disabled" );
				$("#penerima").val("").removeAttr( "disabled" );
				$("#alamat").val("").removeAttr( "disabled" );
				$("#pemeriksa").val("").removeAttr( "disabled" );
				$("#pptk").val("").removeAttr( "disabled" );
			}
			
		</script>
            <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    Ketik Nama PNS
                  </div>
                  <div class="panel-body">
                        <div class="form-group">
                            <div class="col-sm-12">
                                <input type="text" name="indeks" id="caribuku" class="form-control" autocomplete="off"/>
                            </div>
                        </div><br />
                        <div class="form-group">                        
 	                       <div id="tampilbuku" class="col-lg-12"></div>
                        </div>   
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-xs btn-success" data-dismiss="modal">Batal</button>
                  </div>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
<?PHP
//	}else{
	//	echo"<h1>404 Error Page</h1>";
	//}
