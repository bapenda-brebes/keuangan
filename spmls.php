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
if($_POST['peruntukan2']=="5"){
$cari=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_spm where nourut='".$_POST['nourut2']."'"));
	$nomor=explode("/",$cari['nospm']);
	$tahun=$cari['tahun'];
	$sumjmlgabungan=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjlmharga, sum(pph) as sumpph, sum(ppn) as sumppn, sum(daerah) as sumdaerah FROM persyaratanspm2 WHERE kodegabungana2='".$cari['kodegabungana2']."' and tahun='".$tahun."' and peruntukan='".$_POST['peruntukan2']."'");
		$sumarraygabungan=mysqli_fetch_array($sumjmlgabungan);
			$jmlhargaseluruhnya=$sumarraygabungan['sumjlmharga'];
			$jmlpph=$sumarraygabungan['sumpph'];
			$jmlppn=$sumarraygabungan['sumppn'];
			$jmldaerah=$sumarraygabungan['sumdaerah'];
			// kepanjangan tanggal 
			$tgl=substr($cari['tglspm'],8,2);//2021-01-06
			$bln=substr($cari['tglspm'],5,2);
			$thn=substr($cari['tglspm'],0,4);
			$tglbhsindonesia='tanggal '.terbilang($tgl).' bulan '.tgl_indonesia3($bln).' tahun '.terbilang($thn);
			//echo tgl_indonesia3($bln);
$carittd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_tahun where nourut='".$cari['ttd']."'"));
$carikodegabungana2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_rinciana2 where kodegabungana2='".$cari['kodegabungana2']."'"));
$carikegiatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kegiatan where kdkegiatan='".$carikodegabungana2['kdkegiatan']."'"));
$caridpa=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_dpa where nourut='".$cari['kodedpa']."'"));
$belanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_belanja where kdgabungan='".$carikodegabungana2['kdgabungan']."'"));
$subkegiatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_subkegiatan where kdsubkegiatan='".$carikodegabungana2['kdsubkegiatan']."'"));
$keperluan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_a2 where kodegabungana2='".$cari['kodegabungana2']."'"));
?>
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:20px; font-family:Arial, Helvetica, sans-serif">
                                	<td rowspan="3" width="10%"><img src="lambang3.png"></td>
                                  	<td align="center" width="90%"><b>PEMERINTAH KABUPATEN BREBES</b></td>
                                </tr>  
                                <tr style="font-size:24px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%"><b>BADAN PENDAPATAN DAERAH</b></td>
                                </tr>  
                                <tr style="font-size:13px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%">Jalan Veteran Nomor 11 Telp. (0283) 671545 Brebes 52212</td>
                                </tr>  
            </table><b><hr size="2px" color="#000000"></b><br />
            <table cellspacing="0"  cellpadding="2" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="10%">Nomor</td>
                                  	<td align="center" width="2%">:</td>
                                  	<td width="37%"><?php echo '900 / '.$nomor[0].' / '.$tahun;?></td>
                                  	<td width="10%"></td>
                                  	<td width="5%"></td>
                                  	<td width="36%">Brebes, <?php echo tgl_indonesia($cari['tglspm']);?></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="10%">Lampiran</td>
                                  	<td align="center" width="2%">:</td>
                                  	<td width="37%">1 (Satu) Berkas</td>
                                  	<td width="10%"></td>
                                  	<td width="5%"></td>
                                  	<td width="36%"></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="10%">Hal</td>
                                  	<td align="center" width="2%">:</td>
                                  	<td width="37%">Permohonan Penerbitan Surat</td>
                                  	<td width="10%"></td>
                                  	<td width="5%"></td>
                                  	<td width="36%">Kepada</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="10%"></td>
                                  	<td align="center" width="2%"></td>
                                  	<td width="37%">Perintah Pencairan Dana (SP2D)</td>
                                  	<td width="10%"></td>
                                  	<td width="5%">Yth :</td>
                                  	<td width="36%">Kepala Bidang Perbendaharaan</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="10%"></td>
                                  	<td align="center" width="2%"></td>
                                  	<td width="37%"></td>
                                  	<td width="10%"></td>
                                  	<td width="5%"></td>
                                  	<td width="36%">dan Kas Daerah BPKAD Kab. Brebes</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="10%"></td>
                                  	<td align="center" width="2%"></td>
                                  	<td width="37%"></td>
                                  	<td width="10%"></td>
                                  	<td width="5%"></td>
                                  	<td width="36%">Selaku Kuasa Bendahara Umum Daerah</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="10%"></td>
                                  	<td align="center" width="2%"></td>
                                  	<td width="37%"></td>
                                  	<td width="10%"></td>
                                  	<td width="5%"></td>
                                  	<td width="36%">di</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="10%"></td>
                                  	<td align="center" width="2%"></td>
                                  	<td width="37%"></td>
                                  	<td width="10%"></td>
                                  	<td width="5%"></td>
                                  	<td width="36%">BREBES</td>
                                </tr>  
			</table><br />                                
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td><p style="text-align:justify; text-indent:1in">Dengan Hormat,</p></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td><p style="text-align:justify; text-indent:1in; line-height:1.5">Bersama ini kami sampaikan permohonan untuk proses penyelesaian Surat Perintah Pencairan Dana (SP2D) pada OPD Badan Pendapatan Daerah Kabupaten Brebes atas Pengajuan Surat Perintah Membayar (SPM) kami dengan perincian sebagai berikut :</p></td>
                                </tr>  
			</table><br />                                
            <table cellspacing="0"  cellpadding="3" border="1" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="5%" align="center" rowspan="2">No</td>
                                  	<td align="center" width="90%" colspan="5">Surat Perintah Membayar</td>
                                  	<td width="5%" align="center" rowspan="2">Ket</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">Nomor</td>
                                  	<td align="center">Tanggal</td>
                                  	<td align="center">Uraian Keperluan</td>
                                  	<td align="center">Penerima</td>
                                  	<td align="center">Jumlah</td>
                                </tr>  
                                <tr style="font-size:13px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" valign="top" style="padding-top:1%; padding-bottom:1%">1</td>
                                  	<td valign="top" style="padding-top:1%; padding-bottom:1%; line-height:1.5"><?php echo $cari['nospm'];?></td>
                                  	<td width="15%"  valign="top" align="center" style="padding-top:1%; padding-bottom:1%; line-height:1.5"><?php echo tgl_indonesia2($cari['tglspm']);?></td>
                                  	<td valign="top" align="justify" style="padding-top:1%; padding-bottom:1%; line-height:1.5"><?php echo $keperluan['keperluan'];?></td>
                                  	<td align="center" valign="top" style="padding-top:1%; padding-bottom:1%; line-height:1.5"><?php echo $cari['penerima'];?></td>
                                  	<td align="right" width="20%" valign="top" style="padding-top:1%; padding-bottom:1%; line-height:1.5"><?php echo rupiah($jmlhargaseluruhnya);?></td>
                                  	<td align="center" valign="top" style="padding-top:1%; padding-bottom:1%; line-height:1.5"></td>
                                </tr>  
                                <tr style="font-size:13px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" valign="top" colspan="5" style="padding-top:1%; padding-bottom:1%">Jumlah Total</td>
                                  	<td align="right" width="20%" valign="top" style="padding-top:1%; padding-bottom:1%"><?php echo rupiah($jmlhargaseluruhnya);?></td>
                                  	<td align="center" valign="top" style="padding-top:1%; padding-bottom:1%"></td>
                                </tr>  
                                <tr style="font-size:13px; font-family:Arial, Helvetica, sans-serif">
                                  	<td valign="top" colspan="7" style="padding-top:1%; padding-bottom:1%">Terbilang : <?php echo terbilang($jmlhargaseluruhnya);?> Rupiah</td>
                                </tr>  
			</table><br />                                
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td><p style="text-align:justify; text-indent:1in">Demikian agar maklum dan atas perhatiannya kami ucapkan terima kasih.</p></td>
                                </tr>  
			</table><br /><br />                                
                                        
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5">PENGGUNA ANGGARAN</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5">BADAN PENDAPATAN DAERAH</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5; padding-bottom:7%">KABUPATEN BREBES</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5"><u><?php echo $carittd['namapa'];?></u></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5">NIP. <?php echo $carittd['nippa'];?></td>
                                </tr>  
			</table><br />                                
<p style="page-break-after:always">
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:20px; font-family:Arial, Helvetica, sans-serif">
                                	<td rowspan="3" width="10%"><img src="lambang3.png"></td>
                                  	<td align="center" width="90%"><b>PEMERINTAH KABUPATEN BREBES</b></td>
                                </tr>  
                                <tr style="font-size:24px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%"><b>BADAN PENDAPATAN DAERAH</b></td>
                                </tr>  
                                <tr style="font-size:13px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%">Jalan Veteran Nomor 11 Telp. (0283) 671545 Brebes 52212</td>
                                </tr>  
            </table><b><hr size="2px" color="#000000"></b><br />
            <table cellspacing="0"  cellpadding="2" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center"><u>SURAT PERNYATAAN PENGAJUAN SPM-BO</u></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">Nomor : <?php echo $cari['nospm'];?></td>
                                </tr>  
			</table><br />
            <table cellspacing="0"  cellpadding="5" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td><p style="text-align:justify; text-indent:1in; line-height:2">Sehubungan dengan Surat Perintah Membayar Langsung (SPM-LS) Nomor : <?php echo $cari['nospm'];?> <?php echo $tglbhsindonesia;?> (<?php echo tgl_indonesia2($cari['tglspm']);?>) yang kami ajukan sebesar <?php echo rupiah($jmlhargaseluruhnya);?>,- (<?php echo terbilang($jmlhargaseluruhnya);?> Rupiah) untuk keperluan <?php echo $keperluan['keperluan'];?> pada OPD Badan Pendapatan Daerah Kabupaten Brebes Tahun Anggaran <?php echo $tahun;?>, dengan ini menyatakan dengan sebenarnya bahwa :</p></td>
                                </tr>  
			</table>                                
            <table cellspacing="0"  cellpadding="5" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="2%" valign="top" style="line-height:2">1. </td>
                                  	<td align="justify" valign="top" style="line-height:2">Jumlah Pembayaran Langsung (LS) tersebut di atas akan dipergunakan untuk keperluan guna membiayai kegiatan yang telah kami laksanakan sesuai dengan DPA-OPD.</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="2%" valign="top" style="line-height:2">2. </td>
                                  	<td align="justify" valign="top" style="line-height:2">Jumlah Pembayaran Langsung (LS) tersebut akan digunakan untuk membiayai pengeluaran-pengeluaran menurut ketentuan yang berlaku, tidak untuk digunakan selain Pembayaran Langsung (LS).</td>
                                </tr>  
			</table>                                
            <table cellspacing="0"  cellpadding="5" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td><p style="text-align:justify; text-indent:1in; line-height:2">Demikian Surat Pernyataan ini dibuat untuk melengkapi persyaratan pengajuan SPM-LS pada OPD Badan Pendapatan Daerah Kabupaten Brebes</p></td>
                                </tr>  
			</table><br /><br />                                
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:3">Brebes, <?php echo tgl_indonesia($cari['tglspm']);?></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5">PENGGUNA ANGGARAN</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5">BADAN PENDAPATAN DAERAH</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5; padding-bottom:7%">KABUPATEN BREBES</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5"><u><?php echo $carittd['namapa'];?></u></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5">NIP. <?php echo $carittd['nippa'];?></td>
                                </tr>  
			</table><br />                                
<p style="page-break-after:always">
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:20px; font-family:Arial, Helvetica, sans-serif">
                                	<td rowspan="3" width="10%"><img src="lambang3.png"></td>
                                  	<td align="center" width="90%"><b>PEMERINTAH KABUPATEN BREBES</b></td>
                                </tr>  
                                <tr style="font-size:24px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%"><b>BADAN PENDAPATAN DAERAH</b></td>
                                </tr>  
                                <tr style="font-size:13px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%">Jalan Veteran Nomor 11 Telp. (0283) 671545 Brebes 52212</td>
                                </tr>  
            </table><b><hr size="2px" color="#000000"></b><br />
            <table cellspacing="0"  cellpadding="2" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center"><u>SURAT PERNYATAAN</u></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">Nomor : <?php echo $nomor[0].' / SP / '.$tahun;?></td>
                                </tr>  
			</table><br />
            <table cellspacing="0"  cellpadding="5" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td><p style="text-align:justify; text-indent:1in; line-height:1">Yang bertanda tangan di bawah ini :</p></td>
                                </tr>  
			</table>                               
            <table cellspacing="0"  cellpadding="5" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="20%" valign="top">Nama</td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td align="justify" valign="top"><?php echo $carittd['namappk'];?></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="20%" valign="top">NIP</td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td align="justify" valign="top"><?php echo $carittd['nipppk'];?></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="20%" valign="top">Jabatan</td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td align="justify" valign="top">Pejabat Penatausahaan Keuangan (PPK)</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="20%" valign="top">Perangkat Daerah</td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td align="justify" valign="top">BADAN PENDAPATAN DAERAH KABUPATEN BREBES</td>
                                </tr>  
			</table><br />                                
            <table cellspacing="0"  cellpadding="5" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td style="text-align:justify; line-height:2" colspan="4">Menyatakan bahwa telah melakukan verifikasi terhadap kegiatan-kegiatan pada tahun anggaran <?php echo $tahun;?> sebagaimana tercantum pada SPM Nomor : <?php echo $cari['nospm'];?> tanggal <?php echo tgl_indonesia2($cari['tglspm']);?> sebesar <?php echo rupiah($jmlhargaseluruhnya);?>,- sesuai dengan peraturan perundang-undangan yang berlaku dengan rincian kegiatan :</td>
                                </tr>  
                                <!--<tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td style="text-align:justify; line-height:2">Kegiatan : <?php echo $carikegiatan['kegiatan'];?></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td style="text-align:justify; line-height:2">Sebesar <?php echo rupiah($jmlharga);?> (<?php echo terbilang($jmlharga);?> Rupiah)</td>
                                </tr>-->  
                                <?php
								$nomorkegiatan=1;
								$datajenisgu=mysqli_query($GLOBALS["___mysqli_ston"], "select * from persyaratanspm2 where tahun='".$tahun."' and peruntukan='".$_POST['peruntukan2']."' and kodegabungana2='".$cari['kodegabungana2']."' group by kdkegiatan order by kdkegiatan");
									while($arraya=mysqli_fetch_array($datajenisgu)){
										$sumjmlgabungan=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjlmharga FROM persyaratanspm2 WHERE kdkegiatan='".$arraya['kdkegiatan']."' and kodegabungana2='".$cari['kodegabungana2']."' and tahun='".$tahun."' and peruntukan='".$_POST['peruntukan2']."'");
											$sumarraygabungan=mysqli_fetch_array($sumjmlgabungan);
												$jmlharga=$sumarraygabungan['sumjlmharga'];
												//$jmlpph=$sumarraygabungan['sumpph'];
												//$jmlppn=$sumarraygabungan['sumppn'];
												//$jmldaerah=$sumarraygabungan['sumdaerah'];
			?>
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                	<td width="100%">Kegiatan : <?php echo $arraya['kegiatan'];?> Rp. <?php echo rupiah2($jmlharga);?></td>
                                </tr>
                                <?php $nomorkegiatan++; }?>
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                	<td width="100%">Terbilang : <?php echo terbilang($jmlharga);?> Rupiah.</td>
                                </tr>
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td style="text-align:justify; line-height:2" colspan="4">Demikian Surat Pernyataan ini dibuat dengan sebenarnya dan dapat dipergunakan sebagai persyaratan pengajuan SPM</td>
                                </tr>  
			</table><br /><br /><br /><br />                        
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:3">Brebes, <?php echo tgl_indonesia($cari['tglspm']);?></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5">PEJABAT PENATAUSAHAAN KEUANGAN (PPK)</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5">BADAN PENDAPATAN DAERAH</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5; padding-bottom:7%">KABUPATEN BREBES</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5"><u><?php echo $carittd['namappk'];?></u></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5">NIP. <?php echo $carittd['nipppk'];?></td>
                                </tr>  
			</table><br />                                
<p style="page-break-after:always">
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:20px; font-family:Arial, Helvetica, sans-serif">
                                	<td rowspan="3" width="10%"><img src="lambang3.png"></td>
                                  	<td align="center" width="90%"><b>PEMERINTAH KABUPATEN BREBES</b></td>
                                </tr>  
                                <tr style="font-size:24px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%"><b>BADAN PENDAPATAN DAERAH</b></td>
                                </tr>  
                                <tr style="font-size:13px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%">Jalan Veteran Nomor 11 Telp. (0283) 671545 Brebes 52212</td>
                                </tr>  
            </table><b><hr size="2px" color="#000000"></b><br />
            <table cellspacing="0"  cellpadding="2" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center"><u>SURAT PERNYATAAN TANGGUNG JAWAB MUTLAK (SPTJM)</u></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">Nomor : <?php echo $nomor[0];?></td>
                                </tr>  
			</table><br />
            <table cellspacing="0"  cellpadding="5" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td><p style="text-align:justify; text-indent:1in; line-height:1">Yang bertanda tangan di bawah ini :</p></td>
                                </tr>  
			</table>                               
            <table cellspacing="0"  cellpadding="5" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="20%" valign="top">Nama</td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td align="justify" valign="top"><?php echo $carittd['namapa'];?></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="20%" valign="top">NIP</td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td align="justify" valign="top"><?php echo $carittd['nippa'];?></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="20%" valign="top">Jabatan</td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td align="justify" valign="top">KEPALA OPD BADAN PENDAPATAN DAERAH SELAKU PENGGUNA ANGGARAN</td>
                                </tr>  
			</table><br />                                
            <table cellspacing="0"  cellpadding="5" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td style="text-align:justify; line-height:2">Menyatakan dengan sesungguhnya bahwa :</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td style="text-align:justify; line-height:2">Dengan ini menyatakan bahwa saya bertanggung jawab penuh terhadap kebenaran perhitungan dan penetapan besaran serta penggunaan dana sebagaimana tertuang dalam DPA Nomor : <?php echo $caridpa['nomordpa'];?> tanggal : <?php echo tgl_indonesia2($caridpa['tgldpa']);?> atas pengajuan SPM Nomor : <?php echo $cari['nospm'];?> tanggal : <?php echo tgl_indonesia($cari['tglspm']);?> sebesar <?php echo rupiah($jmlhargaseluruhnya);?>,- (<?php echo terbilang($jmlhargaseluruhnya);?> Rupiah)</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td style="text-align:justify; line-height:2">Apabila di kemudian hari terjadi penyimpangan terhadap penetapan dan perhitungan biaya serta penggunaan dana APBD tersebut di atas sehingga kemudian menimbulkan kerugian daerah, maka saya siap mengganti dan menyetorkan kerugian tersebut ke Kas Umum Daerah Kabupaten Brebes dan bersedia dituntut sesuai peraturan perundangan yang berlaku.</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td style="text-align:justify; line-height:2">Demikian Surat Pernyataan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</td>
                                </tr>  

			</table><br /><br /><br /><br />                        
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:3">Brebes, <?php echo tgl_indonesia($cari['tglspm']);?></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5">PENGGUNA ANGGARAN</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5">BADAN PENDAPATAN DAERAH</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5; padding-bottom:7%">KABUPATEN BREBES</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5"><u><?php echo $carittd['namapa'];?></u></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5">NIP. <?php echo $carittd['nippa'];?></td>
                                </tr>  
			</table><br />                                

<p style="page-break-after:always">
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:20px; font-family:Arial, Helvetica, sans-serif">
                                	<td rowspan="3" width="10%"><img src="lambang3.png"></td>
                                  	<td align="center" width="90%"><b>PEMERINTAH KABUPATEN BREBES</b></td>
                                </tr>  
                                <tr style="font-size:24px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%"><b>BADAN PENDAPATAN DAERAH</b></td>
                                </tr>  
                                <tr style="font-size:13px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%">Jalan Veteran Nomor 11 Telp. (0283) 671545 Brebes 52212</td>
                                </tr>  
            </table><b><hr size="2px" color="#000000"></b><br />
            <table cellspacing="0"  cellpadding="2" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center"><u>SURAT PERNYATAAN TANGGUNG JAWAB BELANJA</u></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">Nomor : <?php echo $cari['nospm'];?></td>
                                </tr>  
			</table><br />
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="30%" valign="top" style="line-height:1.5">Nama SKPD</td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td align="justify" valign="top">BADAN PENDAPATAN DAERAH KABUPATEN BREBES</td>
                                </tr>  
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="30%" valign="top" style="line-height:1.5">Nomor dan Tanggal DPA/DPPA</td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td align="justify" valign="top"><?php echo $caridpa['nomordpa'];?> Tanggal <?php echo tgl_indonesia($caridpa['tgldpa']);?></td>
                                </tr>  
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="30%" valign="top" style="line-height:1.5">Sumber Dana</td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td align="justify" valign="top"><?php echo $cari['sumberdana'];?></td>
                                </tr>  
			</table><br />                                
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td style="text-align:justify; line-height:1.5; text-indent:1in">Yang bertandatangan di bawah ini Pengguna Anggaran SKPD Badan Pendapatan Daerah Kabupaten Brebes menyatakan bahwa saya bertanggung jawab secara formal dan material atas segala pengeluaran yang dibayarkan kepada yang berhak menerima serta kebenaran perhitungan dan setoran pajak yang dipungut atas pembayaran tersebut dengan perincian sebagai berikut :</td>
                                </tr>  
			</table><br />                   

<?php			
				
		$no=1;
			$datajenisgu=mysqli_query($GLOBALS["___mysqli_ston"], "select * from persyaratanspm2 where tahun='".$tahun."' and peruntukan='".$_POST['peruntukan2']."' and kodegabungana2='".$cari['kodegabungana2']."' group by kdkegiatan order by kdkegiatan");
			?>
            <table cellspacing="0"  cellpadding="3" border="1" width="100%">
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="5%" align="center" rowspan="2">No</td>
                                  	<td align="center" rowspan="2">Kode Rekening</td>
                                  	<td align="center" rowspan="2">Penerima</td>
                                  	<td align="center" rowspan="2">Uraian</td>
                                  	<td align="center" colspan="2">Bukti</td>
                                  	<td align="center" rowspan="2">Nominal<br>(Rp)</td>
                                  	<td align="center" colspan="3">Pajak Yang Dipungut</td>
                                </tr>  
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">Tanggal</td>
                                  	<td align="center">Nomor</td>
                                  	<td align="center">PPN (Rp)</td>
                                  	<td align="center">PPh (Rp)</td>
                                  	<td align="center">Daerah (Rp)</td>
                                </tr>  
                                <?php while($arraya=mysqli_fetch_array($datajenisgu)){
							//$sumjmlgabungan=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlgab FROM jenisgu WHERE kdgabungan='".$arraya2['kdgabungan']."' and tahun='".$_POST['tahun']."' and status='Final' and peruntukan='".$_POST['peruntukan']."'");
								//$sumarraygabungan=mysqli_fetch_array($sumjmlgabungan);
									//$jmlgabungan=$sumarraygabungan['sumjmlgab'];
							
							?>
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="5%" align="center" valign="top" style="line-height:1.5"></td>
                                  	<td valign="top" style="line-height:1.5" colspan="9"><b><?php echo strtoupper($arraya['kegiatan']);?></b></td>
                                </tr>  
                                <?php 
								$nooo=1;
								$datajenisgu2=mysqli_query($GLOBALS["___mysqli_ston"], "select * from persyaratanspm2 where kdkegiatan='".$arraya['kdkegiatan']."' and tahun='".$tahun."' and peruntukan='".$_POST['peruntukan2']."' and kodegabungana2='".$cari['kodegabungana2']."' group by kdsubkegiatan order by kdsubkegiatan");
								?>
                                <?php while($arraya2=mysqli_fetch_array($datajenisgu2)){
									
							$sumjmlgabungan=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga, sum(ppn) as sumppn, sum(pph) as sumpph, sum(daerah) as sumdaerah FROM persyaratanspm2 WHERE kdsubkegiatan='".$arraya2['kdsubkegiatan']."' and tahun='".$tahun."' and peruntukan='".$_POST['peruntukan2']."' and kodegabungana2='".$cari['kodegabungana2']."' group by kdsubkegiatan");
							$sumarraygabungan=mysqli_fetch_array($sumjmlgabungan);
								$jmlhargakegiatan=$sumarraygabungan['sumjmlharga'];
								$jmlpphkegiatan=$sumarraygabungan['sumpph'];
								$jmlppnkegiatan=$sumarraygabungan['sumppn'];
								$jmldaerahkegiatan=$sumarraygabungan['sumdaerah'];
							
							?>
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="5%" align="center" valign="top" style="line-height:1.5"></td>
                                  	<td valign="top" style="line-height:1.5" colspan="9"><i><b><?php echo $arraya2['subkegiatan'];?></b></i></td>
                                </tr>  
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="5%" align="center" valign="top" style="line-height:1.5"></td>
                                  	<td valign="top" style="line-height:1.5" colspan="9"><i><b><?php echo $arraya2['keperluan'];?></b></i></td>
                                </tr>  

                                <?php 
								$noo=1;
								$datajenisgu3=mysqli_query($GLOBALS["___mysqli_ston"], "select * from persyaratanspm2 where kdkegiatan='".$arraya2['kdkegiatan']."' and kdsubkegiatan='".$arraya2['kdsubkegiatan']."' and tahun='".$tahun."' and peruntukan='".$_POST['peruntukan2']."' and kodegabungana2='".$cari['kodegabungana2']."' group by kdgabungan order by kdgabungan");
								?>
                                <?php while($arraya3=mysqli_fetch_array($datajenisgu3)){
									$jenisbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenisbelanja where nourut='".$arraya3['jenisbelanja']."'"));
									$noa2=$arraya3['nomora2'].'/'.$jenisbelanja['keterangan'].'/'.$arraya3['kodebagian'].'/'.$arraya3['tahun'];
									
									$databelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_belanja WHERE kdgabungan='".$arraya3['kdgabungan']."'"));
									
							$sumjmlgabungan=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjlmharga, sum(pph) as sumpph, sum(ppn) as sumppn, sum(daerah) as sumdaerah FROM persyaratanspm2 WHERE kdgabungan='".$arraya3['kdgabungan']."' and tahun='".$tahun."' and peruntukan='".$_POST['peruntukan2']."' and kodegabungana2='".$cari['kodegabungana2']."'");
								$sumarraygabungan=mysqli_fetch_array($sumjmlgabungan);
									$jmlharga=$sumarraygabungan['sumjlmharga'];
									$jmlpph=$sumarraygabungan['sumpph'];
									$jmlppn=$sumarraygabungan['sumppn'];
									$jmldaerah=$sumarraygabungan['sumdaerah'];
							
							?>
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="5%" align="center" valign="top" style="line-height:1.5"><?php echo $noo;?></td>
                                  	<td valign="top" style="line-height:1.5"><?php echo $arraya3['kdsubkegiatan'];?>.<br><?php echo $databelanja['kdbelanja'];?></td>
                                  	<td valign="top" style="line-height:1.5"><?php echo $arraya3['penerima'];?></td>
                                  	<td valign="top" style="line-height:1.5"><?php echo $databelanja['belanja'];?></td>
                                  	<td align="top" style="line-height:1.5"><?php echo tgl_indonesia($arraya3['tglvalidasi']);?></td>
                                  	<td align="top" style="line-height:1.5"><?php echo $noa2;?></td>
                                  	<td align="right" valign="top" width="12%" style="line-height:1.5"><?php echo rupiah2($jmlharga);?></td>
                                  	<td align="right" valign="top" width="12%" style="line-height:1.5"><?php echo rupiah2($jmlppn);?></td>
                                  	<td align="right" valign="top" width="12%" style="line-height:1.5"><?php echo rupiah2($jmlpph);?></td>
                                  	<td align="right" valign="top" width="12%" style="line-height:1.5"><?php echo rupiah2($jmldaerah);?></td>
                                </tr>  

							<?php $noo++;}?>

                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="5%" align="center" valign="top" style="line-height:1.5"></td>
                                  	<td valign="top" style="line-height:1.5" colspan="3" align="center"><b>Jumlah</b></td>
                                  	<td align="center" style="line-height:1.5"></td>
                                  	<td align="center" style="line-height:1.5"></td>
                                  	<td align="right" valign="top" width="12%" style="line-height:1.5"><b><?php echo rupiah2($jmlhargakegiatan);?></b></td>
                                  	<td align="right" valign="top" width="12%" style="line-height:1.5"><b><?php echo rupiah2($jmlppnkegiatan);?></b></td>
                                  	<td align="right" valign="top" width="12%" style="line-height:1.5"><b><?php echo rupiah2($jmlpphkegiatan);?></b></td>
                                  	<td align="right" valign="top" width="12%" style="line-height:1.5"><b><?php echo rupiah2($jmldaerahkegiatan);?></b></td>
                                </tr>  
							<?php $nooo++;}?>
							<?php $no++;}?>
<?php
	$sumjmlgabungan=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjlmharga, sum(pph) as sumpph, sum(ppn) as sumppn, sum(daerah) as sumdaerah FROM persyaratanspm2 WHERE tahun='".$tahun."' and peruntukan='".$_POST['peruntukan2']."' and kodegabungana2='".$cari['kodegabungana2']."'");
		$sumarraygabungan=mysqli_fetch_array($sumjmlgabungan);
			$jmlharga=$sumarraygabungan['sumjlmharga'];
			$jmlpph=$sumarraygabungan['sumpph'];
			$jmlppn=$sumarraygabungan['sumppn'];
			$jmldaerah=$sumarraygabungan['sumdaerah'];

?>
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" colspan="6" valign="top" style="line-height:1.5"><b>JUMLAH TOTAL</b></td>
                                  	<td align="right" valign="top" width="12%" style="line-height:1.5"><b><?php echo rupiah2($jmlharga);?></b></td>
                                  	<td align="right" valign="top" width="12%" style="line-height:1.5"><b><?php echo rupiah2($jmlppn);?></b></td>
                                  	<td align="right" valign="top" width="12%" style="line-height:1.5"><b><?php echo rupiah2($jmlpph);?></b></td>
                                  	<td align="right" valign="top" width="12%" style="line-height:1.5"><b><?php echo rupiah2($jmldaerah);?></b></td>
                                </tr>  
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td colspan="10" valign="top" style="line-height:1.5; text-indent:0.5in"><b>Terbilang : <?php echo terbilang($jmlharga);?></b></td>
                                </tr>  
			</table><br />
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td style="text-align:justify; line-height:1.5; text-indent:1in">Bukti - bukti pengeluaran dan asli setoran pajak (SSP/BPN) yang dipungut oleh Bendahara Pengeluaran tersebut diatas disimpan oleh Pengelola Keuangan SKPD kami sesuai dengan ketentuan yang berlaku untuk kelengkapan administrasi dan pemeriksaan Aparat Pengawasan Fungsional.</td>
                                </tr>  
			</table><br />                   
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td style="text-align:justify; line-height:1.5; text-indent:1in">Demikian Surat Pernyataan ini dibuat dengan sebenarnya.</td>
                                </tr>  
			</table><br /><br /><br />                   
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:3">Brebes, <?php echo tgl_indonesia($cari['tglspm']);?></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5">PENGGUNA ANGGARAN</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5">BADAN PENDAPATAN DAERAH</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5; padding-bottom:7%">KABUPATEN BREBES</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5"><u><?php echo $carittd['namapa'];?></u></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5">NIP. <?php echo $carittd['nippa'];?></td>
                                </tr>  
			</table>            
<p style="page-break-after:always">
<?php $datajenisgu=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from persyaratanspm2 where tahun='".$tahun."' and peruntukan='".$_POST['peruntukan2']."' and kodegabungana2='".$cari['kodegabungana2']."' group by kdkegiatan order by kdkegiatan"));
?>
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:18px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="100%" align="center">CEK LIST PENELITIAN KELENGKAPAN PENGAJUAN SPP-BO-GJ</td>
                                </tr>  
                                <tr style="font-size:18px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="100%" align="center">GAJI KEPADA BENDAHARA PENGELUARAN</td>
                                </tr>  
			</table><br />                                
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="30%">SPP-LS Nomor/Tanggal</td>
                                  	<td width="2%" align="center">:</td>
                                  	<td width="68%"><?php echo $cari['nospm'];?></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="30%">SKPD</td>
                                  	<td width="2%" align="center">:</td>
                                  	<td width="68%">BAPENDA Kabupaten Brebes</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="30%">Nama Penerima/Rekanan</td>
                                  	<td width="2%" align="center">:</td>
                                  	<td width="68%"><?php echo $datajenisgu['penerima'];?></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="30%">Pekerjaan</td>
                                  	<td width="2%" align="center">:</td>
                                  	<td width="68%"><?php echo $datajenisgu['keperluan'];?></td>
                                </tr>  
			</table><br />
            <table cellspacing="0"  cellpadding="3" border="1" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">NO</td>
                                  	<td align="center">URAIAN</td>
                                  	<td align="center">CEK LIST</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">1</td>
                                  	<td>Surat Pengantar SPP - LS Gaji dan Tunjangan</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">2</td>
                                  	<td>Ringkasan SPP - LS Gaji dan Tunjangan</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">3</td>
                                  	<td>Rincian SPP - LS Gaji dan Tunjangan</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">4</td>
                                  	<td>Daftar Gaji Induk</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">5</td>
                                  	<td>Daftar Kekurangan Gaji</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">6</td>
                                  	<td>Daftar TPP</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">7</td>
                                  	<td>Rekap Daftar Gaji bulan bersangkutan per Gol / Ruang</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">8</td>
                                  	<td>Daftar Perbedaan Gaji/TPP bulan lalu dengan bulan berjalan</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">9</td>
                                  	<td>A2</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">10</td>
                                  	<td>SK CPNS</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">11</td>
                                  	<td>SK PNS</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">12</td>
                                  	<td>SK Kenaikan Gaji Berkala</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">13</td>
                                  	<td>SK Kenaikan Pangkat</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">14</td>
                                  	<td>SK Jabatan</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">15</td>
                                  	<td>Surat Pernyataan Pelantikan</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">16</td>
                                  	<td>Surat Pernyataan Masih Menduduki Jabatan</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">17</td>
                                  	<td>Surat Pernyataan Masih Melaksanakan Tugas</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">18</td>
                                  	<td>SKPP</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">19</td>
                                  	<td>Daftar Keluarga KP4</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">20</td>
                                  	<td>Foto Copy Surat Nikah</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">21</td>
                                  	<td>Foto Copy Akta Kelahiran</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">22</td>
                                  	<td>Surat Keterangan Masih Sekolah</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">23</td>
                                  	<td>Akta Perceraian</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">24</td>
                                  	<td>Surat Kematian</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">25</td>
                                  	<td>Surat Kendali Kegiatan</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">26</td>
                                  	<td>Surat Pernyataan Tanggung Jawab dari Pengguna Anggaran</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">27</td>
                                  	<td>Surat Keputusan Lain Yang Mengakibatkan Penambahan/Pengurangan Gaji</td>
                                  	<td></td>
                                </tr>  
			</table>                                
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:3">Brebes, <?php echo tgl_indonesia($cari['tglspm']);?></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5">PEJABAT PENATAUSAHAAN KEUANGAN (PPK)</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5">BADAN PENDAPATAN DAERAH</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5; padding-bottom:7%">KABUPATEN BREBES</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5"><u><?php echo $carittd['namappk'];?></u></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5">NIP. <?php echo $carittd['nipppk'];?></td>
                                </tr>  
			</table><br />                                

<p style="page-break-after:always">
<?php $datajenisgu=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from persyaratanspm2 where tahun='".$tahun."' and peruntukan='".$_POST['peruntukan2']."' and kodegabungana2='".$cari['kodegabungana2']."' group by kdkegiatan order by kdkegiatan"));
?>
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:18px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="100%" align="center">CEK LIST PENELITIAN KELENGKAPAN PENGAJUAN SPP-BO</td>
                                </tr>  
                                <tr style="font-size:18px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="100%" align="center">NON GAJI KEPADA BENDAHARA PENGELUARAN</td>
                                </tr>  
			</table><br />                                
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="30%">SPP-LS Nomor/Tanggal</td>
                                  	<td width="2%" align="center">:</td>
                                  	<td width="68%"><?php echo $cari['nospm'];?></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="30%">SKPD</td>
                                  	<td width="2%" align="center">:</td>
                                  	<td width="68%">BKPSDMD Kabupaten Brebes</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="30%">Nama Penerima/Rekanan</td>
                                  	<td width="2%" align="center">:</td>
                                  	<td width="68%"><?php echo $datajenisgu['penerima'];?></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="30%">Pekerjaan</td>
                                  	<td width="2%" align="center">:</td>
                                  	<td width="68%"><?php echo $datajenisgu['keperluan'];?></td>
                                </tr>  
			</table><br />
            <table cellspacing="0"  cellpadding="3" border="1" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">NO</td>
                                  	<td align="center">URAIAN</td>
                                  	<td align="center">CEK LIST</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">1</td>
                                  	<td>Surat Pengantar SPP - LS</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">2</td>
                                  	<td>Ringkasan SPP - LS</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">3</td>
                                  	<td>Rincian SPP - LS</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">4</td>
                                  	<td>Salinan SPD</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">5</td>
                                  	<td>Salinan DPA/DPPA</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">6</td>
                                  	<td>Surat Edaran</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">7</td>
                                  	<td>A2</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">8</td>
                                  	<td>Daftar Honorarium Tenaga Harian Lepas</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">9</td>
                                  	<td>Daftar Honorarium Tenaga Kontrak</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">10</td>
                                  	<td>Daftar Honorarium Wiyata Bhakti/Pramu Kantor</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">11</td>
                                  	<td>Surat Keputusan / Surat Perintah Tugas</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">12</td>
                                  	<td>Daftar Nominatif Penerima Honorarium</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">13</td>
                                  	<td>Surat Undangan Pelaksanaan / Kepada Narasumber</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">14</td>
                                  	<td>Daftar Hadir</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">15</td>
                                  	<td>Daftar Nominatif Rincian Perjalanan Dinas yang akan dilaksanakan</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">16</td>
                                  	<td>Struk / printout BBM</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">17</td>
                                  	<td>Kwitansi / Faktur Obat-obatan</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">18</td>
                                  	<td>Kwitansi Biaya Makan Minum</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">19</td>
                                  	<td>Kwitansi Biaya Penyelenggaraan Pendidikan</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">20</td>
                                  	<td>Rekening Telepon</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">21</td>
                                  	<td>Rekening Listrik</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">22</td>
                                  	<td>Rekening Air</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">23</td>
                                  	<td>Rincian Biaya Pemilihan Kades</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">24</td>
                                  	<td>Rincian Biaya Pilkada</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">25</td>
                                  	<td>Rincian Biaya Penyusunan APBD</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">26</td>
                                  	<td>Surat Pengesahan SPJ bulan sebelumnya</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">27</td>
                                  	<td>Surat Pernyataan Tanggung Jawab dari Pengguna Anggaran</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">28</td>
                                  	<td>Kartu Kendali Kegiatan</td>
                                  	<td></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">29</td>
                                  	<td>Bukti Pengeluaran lain yang sah</td>
                                  	<td></td>
                                </tr>  
			</table>                                
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:3">Brebes, <?php echo tgl_indonesia($cari['tglspm']);?></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5">PEJABAT PENATAUSAHAAN KEUANGAN (PPK)</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5">BADAN PENDAPATAN DAERAH</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5; padding-bottom:7%">KABUPATEN BREBES</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5"><u><?php echo $carittd['namappk'];?></u></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5">NIP. <?php echo $carittd['nipppk'];?></td>
                                </tr>  
			</table><br />                                
                                            
<?php }else{
	include'spmgu.php';?>
<?php }?>
<script>
window.print() 
</script>

</body>
</html>