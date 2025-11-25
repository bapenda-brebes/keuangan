<?php
//print_r($_POST);
include('koneksi.php');
include('fungsi.php');
	
$hitung1=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_tahun where tahun='".$_POST['tahun']."'"));
$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_surat where tahun='".$_POST['tahun']."'");
$jumlah_record=mysqli_num_rows($hitung);
	if($hitung1['mulaino']==''){
			$no=($jumlah_record);
			if (strlen($no)==1) {
				$no="000".$no;
			}elseif (strlen($no)==2) {
				$no="00".$no;
			}elseif (strlen($no)==3) {
				$no="0".$no;
			}elseif (strlen($no)==4) {
				$no=$no;
			}

	} else {
			$no=($jumlah_record)+$hitung1['mulaino']-1;
			if (strlen($no)==1) {
				$no="000".$no;
			}elseif (strlen($no)==2) {
				$no="00".$no;
			}elseif (strlen($no)==3) {
				$no="0".$no;
			}elseif (strlen($no)==4) {
				$no=$no;
			}
	}
$arrayskpd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_skpd where kodeskpd='".$_POST['kodeskpd']."'"));
$kantor=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kantor"));

$nama_gambar=$_FILES['gambar']['name'];
$uploaddir='./gambar/';
$alamatfile=$uploaddir.$nama_gambar;

	if (move_uploaded_file($_FILES['gambar']['tmp_name'],$alamatfile)) {
		$input2=mysqli_query($GLOBALS["___mysqli_ston"], "update tb_surat set gambar_user='$alamatfile' where no_agenda='$no' and tahun='".$_POST['tahun']."'") or die (mysqli_error($GLOBALS["___mysqli_ston"]));
	}
?>		
		<table cellspacing="0"  cellpadding="0" border="0" width="100%">
							<tr style="font-size:18px">
							<td rowspan="4" width="10%"><img src="lambang3.png"></td>
							  <td align="center" colspan="2">PEMERINTAH KABUPATEN BREBES<br/>
                              <font size="-1"><?php echo $kantor['nmkantor'];?><br/>
                              <?php echo $kantor['alamat'];?><br/>
                              <?php echo $kantor['kodepos'];?></font>
                              </td>
                            </tr>  
		</table><br/>                            
		<table cellspacing="0"  cellpadding="5" border="1"  width="100%">
							<tr style="font-size:18px">
							  <td align="center" colspan="3">LEMBAR DISPOSISI</td>
							</tr>
		                    <tr style="font-size:12px">
							  <td align="left" width="25%">Surat Dari</td>
							  <td colspan="2"><?php echo $arrayskpd['skpd'];?></td>
							</tr>
		                    <tr style="font-size:12px">
							  <td align="left">Tanggal Surat</td>
							  <td colspan="2"><?php echo $_POST['tglsurat'];?></td>
							</tr>
		                    <tr style="font-size:12px">
							  <td align="left">Nomor Surat</td>
							  <td colspan="2"><?php echo $_POST['nosurat'];?></td>
							</tr>
		                    <tr style="font-size:12px">
							  <td align="left">Perihal</td>
							  <td colspan="2"><?php echo $_POST['perihal'];?></td>
							</tr>
		                    <tr style="font-size:12px">
							  <td align="left">Diterima Tanggal</td>
							  <td colspan="2"><?php echo $_POST['tglditerima'];?></td>
							</tr>
		                    <tr style="font-size:12px">
							  <td align="left">Nomor Agenda</td>
							  <td colspan="2"><?php echo $no;?></td>
							</tr>
		                    <tr style="font-size:12px">
								<td colspan="3">
								<?php   
								$isi2=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi order by kode_kasi");
								while($baris_data2=mysqli_fetch_array($isi2)){
								?>
								<input type="text" style="border-color:#000; text-align:center" size="1"/> <?php echo $baris_data2['kasi'];?><br/>
								<?php } ?>
								</td>
							</tr>
		                    <tr style="font-size:12px">
								<td colspan="2" width="50%">
								<?php   
								$isi=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_disposisi order by kodedisposisi");
								while($baris_data=mysqli_fetch_array($isi)){
								?>
								<input type="text" class="form control" style="border-color:#000; text-align:center" size="1"/> <?php echo $baris_data['disposisi'];?><br/>
								<?php } ?>
								</td>
								<td valign="top" align="center">CATATAN</td>
							</tr>
                  </table><br/>
		<table cellspacing="0"  cellpadding="5" border="1"  width="100%">
                    		<tr style="font-size:12px">
							  <td align="center" width="50%">
							  <?php $nmpejabat=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi order by kode_kasi asc"));
                              echo $nmpejabat['kasi'];?></td>
							  <td align="center" width="50%">
							  <?php $nmpejabat2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi where kode_kasi='".$nmpejabat['kode_kasi']."'+1"));
                              echo $nmpejabat2['kasi'];?></td>
							</tr>
		</table>
		<table cellspacing="0"  cellpadding="5" border="1"  width="100%">
                    		<tr style="font-size:12px">
							  <td align="center" width="50%" style="border-top:0"><br/><br/><br/><br/><br/></td>
							  <td align="center" width="50%" style="border-top:0"><br/><br/><br/><br/><br/></td>
							</tr>
		</table>
		<table cellspacing="0"  cellpadding="5" border="1"  width="100%">
                    		<tr style="font-size:12px">
							  <td align="center" width="50%" style="border-top:0">
							  <?php $nmpejabat3=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi where kode_kasi='".$nmpejabat2['kode_kasi']."'+1"));
                              echo $nmpejabat3['kasi'];?></td>
							  <td align="center" width="50%" style="border-top:0">
							  <?php $nmpejabat4=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi where kode_kasi='".$nmpejabat3['kode_kasi']."'+1"));
                              echo $nmpejabat4['kasi'];?></td>
							</tr>
		</table>
		<table cellspacing="0"  cellpadding="5" border="1"  width="100%">
                    		<tr style="font-size:12px">
							  <td align="center" width="50%" style="border-top:0"><br/><br/><br/><br/><br/></td>
							  <td align="center" width="50%" style="border-top:0"><br/><br/><br/><br/><br/></td>
							</tr>
		</table>
		<script>
		window.print() 
		</script>