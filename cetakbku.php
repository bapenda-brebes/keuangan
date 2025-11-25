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
	$tgl=substr($_POST['tgldari3'],0,2);
	$bln=substr($_POST['tgldari3'],3,2);
	$thn=substr($_POST['tgldari3'],6,4);
	$tgldari = $thn."-".$bln."-".$tgl;
	$thnsebelumnya=$thn-1;
	$tgl1=substr($_POST['tglsampai3'],0,2);
	$bln1=substr($_POST['tglsampai3'],3,2);
	$thn1=substr($_POST['tglsampai3'],6,4);
	$tglsampai = $thn1."-".$bln1."-".$tgl1;

		//ngisi saldow awal
		$tglsaldoawal=$thnsebelumnya."-"."12"."-"."31";
		$caridataasaldo=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_saldo where tgl2='".$tgldari."'"));
		if($caridataasaldo){
		}else{
			$sql_insert=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_saldo values('', '".$tglsaldoawal."', 'Saldo Awal', '0', '".$tgldari."', '0', '".$tglsaldoawal."')");
		}
		//akhir saldo awal

	$SQL = mysqli_query($con, "DELETE FROM tb_saldo WHERE tgl>='".$tgldari."'");
	//eksekusi insert data
		//$SQL = mysqli_query($con, "DELETE FROM tb_bku_lama where kodegabungana2=''");	
		$caridataa2=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_bku where tglvalidasi between '$tgldari' and '$tglsampai' order by tglvalidasi");
			while($array_data=mysqli_fetch_array($caridataa2)){
				$cekdata=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_bku_lama where nobku='".$array_data['nourut']."'"));
				if($cekdata){
				}else{
					$sql_hasil=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bku_lama values('', '".$array_data['nomora2']."', '".$array_data['keperluan']."', '', '".$array_data['tglvalidasi']."', '".$array_data['terima']."', '".$array_data['keluar']."', '".$array_data['saldo']."', '', '".$array_data['nourut']."')");
				}
			}

?>


            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                	<td rowspan="4" width="10%"><img src="lambang3.png"></td>
                                  	<td align="center" width="90%"><b>PEMERINTAH KABUPATEN BREBES</b></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%"><b>BUKU KAS UMUM</b></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%"><b>BENDAHARA PENGELUARAN</b></td>
                                </tr>  
                                <tr style="font-size:11px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%"><i>Periode <?php echo tgl_indonesia($tgldari);?> s/d <?php echo tgl_indonesia($tglsampai);?></i></td>
                                </tr>  
            </table><br />                            
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                	<td width="20%"><b>SUB UNIT ORGANISASI</b></td>
                                	<td width="2%">:</td>
                                	<!--<td width="15%"></td>-->
                                	<td width="78%"><b>BADAN PENDAPATAN DAERAH</b></td>
                                </tr>  
            </table><br />                            
		
