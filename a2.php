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
//$tahun=$_POST['tahun'];	
$kodegabungana2=$_POST['kodegabungana2'];	
//echo $nogabungan;
$data=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where kodegabungana2='".$_POST['kodegabungana2']."'"));
	$jenisbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenisbelanja where nourut='".$data['jenisbelanja']."'"));
$ttd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_tahun where nourut='".$data['ttd']."'"));
$ttdpptk=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pptk where nourut='".$data['pptk']."'"));
	$jenisbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenisbelanja where nourut='".$data['jenisbelanja']."'"));
$pemeriksa=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pemeriksa where nourut='".$data['pemeriksa']."'"));

	$jenisbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenisbelanja where nourut='".$data['jenisbelanja']."'"));
	
	$caririncian=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_rinciana2 where kodegabungana2='".$_POST['kodegabungana2']."'"));
	$jenispph=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pph where nourut='".$caririncian['jenispph']."'"));

		$sumkodegabungana2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumterbilang FROM tb_rinciana2 WHERE kodegabungana2='".$_POST['kodegabungana2']."'");
			$sum_kodegabungana2=mysqli_fetch_array($sumkodegabungana2);
				$hasil=$sum_kodegabungana2['sumterbilang'];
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
				
		$sumlainnya=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(lainnya) as sumlainnya FROM tb_rinciana2 WHERE kodegabungana2='".$_POST['kodegabungana2']."'");
			$sum_lainnya=mysqli_fetch_array($sumlainnya);
				$hasillainnya=$sum_lainnya['sumlainnya'];

			$sumppnpph=$sum_ppn['sumppn']+$sum_pph['sumpph']+$sum_daerah['sumdaerah']+$sum_lainnya['sumlainnya'];
			$sumhasil=$hasil-$sumppnpph;
			
	$terbilang=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_terbilang where kodegabungana2='".$_POST['kodegabungana2']."'"));
	$subkegiatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_subkegiatan where kdsubkegiatan='".$caririncian['kdsubkegiatan']."'"));
	$kegiatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_kegiatan where kdkegiatan='".$caririncian['kdkegiatan']."'"));
