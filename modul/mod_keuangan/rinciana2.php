<html lang="en">
<head>
<script src="js/bootstrap.min.js"></script>
<script src="js/typeahead.min.js"></script>
<script type="text/javascript"></script>
<script>

    $(function(){
		$("#simpan").click(function(){
		  var kode_user = $("#kode_user").val();
		  var tahun = $("#tahun").val();
		  var kdkegiatan2 = $("#kdkegiatan2").val();
		  var kdsubkegiatan2 = $("#kdsubkegiatan2").val();
		  var kdbelanja2 = $("#kdbelanja2").val();
		  var kdgabungan2 = $("#kdgabungan2").val();
		  var volume2 = $("#volume2").val();
		  var satuan2 = $("#satuan2").val();
		  var harga2 = $("#harga2").val();
		  var jmlhargalempar = $("#jmlhargalempar").val();
		  var ppn2 = $("#ppn2").val();
		  var pph2 = $("#pph2").val();
		  var daerah2 = $("#daerah2").val();
		  var lainnya2 = $("#lainnya2").val();
		  var pembayaran2 = $("#pembayaran2").val();
		  var kodegabungana2 = $("#kodegabungana2").val();
		  var realisasi2 = $("#realisasi2").val();
		  var jenispph2 = $("#jenispph2").val();
		  //var sisaup = $("#sisaup").val();
		  //alert(jmlharga2);
		  //alert(realisasi2);
		  //alert('masuk');
      	var txtFirstNumberValue = document.getElementById('jmlhargalempar').value;
      	var txtSecondNumberValue = document.getElementById('realisasi2').value;
      	//var txtThirdNumberValue = document.getElementById('sisaup').value;
      	var resultjmlhargalempar = parseInt(txtFirstNumberValue);
      	var resultrealisasi2 = parseInt(txtSecondNumberValue);
      	//var resultsisaup = parseInt(txtThirdNumberValue);
		//alert('Masuk');

		  //alert(jmlhargalempar);
		  //alert(realisasi2);
			if(kdkegiatan2==""){
				showModalscek();
				$("#pesankonfirmasi").html("Maaf Anda Belum Memilih Kegiatan .. !");
			}else if(kdsubkegiatan2==""){
				showModalscek();
				$("#pesankonfirmasi").html("Maaf Anda Belum Memilih Sub Kegiatan .. !");
			}else if(kdbelanja2==""){
				showModalscek();
				$("#pesankonfirmasi").html("Maaf Anda Belum Memilih Jenis Belanja .. !");
			}else if(volume2==""){
				showModalscek();
				$("#pesankonfirmasi").html("Maaf Anda Belum Mengisi Volume .. !");
			}else if(satuan2==""){
				showModalscek();
				$("#pesankonfirmasi").html("Maaf Anda Belum Mengisi Satuan .. !");
			}else if(harga2==""){
				showModalscek();
				$("#pesankonfirmasi").html("Maaf Anda Belum Mengisi Harga .. !");
			//}else if(pph2!=""){
				//showModalscek();
				//$("#pesankonfirmasi").html("Maaf Anda Belum Memilih Jenis PPh .. !");
			}else if(pembayaran2==""){
				showModalscek();
				$("#pesankonfirmasi").html("Maaf Anda Belum Memilih Jenis Pembayaran .. !");
			}else if(resultjmlhargalempar>resultrealisasi2){
				alert('Maaf Anggaran Tidak Cukup ... !');
				$("#harga2").focus();
				//showModalscek();
				//$("#pesankonfirmasi").html("Maaf Anggaran Tidak Cukup .. !");
			//}else if(resultjmlhargalempar>resultsisaup){
				//alert('Maaf Uang Persediaan Tidak Cukup ... ! Harap Ganti ke Peruntukan Berikutnya');
				//$("#harga2").focus();
			}else{
				$.ajax({
					url: "modul/mod_keuangan/simpana2.php",
					data : "tahun="+tahun+"&kode_user="+kode_user+"&kdkegiatan2="+kdkegiatan2+"&kdsubkegiatan2="+kdsubkegiatan2+"&kdbelanja2="+kdbelanja2+"&kdgabungan2="+kdgabungan2+"&volume2="+volume2+"&satuan2="+satuan2+"&harga2="+harga2+"&jmlhargalempar="+jmlhargalempar+"&ppn2="+ppn2+"&pph2="+pph2+"&daerah2="+daerah2+"&pembayaran2="+pembayaran2+"&kodegabungana2="+kodegabungana2+"&realisasi2="+realisasi2+"&jenispph2="+jenispph2+"&lainnya2="+lainnya2,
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
	clearModalscek();
}
function clearModalscek() {
	$("#removeWarning").hide();
	$("#jmlharga2").val("").removeAttr( "disabled" );
	$("#harga2").val("").removeAttr( "disabled" );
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

function showModalsselisih() {
	$("#myModalsselisih").modal("show");
	waitingDialog.show();
	waitingDialog.hide();
	clearModals2();
}
function clearModalsselisih() {
	$("#removeWarning").hide();
}
</script>
<?PHP
//print_r($_GET);

$caritba2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_a2 where kodegabungana2='".$_GET['kodegabungana2']."'"));
//print_r($_SESSION);
$peruntukan=$caritba2['peruntukan'];
//$namabelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_jenisbelanja where nourut='".$jenisbelanja."'"));
//echo $namabelanja['keterangan'];

$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_sppd where tahun='$tahun_sppd'");
$jumlah_record=mysqli_num_rows($hitung);
$no=$jumlah_record;

/*$tbbku=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_bku where tahun='".$_SESSION['tahun']."' and peruntukan='".$peruntukan."'"));
if($tbbku){*/
	/*$sumsisaup=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(terima) as sumpenerimaan FROM tb_bku WHERE tahun='".$_SESSION['tahun']."'");
		$sumarraysisaup=mysqli_fetch_array($sumsisaup);
			$jmlsisaup=$sumarraysisaup['sumpenerimaan'];
			
	$sumjmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga FROM jenisgu3 WHERE tahun='".$_SESSION['tahun']."' and jenisbelanja='3'");
		$sumarrayjmlharga=mysqli_fetch_array($sumjmlharga);
			$jmlharga=$sumarrayjmlharga['sumjmlharga'];		
		$sisauptahun=$jmlsisaup-$jmlharga;*/								
//}
?>
<!-- Modal Penyimpanan Data -->
<div class="modal fade" id="myModals2" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"></span></button>
                <h4 class="modal-title" id="myModalLabel2">Penyimpanan Data</h4>
            </div>    
                <form  class="form-horizontal" name="f1" method="post" action="?modul=keuangan&file=dokumen2&keuangan=rinciana2&kodegabungana2=<?php echo $_GET['kodegabungana2'];?>"/>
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

<!-- Modal konfirmasi -->
<div class="modal fade" id="myModalsselisih" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h5 class="modal-title" id="myModalLabelselisih"><div id="pesankonfirmasiselisih"></div></h5>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-flat btn-default" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<form enctype="multipart/form-data" class="form-horizontal" method="post" name="form"/>
<input type="hidden" id="kodegabungana2" name="kodegabungana2" value="<?php echo $_GET['kodegabungana2'];?>" />
<input type="hidden" id="kode_user" name="kode_user" value="<?php echo $caritba2['kode_user'];?>" />
<input type="hidden" id="tahun" name="tahun" value="<?php echo $caritba2['tahun'];?>" />
<!--<input type="hidden" id="hidden" name="sisaup" value="<?php echo $sisauptahun;?>" />-->
        	<div class="row">
            	<div class="col-md-6">
                    <div class="box-body">
                        <!--<div class="form-group">
                          <label for="inputEmail3" class="col-sm-3 control-label">Sisa UP</label>
                          <div class="col-sm-4">
                            <input type="text" class="form-control" name="sisauangpersediaan" style="text-align:right" value="<?php echo rupiah2($sisauptahun);?>" disabled="disabled">
                          </div>
                        </div>-->                                   

                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-3 control-label">Tahun</label>
                          <div class="col-sm-4">
                            <input type="text" class="form-control" name="tahun" id="tahun" value="<?php echo $caritba2['tahun'];?>" disabled="disabled">
                          </div>
                        </div>                                    
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-3 control-label">Nomor A2</label>
                          <div class="col-sm-4">
                            <input type="text" class="form-control" name="nomora2" id="nomora2" value="<?php echo $caritba2['nomora2'];?>" disabled="disabled">
                          </div>
                        </div>                                    
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-3 control-label">Kegiatan</label>
                          <div class="col-sm-9">
                              <select class="form-control" name="kdkegiatan2" id="kdkegiatan2"/>
                              <option value="">-- Pilih Kegiatan --</option>
                                  <?php
                                      $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM linkmaster2 where kode_user='".$caritba2['kode_user']."' and tahun='".$caritba2['tahun']."' group by kdkegiatan order by nourut");
                                      while($array_jenis=mysqli_fetch_array($jenis)){
                                        echo "<option value=\"$array_jenis[kdkegiatan]\">$array_jenis[kegiatan]</option>\n";
                                      }
                                  ?>
                              </select>
                          </div>
                        </div>                                    
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-3 control-label">Sub Kegiatan</label>
                            <div class="col-sm-9">
                                <select class="form-control" name="kdsubkegiatan2" id="kdsubkegiatan2"/>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-3 control-label">Belanja</label>
                            <div class="col-sm-9">
                                <select class="form-control" name="kdbelanja2" id="kdbelanja2"/>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">	
                            <div class="col-sm-12" id="sisa2"></div>
                        </div>          
                    </div>
            	</div>
            	<div class="col-md-6">
                    <div class="box-body">
                        <div class="form-group col-sm-4">
                          <label for="inputEmail3">Volume</label>
                            <input type="text" class="form-control" name="volume2" id="volume2" style="text-align:right" onKeyPress="return hanyaAngka(event)" onKeyUp="sum();" autocomplete="off">
                        </div>
                        <div class="form-group col-sm-1"></div>  
                        <div class="form-group col-sm-4">
                          <label for="inputEmail3">Satuan</label>
                            <input type="text" class="form-control" name="satuan2" id="satuan2" autocomplete="off">
                        </div>
                        <div class="form-group col-sm-1"></div>  
                        <div class="form-group col-sm-5">
                          <label for="inputEmail3">Harga</label>
                            <input type="text" class="form-control" name="harga2" id="harga2" style="text-align:right" onKeyPress="return hanyaAngka(event)" onKeyUp="sum();" autocomplete="off">
                        </div>
                        <div class="form-group">
                          <!--<label for="inputEmail3" class="col-sm-3 control-label">Jumlah Harga</label>-->
                            <!--<input type="text" class="form-control" name="jmlharga2" id="jmlharga2" style="text-align:right">-->
                            <div class="col-sm-12" id="jmlharga2"></div>
                        </div>                                    
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-2 control-label">PPn</label>
                          <div class="col-sm-4">
                            <input type="text" class="form-control" name="ppn2" id="ppn2" style="text-align:right" onKeyPress="return hanyaAngka(event)" autocomplete="off">
                          </div>
                          <label for="inputEmail3" class="col-sm-2 control-label">PPh</label>
                          <div class="col-sm-4">
                            <input type="text" class="form-control" name="pph2" id="pph2" style="text-align:right" onKeyPress="return hanyaAngka(event)" autocomplete="off">
                          </div>
                        </div>                                    
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-2 control-label">Daerah</label>
                          <div class="col-sm-4">
                            <input type="text" class="form-control" name="daerah2" id="daerah2" style="text-align:right" onKeyPress="return hanyaAngka(event)" autocomplete="off">
                          </div>
                          <!--<label for="inputEmail3" class="col-sm-2 control-label">Daerah</label>-->

                          <label for="inputEmail3" class="col-sm-2 control-label">Lainnya</label>
                          <div class="col-sm-4">
                            <input type="text" class="form-control" name="lainnya2" id="lainnya2" style="text-align:right" onKeyPress="return hanyaAngka(event)" autocomplete="off">
                          </div>

                          <!--<div class="col-sm-6">
                              <select class="form-control" name="jenispph2" id="jenispph2"/>
                              <option value="">-- Pilih Jenis PPh --</option>
                                  <?php
                                      $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_pph order by nourut");
                                      while($array_jenis=mysqli_fetch_array($jenis)){
                                        echo "<option value=\"$array_jenis[nourut]\">$array_jenis[jenispph]</option>\n";
                                      }
                                  ?>
                              </select>
                          </div>-->
						</div>
                        <div class="form-group">
                          <label for="inputEmail3" class="col-sm-2 control-label"></label>
                          <div class="col-sm-5">
                              <select class="form-control" name="jenispph2" id="jenispph2"/>
                              <option value="">-- Pilih Jenis PPh --</option>
                                  <?php
                                      $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_pph order by nourut");
                                      while($array_jenis=mysqli_fetch_array($jenis)){
                                        echo "<option value=\"$array_jenis[nourut]\">$array_jenis[jenispph]</option>\n";
                                      }
                                  ?>
                              </select>
                          </div>
                          <div class="col-sm-5">
                              <select class="form-control" id="pembayaran2" name="pembayaran2"/>
                                <option value="">Pilih Pembayaran</option>
                                <option value="1">Tunai / Cash</option>
                                <option value="2">Transfer</option>
                              </select>
                          </div>
                        </div>  
                        <div class="form-group">
                          <div class="col-sm-4">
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
                                        "sAjaxSource": "modul/mod_keuangan/serverSiderinciana2.php", // Load Data
                                        "sServerMethod": "POST",
                                        "fnServerData": function ( sSource, aoData, fnCallback ) {
                                                aoData.push(
                                                    { "name": "table", "value": "<?php echo $_GET['kodegabungana2'];?>" }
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
                                      <h3 class="box-title">RINCIAN A2</a></h3>
                                    <div class="box-tools pull-right">
                                      <a data-toggle="modal" data-target="#kp" title="Cetak Halaman Depan"><button type="button" class="btn btn-warning"><i class="glyphicon glyphicon-print"></i> Cetak A2</button></a>
                                    </div>
                                    </div><!-- /.box-header -->
                                    <div class="box-body">
                                        <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                            <thead>
                                                <tr style="font-size:12px">
                                                    <th><center>Kd Kegiatan</center></th>
                                                    <th><center>Kd Sub Kegiatan</center></th>
                                                    <th><center>Kd Belanja</center></th>
                                                    <th><center>Nama Kegiatan<br>Nama Sub Kegiatan<br>Nama Belana</center></th>
                                                    <th><center>Jumlah</center></th>
                                                    <th style="width:100px;"><center>Action</center></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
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
                        Cetak A2
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="a2.php" target="_blank">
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
						<h4 class="modal-title" id="myModalLabel3">Jenis A2</h4>
					</div>
					<div class="modal-body">
                                <form class="form-horizontal" id="formUser">
                                    
                                    <input type="hidden" class="form-control" id="nourut" name="nourut">
                                    <input type="hidden" class="form-control" id="type" name="type">
                                    <input type="hidden" id="kodegabungana2" name="kodegabungana2" value="<?php echo $_GET['kodegabungana2'];?>" />
                                    <input type="hidden" id="kode_user" name="kode_user" value="<?php echo $caritba2['kode_user'];?>" />
                                    <input type="hidden" id="tahun" name="tahun" value="<?php echo $caritba2['tahun'];?>" />
                                    
                                <div class="form-group">
                                  <label for="inputEmail3" class="col-sm-3 control-label">Kegiatan</label>
                                  <div class="col-sm-9">
                                      <select class="form-control" name="kdkegiatan" id="kdkegiatan"/>
                                      <option value="">-- Pilih Kegiatan --</option>
										  <?php
                                              $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM linkmaster2 where kode_user='".$caritba2['kode_user']."' and tahun='".$caritba2['tahun']."' group by kdkegiatan order by nourut");
                                              while($array_jenis=mysqli_fetch_array($jenis)){
                                                echo "<option value=\"$array_jenis[kdkegiatan]\">$array_jenis[kegiatan]</option>\n";
                                              }
                                          ?>
                                      </select>
                                  </div>
                                </div>                                    
                                <div class="form-group">
                                  <label for="inputEmail3" class="col-sm-3 control-label">Sub Kegiatan</label>
                                    <div class="col-sm-9">
                                        <select class="form-control" name="kdsubkegiatan" id="kdsubkegiatan"/>
                                          <?php
                                              
											  $cari=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_rinciana2 where kode_user='".$caritba2['kode_user']."' and tahun='".$caritba2['tahun']."' group by kdkegiatan order by nourut");
											  	while($array_jenis2=mysqli_fetch_array($cari)){
											  		$jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM linkmaster2 where kdkegiatan='".$array_jenis2['kdkegiatan']."' and kode_user='".$array_jenis2['kode_user']."' and tahun='".$array_jenis2['tahun']."' group by kdsubkegiatan order by nourut");
		                                              while($array_jenis=mysqli_fetch_array($jenis)){
														echo($array_jenis['kdsubkegiatan']==$array_jenis2['kdsubkegiatan'])?"<option value='$array_jenis[kdsubkegiatan]' selected>$array_jenis[subkegiatan]</option>":"<option value='$array_jenis[kdsubkegiatan]'>$array_jenis[subkegiatan]</option>";
													  }
												}
                                          ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                  <label for="inputEmail3" class="col-sm-3 control-label">Belanja</label>
                                    <div class="col-sm-9">
                                        <select class="form-control" name="kdbelanja" id="kdbelanja"/>
                                          <?php
											  $cari=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_rinciana2 where kode_user='".$caritba2['kode_user']."' and tahun='".$caritba2['tahun']."' group by kdsubkegiatan order by nourut");
													while($array_jenis2=mysqli_fetch_array($cari)){
											  			$jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM linkmaster2 where kdkegiatan='".$array_jenis2['kdkegiatan']."' and kdsubkegiatan='".$array_jenis2['kdsubkegiatan']."' group by kdbelanja order by nourut");
                                              			while($array_jenis=mysqli_fetch_array($jenis)){
														echo($array_jenis['kdbelanja']==$array_jenis2['kdbelanja'])?"<option value='$array_jenis[kdbelanja]' selected>$array_jenis[belanja]</option>":"<option value='$array_jenis[kdbelanja]'>$array_jenis[kdbelanja]</option>";

                                                //echo "<option value=\"$array_jenis[kdbelanja]\">$array_jenis[belanja]</option>\n";
														}
													}
                                          ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">	
                                    <div class="col-sm-12" id="sisa"></div>
                                </div>          
                                <div class="form-group">
                                  <label for="inputEmail3" class="col-sm-3 control-label">Volume</label>
                                  	<div class="col-sm-9">
                                    	<input type="text" class="form-control" name="volume" id="volume" style="text-align:right" onKeyPress="return hanyaAngka(event)" onKeyUp="sum2();" autocomplete="off">
                                    </div>    
                                </div>

                                <div class="form-group">
                                  <label for="inputEmail3" class="col-sm-3 control-label">Satuan</label>
                                  	<div class="col-sm-9">
                                    	<input type="text" class="form-control" name="satuan" id="satuan" autocomplete="off">
                                    </div>    
                                </div>

                                <div class="form-group">
                                  <label for="inputEmail3" class="col-sm-3 control-label">Harga</label>
                                  	<div class="col-sm-9">
                                    	<input type="text" class="form-control" name="harga" id="harga" style="text-align:right" onKeyPress="return hanyaAngka(event)" onKeyUp="sum2();" autocomplete="off">
                                    </div>    
                                </div>
                                <div class="form-group">
                                  <label for="inputEmail3" class="col-sm-3 control-label">Jumlah Harga</label>
                                  <div class="col-sm-9">
                                    <input type="text" class="form-control" name="jmlharga" id="jmlharga" style="text-align:right">
                                  </div>
                                </div>                                    
                                <div class="form-group">
                                  <label for="inputEmail3" class="col-sm-2 control-label">PPn</label>
                                  <div class="col-sm-4">
                                    <input type="text" class="form-control" name="ppn" id="ppn" style="text-align:right" onKeyPress="return hanyaAngka(event)" autocomplete="off">
                                  </div>
                                  <label for="inputEmail3" class="col-sm-2 control-label">PPh</label>
                                  <div class="col-sm-4">
                                    <input type="text" class="form-control" name="pph" id="pph" style="text-align:right" onKeyPress="return hanyaAngka(event)" autocomplete="off">
                                  </div>
                                </div>                                    
                                <div class="form-group">
                                  <label for="inputEmail3" class="col-sm-2 control-label">Daerah</label>
                                  <div class="col-sm-4">
                                    <input type="text" class="form-control" name="daerah" id="daerah" style="text-align:right" onKeyPress="return hanyaAngka(event)" autocomplete="off">
                                  </div>

                                  <label for="inputEmail3" class="col-sm-2 control-label">Lainnya</label>
                                  <div class="col-sm-4">
                                    <input type="text" class="form-control" name="lainnya" id="lainnya" style="text-align:right" onKeyPress="return hanyaAngka(event)" autocomplete="off">
                                  </div>
								</div>
                                <div class="form-group">
                                  <div class="col-sm-6">
                                      <select class="form-control" name="jenispph" id="jenispph"/>
                                      <option value="">-- Pilih Jenis PPh --</option>
										  <?php
                                              $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_pph order by nourut");
                                              while($array_jenis=mysqli_fetch_array($jenis)){
                                                echo "<option value=\"$array_jenis[nourut]\">$array_jenis[jenispph]</option>\n";
                                              }
                                          ?>
                                      </select>
                                  </div>
                                  <div class="col-sm-6">
                                      <select class="form-control" id="pembayaran" name="pembayaran"/>
                                        <option value="">Pilih Pembayaran</option>
                                        <option value="1">Tunai / Cash</option>
                                        <option value="2">Transfer</option>
                                      </select>
                                  </div>
                                </div>  
						</form>						
					<div class="modal-footer">
						<button type="button" onClick="submitUser()" class="btn btn-success" data-dismiss="modal">Ya</button>
						<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
					</div>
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
						url: "modul/mod_keuangan/cruda2_a.php",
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
				$("#myModalLabel3").html("Edit Data");
				$("#nourut").val(data.nourut);
				$("#type").val("edit");
				$("#kdkegiatan").val(data.kdkegiatan);
				$("#kdsubkegiatan").val(data.kdsubkegiatan);
				$("#kdbelanja").val(data.kdbelanja);
				$("#volume").val(data.volume);
				$("#satuan").val(data.satuan);
				$("#harga").val(data.harga);
				$("#jmlharga").val(data.jmlharga);
				$("#ppn").val(data.ppn);
				$("#pph").val(data.pph);
				$("#jenispph").val(data.jenispph);
				$("#daerah").val(data.daerah);
				$("#lainnya").val(data.lainnya);
				$("#pembayaran").val(data.pembayaran);
				$("#kodegabungana").val(data.kodegabungana);
				//$("#kdgabungan").val(data.kodegabungana);
				$("#myModals").modal("show");
			}
			
			//Submit Untuk Eksekusi Tambah/Edit/Hapus Data 
			function submitUser()
			{
				var formData = $("#formUser").serialize();
				waitingDialog.show();
				$.ajax({
					type: "POST",
					url: "modul/mod_keuangan/cruda2_a.php",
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
					url: "modul/mod_keuangan/cruda2_a.php",
					dataType: 'json',
					data: {nourut:nourut,type:"get"},
					success: function(data) {
						$("#removeWarning").show();
						$("#myModalLabel3").html("Hapus Data");
						$("#nourut").val(data.nourut);
						$("#kdkegiatan").val(data.kdkegiatan).attr("disabled","true");
						$("#kdsubkegiatan").val(data.kdsubkegiatan);
						$("#kdbelanja").val(data.kdbelanja);
						//$("#kdsubkegiatan").val(data.kdsubkegiatan).attr("disabled","true");
						//$("#kdbelanja").val(data.kdbelanja).attr("disabled","true");
						$("#volume").val(data.volume).attr("disabled","true");
						$("#satuan").val(data.satuan).attr("disabled","true");
						$("#harga").val(data.harga).attr("disabled","true");
						$("#jmlharga").val(data.jmlharga).attr("disabled","true");
						$("#ppn").val(data.ppn).attr("disabled","true");
						$("#pph").val(data.pph).attr("disabled","true");
						$("#jenispph").val(data.jenispph).attr("disabled","true");
						$("#daerah").val(data.daerah).attr("disabled","true");
						$("#lainnya").val(data.lainnya).attr("disabled","true");
						$("#pembayaran").val(data.pembayaran).attr("disabled","true");
						$("#kodegabungana2").val(data.kodegabungana2).attr("disabled","true");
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
				$("#kdkegiatan").val("").removeAttr( "disabled" );
				$("#kdsubkegiatan").val("").removeAttr( "disabled" );
				$("#kdbelanja").val("").removeAttr( "disabled" );
				$("#volume").val("").removeAttr( "disabled" );
				$("#satuan").val("").removeAttr( "disabled" );
				$("#harga").val("").removeAttr( "disabled" );
				$("#jmlharga").val("").removeAttr( "disabled" );
				$("#ppn").val("").removeAttr( "disabled" );
				$("#pph").val("").removeAttr( "disabled" );
				$("#jenispph").val("").removeAttr( "disabled" );
				$("#daerah").val("").removeAttr( "disabled" );
				$("#lainnya").val("").removeAttr( "disabled" );
				$("#pembayaran").val("").removeAttr( "disabled" );
				$("#kdgabungan").val("").removeAttr( "disabled" );
				$("#realisasi").val("").removeAttr( "disabled" );
				$("#sisaanggaran").val("").removeAttr( "disabled" );
				$("#sisa").val("").removeAttr( "disabled" );
				$("#campuran").val("").removeAttr( "disabled" );
			}
			
			
		function hanyaAngka(evt) {
		  var charCode = (evt.which) ? evt.which : event.keyCode
		   if (charCode > 31 && (charCode < 48 || charCode > 57))
 
		    return false;
		  return true;
		}

function sum2() {
      var txtFirstNumberValue = document.getElementById('volume').value;
      var txtSecondNumberValue = document.getElementById('harga').value;
      var result = parseInt(txtFirstNumberValue) * parseInt(txtSecondNumberValue);
      if (!isNaN(result)) {
         document.getElementById('jmlharga').value = result;
      }
}

function sum() {
      //var txtFirstNumberValue = document.getElementById('volume2').value;
      //var txtSecondNumberValue = document.getElementById('harga2').value;
      //var result = parseInt(txtFirstNumberValue) * parseInt(txtSecondNumberValue);
      //if (!isNaN(result)) {
         //document.getElementById('jmlharga2').value = result;
			//$("#jmlharga2").value.mask('000.000.000', {reverse: true});
      //}
}
   
/* Tanpa Rupiah */
    var harga2 = document.getElementById('harga2');
    harga2.addEventListener('keyup', function(e)
    {
        harga2.value = formatRupiah(this.value);
    });

    var ppn2 = document.getElementById('ppn2');
    ppn2.addEventListener('keyup', function(e)
    {
        ppn2.value = formatRupiah(this.value);
    });
    
    var pph2 = document.getElementById('pph2');
    pph2.addEventListener('keyup', function(e)
    {
        pph2.value = formatRupiah(this.value);
    });

    var daerah2 = document.getElementById('daerah2');
    daerah2.addEventListener('keyup', function(e)
    {
        daerah2.value = formatRupiah(this.value);
    });

    var lainnya2 = document.getElementById('lainnya2');
    lainnya2.addEventListener('keyup', function(e)
    {
        lainnya2.value = formatRupiah(this.value);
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
<?PHP
//	}else{
	//	echo"<h1>404 Error Page</h1>";
	//}