<?php			
		$no=2;
			$databku=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_bku_lama where tglvalidasi between '$tgldari' and '$tglsampai' order by tglvalidasi, nomora2, kodegabungana2");
			?>
                	<table cellspacing="0"  cellpadding="3" border="1"  width="100%">
                    	<thead>
                    		<tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                            	<th align="center">NO</th>
                            	<th align="center" width="8%">TANGGAL</th>
                            	<th align="center" width="10%">NO. BUKTI</th>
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
                                <td align="center" style="border-bottom:none; padding-top:10">1</td>
                                <td style="border-bottom:none; padding-top:10"><?php echo tgl_indonesia2($tbsaldo['tglsaldo']);?></td>
                                <td style="border-bottom:none; padding-top:10"></td>
                                <td style="border-bottom:none; padding-top:10"><b><?php echo $tbsaldo['uraian'];?></b></td>
                                <td style="border-bottom:none; padding-top:10"></td>
                                <td style="border-bottom:none; padding-top:10"></td>
                                <td style="border-bottom:none; padding-top:10"></td>
                                <td align="right" style="border-bottom:none; padding-top:10"><?php echo rupiah2($tbsaldo['saldo']);?></td>
                            </tr>

						<?php while($arraydatabku=mysqli_fetch_array($databku)){
							$saldotbbkulama=$arraydatabku['terima']-$arraydatabku['keluar'];
							/*echo "<script>alert('Jumlah Tabel bku lama $saldotbbkulama')</script>";
								echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=cetakbku.php\">");*/
							$sisa1=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_saldo where tgl2='$tgldari'"));
							$sisa2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_saldo where tgl='$tgldari'"));
								$sisasebelumnya=$sisa1['saldo'];
								$sisasaatini=$sisa2['saldo'];
								$sisabku1=$saldotbbkulama+$sisasebelumnya;
								//$sisabku2=$saldotbbkulama+$sisasebelumnya+$sisasaatini;
								$sisabku2=$saldotbbkulama+$sisasaatini;
								
							$carisisa3=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_saldo where tgl='$tgldari'"));
								$tgl2=date('Y-m-d', strtotime('+1 days', strtotime($tglsampai)));
								$tahundiambil=substr($tgldari,0,4);
							if($carisisa3){
								$SQL = mysqli_query($con, "UPDATE tb_saldo SET saldo='".$sisabku2."' WHERE tgl='$tgldari'");
							}elseif(substr($tgldari,5,2)=="01"){
									$SQL=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_saldo values('', '".$tgldari."', 'Saldo Bulan Januari ".$tahundiambil."', '".$sisabku1."', '$tgl2', '', '$tglsampai')");
							}elseif(substr($tgldari,5,2)=="02"){
								$SQL=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_saldo values('', '".$tgldari."', 'Saldo Bulan Februari ".$tahundiambil."', '".$sisabku1."', '$tgl2', '', '$tglsampai')");
							}elseif(substr($tgldari,5,2)=="03"){
								$SQL=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_saldo values('', '".$tgldari."', 'Saldo Bulan Maret ".$tahundiambil."', '".$sisabku1."', '$tgl2', '', '$tglsampai')");
							}elseif(substr($tgldari,5,2)=="04"){
								$SQL=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_saldo values('', '".$tgldari."', 'Saldo Bulan April ".$tahundiambil."', '".$sisabku1."', '$tgl2', '', '$tglsampai')");
							}elseif(substr($tgldari,5,2)=="05"){
								$SQL=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_saldo values('', '".$tgldari."', 'Saldo Bulan Mei ".$tahundiambil."', '".$sisabku1."', '$tgl2', '', '$tglsampai')");
							}elseif(substr($tgldari,5,2)=="06"){
								$SQL=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_saldo values('', '".$tgldari."', 'Saldo Bulan Juni ".$tahundiambil."', '".$sisabku1."', '$tgl2', '', '$tglsampai')");
							}elseif(substr($tgldari,5,2)=="07"){
								$SQL=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_saldo values('', '".$tgldari."', 'Saldo Bulan Juli ".$tahundiambil."', '".$sisabku1."', '$tgl2', '', '$tglsampai')");
							}elseif(substr($tgldari,5,2)=="08"){
								$SQL=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_saldo values('', '".$tgldari."', 'Saldo Bulan Agustus ".$tahundiambil."', '".$sisabku1."', '$tgl2', '', '$tglsampai')");
							}elseif(substr($tgldari,5,2)=="09"){
								$SQL=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_saldo values('', '".$tgldari."', 'Saldo Bulan September ".$tahundiambil."', '".$sisabku1."', '$tgl2', '', '$tglsampai')");
							}elseif(substr($tgldari,5,2)=="10"){
								$SQL=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_saldo values('', '".$tgldari."', 'Saldo Bulan Oktober ".$tahundiambil."', '".$sisabku1."', '$tgl2', '', '$tglsampai')");
							}elseif(substr($tgldari,5,2)=="11"){
								$SQL=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_saldo values('', '".$tgldari."', 'Saldo Bulan November ".$tahundiambil."', '".$sisabku1."', '$tgl2', '', '$tglsampai')");
							}elseif(substr($tgldari,5,2)=="12"){
									$SQL=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_saldo values('', '".$tgldari."', 'Saldo Awal', '".$sisabku1."', '$tgl2', '', '$tglsampai')");									
							}
							//break;
							?>
                            <tr style="font-size:9px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center" style="border-bottom:none; border-top:none; padding-top:10" valign="top"><?php echo $no;?></td>
                                <td style="border-bottom:none; border-top:none; padding-top:10" valign="top"><?php echo tgl_indonesia2($arraydatabku['tglvalidasi']);?></td>
                                <td style="border-bottom:none; border-top:none; padding-top:10" valign="top"><?php echo $arraydatabku['nomora2'];?></td>
                                <td style="border-bottom:none; border-top:none; padding-top:10" valign="top"><b><?php echo $arraydatabku['keperluan'];?></b></td>
                                <td style="border-bottom:none; border-top:none; padding-top:10" valign="top"></td>
                                <?php if($arraydatabku['terima']=="0"){?>
									<td style="border-bottom:none; border-top:none; padding-top:10" valign="top"></td>
                                <?php }else{ ?>    
                                	<td align="right" style="border-bottom:none; border-top:none; padding-top:10" valign="top"><?php echo rupiah2($arraydatabku['terima']);?></td>
                                <?php }?>    
                                <?php if($arraydatabku['keluar']=="0"){?>
									<td style="border-bottom:none; border-top:none; padding-top:10" valign="top"></td>
                                <?php }else{ ?>    
                                	<td align="right" style="border-bottom:none; border-top:none; padding-top:10" valign="top"><?php echo rupiah2($arraydatabku['keluar']);?></td>
                                <?php }?>    
                                <?php if($arraydatabku['saldo']=="0"){?>
									<td style="border-bottom:none; border-top:none; padding-top:10" valign="top"></td>
                                <?php }else{ ?>    
                                	<?php $carisisa3=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_saldo where tgl='$tgldari'"));?>

                                	<td align="right" style="border-bottom:none; border-top:none; padding-top:10" valign="top"><?php echo rupiah2($carisisa3['saldo']);?></td>
                                <?php }?>    
                            </tr>
                            <?php
							$caridataa2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_rinciana2 where kodegabungana2='".$arraydatabku['kodegabungana2']."' order by kdgabungan");
								while($row=mysqli_fetch_array($caridataa2)){
									$carisisasaldo=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_saldo where tgl='$tgldari'"));
									$jmlppnyangada=$carisisa3['pph'];
									$sisasaldoblnini=$carisisasaldo['saldo'];
									$jumlah= $row['jmlharga'];
									$ppn= $row['ppn'];
									$pph= $row['pph'];
									$jmlppnpph=$ppn+$pph+$jmlppnyangada;
									$saldorinciana3=$sisasaldoblnini-$jumlah;
									$saldorinciana2=($sisasaldoblnini+$ppn+$pph)-$jumlah;
									$belanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_belanja where kdgabungan='".$row['kdgabungan']."'"));
									$jenispph=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_pph where nourut='".$row['jenispph']."'"));
									/*echo "<script>alert('Saldo Tabel Saldo : $jumlah')</script>";
										echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=cetakbku.php\">");*/
									?>
										<tr style="font-size:9px; font-family:Arial, Helvetica, sans-serif">
											<td style="border-bottom:none; border-top:none" valign="top"></td>
											<td style="border-bottom:none; border-top:none" valign="top"></td>
											<td style="border-bottom:none; border-top:none" valign="top"></td>
                                            <td style="border-bottom:none; border-top:none" valign="top"><?php echo $belanja['belanja'];?></td>
											<td align="center" style="border-bottom:none; border-top:none" valign="top"><?php echo $row['kdbelanja'];?></td>
                                            <td style="border-bottom:none; border-top:none" valign="top"></td>
											<td align="right" style="border-bottom:none; border-top:none" valign="top"><?php echo rupiah2($row['jmlharga']);?></td>
											<td align="right" style="border-bottom:none; border-top:none" valign="top"><?php echo rupiah2($saldorinciana3);?></td>
										</tr>
                                        
                                        <?php if($row['pph']>0){?>
										<tr style="font-size:9px; font-family:Arial, Helvetica, sans-serif">
											<td style="border-bottom:none; border-top:none" valign="top"></td>
											<td style="border-bottom:none; border-top:none" valign="top"></td>
											<td style="border-bottom:none; border-top:none" valign="top"></td>
											<td style="border-bottom:none; border-top:none" valign="top">Penerimaan <?php echo $jenispph['jenispph'];?></td>
											<td align="center" style="border-bottom:none; border-top:none" valign="top"></td>
											<td align="right" style="border-bottom:none; border-top:none" valign="top"><?php echo rupiah2($row['ppn']+$row['pph']);?></td>
											<td align="right" style="border-bottom:none; border-top:none" valign="top"></td>
											<td align="right" style="border-bottom:none; border-top:none" valign="top"><?php echo rupiah2($saldorinciana2);?></td>
										</tr>
                                    <?php }?>    
                                    <?php $SQL = mysqli_query($con, "UPDATE tb_saldo SET saldo='".$saldorinciana2."', pph='".$jmlppnpph."' WHERE tgl='$tgldari'");?>    
							<?php }?>					
        				<?php  $no++;} ?>
