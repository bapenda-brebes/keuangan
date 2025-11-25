<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>e-Keuangan</title>
<link rel="shortcut icon" href="images/brebes2.png" />
<script src="//ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
<script src="js/jquery.table2excel.js"></script>
<script>
		$(function() {
			$(".table2excel").table2excel({
				exclude: ".noExl",
				name: "Excel Document Name",
				filename: "KartuKendaliSubKegiatan",
				fileext: ".xls",
				exclude_img: true,
				exclude_links: true,
				exclude_inputs: true
			});
		});
</script>
</head>
<body>
<?php
include('koneksi.php');
include('fungsi.php');
ini_set('max_execution_time',900);
//print_r($_POST);
$kdkegiatan=$_POST['kdkegiatan'];
$kdsubkegiatan=$_POST['kdsubkegiatan'];
$kdbelanja=$_POST['kdbelanjakartu'];
$tahun=$_POST['tahun'];
$status=$_POST['status'];	

	$tgl=substr($_POST['tgldari'],0,2);
	$bln=substr($_POST['tgldari'],3,2);
	$thn=substr($_POST['tgldari'],6,4);
	$tgldari = $thn."-".$bln."-".$tgl;
	$tgl1=substr($_POST['tglsampai'],0,2);
	$bln1=substr($_POST['tglsampai'],3,2);
	$thn1=substr($_POST['tglsampai'],6,4);
	$tglsampai = $thn1."-".$bln1."-".$tgl1;//

		$carikdkegiatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kegiatan where kdkegiatan='".$_POST['kdkegiatan']."'"));
		$carikdsubkegiatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_subkegiatan where kdkegiatan='".$_POST['kdkegiatan']."' and kdsubkegiatan='".$_POST['kdsubkegiatan']."'"));
		$carikdbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_belanja where kdkegiatan='".$_POST['kdkegiatan']."' and kdsubkegiatan='".$_POST['kdsubkegiatan']."' and kdbelanja='".$_POST['kdbelanjakartu']."'"));
