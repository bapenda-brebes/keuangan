<?PHP
require_once '../../koneksi.php';
?>
<script>
function isiKodeLokasi(valuenip, valuenama, valuejabatan, valuegol, valuepangkat){
	$("#myModal2").modal("hide");
	$("#nip").val(valuenip);
	$("#nama").val(valuenama);
	$("#jabatan").val(valuejabatan);
	$("#gol").val(valuegol);
	$("#pangkat").val(valuepangkat);
	$("#caribuku").val('');
	window.document = null; 
}
</script>
<?PHP
if($_POST['caribuku']!=""){ ?>
<table class="table table-striped table-bordered">
        <thead>
            <tr>
                <td>Kode</td>
                <td>Nama</td>
                <td>Pilih</td>
            </tr>
        </thead>
		<?php
			$cari_lokasi=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_data WHERE NAMA LIKE '%".$_POST['caribuku']."%' or NIPBARU2 LIKE '%".$_POST['caribuku']."%'");
			while($baris_data=mysqli_fetch_array($cari_lokasi)){
				$jabatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jabatan where kd_jabatan='$baris_data[kd_jabatan]'"));
				$gol=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_gol where kd_gol='$baris_data[kd_gol]'"));
				//$pangkat=mysql_fetch_array(mysql_query("select * from tb_gol where kd_gol='$baris_data[kd_gol]'"));
				?>
				<tr>
					<td><?php echo $baris_data['NIPBARU2'];?></td>
					<td><?php echo $baris_data['NAMA'];?></td>
					<td><a href="#" onclick="isiKodeLokasi('<?php echo $baris_data['NIPBARU2'];?>', '<?php echo $baris_data['NAMA'];?>', '<?php echo $jabatan['jabatan'];?>', '<?php echo $gol['gol'];?>', '<?php echo $gol['pangkat'];?>')"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-check"></i> Pilih</button></a></td>
				</tr><?PHP 
			} ?>
    </table>
<?PHP } ?>