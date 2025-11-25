<?php
//print_r($_POST);
include('koneksi.php');
include('fungsi.php');
	
$id=$_POST['id'];
$arraysurat=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_surat where id='".$_POST['id']."'"));
$arrayskpd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_skpd where kodeskpd='".$arraysurat['kodeskpd']."'"));
$arraypejabat=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kasi where kode_kasi='".$arraysurat['kode_kasi']."'"));
$kantor=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kantor"));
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
                      <td colspan="2"><?php echo tgl_indonesia($arraysurat['tglsurat']);?></td>
                    </tr>
                    <tr style="font-size:12px">
                      <td align="left">Nomor Surat</td>
                      <td colspan="2"><?php echo $arraysurat['nosurat'];?></td>
                    </tr>
                    <tr style="font-size:12px">
                      <td align="left">Perihal</td>
                      <td colspan="2"><?php echo $arraysurat['perihal'];?></td>
                    </tr>
                    <tr style="font-size:12px">
                      <td align="left">Diterima Tanggal</td>
                      <td colspan="2"><?php echo tgl_indonesia($arraysurat['tglditerima']);?></td>
                    </tr>
                    <tr style="font-size:12px">
                      <td align="left">Nomor Agenda</td>
                      <td colspan="2"><?php echo $arraysurat['no_agenda'];?></td>
                    </tr>
                    <tr style="font-size:12px">
                    	<td colspan="3">
                        <?php   
						$isi2=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi order by kode_kasi");
                        while($baris_data2=mysqli_fetch_array($isi2)){
							$isi2a=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi_suratmasuk where kode_kasi='$baris_data2[kode_kasi]' and no_agenda='".$arraysurat['no_agenda']."' and tahun='".$arraysurat['tahun']."' order by kode_kasi"));
                    	?>
                        <?php if($isi2a['kasi']==1){
							?>
                        <input type="text" style="border-color:#000; text-align:center" size="1" value="&radic;"/> <?php echo $baris_data2['kasi'];?><br/>
                        <?php } else { ?>
                        <input type="text" style="border-color:#000; text-align:center" size="1"/> <?php echo $baris_data2['kasi'];?><br/>
                        <?php } ?>
                    	<?php 
						} ?>
                        </td>
                    </tr>
                    <tr style="font-size:12px">
                    	<td colspan="2" width="50%">
                        <?php   
						$isi=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_disposisi order by kodedisposisi");
                        while($baris_data=mysqli_fetch_array($isi)){
							$isi2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_disposisi_suratmasuk where kodedisposisi='$baris_data[kodedisposisi]' and no_agenda='".$arraysurat['no_agenda']."' and tahun='".$arraysurat['tahun']."' order by kodedisposisi"));
                    	?>
                        <?php if($isi2['disposisi']==1){
							?>
                        <input type="text" style="border-color:#000; text-align:center" size="1" value="&radic;"/> <?php echo $baris_data['disposisi'];?><br/>
                        <?php } else { ?>
                        <input type="text" style="border-color:#000; text-align:center" size="1"/> <?php echo $baris_data['disposisi'];?><br/>
                        <?php } ?>
                    	<?php 
						} ?>
                        </td>
                        <td valign="top"><center>CATATAN</center><br/>
                        <?php echo $arraysurat['disposisi2'];?></td>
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
		<table cellspacing="0"  cellpadding="5" border="1"  width="100%" height="8%">
                    		<tr style="font-size:12px">
							  <?php $disposisi=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi_suratmasuk where no_agenda='".$arraysurat['no_agenda']."' and tahun='".$arraysurat['tahun']."' order by kode_kasi asc"));?>
                              <?php if($disposisi['disposisi']==""){?>
								  <td align="center" width="50%" style="border-top:0"><br/><br/><br/><br/><br/></td>
                              <?php } else { ?>    
								  <td valign="top" width="50%" style="border-top:0" height="8%"><?php echo $disposisi['disposisi'];?></td>
                              <?php } ?>    

							  <?php $disposisi2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi_suratmasuk where no_agenda='".$arraysurat['no_agenda']."' and tahun='".$arraysurat['tahun']."' and kode_kasi='".$disposisi['kode_kasi']."'+1"));?>
                              <?php if($disposisi2['disposisi']==""){?>
								  <td align="center" width="50%" style="border-top:0"><br/><br/><br/><br/><br/></td>
                              <?php } else { ?>    
								  <td valign="top" width="50%" style="border-top:0" height="8%"><?php echo $disposisi2['disposisi'];?></td>
                              <?php } ?>    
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
		<table cellspacing="0"  cellpadding="5" border="1"  width="100%" height="8%">
                    		<tr style="font-size:12px">
							  <?php $disposisi3=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi_suratmasuk where no_agenda='".$arraysurat['no_agenda']."' and tahun='".$arraysurat['tahun']."' and kode_kasi='".$disposisi2['kode_kasi']."'+1"));?>
                              <?php if($disposisi3['disposisi']==""){?>
								  <td align="center" width="50%" style="border-top:0"><br/><br/><br/><br/><br/></td>
                              <?php } else { ?>    
								  <td valign="top" width="50%" style="border-top:0" height="8%"><?php echo $disposisi3['disposisi'];?></td>
                              <?php } ?>    

							  <?php $disposisi4=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi_suratmasuk where no_agenda='".$arraysurat['no_agenda']."' and tahun='".$arraysurat['tahun']."' and kode_kasi='".$disposisi3['kode_kasi']."'+1"));?>
                              <?php if($disposisi4['disposisi']==""){?>
								  <td align="center" width="50%" style="border-top:0"><br/><br/><br/><br/><br/></td>
                              <?php } else { ?>    
								  <td valign="top" width="50%" style="border-top:0" height="8%"><?php echo $disposisi4['disposisi'];?></td>
                              <?php } ?>    
							</tr>
		</table>
<script>
window.print() 
</script>