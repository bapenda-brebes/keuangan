<?php
//print_r($_POST);
$kode_user=$_POST['kode_user'];
$tahun=$_POST['tahun'];
require_once'../../koneksi.php';
?>
<HTML>
<HEAD>
</HEAD>
<BODY>
<form class="form-horizontal" id="form1">
<input type="hidden" value="<?php echo $_POST['kode_user'];?>" name="kode_user" id="kode_user"/>
<input type="hidden" value="<?php echo $_POST['tahun'];?>" name="tahun" id="tahun"/>
    <div class="form-group">
        <label for="perihal" class="col-sm-3 control-label">Sub Kegiatan / Belanja</label>
        <div class="col-sm-9">
            <table id="example2" class="table table-bordered table-hover">
  						<thead>
                          <tr>
                          <th width="1%"></th>
                          <th width="2%"></th>
                          <th width="33%">Kegiatan</th>
                          <th width="33%">Sub Kegiatan</th>
                          <th width="33%">Belanja</th>
                          </tr>
                        </thead>  
                  <?php
                  $cekdisposisi=mysqli_query($con, "SELECT * FROM carihakakses where tahun='".$tahun."' order by kdkegiatan, kdsubkegiatan, kdbelanja");
                        while($cekdis=mysqli_fetch_array($cekdisposisi)){
							$cekkodebagian=mysqli_fetch_array(mysqli_query($con, "SELECT * FROM tb_hak_akses where kodebagian='".$cekdis['nourut']."' and tahun='".$tahun."' order by kodebagian"));
							if($cekkodebagian){
							}else{
                          ?>
                              <tr>
                              <td width="1%"><center><input type="checkbox" value="<?php echo $cekdis['nourut'];?>" id="kdgabungan" name="kdgabungan"  onChange="TambahNilai(this.value, <?php echo $_POST['kode_user'];?>, <?php echo $_POST['tahun'];?>)"/></center></td>
                              <td width="2%"></td>
                              <td width="33%" valign="top"><?php echo $cekdis['kdkegiatan'];?><br><?php echo $cekdis['kegiatan'];?></td>
                              <td width="33%" valign="top"><?php echo $cekdis['kdsubkegiatan'];?><br><?php echo $cekdis['subkegiatan'];?></td>
                              <td width="33%" valign="top"><?php echo $cekdis['kdbelanja'];?><br><?php echo $cekdis['belanja'];?></td>
                              </tr>
                          <?php }?>    
                      <?php } ?>
            </table>
        </div>
    </div>          
</form>
<script>
function TambahNilai(val, kode_user, tahun)
			{
				//alert('Masuk');
				//$("#loading").show();
				var nilai=val;
				var kode_user= kode_user;
				var tahun= tahun;
					$.ajax({
						url: "modul/mod_keuangan/crud_akses.php",
						data : "nilai="+nilai+"&kode_user="+kode_user+"&tahun="+tahun,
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
</BODY>
</HTML>