?>	
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                	<td rowspan="5" width="10%"><img src="lambang3.png"></td>
                                  	<td align="center" width="70%">PEMERINTAH KABUPATEN BREBES</td>
                                  	<td align="right" width="30%" style="font-size:9px"></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="70%" height="20%"></td>
                                  	<td align="right" width="30%"></td>
                                </tr>  
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="70%" align="center">KANTOR / DINAS : BADAN PENDAPATAN DAERAH</td>
                                  	<td align="right" width="30%"></td>
                                </tr>  
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="70%" align="center">NOMOR : <?php echo $data['nomora2'];?>/<?php echo $jenisbelanja['keterangan'];?>/<?php echo $data['kodebagian'];?>/<?php echo $data['tahun'];?></td>
                                  	<td align="right" width="30%"><b>Model A2</b></td>
                                </tr>  
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="70%" align="center">TANGGAL : <?php echo tgl_indonesia($data['tgla2']);?></td>
                                  	<td align="right" width="30%"><b>Lembar Ke : I/II/III/IV</b></td>
                                </tr>  
            </table><b><hr size="2px" color="#000000"></b>                            


            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="70%" colspan="7" style="font-size:14px; padding-top:1%; border-top-style:groove"><b><u>TANDA BUKTI PENGELUARAN</u></b></td>
                                  	<td width="2%" style="font-size:14px; border-left-style:groove; border-top-style:groove"></td>
                                  	<td width="28%" style="font-size:14px; padding-top:1%; border-top-style:groove" colspan="4" align="center"><b>K E T E R A N G A N</b></td>
                                </tr>  
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="3%"></td>
                                  	<td align="center" width="15%"></td>
                                  	<td align="center" width="2%"></td>
                                  	<td align="center" width="49%" colspan="3"></td>
                                  	<td align="center" width="1%"></td>
                                  	<td width="2%" style="font-size:10px; border-left-style:groove"></td>
                                  	<td width="28%" style="font-size:10px" colspan="4">Barang - barang tersebut telah dibukukan</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="70%" colspan="7" style="font-size:14px"></td>
                                  	<td width="2%" style="font-size:10px; border-left-style:groove"></td>
                                  	<td width="28%" style="font-size:10px" colspan="4">ke Buku Persediaan / inventaris pada</td>
                                </tr>  
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="3%"></td>
                                  	<td align="center" width="15%"></td>
                                  	<td align="center" width="2%"></td>
                                  	<td align="center" width="49%" colspan="3"></td>
                                  	<td align="center" width="1%"></td>
                                  	<td width="2%" style="font-size:10px; border-left-style:groove"></td>
                                  	<td width="28%" style="font-size:10px" colspan="4">tanggal :<hr size="1px" color="#CCCCCC"></td>
                                </tr>  
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="3%"></td>
                                  	<td width="15%" valign="top"><b>Sudah terima dari</b></td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td width="49%" colspan="3">PENGGUNA ANGGARAN<hr size="1px" color="#CCCCCC"></td>
                                  	<td width="1%"></td>
                                  	<td width="2%" style="font-size:10px; border-left-style:groove"></td>
                                  	<td width="10%" style="font-size:10px" valign="top">Jumlah Kotor</td>
                                  	<td width="1%" style="font-size:10px" valign="top">:</td>
                                  	<td width="3%" style="font-size:10px">Rp<hr size="1px" color="#CCCCCC"></td>
                                  	<td width="14%" style="font-size:10px" align="right"><?php echo rupiah2($hasil);?><hr size="1px" color="#CCCCCC"></td>
                                </tr>  
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="3%"></td>
                                  	<td width="15%" valign="top"><b>Uang sejumlah</b></td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td width="49%" colspan="3"><b>Rp. <?php echo rupiah2($hasil);?> ,-</b><hr size="1px" color="#CCCCCC"></td>
                                  	<td width="1%"></td>
                                  	<td width="2%" style="font-size:10px; border-left-style:groove"></td>
                                  	<td width="10%" style="font-size:10px" valign="top">Potongan</td>
                                  	<td width="1%" style="font-size:10px" valign="top">:</td>
                                  	<td width="3%" style="font-size:10px">Rp<hr size="1px" color="#CCCCCC"></td>
                                  	<td width="14%" style="font-size:10px" align="right"><?php echo rupiah2($sumppnpph);?><hr size="1px" color="#CCCCCC"></td>
                                </tr>  
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="3%"></td>
                                  	<td width="15%" valign="top"></td>
                                  	<td width="2%" valign="top"></td>
                                  	<td width="49%" align="justify" valign="top" colspan="3"><i><?php echo ucfirst(strtolower(terbilang($hasil)));?> rupiah</i><hr size="1px" color="#CCCCCC"></td>
                                  	<td width="1%" align="justify"></td>
                                  	<td width="2%" style="font-size:10px; border-left-style:groove"></td>
                                  	<td width="10%" style="font-size:10px" valign="top">Dibayarkan</td>
                                  	<td width="1%" style="font-size:10px" valign="top">:</td>
                                  	<td width="3%" style="font-size:10px">Rp<hr size="1px" color="#CCCCCC"></td>
                                  	<td width="14%" style="font-size:10px" align="right"><?php echo rupiah2($sumhasil);?><hr size="1px" color="#CCCCCC"></td>
                                </tr>  
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="3%"></td>
                                  	<td width="15%"></td>
                                  	<td width="2%"></td>
                                  	<td width="49%" colspan="3"></td>
                                  	<td width="1%"></td>
                                  	<td width="2%" style="font-size:10px; border-left-style:groove"></td>
                                  	<td width="10%" style="font-size:9px">Perincian Pot.</td>
                                  	<td width="1%" style="font-size:10px">:</td>
                                  	<td width="3%" style="font-size:10px"></td>
                                  	<td width="14%" style="font-size:10px" align="right"></td>
                                </tr>  
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="3%"></td>
                                  	<td width="15%" valign="top"><b>Yaitu untuk keperluan</b></td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td width="49%" align="justify" valign="top" colspan="3"><?php echo $data['keperluan'];?><hr size="1px" color="#CCCCCC"></td>
                                  	<td width="1%" align="justify"></td>
                                  	<td width="2%" style="font-size:10px; border-left-style:groove"></td>
                                  	<td width="10%" style="font-size:10px" valign="top">1. PPn</td>
                                  	<td width="1%" style="font-size:10px" valign="top">:</td>
                                  	<td width="3%" style="font-size:10px" valign="top">Rp<hr size="1px" color="#CCCCCC"></td>
                                  	<td width="14%" style="font-size:10px" align="right" valign="top"><?php echo rupiah2($hasilppn);?><hr size="1px" color="#CCCCCC"></td>
                                </tr>  
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="3%"></td>
                                  	<td width="15%" valign="top"><b>Kegiatan<b></td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td width="44%" align="justify" valign="top" colspan="3"><?php echo $kegiatan['kegiatan'];?><hr size="1px" color="#CCCCCC"></td>
                                  	<td width="1%" align="justify"></td>
                                  	<td width="2%" style="font-size:10px; border-left-style:groove"></td>
                                    <?php if ($caririncian['jenispph']==""){?>
                                  		<td width="10%" style="font-size:10px" valign="top">2. PPh</td>
                                    <?php } else { ?>    
                                    	<td width="10%" style="font-size:10px" valign="top">2. <?php echo $jenispph['jenispph'];?></td>
                                    <?php } ?>   

                                  	<!--<td width="10%" style="font-size:10px" valign="top">2. PPh</td>-->
                                  	<td width="1%" style="font-size:10px" valign="top">:</td>
                                  	<td width="3%" style="font-size:10px">Rp<hr size="1px" color="#CCCCCC"></td>
                                  	<td width="14%" style="font-size:10px" align="right"><?php echo rupiah2($hasilpph);?><hr size="1px" color="#CCCCCC"></td>
                                </tr>  
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="3%"></td>
                                  	<td width="15%" valign="top"><b>Sub Kegiatan<b></td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td width="44%" align="justify" valign="top" colspan="3"><?php echo $subkegiatan['subkegiatan'];?><hr size="1px" color="#FFF"></td>
                                  	<td width="1%" align="justify"></td>
                                  	<td width="2%" style="font-size:10px; border-left-style:groove"></td>
                                  	<td width="10%" style="font-size:10px" valign="top">3. Daerah</td>
                                  	<td width="1%" style="font-size:10px" valign="top">:</td>
                                  	<td width="3%" style="font-size:10px">Rp<hr size="1px" color="#CCCCCC"></td>
                                  	<td width="14%" style="font-size:10px" align="right"><?php echo rupiah2($hasildaerah);?><hr size="1px" color="#CCCCCC"></td                                ></tr>  

                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="3%" style="border-top-style:groove"></td>
                                  	<td width="34%" colspan="4" style="border-top-style:groove"><b>No. Kode Rekening</b></td>
                                  	<td width="27%" align="center" style="border-left-style:groove;border-top-style:groove"><b>Yang berhak menerima pembayaran</b></td>
                                  	<td width="1%" align="justify" style="border-top-style:groove"></td>
                                  	<td width="2%" style="font-size:10px; border-left-style:groove"></td>
                                  	<td width="10%" style="font-size:10px" valign="top">4. Lainnya<hr size="1px" color="#CCCCCC"></td>
                                  	<td width="1%" style="font-size:10px" valign="top">:<hr size="1px" color="#CCCCCC"></td>
                                  	<td width="3%" style="font-size:10px">Rp<hr size="1px" color="#CCCCCC"></td>
                                  	<td width="14%" style="font-size:10px" align="right"><?php echo rupiah2($hasillainnya);?><hr size="1px" color="#CCCCCC"></td>
                                </tr>  
                                <tr style="font-size:9px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="3%"></td>
                                  	<td width="34%" valign="top" style="padding-bottom:10" colspan="4">
                                    <?php
									    $rekening=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_rinciana2 where kodegabungana2='".$_POST['kodegabungana2']."'");
									        while($baris_data=mysqli_fetch_array($rekening)){
												$namabelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_belanja where kdgabungan='".$baris_data['kdgabungan']."'"));
												echo $baris_data['kdgabungan'].'<br><i>&nbsp;&nbsp;'.$namabelanja['belanja'].'<b>'.' Rp. '.rupiah2($baris_data['jmlharga']).'<br>';
									}?>
                                    </td>
                                  	<td width="27%">
                                        <table cellspacing="0"  cellpadding="1" border="0" width="100%">
                                        	<tr style="font-size:9px; font-family:Arial, Helvetica, sans-serif">
                                                <td width="5%" valign="top" style="border-left-style:groove"></td>
                                                <td width="10%" valign="top">Nama</td>
                                                <td width="3%" valign="top">:</td>
                                                <td width="82%" valign="top"><?php echo $data['penerima'];?></td>
                                            </tr>
                                        	<tr style="font-size:9px; font-family:Arial, Helvetica, sans-serif">
                                                <td width="5%" valign="top" style="border-left-style:groove"></td>
                                                <td width="10%" valign="top">Alamat<br /><br /><br /><br /></td>
                                                <td width="3%" valign="top">:<br /><br /><br /><br /></td>
                                                <td width="82%" valign="top"><?php echo $data['alamat'];?><br /><br /><br /><br /></td>
                                            </tr>
                                        </table>
                                    </td>
                                  	<td width="1%" align="justify"></td>
                                  	<td width="2%" style="font-size:10px; border-left-style:groove"></td>
                                  	<td width="10%" style="font-size:10px"><u>Keterangan :</u><br /><br /><br /><br /></td>
                                  	<td width="1%" style="font-size:10px"></td>
                                  	<td width="3%" style="font-size:10px"></td>
                                  	<td width="14%" style="font-size:10px" align="right"></td>
                                </tr>  
            </table>
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="25%" style="border-left-style:none; border-top-style:groove">Yang menerima barang / memeriksa</td>
                                  	<td align="center" width="25%" style="border-left-style:groove; border-top-style:groove">Mengetahui</td>
                                  	<td align="center" width="25%" style="border-left-style:groove; border-top-style:groove">Yang membayarkan</td>
                                  	<td align="center" width="25%" style="border-left-style:groove; border-top-style:groove">PPTK</td>
                                </tr>  
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="25%" style="border-left-style:none; padding-bottom:7%">pekerjaan tersebut diatas</td>
                                  	<td align="center" width="25%" style="border-left-style:groove; padding-bottom:7%">Pengguna Anggaran</td>
                                  	<td align="center" width="25%" style="border-left-style:groove; padding-bottom:7%">Bendahara Pengeluaran</td>
                                  	<td align="center" width="25%" style="border-left-style:groove; padding-bottom:7%">Kegiatan</td>
                                </tr>  
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="25%" style="border-left-style:none">(<b><?php echo $pemeriksa['pemeriksa'];?></b>)</td>
                                  	<td align="center" width="25%" style="border-left-style:groove"><b><?php echo $ttd['namapa'];?></b></td>
                                  	<td align="center" width="25%" style="border-left-style:groove"><b><?php echo $ttd['namabendahara'];?></b></td>
                                  	<td align="center" width="25%" style="border-left-style:groove"><b><?php echo $ttdpptk['namapptk'];?></b></td>
                                </tr>  
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="25%" style="border-left-style:none">NIP. <?php echo $pemeriksa['nippemeriksa'];?></td>
                                  	<td align="center" width="25%" style="border-left-style:groove">NIP. <?php echo $ttd['nippa'];?></td>
                                  	<td align="center" width="25%" style="border-left-style:groove">NIP. <?php echo $ttd['nipbendahara'];?></td>
                                  	<td align="center" width="25%" style="border-left-style:groove">NIP. <?php echo $ttdpptk['nippptk'];?></td>
                                </tr>  
			</table>
        <script>
        window.print() 
        </script>
</body>
</html>