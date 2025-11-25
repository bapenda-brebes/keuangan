<?PHP
$hakakses=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_hak_akses where kode_user='".$_SESSION['kode_user']."'"));
$kodebagian=$hakakses['kodebagian'];
$sppd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_sppd where nogabungan='".$_GET['nogabungan']."' and kodebagian='".$kodebagian."'"));
if($sppd){
//$cari=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_sppd where kodegabungan='$no_agenda$tahun$kodebagian'"));

$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_sppd where tahun='$tahun_sppd'");
$jumlah_record=mysqli_num_rows($hitung);
$no=$jumlah_record;
?>
<section class="header">
  <ol class="breadcrumb">
    <li><a href="#"><i class="glyphicon glyphicon-user"></i> SPPD BAGIAN UMUM SETDA KABUPATEN BREBES</a></li>
  </ol>
</section>
<div class="box box-solid box-info">
  <div class="box-header with-border">
    <h3 class="box-title"><i class="fa fa-user"></i> Tambah Pengikut</h3>
      <div class="box-tools pull-right">
      </div>
  </div><!-- /.box-header --><br/>
	<form enctype="multipart/form-data" class="form-horizontal" action="?modul=sppd&file=validasi6" method="post" onSubmit="return validasi_input(this)"/>
    	<div class="box-body">
              <div style="left:inherit" class="col-sm-1">Nama</div>
 			  <font style="vertical-align:inherit"><span id="pesan"></span></font>
              <div class="col-sm-6">
                  <select class="form-control select2" name="nip" id="nip"/>
                  <option value="">-- Pilih Pengikut Perjalanan Dinas --</option>
					  <?php
                          $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_data where kodebagian='".$kodebagian."' and posisi='Aktif' order by kd_gol");
                          while($array_jenis=mysqli_fetch_array($jenis)){
                            echo "<option value=\"$array_jenis[NIPBARU2]\">$array_jenis[NAMA] || $array_jenis[NIPBARU2]</option>\n";
                          }
                      ?>
                  </select>
              </div>
              <div class="col-sm-1">
                <button type="submit" id="simpan" name="simpan" class="btn btn-success"><i class="glyphicon glyphicon-floppy-saved"></i> Simpan</button>
              </div>
        </div><br/>  
                <input type="hidden" class="form-control" name="tgl_berangkat" id="tgl_berangkat" value="<?php echo tgl_indonesia2($sppd['tgl_berangkat']);?>">
                <input type="hidden" class="form-control" name="tgl_kembali" id="tgl_kembali" value="<?php echo tgl_indonesia2($sppd['tgl_kembali']);?>">
                <input type="hidden" class="form-control" name="tahun" id="tahun" value="<?php echo $sppd['tahun'];?>">
                <input type="hidden" class="form-control" name="no_agenda" id="no_agenda" value="<?php echo $sppd['no_agenda'];?>">
                <input type="hidden" class="form-control" name="kodebagian" id="kodebagian" value="<?php echo $kodebagian;?>">
                <input type="hidden" class="form-control" name="nogabungan" id="nogabungan" value="<?php echo $_GET['nogabungan'];?>">
	</form>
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
                                        "sAjaxSource": "modul/mod_sppd/serverSidepengikut.php", // Load Data
                                        "sServerMethod": "POST",
                                        "fnServerData": function ( sSource, aoData, fnCallback ) {
                                                aoData.push(
                                                    { "name": "table", "value": "<?php echo $_GET['nogabungan'] ;?>" },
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
                                        { "orderable": false, "targets": 5, "searchable": true }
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
                                      <h3 class="box-title"><a href="?modul=sppd&file=proses&tahun=<?php echo $sppd['tahun'];?>"><i class="glyphicon glyphicon-arrow-left"></i> Daftar Pengikut dengan Nomor Agenda : <?php echo $sppd['no_agenda'];?> dan Tahun : <?php echo $sppd['tahun'];?></a></h3>
                                    <div class="box-tools pull-right">
                                      <a data-toggle="modal" data-target="#kp" title="Cetak Halaman Depan"><button type="button" class="btn btn-success"><i class="glyphicon glyphicon-print"></i> Halaman Depan</button></a>
                                      <a data-toggle="modal" data-target="#kp2" title="Cetak Halaman Belakang"><button type="button" class="btn btn-success"><i class="glyphicon glyphicon-print"></i> Halaman Belakang</button></a>
                                      <a data-toggle="modal" data-target="#kp3" title="Cetak SPT"><button type="button" class="btn btn-success"><i class="glyphicon glyphicon-print"></i> SPT</button></a>
                                    </div>
                                    </div><!-- /.box-header -->
                                    <div class="box-body">
                                        <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                            <thead>
                                                <tr style="font-size:12px">
                                                    <th><center>Nomor</center></th>
                                                    <th><center>Nama<br />NIP</center></th>
                                                    <th><center>Berangkat<br />Kembali</center></th>
                                                    <th><center>Tujuan</center></th>
                                                    <th><center>Nama Yang Diikuti</center></th>
                                                    <th style="width:50px;"><center>Action</center></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>                
<!--modal Halaman Depan-->
        <div class="modal fade" id="kp" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        Cetak Halaman Depan SPPD
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="halamandepan.php" target="_blank">
                    <input type="hidden" value="<?php echo $_GET['nogabungan'];?>" name="nogabungan">
                    <div class="panel-body">
                        <div class="form-group">
                            <div class="col-sm-4">
	                        	<label>Nomor Agenda</label> : <?php echo $sppd['no_agenda'];?>
                            </div>
                            <div class="col-sm-3">
	                        	<label>dan Tahun</label> : <?php echo $sppd['tahun'];?>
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
<!--modal Halaman Belakang-->
        <div class="modal fade" id="kp2" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        Cetak Halaman Belakang SPPD
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="halamanbelakang.php" target="_blank">
                    <input type="hidden" value="<?php echo $_GET['nogabungan'];?>" name="nogabungan">
                    <div class="panel-body">
                        <div class="form-group">
                            <div class="col-sm-4">
	                        	<label>Nomor Agenda</label> : <?php echo $sppd['no_agenda'];?>
                            </div>
                            <div class="col-sm-3">
	                        	<label>dan Tahun</label> : <?php echo $sppd['tahun'];?>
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
<!--modal SPT-->
        <div class="modal fade" id="kp3" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        Cetak SPT SPPD
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="spt.php" target="_blank">
                    <input type="hidden" value="<?php echo $_GET['nogabungan'];?>" name="nogabungan">
                    <div class="panel-body">
                        <div class="form-group">
                            <div class="col-sm-4">
	                        	<label>Nomor Agenda</label> : <?php echo $sppd['no_agenda'];?>
                            </div>
                            <div class="col-sm-3">
	                        	<label>dan Tahun</label> : <?php echo $sppd['tahun'];?>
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
						<h4 class="modal-title" id="myModalLabel">Tambah Nama Jabatan</h4>
					</div>
					<div class="modal-body">
						
						<div class="alert alert-danger" role="alert" id="removeWarning">
							<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
							<span class="sr-only">Error:</span>
							Anda yakin ingin menghapus Nama PNS ini .. ?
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
                                            url: "modul/mod_sppd/crudpengikut.php",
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
                                        $("#myModalLabel").html("Tambah Data");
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
                                    /*$("#kd_gol").val(data.kd_gol);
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
                                    $("#tmt").val(tanggal1+"-"+bulan1+"-"+tahun1);*/
                                    $("#myModals").modal("show");
                                }
                                
                                //Submit Untuk Eksekusi Tambah/Edit/Hapus Data 
                                function submitUser()
                                {
                                    var formData = $("#formUser").serialize();
                                    waitingDialog.show();
                                    $.ajax({
                                        type: "POST",
                                        url: "modul/mod_sppd/crudpengikut.php",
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
                                        url: "modul/mod_sppd/crudpengikut.php",
                                        dataType: 'json',
                                        data: {nomor:nomor,type:"get"},
                                        success: function(data) {
                                            $("#removeWarning").show();
                                            $("#myModalLabel").html("Hapus Data");
                                            $("#nomor").val(data.nomor);
                                            $("#nip").val(data.nip).attr("disabled","true");
                                            /*$("#kd_gol").val(data.kd_gol).attr("disabled","true");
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
                                                $("#tmt").val(tanggal1+"-"+bulan1+"-"+tahun1).attr("disabled","true");*/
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
<script type="text/javascript">
function validasi_input(form){
	if(form.nip.value==""){
		alert("Anda Belum memilih Nama Pengikut SPPD ... !");
		form.nip.focus();
		return (false);
	}
return (true);
}
</script>
<script>
    $(function(){

        $("#cari").click(function(){
            $("#myModal2").modal("show");
        })
        
        $("#caribuku").keyup(function(){
            var caribuku=$("#caribuku").val();
			$.ajax({
				url:"modul/mod_sppd/carijabatan3.php",
				type:"POST",
				data:"caribuku="+caribuku,
				cache:false,
				success:function(html){
					$("#tampilbuku").html(html);
				}
			})
        })
		$("#cari").click(function(){
			var caribuku=$("#caribuku").val();
			$.ajax({
				url:"modul/mod_sppd/carijabatan3.php",
				type:"POST",
				data:"caribuku="+caribuku,
				cache:false,
				success:function(html){
					$("#tampilbuku").html(html);
				}
			})
		})
        $(".tambah").click(function(){
			alert("Masuk");
			var nip=$.attr("nip");
            var nama=$.attr("nama");
            var jabatan=$.attr("jabatan");
            var gol=$.attr("gol");
            var pangkat=$.attr("pangkat");
			
            $("#nip").val(nip);
            $("#nama").val(nama);
            $("#jabatan").val(jabatan);
            $("#gol").val(gol);
            $("#pangkat").val(pangkat);
            $("#myModal2").modal("hide");
        })		
	})
	
	$(document).ready(function(){
		$("#nip").change(function(){
			$("#pesan").html("");
			var tgl_berangkat=$("#tgl_berangkat").val();
			var tgl_kembali=$("#tgl_kembali").val();
			var nip=$("#nip").val();
			var tahun=$("#tahun").val();
			var no_agenda=$("#no_agenda").val();
			var simpan=$("#simpan").val();
			//var nama=$("#nama").val();
			//alert('Masuk');
	$.ajax({
			type : "POST",
			url	 : "validasi7.php",
			data : "tgl_berangkat="+tgl_berangkat+"&tgl_kembali="+tgl_kembali+"&nip="+nip+"&tahun="+tahun+"&no_agenda="+no_agenda,
			success : function(data) {
				
				if(data==0){
                    $("#simpan").val(data.simpan).removeAttr( "disabled" );
					//alert('Masuk');
				} else {
                    alert('NIP : '+nip+' Tidak Bisa Menjadi Pengikut');
					//$("#pesan").html('<img src="img/loading.gif"> NIP '+nip+' Tidak Bisa Menjadi Pengikut');
					$("#simpan").val(data.simpan).attr("disabled","true");
                    //$("#simpan").val(data.simpan).removeAttr( "disabled" );
					//$("#nip").focus();
				}
			}
	});
	})
	});
	
	function simpan(){  
		$("#loading").html('loading...');  
		$.post("?modul=sppd&file=validasi6.php", $("form").serialize(), function(hasil){  
			$("#loading").html(hasil);
			window.location.href="?modul=sppd&file=pengikut.php";
			loadData(); //optional, untuk langsung menampilkan data
		});  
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
	}else{
		echo"<h1>404 Error Page</h1>";
	}
