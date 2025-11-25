<?php
//print_r($_POST);
include('koneksi.php');
include('fungsi.php');
include'datediff.php';
	$tgl=substr($_POST['tgldari'],0,2);
	$bln=substr($_POST['tgldari'],3,2);
	$thn=substr($_POST['tgldari'],6,4);
	$tgldari = $thn."-".$bln."-".$tgl;
	$tgl1=substr($_POST['tglsampai'],0,2);
	$bln1=substr($_POST['tglsampai'],3,2);
	$thn1=substr($_POST['tglsampai'],6,4);
	$tglsampai = $thn1."-".$bln1."-".$tgl1;
//penting tabel saldo
$carisaldo=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_saldo where tgl2 between '$tgldari' and '$tglsampai'"));
	$sisasaldo2=$carisaldo['saldo'];
	echo $sisasaldo2.'<br>';
		
$carikode=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_a2 where tglvalidasi between '$tgldari' and '$tglsampai' and status='Final'"));
		$kodegabungana2=$carikode['kodegabungana2'];
			//nggo nomor dan jenis belanja
			$data=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where kodegabungana2='".$kodegabungana2."'"));
			$jenisbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenisbelanja where nourut='".$data['jenisbelanja']."'"));
			$nomora2=$data['nomora2'].'/'.$jenisbelanja['keterangan'].'/'.$data['kodebagian'].'/'.$data['tahun'];
			
			$sumjumlah=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga, sum(pph) as jmlpph, kdsubkegiatan FROM tb_rinciana2 WHERE kodegabungana2='$kodegabungana2'");
				$sum_kodegabungana2=mysqli_fetch_array($sumjumlah);
					$hasil=$sum_kodegabungana2['sumjmlharga'];
					//penjumlahan dengan sisa saldo
					$hasiljumlah=$hasil+$sisasaldo2;
					
					$hasilpph=$sum_kodegabungana2['jmlpph'];
					if($kodegabungana2){
						//$SQL = mysqli_query($con, "DELETE FROM tb_bku WHERE kodegabungana2='".$kodegabungana2."'");
						//$sql_hasil=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bku values('', '$nomora2', '".$data['keperluan']."', '".$sum_kodegabungana2['kdsubkegiatan']."', '".$hasil."', '', '".$hasiljumlah."', '".$kodegabungana2."', '".$carikode['tglvalidasi']."', '$hasil', '', '".$hasiljumlah."')");
					}else{
						$sql_hasil=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bku values('', '$nomora2', '".$data['keperluan']."', '', '".$hasil."', '', '".$hasiljumlah."', '".$kodegabungana2."', '".$carikode['tglvalidasi']."')");
					}
	
