<?php
//print_r($_POST);
include('koneksi.php');
include('fungsi.php');
//$tahun=$_POST['tahun'];	
$kodegabungana2=$_POST['kodegabungana2'];	
$nomora2=$_POST['nomora2'];	
//$caripph=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_lampirana2 where kodegabungana2='".$_POST['kodegabungana2']."' and nip='1'"));
//echo $caripph['pph'];
if($_POST['jeniscetak']=='Lampiran SPPD'){
		$data=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where kodegabungana2='".$_POST['kodegabungana2']."'"));
			$jenisbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenisbelanja where nourut='".$data['jenisbelanja']."'"));
		$ttd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_tahun where nourut='".$data['ttd']."'"));
			$jenisbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenisbelanja where nourut='".$data['jenisbelanja']."'"));
		$pemeriksa=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pemeriksa where nourut='".$data['pemeriksa']."'"));
		
			$jenisbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenisbelanja where nourut='".$data['jenisbelanja']."'"));
			
			$caririncian=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_rinciana2 where kodegabungana2='".$_POST['kodegabungana2']."'"));
				$sumkodegabungana2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(uang) as sumuang FROM tb_lampirana2 WHERE kodegabungana2='".$_POST['kodegabungana2']."'");
					$sum_kodegabungana2=mysqli_fetch_array($sumkodegabungana2);
						$hasil=$sum_kodegabungana2['sumuang'];
							//$hasil2=$total-$hasil;
		
				$sumppn=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(ppn) as sumppn FROM tb_rinciana2 WHERE kodegabungana2='".$_POST['kodegabungana2']."'");
					$sum_ppn=mysqli_fetch_array($sumppn);
						$hasilppn=$sum_ppn['sumppn'];
						//echo $hasilppn;
		
				$sumpph=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(pph) as sumpph FROM tb_rinciana2 WHERE kodegabungana2='".$_POST['kodegabungana2']."'");
					$sum_pph=mysqli_fetch_array($sumpph);
						$hasilpph=$sum_pph['sumpph'];
						//echo $hasilpph;
		
				$sumdaerah=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(daerah) as sumdaerah FROM tb_rinciana2 WHERE kodegabungana2='".$_POST['kodegabungana2']."'");
					$sum_daerah=mysqli_fetch_array($sumdaerah);
						$hasildaerah=$sum_daerah['sumdaerah'];
						//echo $hasildaerah;
						
					$sumppnpph=$sum_ppn['sumppn']+$sum_pph['sumpph']+$sum_daerah['sumdaerah'];
					$sumhasil=$hasil-$sumppnpph;
					
			$terbilang=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_terbilang where kodegabungana2='".$_POST['kodegabungana2']."'"));
			$subkegiatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_subkegiatan where kdsubkegiatan='".$caririncian['kdsubkegiatan']."'"));
		?>	
					<table cellspacing="0"  cellpadding="0" border="0" width="100%">
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td width="5%"></td>
											<td width="95%" style="padding-bottom:20; padding-top:20">Lampiran A2 No : <?php echo $nomora2;?></td>
										</tr>  
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td width="5%"></td>
											<td width="95%" style="padding-bottom:20"><b>Daftar Penerimaan Perjalanan Dinas</b></td>
										</tr>  
					</table>                           
		
		
					<table cellspacing="0"  cellpadding="0" border="0" width="100%">
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="5%"></td>
											<td width="5%">NO<hr size="2px" color="#000000"></td>
											<td width="35%">NAMA<hr size="2px" color="#000000"></td>
											<td width="25%" colspan="2">JUMLAH<hr size="2px" color="#000000"></td>
											<td width="25%">TANDA TANGAN<hr size="2px" color="#000000"></td>
											<td width="5%"></td>
										</tr>  
					</table> 
					<table cellspacing="0"  cellpadding="10" border="0" width="100%">
		<?php
			$no=1;
			$carinamaa2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_lampirana2 where kodegabungana2='".$_POST['kodegabungana2']."' order by nourut");
				while($baris_data=mysqli_fetch_array($carinamaa2)){
					$data=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pns where nip='".$baris_data['nip']."'"));
		
		?>
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="5%"></td>
											<td width="5%"><?php echo $no;?></td>
											<td width="35%"><?php echo $data['nama'];?></td>
											<td width="5%">Rp.</td>
											<td align="right" width="15%"><?php echo rupiah2($baris_data['uang']);?></td>
											<td width="5%"></td>
											<td width="25%"><?php echo $no;?>. _____________________</td>
											<td width="5%"></td>
										</tr>  
		<?php $no++; }?>                                
					</table>
					<table cellspacing="0"  cellpadding="10" border="0" width="100%">
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="5%"></td>
											<td width="5%"></td>
											<td width="35%"></td>
											<td width="5%" style="border-top-style:groove">Rp.</td>
											<td align="right" width="15%" style="border-top-style:groove"><?php echo rupiah2($hasil);?></td>
											<td width="5%"></td>
											<td width="25%"></td>
											<td width="5%"></td>
										</tr>  
					</table>
<?php }else{
$dataa2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where kodegabungana2='".$_POST['kodegabungana2']."'"));	
$datarinciana2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_rinciana2 where kodegabungana2='".$_POST['kodegabungana2']."'"));
$datattd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_tahun where nourut='".$dataa2['ttd']."'"));	
	$sumuang=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(uang) as sumuang FROM tb_lampirana2 WHERE kodegabungana2='".$_POST['kodegabungana2']."'");
		$sum_uang=mysqli_fetch_array($sumuang);
			$hasiluang=$sum_uang['sumuang'];
	$sumpph=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(pph) as sumpph FROM tb_lampirana2 WHERE kodegabungana2='".$_POST['kodegabungana2']."'");
		$sum_pph=mysqli_fetch_array($sumpph);
			$hasilpph=$sum_pph['sumpph'];
?> 
					<table cellspacing="0"  cellpadding="5" border="0" width="100%">
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td width="100%">LAMPIRAN SPM</td>
										</tr>  
                    </table>                    
					<table cellspacing="0"  cellpadding="5" border="0" width="100%">
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td width="15%">Nomor</td>
											<td width="2%">:</td>
											<td width="83%">. . . . . . . . . . . . . . .</td>
										</tr>  
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td width="15%">Tanggal</td>
											<td width="2%">:</td>
											<td width="83%">. . . . . . . . . . . . . . .</td>
										</tr>  
					</table><br />                           
					<table cellspacing="0"  cellpadding="5" border="0" width="100%">
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td width="100%">Sehubungan dengan penerbitan SPM sebesar <?php echo rupiah($hasiluang);?> (<?php echo ucfirst(strtolower(terbilang($hasiluang)));?> rupiah)</td>
										</tr>  
                    </table>                    
					<table cellspacing="0"  cellpadding="5" border="0" width="100%">
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td width="15%" style="vertical-align:top">Untuk Keperluan</td>
											<td width="2%" style="vertical-align:top">:</td>
											<td width="83%" style="text-align:justify"><?php echo $dataa2['keperluan'];?></td>
										</tr>  
                    </table>                    
					<table cellspacing="0"  cellpadding="5" border="0" width="100%">
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td width="100%" style="text-align:justify">Maka kami lampirkan nama, nominal dan nomor rekening penerima dana tersebut sebagaimana di bawah ini :</td>
										</tr>  
                    </table><br />                    
					<table cellspacing="0"  cellpadding="7" border="1" width="100%">
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<th width="5%" rowspan="2" align="center">No</th>
											<th width="20%" rowspan="2" align="center">BANK</th>
											<th width="10%" rowspan="2" align="center">NO. REKENING</th>
											<th width="20%" rowspan="2" align="center">NAMA PEMEGANG<BR />REKENING</th>
											<th width="50%" colspan="6" align="center">NOMINAL</th>
										</tr>  
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<th width="15%" align="center" colspan="2">BRUTO</th>
											<th width="15%" align="center" colspan="2">PPh 21</th>
											<th width="15%" align="center" colspan="2">DITERIMA</th>
										</tr>  
		<?php
			$no=1;
			$carinamaa2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_lampirana2 where kodegabungana2='".$_POST['kodegabungana2']."' order by nourut");
				while($baris_data=mysqli_fetch_array($carinamaa2)){
					$data=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pns where nip='".$baris_data['nip']."'"));
		
		?>
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="5%" align="center"><?php echo $no;?></td>
											<td width="20%">Bank Jateng Cabang Brebes</td>
											<td width="10%" align="center"><?php echo $data['rekening'];?></td>
											<td width="20%"><?php echo $data['nama'];?></td>
											<td width="3%" style="border-right-style:none">Rp</td>
											<td width="12%" align="right" style="border-left-style:none"><?php echo rupiah2($baris_data['uang']);?></td>
											<td width="3%" style="border-right-style:none">Rp</td>
											<td align="right" width="12%" style="border-left-style:none"><?php echo rupiah2($baris_data['pph']);?></td>
											<td width="3%" style="border-right-style:none">Rp</td>
											<td align="right" width="12%" style="border-left-style:none"><?php echo rupiah2($baris_data['uang']-$baris_data['pph']);?></td>
										</tr>  
		<?php $no++; }?>                                
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="5%" align="center"></td>
											<td width="20%"></td>
											<td width="10%" align="center"></td>
											<td width="20%"></td>
											<td width="3%" style="border-right-style:none"><b>Rp</b></td>
											<td width="12%" align="right" style="border-left-style:none"><b><?php echo rupiah2($hasiluang);?></b></td>
											<td width="3%" style="border-right-style:none"><b>Rp</b></td>
											<td align="right" width="12%" style="border-left-style:none"><b><?php echo rupiah2($hasilpph);?></b></td>
											<td width="3%" style="border-right-style:none"><b>Rp</b></td>
											<td align="right" width="12%" style="border-left-style:none"><b><?php echo rupiah2($hasiluang-$hasilpph);?></b></td>
										</tr>  
                    </table><br />                    
					<table cellspacing="0"  cellpadding="2" border="0" width="100%">
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td width="50%"></td>
											<td width="50%" align="center">Kepala BKPSDMD Kabupaten Brebes</td>
										</tr>  
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td width="50%"></td>
											<td width="50%" style="padding-bottom:50" align="center">Selaku Pengguna Anggaran</td>
										</tr>  
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td width="50%"></td>
											<td width="50%" align="center"><?php echo $datattd['namapa'];?></td>
										</tr>  
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td width="50%"></td>
											<td width="50%" align="center">NIP. <?php echo $datattd['nippa'];?></td>
										</tr>  
                   </table>
<p style="page-break-before:always">
					<table cellspacing="0"  cellpadding="5" border="0" width="100%">
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td width="100%">LAMPIRAN SP2D</td>
										</tr>  
                    </table>                    
					<table cellspacing="0"  cellpadding="5" border="0" width="100%">
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td width="15%">Nomor</td>
											<td width="2%">:</td>
											<td width="83%">. . . . . . . . . . . . . . .</td>
										</tr>  
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td width="15%">Tanggal</td>
											<td width="2%">:</td>
											<td width="83%">. . . . . . . . . . . . . . .</td>
										</tr>  
					</table><br />                           
					<table cellspacing="0"  cellpadding="5" border="0" width="100%">
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td width="100%">Sehubungan dengan penerbitan SP2D sebesar <?php echo rupiah($hasiluang-$hasilpph);?> (<?php echo ucfirst(strtolower(terbilang($hasiluang-$hasilpph)));?> rupiah)</td>
										</tr>  
                    </table>                    
					<table cellspacing="0"  cellpadding="5" border="0" width="100%">
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td width="15%" style="vertical-align:top">Untuk Keperluan</td>
											<td width="2%" style="vertical-align:top">:</td>
											<td width="83%" style="text-align:justify"><?php echo $dataa2['keperluan'];?></td>
										</tr>  
                    </table>                    
					<table cellspacing="0"  cellpadding="5" border="0" width="100%">
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<td width="100%" style="text-align:justify">Maka kami lampirkan nama, nominal dan nomor rekening penerima dana tersebut sebagaimana di bawah ini :</td>
										</tr>  
                    </table><br />                    
					<table cellspacing="0"  cellpadding="7" border="1" width="100%">
										<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
											<th width="5%" align="center">No</th>
											<th width="20%" align="center">BANK</th>
											<th width="15%" align="center">NO. REKENING</th>
											<th width="30%" align="center">NAMA PEMEGANG<BR />REKENING</th>
											<th width="30%" colspan="2" align="center">NOMINAL YANG DITERIMA</th>
										</tr>  
		<?php
			$no=1;
			$carinamaa2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_lampirana2 where kodegabungana2='".$_POST['kodegabungana2']."' order by nourut");
				while($baris_data=mysqli_fetch_array($carinamaa2)){
					$data=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pns where nip='".$baris_data['nip']."'"));
		
		?>
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="5%" align="center"><?php echo $no;?></td>
											<td width="20%">Bank Jateng Cabang Brebes</td>
											<td width="15%" align="center"><?php echo $data['rekening'];?></td>
											<td width="30%"><?php echo $data['nama'];?></td>
											<td width="3%" style="border-right-style:none">Rp</td>
											<td width="27%" align="right" style="border-left-style:none"><?php echo rupiah2($baris_data['uang']-$baris_data['pph']);?></td>
										</tr>  
		<?php $no++; }?>                                
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="5%" align="center"></td>
											<td width="20%"></td>
											<td width="15%" align="center"></td>
											<td width="30%"></td>
											<td width="3%" style="border-right-style:none"><b>Rp</b></td>
											<td align="right" width="27%" style="border-left-style:none"><b><?php echo rupiah2($hasiluang-$hasilpph);?></b></td>
										</tr>  
                    </table>
</p>
<?php }?>
        <script>
        window.print() 
        </script>
