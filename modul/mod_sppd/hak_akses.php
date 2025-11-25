<?php
//print_r($_GET);
$hasilnama=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM userbkd where kode_user='".$_GET['kode_user']."'"));
//$hasilnama=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_guru where nip='".$hasilkode_user['nip']."'"));
//echo $_SESSION['level'];
	if($_SESSION['level']=='admin'){	
?>
<!DOCTYPE html>
<html>
<head>
</head>
<body>
          <ol class="breadcrumb">
            <li><a href="?modul=sppd&content=user&file=user"><i class="glyphicon glyphicon-arrow-left"></i> Kembali</a></li>
            <li class="active">Hak Akses Username : <?php echo $hasilnama['username'];?></li>
          </ol>
              <div class="box box-solid box-warning">
                <div class="box-header">
                  <h3 class="box-title"><i class="fa fa-pencil"></i> Buat Hak Akses Username : <?php echo $hasilnama['username'];?></h3>
                </div><!-- /.box-header -->
                <div class="box-body"><br/>
						<form class="form-horizontal" id="form1">
                        <input type="hidden" value="<?php echo $_GET['kode_user'];?>" name="kode_user" id="kode_user"/>
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">Bagian</label>
								<div class="col-sm-9">
                                    <table cellspacing="0"  cellpadding="5" border="0"  width="100%">
                                        <tr style="font-size:14px">
										  <?php
                                          $cekdisposisi=mysqli_query($con, "SELECT * FROM tb_bagian order by kodebagian");
                                                while($cekdis=mysqli_fetch_array($cekdisposisi)){
                                                  ?>
                                                  <tr>
                                                  <td width="1%"><center><input type="checkbox" value="<?php echo $cekdis['kodebagian'];?>" id="kodebagian" name="kodebagian"  onChange="TambahNilai(this.value, <?php echo $_GET['kode_user'];?>)"/></center></td>
                                                  <td width="5%"><?php echo $cekdis['bagian'];?></td>
                                                  </tr>
                                              <?php } ?>
									</table>
                                </div>
                            </div>          
						</form>
                  </div>
               </div>
<script>
function TambahNilai(val, kode_user)
			{
				//alert('Masuk');
				//$("#loading").show();
				var nilai=val;
				var kode_user= kode_user;
					$.ajax({
						url: "modul/mod_sppd/crud_akses.php",
						data : "nilai="+nilai+"&kode_user="+kode_user,
						cache: false,
						success: function(msg){
						//alert(nilai);
						//alert(kode_user);
							$("#loading").hide(); // Sembunyikan loadingnya
							  //$('form input[type="text"],form select,form textarea').val('');//kosongkan form
							  loadData(); //optional, untuk langsung menampilkan data
							  //Refresh();
						}
					})
			}
</script>

<?PHP
	}else{
		echo"<h1>404 Error Page</h1>";
	}
