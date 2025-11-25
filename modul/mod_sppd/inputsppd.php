<html lang="en">
<head>
<script src="js/bootstrap.min.js"></script>
<script src="js/typeahead.min.js"></script>
<script type="text/javascript"></script>
<script>


	$(document).ready(function(){
		$("#tgl_berangkat").change(function(){
			$("#pesan").html("");
			var tgl_berangkat=$("#tgl_berangkat").val();
			var nip=$("#nip").val();
			//var ket=$("#ket").val();
		$.ajax({
				type : "POST",
				url	 : "validasi.php",
				data : "tgl_berangkat="+tgl_berangkat+"&nip="+nip,
				success : function(data) {
					if(data==0){
						$("#tgl_kembali").val(data.tgl_kembali).removeAttr( "disabled" );
					} else {
						//alert('Tanggal : '+tgl_berangkat+' Sudah Digunakan !');
						$("#pesan").html('<img src="img/loading.gif"> '+tgl_berangkat +' Tanggal Ini Tidak Valid');
						$("#tgl_kembali").val(data.tgl_kembali).attr("disabled","true");
						//$("#tgl_berangkat").val("");
						$("#tgl_berangkat").focus();
					}
				}
		});
		});
	});

	$(document).ready(function(){
		$("#tgl_kembali").change(function(){
			$("#pesan2").html("");
			var tgl_berangkat=$("#tgl_berangkat").val();
			var tgl_kembali=$("#tgl_kembali").val();
			var nip=$("#nip").val();
			var kendaraan=$("#kendaraan").val();
			if(tgl_kembali < tgl_berangkat){
				$("#pesan2").html('<img src="img/loading.gif"> Tanggal Kembali Lebih Kecil');
				$("#tgl_kembali").focus();
			}else{
			}
				$.ajax({
						type : "POST",
						url	 : "validasi2.php",
						data : "tgl_berangkat="+tgl_berangkat+"&tgl_kembali="+tgl_kembali+"&nip="+nip,
						success : function(data) {
							if(data==0){
								$("#tgl_surat").val(data.tgl_surat).removeAttr( "disabled" );
								$("#kendaraan").val(data.kendaraan).removeAttr( "disabled");
								$("#pesan3").html('');
							} else {
								$("#pesan2").html('<img src="img/loading.gif"> Tanggal Ini Tidak Valid');
								$("#tgl_surat").val(data.tgl_surat).attr("disabled","true");
								$("#kendaraan").val(data.kendaraan).attr("disabled","true");
								$("#tgl_kembali").focus();
							}
						}
				});
		});
	});

	$(document).ready(function(){
		$("#tgl_surat").change(function(){
			$("#pesan3").html("");
			var tgl_surat=$("#tgl_surat").val();
			var eselon=$("#eselon").val();
			var kodebagian=$("#kodebagian").val();
			var nip=$("#nip").val();
		$.ajax({
				type : "POST",
				url	 : "validasi3.php",
				data : "tgl_surat="+tgl_surat+"&kodebagian="+kodebagian+"&nip="+nip+"&eselon="+eselon,
				success : function(data) {
					if(data==0){
					} else {
						$("#pesan3").html('Penanda Tangan SPPD Sedang Tidak Berada di Tempat');
						$("#kendaraan").focus();
						//$("#pesan3").html('');
					}
				}
		});
		});
	});

	$(document).ready(function(){
		$("#kendaraan").change(function(){
			$("#pesan4").html("");
			var tgl_berangkat=$("#tgl_berangkat").val();
			var tgl_kembali=$("#tgl_kembali").val();
			var tahun=$("#tahun").val();
			var kendaraan=$("#kendaraan").val();
			var nip=$("#nip").val();
			var kd_lokasi=$("#kd_lokasi").val();
		$.ajax({
				type : "POST",
				url	 : "validasi4.php",
				data : "tgl_berangkat="+tgl_berangkat+"&tahun="+tahun+"&tgl_kembali="+tgl_kembali+"&kendaraan="+kendaraan+"&nip="+nip+"&kd_lokasi="+kd_lokasi,
				success : function(data) {
					if(data==0){
						$("#anggaran").val(data.anggaran).removeAttr( "disabled" );
						$("#perihal").val(data.perihal).removeAttr( "disabled" );
						//$("#pesan3").html('');
					} else {
						$("#pesan4").html('<img src="img/loading.gif"> Kendaraan Sedang Dipakai');
						$("#anggaran").val(data.anggaran).attr("disabled","true");
						$("#perihal").val(data.perihal).attr("disabled","true");
						$("#kendaraan").focus();
					}
				}
		});
		});
	});

	$(document).ready(function(){
		$("#nip").change(function(){
			$("#pesan5").html("");
			var tgl_berangkat=$("#tgl_berangkat").val();
			var tgl_kembali=$("#tgl_kembali").val();
			var nip=$("#nip").val();
		$.ajax({
				type : "POST",
				url	 : "validasi8.php",
				data : "tgl_berangkat="+tgl_berangkat+"&tahun="+tahun+"&tgl_kembali="+tgl_kembali+"&nip="+nip,
				success : function(data) {
					if(data==0){
						$("#tgl_berangkat").val(data.tgl_berangkat).removeAttr( "disabled" );
						$("#tgl_kembali").val(data.tgl_kembali).removeAttr( "disabled" );
						//$("#pesan5").html(nama);
					} else {
						$("#pesan5").html('<img src="img/loading.gif"> '+nip+' Tidak Bisa dipakai untuk SPPD');
						$("#tgl_berangkat").val(data.tgl_berangkat).attr("disabled","true");
						$("#tgl_kembali").val(data.tgl_kembali).attr("disabled","true");
						$("#nip").focus();
					}
				}
		});
		});
	});



    $(function(){
		$("#simpan").click(function(){
		  var tahun = $("#tahun").val();
		  var nama = $("#nama").val();
		  var nip = $("#nip").val();
		  var gol = $("#gol").val();
		  var pangkat = $("#pangkat").val();
		  var jabatan = $("#jabatan").val();
		  var kd_lokasi = $("#kd_lokasi").val();
		  var tgl_berangkat = $("#tgl_berangkat").val();
		  var tgl_kembali = $("#tgl_kembali").val();
		  var tgl_surat = $("#tgl_surat").val();
		  var anggaran = $("#anggaran").val();
		  var kendaraan = $("#kendaraan").val();
		  var perihal = $("#perihal").val();
		  var kepada = $("#kepada").val();		
		  var ket = $("#ket").val();		
		  var kodebagian = $("#kodebagian").val();		
		  var nourut = $("#nourut").val();
			if(nip==""){
				//alert('Anda Belum Memilih Nama PNS ... !');
				showModals();
				$("#pesankonfirmasi").html("Maaf Anda Belum Memilih Nama PNS Untuk Perjalanan Dinas .. !");
			}else if(nourut==""){
				showModals();
				$("#pesankonfirmasi").html("Maaf Anda Belum Memilih TTD SPPD .. !");
			}else if(kd_lokasi==""){
				showModals();
				$("#pesankonfirmasi").html("Maaf Anda Belum Memilih Tujuan SPPD .. !");
			}else if(tgl_berangkat==""){
				showModals();
				$("#pesankonfirmasi").html("Maaf Anda Belum Menulis Tanggal Berangkat Untuk Perjalanan Dinas .. !");
			}else if(tgl_kembali==""){
				showModals();
				$("#pesankonfirmasi").html("Maaf Anda Belum Menulis Tanggal Kembali Untuk Perjalanan Dinas .. !");
			}else if(tgl_surat==""){
				showModals();
				$("#pesankonfirmasi").html("Maaf Anda Belum Menulis Tanggal SPPD Untuk Perjalanan Dinas .. !");
			}else if(kendaraan==""){
				showModals();
				$("#pesankonfirmasi").html("Maaf Anda Belum Memilih Kendaraan Untuk Perjalanan Dinas .. !");
			}else if(anggaran==""){
				showModals();
				$("#pesankonfirmasi").html("Maaf Anda Belum Menulis Jenis Anggaran Untuk Perjalanan Dinas .. !");
			}else if(perihal==""){
				showModals();
				$("#pesankonfirmasi").html("Maaf Anda Belum Menulis Maksud Tujuan Untuk Perjalanan Dinas .. !");
			}else if(kepada==""){
				showModals();
				$("#pesankonfirmasi").html("Maaf Anda Belum Memilih Pengelola Untuk Perjalanan Dinas .. !");
			}else if(ket==""){
				showModals();
				$("#pesankonfirmasi").html("Maaf Anda Belum Memilih Keterangan .. !");
			}else{
				$.ajax({
					url: "modul/mod_sppd/simpansppd.php",
					data : "tahun="+tahun+"&nama="+nama+"&nip="+nip+"&gol="+gol+"&pangkat="+pangkat+"&jabatan="+jabatan+"&nourut="+nourut+"&tgl_berangkat="+tgl_berangkat+"&tgl_kembali="+tgl_kembali+"&tgl_surat="+tgl_surat+"&anggaran="+anggaran+"&kendaraan="+kendaraan+"&perihal="+perihal+"&kepada="+kepada+"&ket="+ket+"&kodebagian="+kodebagian+"&kd_lokasi="+kd_lokasi,
					cache: false,
					success: function(msg){
					$("#nomor").html(msg);
					  var no_surat = $("#no_surat").val();
					  var selisih = $("#selisih").val();
					  if (selisih<0) {
						  showModals();
		  				  $("#pesankonfirmasi").html('Tanggal Kembali lebih kecil dari Tanggal Berangkat');
						  //alert('Tanggal Kembali lebih kecil dari Tanggal Berangkat');
						  $("#tgl_kembali").focus();
					  }else{
						  showModals2();
		  				  $("#pesankonfirmasi2").html('Data Berhasil Disimpan dengan Nomor SPPD : '+no_surat);
						  //alert('Data Berhasil Disimpan dengan Nomor SPPD : '+no_surat);
						  //window.location.href="?modul=sppd&file=proses&tahun="+tahun;
					  }
					}
				});
			}
		});
	});

