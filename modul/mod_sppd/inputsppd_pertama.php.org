<?php
//print_r($_GET);
//$tahun=$_POST['tahun'];
?>
<HTML>
<HEAD>
</HEAD>
<BODY>
		<!-- Modal Popup -->
<form enctype="multipart/form-data" class="form-horizontal" action="?modul=sppd&file=simpansppd" method="post"/>
<?PHP
if(isset($_POST['tahun'])){
	$tahun_sppd=$_POST['tahun'];
}elseif(isset($_GET['tahun'])){
	$tahun_sppd=$_GET['tahun'];
}
$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_sppd where tahun='$tahun_sppd'");
$jumlah_record=mysqli_num_rows($hitung);
$no=$jumlah_record;
?>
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
                <input type="hidden" name="tahun" id="tahun" class="form-control" readonly value="<?php echo $tahun_sppd ;?>"/>
              </div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Nama</div>
              <div class="col-sm-8">
                  <select class="form-control select2" name="nip" id="nip"/>
                  <option Placeholder="Nama PNS"></option>
					  <?php
                          $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_data order by kd_gol");
                          while($array_jenis=mysqli_fetch_array($jenis)){
                            echo "<option value=\"$array_jenis[NIPBARU2]\">$array_jenis[NAMA] || $array_jenis[NIPBARU2]</option>\n";
                          }
                      ?>
                  </select>
			  </div>
		  </div>          

          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Nama</div>
              <div class="col-sm-7">
                <input type="text" class="form-control" placeholder="Nama" id="nama" name="nama" readonly="readonly"/>
			  </div>
              <div class="col-sm-1">
                <!--<input type="text" name="indeks" class="form-control" autocomplete="off" required/>-->
                <button id="cari" type="button" class="btn btn-danger"><i class="glyphicon glyphicon-search"></i></button>
              </div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">NIP</div>
              <div class="col-sm-3">
                <input type="text" class="form-control" name="nip" placeholder="NIP" id="nip" readonly="readonly">
                <!--<input type="text" name="kodekla" class="form-control" autocomplete="off" required/>-->
              </div>
              <div class="col-sm-2">
                <input type="hidden" class="form-control" name="gol" placeholder="Gol" id="gol" readonly="readonly">
                <!--<input type="text" name="kodekla" class="form-control" autocomplete="off" required/>-->
              </div>
              <div class="col-sm-3">
                <input type="hidden" class="form-control" name="pangkat" placeholder="Pangkat" id="pangkat" readonly="readonly">
                <!--<input type="text" name="kodekla" class="form-control" autocomplete="off" required/>-->
              </div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Jabatan</div>
              <div class="col-sm-8">
                <input type="text" class="form-control" name="jabatan" placeholder="Jabatan" id="jabatan" readonly="readonly">
                <!--<input type="text" name="kodekla" class="form-control" autocomplete="off" required/>-->
              </div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Tujuan</div>
              <div class="col-sm-7">
                <input type="text" class="form-control" placeholder="Tujuan" id="lokasi" name="lokasi" readonly="readonly"/>
			  </div>
              <div class="col-sm-1">
                <!--<input type="text" name="indeks" class="form-control" autocomplete="off" required/>-->
                <button id="cari2" type="button" class="btn btn-danger"><i class="glyphicon glyphicon-search"></i></button>
              </div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3"></div>
              <div class="col-sm-3">
                <input type="hidden" class="form-control" name="kd_lokasi" placeholder="Kode Lokasi" id="kd_lokasi" readonly="readonly">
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
              <div style="left:inherit" class="col-sm-3">Tanggal Surat</div>
 			  <font style="vertical-align:inherit"><span id="pesan3"></span></font>
              <div class="col-sm-2">
                 <input type="text" name="tgl_surat" class="form-control" id="tgl_surat" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>              </div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Kendaraan</div>
 			  <font style="vertical-align:inherit"><span id="pesan4"></span></font>
              <div class="col-sm-2">
                  <select class="form-control select2" name="kendaraan" id="kendaraan"/>
                  <option>Pilih Kendaraan</option>
                            <?php
                                $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_nopol order by kd_nopol");
                                while($array_jenis=mysqli_fetch_array($jenis)){
                                  echo "<option value=\"$array_jenis[kendaraan]\">$array_jenis[kendaraan]</option>\n";
                                }
                            ?>
                  </select>
              </div>
		  </div>          
