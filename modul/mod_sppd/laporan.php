<?PHP
//print_r($_GET);
$hakakses=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_hak_akses where kode_user='".$_SESSION['kode_user']."'"));
$kodebagian=$hakakses['kodebagian'];
$sppd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_sppd where nogabungan='".$_GET['nogabungan']."' and kodebagian='".$kodebagian."'"));
if($sppd){
	$cari=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_laporan where nogabungan='".$_GET['nogabungan']."'"));

$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_sppd where tahun='$tahun_sppd'");
$jumlah_record=mysqli_num_rows($hitung);
$no=$jumlah_record;
?>
<section class="header">
  <ol class="breadcrumb">
    <li><a href="#"><i class="glyphicon glyphicon-user"></i> SPPD BAGIAN UMUM SETDA KABUPATEN BREBES</a></li>
  </ol>
</section>
<div class="box box-solid box-success">
	<div class="box-header">
  		<h3 class="box-title"><a href="?modul=sppd&file=proses&tahun=<?php echo $sppd['tahun'];?>"><i class="glyphicon glyphicon-arrow-left"></i> Laporan SPPD Atas Nama <?php echo $sppd['nama'];?></a></h3>
	</div><!-- /.box-header -->
    <div class="box-body">
        <form enctype="multipart/form-data" class="form-horizontal" action="?modul=sppd&file=simpanlaporan" method="post"/>
            <input type="hidden" name="kodebagian" value="<?php echo $kodebagian;?>" />
            <input type="hidden" name="nogabungan" value="<?php echo $_GET['nogabungan'];?>" />
            <input type="hidden" name="tahun" value="<?php echo $sppd['tahun'];?>" />
                <textarea id="editor1" name="laporan" rows="10" cols="80"><?php echo $cari['laporan'];?></textarea>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="?modul=sppd&file=proses&tahun=<?php echo $sppd['tahun'];?>"><button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button></a>
                </div>
        </form>
        <form  class="form-horizontal" name="postform" id="modal" method="post" action="laporan.php" target="_blank">
            <input type="hidden" name="nogabungan" value="<?php echo $_GET['nogabungan'];?>" />
            <button type="submit" class="btn btn-primary"><i class="glyphicon glyphicon-print"></i> Cetak</button>
        </form>    
	</div>
</div>    
<?PHP
	}else{
		echo"<h1>404 Error Page</h1>";
	}
