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
				filename: "KartuKendaliPerBelanja",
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
$kdbelanja=$_POST['kdbelanja'];
$tahun=$_POST['tahun'];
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
		$carikdbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM orderdokumenpertahun where kdkegiatan='".$_POST['kdkegiatan']."' and kdsubkegiatan='".$_POST['kdsubkegiatan']."' and kdbelanja='".$_POST['kdbelanja']."' and tahun='".$_POST['tahun']."'"));
		$pagu=$carikdbelanja['tri1']+$carikdbelanja['tri2']+$carikdbelanja['tri3']+$carikdbelanja['tri4'];
		
if($_POST['status']=='Final'){
?>		
					<table cellspacing="0"  cellpadding="0" border="0" width="100%">
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td rowspan="4" width="10%"><img src="lambang3.png"></td>
											<td align="center" width="90%"><b>PEMERINTAH KABUPATEN BREBES</b></td>
										</tr>  
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td align="center" width="100%"><b>BADAN PENDAPATAN DAERAH</b></td>
										</tr>  
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td align="center" width="100%"><b><i>RINCIAN KARTU KENDALI PER BELANJA STATUS : <?php echo ucwords(strtoupper($_POST['status']));?></i></b></td>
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
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="10%"><b>Nama Rekening</b></td>
											<td width="2%">:</td>
											<td width="10%"><?php echo $kdbelanja;?></td>
											<td width="68%"><?php echo $carikdbelanja['belanja'];?></td>
										</tr>  
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="10%"><b>Pagu Anggaran</b></td>
											<td width="2%">:</td>
											<td width="10%" style="text-align:right"><strong><?php echo rupiah2($pagu);?></strong></td>
											<td width="68%"></td>
										</tr>  
					</table><br />                            
		<?php			
						
				$no=1;
					$dataa2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from rekaprinciana2 where tahun='".$_POST['tahun']."' and kdgabungan='".$carikdbelanja['kdgabungan']."' and status='".$_POST['status']."' order by nomora2");
					?>
							<table id="myTable" class="table2excel" cellspacing="0"  cellpadding="5" border="1"  width="100%">
								<thead>
									<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
										<th align="center" rowspan="2">NO</th>
										<th align="center" rowspan="2" width="7%">TANGGAL</th>
										<th align="center" rowspan="2" width="10%">NO. SP2D</th>
										<th align="center" rowspan="2">URAIAN</th>
										<th align="center" colspan="2">REALISASI KEGIATAN (SP2D)</th>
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
										$carists=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM cariuangsts2 where tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and tglvalidasi between '$tgldari' and '$tglsampai' and kodegabungana2='".$arraya2['kodegabungana2']."'"));									
										$jenisbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenisbelanja where nourut='".$arraya2['jenisbelanja']."'"));
										$sumjmlharga=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM rekaprinciana2 WHERE tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and tglvalidasi between '$tgldari' and '$tglsampai' and kodegabungana2='".$arraya2['kodegabungana2']."' and jenisbelanja='3' order by nomora2"));
										//$sumarrayjmlharga=mysqli_fetch_array($sumjmlharga);
											//$jmlhargatotal=$sumarrayjmlharga['sumjmlharga'];
											//$persen=round(($jmlhargatotal/$jmltri4)*100,2);

										$sumjmlharga2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM rekaprinciana2 WHERE tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and tglvalidasi between '$tgldari' and '$tglsampai' and kodegabungana2='".$arraya2['kodegabungana2']."' and jenisbelanja between '1' and '2' order by nomora2"));
										//$sumarrayjmlharga2=mysqli_fetch_array($sumjmlharga2);
											//$jmlhargatotal2=$sumarrayjmlharga2['sumjmlharga2'];
											//$jmlhargagabungan=$jmlhargatotal+$jmlhargatotal2;
										?>
										<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
											<td align="center"><?php echo $no;?></td>
											<td><?php echo tgl_indonesia2($arraya2['tglvalidasi']);?></td>
											<td><?php echo $arraya2['nomora2'];?>/<?php echo $jenisbelanja['keterangan'];?>/<?php echo $arraya2['kodebagian'];?>/<?php echo $arraya2['tahun'];?></td>
                                            <td><?php echo $arraya2['keperluan'];?></td>
                                            <td align="right"><?php echo rupiah2($sumjmlharga['jmlharga']);?></td>
                                            <td align="right"><?php echo rupiah2($sumjmlharga2['jmlharga']);?></td>
                                            <td align="right"><?php echo rupiah2($carists['uang']);?></td>
           									<td align="right"><?php echo rupiah2($sumjmlharga['jmlharga']+$sumjmlharga2['jmlharga']-$carists['uang']);?></td>
											<td align="left"><i><div style="text-align:right"></div></i></td>
										</tr>
								<?php  $no++;} ?>
		<?php
			$jmlsts=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(uang) as jmluang FROM cariuangsts2 where tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and tglvalidasi between '$tgldari' and '$tglsampai' and kdgabungan='".$carikdbelanja['kdgabungan']."'");
				$sumarraytri1sts=mysqli_fetch_array($jmlsts);
				$jmltri1sts=$sumarraytri1sts['jmluang'];
															
			$sumjmlharga3=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga3 FROM rekaprinciana2 WHERE tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and tglvalidasi between '$tgldari' and '$tglsampai' and kdgabungan='".$carikdbelanja['kdgabungan']."' and jenisbelanja='3'");
			$sumarrayjmlharga3=mysqli_fetch_array($sumjmlharga3);
				$jmlhargatotal3=$sumarrayjmlharga3['sumjmlharga3'];

			$sumjmlharga1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga1 FROM rekaprinciana2 WHERE tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and tglvalidasi between '$tgldari' and '$tglsampai' and kdgabungan='".$carikdbelanja['kdgabungan']."' and jenisbelanja between '1' and '2'");
			$sumarrayjmlharga1=mysqli_fetch_array($sumjmlharga1);
				$jmlhargatotal1=$sumarrayjmlharga1['sumjmlharga1'];
					$persen1=$jmlhargatotal3+$jmlhargatotal1-$jmltri1sts;
					$persen=round(($persen1/$pagu)*100,2);
					$jmlrealisasi=$pagu-($jmlhargatotal3+$jmlhargatotal1-$jmltri1sts);
		?>                        
									<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
										<td align="right" colspan="4"><b>JUMLAH</b></td>
                                        <td align="right"><?php echo rupiah2($jmlhargatotal3);?></td>
                                        <td align="right"><?php echo rupiah2($jmlhargatotal1);?></td>
                                        <td align="right"><?php echo rupiah2($jmltri1sts);?></td>

                                        <td align="right"><?php echo rupiah2($jmlhargatotal3+$jmlhargatotal1-$jmltri1sts);?><br><b><?php echo $persen;?> %</b></td>
                                        <td align="right"><?php echo rupiah2($jmlrealisasi);?></td>
                                        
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
										<td align="center" width="50%">NIP. <?php echo $tahun['nippa'];?></td>
										<td align="center" width="50%">NIP. <?php echo $tahun['nipbendahara'];?></td>
									</tr>
							</table>