<script src="js/jquery-1.4.js"></script>
<script>
	$(document).ready(function(){
		$("#tgl_berangkat").change(function(){
			$("#pesan").html("");
			var tgl_berangkat=$("#tgl_berangkat").val();
			var nip=$("#nip").val();
			var tahun=$("#tahun").val();
			var nama=$("#nama").val();
	$.ajax({
			type : "POST",
			url	 : "validasi.php",
			data : "tgl_berangkat="+tgl_berangkat+"&nip="+nip+"&tahun="+tahun,
			success : function(data) {
				if(data==0){
                    $("#tgl_kembali").val(data.tgl_kembali).removeAttr( "disabled" );
				} else {
                    //alert('Nama : '+nama+' Sudah Digunakan !');
					$("#pesan").html('<img src="img/loading.gif"> '+nama+' Sudah Pernah Menggunakan Tanggal '+tgl_berangkat+'');
					$("#tgl_kembali").val(data.tgl_kembali).attr("disabled","true");
					//$("#tgl_berangkat").val("");
                    $("#tgl_berangkat").focus();
				}
			}
	});
	})
	});

	$(document).ready(function(){
		$("#tgl_kembali").change(function(){
			$("#pesan2").html("");
			var tgl_berangkat=$("#tgl_berangkat").val();
			var tgl_kembali=$("#tgl_kembali").val();
			var nip=$("#nip").val();
			var tahun=$("#tahun").val();
			var nama=$("#nama").val();
	$.ajax({
			type : "POST",
			url	 : "validasi2.php",
			data : "tgl_berangkat="+tgl_berangkat+"&tgl_kembali="+tgl_kembali+"&nip="+nip+"&tahun="+tahun,
			success : function(data) {
				if(data==0){
                    $("#tgl_surat").val(data.tgl_surat).removeAttr( "disabled" );
					$("#pesan3").html('');
				} else {
					$("#pesan2").html('<img src="img/loading.gif"> '+nama+' Sudah Pernah Menggunakan Tanggal '+tgl_kembali+'');
					$("#tgl_surat").val(data.tgl_surat).attr("disabled","true");
					//$("#pesan2").html('<img src="img/loading.gif"> Tanggal '+tgl_berangkat+' S.D '+tgl_kembali+' Pernah Digunakan');
                    $("#tgl_kembali").focus();
				}
			}
	});
	})
	});

	$(document).ready(function(){
		$("#tgl_surat").change(function(){
			$("#pesan3").html("");
			var tgl_surat=$("#tgl_surat").val();
			var tahun=$("#tahun").val();
	$.ajax({
			type : "POST",
			url	 : "validasi3.php",
			data : "tgl_surat="+tgl_surat+"&tahun="+tahun,
			success : function(data) {
				if(data==0){
				} else {
					$("#pesan3").html('Kepala Sedang Tidak Berada di Kantor');
                    $("#kendaraan").focus();
					//$("#pesan3").html('');
				}
			}
	});
	})
	});

	$(document).ready(function(){
		$("#kendaraan").change(function(){
			$("#pesan4").html("");
			var tgl_berangkat=$("#tgl_berangkat").val();
			var tgl_kembali=$("#tgl_kembali").val();
			var tahun=$("#tahun").val();
			var kendaraan=$("#kendaraan").val();
	$.ajax({
			type : "POST",
			url	 : "validasi4.php",
			data : "tgl_berangkat="+tgl_berangkat+"&tahun="+tahun+"&tgl_kembali="+tgl_kembali+"&kendaraan="+kendaraan,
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
	})
	});

</script>
          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Dari Anggaran</div>
              <div class="col-sm-3">
                <input type="text" name="anggaran" id="anggaran" class="form-control" autocomplete="off" required/>
              </div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Maksud Tujuan</div>
              <div class="col-sm-8">
                <textarea type="text" name="perihal" id="perihal" rows="4" class="form-control" required></textarea>
              </div>
		  </div>
          <div class="form-group">
          	  <div class="col-sm-1"></div>	
              <div style="left:inherit" class="col-sm-3">Pengelola</div>
              <div class="col-sm-8">
                  <select class="form-control select2" data-placeholder="Pilih Pengelola" name="kepada" style="width: 100%;">
                  <option>Pilih Pengelola</option>
					  <?php
					      $arrayskpd=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kepada order by kd_kepada");
						  while($array_skpd=mysqli_fetch_array($arrayskpd)){
                          echo "<option value=\"$array_skpd[kepada]\">$array_skpd[kepada]</option>\n";
						  }
                        ?>
                  </select>
              </div>
		  </div>
          <div class="box-body" style="background-color:#ccccff">
                  <div class="form-actions text-right">
                        <a data-toggle="modal" href="#baru" title="Simpan Data"><button type="button" class="btn btn-flat btn-success"><i class="glyphicon glyphicon-floppy-saved"></i> Simpan</button></a>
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
<script>
    $(function(){

        $("#cari").click(function(){
            $("#myModal2").modal("show");
        })
        
        $("#caribuku").keyup(function(){
            var caribuku=$("#caribuku").val();
			$.ajax({
				url:"modul/mod_sppd/carijabatan.php",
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
				url:"modul/mod_sppd/carijabatan.php",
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
</script>  
<script>
    $(function(){

        $("#cari2").click(function(){
            $("#myModal3").modal("show");
        })
        
        $("#caribuku2").keyup(function(){
            var caribuku2=$("#caribuku2").val();
			$.ajax({
				url:"modul/mod_sppd/carijabatan2.php",
				type:"POST",
				data:"caribuku2="+caribuku2,
				cache:false,
				success:function(html){
					$("#tampilbuku2").html(html);
				}
			})
        })
		$("#cari2").click(function(){
			var caribuku2=$("#caribuku2").val();
			$.ajax({
				url:"modul/mod_sppd/carijabatan2.php",
				type:"POST",
				data:"caribuku2="+caribuku2,
				cache:false,
				success:function(html){
					$("#tampilbuku2").html(html);
				}
			})
		})
        $(".tambah2").click(function(){
			alert("Masuk");
			var kd_lokasi=$.attr("kd_lokasi");
            var lokasi=$.attr("lokasi");
			
            $("#kd_lokasi").val(kd_lokasi);
            $("#lokasi").val(lokasi);
            $("#myModal3").modal("hide");
        })		
	})
</script>  
    <script type="text/javascript">
            $("#close").delay(2000).fadeOut();
            //$("#close").text(res.msg).slideDown(100).delay(3000).slideUp(100);
    </script>
		
		<script>
		
		    //Tampilkan Modal 
			function showModals( kdusul )
			{
				waitingDialog.show();
				clearModals();
				
				// Untuk Eksekusi Data Yang Ingin di Edit atau Di Hapus 
				if( kdusul )
				{
					$.ajax({
						type: "POST",
						url: "modul/mod_sppd/crud.php",
						dataType: 'json',
						data: {kdusul:kdusul,type:"get"},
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
					$("#myModalLabel").html("Tambah Usul");
					$("#type").val("new"); 
					waitingDialog.hide();
				}
			}
			
			//Data Yang Ingin Di Tampilkan Pada Modal Ketika Di Edit 
			function setModalData( data )
			{
				$("#myModalLabel").html(data.nousul);
				$("#kdusul").val(data.kdusul);
				$("#type").val("edit");
				$("#nousul").val(data.nousul);
				$("#tglusul").val(data.tglusul);
				$("#perihal").val(data.perihal);
				$("#jml").val(data.jml);
				$("#myModals").modal("show");
			}
			
			//Submit Untuk Eksekusi Tambah/Edit/Hapus Data 
			function submitUser()
			{
				var formData = $("#formUser").serialize();
				waitingDialog.show();
				$.ajax({
					type: "POST",
					url: "modul/mod_sppd/crud.php",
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
			function deleteUser( kdusul )
			{
				clearModals();
				$.ajax({
					type: "POST",
					url: "modul/mod_sppd/crud.php",
					dataType: 'json',
					data: {kdusul:kdusul,type:"get"},
					success: function(data) {
						$("#removeWarning").show();
						$("#myModalLabel").html("Hapus Data");
						$("#kdusul").val(data.kdusul);
						$("#nousul").val(data.nousul).attr("disabled","true");
						$("#type").val("delete");
						$("#tglusul").val(data.tglusul).attr("disabled","true");
						$("#perihal").val(data.perihal).attr("disabled","true");
						$("#jml").val(data.jml).attr("disabled","true");
						$("#myModals").modal("show");
						waitingDialog.hide();			
					}
				});
			}
			
			//Clear Modal atau menutup modal supaya tidak terjadi duplikat modal
			function clearModals()
			{
				$("#removeWarning").hide();
				$("#kdusul").val("").removeAttr( "disabled" );
				$("#nousul").val("").removeAttr( "disabled" );
				$("#tglusul").val("").removeAttr( "disabled" );
				$("#perihal").val("").removeAttr( "disabled" );
				$("#type").val("");
				$("#jml").val("").removeAttr( "disabled" );
			}
			
			function linkData()
			{
				waitingDialog.show();
				$.ajax({
					type: "POST",
					url: "modul/mod_sppd/data-gol-i-dan-ii.php",
					dataType: 'json',
					data: linkData,
					success: function(data) {
						waitingDialog.hide();	
						//alert('masuk');
					}
				});
			}
		</script>
	</BODY>
</HTML>