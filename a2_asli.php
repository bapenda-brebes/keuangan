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
	$jenisbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenisbelanja where nourut='".$data['jenisbelanja']."'"));
$pemeriksa=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pemeriksa where nourut='".$data['pemeriksa']."'"));

	$jenisbelanja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenisbelanja where nourut='".$data['jenisbelanja']."'"));
	
	$caririncian=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_rinciana2 where kodegabungana2='".$_POST['kodegabungana2']."'"));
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
				
			$sumppnpph=$sum_ppn['sumppn']+$sum_pph['sumpph']+$sum_daerah['sumdaerah'];
			$sumhasil=$hasil-$sumppnpph;
			
	$terbilang=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_terbilang where kodegabungana2='".$_POST['kodegabungana2']."'"));
	$subkegiatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_subkegiatan where kdsubkegiatan='".$caririncian['kdsubkegiatan']."'"));
?>	
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                	<td rowspan="5" width="10%"><img src="lambang3.png"></td>
                                  	<td align="center" width="70%">PEMERINTAH KABUPATEN BREBES</td>
                                  	<td align="right" width="30%" style="font-size:9px"></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="70%">B R E B E S</td>
                                  	<td align="right" width="30%" style="font-size:9px"></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="70%" height="20%"></td>
                                  	<td align="right" width="30%"></td>
                                </tr>  
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="70%" align="center">KANTOR / DINAS : BKPSDMD KAB. BREBES</td>
                                  	<td align="right" width="30%">Model A2</td>
                                </tr>  
                                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                  	<td width="70%" align="center">TAHUN ANGGARAN : No. <?php echo $data['nomora2'];?>/<?php echo $jenisbelanja['keterangan'];?>/<?php echo $data['kodebagian'];?>/<?php echo $data['tahun'];?></td>
                                  	<td align="right" width="30%"><b>Lembar Ke : I/II/III/IV</b></td>
                                </tr>  
            </table><b><hr size="2px" color="#000000"></b>                            


            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="70%" colspan="7" style="font-size:14px; border-top-style:groove"><b><u>TANDA BUKTI PENGELUARAN</u></b></td>
                                  	<td width="2%" style="font-size:14px; border-left-style:groove; border-top-style:groove"></td>
                                  	<td width="28%" style="font-size:14px; border-top-style:groove" colspan="4" align="center"><b>K E T E R A N G A N</b></td>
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
                                  	<td width="28%" style="font-size:10px" colspan="4"></td>
                                </tr>  
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="3%"></td>
                                  	<td width="15%"></td>
                                  	<td width="2%"></td>
                                  	<td width="49%" colspan="3"></td>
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
                                  	<td width="49%" colspan="3"><b>Rp. <?php echo rupiah2($hasil);?>,-</b><hr size="1px" color="#CCCCCC"></td>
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
                                  	<td width="49%" align="justify" valign="top" colspan="3"><i>( <?php echo $terbilang['terbilang'];?> )</i><hr size="1px" color="#CCCCCC"></td>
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
                                  	<td width="15%" valign="top"><b>Untuk Pekerjaan<b></td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td width="44%" align="justify" valign="top" colspan="3">Sub Kegiatan <?php echo $subkegiatan['subkegiatan'];?><hr size="1px" color="#CCCCCC"></td>
                                  	<td width="1%" align="justify"></td>
                                  	<td width="2%" style="font-size:10px; border-left-style:groove"></td>
                                  	<td width="10%" style="font-size:10px" valign="top">2. PPh</td>
                                  	<td width="1%" style="font-size:10px" valign="top">:</td>
                                  	<td width="3%" style="font-size:10px">Rp<hr size="1px" color="#CCCCCC"></td>
                                  	<td width="14%" style="font-size:10px" align="right"><?php echo rupiah2($hasilpph);?><hr size="1px" color="#CCCCCC"></td>
                                </tr>  
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="3%"></td>
                                  	<td width="15%" valign="top"><b>No. Kode Rekening</b></td>
                                  	<td width="2%" valign="top">:</td>
                                  	<td width="44%" align="justify" valign="top" colspan="3"></td>
                                  	<td width="1%" align="justify"></td>
                                  	<td width="2%" style="font-size:10px; border-left-style:groove"></td>
                                  	<td width="10%" style="font-size:10px" valign="top">3. Daerah<hr size="1px" color="#CCCCCC"></td>
                                  	<td width="1%" style="font-size:10px" valign="top">:<hr size="1px" color="#CCCCCC"></td>
                                  	<td width="3%" style="font-size:10px">Rp<hr size="1px" color="#CCCCCC"></td>
                                  	<td width="14%" style="font-size:10px" align="right"><?php echo rupiah2($hasildaerah);?><hr size="1px" color="#CCCCCC"></td>
                                </tr>  