//Tampilkan Modal 
function showModals() {
	$("#myModals").modal("show");
	waitingDialog.show();
	waitingDialog.hide();
	clearModals();
}
function clearModals() {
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
<!-- Modal konfirmasi -->
<div class="modal fade" id="myModals" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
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
<?PHP
$hakakses=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_hak_akses where kode_user='".$_SESSION['kode_user']."'"));
//echo $hakakses['kodebagian'];
//print_r($_SESSION['kode_user']);
if(isset($_POST['tahun'])){
	$tahun_sppd=$_POST['tahun'];
}elseif(isset($_GET['tahun'])){
	$tahun_sppd=$_GET['tahun'];
}
$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_sppd where tahun='$tahun_sppd' and kodebagian='".$hakakses['kodebagian']."'");
$jumlah_record=mysqli_num_rows($hitung);
$no=$jumlah_record;
?>
<section class="header">
  <ol class="breadcrumb">
    <li><a href="#"><i class="glyphicon glyphicon-user"></i> SPPD BAGIAN UMUM SETDA KABUPATEN BREBES</a></li>
  </ol>
</section>
<div class="box box-solid box-success">
  <!-- form start -->
        <div class="box-header with-border">
          <h3 class="box-title"><a href="?modul=sppd&file=proses&tahun=<?php echo $tahun_sppd;?>"><i class="glyphicon glyphicon-arrow-left"></i> Input SPPD Tahun <?php echo $tahun_sppd;?></a></h3>
            <div class="box-tools pull-right">
		        <a href="#"><button type="button" title="Back" class="btn btn-success">Jumlah Data : <?php echo $no;?></button></a>
            </div>
        </div><!-- /.box-header -->
	    <div class="box-body">
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
                  <div style="left:inherit" class="col-sm-3"></div>
              <div class="col-sm-2">
                <input type="hidden" name="tahun" id="tahun" class="form-control" value="<?php echo $tahun_sppd ;?>"/>
                <input type="hidden" name="kodebagian" id="kodebagian" class="form-control" value="<?php echo $hakakses['kodebagian'];?>"/>
              </div>
              <div class="col-sm-4" id="nomor">
                  <input type="hidden" name="no_surat" id="no_surat"/>
              </div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Nama</div>
              <div class="col-sm-8">
                  <select class="form-control select2" name="nip" id="nip"/>
                  <option value="">-- Pilih Nama PNS --</option>
					  <?php
                          $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_data where kodebagian='".$hakakses['kodebagian']."' and posisi='Aktif' order by kd_gol");
                          while($array_jenis=mysqli_fetch_array($jenis)){
                            echo "<option value=\"$array_jenis[NIPBARU2]\">$array_jenis[NAMA]</option>\n";
                          }
                      ?>
                  </select>
			  </div>
		  </div>          


          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3"></div>
 			  <font style="vertical-align:inherit"><span id="pesan5"></span></font>
	          <div class="col-sm-8" id="nama"></div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Tujuan Perjalanan Dinas</div>
              <div class="col-sm-8">
                  <select class="form-control select2" name="kd_lokasi" id="kd_lokasi"/>
                  <option value="">-- Pilih Tujuan Perjalanan Dinas --</option>
					  <?php
                          $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_lokasi order by nourut");
                          while($array_jenis=mysqli_fetch_array($jenis)){
                            echo "<option value=\"$array_jenis[nourut]\">$array_jenis[lokasi]</option>\n";
                          }
                      ?>
                  </select>
			  </div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3"></div>
              <div class="col-sm-3">
                <input type="hidden" class="form-control" name="kd_lokasi" id="kd_lokasi" readonly="readonly">
                <!--<input type="text" name="kodekla" class="form-control" autocomplete="off" required/>-->
              </div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>	
              <div style="left:inherit" class="col-sm-3">Tanggal Berangkat dan Tanggal Kembali</div>
 			  <font style="vertical-align:inherit"><span id="pesan"></span></font>
              <div class="col-sm-2">
                 <input type="text" name="tgl_berangkat" class="form-control" id="tgl_berangkat" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>              </div>
 			  <font style="vertical-align:inherit"><span id="pesan2"></span></font>
              <div class="col-sm-2">
                 <input type="text" name="tgl_kembali" class="form-control" id="tgl_kembali" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>              </div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>	
              <div style="left:inherit" class="col-sm-3">Tanggal SPPD</div>
 			  <font style="vertical-align:inherit"><span id="pesan3"></span></font>
              <div class="col-sm-2">
                 <input type="text" name="tgl_surat" class="form-control" id="tgl_surat" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>              </div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Kendaraan</div>
 			  <font style="vertical-align:inherit"><span id="pesan4"></span></font>
              <div class="col-sm-2">
                  <select class="form-control" name="kendaraan" id="kendaraan"/>
                  <option value="">Pilih Kendaraan</option>
                            <?php
                                $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_nopol where aktif='Aktif' order by kd_nopol");
                                while($array_jenis=mysqli_fetch_array($jenis)){
                                  echo "<option value=\"$array_jenis[kendaraan]\">$array_jenis[kendaraan]</option>\n";
                                }
                            ?>
                  </select>
              </div>
		  </div>             
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Dari Anggaran</div>
              <div class="col-sm-3">
                <input type="text" name="anggaran" id="anggaran" class="form-control" autocomplete="off"/>
              </div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Maksud Tujuan</div>
              <div class="col-sm-8">
                <textarea type="text" name="perihal" id="perihal" rows="4" class="form-control"/></textarea>
              </div>
		  </div>
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">TTD SPPD</div>
              <div class="col-sm-8">
                  <select class="form-control select2" name="nourut" id="nourut"/>
                  <option value="">-- Pilih TTD SPPD --</option>
					  <?php
                          $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_tahun where kodebagian='".$hakakses['kodebagian']."' and posisi='Aktif' order by nourut");
                          while($array_jenis=mysqli_fetch_array($jenis)){
                            echo "<option value=\"$array_jenis[nourut]\">$array_jenis[bupati]</option>\n";
                          }
                      ?>
                  </select>
			  </div>
		  </div>          
          <div class="box-body" style="background-color:#ccccff">
                  <div class="form-actions text-right">
                        <button type="button" id="simpan" name="simpan" class="btn btn-flat btn-success"/><i class="glyphicon glyphicon-floppy-saved"></i> Simpan</button>
                  </div>
         </div>	
		</div>
  	</div>
</div>  
<!-- /form modal -->
<div class="modal fade" id="baru" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                </button>
                Anda Yakin Data Ini Sudah Benar dan Mau Disimpan ?
            </div>
            <div class="modal-footer">
                  <button type="submit" class="btn btn-flat btn-success">OK</button>
                  <button type="button" class="btn btn-flat btn-danger" data-dismiss="modal">Batal</button>
            </div>
		</div>
	</div>
</div>                              
</form>  
<!-- penting
        <script type="text/javascript"> 
            function simpan(){  
                $("#loading").html('loading...');  
                $.post("?modul=sppd&file=simpansuratmasuk", $("form").serialize(), function(hasil){  
                    $("#loading").html(hasil);
					window.location.href="?modul=sppd&file=inputsuratmasuk";
                    loadData(); //optional, untuk langsung menampilkan data
                });  
            }  
        </script>    
-->          		                        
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
            <div class="modal fade" id="myModal3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    Ketik Nama Lokasi
                  </div>
                  <div class="panel-body">
                        <div class="form-group">
                            <div class="col-sm-12">
                                <input type="text" name="lokasi" id="caribuku2" class="form-control" autocomplete="off"/>
                            </div>
                        </div><br />
                        <div class="form-group">                        
 	                       <div id="tampilbuku2" class="col-lg-12"></div>
                        </div>   
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-xs btn-success" data-dismiss="modal">Batal</button>
                  </div>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
<!-- Modal Penyimpanan Data -->
<div class="modal fade" id="myModals2" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"></span></button>
                <h4 class="modal-title" id="myModalLabel">Penyimpanan Data</h4>
            </div>    
                <form  class="form-horizontal" name="f1" method="post" action="?modul=sppd&file=proses&tahun=<?php echo $tahun_sppd;?>"/>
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
</BODY>
</HTML>