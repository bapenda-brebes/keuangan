<?php
//print_r($_POST);
include('koneksi.php');
include('fungsi.php');
	$tgl=substr($_POST['tgldari3'],0,2);
	$bln=substr($_POST['tgldari3'],3,2);
	$thn=substr($_POST['tgldari3'],6,4);
	$tgldari = $thn."-".$bln."-".$tgl;
	$tgl1=substr($_POST['tglsampai3'],0,2);
	$bln1=substr($_POST['tglsampai3'],3,2);
	$thn1=substr($_POST['tglsampai3'],6,4);
	$tglsampai = $thn1."-".$bln1."-".$tgl1;
?>
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                	<td rowspan="4" width="10%"><img src="lambang3.png"></td>
                                  	<td align="center" width="90%"><b>PEMERINTAH KABUPATEN BREBES</b></td>
                                </tr>  
                                <tr style="font-size:16px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%"><b>BUKU KAS UMUM</b></td>
                                </tr>  
                                <tr style="font-size:16px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%"><b>BENDAHARA PENGELUARAN</b></td>
                                </tr>  
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%"><i>Periode <?php echo tgl_indonesia($tgldari);?> s/d <?php echo tgl_indonesia($tglsampai);?></i></td>
                                </tr>  
            </table><br />                            
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                	<td width="20%"><b>SUB UNIT ORGANISASI</b></td>
                                	<td width="2%">:</td>
                                	<td width="15%">5.03.5.04.00.1</td>
                                	<td width="63%">BADAN KEPEGAWAIAN DAN PENGEMBANGAN SDM DAERAH</td>
                                </tr>  
            </table><br />                            
		
<?php			
				
		$no=2;
			$databku=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_bku where tglvalidasi between '$tgldari' and '$tglsampai' order by tglvalidasi");
			?>
                	<table cellspacing="0"  cellpadding="5" border="1"  width="100%">
                    	<thead>
                    		<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                            	<th align="center">NO</th>
                            	<th align="center" width="10%">TANGGAL</th>
                            	<th align="center">NO. BUKTI</th>
                            	<th align="center">URAIAN</th>
                            	<th align="center">KODE<BR />REKENING</th>
                            	<th align="center">PENERIMAAN</th>
                            	<th align="center">PENGELUARAN</th>
                            	<th align="center">SALDO</th>
                            </tr>
                        </thead>    
							<?php $tbsaldo=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_saldo where tgl2='".$tgldari."'"));
							?>
                            <tr style="font-size:9px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center">1</td>
                                <td><?php echo tgl_indonesia2($tbsaldo['tgl']);?></td>
                                <td></td>
                                <td><?php echo $tbsaldo['uraian'];?></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td align="right"><?php echo rupiah2($tbsaldo['saldo']);?></td>
                            </tr>

						<?php while($arraydatabku=mysqli_fetch_array($databku)){
							?>
                            <tr style="font-size:9px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center"><?php echo $no;?></td>
                                <td><?php echo tgl_indonesia2($arraydatabku['tglvalidasi']);?></td>
                                <td><?php echo $arraydatabku['nomora2'];?></td>
                                <td><?php echo $arraydatabku['keperluan'];?></td>
                                <td></td>
                                <td align="right"><?php echo rupiah2($arraydatabku['terima']);?></td>
                                <td align="right"><?php echo rupiah2($arraydatabku['keluar']);?></td>
                                <td align="right"><?php echo rupiah2($arraydatabku['saldo']);?></td>
                            </tr>
                            <?php
                            $a21=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_a2 where kodecari='".$arraydatabku['nourut']."'");
								while($a2=mysqli_fetch_array($a21)) {
									
								$bku2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_bku2 where kodegabungana2='".$a2['kodegabungana2']."' order by koderek");
									while($baris_data=mysqli_fetch_array($bku2)) {
										$belanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_belanja where kdbelanja='".$baris_data['koderek']."'"));
	
										$data=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where kodegabungana2='".$a2['kodegabungana2']."'"));
										$jenisbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenisbelanja where nourut='".$data['jenisbelanja']."'"));
										
									?>
										<tr style="font-size:9px; font-family:Arial, Helvetica, sans-serif">
											<td></td>
											<?php if(substr($baris_data['nomora2'],6,5)=="BP-LS"){?>
												<td></td>
											<?php }else{?>
                                            	<?php if($baris_data['pph']==''){?>
                                                	<td><?php echo tgl_indonesia2($baris_data['tglvalidasi']);?></td>
                                                <?php }else{ ?>    
													<td></td>
                                                <?php }?>    
											<?php }?>    
											<?php if(substr($baris_data['nomora2'],6,5)=="BP-LS"){?>
												<td></td>
											<?php }else{?>    
												<td><?php echo $baris_data['nomora2'];?></td>
											<?php }?>                                                
											<?php if(substr($baris_data['nomora2'],6,5)=="BP-LS"){?>
													<td><?php echo $belanja['belanja'];?></td>													
											<?php }else{?>
												<?php if($baris_data['pph']==''){?>
													<td><?php echo $a2['keperluan'];?></td>													
												<?php }else{?>    
                                                	<td><?php echo $baris_data['pph'];?></td>
												<?php }?>    
											<?php }?>    
											<td align="center"><?php echo $baris_data['koderek'];?></td>
											<td align="right"><?php echo rupiah2($baris_data['terima']);?></td>
											<td align="right"><?php echo rupiah2($baris_data['keluar']);?></td>
											<td align="right"><?php echo rupiah2($baris_data['saldo']);?></td>
										</tr>
								<?php }?>                                
							<?php }?>					
        				<?php  $no++;} ?>
