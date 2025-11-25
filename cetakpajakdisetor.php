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
	$tgl=substr($_POST['tgldari4'],0,2);
	$bln=substr($_POST['tgldari4'],3,2);
	$thn=substr($_POST['tgldari4'],6,4);
	$tgldari = $thn."-".$bln."-".$tgl;
	$tgl1=substr($_POST['tglsampai4'],0,2);
	$bln1=substr($_POST['tglsampai4'],3,2);
	$thn1=substr($_POST['tglsampai4'],6,4);
	$tglsampai = $thn1."-".$bln1."-".$tgl1;

?>


            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                	<td rowspan="4" width="10%"><img src="lambang3.png"></td>
                                  	<td align="center" width="90%"><b>PEMERINTAH KABUPATEN BREBES</b></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" width="100%"><b>PAJAK DISETOR</b></td>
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
	$sumjumlah=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(keluar) as sumkeluar from tb_bku where tglvalidasi between '$tgldari' and '$tglsampai' and peruntukan=''");
		$sum_kodegabungana2=mysqli_fetch_array($sumjumlah);
			$jmlkeluar=$sum_kodegabungana2['sumkeluar'];

		$no=1;
			$databku=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_bku where tglvalidasi between '$tgldari' and '$tglsampai' and peruntukan='' order by tglvalidasi, nomora2");
			?>
                	<table cellspacing="0"  cellpadding="3" border="1"  width="100%">
                    	<thead>
                    		<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                            	<th align="center" width="5%">NO</th>
                            	<th align="center" width="15%">TANGGAL<br>VALIDASI</th>
                            	<th align="center" width="25%">NO. BUKTI</th>
                            	<th align="center" width="35">URAIAN</th>
                            	<th align="center" width="20%">NOMINAL</th>
                            </tr>
                        </thead>    
						<?php while($arraydatabku=mysqli_fetch_array($databku)){?>
                            <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                            	<td width="5%" align="center" valign="top"><?php echo $no;?></td>
                            	<td valign="top"><?php echo tgl_indonesia2($arraydatabku['tglvalidasi']);?></td>
                            	<td valign="top"><?php echo $arraydatabku['nomora2'];?></td>
                            	<td valign="top"><?php echo $arraydatabku['keperluan'];?></td>
                            	<td valign="top" align="right"><?php echo rupiah2($arraydatabku['keluar']);?></td>
                            </tr>
        				<?php  $no++;} ?>
                            <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                            	<td width="5%" align="center" valign="top"></td>
                            	<td valign="top" colspan="3" align="center" width="75%">JUMLAH</td>
                            	<td valign="top" align="right" width="20%"><?php echo rupiah2($jmlkeluar);?></td>
                            </tr>
                   </table><br>
                   <table cellspacing="0"  cellpadding="3" border="0"  width="100%">
                        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                            <td>Terbilang : <?php echo ucfirst(strtolower(terbilang($jmlkeluar)));?> rupiah</td>
                        </tr>
                   </table>            
                        
        <script>
        window.print() 
        </script>
</body>
</html>