<?php
//print_r($_POST);
include('koneksi.php');
include('fungsi.php');
$jenisgu=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_peruntukan where nourut='".$_POST['peruntukan']."'"));
?>
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                	<td rowspan="4" width="10%"><img src="lambang3.png"></td>
                                  	<td align="center" width="90%"><b>PEMERINTAH KABUPATEN BREBES</b></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%"><b>BADAN KEPEGAWAIAN DAN PENGEMBANGAN SDM DAERAH</b></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%"><b><i>REKAPITULASI SPJ <?php echo $jenisgu['peruntukan'];?></i></b></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%"><b>TAHUN <?php echo $_POST['tahun'];?></b></td>
            </table><br />                            
<?php			
				
		$no=1;
			$dataa2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where tahun='".$_POST['tahun']."' and status='Final Eksekusi' and peruntukan='".$_POST['peruntukan']."' order by tglvalidasi");
			?>
                	<table cellspacing="0"  cellpadding="5" border="1"  width="100%">
                    	<thead>
                    		<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                            	<th align="center">No</th>
                            	<th align="center" width="10%">Tanggal</th>
                            	<th align="center">Nomor A2</th>
                            	<th align="center">Uraian</th>
                            	<th align="center">Nilai</th>
                            	<th align="center">PPN</th>
                            	<th align="center">PPH 21</th>
                            	<th align="center">PPH 22</th>
                            	<th align="center">PPH 23</th>
                            	<th align="center">PPH PS 4 AYAT 2</th>
                            </tr>
                        </thead>    
						<?php while($arraya2=mysqli_fetch_array($dataa2)){
							$jenisbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenisbelanja where nourut='".$arraya2['jenisbelanja']."'"));
							$noa2=$arraya2['nomora2'].'/'.$jenisbelanja['keterangan'].'/'.$arraya2['kodebagian'].'/'.$arraya2['tahun'];
							
							$sumjmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga FROM tb_rinciana2 WHERE kodegabungana2='".$arraya2['kodegabungana2']."'");
								$sumarray=mysqli_fetch_array($sumjmlharga);
									$jmlharga=$sumarray['sumjmlharga'];
							$sumppn=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(ppn) as sumppn FROM tb_rinciana2 WHERE kodegabungana2='".$arraya2['kodegabungana2']."'");
								$sumarrayppn=mysqli_fetch_array($sumppn);
									$jmlppn=$sumarrayppn['sumppn'];
									
							$sumpph21=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(pph) as sumpph21 FROM tb_rinciana2 WHERE jenispph='1' and kodegabungana2='".$arraya2['kodegabungana2']."'");
								$sumarraypph21=mysqli_fetch_array($sumpph21);
									$jmlpph21=$sumarraypph21['sumpph21'];
							$sumpph22=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(pph) as sumpph22 FROM tb_rinciana2 WHERE jenispph='2' and kodegabungana2='".$arraya2['kodegabungana2']."'");
								$sumarraypph22=mysqli_fetch_array($sumpph22);
									$jmlpph22=$sumarraypph22['sumpph22'];
							$sumpph23=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(pph) as sumpph23 FROM tb_rinciana2 WHERE jenispph='3' and kodegabungana2='".$arraya2['kodegabungana2']."'");
								$sumarraypph23=mysqli_fetch_array($sumpph23);
									$jmlpph23=$sumarraypph23['sumpph23'];
							$sumpph24=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(pph) as sumpph24 FROM tb_rinciana2 WHERE jenispph='4' and kodegabungana2='".$arraya2['kodegabungana2']."'");
								$sumarraypph24=mysqli_fetch_array($sumpph24);
									$jmlpph24=$sumarraypph24['sumpph24'];
							?>
                            <tr style="font-size:9px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center"><?php echo $no;?></td>
                                <td><?php echo tgl_indonesia2($arraya2['tglvalidasi']);?></td>
                                <td><?php echo $noa2;?></td>
                                <td><?php echo $arraya2['keperluan'];?></td>
                                <td align="right"><?php echo rupiah2($jmlharga);?></td>
                                <td align="right"><?php echo rupiah2($jmlppn);?></td>
                                <td align="right"><?php echo rupiah2($jmlpph21);?></td>
                                <td align="right"><?php echo rupiah2($jmlpph22);?></td>
                                <td align="right"><?php echo rupiah2($jmlpph23);?></td>
                                <td align="right"><?php echo rupiah2($jmlpph24);?></td>
                            </tr>
        				<?php  $no++;} ?>
