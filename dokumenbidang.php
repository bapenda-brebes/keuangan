<?php
//print_r($_POST);
include('koneksi.php');
include('fungsi.php');
//$tahun=$_POST['tahun'];	
$tahun=$_POST['tahun'];	
$kdbidang=$_POST['kdbidang'];	
$bidang=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM rekapnominalperbidang where tahun='".$_POST['tahun']."' and kdbidang='".$_POST['kdbidang']."'"));
//echo $nogabungan;
?>	
		<table cellspacing="0"  cellpadding="0" border="0"  width="100%">
							<tr style="font-size:18px; font-family:Arial, Helvetica, sans-serif">
							  <td align="center">DOKUMEN ANGGARAN TAHUN : <?php echo $_POST['tahun'];?></td>
							</tr>
							<tr style="font-size:18px; font-family:Arial, Helvetica, sans-serif">
							  <td align="center">BIDANG : <?php echo ucwords(strtoupper($bidang['bagian']));?></td>
							</tr>
		</table><br />
		<?php
		$no=1;
			$data=mysqli_query($GLOBALS["___mysqli_ston"], "select * from rekapdokumenpertahun where tahun='".$_POST['tahun']."' group by kdkegiatan order by kdkegiatan");
			?>
                	<table cellspacing="0"  cellpadding="5" border="1"  width="100%">
                    	<thead>
                    		<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                            	<th align="center">Nomor</th>
                            	<th align="center">Kode<br />Kegiatan<br />Sub Kegiatan<br />Belanja</th>
                            	<th align="center">Kegiatan<br />Sub Kegiatan<br />Belanja</th>
                            	<th align="center">Triwulan1</th>
                            	<th align="center">Triwulan2</th>
                            	<th align="center">Triwulan3</th>
                            	<th align="center">Triwulan4</th>
                            	<th align="center">Realisasi</th>
                            	<th align="center">%</th>
                            	<th align="center">Sisa</th>
                            </tr>
                        </thead>    
						<?php while($baris_data=mysqli_fetch_array($data)){ 
							$sumtri1a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri1) as sumtri1a FROM tb_dokumenpertahun where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."'");
								$sum_tri1a=mysqli_fetch_array($sumtri1a);
									$hasiltri1a=$sum_tri1a['sumtri1a'];
							$sumtri2a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri2) as sumtri2a FROM tb_dokumenpertahun where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."'");
								$sum_tri2a=mysqli_fetch_array($sumtri2a);
									$hasiltri2a=$sum_tri2a['sumtri2a'];
							$sumtri3a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri3) as sumtri3a FROM tb_dokumenpertahun where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."'");
								$sum_tri3a=mysqli_fetch_array($sumtri3a);
									$hasiltri3a=$sum_tri3a['sumtri3a'];
							$sumtri4a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri4) as sumtri4a FROM tb_dokumenpertahun where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."'");
								$sum_tri4a=mysqli_fetch_array($sumtri4a);
									$hasiltri4a=$sum_tri4a['sumtri4a'];
						
						?>
                            <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center"><?php echo $no;?></td>
                                <td><b><?php echo $baris_data['kdkegiatan'];?></b></td>
                                <td><b><?php echo $baris_data['kegiatan'];?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasiltri1a);?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasiltri2a);?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasiltri3a);?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasiltri4a);?></b></td>
                                <td align="right"><b></b></td>
                                <td align="right"><b></b></td>
                                <td align="right"><b></b></td>
                            </tr>
                            <?php
                            $data2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM rekapdokumenpertahun where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."' group by kdsubkegiatan order by kdsubkegiatan");
                                while($baris_data2=mysqli_fetch_array($data2)) {
									$sumtri1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri1) as sumtri1 FROM tb_dokumenpertahun where tahun='".$_POST['tahun']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."'");
										$sum_tri1=mysqli_fetch_array($sumtri1);
											$hasiltri1=$sum_tri1['sumtri1'];
									$sumtri2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri2) as sumtri2 FROM tb_dokumenpertahun where tahun='".$_POST['tahun']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."'");
										$sum_tri2=mysqli_fetch_array($sumtri2);
											$hasiltri2=$sum_tri2['sumtri2'];
									$sumtri3=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri3) as sumtri3 FROM tb_dokumenpertahun where tahun='".$_POST['tahun']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."'");
										$sum_tri3=mysqli_fetch_array($sumtri3);
											$hasiltri3=$sum_tri3['sumtri3'];
									$sumtri4=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri4) as sumtri4 FROM tb_dokumenpertahun where tahun='".$_POST['tahun']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."'");
										$sum_tri4=mysqli_fetch_array($sumtri4);
											$hasiltri4=$sum_tri4['sumtri4'];
	
							?>
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  <td align="center"></td>
                                  <td><i>&nbsp; <i><?php echo $baris_data2['kdsubkegiatan'];?></i></td>
                                  <td>&nbsp; <i><?php echo $baris_data2['subkegiatan'];?></i></td>
                                  <td align="right"><i><?php echo rupiah2($hasiltri1);?></i></td>
                                  <td align="right"><i><?php echo rupiah2($hasiltri2);?></i></td>
                                  <td align="right"><i><?php echo rupiah2($hasiltri3);?></i></td>
                                  <td align="right"><i><?php echo rupiah2($hasiltri4);?></i></td>
                                  <td align="right"><i></i></td>
                                  <td align="right"><i></i></td>
                                  <td align="right"><i></i></td>
                                </tr>

                            <?php
                            $data3=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM rekapdokumenpertahun where tahun='".$_POST['tahun']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."' and kdkegiatan='".$baris_data2['kdkegiatan']."' group by kdbelanja order by kdbelanja");
                                while($baris_data3=mysqli_fetch_array($data3)){ 
									$dataperbidang=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM rekapnominalperbidang where tahun='".$_POST['tahun']."' and kdsubkegiatan='".$baris_data3['kdsubkegiatan']."' and kdkegiatan='".$baris_data3['kdkegiatan']."' and kdbelanja='".$baris_data3['kdbelanja']."' and kdbidang='".$kdbidang."' group by kdbelanja order by kdbelanja"));
								$jumlahtriwulan=$dataperbidang['tri1']+$dataperbidang['tri2']+$dataperbidang['tri3']+$dataperbidang['tri4'];
								?>
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  <td align="center"></td>
                                  <td>&nbsp; &nbsp; <i><?php echo $baris_data3['kdbelanja'];?></i></td>
                                  <td>&nbsp; &nbsp; <i><?php echo $baris_data3['belanja'];?></i></td>
                                  <td align="right"><?php echo rupiah2($baris_data3['tri1']);?></td>
                                  <td align="right"><?php echo rupiah2($baris_data3['tri2']);?></td>
                                  <td align="right"><?php echo rupiah2($baris_data3['tri3']);?></td>
                                  <td align="right"><?php echo rupiah2($baris_data3['tri4']);?></td>
                                  <td align="right" style="color:#F00"><b><?php echo rupiah2($dataperbidang['jumlahharga']);?></b></td>
                                  <td align="right" style="color:#F00"><b><?php echo round(($dataperbidang['jumlahharga']/$jumlahtriwulan)*100,2);?></b></td>
                                  <td align="right" style="color:#F00"><b><?php echo rupiah2($jumlahtriwulan-$dataperbidang['jumlahharga']);?></b></td>
                                </tr>
                            <?php } ?>                                    
                            <?php } ?>                                    
        				<?php  $no++;} ?>
					</table>
        <script>
        window.print() 
        </script>
