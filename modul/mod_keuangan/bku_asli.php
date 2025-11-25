<?php
//print_r($_POST);2020-12
	$urut=$_POST['nourut2'];
	$tgl=substr($_POST['tgldari2'],0,2);
	$bln=substr($_POST['tgldari2'],3,2);
	$thn=substr($_POST['tgldari2'],6,4);
	$tgldari = $thn."-".$bln."-".$tgl;
	$tgl1=substr($_POST['tglsampai2'],0,2);
	$bln1=substr($_POST['tglsampai2'],3,2);
	$thn1=substr($_POST['tglsampai2'],6,4);
	$tglsampai = $thn1."-".$bln1."-".$tgl1;
	$carinomorbku=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_bku where nourut='".$urut."'"));
	$nomora2=$carinomorbku['nomora2'];
	$keperluan=$carinomorbku['keperluan'];
	$terima=$carinomorbku['terima'];
	$keluar=$carinomorbku['keluar'];
	$saldo=$carinomorbku['saldo'];
	$tglvalidasi=$carinomorbku['tglvalidasi'];
	
	$carisaldo=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_saldo where tgl='$tgldari'"));
		$saldotbsaldo=$carisaldo['saldo']-$keluar;
	if($saldo<0){
		//echo 'error';
		$sql_hasil2=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bku2 values('', '', '".$terima."', '".$keluar."', '".$saldotbsaldo."', '', '".$nomora2."', '".$urut."', '".$keperluan."', '".$tglvalidasi."')");
		$SQL = mysqli_query($con, "UPDATE tb_saldo SET saldo='".$saldotbsaldo."' WHERE tgl='".$tgldari."'");
		$SQL = mysqli_query($con, "UPDATE tb_bku SET saldo='".$saldotbsaldo."' WHERE nourut='".$urut."'");
	}else{
		$carikodegabungana2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where kodecari='".$urut."' and status='Final'"));
			echo $carikodegabungana2['kodegabungana2'];
			$caridatabku2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_bku2 where kodegabungana2='".$carikodegabungana2['kodegabungana2']."'"));
			echo $caridatabku2;
		///jika ada kodegabungana2
			if($caridatabku2){
			}else{
				$sisasaldotbbku=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_bku where nourut='".$urut."'"));	
				$sisa1=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_saldo where tgl2='$tgldari'"));// sisa sebelumnya
				$sisa2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_saldo where tgl='$tgldari'"));// sisa selanjutnya
					$terima=$sisasaldotbbku['terima'];
					$keluar=$sisasaldotbbku['keluar'];
					$sisasebelumnya=$sisa1['saldo'];
					$sisasaatini=$sisa2['saldo'];
					echo $sisabku=($terima-$keluar)+($sisasebelumnya+$sisasaatini);
					echo $sisabku2=($terima-$keluar)+($sisasaatini);
					
				$carisisa3=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_saldo where tgl='$tgldari'"));
					$tgl2=date('Y-m-d', strtotime('+1 days', strtotime($tglsampai)));
				if($sisasaldotbbku['saldo']=='0'){
					$SQL = mysqli_query($con, "UPDATE tb_bku SET saldo='".$sisabku2."' WHERE nourut='".$urut."'");
				}
				if($carisisa3){
					$SQL = mysqli_query($con, "UPDATE tb_saldo SET saldo='".$sisabku2."' WHERE tgl='$tgldari'");
				}else{
					if(substr($tgldari,5,2)=="12"){
						$SQL=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_saldo values('', '".$tgldari."', 'Saldo Awal', '".$sisabku."', '$tgl2')");
					}else{
						$SQL=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_saldo values('', '".$tgldari."', 'Saldo Bulan Sebelumnya', '".$sisabku."', '$tgl2')");
					}
				}
				
				$carinourut=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_bku where nourut='".$urut."'");
					while($carikode=mysqli_fetch_array($carinourut)){
					$nourut=$carikode['nourut'];
					//echo $sisatbku=$carikode['terima2']-$carikode['keluar2']+$sisasaldo2;
				
							//nggo nomor dan jenis belanja
							$dataa2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where kodecari='".$urut."' and status='Final' order by tglvalidasi");
								while($carikodea2=mysqli_fetch_array($dataa2)){
									echo $carikodea2['kodecari'];
									$jenisbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenisbelanja where nourut='".$carikodea2['jenisbelanja']."'"));
									echo $nomora2=$carikodea2['nomora2'].'/'.$jenisbelanja['keterangan'].'/'.$carikodea2['kodebagian'].'/'.$carikodea2['tahun'];
									///hitungan
									$sumjumlah=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga, sum(pph) as jmlpph, sum(ppn) as jmlppn, kdsubkegiatan FROM tb_rinciana2 WHERE kodegabungana2='".$carikodea2['kodegabungana2']."'");
										$sum_kodegabungana2=mysqli_fetch_array($sumjumlah);
											$hasil=$sum_kodegabungana2['sumjmlharga'];
											//penjumlahan dengan sisa saldo
											$hasiljumlah=$hasil+$sisasaldo2;					
											$pph=$sum_kodegabungana2['jmlpph'];
											$ppn=$sum_kodegabungana2['jmlppn'];
											$hasilpph=$pph+$ppn;
									
											$caridataa2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_rinciana2 where kodegabungana2='".$carikodea2['kodegabungana2']."' order by kdbelanja");
												while($array_data=mysqli_fetch_array($caridataa2)){
													$carisaldobku=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_bku where nourut='".$urut."'"));
													$carisisa2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_saldo where tgl='$tgldari'"));
													$carinamapph=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pph where nourut='".$array_data['jenispph']."'"));
													$namapph='Penerimaan '.$carinamapph['jenispph'];
													$namapph2='Pengeluaran '.$carinamapph['jenispph'];
													$nggokeluar=$carisisa2['saldo']-$array_data['jmlharga'];
						
														$sql_hasil2=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bku2 values('', '".$array_data['kdbelanja']."', '', '".$array_data['jmlharga']."', '$nggokeluar', '".$array_data['kodegabungana2']."', '".$nomora2."', '".$nourut."', '', '".$carikodea2['tglvalidasi']."')");
														$SQL = mysqli_query($con, "UPDATE tb_saldo SET saldo='$nggokeluar' WHERE tgl='".$tgldari."'");
														$carisaldoterakhir=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_saldo where tgl between '$tgldari' and '$tglsampai'"));
														$abcd=$carisaldoterakhir['saldo'];
														$carisaldoselisih=$abcd+$hasilpph;
														//echo $carisaldoselisih;
														$carisaldoselisih2=$carisaldoselisih-$hasilpph;
															//echo $carisaldoselisih2;
														if($hasilpph>0){
															$sql_hasil2=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bku2 values('', '".$array_data['kdbelanja']."', '".$hasilpph."', '', '".$carisaldoselisih."', '".$array_data['kodegabungana2']."', '".$nomora2."', '".$nourut."', '".$namapph."', '".$carikodea2['tglvalidasi']."')");
															$SQL = mysqli_query($con, "UPDATE tb_saldo SET saldo='$carisaldoselisih' WHERE tgl='".$tgldari."'");
															//$sql_hasil2=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bku2 values('', '".$array_data['kdbelanja']."', '', '".$hasilpph."', '".$carisaldoselisih2."', '".$array_data['kodegabungana2']."', '".$nomora2."', '".$nourut."', '".$namapph2."', '".$carikodea2['tglvalidasi']."')");
															//$SQL = mysqli_query($con, "UPDATE tb_saldo SET saldo='$carisaldoselisih2' WHERE tgl='".$tgldari."'");
																
														}
												}//carikodea2
									$SQL = mysqli_query($con, "UPDATE tb_a2 SET status='Final Eksekusi' WHERE kodegabungana2='".$carikodea2['kodegabungana2']."'");			
								}
					}	
			}		
	}
		header("location:?modul=keuangan&content=up&file=up");
?>	