if($kdkegiatan=="" && $kdsubkegiatan==""){?>
							<table cellspacing="0"  cellpadding="0" border="0" width="100%">
												<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
													<td rowspan="4" width="10%"><img src="lambang3.png"></td>
													<td align="center" width="90%"><b>PEMERINTAH KABUPATEN BREBES</b></td>
												</tr>  
												<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
													<td align="center" width="100%"><b>BADAN PENDAPATAN DAERAH</b></td>
												</tr>  
												<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
													<td align="center" width="100%"><b><i>RINCIAN KARTU KENDALI STATUS : <?php echo ucwords(strtoupper($_POST['status']));?></i></b></td>
												</tr>  
												<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
													<td align="center" width="100%"><b>Per : <?php echo tgl_indonesia($tglsampai);?></b></td>
							</table><br />                            

		<?php
		$no=1;
			$data=mysqli_query($GLOBALS["___mysqli_ston"], "select * from orderdokumenpertahun_bagian where tahun='".$_POST['tahun']."' and kodebagian='".$_POST['kodebagian']."' group by kdkegiatan order by kdkegiatan");
			?>
                	<table id="myTable" class="table2excel" cellspacing="0"  cellpadding="5" border="1"  width="100%">
                    	<thead>
                    		<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                            	<th align="center">Nomor</th>
                            	<th align="center">Kode<br />Kegiatan</th>
                            	<th align="center" colspan="3">Kegiatan<br />Kode / Sub Kegiatan<br />Kode / Belanja</th>
                            	<th align="center">Pagu</th>
                                <th align="center">Realisasi</th>
                                <th align="center">Sisa</th>
                                <th align="center">Prosen (%)</th>
                            </tr>
                        </thead>    
						<?php while($baris_data=mysqli_fetch_array($data)){ 
							$sumtri1a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri1) as sumtri1a FROM orderdokumenpertahun_bagian where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."' and kodebagian='".$_POST['kodebagian']."'");
								$sum_tri1a=mysqli_fetch_array($sumtri1a);
									$hasiltri1a=$sum_tri1a['sumtri1a'];
							$sumtri2a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri2) as sumtri2a FROM orderdokumenpertahun_bagian where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."' and kodebagian='".$_POST['kodebagian']."'");
								$sum_tri2a=mysqli_fetch_array($sumtri2a);
									$hasiltri2a=$sum_tri2a['sumtri2a'];
							$sumtri3a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri3) as sumtri3a FROM orderdokumenpertahun_bagian where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."' and kodebagian='".$_POST['kodebagian']."'");
								$sum_tri3a=mysqli_fetch_array($sumtri3a);
									$hasiltri3a=$sum_tri3a['sumtri3a'];
							$sumtri4a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri4) as sumtri4a FROM orderdokumenpertahun_bagian where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."' and kodebagian='".$_POST['kodebagian']."'");
								$sum_tri4a=mysqli_fetch_array($sumtri4a);
									$hasiltri4a=$sum_tri4a['sumtri4a'];
								$hasilsumtri=$hasiltri1a+$hasiltri2a+$hasiltri3a+$hasiltri4a;	

							$jmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga FROM gab_rinciana2_dan_a2 where tahun='".$_POST['tahun']."' and status='".$status."' and kdkegiatan='".$baris_data['kdkegiatan']."' and tglvalidasi between '$tgldari' and '$tglsampai' and kodebagian='".$_POST['kodebagian']."'");
								$sum_jmlharga=mysqli_fetch_array($jmlharga);
									$hasiljmlharga=$sum_jmlharga['sumjmlharga'];
						?>
                            <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center"><?php echo $no;?></td>
                                <td><b><?php echo $baris_data['kdkegiatan'];?></b></td>
                                <td colspan="3"><b><?php echo $baris_data['kegiatan'];?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasilsumtri);?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasiljmlharga);?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasilsumtri-$hasiljmlharga);?></b></td>
                                <td align="right"><b><?php echo round(($hasiljmlharga/$hasilsumtri)*100,2);?></b></td>
                            </tr>
						<?php
							$data2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from orderdokumenpertahun_bagian where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."' and kodebagian='".$_POST['kodebagian']."' group by kdsubkegiatan order by kdsubkegiatan");
						 		while($baris_data2=mysqli_fetch_array($data2)){ 
							$sumtri1a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri1) as sumtri1a FROM orderdokumenpertahun_bagian where tahun='".$_POST['tahun']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."' and kodebagian='".$_POST['kodebagian']."'");
								$sum_tri1a=mysqli_fetch_array($sumtri1a);
									$hasiltri1a=$sum_tri1a['sumtri1a'];
							$sumtri2a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri2) as sumtri2a FROM orderdokumenpertahun_bagian where tahun='".$_POST['tahun']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."' and kodebagian='".$_POST['kodebagian']."'");
								$sum_tri2a=mysqli_fetch_array($sumtri2a);
									$hasiltri2a=$sum_tri2a['sumtri2a'];
							$sumtri3a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri3) as sumtri3a FROM orderdokumenpertahun_bagian where tahun='".$_POST['tahun']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."' and kodebagian='".$_POST['kodebagian']."'");
								$sum_tri3a=mysqli_fetch_array($sumtri3a);
									$hasiltri3a=$sum_tri3a['sumtri3a'];
							$sumtri4a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri4) as sumtri4a FROM orderdokumenpertahun_bagian where tahun='".$_POST['tahun']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."' and kodebagian='".$_POST['kodebagian']."'");
								$sum_tri4a=mysqli_fetch_array($sumtri4a);
									$hasiltri4a=$sum_tri4a['sumtri4a'];
								$hasilsumtri=$hasiltri1a+$hasiltri2a+$hasiltri3a+$hasiltri4a;	

							$jmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga FROM gab_rinciana2_dan_a2 where tahun='".$_POST['tahun']."' and status='".$status."' and kdkegiatan='".$baris_data['kdkegiatan']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."' and tglvalidasi between '$tgldari' and '$tglsampai' and kodebagian='".$_POST['kodebagian']."'");
								$sum_jmlharga=mysqli_fetch_array($jmlharga);
									$hasiljmlharga=$sum_jmlharga['sumjmlharga'];
						?>
                            <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center"></td>
                                <td align="center"></td>
                                <td><i><?php echo $baris_data2['kdsubkegiatan'];?></i></td>
                                <td colspan="2"><i><?php echo $baris_data2['subkegiatan'];?></i></td>
                                <td align="right"><i><b><?php echo rupiah2($hasilsumtri);?></b></i></td>
                                <td align="right"><i><b><?php echo rupiah2($hasiljmlharga);?></b></i></td>
                                <td align="right"><i><b><?php echo rupiah2($hasilsumtri-$hasiljmlharga);?></b></i></td>
                                <td align="right"><i><b><?php echo round(($hasiljmlharga/$hasilsumtri)*100,2);?></b></i></td>
                            </tr>
						<?php
							$data3=mysqli_query($GLOBALS["___mysqli_ston"], "select * from orderdokumenpertahun_bagian where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."' and kodebagian='".$_POST['kodebagian']."' group by kdbelanja order by kdbelanja");
						 		while($baris_data3=mysqli_fetch_array($data3)){ 
								

							$sumtri1a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri1) as sumtri1a FROM orderdokumenpertahun_bagian where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."' and kdbelanja='".$baris_data3['kdbelanja']."' and kodebagian='".$_POST['kodebagian']."'");
								$sum_tri1a=mysqli_fetch_array($sumtri1a);
									$hasiltri1a=$sum_tri1a['sumtri1a'];
							$sumtri2a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri2) as sumtri2a FROM orderdokumenpertahun_bagian where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."' and kdbelanja='".$baris_data3['kdbelanja']."' and kodebagian='".$_POST['kodebagian']."'");
								$sum_tri2a=mysqli_fetch_array($sumtri2a);
									$hasiltri2a=$sum_tri2a['sumtri2a'];
							$sumtri3a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri3) as sumtri3a FROM orderdokumenpertahun_bagian where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."' and kdbelanja='".$baris_data3['kdbelanja']."' and kodebagian='".$_POST['kodebagian']."'");
								$sum_tri3a=mysqli_fetch_array($sumtri3a);
									$hasiltri3a=$sum_tri3a['sumtri3a'];
							$sumtri4a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri4) as sumtri4a FROM orderdokumenpertahun_bagian where tahun='".$_POST['tahun']."' and kdkegiatan='".$baris_data['kdkegiatan']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."' and kdbelanja='".$baris_data3['kdbelanja']."' and kodebagian='".$_POST['kodebagian']."'");
								$sum_tri4a=mysqli_fetch_array($sumtri4a);
									$hasiltri4a=$sum_tri4a['sumtri4a'];
								$hasilsumtri=$hasiltri1a+$hasiltri2a+$hasiltri3a+$hasiltri4a;	


							$jmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga FROM gab_rinciana2_dan_a2 where tahun='".$_POST['tahun']."' and status='".$status."' and kdkegiatan='".$baris_data['kdkegiatan']."' and kdsubkegiatan='".$baris_data2['kdsubkegiatan']."' and kdbelanja='".$baris_data3['kdbelanja']."' and tglvalidasi between '$tgldari' and '$tglsampai' and kodebagian='".$_POST['kodebagian']."'");
								$sum_jmlharga=mysqli_fetch_array($jmlharga);
									$hasiljmlharga=$sum_jmlharga['sumjmlharga'];
						?>
                            <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center"></td>
                                <td align="center"></td>
                                <td align="center"></td>
                                <td><i><?php echo $baris_data3['kdbelanja'];?></i></td>
                                <td><i><?php echo $baris_data3['belanja'];?></i></td>
                                <td align="right"><i><?php echo rupiah2($hasilsumtri);?></i></td>
                                <td align="right"><i><?php echo rupiah2($hasiljmlharga);?></i></td>
                                <td align="right"><i><?php echo rupiah2($hasilsumtri-$hasiljmlharga);?></i></td>
                                <td align="right"><i><?php echo round(($hasiljmlharga/$hasilsumtri)*100,2);?></i></td>
                            </tr>
						<?php } ?>
						<?php } ?>
        				<?php  $no++;} ?>
                        <?php
							$sumtri1a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri1) as sumtri1a FROM orderdokumenpertahun_bagian where tahun='".$_POST['tahun']."' and kodebagian='".$_POST['kodebagian']."'");
								$sum_tri1a=mysqli_fetch_array($sumtri1a);
									$hasiltri1a=$sum_tri1a['sumtri1a'];
							$sumtri2a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri2) as sumtri2a FROM orderdokumenpertahun_bagian where tahun='".$_POST['tahun']."' and kodebagian='".$_POST['kodebagian']."'");
								$sum_tri2a=mysqli_fetch_array($sumtri2a);
									$hasiltri2a=$sum_tri2a['sumtri2a'];
							$sumtri3a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri3) as sumtri3a FROM orderdokumenpertahun_bagian where tahun='".$_POST['tahun']."' and kodebagian='".$_POST['kodebagian']."'");
								$sum_tri3a=mysqli_fetch_array($sumtri3a);
									$hasiltri3a=$sum_tri3a['sumtri3a'];
							$sumtri4a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri4) as sumtri4a FROM orderdokumenpertahun_bagian where tahun='".$_POST['tahun']."' and kodebagian='".$_POST['kodebagian']."'");
								$sum_tri4a=mysqli_fetch_array($sumtri4a);
									$hasiltri4a=$sum_tri4a['sumtri4a'];
								$hasilsumtri=$hasiltri1a+$hasiltri2a+$hasiltri3a+$hasiltri4a;	

							$jmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga FROM gab_rinciana2_dan_a2 where tahun='".$_POST['tahun']."' and status='".$status."' and tglvalidasi between '$tgldari' and '$tglsampai' and kodebagian='".$_POST['kodebagian']."'");
								$sum_jmlharga=mysqli_fetch_array($jmlharga);
									$hasiljmlharga=$sum_jmlharga['sumjmlharga'];
						?>
                            <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center" colspan="5"><b>JUMLAH TOTAL</b></td>
                                <td align="right"><b><?php echo rupiah2($hasilsumtri);?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasiljmlharga);?></b></td>
                                <td align="right"><b><?php echo rupiah2($hasilsumtri-$hasiljmlharga);?></b></td>
                                <td align="right"><?php echo round(($hasiljmlharga/$hasilsumtri)*100,2);?></td>
                            </tr>
					</table><br />
							<?php $ttd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where tglvalidasi between '$tgldari' and '$tglsampai' order by tglvalidasi desc limit 1"));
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
										<td align="center" width="50%"><u></u></td>
										<td align="center" width="50%"><u></u></td>
									</tr>            
									<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
										<td align="center" width="50%">NIP. </td>
										<td align="center" width="50%">NIP. </td>
									</tr>
							</table>
