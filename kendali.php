<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>e-Keuangan</title>
<link rel="shortcut icon" href="images/brebes2.png" />
</head>
<body>
<?php
include('koneksi.php');
include('fungsi.php');
ini_set('max_execution_time',900);
//print_r($_POST);
$kdkegiatan=$_POST['kdkegiatankartu'];
$kdsubkegiatan=$_POST['kdsubkegiatankartu'];
$kdbelanja=$_POST['kdbelanjakartu'];
$tahun=$_POST['tahun'];
	$tgl=substr($_POST['tgldari'],0,2);
	$bln=substr($_POST['tgldari'],3,2);
	$thn=substr($_POST['tgldari'],6,4);
	$tgldari = $thn."-".$bln."-".$tgl;
	$tgl1=substr($_POST['tglsampai'],0,2);
	$bln1=substr($_POST['tglsampai'],3,2);
	$thn1=substr($_POST['tglsampai'],6,4);
	$tglsampai = $thn1."-".$bln1."-".$tgl1;//

		$carikdkegiatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kegiatan where kdkegiatan='".$_POST['kdkegiatankartu']."'"));
		$carikdsubkegiatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_subkegiatan where kdkegiatan='".$_POST['kdkegiatankartu']."' and kdsubkegiatan='".$_POST['kdsubkegiatankartu']."'"));
		$carikdbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_belanja where kdkegiatan='".$_POST['kdkegiatankartu']."' and kdsubkegiatan='".$_POST['kdsubkegiatankartu']."' and kdbelanja='".$_POST['kdbelanjakartu']."'"));
		
		$sumtritotal=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri1) as sumjmltri1, sum(tri2) as sumjmltri2, sum(tri3) as sumjmltri3, sum(tri4) as sumjmltri4 FROM tb_dokumenpertahun WHERE kdgabungan='".$carikdbelanja['kdgabungan']."' and tahun='".$tahun."'");
			$sumarraytotal=mysqli_fetch_array($sumtritotal);
				$jmltritotal=$sumarraytotal['sumjmltri1']+$sumarraytotal['sumjmltri2']+$sumarraytotal['sumjmltri3']+$sumarraytotal['sumjmltri4'];