<?php
    $rekening=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_rinciana2 where kodegabungana2='".$_POST['kodegabungana2']."'");
        while($baris_data=mysqli_fetch_array($rekening)){
?>
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="3%"></td>
                                  	<td width="15%" valign="top"><?php echo $baris_data['kdbelanja'];?><hr size="1px" color="#CCCCCC"></td>
                                  	<td width="2%" valign="top"></td>
                                  	<td width="3%"></td>
                                  	<td width="14%" align="right"></td>
                                  	<td width="27%" align="center"></td>
                                  	<td width="1%" align="justify"></td>
                                  	<td width="2%" style="font-size:10px; border-left-style:groove"></td>
                                  	<td width="10%" style="font-size:10px"></td>
                                  	<td width="1%" style="font-size:10px"></td>
                                  	<td width="3%" style="font-size:10px"></td>
                                  	<td width="14%" style="font-size:10px" align="right"></td>
                                </tr>  
<?php }?>                                
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="3%"></td>
                                  	<td width="15%" valign="top"></td>
                                  	<td width="2%" valign="top"></td>
                                  	<td width="3%"></td>
                                  	<td width="14%"></td>
                                  	<td width="27%" align="center" style="padding-bottom:10; padding-top:0"><b>Brebes, <?php echo tgl_indonesia($data['tgla2']);?></b></td>
                                  	<td width="1%" align="justify"></td>
                                  	<td width="2%" style="font-size:10px; border-left-style:groove"></td>
                                  	<td width="10%" style="font-size:12px">Keterangan :<hr size="1px" color="#CCCCCC"></td>
                                  	<td width="1%" style="font-size:10px"></td>
                                  	<td width="3%" style="font-size:10px"></td>
                                  	<td width="14%" style="font-size:10px" align="right"></td>
                                </tr>  

                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="3%"></td>
                                  	<td width="15%" valign="top"></td>
                                  	<td width="2%" valign="top"></td>
                                  	<td width="3%"></td>
                                  	<td width="14%"></td>
                                  	<td width="27%" align="center"><b>Yang berhak menerima</b></td>
                                  	<td width="1%" align="justify"></td>
                                  	<td width="2%" style="font-size:10px; border-left-style:groove"></td>
                                  	<td width="10%" style="font-size:10px"></td>
                                  	<td width="1%" style="font-size:10px"></td>
                                  	<td width="3%" style="font-size:10px"></td>
                                  	<td width="14%" style="font-size:10px" align="right"></td>
                                </tr>  
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="3%"></td>
                                  	<td width="15%" valign="top"></td>
                                  	<td width="2%" valign="top"></td>
                                  	<td width="3%"></td>
                                  	<td width="14%"></td>
                                  	<td width="27%" align="center" style="padding-bottom:30"><b>Pembayaran,</b></td>
                                  	<td width="1%" align="justify"></td>
                                  	<td width="2%" style="font-size:10px; border-left-style:groove"></td>
                                  	<td width="10%" style="font-size:10px"></td>
                                  	<td width="1%" style="font-size:10px"></td>
                                  	<td width="3%" style="font-size:10px"></td>
                                  	<td width="14%" style="font-size:10px" align="right"></td>
                                </tr>  
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="3%"></td>
                                  	<td width="15%" valign="top"></td>
                                  	<td width="2%" valign="top"></td>
                                  	<td width="3%"></td>
                                  	<td width="14%"></td>
                                  	<td width="27%" align="center" style="padding-top:20; padding-bottom:20">( <?php echo $data['penerima'];?> )</td>
                                  	<td width="1%" align="justify"></td>
                                  	<td width="2%" style="font-size:10px; border-left-style:groove"></td>
                                  	<td width="10%" style="font-size:10px"></td>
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
                                  	<td align="center" width="25%" style="border-left-style:none; padding-bottom:60">pekerjaan tersebut diatas</td>
                                  	<td align="center" width="25%" style="border-left-style:groove; padding-bottom:60">Pengguna Anggaran</td>
                                  	<td align="center" width="25%" style="border-left-style:groove; padding-bottom:60">Bendahara Pengeluaran</td>
                                  	<td align="center" width="25%" style="border-left-style:groove; padding-bottom:60">Kegiatan</td>
                                </tr>  
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="25%" style="border-left-style:none">(<b><?php echo $pemeriksa['pemeriksa'];?></b>)</td>
                                  	<td align="center" width="25%" style="border-left-style:groove"><b><?php echo $ttd['namapa'];?></b></td>
                                  	<td align="center" width="25%" style="border-left-style:groove"><b><?php echo $ttd['namabendahara'];?></b></td>
                                  	<td align="center" width="25%" style="border-left-style:groove"><b><?php echo $ttd['namapptk'];?></b></td>
                                </tr>  
                                <tr style="font-size:10px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="25%" style="border-left-style:none">NIP. <?php echo $pemeriksa['nippemeriksa'];?></td>
                                  	<td align="center" width="25%" style="border-left-style:groove">NIP. <?php echo $ttd['nippa'];?></td>
                                  	<td align="center" width="25%" style="border-left-style:groove">NIP. <?php echo $ttd['nipbendahara'];?></td>
                                  	<td align="center" width="25%" style="border-left-style:groove">NIP. <?php echo $ttd['nippptk'];?></td>
                                </tr>  
			</table>
        <script>
        window.print() 
        </script>
