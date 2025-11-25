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
ini_set('max_execution_time',300);
$jenisgu=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_peruntukan where nourut='".$_POST['peruntukan']."'"));
$bidang=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_bagian where kodebagian='".$_POST['kodebagian']."'"));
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
                                  	<td align="center" width="100%"><b><i>REKAPITULASI SPJ <?php echo $jenisgu['peruntukan'];?> BIDANG <?php echo ucwords(strtoupper($bidang['bagian']));?> STATUS : <?php echo ucwords(strtoupper($_POST['status']));?></i></b></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%"><b>TAHUN <?php echo $_POST['tahun'];?></b></td>
                                </tr>    
            </table><br />                            
<?php			
				
		$no=1;
			$dataa2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from jenisgu where tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and peruntukan='".$_POST['peruntukan']."' and kodebagian='".$_POST['kodebagian']."' group by kdgabungan");
			?>
                	<table cellspacing="0"  cellpadding="5" border="1"  width="100%">
                    	<thead>
                    		<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                            	<th align="center" rowspan="2">No</th>
                            	<th align="center" rowspan="2">Kode Rekening</th>
                            	<th align="center" rowspan="2">Penerima</th>
                            	<th align="center" rowspan="2">Uraian</th>
                            	<th align="center" colspan="2">Bukti</th>
                            	<th align="center" rowspan="2"></th>
                            	<th align="center" rowspan="2">Jumlah</th>
                            	<th align="center" colspan="5">Pajak Yang Dipungut</th>
                            </tr>
                    		<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                            	<th align="center">Tanggal</th>
                            	<th align="center">Nomor A2</th>
                            	<th align="center">PPN</th>
                            	<th align="center">PPH 21</th>
                            	<th align="center">PPH 22</th>
                            	<th align="center">PPH 23</th>
                            	<th align="center">PPH PS 4 AYAT 2</th>
                            </tr>
                        </thead>    
						<?php while($arraya2=mysqli_fetch_array($dataa2)){
							$sumjmlgabungan=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlgab FROM jenisgu WHERE kdgabungan='".$arraya2['kdgabungan']."' and tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and peruntukan='".$_POST['peruntukan']."' and kodebagian='".$_POST['kodebagian']."'");
								$sumarraygabungan=mysqli_fetch_array($sumjmlgabungan);
									$jmlgabungan=$sumarraygabungan['sumjmlgab'];
							
							?>
                    		<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                            	<td align="center" valign="top"><?php echo $no;?></td>
                            	<td colspan="6"><b><?php echo ucwords(strtoupper($arraya2['belanja']));?></b></td>
                            	<td align="right"><b><?php echo rupiah2($jmlgabungan);?></b></td>
                            	<td colspan="5"></td>
                            </tr>

							<?php $noo=1;//5.03.01.2.02.01                            
							$dataa3=mysqli_query($GLOBALS["___mysqli_ston"], "select * from jenisgu where kdgabungan='".$arraya2['kdgabungan']."' and tahun='".$_POST['tahun']."' and status='".$_POST['status']."' and peruntukan='".$_POST['peruntukan']."' and kodebagian='".$_POST['kodebagian']."' order by kdgabungan, nourut");
                                while($arraya3=mysqli_fetch_array($dataa3)){
									$jenisbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenisbelanja where nourut='".$arraya3['jenisbelanja']."'"));
									$noa2=$arraya3['nomora2'].'/'.$jenisbelanja['keterangan'].'/'.$arraya3['kodebagian'].'/'.$arraya3['tahun'];

									$sumjmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga FROM jenisgu WHERE kodegabungana2='".$arraya3['kodegabungana2']."' and kdgabungan='".$arraya3['kdgabungan']."'");
										$sumarray=mysqli_fetch_array($sumjmlharga);
											$jmlharga=$sumarray['sumjmlharga'];
									$sumppn=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(ppn) as sumppn FROM jenisgu WHERE kodegabungana2='".$arraya3['kodegabungana2']."' and kdgabungan='".$arraya3['kdgabungan']."'");
										$sumarrayppn=mysqli_fetch_array($sumppn);
											$jmlppn=$sumarrayppn['sumppn'];
											
									$sumpph21=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(pph) as sumpph21 FROM jenisgu WHERE jenispph='1' and kodegabungana2='".$arraya3['kodegabungana2']."' and kdgabungan='".$arraya3['kdgabungan']."'");
										$sumarraypph21=mysqli_fetch_array($sumpph21);
											$jmlpph21=$sumarraypph21['sumpph21'];
									$sumpph22=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(pph) as sumpph22 FROM jenisgu WHERE jenispph='2' and kodegabungana2='".$arraya3['kodegabungana2']."' and kdgabungan='".$arraya3['kdgabungan']."'");
										$sumarraypph22=mysqli_fetch_array($sumpph22);
											$jmlpph22=$sumarraypph22['sumpph22'];
									$sumpph23=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(pph) as sumpph23 FROM jenisgu WHERE jenispph='3' and kodegabungana2='".$arraya3['kodegabungana2']."' and kdgabungan='".$arraya3['kdgabungan']."'");
										$sumarraypph23=mysqli_fetch_array($sumpph23);
											$jmlpph23=$sumarraypph23['sumpph23'];
									$sumpph24=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(pph) as sumpph24 FROM jenisgu WHERE jenispph='4' and kodegabungana2='".$arraya3['kodegabungana2']."' and kdgabungan='".$arraya3['kdgabungan']."'");
										$sumarraypph24=mysqli_fetch_array($sumpph24);
											$jmlpph24=$sumarraypph24['sumpph24'];
									?>
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                    <td></td>
                                    <td valign="top"><?php echo substr($arraya3['kdgabungan'],0,16);?><br><?php echo substr($arraya3['kdgabungan'],16,17);?></td>
                                    <td valign="top"><?php echo $arraya3['penerima'];?></td>
                                    <td valign="top"><?php echo $arraya3['keperluan'];?></td>
                                    <td valign="top"><?php echo tgl_indonesia($arraya3['tglvalidasi']);?></td>
                                    <td valign="top"><?php echo $noa2;?></td>

                                    <td align="right" valign="top"><?php echo rupiah2($jmlharga);?></td>
                                    <td align="right" valign="top"></td>
                                    <td align="right" valign="top"><?php echo rupiah2($jmlppn);?></td>
                                    <td align="right" valign="top"><?php echo rupiah2($jmlpph21);?></td>
                                    <td align="right" valign="top"><?php echo rupiah2($jmlpph22);?></td>
                                    <td align="right" valign="top"><?php echo rupiah2($jmlpph23);?></td>
                                    <td align="right" valign="top"><?php echo rupiah2($jmlpph24);?></td>
                                </tr>
                            <?php $noo++;}?>                            
        				<?php  $no++;} ?>
