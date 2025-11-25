<html lang="en">
<head>
<script src="js/bootstrap.min.js"></script>
<script src="js/typeahead.min.js"></script>
<script type="text/javascript"></script>
<script>
    $(function(){
		$("#simpan").click(function(){
		  var kodegabungana2 = $("#kodegabungana2").val();
		  var uang2 = $("#uang2").val();
		  var nip2 = $("#nip2").val();
		  var nomora2 = $("#nomora2").val();

			if(nip2==""){
				showModalscek();
				$("#pesankonfirmasi").html("Maaf Anda Belum Memilih PNS .. !");
			}else if(uang2==""){
				showModalscek();
				$("#pesankonfirmasi").html("Maaf Anda Belum Mengisi Nominal Uang .. !");
			}else{
				$.ajax({
					url: "modul/mod_keuangan/simpanlampirana2.php",
					data : "kodegabungana2="+kodegabungana2+"&nip2="+nip2+"&uang2="+uang2+"&nomora2="+nomora2,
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
$caritba2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_a2 where kodegabungana2='".$_GET['kodegabungana2']."'"));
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
                <form  class="form-horizontal" name="f1" method="post" action="?modul=keuangan&file=dokumen2&keuangan=lampiransppd&kodegabungana2=<?php echo $_GET['kodegabungana2'];?>"/>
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
<input type="hidden" id="kodegabungana2" name="kodegabungana2" value="<?php echo $_GET['kodegabungana2'];?>" />
<input type="hidden" id="nomora2" name="nomora2" value="<?php echo $caritba2['nomora2'];?>" />
        	<div class="row">
            	<div class="col-md-6">
                    <div class="box-body">
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-3 control-label">Tahun</label>
                          <div class="col-sm-4">
                            <input type="text" class="form-control" name="tahun2" id="tahun2" value="<?php echo $_SESSION['tahun'];?>" disabled="disabled">
                          </div>
                        </div>                                    
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-3 control-label">Nomor A2</label>
                          <div class="col-sm-4">
                            <input type="text" class="form-control" name="nomora2" id="nomora2" value="<?php echo $caritba2['nomora2'];?>" disabled="disabled">
                          </div>
                        </div>                                    
                    </div>
            	</div>
            	<div class="col-md-6">
                    <div class="box-body">
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-2 control-label">Data PNS</label>
                          <div class="col-sm-10">
                              <select class="form-control select2" name="nip2" id="nip2"/>
                              <option value="">-- Pilih PNS --</option>
                                  <?php
                                      $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_pns order by nama");
                                      while($array_jenis=mysqli_fetch_array($jenis)){
                                        echo "<option value=\"$array_jenis[nip]\">$array_jenis[rekening] || $array_jenis[nama]</option>\n";
                                      }
                                  ?>
                              </select>
                          </div>
                        </div>                                    
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-2 control-label">Nominal</label>
                          <div class="col-sm-10">
                            <input type="text" class="form-control" name="uang2" id="uang2" autocomplete="off" style="text-align:right" onKeyPress="return hanyaAngka(event)">
                          </div>
                        </div>                                    
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-2 control-label"></label>
                          <div class="col-sm-6">
                          <?php if ($caritba2['status']=="Final"){?>
                            <button type="button" id="simpan" name="simpan" class="btn btn-success" disabled/><i class="glyphicon glyphicon-floppy-saved"></i> Simpan</button>
                          <?php }else{?>
                            <button type="button" id="simpan" name="simpan" class="btn btn-success"/><i class="glyphicon glyphicon-floppy-saved"></i> Simpan</button>
                          <?php }?>  
                          </div>
                        </div>                                    
                    </div>
            	</div>
            </div>    
	</form>
	<!--modal Cetak Lampiran A2-->
        <div class="modal fade" id="kp" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        Cetak Lampiran A2 SPPD Atau Honorarium
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="lampirana2.php" target="_blank">
                    <input type="hidden" id="kodegabungana2" name="kodegabungana2" value="<?php echo $_GET['kodegabungana2'];?>" />
                    <input type="hidden" id="nomora2" name="nomora2" value="<?php echo $caritba2['nomora2'];?>" />
                    <input type="hidden" id="tahun" name="tahun" value="<?php echo $caritba2['tahun'];?>" />
                    <div class="panel-body">
                        <div class="form-group">
                            <div class="col-sm-4">
	                        	<label>Nomor A2</label> : <?php echo $caritba2['nomora2'];?>
                            </div>
                            <div class="col-sm-3">
	                        	<label>dan Tahun</label> : <?php echo $caritba2['tahun'];?>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-sm-4">
	                        	<label>Pilih Jenis Pencetakan</label>
                            </div>
                            <div class="col-sm-5">
                              <select class="form-control" id="jeniscetak" name="jeniscetak"/>
                                <option value="">-- Pilih Jenis Pencetakan --</option>
                                <option value="Lampiran SPPD">Lampiran SPPD</option>
                                <option value="Honorarium">Honorarium</option>
                              </select>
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
                                        "sAjaxSource": "modul/mod_keuangan/serverSidelampirana2.php", // Load Data
                                        "sServerMethod": "POST",
                                        "fnServerData": function ( sSource, aoData, fnCallback ) {
                                                aoData.push(
                                                    { "name": "table", "value": "<?php echo $_GET['kodegabungana2'] ;?>" }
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
                                        { "orderable": false, "targets": 3, "searchable": false }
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
                                      <h3 class="box-title">LAMPIRAN A2 SPPD ATAU HONORARIUM</h3>
                                        <div class="box-tools pull-right">
                                          <a data-toggle="modal" data-target="#kp" title="Cetak Halaman Depan"><button type="button" class="btn btn-warning"><i class="glyphicon glyphicon-print"></i> Cetak Lampiran A2 SPPD Atau Honorarium</button></a>
                                        </div>
                                    </div><!-- /.box-header -->
                                    <div class="box-body">
                                        <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                            <thead>
                                                <tr style="font-size:12px">
                                                    <th><center>Nomor A2</center></th>
                                                    <th><center>Nama</center></th>
                                                    <th><center>Nominal</center></th>
                                                    <th style="width:100px;"><center>Action</center></th>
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
				$("#pemeriksa").val(data.pemeriksa);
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
						$("#pemeriksa").val(data.pemeriksa).attr("disabled","true");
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
				$("#pemeriksa").val("").removeAttr( "disabled" );
			}
			
		function hanyaAngka(evt) {
		  var charCode = (evt.which) ? evt.which : event.keyCode
		   if (charCode > 31 && (charCode < 48 || charCode > 57))
 
		    return false;
		  return true;
		}

    var uang2 = document.getElementById('uang2');
    uang2.addEventListener('keyup', function(e)
    {
        uang2.value = formatRupiah(this.value);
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