<?php
	$sumjumlah=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(terima) as sumterima from tb_bku_lama where tglvalidasi between '$tgldari' and '$tglsampai'");
		$sum_kodegabungana2=mysqli_fetch_array($sumjumlah);
			//penjumlahan terima dari tabel tb_bku
			
	$carisisa3=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_saldo where tgl='$tgldari'"));
			$saldoakhir=$carisisa3['saldo'];
			$pph=$carisisa3['pph'];
			$terima=$sum_kodegabungana2['sumterima']+$pph;
			$keluar=$terima-$saldoakhir;
?>
                            <tr style="font-size:9px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center" valign="top"></td>
                                <td align="center" valign="top"></td>
                                <td align="center" valign="top"></td>
                                <?php if($saldoakhir=="0"){?>
                                	<td valign="top"><b>Sisa Kas periode ini :<br /><i>0 rupiah</i></b></td>
                                <?php }else{ ?>    
                                	<td valign="top"><b>Sisa Kas periode ini :<br /><i><?php echo ucfirst(strtolower(terbilang($saldoakhir)));?> rupiah</i></b></td>
                                <?php }?>    
                                <td align="center" valign="top"></td>
                                <td align="right"><?php echo rupiah2($terima);?></td>
                                <td align="right"><?php echo rupiah2($keluar);?></td>
                                <td align="right"><?php echo rupiah2($saldoakhir);?></td>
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