<?php
			$sumjmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga FROM rekaprinciana2 where tahun='".$_POST['tahun']."' and peruntukan='".$_POST['peruntukan']."' and status='Final Eksekusi'");
				$sumarray=mysqli_fetch_array($sumjmlharga);
					$jmlharga=$sumarray['sumjmlharga'];
			$sumppn=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(ppn) as sumppn FROM rekaprinciana2 tahun='".$_POST['tahun']."' and peruntukan='".$_POST['peruntukan']."' and status='Final Eksekusi'");
				$sumarrayppn=mysqli_fetch_array($sumppn);
					$jmlppn=$sumarrayppn['sumppn'];
					
			$sumpph21=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(pph) as sumpph21 FROM rekaprinciana2 WHERE jenispph='1' and tahun='".$_POST['tahun']."' and peruntukan='".$_POST['peruntukan']."' and status='Final Eksekusi'");
				$sumarraypph21=mysqli_fetch_array($sumpph21);
					$jmlpph21=$sumarraypph21['sumpph21'];
			$sumpph22=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(pph) as sumpph22 FROM rekaprinciana2 WHERE jenispph='2' and tahun='".$_POST['tahun']."' and peruntukan='".$_POST['peruntukan']."' and status='Final Eksekusi'");
				$sumarraypph22=mysqli_fetch_array($sumpph22);
					$jmlpph22=$sumarraypph22['sumpph22'];
			$sumpph23=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(pph) as sumpph23 FROM rekaprinciana2 WHERE jenispph='3' and  tahun='".$_POST['tahun']."' and peruntukan='".$_POST['peruntukan']."' and status='Final Eksekusi'");
				$sumarraypph23=mysqli_fetch_array($sumpph23);
					$jmlpph23=$sumarraypph23['sumpph23'];
			$sumpph24=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(pph) as sumpph24 FROM rekaprinciana2 WHERE jenispph='4' and  tahun='".$_POST['tahun']."' and peruntukan='".$_POST['peruntukan']."' and status='Final Eksekusi'");
				$sumarraypph24=mysqli_fetch_array($sumpph24);
					$jmlpph24=$sumarraypph24['sumpph24'];
						$selisihhasil=$jmlharga-$jmlppn-$jmlpph21-$jmlpph22-$jmlpph23-$jmlpph24;
?>                        
                            <tr style="font-size:9px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center"></td>
                                <td></td>
                                <td></td>
                                <td align="center">JUMLAH</td>
                                <td align="right"><?php echo rupiah2($jmlharga);?></td>
                                <td align="right"><?php echo rupiah2($jmlppn);?></td>
                                <td align="right"><?php echo rupiah2($jmlpph21);?></td>
                                <td align="right"><?php echo rupiah2($jmlpph22);?></td>
                                <td align="right"><?php echo rupiah2($jmlpph23);?></td>
                                <td align="right"><?php echo rupiah2($jmlpph24);?></td>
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
			<?php $ttd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where tglvalidasi between '$tgldari' and '$tglsampai' order by tglvalidasi limit 1"));
					$tahun=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_tahun where nourut='".$ttd['ttd']."' and posisi='Aktif'"));
			?>
            		<table cellspacing="0"  cellpadding="0" border="0" width="100%">
                            <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center" width="50%">Mengetahui</td>
                                <td align="center" width="50%">BREBES, ____________________ <?php echo $_POST['tahun'];?></td>
                            </tr>
                            <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center" width="50%" style="padding-bottom:50">Pengguna Anggaran</td>
                                <td align="center" width="50%" style="padding-bottom:50">Bendahara Pengeluaran</td>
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