<?php
			$sumjmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga FROM rekaprinciana2 where tahun='".$_POST['tahun']."' and peruntukan='".$_POST['peruntukan']."' and status='".$_POST['status']."' and kodebagian='".$_POST['kodebagian']."'");
				$sumarray=mysqli_fetch_array($sumjmlharga);
					$jmlharga=$sumarray['sumjmlharga'];
			$sumppn=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(ppn) as sumppn FROM rekaprinciana2 where tahun='".$_POST['tahun']."' and peruntukan='".$_POST['peruntukan']."' and status='".$_POST['status']."' and kodebagian='".$_POST['kodebagian']."'");
				$sumarrayppn=mysqli_fetch_array($sumppn);
					$jmlppn=$sumarrayppn['sumppn'];
					
			$sumpph21=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(pph) as sumpph21 FROM rekaprinciana2 WHERE jenispph='1' and tahun='".$_POST['tahun']."' and peruntukan='".$_POST['peruntukan']."' and status='".$_POST['status']."' and kodebagian='".$_POST['kodebagian']."'");
				$sumarraypph21=mysqli_fetch_array($sumpph21);
					$jmlpph21=$sumarraypph21['sumpph21'];
			$sumpph22=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(pph) as sumpph22 FROM rekaprinciana2 WHERE jenispph='2' and tahun='".$_POST['tahun']."' and peruntukan='".$_POST['peruntukan']."' and status='".$_POST['status']."' and kodebagian='".$_POST['kodebagian']."'");
				$sumarraypph22=mysqli_fetch_array($sumpph22);
					$jmlpph22=$sumarraypph22['sumpph22'];
			$sumpph23=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(pph) as sumpph23 FROM rekaprinciana2 WHERE jenispph='3' and  tahun='".$_POST['tahun']."' and peruntukan='".$_POST['peruntukan']."' and status='".$_POST['status']."' and kodebagian='".$_POST['kodebagian']."'");
				$sumarraypph23=mysqli_fetch_array($sumpph23);
					$jmlpph23=$sumarraypph23['sumpph23'];
			$sumpph24=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(pph) as sumpph24 FROM rekaprinciana2 WHERE jenispph='4' and  tahun='".$_POST['tahun']."' and peruntukan='".$_POST['peruntukan']."' and status='".$_POST['status']."' and kodebagian='".$_POST['kodebagian']."'");
				$sumarraypph24=mysqli_fetch_array($sumpph24);
					$jmlpph24=$sumarraypph24['sumpph24'];
						$selisihhasil=$jmlharga-$jmlppn-$jmlpph21-$jmlpph22-$jmlpph23-$jmlpph24;