<?php }else{?>
<?php
			$sumjmlharga3Z=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga3 FROM rekaprinciana2 WHERE tahun='".$_POST['tahun']."' and status='Final' and tglvalidasi between '$tgldari' and '$tglsampai' and kdgabungan='".$carikdbelanja['kdgabungan']."' and jenisbelanja='3'");
			$sumarrayjmlharga3Z=mysqli_fetch_array($sumjmlharga3Z);
				$jmlhargatotal3Z=$sumarrayjmlharga3Z['sumjmlharga3'];

			$sumjmlharga1Z=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga1 FROM rekaprinciana2 WHERE tahun='".$_POST['tahun']."' and status='Final' and tglvalidasi between '$tgldari' and '$tglsampai' and kdgabungan='".$carikdbelanja['kdgabungan']."' and jenisbelanja between '1' and '2'");
			$sumarrayjmlharga1Z=mysqli_fetch_array($sumjmlharga1Z);
				$jmlhargatotal1Z=$sumarrayjmlharga1Z['sumjmlharga1'];
				$pagu2=$jmlhargatotal3Z+$jmlhargatotal1Z;
?>				
					<table cellspacing="0"  cellpadding="0" border="0" width="100%">
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td rowspan="4" width="10%"><img src="lambang3.png"></td>
											<td align="center" width="90%"><b>PEMERINTAH KABUPATEN BREBES</b></td>
										</tr>  
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td align="center" width="100%"><b>BADAN PENDAPATAN DAERAH</b></td>
										</tr>  
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td align="center" width="100%"><b><i>RINCIAN KARTU KENDALI PER BELANJA STATUS : <?php echo ucwords(strtoupper($_POST['status']));?></i></b></td>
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
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="10%"><b>Nama Rekening</b></td>
											<td width="2%">:</td>
											<td width="10%"><?php echo $kdbelanja;?></td>
											<td width="68%"><?php echo $carikdbelanja['belanja'];?></td>
										</tr>  
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="10%"><b>Pagu Anggaran</b></td>
											<td width="2%">:</td>
											<td width="10%" style="text-align:right"><strong><?php echo rupiah2($pagu);?></strong></td>
											<td width="68%"></td>
										</tr>  
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="10%"><b>Jumlah Realisasi</b></td>
											<td width="2%">:</td>
											<td width="10%" style="text-align:right"><strong><?php echo rupiah2($pagu2);?></strong></td>
											<td width="68%"></td>
										</tr>  
					</table><br />                            
		<?php			
						
				$no=1;
					$dataa2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from rekaprinciana2 where tahun='".$_POST['tahun']."' and kdgabungan='".$carikdbelanja['kdgabungan']."' and status='".$_POST['status']."' order by nomora2");
					?>
							<table id="myTable" class="table2excel" cellspacing="0"  cellpadding="5" border="1"  width="100%">
								<thead>
									<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
										<th align="center" rowspan="2">NO</th>
										<th align="center" rowspan="2" width="7%">TANGGAL</th>
										<th align="center" rowspan="2" width="10%">NO. SP2D</th>
										<th align="center" rowspan="2">URAIAN</th>
										<th align="center" colspan="2">NOMINAL DRAFT</th>
										<th align="center" rowspan="2">JUMLAH REALISASI + DRAFT</th>
										<th align="center" rowspan="2">SISA PAGU ANGGARAN</th>
									</tr>
									<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
										<th align="center" width="10%">GU</th>
										<th align="center" width="10%">LS</th>
									</tr>
								</thead>    
								<?php while($arraya2=mysqli_fetch_array($dataa2)){
										$jenisbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenisbelanja where nourut='".$arraya2['jenisbelanja']."'"));
										$sumjmlharga=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM rekaprinciana2 WHERE tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and kodegabungana2='".$arraya2['kodegabungana2']."' and jenisbelanja='3' order by nomora2"));
										//$sumarrayjmlharga=mysqli_fetch_array($sumjmlharga);
											//$jmlhargatotal=$sumarrayjmlharga['sumjmlharga'];
											//$persen=round(($jmlhargatotal/$jmltri4)*100,2);

										$sumjmlharga2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM rekaprinciana2 WHERE tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and kodegabungana2='".$arraya2['kodegabungana2']."' and jenisbelanja between '1' and '2' order by nomora2"));
										//$sumarrayjmlharga2=mysqli_fetch_array($sumjmlharga2);
											//$jmlhargatotal2=$sumarrayjmlharga2['sumjmlharga2'];
											//$jmlhargagabungan=$jmlhargatotal+$jmlhargatotal2;
										?>
										<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
											<td align="center"><?php echo $no;?></td>
											<td><?php echo tgl_indonesia2($arraya2['tglvalidasi']);?></td>
											<td><?php echo $arraya2['nomora2'];?>/<?php echo $jenisbelanja['keterangan'];?>/<?php echo $arraya2['kodebagian'];?>/<?php echo $arraya2['tahun'];?></td>
                                            <td><?php echo $arraya2['keperluan'];?></td>
                                            <td align="right"><?php echo rupiah2($sumjmlharga['jmlharga']);?></td>
                                            <td align="right"><?php echo rupiah2($sumjmlharga2['jmlharga']);?></td>
           
											<td align="left"><i><div style="text-align:right"></div></i></td>
											<td align="left"><i><div style="text-align:right"></div></i></td>
										</tr>
								<?php  $no++;} ?>
		<?php
											
			$sumjmlharga3=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga3 FROM rekaprinciana2 WHERE tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and kdgabungan='".$carikdbelanja['kdgabungan']."' and jenisbelanja='3'");
			$sumarrayjmlharga3=mysqli_fetch_array($sumjmlharga3);
				$jmlhargatotal3=$sumarrayjmlharga3['sumjmlharga3'];

			$sumjmlharga1=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga1 FROM rekaprinciana2 WHERE tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and kdgabungan='".$carikdbelanja['kdgabungan']."' and jenisbelanja between '1' and '2'");
			$sumarrayjmlharga1=mysqli_fetch_array($sumjmlharga1);
				$jmlhargatotal1=$sumarrayjmlharga1['sumjmlharga1'];
					$persen1=$jmlhargatotal3+$jmlhargatotal1;
					$persen=round((($pagu2+$jmlhargatotal3+$jmlhargatotal1)/$pagu)*100,2);
					$jmlrealisasi=$pagu-($pagu2+$jmlhargatotal3+$jmlhargatotal1);
					
		?>                        
									<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
										<td align="right" colspan="4"><b>JUMLAH</b></td>
                                        <td align="right"><?php echo rupiah2($jmlhargatotal3);?></td>
                                        <td align="right"><?php echo rupiah2($jmlhargatotal1);?></td>
                                        <td align="right"><?php echo rupiah2($pagu2+$jmlhargatotal3+$jmlhargatotal1);?><br><b><?php echo $persen;?> %</b></td>
                                        <td align="right"><?php echo rupiah2($jmlrealisasi);?></td>
                                        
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