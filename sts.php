<?php
//print_r($_POST);
include('koneksi.php');
include('fungsi.php');
//$tahun=$_POST['tahun'];	
$kodegabungana2=$_POST['kodegabungana2'];	
$nomora2=$_POST['nomora2'];	
$cariuang=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_sts where kodegabungana2='".$_POST['kodegabungana2']."'"));
	$kdsubkegiatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_rinciana2 where kodegabungana2='".$_POST['kodegabungana2']."'"));
	$subkegiatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_subkegiatan where kdsubkegiatan='".$kdsubkegiatan['kdsubkegiatan']."'"));
	$belanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_belanja where kdbelanja='".$kdsubkegiatan['kdbelanja']."'"));
	$dataa2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where kodegabungana2='".$_POST['kodegabungana2']."'"));	
	$datattd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_tahun where nourut='".$dataa2['ttd']."'"));	
		?>	
            <table cellspacing="0"  cellpadding="15" border="1" width="100%">
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                	<td width="25%" align="center"><img src="lambang5.png"></td>
                                  	<td align="center" width="45%" style="font-size:24px">PEMERINTAH KABUPATEN<br />BREBES</td>
                                  	<td width="30%" style="font-size:12px">FORMAT : E1<br /><br />
                                    Lembar :<br /><br />
                                    1. Putih untuk Pemegang Kas<br /><br />
                                    2. Merah untuk Bidang Kas Daerah<br /><br />
                                    3. Biru untuk Bidang Belanja<br /><br />
                                    4. Hijau untuk Bidang Pendapatan<br /><br />
                                    5. Kuning untuk Bank Penyimpanan<br />
                                    </td>
                                </tr>  
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                	<td width="25%">Setoran :<br /><br />Dalam Tahun :</td>
                                  	<td align="center" width="45%" style="font-size:12px"><b>SURAT TANDA SETORAN</b><br /><br /><div align="left">Nomor :</div></td>
                                  	<td width="30%" style="font-size:12px">Penyetoran ini yang berakhir<br /><br />Telah dilakukan pada tanggal :</td>
                                </tr>  
			</table><br /><br />

            <table cellspacing="0"  cellpadding="5" border="0" width="100%">
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                	<td align="center">Bank : BPD Prov. Jateng Cabang Brebes</td>
                                </tr>  
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                	<td align="center">Rekening Nomor : 1.028.00001.2 &nbsp;&nbsp;(1)</td>
                                </tr>  
			</table><br />
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                	<td width="100%">Harap menerima uang sebesar <?php echo rupiah($cariuang['uang']);?> (<?php echo ucfirst(strtolower(terbilang($cariuang['uang'])));?> rupiah), Yaitu :</td>
                                </tr>  
			</table><br />

					<table cellspacing="0"  cellpadding="10" border="1" width="100%">
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<th width="10%" align="center">No. Urut</th>
											<th width="35%" align="center">Kode Rekening</th>
											<th width="40%" align="center">Uraian Rincian Obyek</th>
											<th width="15%" align="center">Jumlah (Rp)</th>
										</tr>  
		<?php
			$no=1;
			$carinamaa=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_rinciana2 where kodegabungana2='".$_POST['kodegabungana2']."'");
				while($baris_data=mysqli_fetch_array($carinamaa)){
					$data=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pns where nip='".$baris_data['nip']."'"));
		
		?>
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="10%" align="center" valign="top"><?php echo $no;?></td>
											<td width="35%"><?php echo $baris_data['kdgabungan'];?><br /><?php echo $subkegiatan['subkegiatan'];?><br /><?php echo $belanja['belanja'];?></td>
											<td width="35%" valign="top"><?php echo $cariuang['uraian'];?></td>
											<td width="15%" valign="top" align="right"><?php echo rupiah2($cariuang['uang']);?></td>
										</tr>  
		<?php $no++; }?>                                
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="85%" align="center" valign="top" colspan="3"><b>JUMLAH</b></td>
											<td width="15%" valign="top" align="right"><?php echo rupiah2($cariuang['uang']);?></td>
										</tr>  
					</table><br /><br /> 
					<table cellspacing="0"  cellpadding="2" border="0" width="100%">
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="50%" align="center">Kepala Unit Kerja</td>
											<td width="50%" align="center">Pemegang Kas / Kasir</td>
										</tr>  
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="50%"></td>
											<td width="50%" style="padding-bottom:50" align="center"></td>
										</tr>  
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="50%" align="center"><?php echo $datattd['namapa'];?></td>
											<td width="50%" align="center"><?php echo $datattd['namabendahara'];?></td>
										</tr>  
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="50%" align="center">NIP. <?php echo $datattd['nippa'];?></td>
											<td width="50%" align="center">NIP. <?php echo $datattd['nipbendahara'];?></td>
										</tr>  
                   </table><br /><br />
					<table cellspacing="0"  cellpadding="2" border="0" width="100%">
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="50%" align="center"></td>
											<td width="50%" align="center"style="padding-bottom:10">Uang tersebut diterima</td>
										</tr>  
										<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
											<td width="50%" align="center"></td>
											<td width="50%" align="center">Tanggal, .......................................</td>
										</tr>  
                   </table>
        <script>
        window.print() 
        </script>