if($_POST['status']=='Final'){				
?>
					<table cellspacing="0"  cellpadding="0" border="0" width="100%">
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td rowspan="4" width="10%"><img src="lambang3.png"></td>
											<td align="center" width="90%"><b>PEMERINTAH KABUPATEN BREBES</b></td>
										</tr>  
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td align="center" width="100%"><b>BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA DAERAH</b></td>
										</tr>  
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td align="center" width="100%"><b><i>RINCIAN KARTU KENDALI PER SUB KEGIATAN STATUS : <?php echo ucwords(strtoupper($_POST['status']));?></i></b></td>
										</tr>  
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td align="center" width="100%"><b>Per : <?php echo tgl_indonesia($tglsampai);?></b></td>
					</table><br />                            
					<table cellspacing="0"  cellpadding="0" border="0" width="100%">
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="10%"><b>Kegiatan</b></td>
											<td width="2%">:</td>
											<td width="10%"><?php echo $carikdkegiatan['kdkegiatan'];?></td>
											<td width="68%"><?php echo $carikdkegiatan['kegiatan'];?></td>
										</tr>  
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="10%"><b>Sub Kegiatan</b></td>
											<td width="2%">:</td>
											<td width="10%"><?php echo $carikdsubkegiatan['kdsubkegiatan'];?></td>
											<td width="68%"><?php echo $carikdsubkegiatan['subkegiatan'];?></td>
										</tr>  
					</table><br />                            
		<?php			
						
				$no=1;
					$dataa2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from kartukendali where tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and kdkegiatan='".$_POST['kdkegiatankartu']."' and kdsubkegiatan='".$_POST['kdsubkegiatankartu']."' and tglvalidasi between '$tgldari' and '$tglsampai' group by kdgabungan order by kdgabungan");
					?>
							<table cellspacing="0"  cellpadding="5" border="1"  width="100%">
								<thead>
									<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
										<th align="center" rowspan="2">NO</th>
										<th align="center" rowspan="2">KODE REKENING</th>
										<th align="center" rowspan="2">URAIAN</th>
										<th align="center" rowspan="2">PAGU ANGGARAN</th>
										<th align="center" colspan="2">REALISASI KEGIATAN</th>
										<th align="center" rowspan="2">JUMLAH REALISASI</th>
										<th align="center" rowspan="2">SISA PAGU ANGGARAN</th>
									</tr>
									<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
										<th align="center" width="10%">GU</th>
										<th align="center" width="10%">LS</th>
									</tr>
								</thead>    
								<?php while($arraya2=mysqli_fetch_array($dataa2)){
									
									//$kdbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_belanja where kdgabungan='".$arraya2['kdgabungan']."'"));

									//jumlah tri1
										$sumtri1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri1) as sumjmltri1, sum(tri2) as sumjmltri2, sum(tri3) as sumjmltri3, sum(tri4) as sumjmltri4 FROM kartukendali2 where tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and kdkegiatan='".$_POST['kdkegiatankartu']."' and kdsubkegiatan='".$_POST['kdsubkegiatankartu']."' and kdgabungan='".$arraya2['kdgabungan']."' and tglvalidasi between '$tgldari' and '$tglsampai' group by kdgabungan order by kdgabungan");
										$sumarraytri1=mysqli_fetch_array($sumtri1);
											$jmltri1=$sumarraytri1['sumjmltri1'];
											$jmltri2=$sumarraytri1['sumjmltri2'];
											$jmltri3=$sumarraytri1['sumjmltri3'];
											$jmltri4=$sumarraytri1['sumjmltri4'];
											$jmltri5=$jmltri1+$jmltri2+$jmltri3+$jmltri4;
									//jumlah tri2
										//$sumtri2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri2) as sumjmltri2 FROM tb_dokumenpertahun WHERE kdgabungan='".$arraya2['kdgabungan']."' and tahun='".$arraya2['tahun']."'");
										//$sumarraytri2=mysqli_fetch_array($sumtri2);
											//$jmltri2=$sumarraytri1['sumjmltri1']+$sumarraytri2['sumjmltri2'];
									//jumlah tri3
										//$sumtri3=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri3) as sumjmltri3 FROM tb_dokumenpertahun WHERE kdgabungan='".$arraya2['kdgabungan']."' and tahun='".$arraya2['tahun']."'");
										//$sumarraytri3=mysqli_fetch_array($sumtri3);
											//$jmltri3=$sumarraytri1['sumjmltri1']+$sumarraytri2['sumjmltri2']+$sumarraytri3['sumjmltri3'];
									//jumlah tri4
										//$sumtri4=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri4) as sumjmltri4 FROM tb_dokumenpertahun WHERE kdgabungan='".$arraya2['kdgabungan']."' and tahun='".$arraya2['tahun']."'");
										//$sumarraytri4=mysqli_fetch_array($sumtri4);
											//$jmltri4=$sumarraytri1['sumjmltri1']+$sumarraytri2['sumjmltri2']+$sumarraytri3['sumjmltri3']+$sumarraytri4['sumjmltri4'];											

										$sumjmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga FROM kartukendali WHERE tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and kdkegiatan='".$_POST['kdkegiatankartu']."' and kdsubkegiatan='".$_POST['kdsubkegiatankartu']."' and tglvalidasi between '$tgldari' and '$tglsampai' and kdgabungan='".$arraya2['kdgabungan']."' and jenisbelanja='3'");
										$sumarrayjmlharga=mysqli_fetch_array($sumjmlharga);
											$jmlhargatotal=$sumarrayjmlharga['sumjmlharga'];
											$persen=round(($jmlhargatotal/$jmltri4)*100,2);

										$sumjmlharga2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga2 FROM kartukendali WHERE tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and kdkegiatan='".$_POST['kdkegiatankartu']."' and kdsubkegiatan='".$_POST['kdsubkegiatankartu']."' and tglvalidasi between '$tgldari' and '$tglsampai' and kdgabungan='".$arraya2['kdgabungan']."' and jenisbelanja between '1' and '2'");
										$sumarrayjmlharga2=mysqli_fetch_array($sumjmlharga2);
											$jmlhargatotal2=$sumarrayjmlharga2['sumjmlharga2'];
											$jmlhargagabungan=$jmlhargatotal+$jmlhargatotal2;
										?>
										<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
											<td align="center"><?php echo $no;?></td>
											<td><?php echo $arraya2['kdgabungan'];?></td>
											<td><?php echo $arraya2['belanja'];?></td>
											<td align="right"><?php echo rupiah2($jmltri5);?></td>

												<td align="right"><?php echo rupiah2($jmlhargatotal);?></td>
												<td align="right"><?php echo rupiah2($jmlhargatotal2);?></td>
                                                
											<td align="right"><?php echo rupiah2($jmlhargagabungan);?></td>
											<td align="left"><i><div style="text-align:right"><?php echo rupiah2($jmltri5-$jmlhargagabungan);?></div></i></td>
										</tr>
								<?php  $no++;} ?>
		<?php
			//$dataa3=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from sumkegiatan where tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and kdkegiatan='".$_POST['kdkegiatankartu']."' and tglvalidasi between '$tgldari' and '$tglsampai' group by kdgabungan"));
				//while($dataa3=mysqli_fetch_array($dataa34)){
					//echo $dataa3['kdkegiatan'];
			//if($bln1=="01" || $bln1=="02" || $bln1=="03"){
				$sumtri1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri1) as sumjmltri1, sum(tri2) as sumjmltri2, sum(tri3) as sumjmltri3, sum(tri4) as sumjmltri4 from jumlahtotal where tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and kdkegiatan='".$_POST['kdkegiatankartu']."' and kdsubkegiatan='".$_POST['kdsubkegiatankartu']."' and tglvalidasi between '$tgldari' and '$tglsampai'");
				$sumarraytri1=mysqli_fetch_array($sumtri1);
					$jmltri1=$sumarraytri1['sumjmltri1'];
					$jmltri2=$sumarraytri1['sumjmltri2'];
					$jmltri3=$sumarraytri1['sumjmltri3'];
					$jmltri4=$sumarraytri1['sumjmltri4'];
					$jmltri5=$jmltri1+$jmltri2+$jmltri3+$jmltri4;
					//echo $jmltri1.'<br>';
					//echo $jmltri2.'<br>';
					//echo $jmltri3.'<br>';
					//echo $jmltri4.'<br>';
					//echo 'Jumlah Total : '.$jmltri5=$jmltri1+$jmltri2+$jmltri3+$jmltri4;
			//}

			$sumjmlharga3=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga3 FROM jumlahtotal2 where tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and kdkegiatan='".$_POST['kdkegiatankartu']."' and kdsubkegiatan='".$_POST['kdsubkegiatankartu']."' and tglvalidasi between '$tgldari' and '$tglsampai' and jenisbelanja='3'");
			$sumarrayjmlharga3=mysqli_fetch_array($sumjmlharga3);
				$jmlhargatotal3=$sumarrayjmlharga3['sumjmlharga3'];

			$sumjmlharga1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga1 FROM jumlahtotal2 where tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and kdkegiatan='".$_POST['kdkegiatankartu']."' and kdsubkegiatan='".$_POST['kdsubkegiatankartu']."' and tglvalidasi between '$tgldari' and '$tglsampai' and jenisbelanja between '1' and '2'");
			$sumarrayjmlharga1=mysqli_fetch_array($sumjmlharga1);
				$jmlhargatotal1=$sumarrayjmlharga1['sumjmlharga1'];
					$persen1=$jmlhargatotal3+$jmlhargatotal1;
					$persen=round(($persen1/$jmltri5)*100,2);
					$jmlrealisasi=$jmlhargatotal3+$jmlhargatotal1;
					//$jmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga FROM jenisgu2 where kdgabungan='".$dataa3['kdgabungan']."' and tglvalidasi between '$tgldari' and '$tglsampai'");
						//$sumarrayjmlharga=mysqli_fetch_array($jmlharga);
							//$jmlharga=$sumarrayjmlharga['sumjmlharga'];
							//$sisa=$jmltritotal-$jmlharga;
		?>                        
									<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
										<td align="center"></td>
										<td></td>
										<td align="center"><b>JUMLAH</b></td>
										<td align="right"><?php echo rupiah2($jmltri5);?></td>
                                        <td align="right"><?php echo rupiah2($jmlhargatotal3);?></td>
                                        <td align="right"><?php echo rupiah2($jmlhargatotal1);?></td>
                                        <td align="right"><?php echo rupiah2($jmlrealisasi);?><br><b><?php echo $persen;?> %</b></td>
                                        <td align="left"><i><div style="text-align:right"><?php echo rupiah2($jmltri5-($jmlhargatotal3+$jmlhargatotal1));?></div></i></td>
									</tr>
							</table><br />

					<?php $ttd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where tglvalidasi between '$tgldari' and '$tglsampai' order by tglvalidasi limit 1"));
							$tahun=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_tahun where nourut='".$ttd['ttd']."' and posisi='Aktif'"));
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
<?php }else{?>
					<table cellspacing="0"  cellpadding="0" border="0" width="100%">
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td rowspan="4" width="10%"><img src="lambang3.png"></td>
											<td align="center" width="90%"><b>PEMERINTAH KABUPATEN BREBES</b></td>
										</tr>  
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td align="center" width="100%"><b>BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA DAERAH</b></td>
										</tr>  
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td align="center" width="100%"><b><i>RINCIAN KARTU KENDALI PER SUB KEGIATAN STATUS : <?php echo ucwords(strtoupper($_POST['status']));?></i></b></td>
										</tr>  
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td align="center" width="100%"><b>Per : <?php echo tgl_indonesia($tglsampai);?></b></td>
					</table><br />                            
					<table cellspacing="0"  cellpadding="0" border="0" width="100%">
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="10%"><b>Kegiatan</b></td>
											<td width="2%">:</td>
											<td width="10%"><?php echo $carikdkegiatan['kdkegiatan'];?></td>
											<td width="68%"><?php echo $carikdkegiatan['kegiatan'];?></td>
										</tr>  
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="10%"><b>Sub Kegiatan</b></td>
											<td width="2%">:</td>
											<td width="10%"><?php echo $carikdsubkegiatan['kdsubkegiatan'];?></td>
											<td width="68%"><?php echo $carikdsubkegiatan['subkegiatan'];?></td>
										</tr>  
					</table><br />                            
		<?php			
						
				$no=1;
					$dataa2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from jenisgu2 where tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and kdkegiatan='".$_POST['kdkegiatankartu']."' and kdsubkegiatan='".$_POST['kdsubkegiatankartu']."' group by kdgabungan order by kdgabungan");
					?>
							<table cellspacing="0"  cellpadding="5" border="1"  width="100%">
								<thead>
									<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
										<th align="center" rowspan="2">NO</th>
										<th align="center" rowspan="2">KODE REKENING</th>
										<th align="center" rowspan="2">URAIAN</th>
										<th align="center" rowspan="2">PAGU ANGGARAN</th>
										<th align="center" colspan="2">REALISASI KEGIATAN</th>
										<th align="center" rowspan="2">JUMLAH REALISASI</th>
										<th align="center" rowspan="2">SISA PAGU ANGGARAN</th>
									</tr>
									<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
										<th align="center" width="10%">GU</th>
										<th align="center" width="10%">LS</th>
									</tr>
								</thead>    
								<?php while($arraya2=mysqli_fetch_array($dataa2)){
									
									$kdbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_belanja where kdgabungan='".$arraya2['kdgabungan']."'"));

									//jumlah tri1
										$sumtri1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri1) as sumjmltri1 FROM tb_dokumenpertahun WHERE kdgabungan='".$arraya2['kdgabungan']."' and tahun='".$arraya2['tahun']."'");
										$sumarraytri1=mysqli_fetch_array($sumtri1);
											$jmltri1=$sumarraytri1['sumjmltri1'];
									//jumlah tri2
										$sumtri2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri2) as sumjmltri2 FROM tb_dokumenpertahun WHERE kdgabungan='".$arraya2['kdgabungan']."' and tahun='".$arraya2['tahun']."'");
										$sumarraytri2=mysqli_fetch_array($sumtri2);
											$jmltri2=$sumarraytri1['sumjmltri1']+$sumarraytri2['sumjmltri2'];
									//jumlah tri3
										$sumtri3=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri3) as sumjmltri3 FROM tb_dokumenpertahun WHERE kdgabungan='".$arraya2['kdgabungan']."' and tahun='".$arraya2['tahun']."'");
										$sumarraytri3=mysqli_fetch_array($sumtri3);
											$jmltri3=$sumarraytri1['sumjmltri1']+$sumarraytri2['sumjmltri2']+$sumarraytri3['sumjmltri3'];
									//jumlah tri4
										$sumtri4=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri4) as sumjmltri4 FROM tb_dokumenpertahun WHERE kdgabungan='".$arraya2['kdgabungan']."' and tahun='".$arraya2['tahun']."'");
										$sumarraytri4=mysqli_fetch_array($sumtri4);
											$jmltri4=$sumarraytri1['sumjmltri1']+$sumarraytri2['sumjmltri2']+$sumarraytri3['sumjmltri3']+$sumarraytri4['sumjmltri4'];											

										$sumjmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga FROM jenisgu2 WHERE tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and kdkegiatan='".$_POST['kdkegiatankartu']."' and kdsubkegiatan='".$_POST['kdsubkegiatankartu']."' and kdgabungan='".$arraya2['kdgabungan']."'");
										$sumarrayjmlharga=mysqli_fetch_array($sumjmlharga);
											$jmlhargatotal=$sumarrayjmlharga['sumjmlharga'];
											$persen=round(($jmlhargatotal/$jmltri4)*100,2);
										?>
										<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
											<td align="center"><?php echo $no;?></td>
											<td><?php echo $arraya2['kdgabungan'];?></td>
											<td><?php echo $kdbelanja['belanja'];?></td>
											<td align="right"><?php echo rupiah2($jmltri4);?></td>

											<?php if($arraya2['jenisbelanja']=="3"){?>
												<td align="right"><?php echo rupiah2($jmlhargatotal);?></td>
												<td align="right">0</td>
											<?php }else{?>
												<td align="right">0</td>
												<td align="right"><?php echo rupiah2($jmlhargatotal);?></td>
											<?php }?>                                        
											<td align="right"><?php echo rupiah2($jmlhargatotal);?></td>
											<td align="left"><i><div style="text-align:right"><?php echo rupiah2($jmltri4-$jmlhargatotal);?></div></i></td>
										</tr>
								<?php  $no++;} ?>
		<?php
			//$dataa3=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from sumkegiatan where tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and kdkegiatan='".$_POST['kdkegiatankartu']."' and tglvalidasi between '$tgldari' and '$tglsampai' group by kdgabungan"));
				//while($dataa3=mysqli_fetch_array($dataa34)){
					//echo $dataa3['kdkegiatan'];
			//if($bln1=="01" || $bln1=="02" || $bln1=="03"){
				$sumtri1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri1) as sumjmltri1, sum(tri2) as sumjmltri2, sum(tri3) as sumjmltri3, sum(tri4) as sumjmltri4 from jumlahtotal2 where tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and kdkegiatan='".$_POST['kdkegiatankartu']."' and kdsubkegiatan='".$_POST['kdsubkegiatankartu']."'");
				$sumarraytri1=mysqli_fetch_array($sumtri1);
					$jmltri1=$sumarraytri1['sumjmltri1'];
					$jmltri2=$sumarraytri1['sumjmltri2'];
					$jmltri3=$sumarraytri1['sumjmltri3'];
					$jmltri4=$sumarraytri1['sumjmltri4'];
					$jmltri5=$jmltri1+$jmltri2+$jmltri3+$jmltri4;
					//echo $jmltri1.'<br>';
					//echo $jmltri2.'<br>';
					//echo $jmltri3.'<br>';
					//echo $jmltri4.'<br>';
					//echo $jmltri1.'<br>';
					//echo $jmltri2.'<br>';
					//echo $jmltri3.'<br>';
					//echo $jmltri4.'<br>';
					//echo 'Jumlah Total : '.$jmltri5=$jmltri1+$jmltri2+$jmltri3+$jmltri4;
			//}

			$sumjmlharga3=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga3 FROM jumlahtotal2 where tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and kdkegiatan='".$_POST['kdkegiatankartu']."' and kdsubkegiatan='".$_POST['kdsubkegiatankartu']."' and jenisbelanja='3'");
			$sumarrayjmlharga3=mysqli_fetch_array($sumjmlharga3);
				$jmlhargatotal3=$sumarrayjmlharga3['sumjmlharga3'];

			$sumjmlharga1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga1 FROM jumlahtotal2 where tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and kdkegiatan='".$_POST['kdkegiatankartu']."' and kdsubkegiatan='".$_POST['kdsubkegiatankartu']."' and jenisbelanja between '1' and '2'");
			$sumarrayjmlharga1=mysqli_fetch_array($sumjmlharga1);
				$jmlhargatotal1=$sumarrayjmlharga1['sumjmlharga1'];
					$persen1=$jmlhargatotal3+$jmlhargatotal1;
					$persen=round(($persen1/$jmltri5)*100,2);
					$jmlrealisasi=$jmlhargatotal3+$jmlhargatotal1;
					//$jmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga FROM jenisgu2 where kdgabungan='".$dataa3['kdgabungan']."' and tglvalidasi between '$tgldari' and '$tglsampai'");
						//$sumarrayjmlharga=mysqli_fetch_array($jmlharga);
							//$jmlharga=$sumarrayjmlharga['sumjmlharga'];
							//$sisa=$jmltritotal-$jmlharga;
		?>                        
									<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
										<td align="center"></td>
										<td></td>
										<td align="center"><b>JUMLAH</b></td>
										<td align="right"><?php echo rupiah2($jmltri5);?></td>
                                        <td align="right"><?php echo rupiah2($jmlhargatotal3);?></td>
                                        <td align="right"><?php echo rupiah2($jmlhargatotal1);?></td>
                                        <td align="right"><?php echo rupiah2($jmlrealisasi);?><br><b><?php echo $persen;?> %</b></td>
                                        <td align="left"><i><div style="text-align:right"><?php echo rupiah2($jmltri5-($jmlhargatotal3+$jmlhargatotal1));?></div></i></td>
									</tr>
							</table><br />

					<?php $ttd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where tglvalidasi between '$tgldari' and '$tglsampai' order by tglvalidasi limit 1"));
							$tahun=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_tahun where nourut='".$ttd['ttd']."' and posisi='Aktif'"));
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

<?php }?>
        <script>
        window.print() 
        </script>
</body>
</html>