<?php }elseif($kdkegiatan!="" && $kdsubkegiatan!="" && $_POST['status']=='Final'){ ?>		
					<table cellspacing="0"  cellpadding="0" border="0" width="100%">
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td rowspan="4" width="10%"><img src="lambang3.png"></td>
											<td align="center" width="90%"><b>PEMERINTAH KABUPATEN BREBES</b></td>
										</tr>  
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td align="center" width="100%"><b>BADAN PENDAPATAN DAERAH</b></td>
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
					$dataa2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from orderdokumenpertahun where tahun='".$_POST['tahun']."' and kdsubkegiatan='".$_POST['kdsubkegiatan']."' order by kdbelanja");
					?>
							<table id="myTable" class="table2excel" cellspacing="0"  cellpadding="5" border="1"  width="100%">
								<thead>
									<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
										<th align="center" rowspan="2">NO</th>
										<th align="center" rowspan="2">KODE REKENING</th>
										<th align="center" rowspan="2">URAIAN</th>
										<th align="center" rowspan="2">PAGU ANGGARAN</th>
										<th align="center" colspan="2">REALISASI KEGIATAN</th>
										<th align="center" rowspan="2">JUMLAH STS</th>
										<th align="center" rowspan="2">JUMLAH REALISASI</th>
										<th align="center" rowspan="2">SISA PAGU ANGGARAN</th>
									</tr>
									<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
										<th align="center" width="10%">GU</th>
										<th align="center" width="10%">LS</th>
									</tr>
								</thead>
								<?php while($arraya2=mysqli_fetch_array($dataa2)){
										$carists=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM cariuangsts2 where tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and tglvalidasi between '$tgldari' and '$tglsampai' and kdgabungan='".$arraya2['kdgabungan']."' and kodebagian='".$_POST['kodebagian']."'"));
										$sumtri1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri1) as sumjmltri1, sum(tri2) as sumjmltri2, sum(tri3) as sumjmltri3, sum(tri4) as sumjmltri4 FROM orderdokumenpertahun WHERE kdgabungan='".$arraya2['kdgabungan']."' and tahun='".$arraya2['tahun']."'");
										$sumarraytri1=mysqli_fetch_array($sumtri1);
											$jmltri1=$sumarraytri1['sumjmltri1'];
											$jmltri2=$sumarraytri1['sumjmltri2'];
											$jmltri3=$sumarraytri1['sumjmltri3'];
											$jmltri4=$sumarraytri1['sumjmltri4'];
											$jmltri5=$jmltri1+$jmltri2+$jmltri3+$jmltri4;

										$sumjmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga, jenisbelanja FROM rekaprinciana2 WHERE tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and tglvalidasi between '$tgldari' and '$tglsampai' and kdgabungan='".$arraya2['kdgabungan']."' and kodebagian='".$_POST['kodebagian']."' and jenisbelanja='3'");
										$sumarrayjmlharga=mysqli_fetch_array($sumjmlharga);
											$jmlhargatotal=$sumarrayjmlharga['sumjmlharga'];
											$persen=round(($jmlhargatotal/$jmltri4)*100,2);

										$sumjmlharga2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga2, jenisbelanja FROM rekaprinciana2 WHERE tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and tglvalidasi between '$tgldari' and '$tglsampai' and kdgabungan='".$arraya2['kdgabungan']."' and kodebagian='".$_POST['kodebagian']."' and jenisbelanja between '1' and '2'");
										$sumarrayjmlharga2=mysqli_fetch_array($sumjmlharga2);
											$jmlhargatotal2=$sumarrayjmlharga2['sumjmlharga2'];
											$jmlhargagabungan=$jmlhargatotal+$jmlhargatotal2-$carists['uang'];
										?>
										<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
											<td align="center"><?php echo $no;?></td>
											<td><?php echo $arraya2['kdgabungan'];?></td>
											<td><?php echo $arraya2['belanja'];?></td>
											<td align="right"><?php echo rupiah2($jmltri5);?></td>
                                            <td align="right"><?php echo rupiah2($jmlhargatotal);?></td>
                                            <td align="right"><?php echo rupiah2($jmlhargatotal2);?></td>
                                            <td align="right"><?php echo rupiah2($carists['uang']);?></td>

											<td align="right"><?php echo rupiah2($jmlhargagabungan);?></td>
											<td align="left"><i><div style="text-align:right"><?php echo rupiah2($jmltri5-$jmlhargagabungan);?></div></i></td>
										</tr>
								<?php  $no++;} ?>
		<?php
		$jmlsts=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(uang) as jmluang FROM cariuangsts2 where tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and tglvalidasi between '$tgldari' and '$tglsampai' and kdsubkegiatan='".$_POST['kdsubkegiatan']."' and kodebagian='".$_POST['kodebagian']."'");
				$sumarraytri1sts=mysqli_fetch_array($jmlsts);
				$jmltri1sts=$sumarraytri1sts['jmluang'];

		$sumtri1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri1) as sumjmltri1, sum(tri2) as sumjmltri2, sum(tri3) as sumjmltri3, sum(tri4) as sumjmltri4 FROM orderdokumenpertahun WHERE kdsubkegiatan='".$_POST['kdsubkegiatan']."' and tahun='".$_POST['tahun']."'");
			$sumarraytri1=mysqli_fetch_array($sumtri1);
				$jmltri1=$sumarraytri1['sumjmltri1'];
				$jmltri2=$sumarraytri1['sumjmltri2'];
				$jmltri3=$sumarraytri1['sumjmltri3'];
				$jmltri4=$sumarraytri1['sumjmltri4'];
				$jmltri5=$jmltri1+$jmltri2+$jmltri3+$jmltri4;
											
			$sumjmlharga3=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga3 FROM rekaprinciana2 WHERE tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and tglvalidasi between '$tgldari' and '$tglsampai' and kdsubkegiatan='".$_POST['kdsubkegiatan']."' and jenisbelanja='3' and kodebagian='".$_POST['kodebagian']."'");
			$sumarrayjmlharga3=mysqli_fetch_array($sumjmlharga3);
				$jmlhargatotal3=$sumarrayjmlharga3['sumjmlharga3'];

			$sumjmlharga1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga1 FROM rekaprinciana2 WHERE tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and tglvalidasi between '$tgldari' and '$tglsampai' and kdsubkegiatan='".$_POST['kdsubkegiatan']."' and jenisbelanja between '1' and '2' and kodebagian='".$_POST['kodebagian']."'");
			$sumarrayjmlharga1=mysqli_fetch_array($sumjmlharga1);
				$jmlhargatotal1=$sumarrayjmlharga1['sumjmlharga1'];
					$persen1=$jmlhargatotal3+$jmlhargatotal1-$jmltri1sts;
					$persen=round(($persen1/$jmltri5)*100,2);
					$jmlrealisasi=$jmlhargatotal3+$jmlhargatotal1-$jmltri1sts;
		?>                        
									<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
										<td align="center"></td>
										<td></td>
										<td align="center"><b>JUMLAH</b></td>
										<td align="right"><?php echo rupiah2($jmltri5);?></td>
                                        <td align="right"><?php echo rupiah2($jmlhargatotal3);?></td>
                                        <td align="right"><?php echo rupiah2($jmlhargatotal1);?></td>
                                        <td align="right"><?php echo rupiah2($jmltri1sts);?></td>

                                        <td align="right"><?php echo rupiah2($jmlrealisasi);?><br><b><?php echo $persen;?> %</b></td>
                                        <td align="left"><i><div style="text-align:right"><?php echo rupiah2($jmltri5-($jmlhargatotal3+$jmlhargatotal1-$jmltri1sts));?></div></i></td>
									</tr>
							</table><br />

					<?php $ttd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where tglvalidasi between '$tgldari' and '$tglsampai' order by tglvalidasi desc limit 1"));
							$tahun=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_tahun where nourut='".$ttd['ttd']."'"));
					?>
							<table cellspacing="0"  cellpadding="0" border="0" width="100%">
									<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
										<td align="center" width="50%">Mengetahui</td>
										<td align="center" width="50%">BREBES, ____________________ <?php echo $_POST['tahun'];?></td>
									</tr>
									<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
										<td align="center" width="50%" style="line-height:1.5; padding-bottom:6%">Pengguna Anggaran</td>
										<td align="center" width="50%" style="line-height:1.5; padding-bottom:6%">PPTK</td>
									</tr>
									<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
										<td align="center" width="50%"><u><?php echo $tahun['namapa'];?></u></td>
										<td align="center" width="50%"><u></u></td>
									</tr>            
									<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
										<td align="center" width="50%">NIP. <?php echo $tahun['nippa'];?></td>
										<td align="center" width="50%">NIP. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
									</tr>
							</table>
