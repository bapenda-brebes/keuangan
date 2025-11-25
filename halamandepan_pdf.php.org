<?php
//print_r($_POST);
include('koneksi.php');
include('fungsi.php');
$tahun=$_POST['tahun'];	
$no_agenda=$_POST['no_agenda'];	
$variabel=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_sppd where no_agenda='".$_POST['no_agenda']."' and tahun='".$_POST['tahun']."'"));
$arrayskpd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kantor"));
$kantor=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kantor"));

$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_ceksppd where no_agenda='".$_POST['no_agenda']."' and tahun='".$_POST['tahun']."'");
$jumlah_record=mysqli_num_rows($hitung);

// http://cariprogram.blogspot.com
// nuramijaya@gmail.com
require_once('tcpdf/tcpdf.php');
//Page orientation (P=portrait, L=landscape).

$pdf = new TCPDF('P', 'mm', 'F4', true, 'UTF-8', false);

//$pdf->SetFont('dejavusans', '', 10);
//$pdf->SetFont('times', '', 16);

$pdf->setHeaderData('',0,'','',array(0,0,0), array(255,255,255) );  

$pdf->SetPrintHeader(false);
$pdf->SetPrintFooter(false);

$pdf->AddPage();
$html = '
		<table cellspacing="0"  cellpadding="0" border="0" width="100%">
						<tr>
							<td rowspan="4" width="10%"><img src="lambang3.png"></td>
							  <td align="center" width="90%"><font face="Arial, Helvetica, sans-serif" size="+1">PEMERINTAH KABUPATEN BREBES</font><br/>
                              <font face="Arial, Helvetica, sans-serif" size="-1">'.$arrayskpd['nmkantor'].'<br/>
                              '.$arrayskpd['alamat'].'<br/>
                              '.$arrayskpd['kodepos'].'</font>
                              </td>
                        </tr><hr>
						<tr>
							<td width="25%"></td>
							<td width="25%"></td>
							<td width="25%"></td>
							<td width="12%" rowspan="3"><font face="Arial, Helvetica, sans-serif" size="-3">Lembar Ke<br/>Kode No<br/>Nomor</font></td>
							<td width="1%" rowspan="3"><font face="Arial, Helvetica, sans-serif" size="-3">:<br/>:<br/>:</font></td>
							<td width="12%" rowspan="3"><font face="Arial, Helvetica, sans-serif" size="-3">'.' '.'<br/>
							094<br/>'.$no_agenda.'</font></td>
						</tr>    
        </table>';

$pdf->writeHTML($html, true, false, true, false, '');

//$pdf->lastPage();

//$pdf->AddPage();

$html = '';

$pdf->writeHTML($html, true, false, true, false, '');

$pdf->lastPage();

//$pdf->Output('print.pdf', 'F');
$pdf->Output('print.pdf', 'I');
?>