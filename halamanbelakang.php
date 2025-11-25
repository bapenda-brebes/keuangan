<?php
include('koneksi.php');
include('fungsi.php');
$nogabungan=$_POST['nogabungan'];	
$variabel=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_sppd where nogabungan='".$_POST['nogabungan']."'"));
$pecah=explode("/",$variabel['no_surat']);
$pecah1=$pecah[0];
$pecah2=$pecah[1];
$pecah3=$pecah[2];
$pecah4=$pecah[3];
	$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_ceksppd where nogabungan='".$_POST['nogabungan']."'");
	$jumlah_record=mysqli_num_rows($hitung);

	$pejabat=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_tahun where nourut='".$variabel['nourut']."'"));
	$lokasi=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_lokasi where nourut='".$variabel['kd_lokasi']."'"));
	$kantor=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_bagian where kodebagian='".$variabel['kodebagian']."'"));

	if($variabel['eselon']=='Bupati' || $variabel['eselon']=='Wk Bupati')  {?>
        <table cellspacing="0"  cellpadding="2" border="1"  width="100%">
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="29%" style="border-right-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-left-style:none; padding-top:15; border-bottom-style:none">SPPD No.</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">:</td>
          <td width="29%" style="border-left-style:none; border-bottom-style:none;padding-top:15"><?php echo $variabel['no_surat'];?></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Berangkat dari</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none">Brebes</td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">(tempat kedudukan)</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"><?php echo tgl_indonesia($variabel['tgl_berangkat']);?></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none" valign="top">Ke</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none" valign="top">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"><?php echo $lokasi['lokasi'];?></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:10" colspan="3"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3">Selaku Pelaksana Teknis Kegiatan</td>
        </tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"></tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none" colspan="3"></td>
        </tr>
        
        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-bottom-style:none;padding-top:15" align="center" valign="top" valign="top">II.</td>
          <td width="17%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15" valign="top">Tiba di</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15" valign="top">:</td>
          <td width="29%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15"><?php echo $lokasi['lokasi'];?></td>
          <td width="2%" align="center" style="border-right-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15" valign="top">Berangkat Dari</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15" valign="top">:</td>
          <td width="29%" style="border-left-style:none; border-bottom-style:none;padding-top:15"><?php echo $lokasi['lokasi'];?></td>
        </tr>  

        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"><?php echo tgl_indonesia($variabel['tgl_berangkat']);?></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Ke</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none">Brebes</td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"><?php echo tgl_indonesia($variabel['tgl_kembali']);?></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3">. . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3">. . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"> . . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"> . . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
        </tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none;padding-bottom:15">NIP.</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none;padding-bottom:15" colspan="3">NIP.</td>
        </tr>
        
		<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-bottom-style:none;padding-top:15" align="center">III.</td>
          <td width="17%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">Tiba di</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">:</td>
          <td width="29%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15"></td>
          <td width="2%" align="center" style="border-right-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">Berangkat Dari</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">:</td>
          <td width="29%" style="border-left-style:none; border-bottom-style:none;padding-top:15"></td>
        </tr>  

        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Ke</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3">. . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3">. . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"> . . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"> . . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
        </tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none;padding-bottom:15">NIP.</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none;padding-bottom:15" colspan="3">NIP.</td>
        </tr>
                
		<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-bottom-style:none;padding-top:15" align="center">IV.</td>
          <td width="17%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">Tiba di</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">:</td>
          <td width="29%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15"></td>
          <td width="2%" align="center" style="border-right-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">Berangkat Dari</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">:</td>
          <td width="29%" style="border-left-style:none; border-bottom-style:none;padding-top:15"></td>
        </tr>  

        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Ke</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3">. . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3">. . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"> . . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"> . . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
        </tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none;padding-bottom:15">NIP.</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none;padding-bottom:15" colspan="3">NIP.</td>
        </tr>
        
        
		<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-bottom-style:none;padding-top:15" align="center"></td>
          <td width="17%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15"></td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15"></td>
          <td width="29%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15"></td>
          <td width="3%" style="border-right-style:none; border-bottom-style:none;padding-top:15" align="center">V.</td>
          <td width="17%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">Tiba Kembali di</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">:</td>
          <td width="29%" style="border-left-style:none; border-bottom-style:none;padding-top:15">Brebes</td>
        </tr>  

        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"><?php echo tgl_indonesia($variabel['tgl_kembali']);?></td>
        </tr>  

        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-bottom-style:none; border-top-style:none; padding-top:15" align="center"></td>
          <td width="17%" style="border-right-style:none; border-left-style:none; border-bottom-style:none; border-top-style:none"></td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none; border-top-style:none"></td>
          <td width="29%" style="border-right-style:none; border-left-style:none; border-bottom-style:none; border-top-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-bottom-style:none; border-top-style:none"></td>
          <td width="18%" style="border-left-style:none; border-bottom-style:none; border-top-style:none; padding-top:15" colspan="3" align="justify">Telah diperiksa dengan keterangan bahwa perjalanan tersebut di atas benar dilakukan atas perintahnya dan semata-mata untuk kepentingan jabatan dalam waktu yang sesingkat-singkatnya</td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3" align="center"><br /><br /><?php echo strtoupper($pejabat['jabatan']);?></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3" align="center"><?php echo $pejabat['bupati'];?></td>
        </tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3" align="center"></td>
        </tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3" align="center"></td>
        </tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none" colspan="3"><?php echo $caripejabat['jabatan2'];?></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none" colspan="3"><?php echo $caripejabat['jabatan2'];?></td>
        </tr>

<!--batas-->
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; padding-bottom:15; padding-top:15" align="center">VI.</td>
          <td width="7%" style="border-right-style:none; border-left-style:none; padding-bottom:15; padding-top:15">Catatan Lain-lain</td>
          <td width="1%" style="border-right-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none;border-left-style:none"></td>
          <td width="18%" style="border-right-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-left-style:none"></td>
          <td width="29%" style="border-left-style:none"></td>
        </tr>  
		<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none;padding-top:15" align="center" valign="top">VII.</td>
          <td width="97%" colspan="7" style="border-left-style:none; padding-bottom:15;padding-top:15" align="justify">Perhatian<br />Pejabat yang berwenang menerbitkan SPPD, pegawai yang melakukan perjalanan dinas, para pejabat yang mengesahkan tanggal berangkat/tiba serta bendaharawan bertanggung jawab berdasarkan peraturan-peraturan Keuangan Negara, apabila negara menderita rugi akibat kesalahan-kesalahan dan kealpaannya. (Lampiran VI Peraturan Menteri Keuangan tanggal 25 April No. 45/PMK.05/2007</td>
        </tr>  
        
        </table>
        <script>
        window.print() 
        </script>

	<?php }elseif($variabel['eselon']=='II/a' || $variabel['eselon']=='II/b')  { 
?>
        <table cellspacing="0"  cellpadding="2" border="1"  width="100%">
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="29%" style="border-right-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-left-style:none; padding-top:15; border-bottom-style:none">SPPD No.</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">:</td>
          <td width="29%" style="border-left-style:none; border-bottom-style:none;padding-top:15"><?php echo $variabel['no_surat'];?></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Berangkat dari</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none">Brebes</td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">(tempat kedudukan)</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"><?php echo tgl_indonesia($variabel['tgl_berangkat']);?></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none" valign="top">Ke</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none" valign="top">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"><?php echo $lokasi['lokasi'];?></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:10" colspan="3"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3">Selaku Pelaksana Teknis Kegiatan</td>
        </tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"></tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none" colspan="3"></td>
        </tr>
        
        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-bottom-style:none;padding-top:15" align="center" valign="top" valign="top">II.</td>
          <td width="17%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15" valign="top">Tiba di</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15" valign="top">:</td>
          <td width="29%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15"><?php echo $lokasi['lokasi'];?></td>
          <td width="2%" align="center" style="border-right-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15" valign="top">Berangkat Dari</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15" valign="top">:</td>
          <td width="29%" style="border-left-style:none; border-bottom-style:none;padding-top:15"><?php echo $lokasi['lokasi'];?></td>
        </tr>  

        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"><?php echo tgl_indonesia($variabel['tgl_berangkat']);?></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Ke</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none">Brebes</td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"><?php echo tgl_indonesia($variabel['tgl_kembali']);?></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3">. . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3">. . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"> . . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"> . . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
        </tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none;padding-bottom:15">NIP.</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none;padding-bottom:15" colspan="3">NIP.</td>
        </tr>
        
		<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-bottom-style:none;padding-top:15" align="center">III.</td>
          <td width="17%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">Tiba di</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">:</td>
          <td width="29%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15"></td>
          <td width="2%" align="center" style="border-right-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">Berangkat Dari</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">:</td>
          <td width="29%" style="border-left-style:none; border-bottom-style:none;padding-top:15"></td>
        </tr>  

        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Ke</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3">. . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3">. . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"> . . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"> . . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
        </tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none;padding-bottom:15">NIP.</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none;padding-bottom:15" colspan="3">NIP.</td>
        </tr>
                
		<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-bottom-style:none;padding-top:15" align="center">IV.</td>
          <td width="17%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">Tiba di</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">:</td>
          <td width="29%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15"></td>
          <td width="2%" align="center" style="border-right-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">Berangkat Dari</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">:</td>
          <td width="29%" style="border-left-style:none; border-bottom-style:none;padding-top:15"></td>
        </tr>  

        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Ke</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3">. . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3">. . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"> . . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"> . . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
        </tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none;padding-bottom:15">NIP.</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none;padding-bottom:15" colspan="3">NIP.</td>
        </tr>
        
        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-bottom-style:none; padding-top:15" align="center"></td>
          <td width="17%" style="border-right-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="29%" style="border-right-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-left-style:none; border-bottom-style:none; padding-top:15" colspan="3" align="justify">Telah diperiksa dengan keterangan bahwa perjalanan tersebut di atas benar dilakukan atas perintahnya dan semata-mata untuk kepentingan jabatan dalam waktu yang sesingkat-singkatnya</td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3" align="center"><?php echo strtoupper($pejabat['jabatan']);?><br />KABUPATEN BREBES</td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3" align="center"><?php echo $pejabat['bupati'];?></td>
        </tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3" align="center"><?php echo $pejabat['pangkat'];?></td>
        </tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3" align="center">NIP. <?php echo $pejabat['nomor'];?></td>
        </tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none" colspan="3"><?php echo $caripejabat['jabatan2'];?></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none" colspan="3"><?php echo $caripejabat['jabatan2'];?></td>
        </tr>

<!--batas-->
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; padding-bottom:15; padding-top:15" align="center">VI.</td>
          <td width="7%" style="border-right-style:none; border-left-style:none; padding-bottom:15; padding-top:15">Catatan Lain-lain</td>
          <td width="1%" style="border-right-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none;border-left-style:none"></td>
          <td width="18%" style="border-right-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-left-style:none"></td>
          <td width="29%" style="border-left-style:none"></td>
        </tr>  
		<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none;padding-top:15" align="center" valign="top">VII.</td>
          <td width="97%" colspan="7" style="border-left-style:none; padding-bottom:15;padding-top:15" align="justify">Perhatian<br />Pejabat yang berwenang menerbitkan SPPD, pegawai yang melakukan perjalanan dinas, para pejabat yang mengesahkan tanggal berangkat/tiba serta bendaharawan bertanggung jawab berdasarkan peraturan-peraturan Keuangan Negara, apabila negara menderita rugi akibat kesalahan-kesalahan dan kealpaannya. (Lampiran VI Peraturan Menteri Keuangan tanggal 25 April No. 45/PMK.05/2007</td>
        </tr>  
        
        </table>
        <script>
        window.print() 
        </script>
<?php }else{ ?>
        <table cellspacing="0"  cellpadding="2" border="1"  width="100%">
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="29%" style="border-right-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-left-style:none; padding-top:15; border-bottom-style:none">SPPD No.</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">:</td>
          <td width="29%" style="border-left-style:none; border-bottom-style:none;padding-top:15"><?php echo $variabel['no_surat'];?></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Berangkat dari</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none">Brebes</td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">(tempat kedudukan)</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"><?php echo tgl_indonesia($variabel['tgl_berangkat']);?></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none" valign="top">Ke</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none" valign="top">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"><?php echo $lokasi['lokasi'];?></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:10" colspan="3"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3">Selaku Pelaksana Teknis Kegiatan</td>
        </tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"></tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none" colspan="3"></td>
        </tr>
        
        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-bottom-style:none;padding-top:15" align="center">II.</td>
          <td width="17%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15" valign="top">Tiba di</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15" valign="top">:</td>
          <td width="29%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15"><?php echo $lokasi['lokasi'];?></td>
          <td width="2%" align="center" style="border-right-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15" valign="top">Berangkat Dari</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15" valign="top">:</td>
          <td width="29%" style="border-left-style:none; border-bottom-style:none;padding-top:15"><?php echo $lokasi['lokasi'];?></td>
        </tr>  

        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"><?php echo tgl_indonesia($variabel['tgl_berangkat']);?></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Ke</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none">Brebes</td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"><?php echo tgl_indonesia($variabel['tgl_kembali']);?></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3">. . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3">. . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"> . . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"> . . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
        </tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none;padding-bottom:15">NIP.</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none;padding-bottom:15" colspan="3">NIP.</td>
        </tr>
        
		<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-bottom-style:none;padding-top:15" align="center">III.</td>
          <td width="17%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">Tiba di</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">:</td>
          <td width="29%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15"></td>
          <td width="2%" align="center" style="border-right-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">Berangkat Dari</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">:</td>
          <td width="29%" style="border-left-style:none; border-bottom-style:none;padding-top:15"></td>
        </tr>  

        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Ke</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3">. . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3">. . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"> . . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"> . . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
        </tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none;padding-bottom:15">NIP.</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none;padding-bottom:15" colspan="3">NIP.</td>
        </tr>
                
		<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-bottom-style:none;padding-top:15" align="center">IV.</td>
          <td width="17%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">Tiba di</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">:</td>
          <td width="29%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15"></td>
          <td width="2%" align="center" style="border-right-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">Berangkat Dari</td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none;padding-top:15">:</td>
          <td width="29%" style="border-left-style:none; border-bottom-style:none;padding-top:15"></td>
        </tr>  

        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">Ke</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5">Pada Tanggal</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:5">:</td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3">. . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3">. . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"> . . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"> . . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td>
        </tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none;padding-bottom:15">NIP.</td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none;padding-bottom:15" colspan="3">NIP.</td>
        </tr>
        
        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-bottom-style:none; padding-top:15" align="center"></td>
          <td width="17%" style="border-right-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="1%" style="border-right-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="29%" style="border-right-style:none; border-left-style:none; border-bottom-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-left-style:none; border-bottom-style:none; padding-top:15" colspan="3" align="justify">Telah diperiksa dengan keterangan bahwa perjalanan tersebut di atas benar dilakukan atas perintahnya dan semata-mata untuk kepentingan jabatan dalam waktu yang sesingkat-singkatnya</td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
          <td width="29%" style="border-top-style:none; border-bottom-style:none; border-left-style:none"></td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-bottom-style:none; border-left-style:none; padding-bottom:50" colspan="3" align="center"><?php echo strtoupper($pejabat['jabatan']);?> SEKDA<br />KABUPATEN BREBES</td>
        </tr>  
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3" align="center"><?php echo $pejabat['bupati'];?></td>
        </tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3" align="center"><?php echo $pejabat['pangkat'];?></td>
        </tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3"></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none; border-bottom-style:none" colspan="3" align="center">NIP. <?php echo $pejabat['nomor'];?></td>
        </tr>
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; border-top-style:none"></td>
          <td width="17%" style="border-right-style:none; border-top-style:none; border-left-style:none" colspan="3"><?php echo $caripejabat['jabatan2'];?></td>
          <td width="2%" align="center" style="border-right-style:none; border-top-style:none"></td>
          <td width="18%" style="border-top-style:none; border-left-style:none" colspan="3"><?php echo $caripejabat['jabatan2'];?></td>
        </tr>

<!--batas-->
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none; padding-bottom:15; padding-top:15" align="center">VI.</td>
          <td width="7%" style="border-right-style:none; border-left-style:none; padding-bottom:15; padding-top:15">Catatan Lain-lain</td>
          <td width="1%" style="border-right-style:none; border-left-style:none"></td>
          <td width="29%" style="border-right-style:none; border-left-style:none"></td>
          <td width="2%" align="center" style="border-right-style:none;border-left-style:none"></td>
          <td width="18%" style="border-right-style:none; border-left-style:none"></td>
          <td width="1%" style="border-right-style:none; border-left-style:none"></td>
          <td width="29%" style="border-left-style:none"></td>
        </tr>  
		<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
          <td width="3%" style="border-right-style:none;padding-top:15" align="center" valign="top">VII.</td>
          <td width="97%" colspan="7" style="border-left-style:none; padding-bottom:15;padding-top:15" align="justify">Perhatian<br />Pejabat yang berwenang menerbitkan SPPD, pegawai yang melakukan perjalanan dinas, para pejabat yang mengesahkan tanggal berangkat/tiba serta bendaharawan bertanggung jawab berdasarkan peraturan-peraturan Keuangan Negara, apabila negara menderita rugi akibat kesalahan-kesalahan dan kealpaannya. (Lampiran VI Peraturan Menteri Keuangan tanggal 25 April No. 45/PMK.05/2007</td>
        </tr>  
        
        
        </table>
        <script>
        window.print() 
        </script>
<?php }?>