<?php }elseif($kdkegiatan!="" && $kdsubkegiatan!="" && $_POST['status']=='Draft'){ ?>
					<table cellspacing="0"  cellpadding="0" border="0" width="100%">
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td rowspan="4" width="10%"><img src="lambang3.png"></td>
											<td align="center" width="90%"><b>PEMERINTAH KABUPATEN BREBES</b></td>
										</tr>  
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td align="center" width="100%"><b>BADAN PENDAPATAN DAERAH</b></td>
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
		//echo 'Draft';						
				$no=1;
					$dataa2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from orderdokumenpertahun where tahun='".$_POST['tahun']."' and kdsubkegiatan='".$_POST['kdsubkegiatan']."' order by kdbelanja");
					?>
							<table id="myTable" class="table2excel" cellspacing="0"  cellpadding="5" border="1"  width="100%">
								<thead>
									<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
										<th align="center" rowspan="2">NO</th>
										<th align="center" rowspan="2">KODE REKENING</th>
										<th align="center" rowspan="2">URAIAN</th>
										<th align="center" rowspan="2">PAGU ANGGARAN</th>
										<th align="center" colspan="2">REALISASI KEGIATAN</th>
										<th align="center" rowspan="2">NOMINAL DRAFT</th>
										<th align="center" rowspan="2">JUMLAH REALISASI + <BR>NOMINAL DRAFT</th>
										<th align="center" rowspan="2">SISA PAGU ANGGARAN</th>
									</tr>
									<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
										<th align="center" width="10%">GU</th>
										<th align="center" width="10%">LS</th>
									</tr>
								</thead>    
								<?php while($arraya2=mysqli_fetch_array($dataa2)){
										$sumtri1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri1) as sumjmltri1, sum(tri2) as sumjmltri2, sum(tri3) as sumjmltri3, sum(tri4) as sumjmltri4 FROM orderdokumenpertahun WHERE kdgabungan='".$arraya2['kdgabungan']."' and tahun='".$arraya2['tahun']."'");
										$sumarraytri1=mysqli_fetch_array($sumtri1);
											$jmltri1=$sumarraytri1['sumjmltri1'];
											$jmltri2=$sumarraytri1['sumjmltri2'];
											$jmltri3=$sumarraytri1['sumjmltri3'];
											$jmltri4=$sumarraytri1['sumjmltri4'];
											$jmltri5=$jmltri1+$jmltri2+$jmltri3+$jmltri4;

										$sumjmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga, jenisbelanja FROM rekaprinciana2 WHERE tahun='".$_POST['tahun']."' and status='Final' and tglvalidasi between '$tgldari' and '$tglsampai' and kdgabungan='".$arraya2['kdgabungan']."' and kodebagian='".$_POST['kodebagian']."' and jenisbelanja='3'");
										$sumarrayjmlharga=mysqli_fetch_array($sumjmlharga);
											$jmlhargatotal=$sumarrayjmlharga['sumjmlharga'];
											$persen=round(($jmlhargatotal/$jmltri4)*100,2);

										$sumjmlharga1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga1, jenisbelanja FROM rekaprinciana2 WHERE tahun='".$_POST['tahun']."' and status='Final' and tglvalidasi between '$tgldari' and '$tglsampai' and kdgabungan='".$arraya2['kdgabungan']."' and kodebagian='".$_POST['kodebagian']."' and jenisbelanja between '1' and '2'");
										$sumarrayjmlharga1=mysqli_fetch_array($sumjmlharga1);
											$jmlhargatotal1=$sumarrayjmlharga1['sumjmlharga1'];

										$sumjmlharga2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga2, jenisbelanja FROM rekaprinciana2 WHERE tahun='".$_POST['tahun']."' and status='Draft' and kdgabungan='".$arraya2['kdgabungan']."' and kodebagian='".$_POST['kodebagian']."'");
										$sumarrayjmlharga2=mysqli_fetch_array($sumjmlharga2);
											$jmlhargatotal2=$sumarrayjmlharga2['sumjmlharga2'];
											$persen=round(($jmlhargatotal/$jmltri4)*100,2);

											$jmlhargatotalplus=$jmlhargatotal+$jmlhargatotal1+$jmlhargatotal2;
										?>
										<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
											<td align="center"><?php echo $no;?></td>
											<td><?php echo $arraya2['kdgabungan'];?></td>
											<td><?php echo $arraya2['belanja'];?></td>
											<td align="right"><?php echo rupiah2($jmltri5);?></td>
												<td align="right"><?php echo rupiah2($jmlhargatotal);?></td>
												<td align="right"><?php echo rupiah2($jmlhargatotal1);?></td>
											<td align="right"><?php echo rupiah2($jmlhargatotal2);?></td>
											<td align="right"><?php echo rupiah2($jmlhargatotalplus);?></td>
											<td align="left"><i><div style="text-align:right"><?php echo rupiah2($jmltri5-$jmlhargatotalplus);?></div></i></td>
										</tr>
								<?php  $no++;} ?>
		<?php
		$sumtri1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(tri1) as sumjmltri1, sum(tri2) as sumjmltri2, sum(tri3) as sumjmltri3, sum(tri4) as sumjmltri4 FROM orderdokumenpertahun WHERE kdsubkegiatan='".$_POST['kdsubkegiatan']."' and tahun='".$_POST['tahun']."'");
			$sumarraytri1=mysqli_fetch_array($sumtri1);
				$jmltri1=$sumarraytri1['sumjmltri1'];
				$jmltri2=$sumarraytri1['sumjmltri2'];
				$jmltri3=$sumarraytri1['sumjmltri3'];
				$jmltri4=$sumarraytri1['sumjmltri4'];
				$jmltri5=$jmltri1+$jmltri2+$jmltri3+$jmltri4;
											
			$sumjmlharga3a=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga3a FROM rekaprinciana2 WHERE tahun='".$_POST['tahun']."' and status='Draft' and kdsubkegiatan='".$_POST['kdsubkegiatan']."' and kodebagian='".$_POST['kodebagian']."'");
			$sumarrayjmlharga3a=mysqli_fetch_array($sumjmlharga3a);
				$jmlhargatotal3a=$sumarrayjmlharga3a['sumjmlharga3a'];

			$sumjmlharga3=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga3 FROM rekaprinciana2 WHERE tahun='".$_POST['tahun']."' and status='Final' and tglvalidasi between '$tgldari' and '$tglsampai' and kdsubkegiatan='".$_POST['kdsubkegiatan']."' and jenisbelanja='3' and kodebagian='".$_POST['kodebagian']."'");
			$sumarrayjmlharga3=mysqli_fetch_array($sumjmlharga3);
				$jmlhargatotal3=$sumarrayjmlharga3['sumjmlharga3'];

			$sumjmlharga1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga1 FROM rekaprinciana2 WHERE tahun='".$_POST['tahun']."' and status='Final' and tglvalidasi between '$tgldari' and '$tglsampai' and kdsubkegiatan='".$_POST['kdsubkegiatan']."' and jenisbelanja between '1' and '2' and kodebagian='".$_POST['kodebagian']."'");
			$sumarrayjmlharga1=mysqli_fetch_array($sumjmlharga1);
				$jmlhargatotal1=$sumarrayjmlharga1['sumjmlharga1'];
					$persen1=$jmlhargatotal3+$jmlhargatotal1+$jmlhargatotal3a;
					$persen=round(($persen1/$jmltri5)*100,2);
					$jmlrealisasi=$jmlhargatotal3+$jmlhargatotal1+$jmlhargatotal3a;
		?>                        
									<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
										<td align="center"></td>
										<td></td>
										<td align="center"><b>JUMLAH</b></td>
										<td align="right"><?php echo rupiah2($jmltri5);?></td>
                                        <td align="right"><?php echo rupiah2($jmlhargatotal3);?></td>
                                        <td align="right"><?php echo rupiah2($jmlhargatotal1);?></td>
                                        <td align="right"><?php echo rupiah2($jmlhargatotal3a);?></td>
                                        <td align="right"><?php echo rupiah2($jmlrealisasi);?><br><b><?php echo $persen;?> %</b></td>
                                        <td align="left"><i><div style="text-align:right"><?php echo rupiah2($jmltri5-($jmlhargatotal3+$jmlhargatotal1+$jmlhargatotal3a));?></div></i></td>
									</tr>
							</table><br />

					<?php $ttd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where tglvalidasi between '$tgldari' and '$tglsampai' order by tglvalidasi desc limit 1"));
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
										<td align="center" width="50%">NIP. </td>
										<td align="center" width="50%">NIP. </td>
									</tr>
							</table>
<?php }?>                            
        <script>
        window.print() 
        </script>
</body>
</html>