/*				$tbbku2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_bku2 WHERE kodegabungana2='$kodegabungana2'"));
				$sumjumlah=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga, sum(pph) as jmlpph, kdsubkegiatan FROM tb_rinciana2 WHERE kodegabungana2='$kodegabungana2'");
					$sum_kodegabungana2=mysqli_fetch_array($sumjumlah);
						$hasil=$sum_kodegabungana2['sumjmlharga'];
						$hasilpph=$sum_kodegabungana2['jmlpph'];

				if($tbbku2){
					$SQL = mysqli_query($con, "DELETE FROM tb_bku2 WHERE kodegabungana2='".$kodegabungana2."'");				
						$caridataa2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_rinciana2 where kodegabungana2='$kodegabungana2' order by kdbelanja");
							while($array_data=mysqli_fetch_array($caridataa2)){
									$jmlharga=$array_data['jmlharga'];
										$tbbku=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_bku WHERE kodegabungana2='$kodegabungana2'"));
										$terima=$tbbku['saldo2'];
										$saldo=$terima-$jmlharga;
										
										$sql_hasil2=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bku2 values('', '".$array_data['kdbelanja']."', '', '$jmlharga', '$saldo', '$kodegabungana2', '".$tbbku['nomora2']."')");
										$SQL = mysqli_query($con, "UPDATE tb_bku SET saldo2='$saldo' WHERE kodegabungana2='$kodegabungana2'");
									//break;
							}
							if($hasilpph>0){
								$sql_hasil2=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bku2 values('', '', '$hasilpph', '', '', '$kodegabungana2', '".$tbbku['nomora2']."')");
							}
				}else{
						$caridataa2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_rinciana2 where kodegabungana2='$kodegabungana2' order by kdbelanja");
							while($array_data=mysqli_fetch_array($caridataa2)){
									$jmlharga=$array_data['jmlharga'];
										$tbbku=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_bku WHERE kodegabungana2='$kodegabungana2'"));
										$terima=$tbbku['saldo2'];
									echo $terima.'<br>';
									echo $jmlharga.'<br>';
									echo $saldo=$terima-$jmlharga;
										$sql_hasil2=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bku2 values('', '".$array_data['kdbelanja']."', '', '$jmlharga', '$saldo', '$kodegabungana2', '".$tbbku['nomora2']."')");
										$SQL = mysqli_query($con, "UPDATE tb_bku SET saldo2='$saldo' WHERE kodegabungana2='$kodegabungana2'");
									//break;
							}
							if($hasilpph>0){
								$sql_hasil2=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bku2 values('', '', '$hasilpph', '', '', '$kodegabungana2', '".$tbbku['nomora2']."')");
							}
				}
//pencarian berikutnya--------------->
$carisaldo=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_saldo where tgl2 between '$tgldari' and '$tglsampai'"));
	$sisasaldo2=$carisaldo['saldo'];
	echo $sisasaldo2.'<br>';

			$data=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where tglvalidasi between '$tgldari' and '$tglsampai' and status='Final Kegiatan' order by nourut"));
			
			$sumjumlah=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga, sum(pph) as jmlpph, kdsubkegiatan FROM tb_rinciana2 WHERE kodegabungana2='".$data['kodegabungana2']."'");
				$sum_kodegabungana2=mysqli_fetch_array($sumjumlah);
					$hasil=$sum_kodegabungana2['sumjmlharga'];
					$hasilpph=$sum_kodegabungana2['jmlpph'];
					
					$cekbku2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_bku2 WHERE kodegabungana2='".$data['kodegabungana2']."'"));
					
					if($cekbku2){
						$SQL = mysqli_query($con, "DELETE FROM tb_bku2 WHERE kodegabungana2='".$data['kodegabungana2']."'");				
						$caridataa2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_rinciana2 where kodegabungana2='".$data['kodegabungana2']."' order by kdbelanja");
							while($array_data=mysqli_fetch_array($caridataa2)){
										$tbbku=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_bku WHERE tglvalidasi between '$tgldari' and '$tglsampai' and koderek!='5.03.01.2.02.01' order by nourut"));
										//penjumlahan dengan terima + sisasaldo2
										$hasiljumlahsaldo=$tbbku['terima']+$sisasaldo2;
										$SQL = mysqli_query($con, "UPDATE tb_bku SET saldo='$hasiljumlahsaldo' WHERE nourut='".$tbbku['nourut']."'");
										$tbbkukedua=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_bku WHERE tglvalidasi between '$tgldari' and '$tglsampai' and koderek!='5.03.01.2.02.01' order by nourut"));
										$terima=$tbbkukedua['saldo'];
										//echo $terima;
										$jmlharga=$array_data['jmlharga'];
										$saldo=$terima-$jmlharga;
										
										$sql_hasil=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bku2 values('', '".$array_data['kdbelanja']."', '', '$jmlharga', '$saldo', '".$array_data['kodegabungana2']."', '".$tbbku['nomora2']."')");
										$SQL = mysqli_query($con, "UPDATE tb_bku SET saldo2='$saldo' WHERE nourut='".$tbbku['nourut']."'");
									//break;
									$carisisa=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_saldo where tgl='$tglsampai'"));
									$tgl2=date('Y-m-d', strtotime('+1 days', strtotime($tglsampai)));
									if($carisisa){
										$SQL = mysqli_query($con, "UPDATE tb_saldo SET saldo='$saldo' WHERE tgl='$tglsampai'");
									}else{
										if(substr($tglsampai,5,5)=='12-31'){//2021-12-31
											$sisasaldo=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_saldo values('', '".$tglsampai."', 'Saldo Awal', '$saldo', '$tgl2')");
										}else{
											$sisasaldo=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_sisa values('', '".$tglsampai."', 'Saldo Bulan Sebelumnya', '$saldo', '$tgl2')");
										}
									}
							}
					}else{
						$caridataa2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_rinciana2 where kodegabungana2='".$data['kodegabungana2']."' order by kdbelanja");
							while($array_data=mysqli_fetch_array($caridataa2)){
										$tbbku=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_bku WHERE tglvalidasi between '$tgldari' and '$tglsampai' and koderek!='5.03.01.2.02.01' order by nourut"));
										//penjumlahan dengan terima + sisasaldo2
										$hasiljumlahsaldo=$tbbku['terima']+$sisasaldo2;
										$SQL = mysqli_query($con, "UPDATE tb_bku SET saldo='$hasiljumlahsaldo' WHERE nourut='".$tbbku['nourut']."'");
										$tbbkukedua=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_bku WHERE tglvalidasi between '$tgldari' and '$tglsampai' and koderek!='5.03.01.2.02.01' order by nourut"));										
										$terima=$tbbkukedua['saldo'];
										//echo $terima;
										$jmlharga=$array_data['jmlharga'];
										$saldo=$terima-$jmlharga;
										
										$sql_hasil=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_bku2 values('', '".$array_data['kdbelanja']."', '', '$jmlharga', '$saldo', '".$array_data['kodegabungana2']."', '".$tbbku['nomora2']."')");
										$SQL = mysqli_query($con, "UPDATE tb_bku SET saldo2='$saldo' WHERE nourut='".$tbbku['nourut']."'");
									//break;
									$carisisa=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_saldo where tgl='$tglsampai'"));
			//$cek=date('Y-m-d', strtotime($a.' day', strtotime($tglawal2)));
									$tgl2=date('Y-m-d', strtotime('+1 days', strtotime($tglsampai)));
									if($carisisa){
										$SQL = mysqli_query($con, "UPDATE tb_saldo SET saldo='$saldo' WHERE tgl='$tglsampai'");
									}else{
										if(substr($tglsampai,5,5)=='12-31'){//2021-12-31
											$sisasaldo=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_saldo values('', '".$tglsampai."', 'Saldo Awal', '$saldo', '$tgl2')");
										}else{
											$sisasaldo=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_saldo values('', '".$tglsampai."', 'Saldo Bulan Sebelumnya', '$saldo', '$tgl2')");
										}
									}
							}
					}*/
?>	