?>                        
                            <tr style="font-size:9px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center"></td>
                                <td></td>
                                <td></td>
                                <td align="center">JUMLAH</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td align="right"><b><?php echo rupiah2($jmlharga);?></b></td>
                                <td align="right"><b><?php echo rupiah2($jmlppn);?></b></td>
                                <td align="right"><b><?php echo rupiah2($jmlpph21);?></b></td>
                                <td align="right"><b><?php echo rupiah2($jmlpph22);?></b></td>
                                <td align="right"><b><?php echo rupiah2($jmlpph23);?></b></td>
                                <td align="right"><b><?php echo rupiah2($jmlpph24);?></b></td>
                            </tr>
					</table><br />
                	<table cellspacing="0"  cellpadding="0" border="0"  width="100%">
                            <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                <td width="14%">NILAI</td>
                                <td width="1%">:</td>
                                <td width="3%">Rp</td>
                                <td align="right" width="10%"><?php echo rupiah2($jmlharga);?></td>
                                <td width="72%"></td>
                            </tr>    
                            <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                <td width="14%">PPN</td>
                                <td width="1%">:</td>
                                <td width="3%">Rp</td>
                                <td align="right" width="10%"><?php echo rupiah2($jmlppn);?></td>
                                <td width="72%"></td>
                            </tr>    
                            <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                <td width="14%">PPH PS.21</td>
                                <td width="1%">:</td>
                                <td width="3%">Rp</td>
                                <td align="right" width="10%"><?php echo rupiah2($jmlpph21);?></td>
                                <td width="72%"></td>
                            </tr>    
                            <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                <td width="14%">PPH PS.22</td>
                                <td width="1%">:</td>
                                <td width="3%">Rp</td>
                                <td align="right" width="10%"><?php echo rupiah2($jmlpph22);?></td>
                                <td width="72%"></td>
                            <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                <td width="14%">PPH PS.23</td>
                                <td width="1%">:</td>
                                <td width="3%">Rp</td>
                                <td align="right" width="10%"><?php echo rupiah2($jmlpph23);?></td>
                                <td width="72%"></td>
                            <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                <td width="14%">PPH PS.4 AYAT 2</td>
                                <td width="1%">:</td>
                                <td width="3%">Rp</td>
                                <td align="right" width="10%"><?php echo rupiah2($jmlpph24);?></td>
                                <td width="72%"></td>
                            </tr>
                            <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                <td width="14%"><hr size="1px" color="#CCCCCC"></td>
                                <td width="1%"><hr size="1px" color="#CCCCCC"></td>
                                <td width="3%"><hr size="1px" color="#CCCCCC"></td>
                                <td align="right" width="10%"><hr size="1px" color="#CCCCCC"></td>
                                <td width="72%"></td>
                            </tr>    
                            <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                <td width="14%">JUMLAH</td>
                                <td width="1%">:</td>
                                <td width="3%">Rp</td>
                                <td align="right" width="10%"><?php echo rupiah2($selisihhasil);?></td>
                                <td width="72%"></td>
                            </tr>
					</table><br /><br />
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
        <script>
        window.print() 
        </script>
</body>
</html>