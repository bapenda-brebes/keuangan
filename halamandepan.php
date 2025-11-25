<?php
//print_r($_POST);
include('koneksi.php');
include('fungsi.php');
//$tahun=$_POST['tahun'];	
$nogabungan=$_POST['nogabungan'];	
//echo $nogabungan;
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
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                <tr>
                    <td align="center"><img src="garuda.png" width="13%" height="45%"></td>
                </tr>  
                <tr>
                    <td align="center" style="font-family:Georgia, 'Times New Roman', Times, serif; font-size:22px; padding-top:10"><b>BUPATI BREBES</b></td>
                </tr>  
            </table><b><hr size="2px" color="#000000"></b><br />                            
            <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                    <td width="65%"></td>
                    <td width="12%">Lembar Ke</td>
                    <td width="23">:</td>
                </tr>    
                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                    <td width="65%"></td>
                    <td width="12%">Kode Nomor</td>
                    <td width="23">: <?php echo $pecah1;?>/<?php echo $pecah3;?>/<?php echo $pecah4;?></td>
                </tr>    
                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                    <td width="65%"></td>
                    <td width="12%">Nomor</td>
                    <td width="23">: <?php echo $variabel['no_surat'];?></td>
                </tr>    
            </table><br />
            <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
                <tr style="font-size:18px; font-family:Arial, Helvetica, sans-serif">
                    <td width="100%" align="center"><U>SURAT PERINTAH PERJALANAN DINAS</U></td>
                </tr>    
                <tr style="font-size:18px; font-family:Arial, Helvetica, sans-serif">
                    <td width="100%" align="center">( S P P D )</td>
                </tr>    
            </table><br/>
    <table cellspacing="0"  cellpadding="8" border="1"  width="100%">
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center">1.</td>
        <td width="40%" valign="top" colspan="2">Pejabat yang memberi perintah</td>
        <td width="58%" valign="top" colspan="3"><?php echo $pejabat['jabatan'];?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center">2.</td>
        <td width="40%" valign="top" colspan="2">Nama Pegawai yang diberi perintah</td>
        <td width="58%" valign="top" colspan="3"><?php echo $variabel['nama'];?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-bottom-style:none; padding-bottom:0">3.</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0">Pangkat dan Golongan menurut PP No. 6 Tahun 1997</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0"><?php echo $variabel['pangkat'];?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0"></td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0">Jabatan</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0"><?php echo $variabel['jabatan'];?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-top-style:none"></td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">c.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0">Tingkat menurut Peraturan Perjalanan Dinas</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">c.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0"><?php echo $variabel['gol'];?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center">4.</td>
        <td width="40%" valign="top" colspan="2">Maksud Perjalanan Dinas</td>
        <td width="58%" valign="top" colspan="3" align="justify"><?php echo $variabel['perihal'];?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center">5.</td>
        <td width="40%" valign="top" colspan="2">Alat angkut yang dipergunakan</td>
        <td width="58%" valign="top" colspan="3"><?php echo $variabel['kendaraan'];?></td>
      </tr>
    
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-bottom-style:none; padding-bottom:0">6.</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0">Tempat Berangkat</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0">Rumah Dinas Bupati</td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-top-style:none"></td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0">Tempat Tujuan</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0"><?php echo $lokasi['lokasi'];?></td>
      </tr>
    
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-bottom-style:none; padding-bottom:0">7.</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0">Lamanya Perjalanan Dinas</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0"><?php echo $jumlah_record ;?> hari</td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0"></td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0">Tanggal Berangkat</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0"><?php echo tgl_indonesia($variabel['tgl_berangkat']);?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-top-style:none"></td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">c.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0">Tanggal harus kembali/tiba di tempat baru *)</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">c.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0"><?php echo tgl_indonesia($variabel['tgl_kembali']);?></td>
      </tr>
    
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center">8.</td>
        <td width="40%" valign="top" colspan="2">Nama Pengikut :</td>
        <td width="58%" valign="top" colspan="3">Nomor Induk Pegawai</td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center" style="padding-bottom:10"></td>
        <td width="40%" valign="top" colspan="2">
    <?php
    $no=1;
    $pengikut=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pengikut_sppd where nogabungan='".$_POST['nogabungan']."' order by nomor");
        while($baris_data=mysqli_fetch_array($pengikut)){
    ?>	
        <?php echo $no;?>. <?php echo $baris_data['nama'];?><br/><?php $no++; }?>  
    </td>
        <td width="58%" valign="top" colspan="3" style="padding-bottom:10">
    <?php
    $no=1;
    $pengikut=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pengikut_sppd where nogabungan='".$_POST['nogabungan']."' order by nomor");
        while($baris_data=mysqli_fetch_array($pengikut)){
    ?>	
        <?php echo $no;?>. <?php echo $baris_data['nip'];?><br/><?php $no++; }?>  
    </td>
      </tr>
    
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center" style="border-bottom-style:none; padding-bottom:0">9.</td>
        <td width="40%" valign="top" colspan="2" style="border-bottom-style:none; padding-bottom:0">Pembebanan Anggaran</td>
        <td width="58%" valign="top" colspan="3" style="border-bottom-style:none; padding-bottom:0"></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-bottom-style:none; padding-bottom:0; border-top-style:none;"></td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0; border-top-style:none;">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0; border-top-style:none;">Instansi</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0; border-top-style:none;">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0; border-top-style:none;">Setda Kabupaten Brebes</td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-top-style:none"></td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0">Mata Anggaran / Akun</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0"><?php echo $variabel['anggaran'];?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center">10.</td>
        <td width="40%" valign="top" colspan="2">Keterangan lain - lain</td>
        <td width="58%" valign="top" colspan="3"></td>
      </tr>
    </table><br/>
    <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="55%"></td>
            <td width="15%">Dikeluarkan di</td>
            <td width="30%">: Brebes</td>
        </tr>        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="55%"></td>
            <td width="15%">Tanggal</td>
            <td width="30%">: <?php echo tgl_indonesia($variabel['tgl_surat']);?></td>
        </tr>
    </table><br/>            
    <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
        <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="50%"></td>
            <td width="50%" align="center"><?php echo strtoupper($pejabat['jabatan']);?></td>
        </tr>        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="50%"></td>
            <td width="50%" align="center"></td>
        </tr>        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="50%" style="padding-bottom:50"></td>
            <td width="50%" align="center" style="padding-bottom:50"></td>
        </tr>        
        <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="50%"></td>
            <td width="50%" align="center"><?php echo $pejabat['bupati'];?></td>
        </tr>        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="50%"></td>
            <td width="50%" align="center"></td>
        </tr>        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="50%"></td>
            <td width="50%" align="center"></td>
        </tr>        
        <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="50%"></td>
            <td width="50%" align="center"><?php echo $pejabat['jabatan2'];?></td>
        </tr>        
        </table>
        <script>
        window.print() 
        </script>

	<?php }elseif($variabel['eselon']=='II/a' || $variabel['eselon']=='II/b')  {?>
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:22px; font-family:Arial, Helvetica, sans-serif">
                                	<td rowspan="3" width="10%"><img src="lambang3.png"></td>
                                  	<td align="center">PEMERINTAH KABUPATEN BREBES</td>
                                </tr>  
                                <tr style="font-size:20px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" valign="top">SEKRETARIAT DAERAH</td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">Jl. P. Diponegoro No. 141 Telp. (0283) 671031/671032 Fax (0283) 672323</td>
                                </tr>  
            </table><b><hr size="2px" color="#000000"></b>                            
            <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                    <td width="65%"></td>
                    <td width="12%">Lembar Ke</td>
                    <td width="23">:</td>
                </tr>    
                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                    <td width="65%"></td>
                    <td width="12%">Kode Nomor</td>
                    <td width="23">: <?php echo $pecah1;?>/<?php echo $pecah3;?>/<?php echo $pecah4;?></td>
                </tr>    
                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                    <td width="65%"></td>
                    <td width="12%">Nomor</td>
                    <td width="23">: <?php echo $variabel['no_surat'];?></td>
                </tr>    
            </table><br />
            <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
                <tr style="font-size:18px; font-family:Arial, Helvetica, sans-serif">
                    <td width="100%" align="center"><U>SURAT PERINTAH PERJALANAN DINAS</U></td>
                </tr>    
                <tr style="font-size:18px; font-family:Arial, Helvetica, sans-serif">
                    <td width="100%" align="center">( S P P D )</td>
                </tr>    
            </table><br/>
    <table cellspacing="0"  cellpadding="8" border="1"  width="100%">
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center">1.</td>
        <td width="40%" valign="top" colspan="2">Pejabat yang berwenang memberikan perintah</td>
        <td width="58%" valign="top" colspan="3"><?php echo $pejabat['jabatan'];?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center">2.</td>
        <td width="40%" valign="top" colspan="2">Nama / NIP Pegawai yang melaksanakan perjalanan dinas</td>
        <td width="58%" valign="top" colspan="3"><?php echo $variabel['nama'];?><br/>
        NIP. <?php echo $variabel['nip9'];?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-bottom-style:none; padding-bottom:0">3.</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0">Pangkat dan Golongan</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0"><?php echo $variabel['pangkat'];?> - <?php echo $variabel['gol'];?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0"></td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0">Jabatan / Instansi</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0"><?php echo $variabel['jabatan'];?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-top-style:none"></td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">c.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0">Tingkat menurut Peraturan Perjalanan Dinas</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">c.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0"><?php echo $variabel['gol'];?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center">4.</td>
        <td width="40%" valign="top" colspan="2">Maksud Perjalanan Dinas</td>
        <td width="58%" valign="top" colspan="3" align="justify"><?php echo $variabel['perihal'];?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center">5.</td>
        <td width="40%" valign="top" colspan="2">Alat angkut yang dipergunakan</td>
        <td width="58%" valign="top" colspan="3"><?php echo $variabel['kendaraan'];?></td>
      </tr>
    
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-bottom-style:none; padding-bottom:0">6.</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0">Tempat Berangkat</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0">Sekretariat Daerah</td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-top-style:none"></td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0">Tempat Tujuan</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0"><?php echo $lokasi['lokasi'];?></td>
      </tr>
    
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-bottom-style:none; padding-bottom:0">7.</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0">Lamanya Perjalanan Dinas</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0"><?php echo $jumlah_record ;?> hari</td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0"></td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0">Tanggal Berangkat</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0"><?php echo tgl_indonesia($variabel['tgl_berangkat']);?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-top-style:none"></td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">c.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0">Tanggal harus kembali/tiba di tempat baru *)</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">c.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0"><?php echo tgl_indonesia($variabel['tgl_kembali']);?></td>
      </tr>
    
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center">8.</td>
        <td width="40%" valign="top" colspan="2">Nama Pengikut :</td>
        <td width="58%" valign="top" colspan="3">Nomor Induk Pegawai</td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center" style="padding-bottom:10"></td>
        <td width="40%" valign="top" colspan="2">
    <?php
    $no=1;
    $pengikut=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pengikut_sppd where nogabungan='".$_POST['nogabungan']."' order by nomor");
        while($baris_data=mysqli_fetch_array($pengikut)){
    ?>	
        <?php echo $no;?>. <?php echo $baris_data['nama'];?><br/><?php $no++; }?>  
    </td>
        <td width="58%" valign="top" colspan="3" style="padding-bottom:10">
    <?php
    $no=1;
    $pengikut=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pengikut_sppd where nogabungan='".$_POST['nogabungan']."' order by nomor");
        while($baris_data=mysqli_fetch_array($pengikut)){
    ?>	
        <?php echo $no;?>. <?php echo $baris_data['nip'];?><br/><?php $no++; }?>  
    </td>
      </tr>
    
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center" style="border-bottom-style:none; padding-bottom:0">9.</td>
        <td width="40%" valign="top" colspan="2" style="border-bottom-style:none; padding-bottom:0">Pembebanan Anggaran</td>
        <td width="58%" valign="top" colspan="3" style="border-bottom-style:none; padding-bottom:0"></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-bottom-style:none; padding-bottom:0; border-top-style:none;"></td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0; border-top-style:none;">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0; border-top-style:none;">Instansi</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0; border-top-style:none;">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0; border-top-style:none;">Setda Kabupaten Brebes</td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-top-style:none"></td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0">Mata Anggaran / Akun</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0"><?php echo $variabel['anggaran'];?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center">10.</td>
        <td width="40%" valign="top" colspan="2">Keterangan lain - lain</td>
        <td width="58%" valign="top" colspan="3"></td>
      </tr>
    </table><br/>
    <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="55%"></td>
            <td width="15%">Dikeluarkan di</td>
            <td width="30%">: Brebes</td>
        </tr>        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="55%"></td>
            <td width="15%">Tanggal</td>
            <td width="30%">: <?php echo tgl_indonesia($variabel['tgl_surat']);?></td>
        </tr>
    </table><br/>            
    <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="50%"></td>
            <td width="50%" align="center"><?php echo strtoupper($pejabat['jabatan']);?></td>
        </tr>        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="50%"></td>
            <td width="50%" align="center">KABUPATEN BREBES</td>
        </tr>        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="50%" style="padding-bottom:50"></td>
            <td width="50%" align="center" style="padding-bottom:50"></td>
        </tr>        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="50%"></td>
            <td width="50%" align="center"><?php echo $pejabat['bupati'];?></td>
        </tr>        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="50%"></td>
            <td width="50%" align="center"><?php echo $pejabat['pangkat'];?></td>
        </tr>        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="50%"></td>
            <td width="50%" align="center">NIP. <?php echo $pejabat['nomor'];?></td>
        </tr>        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="50%"></td>
            <td width="50%" align="center"><?php echo $pejabat['jabatan2'];?></td>
        </tr>        
    
        </table>
        <script>
        window.print() 
        </script>
	<?php }else{ ?>
            <table cellspacing="0"  cellpadding="0" border="0" width="100%">
                                <tr style="font-size:22px; font-family:Arial, Helvetica, sans-serif">
                                	<td rowspan="4" width="10%"><img src="lambang3.png"></td>
                                  	<td align="center">PEMERINTAH KABUPATEN BREBES</td>
                                </tr>  
                                <tr style="font-size:20px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" valign="top">SEKRETARIAT DAERAH</td>
                                </tr>  
                                <tr style="font-size:20px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center" valign="top"><?php echo $kantor['bagian'];?></td>
                                </tr>  
                                <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                  	<td align="center">Jl. P. Diponegoro No. 141 Telp. (0283) 671031/671032 Fax (0283) 672323</td>
                                </tr>  
            </table><b><hr size="2px" color="#000000"></b>                            
            <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                    <td width="65%"></td>
                    <td width="12%">Lembar Ke</td>
                    <td width="23">:</td>
                </tr>    
                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                    <td width="65%"></td>
                    <td width="12%">Kode Nomor</td>
                    <td width="23">: <?php echo $pecah1;?>/<?php echo $pecah3;?>/<?php echo $pecah4;?></td>
                </tr>    
                <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                    <td width="65%"></td>
                    <td width="12%">Nomor</td>
                    <td width="23">: <?php echo $variabel['no_surat'];?></td>
                </tr>    
            </table><br />
            <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
                <tr style="font-size:18px; font-family:Arial, Helvetica, sans-serif">
                    <td width="100%" align="center"><U>SURAT PERINTAH PERJALANAN DINAS</U></td>
                </tr>    
                <tr style="font-size:18px; font-family:Arial, Helvetica, sans-serif">
                    <td width="100%" align="center">( S P P D )</td>
                </tr>    
            </table><br/>
    <table cellspacing="0"  cellpadding="8" border="1"  width="100%">
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center">1.</td>
        <td width="40%" valign="top" colspan="2">Pejabat yang berwenang memberikan perintah</td>
        <td width="58%" valign="top" colspan="3"><?php echo $pejabat['jabatan'];?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center">2.</td>
        <td width="40%" valign="top" colspan="2">Nama / NIP Pegawai yang melaksanakan perjalanan dinas</td>
        <td width="58%" valign="top" colspan="3"><?php echo $variabel['nama'];?><br/>
        NIP. <?php echo $variabel['nip9'];?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-bottom-style:none; padding-bottom:0">3.</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0">Pangkat dan Golongan</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0"><?php echo $variabel['pangkat'];?> - <?php echo $variabel['gol'];?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0"></td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0">Jabatan / Instansi</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0"><?php echo $variabel['jabatan'];?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-top-style:none"></td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">c.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0">Tingkat menurut Peraturan Perjalanan Dinas</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">c.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0"><?php echo $variabel['gol'];?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center">4.</td>
        <td width="40%" valign="top" colspan="2">Maksud Perjalanan Dinas</td>
        <td width="58%" valign="top" colspan="3" align="justify"><?php echo $variabel['perihal'];?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center">5.</td>
        <td width="40%" valign="top" colspan="2">Alat angkut yang dipergunakan</td>
        <td width="58%" valign="top" colspan="3"><?php echo $variabel['kendaraan'];?></td>
      </tr>
    
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-bottom-style:none; padding-bottom:0">6.</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0">Tempat Berangkat</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0">Sekretariat Daerah</td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-top-style:none"></td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0">Tempat Tujuan</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0"><?php echo $lokasi['lokasi'];?></td>
      </tr>
    
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-bottom-style:none; padding-bottom:0">7.</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0">Lamanya Perjalanan Dinas</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0"><?php echo $jumlah_record ;?> hari</td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0"></td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0">Tanggal Berangkat</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; border-bottom-style:none; padding-top:0; padding-bottom:0"><?php echo tgl_indonesia($variabel['tgl_berangkat']);?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-top-style:none"></td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">c.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0">Tanggal harus kembali/tiba di tempat baru *)</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">c.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0"><?php echo tgl_indonesia($variabel['tgl_kembali']);?></td>
      </tr>
    
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center">8.</td>
        <td width="40%" valign="top" colspan="2">Nama Pengikut :</td>
        <td width="58%" valign="top" colspan="3">Nomor Induk Pegawai</td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center" style="padding-bottom:10"></td>
        <td width="40%" valign="top" colspan="2">
    <?php
    $no=1;
    $pengikut=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pengikut_sppd where nogabungan='".$_POST['nogabungan']."' order by nomor");
        while($baris_data=mysqli_fetch_array($pengikut)){
    ?>	
        <?php echo $no;?>. <?php echo $baris_data['nama'];?><br/><?php $no++; }?>  
    </td>
        <td width="58%" valign="top" colspan="3" style="padding-bottom:10">
    <?php
    $no=1;
    $pengikut=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pengikut_sppd where nogabungan='".$_POST['nogabungan']."' order by nomor");
        while($baris_data=mysqli_fetch_array($pengikut)){
    ?>	
        <?php echo $no;?>. <?php echo $baris_data['nip'];?><br/><?php $no++; }?>  
    </td>
      </tr>
    
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center" style="border-bottom-style:none; padding-bottom:0">9.</td>
        <td width="40%" valign="top" colspan="2" style="border-bottom-style:none; padding-bottom:0">Pembebanan Anggaran</td>
        <td width="58%" valign="top" colspan="3" style="border-bottom-style:none; padding-bottom:0"></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-bottom-style:none; padding-bottom:0; border-top-style:none;"></td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0; border-top-style:none;">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0; border-top-style:none;">Instansi</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-bottom-style:none; padding-bottom:0; border-top-style:none;">a.</td>
        <td valign="top" style="border-left-style:none; border-bottom-style:none; padding-bottom:0; border-top-style:none;">Setda Kabupaten Brebes</td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td valign="top" align="center" style="border-top-style:none"></td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0">Mata Anggaran / Akun</td>
        <td width="2%" valign="top" align="center" style="border-right-style:none; border-top-style:none; padding-top:0">b.</td>
        <td valign="top" style="border-left-style:none; border-top-style:none; padding-top:0"><?php echo $variabel['anggaran'];?></td>
      </tr>
      <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="2%" valign="top" align="center">10.</td>
        <td width="40%" valign="top" colspan="2">Keterangan lain - lain</td>
        <td width="58%" valign="top" colspan="3"></td>
      </tr>
    </table><br/>
    <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="55%"></td>
            <td width="15%">Dikeluarkan di</td>
            <td width="30%">: Brebes</td>
        </tr>        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="55%"></td>
            <td width="15%">Tanggal</td>
            <td width="30%">: <?php echo tgl_indonesia($variabel['tgl_surat']);?></td>
        </tr>
    </table><br/>            
    <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="50%"></td>
            <td width="50%" align="center"><?php echo strtoupper($pejabat['jabatan']);?> SEKDA</td>
        </tr>        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="50%"></td>
            <td width="50%" align="center">KABUPATEN BREBES</td>
        </tr>        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="50%" style="padding-bottom:50"></td>
            <td width="50%" align="center" style="padding-bottom:50"></td>
        </tr>        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="50%"></td>
            <td width="50%" align="center"><?php echo $pejabat['bupati'];?></td>
        </tr>        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="50%"></td>
            <td width="50%" align="center"><?php echo $pejabat['pangkat'];?></td>
        </tr>        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="50%"></td>
            <td width="50%" align="center">NIP. <?php echo $pejabat['nomor'];?></td>
        </tr>        
        <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
            <td width="50%"></td>
            <td width="50%" align="center"><?php echo $pejabat['jabatan2'];?></td>
        </tr>        
    
    </table>
    <script>
    window.print() 
    </script>
<?php }?>