<?php
	include'koneksi.php';
	include'fungsi.php';
	//print_r($_POST);
	$bagian=$_POST['bagian'];
	$tahun=$_POST['tahun'];
	$tglsurat=$_POST['tglsurat'];
		$tgl=substr($tglsurat,0,2);
		$bln=substr($tglsurat,3,2);
		$thn=substr($tglsurat,6,4);
		$tglsk = $thn."-".$bln."-".$tgl;
	
	$tglsurat2=$_POST['tglsurat2'];
		$tgl2=substr($tglsurat2,0,2);
		$bln2=substr($tglsurat2,3,2);
		$thn2=substr($tglsurat2,6,4);
		$tglsk2 = $thn2."-".$bln2."-".$tgl2;
    $hasilcari=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_bagian where kodebagian='".$_POST['bagian']."'"));
?>
<font face="Arial, Helvetica, sans-serif">
<center>REKAP SPPD TAHUN <?php echo $_POST['tahun'];?></center>
<center><?php echo $hasilcari['bagian'];?></center><br />
<table cellspacing="0" cellpadding="3" border="1" width="100%">
                         <thead>
                          <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                            <th><center>No Urut</center></th>
                            <th><center>No Agenda</center></th>
                            <th><center>Nama / NIP / Jabatan</center></th>
                            <th><center>Tanggal Surat</center></th>
                            <th><center>Nomor Surat</center></th>
                            <th><center>Tanggal Berangkat</center></th>
                            <th><center>Tanggal Kembali</center></th>
                            <th><center>Maksud Perjalanan Dinas</center></th>
                            <th><center>Tujuan</center></th>
                            <th><center>Pengikut</center></th>
                            <th><center>Biaya</center></th>
                           </tr> 
                          </thead>
								<?php
								$nourut=1;
                                $hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_sppd where tahun='".$_POST['tahun']."' and kodebagian='".$_POST['bagian']."' order by no_agenda");
                                while($baris_data=mysqli_fetch_array($hasil)){
	                                $lokasi=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_lokasi where nourut='".$baris_data['kd_lokasi']."'"));
				                    $biaya=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_biaya where nogabungan='".$baris_data['nogabungan']."'"));

									?>        
                                    <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                        <td align="center" valign="top"><?php echo $nourut;?></td>
                                        <td align="center" valign="top"><?php echo $baris_data['no_agenda'];?></td>
                                        <td valign="top"><?php echo $baris_data['nama'];?><br/>
                                        <?php echo $baris_data['nip9'];?><br/>
                                        <?php echo $baris_data['jabatan'];?><br/></td>
                                        <td valign="top"><?php echo tgl_indonesia2($baris_data['tgl_surat']);?></td>
                                        <td valign="top"><?php echo $baris_data['no_surat'];?></td>
                                        <td valign="top"><?php echo tgl_indonesia2($baris_data['tgl_berangkat']);?></td>
                                        <td valign="top"><?php echo tgl_indonesia2($baris_data['tgl_kembali']);?></td>
                                        <td valign="top"><?php echo $baris_data['perihal'];?></td>
                                        <td valign="top"><?php echo $lokasi['lokasi'];?></td>
										<td valign="top">
											<?php
                                            $no=1;
                                            $hasil2=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_pengikut_sppd where tahun='".$_POST['tahun']."' and no_agenda='$baris_data[no_agenda]' order by nomor");
                                            while($baris_data2=mysqli_fetch_array($hasil2)){ ?>
                                        	<?php echo $no;?>. <?php echo $baris_data2['nama'];?><br/><?php $no++; } ?>
                                        </td>
                                        <td valign="top"><?php echo $biaya['biaya'];?></td>
                                    <?php $nourut++; } ?>
                                    </tr>
                	</table>
</font>
