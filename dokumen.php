<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>e-Keuangan</title>
<link rel="shortcut icon" href="images/brebes2.png" />
</head>
<body>
<?php
//print_r($_POST);
include('koneksi.php');
include('fungsi.php');
//$tahun=$_POST['tahun'];	
$tahun=$_POST['tahun'];	
//echo $nogabungan;
?>	
		<table cellspacing="0"  cellpadding="0" border="0"  width="100%">
							<tr style="font-size:18px; font-family:Arial, Helvetica, sans-serif">
							  <td align="center">DOKUMEN TAHUN : <?php echo $_POST['tahun'];?></td>
							</tr>
		</table><br />
		<?php
		$no=1;
			$data=mysqli_query($GLOBALS["___mysqli_ston"], "select * from orderdokumenpertahun where tahun='".$_POST['tahun']."' group by kdkegiatan order by kdkegiatan");
			?>
                	<table cellspacing="0"  cellpadding="5" border="1"  width="100%">
                    	<thead>
                    		<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                            	<th align="center">Nomor</th>
                            	<th align="center">Kode<br />Kegiatan</th>
                            	<th align="center" colspan="3">Kegiatan<br />Kode / Sub Kegiatan<br />Kode / Belanja</th>
                            	<th align="center">Pagu Anggaran</th>
                            	<th align="center">Triwulan 1</th>
                            	<th align="center">Triwulan 2</th>
                            	<th align="center">Triwulan 3</th>
                            	<th align="center">Triwulan 4</th>
                                <th align="center">Realisasi</th>
                                <th align="center">Sisa</th>
                                <th align="center">Prosen (%)</th>
                            </tr>
                        </thead>    
						<?php while($baris_data=mysqli_fetch_array($data)){ 
							$sumtri1a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri1) as sumtri1a FROM orderdokumenpertahun where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."'");
								$sum_tri1a=mysqli_fetch_array($sumtri1a);
									$hasiltri1a=$sum_tri1a['sumtri1a'];
							$sumtri2a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri2) as sumtri2a FROM orderdokumenpertahun where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."'");
								$sum_tri2a=mysqli_fetch_array($sumtri2a);
									$hasiltri2a=$sum_tri2a['sumtri2a'];
							$sumtri3a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri3) as sumtri3a FROM orderdokumenpertahun where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."'");
								$sum_tri3a=mysqli_fetch_array($sumtri3a);
									$hasiltri3a=$sum_tri3a['sumtri3a'];
							$sumtri4a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri4) as sumtri4a FROM orderdokumenpertahun where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."'");
								$sum_tri4a=mysqli_fetch_array($sumtri4a);
									$hasiltri4a=$sum_tri4a['sumtri4a'];
								$hasilsumtri=$hasiltri1a+$hasiltri2a+$hasiltri3a+$hasiltri4a;	

							$jmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga FROM gab_rinciana2_dan_a2 where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."'");
								$sum_jmlharga=mysqli_fetch_array($jmlharga);
									$hasiljmlharga=$sum_jmlharga['sumjmlharga'];
						?>
                            <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center"><?php echo $no;?></td>
                                <td><b><?php echo $baris_data['kdkegiatan'];?></b></td>
                                <td colspan="3"><b><?php echo $baris_data['kegiatan'];?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasilsumtri);?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasiltri1a);?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasiltri2a);?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasiltri3a);?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasiltri4a);?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasiljmlharga);?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasilsumtri-$hasiljmlharga);?></b></td>
                                <td align="right"><b><?php echo round(($hasiljmlharga/$hasilsumtri)*100,2);?></b></td>
                            </tr>
						<?php
							$data2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from orderdokumenpertahun where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."' group by kdsubkegiatan order by kdsubkegiatan");
						 		while($baris_data2=mysqli_fetch_array($data2)){ 
							$sumtri1a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri1) as sumtri1a FROM orderdokumenpertahun where tahun='".$_POST['tahun']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."'");
								$sum_tri1a=mysqli_fetch_array($sumtri1a);
									$hasiltri1a=$sum_tri1a['sumtri1a'];
							$sumtri2a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri2) as sumtri2a FROM orderdokumenpertahun where tahun='".$_POST['tahun']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."'");
								$sum_tri2a=mysqli_fetch_array($sumtri2a);
									$hasiltri2a=$sum_tri2a['sumtri2a'];
							$sumtri3a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri3) as sumtri3a FROM orderdokumenpertahun where tahun='".$_POST['tahun']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."'");
								$sum_tri3a=mysqli_fetch_array($sumtri3a);
									$hasiltri3a=$sum_tri3a['sumtri3a'];
							$sumtri4a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri4) as sumtri4a FROM orderdokumenpertahun where tahun='".$_POST['tahun']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."'");
								$sum_tri4a=mysqli_fetch_array($sumtri4a);
									$hasiltri4a=$sum_tri4a['sumtri4a'];
								$hasilsumtri=$hasiltri1a+$hasiltri2a+$hasiltri3a+$hasiltri4a;	

							$jmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga FROM gab_rinciana2_dan_a2 where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."'");
								$sum_jmlharga=mysqli_fetch_array($jmlharga);
									$hasiljmlharga=$sum_jmlharga['sumjmlharga'];
						?>
                            <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center"></td>
                                <td align="center"></td>
                                <td style="border-right:none"><i><?php echo $baris_data2['kdsubkegiatan'];?></i></td>
                                <td colspan="2" style="border-left:none"><i><?php echo $baris_data2['subkegiatan'];?></i></td>
                                <td align="right"><i><b><?php echo rupiah2($hasilsumtri);?></b></i></td>
                                <td align="right"><i><b><?php echo rupiah2($hasiltri1a);?></b></i></td>
                                <td align="right"><i><b><?php echo rupiah2($hasiltri2a);?></b></i></td>
                                <td align="right"><i><b><?php echo rupiah2($hasiltri3a);?></b></i></td>
                                <td align="right"><i><b><?php echo rupiah2($hasiltri4a);?></b></i></td>
                                <td align="right"><i><b><?php echo rupiah2($hasiljmlharga);?></b></i></td>
                                <td align="right"><i><b><?php echo rupiah2($hasilsumtri-$hasiljmlharga);?></b></i></td>
                                <td align="right"><i><b><?php echo round(($hasiljmlharga/$hasilsumtri)*100,2);?></b></i></td>
                            </tr>
						<?php
							$data3=mysqli_query($GLOBALS["___mysqli_ston"], "select * from orderdokumenpertahun where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."' group by kdbelanja order by kdbelanja");
						 		while($baris_data3=mysqli_fetch_array($data3)){ 
								

							$sumtri1a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri1) as sumtri1a FROM orderdokumenpertahun where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."' and kdbelanja='".$baris_data3['kdbelanja']."'");
								$sum_tri1a=mysqli_fetch_array($sumtri1a);
									$hasiltri1a=$sum_tri1a['sumtri1a'];
							$sumtri2a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri2) as sumtri2a FROM orderdokumenpertahun where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."' and kdbelanja='".$baris_data3['kdbelanja']."'");
								$sum_tri2a=mysqli_fetch_array($sumtri2a);
									$hasiltri2a=$sum_tri2a['sumtri2a'];
							$sumtri3a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri3) as sumtri3a FROM orderdokumenpertahun where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."' and kdbelanja='".$baris_data3['kdbelanja']."'");
								$sum_tri3a=mysqli_fetch_array($sumtri3a);
									$hasiltri3a=$sum_tri3a['sumtri3a'];
							$sumtri4a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri4) as sumtri4a FROM orderdokumenpertahun where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."' and kdbelanja='".$baris_data3['kdbelanja']."'");
								$sum_tri4a=mysqli_fetch_array($sumtri4a);
									$hasiltri4a=$sum_tri4a['sumtri4a'];
								$hasilsumtri=$hasiltri1a+$hasiltri2a+$hasiltri3a+$hasiltri4a;	


							$jmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga FROM gab_rinciana2_dan_a2 where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."' and kdbelanja='".$baris_data3['kdbelanja']."'");
								$sum_jmlharga=mysqli_fetch_array($jmlharga);
									$hasiljmlharga=$sum_jmlharga['sumjmlharga'];
						?>
                            <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center"></td>
                                <td align="center"></td>
                                <td align="center" style="border-right:none"></td>
                                <td style="border-right:none; border-left:none"><i><?php echo $baris_data3['kdbelanja'];?></i></td>
                                <td style="border-left:none"><i><?php echo $baris_data3['belanja'];?></i></td>
                                <td align="right"><i><?php echo rupiah2($hasilsumtri);?></i></td>
                                <td align="right"><i><?php echo rupiah2($hasiltri1a);?></i></td>
                                <td align="right"><i><?php echo rupiah2($hasiltri2a);?></i></td>
                                <td align="right"><i><?php echo rupiah2($hasiltri3a);?></i></td>
                                <td align="right"><i><?php echo rupiah2($hasiltri4a);?></i></td>
                                <td align="right"><i><?php echo rupiah2($hasiljmlharga);?></i></td>
                                <td align="right"><i><?php echo rupiah2($hasilsumtri-$hasiljmlharga);?></i></td>
                                <td align="right"><i><?php echo round(($hasiljmlharga/$hasilsumtri)*100,2);?></i></td>
                            </tr>
						<?php } ?>
						<?php } ?>
        				<?php  $no++;} ?>
                        <?php
							$sumtri1a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri1) as sumtri1a FROM orderdokumenpertahun where tahun='".$_POST['tahun']."'");
								$sum_tri1a=mysqli_fetch_array($sumtri1a);
									$hasiltri1a=$sum_tri1a['sumtri1a'];
							$sumtri2a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri2) as sumtri2a FROM orderdokumenpertahun where tahun='".$_POST['tahun']."'");
								$sum_tri2a=mysqli_fetch_array($sumtri2a);
									$hasiltri2a=$sum_tri2a['sumtri2a'];
							$sumtri3a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri3) as sumtri3a FROM orderdokumenpertahun where tahun='".$_POST['tahun']."'");
								$sum_tri3a=mysqli_fetch_array($sumtri3a);
									$hasiltri3a=$sum_tri3a['sumtri3a'];
							$sumtri4a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri4) as sumtri4a FROM orderdokumenpertahun where tahun='".$_POST['tahun']."'");
								$sum_tri4a=mysqli_fetch_array($sumtri4a);
									$hasiltri4a=$sum_tri4a['sumtri4a'];
								$hasilsumtri=$hasiltri1a+$hasiltri2a+$hasiltri3a+$hasiltri4a;	

							$jmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga FROM gab_rinciana2_dan_a2 where tahun='".$_POST['tahun']."'");
								$sum_jmlharga=mysqli_fetch_array($jmlharga);
									$hasiljmlharga=$sum_jmlharga['sumjmlharga'];
						?>
                            <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center" colspan="5"><b>JUMLAH TOTAL</b></td>
                                <td align="right"><b><?php echo rupiah2($hasilsumtri);?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasiltri1a);?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasiltri2a);?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasiltri3a);?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasiltri4a);?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasiljmlharga);?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasilsumtri-$hasiljmlharga);?></b></td>
                                <td align="right"><?php echo round(($hasiljmlharga/$hasilsumtri)*100,2);?></td>
                            </tr>
					</table><br />
							<?php $ttd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 order by tglvalidasi desc limit 1"));
									$tahun=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_tahun where nourut='".$ttd['ttd']."'"));
					?>
							<table cellspacing="0"  cellpadding="0" border="0" width="100%">
									<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
										<td align="center" width="50%">Mengetahui</td>
										<td align="center" width="50%">BREBES, ____________________ <?php echo $_POST['tahun'];?></td>
									</tr>
									<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
										<td align="center" width="50%" style="line-height:1.5; padding-bottom:6%">Pengguna Anggaran</td>
										<td align="center" width="50%" style="line-height:1.5; padding-bottom:6%">Bendahara Pengeluaran</td>
									</tr>
									<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
										<td align="center" width="50%"><u><?php echo $tahun['namapa'];?></u></td>
										<td align="center" width="50%"><u><?php echo $tahun['namabendahara'];?></u></td>
									</tr>            
									<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
										<td align="center" width="50%">NIP. <?php echo $tahun['nippa'];?></td>
										<td align="center" width="50%">NIP. <?php echo $tahun['nipbendahara'];?></td>
									</tr>
							</table>

        <script>
        window.print() 
        </script>
</body>
</html>