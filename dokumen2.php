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
							  <td align="center"><b>REALISASI ANGGARAN BAPENDA KABUPATEN BREBES TAHUN ANGGARAN : <?php echo $_POST['tahun'];?></b></td>
							</tr>
		</table><br />
		<?php
		//$no=1;
			$data=mysqli_query($GLOBALS["___mysqli_ston"], "select * from orderdokumenpertahun3 where tahun='".$_POST['tahun']."' group by kodebagian order by kodebagian");
			?>
                	<table cellspacing="0"  cellpadding="5" border="1"  width="100%">
                    	<thead>
                    		<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                            	<th align="center" colspan="2">Kegiatan / Sub Kegiatan</th>
                            	<th align="center">Pagu</th>
                            	<th align="center">Realisasi</th>
                            	<th align="center">Sisa</th>
                                <th align="center">%</th>
                            </tr>
                        </thead>    
						<?php 
							while($baris_data=mysqli_fetch_array($data)){ 
								$sumtri1a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(sumtri) as sumtri1a FROM orderdokumenpertahun3 where tahun='".$_POST['tahun']."' and kodebagian='".$baris_data['kodebagian']."'");
									$sum_tri=mysqli_fetch_array($sumtri1a);
										$hasiltri=$sum_tri['sumtri1a'];
										
							$jmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga FROM gab_rinciana2_dan_a2 where tahun='".$_POST['tahun']."' and kodebagian='".$baris_data['kodebagian']."'");
								$sum_jmlharga=mysqli_fetch_array($jmlharga);
									$hasiljmlharga=$sum_jmlharga['sumjmlharga'];

							$tbsts=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_sts");
								while($baris_data3=mysqli_fetch_array($tbsts)){
									$jmlharga2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(uang) as sumuang FROM tb_sts where kodegabungana2='".$baris_data3['kodegabungana2']."'");
										$sum_jmlharga2=mysqli_fetch_array($jmlharga2);
											$hasiljmlharga2=$sum_jmlharga2['sumuang'];
								}
										$jumlahrealisasi=$hasiljmlharga-$hasiljmlharga2;
									$sisa=$hasiltri-$jumlahrealisasi;
						?>
                            <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                            	<?php if($baris_data['bagian']=='Sekretariat'){?>
                                	<td colspan="2" align="center"><b><?php echo strtoupper($baris_data['bagian']);?></b></td>
                                <?php }else{ ?>    
                                	<td colspan="2" align="center"><b><?php echo strtoupper('BIDANG '.$baris_data['bagian']);?></b></td>
                                <?php }?>    
                                <td align="right"><b><?php echo rupiah2($hasiltri);?></b></td>
                                <td align="right"><b><?php echo rupiah2($jumlahrealisasi);?></b></td>
                                <td align="right"><b><?php echo rupiah2($sisa);?></b></td>
                                <td align="right"><b><?php echo str_replace(".",",",round(($jumlahrealisasi/$hasiltri)*100,2));?></b></td>
                            </tr>								
						<?php
							$no=1;
							$data2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from orderdokumenpertahun3 where tahun='".$_POST['tahun']."' and kodebagian='".$baris_data['kodebagian']."' and sumtri!=0 group by kdsubkegiatan order by kdsubkegiatan");
						 		while($baris_data2=mysqli_fetch_array($data2)){ 
							$sumtri1a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(sumtri) as sumtri1a FROM orderdokumenpertahun3 where tahun='".$_POST['tahun']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."'");
								$sum_tri1a=mysqli_fetch_array($sumtri1a);
									$hasiltri1a=$sum_tri1a['sumtri1a'];

							$jmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga, kodegabungana2 FROM gab_rinciana2_dan_a2 where tahun='".$_POST['tahun']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."' and kodebagian='".$baris_data2['kodebagian']."'");
								$sum_jmlharga=mysqli_fetch_array($jmlharga);
									$hasiljmlharga=$sum_jmlharga['sumjmlharga'];
									
							
							$jmlharga2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(uang) as sumuang FROM tb_sts where kodegabungana2='".$sum_jmlharga['kodegabungana2']."'");
								$sum_jmlharga2=mysqli_fetch_array($jmlharga2);
									$hasiljmlharga2=$sum_jmlharga2['sumuang'];
										$jumlahrealisasi=$hasiljmlharga-$hasiljmlharga2;

									$sisa=$hasiltri1a-$jumlahrealisasi;
						?>
                            <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center" width="5%" valign="top"><?php echo $no;?></td>
                                <td valign="top"><?php echo $baris_data2['subkegiatan'];?></td>
                                <td align="right" valign="top"><?php echo rupiah2($hasiltri1a);?></td>
                                <td align="right" valign="top"><?php echo rupiah2($jumlahrealisasi);?></td>
                                <td align="right" valign="top"><?php echo rupiah2($sisa);?></td>
                                <td align="right" valign="top"><?php echo str_replace(".",",",round(($jumlahrealisasi/$hasiltri1a)*100,2));?></td>
                            </tr>
                        <?php $no++;}?>
                        <?php }?>
                        <?php
							$sumtri1a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(sumtri) as sumtri1a FROM orderdokumenpertahun3 where tahun='".$_POST['tahun']."'");
								$sum_tri=mysqli_fetch_array($sumtri1a);
									$hasiltri=$sum_tri['sumtri1a'];

							$jmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga, kodegabungana2 FROM gab_rinciana2_dan_a2 where tahun='".$_POST['tahun']."'");
								$sum_jmlharga=mysqli_fetch_array($jmlharga);
									$hasiljmlharga=$sum_jmlharga['sumjmlharga'];

								$jmlharga2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(uang) as sumuang FROM tb_sts");
									$sum_jmlharga2=mysqli_fetch_array($jmlharga2);
										$hasiljmlharga2=$sum_jmlharga2['sumuang'];
											$jumlahrealisasi=$hasiljmlharga-$hasiljmlharga2;

									$sisa=$hasiltri-$jumlahrealisasi;
						?>
                            <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center" colspan="2" valign="top"><b>JUMLAH TOTAL</b></td>
                                <td align="right" valign="top"><b><?php echo rupiah2($hasiltri);?></b></td>
                                <td align="right" valign="top"><b><?php echo rupiah2($jumlahrealisasi);?></b></td>
                                <td align="right" valign="top"><b><?php echo rupiah2($sisa);?></b></td>
                                <td align="right" valign="top"><b><?php echo str_replace(".",",",round(($jumlahrealisasi/$hasiltri)*100,2));?></b></td>
                            </tr>
					</table>
        <script>
        window.print() 
        </script>
</body>
</html>