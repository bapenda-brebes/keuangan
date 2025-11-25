<?PHP
require_once '../../koneksi.php';
?>
<script>
function isiKodeLokasi2(valuekd_lokasi, valuelokasi){
	$("#myModal3").modal("hide");
	$("#kd_lokasi").val(valuekd_lokasi);
	$("#lokasi").val(valuelokasi);
	$("#caribuku2").val('');
	window.document = null; 
}
</script>
<?PHP
if($_POST['caribuku2']!=""){ ?>
<table class="table table-striped table-bordered">
        <thead>
            <tr>
                <td>Lokasi</td>
                <td>Pilih</td>
            </tr>
        </thead>
		<?php
			$cari_lokasi=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_lokasi WHERE lokasi LIKE '%".$_POST['caribuku2']."%'");
			while($baris_data=mysqli_fetch_array($cari_lokasi)){
				//$jabatan=mysql_fetch_array(mysql_query("select * from tb_jabatan where kd_jabatan='$baris_data[kd_jabatan]'"));
				//$gol=mysql_fetch_array(mysql_query("select * from tb_gol where kd_gol='$baris_data[kd_gol]'"));
				//$pangkat=mysql_fetch_array(mysql_query("select * from tb_gol where kd_gol='$baris_data[kd_gol]'"));
				?>
				<tr>
					<td><?php echo $baris_data['lokasi'];?></td>
					<td><a href="#" onclick="isiKodeLokasi2('<?php echo $baris_data['nourut'];?>', '<?php echo $baris_data['lokasi'];?>')"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-check"></i> Pilih</button></a></td>
				</tr><?PHP 
			} ?>
    </table>
<?PHP } ?>