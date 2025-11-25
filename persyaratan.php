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
$cari=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_a2 where nourut='".$_POST['nourut2']."'"));
if($cari['jenisbelanja']=="1"){
	$nomor=explode("/",$cari['nospm']);
	$tahun=$cari['tahun'];
	$sumjmlharga=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga, sum(ppn) as sumppn, sum(pph) as sumpph FROM tb_rinciana2 WHERE kodegabungana2='".$cari['kodegabungana2']."' and tahun='".$tahun."'");
		$sumarray=mysqli_fetch_array($sumjmlharga);
			$jmlharga=$sumarray['sumjmlharga'];
			$jmlppn=$sumarray['sumppn'];
			$jmlpph=$sumarray['sumpph'];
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

?>
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:20px; font-family:Arial, Helvetica, sans-serif">
                                	<td rowspan="3" width="10%"><img src="lambang3.png"></td>
                                  	<td align="center" width="90%"><b>PEMERINTAH KABUPATEN BREBES</b></td>
                                </tr>  
                                <tr style="font-size:20px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%"><b>DINAS PENDIDIKAN PEMUDA DAN OLAHRAGA</b></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%">Jalan Jendral Sudirman Nomor 187 Telpon (0283) 671157 Brebes</td>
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
                                  	<td><p style="text-align:justify; text-indent:1in; line-height:1.5">Bersama ini kami sampaikan permohonan untuk proses penyelesaian Surat Perintah Pencairan Dana (SP2D) pada OPD Dinas Pendidikan Pemuda dan Olahraga Kabupaten Brebes atas Pengajuan Surat Perintah Mmembayar (SPM) kami dengan perincian sebagai berikut :</p></td>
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
                                  	<td valign="top" align="justify" style="padding-top:1%; padding-bottom:1%; line-height:1.5"><?php echo $cari['keperluan'];?></td>
                                  	<td align="center" valign="top" style="padding-top:1%; padding-bottom:1%; line-height:1.5"><?php echo $cari['penerima'];?></td>
                                  	<td align="right" width="20%" valign="top" style="padding-top:1%; padding-bottom:1%; line-height:1.5"><?php echo rupiah($jmlharga);?></td>
                                  	<td align="center" valign="top" style="padding-top:1%; padding-bottom:1%; line-height:1.5"></td>
                                </tr>  
                                <tr style="font-size:13px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" valign="top" colspan="5" style="padding-top:1%; padding-bottom:1%">Jumlah Total</td>
                                  	<td align="right" width="20%" valign="top" style="padding-top:1%; padding-bottom:1%"><?php echo rupiah($jmlharga);?></td>
                                  	<td align="center" valign="top" style="padding-top:1%; padding-bottom:1%"></td>
                                </tr>  
                                <tr style="font-size:13px; font-family:Arial, Helvetica, sans-serif">
                                  	<td valign="top" colspan="7" style="padding-top:1%; padding-bottom:1%">Terbilang : <?php echo terbilang($jmlharga);?> Rupiah</td>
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
                                  	<td width="50%" align="center" style="line-height:1.5">DINAS PENDIDIKAN PEMUDA DAN OLAHRAGA</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5; padding-bottom:6%">KABUPATEN BREBES</td>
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
                                <tr style="font-size:20px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%"><b>DINAS PENDIDIKAN PEMUDA DAN OLAHRAGA</b></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%">Jalan Jendral Sudirman Nomor 187 Telpon (0283) 671157 Brebes</td>
                                </tr>  
            </table><b><hr size="2px" color="#000000"></b><br />
            <table cellspacing="0"  cellpadding="2" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center"><u>SURAT PERNYATAAN PENGAJUAN SPM-LS</u></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center"><?php echo $cari['nospm'];?></td>
                                </tr>  
			</table><br />
            <table cellspacing="0"  cellpadding="5" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td><p style="text-align:justify; text-indent:1in; line-height:1.5">Sehubungan dengan Surat Perintah Membayar Langsung (SPM-LS) Nomor : <?php echo $cari['nospm'];?> <?php echo $tglbhsindonesia;?> (<?php echo tgl_indonesia2($cari['tglspm']);?>) yang kami ajukan sebesar <?php echo rupiah($jmlharga);?>,- (<?php echo terbilang($jmlharga);?> Rupiah) untuk keperluan <?php echo $cari['keperluan'];?> pada OPD Dinas Pendidikan Pemuda dan Olahraga Kabupaten Brebes Tahun Anggaran <?php echo $tahun;?>, dengan ini menyatakan dengan sebenarnya bahwa :</p></td>
                                </tr>  
			</table><br />                                
            <table cellspacing="0"  cellpadding="5" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="2%" valign="top">1. </td>
                                  	<td align="justify" valign="top" style="line-height:1.5">Jumlah Pembayaran Langsung (LS) tersebut di atas akan dipergunakan untuk keperluan guna membiayai kegiatan yang telah kami laksanakan sesuai dengan DPA-OPD.</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="2%" valign="top">2. </td>
                                  	<td align="justify" valign="top" style="line-height:1.5">Jumlah Pembayaran Langsung (LS) tersebut akan digunakan untuk membiayai pengeluaran-pengeluaran menurut ketentuan yang berlaku, tidak untuk digunakan selain Pembayaran Langsung (LS).</td>
                                </tr>  
			</table><br />                                
            <table cellspacing="0"  cellpadding="5" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td><p style="text-align:justify; text-indent:1in; line-height:1.5">Demikian Surat Pernyataan ini dibuat untuk melengkapi persyaratan pengajuan SPM-LS pada OPD Dinas Pendidikan Pemuda dan Olahraga Kabupaten Brebes</p></td>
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
                                  	<td width="50%" align="center" style="line-height:1.5">DINAS PENDIDIKAN PEMUDA DAN OLAHRAGA</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5; padding-bottom:6%">KABUPATEN BREBES</td>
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
                                <tr style="font-size:20px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%"><b>DINAS PENDIDIKAN PEMUDA DAN OLAHRAGA</b></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%">Jalan Jendral Sudirman Nomor 187 Telpon (0283) 671157 Brebes</td>
                                </tr>  
            </table><b><hr size="2px" color="#000000"></b><br />
            <table cellspacing="0"  cellpadding="2" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center"><u>SURAT PERNYATAAN</u></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center"><?php echo $nomor[0].' / SP / '.$tahun;?></td>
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
                                  	<td width="20%" valign="top">Perangkat daerah</td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td align="justify" valign="top">DINAS PENDIDIKAN PEMUDA DAN OLAHRAGA KABUPATEN BREBES</td>
                                </tr>  
			</table><br />                                
            <table cellspacing="0"  cellpadding="5" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td style="text-align:justify; line-height:2">Menyatakan bahwa telah melakukan verifikasi terhadap kegiatan-kegiatan pada tahun anggaran <?php echo $tahun;?> sebagaimana tercantum pada SPM Nomor : <?php echo $cari['nospm'];?> tanggal <?php echo tgl_indonesia2($cari['tglspm']);?> sebesar <?php echo rupiah($jmlharga);?>,- sesuai dengan peraturan perundang-undangan yang berlaku dengan rincian kegiatan :</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td style="text-align:justify; line-height:2">Kegiatan : <?php echo $carikegiatan['kegiatan'];?></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td style="text-align:justify; line-height:2">Sebesar <?php echo rupiah($jmlharga);?> (<?php echo terbilang($jmlharga);?>) Rupiah</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td style="text-align:justify; line-height:2">Demikian Surat Pernyataan ini dibuat dengan sebenarnya dan dapat dipergunakan sebagai persyaratan pengajuan SPM</td>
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
                                  	<td width="50%" align="center" style="line-height:1.5">DINAS PENDIDIKAN PEMUDA DAN OLAHRAGA</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5; padding-bottom:6%">KABUPATEN BREBES</td>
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
                                <tr style="font-size:20px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%"><b>DINAS PENDIDIKAN PEMUDA DAN OLAHRAGA</b></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%">Jalan Jendral Sudirman Nomor 187 Telpon (0283) 671157 Brebes</td>
                                </tr>  
            </table><b><hr size="2px" color="#000000"></b><br />
            <table cellspacing="0"  cellpadding="2" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center"><u>SURAT PERNYATAAN TANGGUNG JAWAB MUTLAK (SPTMJ)</u></td>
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
                                  	<td align="justify" valign="top">KEPALA OPD DINAS PENDIDIKAN PEMUDA DAN OLAHRAGA SELAKU PENGGUNA ANGGARAN</td>
                                </tr>  
			</table><br />                                
            <table cellspacing="0"  cellpadding="5" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td style="text-align:justify; line-height:2">Menyatakan dengan sesungguhnya bahwa :</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td style="text-align:justify; line-height:2">Dengan ini menyatakan bahwa saya bertanggung jawab penuh terhadap kebenaran perhitungan dan penetapan besaran serta penggunaan dana sebagaimana tertuang dalam DPA Nomor : <?php echo $caridpa['nomordpa'];?> tanggal : <?php echo tgl_indonesia2($caridpa['tgldpa']);?> atas pengajuan SPM Nomor : <?php echo $cari['nospm'];?> tanggal : <?php echo tgl_indonesia($cari['tglspm']);?> sebesar <?php echo rupiah($jmlharga);?>,- (<?php echo terbilang($jmlharga);?>) Rupiah</td>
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
                                  	<td width="50%" align="center" style="line-height:1.5">DINAS PENDIDIKAN PEMUDA DAN OLAHRAGA</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5; padding-bottom:6%">KABUPATEN BREBES</td>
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
                                <tr style="font-size:20px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%"><b>DINAS PENDIDIKAN PEMUDA DAN OLAHRAGA</b></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%">Jalan Jendral Sudirman Nomor 187 Telpon (0283) 671157 Brebes</td>
                                </tr>  
            </table><b><hr size="2px" color="#000000"></b><br />
            <table cellspacing="0"  cellpadding="2" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center"><u>SURAT PERNYATAAN TANGGUNG JAWAB BELANJA</u></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">No. <?php echo $cari['nospm'];?></td>
                                </tr>  
			</table><br />
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="30%" valign="top">Nama SKPD</td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td align="justify" valign="top">DINAS PENDIDIKAN PEMUDA DAN OLAHRAGA KABUPATEN BREBES</td>
                                </tr>  
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="30%" valign="top">Nomor dan Tanggal DPA/DPPA</td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td align="justify" valign="top"><?php echo $caridpa['nomordpa'];?> Tanggal <?php echo tgl_indonesia($caridpa['tgldpa']);?></td>
                                </tr>  
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="30%" valign="top">Uraian Program Kegiatan</td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td align="justify" valign="top"><?php echo $carikegiatan['kegiatan'];?></td>
                                </tr>  
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="30%" valign="top">Sumber Dana</td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td align="justify" valign="top">DAU</td>
                                </tr>  
			</table><br />                                
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td style="text-align:justify; line-height:1; text-indent:1in">Yang bertandatangan di bawah ini Pengguna Anggaran SKPD Dinas Pendidikan Pemuda dan Olahraga Kabupaten Brebes menyatakan bahwa saya bertanggung jawab secara formal dan material atas segala pengeluaran yang dibayarkan kepada yang berhak menerima serta kebenaran perhitungan dan setoran pajak yang dipungut atas pembayaran tersebut dengan perincian sebagai berikut :</td>
                                </tr>  
			</table><br />                   
            <table cellspacing="0"  cellpadding="3" border="1" width="100%">
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="5%" align="center" rowspan="2">No</td>
                                  	<td align="center" rowspan="2">Kode Rekening</td>
                                  	<td align="center" rowspan="2">Penerima</td>
                                  	<td align="center" rowspan="2">Uraian</td>
                                  	<td align="center" colspan="2">Bukti</td>
                                  	<td align="center" rowspan="2">Nominal</td>
                                  	<td align="center" colspan="2">Pajak Yang Dipungut</td>
                                </tr>  
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">Tanggal</td>
                                  	<td align="center">Nomor</td>
                                  	<td align="center">PPN (Rp)</td>
                                  	<td align="center">PPh (Rp)</td>
                                </tr>  
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="5%" align="center" valign="top" style="line-height:1.5">1</td>
                                  	<td valign="top" style="line-height:1.5"><?php echo $carikodegabungana2['kdkegiatan'];?></td>
                                  	<td valign="top" style="line-height:1.5"><?php echo $cari['penerima'];?></td>
                                  	<td valign="top" style="line-height:1.5"><?php echo $cari['keperluan'];?></td>
                                  	<td align="center" style="line-height:1.5"></td>
                                  	<td align="center" style="line-height:1.5"></td>
                                  	<td align="right" valign="top" width="12%" style="line-height:1.5"><?php echo rupiah2($jmlharga);?></td>
                                  	<td align="right" valign="top" width="12%" style="line-height:1.5"><?php echo rupiah2($jmlppn);?></td>
                                  	<td align="right" valign="top" width="12%" style="line-height:1.5"><?php echo rupiah2($jmlpph);?></td>
                                </tr>  
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" colspan="6" valign="top">JUMLAH</td>
                                  	<td align="right" valign="top"><?php echo rupiah2($jmlharga);?></td>
                                  	<td align="right" valign="top"><?php echo rupiah2($jmlppn);?></td>
                                  	<td align="right" valign="top"><?php echo rupiah2($jmlpph);?></td>
                                </tr>  
			</table><br />
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td style="text-align:justify; line-height:1; text-indent:1in">Bukti - bukti pengeluaran dan asli setoran pajak (SSP/BPN) yang dipungut oleh Bendahara Pengeluaran tersebut diatas disimpan oleh Pengelola Keuangan SKPD kami sesuai dengan ketentuan yang berlaku untuk kelengkapan administrasi dan pemeriksaan Aparat Pengawasan Fungsional.</td>
                                </tr>  
			</table><br />                   
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td style="text-align:justify; line-height:1; text-indent:1in">Demikian Surat Pernyataan ini dibuat dengan sebenarnya.</td>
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
                                  	<td width="50%" align="center" style="line-height:1.5">DINAS PENDIDIKAN PEMUDA DAN OLAHRAGA</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="50%"></td>
                                  	<td width="50%" align="center" style="line-height:1.5; padding-bottom:6%">KABUPATEN BREBES</td>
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
<?php }else{
	include'spmgu.php';?>
<?php }?>
<script>
window.print() 
</script>

</body>
</html>