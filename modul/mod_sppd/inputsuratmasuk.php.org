<?php
//print_r($_GET);
//$date=date("Y");
//echo $date;
//$kode=$_POST['kode'];
$tahun=$_GET['tahun'];
//$cari_scan=mysql_fetch_array(mysql_query("select * from tb_surat where kode='$kode'"));
//$arrayskpd=mysql_fetch_array(mysql_query("SELECT * FROM tb_skpd order by kodeskpd"));
//$hitung=mysql_query("select count(tahun) as counttahun from tb_surat where tahun='$date'");
//$jumlah_record=mysql_fetch_array($hitung);
			//$no=$jumlah_record['counttahun'];
?>
<HTML>
<HEAD>
</HEAD>
<BODY>
		<!-- Modal Popup -->
<script type="text/javascript">
function validasi_input(form){
	if(form.nip.value==""){
		alert("Nama Masih Kosong!");
		form.nip.focus();
		return (false);
	}else if(form.anggaran.value==""){
		alert("Dari Anggaran Masih Kosong!");
		form.nip.focus();
		return (false);
	}else if(form.perihal.value==""){
		alert("Maksud Tujuan Masih Kosong!");
		form.nip.focus();
		return (false);
	}
return (true);
}
</script>
<form enctype="multipart/form-data" class="form-horizontal" action="?modul=sppd&file=simpansuratmasuk" method="post" onSubmit="return validasi_input(this)"/>
<?PHP
if(isset($_POST['tahun'])&&($_POST['kode'])){
	$tahun_input_surat_masuk=$_POST['tahun'];
	$kodea=$_POST['kode'];
	$cari_jenis=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenis where kode='$kodea'"));
}elseif(isset($_GET['tahun'])&&($_GET['kode'])){
	$tahun_input_surat_masuk=$_GET['tahun'];
	$kodea=$_GET['kode'];
	$cari_jenis=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenis where kode='$kodea'"));
}
?>
<?php
	//echo $cari_jenis;
?>
<div class="box box-solid box-info">
  <!-- form start -->
        <div class="box-header with-border">
          <h3 class="box-title"><i class="fa fa-envelope"></i> Input SPPD Tahun <?php echo $tahun;?></h3>
            <div class="box-tools pull-right">
		        <a href="#"><button type="button" title="Back" class="btn btn-info">Jumlah Data : <?php echo $no;?></button></a>
            </div>    
        </div><!-- /.box-header -->
	    <div class="box-body">
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
                  <div style="left:inherit" class="col-sm-3"></div>
              <div class="col-sm-2">
                <input type="hidden" name="tahun" id="tahun" class="form-control" readonly value="<?php echo date("Y");?>"/>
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
                  <button type="submit" onClick="return simpan()" class="btn btn-flat btn-success">OK</button>
                  <button type="button" class="btn btn-flat btn-danger" data-dismiss="modal">Batal</button>
            </div>
		</div>
	</div>
</div>                              
</form>  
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
          		                        
            <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    Ketik Kode Klasifikasi Atau Klasifikasi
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