<?php
					$sumjumlah=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(terima) as sumterima, sum(keluar) as sumkeluar from tb_bku where tglvalidasi between '$tgldari' and '$tglsampai' and terima!='0' order by tglvalidasi");
						$sum_kodegabungana2=mysqli_fetch_array($sumjumlah);
							//penjumlahan terima dari tabel tb_bku
							$hasilterima=$sum_kodegabungana2['sumterima'];
							$hasilkeluar=$sum_kodegabungana2['sumkeluar'];
					$bku2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(terima) as jmlterima, sum(keluar) as jmlkeluar FROM tb_bku2 where tglvalidasi between '$tgldari' and '$tglsampai' order by tglvalidasi");
						$sum_bku2=mysqli_fetch_array($bku2);
							//penjumlahan terima dari tabel tb_bku2
							$hasilbku2terima=$sum_bku2['jmlterima'];
							$hasilbku2keluar=$sum_bku2['jmlkeluar'];
							//proses
							$penerimaan=$hasilterima+$hasilbku2terima;
							$pengeluaran=$hasilbku2keluar+$hasilkeluar;
							$hasilakhir=$penerimaan-$pengeluaran;
							
?>
                            <tr style="font-size:9px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center"></td>
                                <td align="center"></td>
                                <td align="center"></td>
                                <td>Sisa Kas periode ini :<br /><?php echo ucfirst(strtolower(terbilang($hasilakhir)));?> rupiah</td>
                                <td align="center"></td>
                                <td align="right"><?php echo rupiah2($penerimaan);?></td>
                                <td align="right"><?php echo rupiah2($pengeluaran);?></td>
                                <td align="right"><?php echo rupiah2($hasilakhir);?></td>
                            </tr>
					</table><br /><br />
			<?php $ttd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where tglvalidasi between '$tgldari' and '$tglsampai' order by tglvalidasi limit 1"));
					$tahun=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_tahun where nourut='".$ttd['ttd']."' and posisi='Aktif'"));
			?>
            		<table cellspacing="0"  cellpadding="0" border="0" width="100%">
                            <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center" width="50%">Mengetahui</td>
                                <td align="center" width="50%">BREBES, <?php echo tgl_indonesia($tglsampai);?></td>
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
