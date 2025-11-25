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
		    <tr style="font-size:16px; font-family:Arial, Helvetica, sans-serif">
            	<td width="100%" align="center"><U>SURAT PERINTAH TUGAS</U><br/>
                Nomor : 094 /<?php echo $pecah[1];?>/<?php echo $pecah[2];?>/<?php echo $pecah[3];?></td>
            </tr>    
        </table><br /><br />
        <table cellspacing="0"  cellpadding="5" border="0"  width="100%">
          <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="5%"></td>
            <td width="95%" colspan="3">Yang bertanda tangan di bawah ini :</td>
          </tr>
          <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="5%" valign="top"></td>
            <td width="30%" valign="top">Nama</td>
            <td width="2%" valign="top">:</td>
            <td width="63%" valign="top"><?php echo $variabel['nama'];?></td>
          </tr>
          <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="5%" valign="top"></td>
            <td width="30%" valign="top">NIP</td>
            <td width="2%" valign="top">:</td>
            <td width="63%" valign="top">-</td>
          </tr>
          <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="5%" valign="top"></td>
            <td width="30%" valign="top">Pangkat / Gol</td>
            <td width="2%" valign="top">:</td>
            <td width="63%" valign="top"><?php echo $variabel['pangkat'];?></td>
          </tr>
          <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="5%" valign="top"></td>
            <td width="30%" valign="top">Jabatan</td>
            <td width="2%" valign="top">:</td>
            <td width="63%" valign="top"><?php echo $variabel['jabatan'];?></td>
          </tr>
        </table><br /><br />  
<table cellspacing="0"  cellpadding="5" border="0"  width="100%">
  <tr style="font-size:16px; font-family:Arial, Helvetica, sans-serif">
    <td align="center">Memerintahkan Kepada :<br/><br/></td>
  </tr>
</table>  	
        <table cellspacing="0"  cellpadding="5" border="0"  width="100%">
          <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="5%" valign="top"></td>
            <td width="30%" valign="top">Nama</td>
            <td width="2%" valign="top">:</td>
            <td width="63%" valign="top"><?php echo $variabel['nama'];?></td>
          </tr>
          <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="5%" valign="top"></td>
            <td width="30%" valign="top">NIP</td>
            <td width="2%" valign="top">:</td>
            <td width="63%" valign="top">-</td>
          </tr>
          <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="5%" valign="top"></td>
            <td width="30%" valign="top">Pangkat / Gol</td>
            <td width="2%" valign="top">:</td>
            <td width="63%" valign="top"><?php echo $variabel['pangkat'];?></td>
          </tr>
          <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="5%" valign="top"></td>
            <td width="30%" valign="top">Jabatan</td>
            <td width="2%" valign="top">:</td>
            <td width="63%" valign="top"><?php echo $variabel['jabatan'];?></td>
          </tr>
        </table><br /><br />  
        <table cellspacing="0"  cellpadding="5" border="0"  width="100%">
          <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="5%" valign="top"></td>
            <td width="30%" valign="top">Pengikut</td>
            <td width="2%" valign="top">:</td>
            <td width="63%" valign="top"></td>
          </tr>
        </table>  
        <table cellspacing="0"  cellpadding="5" border="0"  width="100%">
<?php
$no=1;
$pengikut=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pengikut_sppd where nogabungan='".$nogabungan."' order by nomor");
	while($baris_data=mysqli_fetch_array($pengikut)){
?>	
          <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="5%" valign="top"></td>
            <td width="95%" valign="top" colspan="5"><?php echo $no;?>. <?php echo $baris_data['nama'];?> (<?php echo $baris_data['jabatan'];?>)</td>
          </tr>
<?php $no++;}?>          
		</table><br /><br />
        <table cellspacing="0"  cellpadding="5" border="0"  width="100%">
          <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="5%" valign="top"></td>
            <td width="30%" valign="top">Untuk melaksanakan tugas</td>
            <td width="2%" valign="top">:</td>
            <td width="58%" valign="top" align="justify"><?php echo $variabel['perihal'];?></td>
            <td width="5%" valign="top"></td>
          </tr>
        </table><br /><br />  
        <table cellspacing="0"  cellpadding="5" border="0"  width="100%">
          <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="5%" valign="top"></td>
            <td width="30%" valign="top">Berangkat tanggal</td>
            <td width="2%" valign="top">:</td>
            <td width="63%" valign="top"><?php echo tgl_indonesia($variabel['tgl_berangkat']);?></td>
          </tr>
        </table>  
        <table cellspacing="0"  cellpadding="5" border="0"  width="100%">
          <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="5%" valign="top"></td>
            <td width="30%" valign="top">Kembali tanggal</td>
            <td width="2%" valign="top">:</td>
            <td width="63%" valign="top"><?php echo tgl_indonesia($variabel['tgl_kembali']);?></td>
          </tr>
        </table><br /><br />  
<table cellspacing="0"  cellpadding="2" border="0"  width="100%">
    <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="50%"></td>
        <td width="15%">Ditetapkan di</td>
        <td width="35%">: Brebes</td>
	</tr>        
    <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="50%"></td>
        <td width="15%">Tanggal</td>
        <td width="35%">: <?php echo tgl_indonesia($variabel['tgl_surat']);?></td>
	</tr>
</table><br />            
<table cellspacing="0"  cellpadding="2" border="0"  width="100%">
    <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="50%"></td>
        <td width="50%" align="center"><?php echo strtoupper($pejabat['jabatan']);?></td>
	</tr>        
    <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="50%"></td>
        <td width="50%" align="center"></td>
	</tr>        
    <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="50%" style="padding-bottom:50"></td>
        <td width="50%" align="center" style="padding-bottom:50"></td>
	</tr>        
    <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="50%"></td>
        <td width="50%" align="center"><?php echo $pejabat['bupati'];?></td>
	</tr>        
    <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="50%"></td>
        <td width="50%" align="center"></td>
	</tr>        
    <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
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
            </table><b><hr size="2px" color="#000000"></b><br />                            
		<table cellspacing="0"  cellpadding="2" border="0"  width="100%">
		    <tr style="font-size:16px; font-family:Arial, Helvetica, sans-serif">
            	<td width="100%" align="center"><U>SURAT PERINTAH TUGAS</U><br/>
                Nomor : 094 /<?php echo $pecah[1];?>/<?php echo $pecah[2];?>/<?php echo $pecah[3];?></td>
            </tr>    
        </table><br /><br />

<table cellspacing="0"  cellpadding="0" border="0"  width="100%">
  <tr style="font-size:16px; font-family:Arial, Helvetica, sans-serif">
    <td align="center">MEMERINTAHKAN<br/><br/></td>
  </tr>
</table>  	
<table cellspacing="0"  cellpadding="5" border="0"  width="100%">
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top">Kepada</td>
    <td width="2%" valign="top">:</td>
    <td width="2%" valign="top">1.</td>
    <td width="20%" valign="top">Nama</td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top"><?php echo $variabel['nama'];?></td>
  </tr>
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top"></td>
    <td width="2%" valign="top"></td>
    <td width="2%" valign="top"></td>
    <td width="20%" valign="top">NIP</td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top"><?php echo $variabel['nip9'];?></td>
  </tr>
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top"></td>
    <td width="2%" valign="top"></td>
    <td width="2%" valign="top"></td>
    <td width="20%" valign="top">Pangkat/Gol Ruang</td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top"><?php echo $variabel['pangkat'];?> - <?php echo $variabel['gol'];?></td>
  </tr>
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top"></td>
    <td width="2%" valign="top"></td>
    <td width="2%" valign="top"></td>
    <td width="20%" valign="top">Jabatan</td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top"><?php echo $variabel['jabatan'];?></td>
  </tr>
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top"></td>
    <td width="2%" valign="top"></td>
    <td width="2%" valign="top"></td>
    <td width="20%" valign="top">Unit Kerja</td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top">Sekretariat Daerah</td>
  </tr>
</table><br />
<table cellspacing="0"  cellpadding="5" border="0"  width="100%">
<?php
$no=2;
$noo=1;
$pengikut=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pengikut_sppd where nogabungan='".$nogabungan."' order by nomor");
	while($baris_data=mysqli_fetch_array($pengikut)){
?>	
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top"></td>
    <td width="2%" valign="top"></td>
    <?php if($no=='3' || $no=='4' || $no=='5' || $no=='6' || $no=='7' || $no=='8' || $no=='9' || $no=='10' ){?>
    <td width="2%" valign="top"></td>
    <?php }else{?>
    <td width="2%" valign="top"><?php echo $no;?>.</td>
    <?php }?>
    <td width="20%" valign="top">Pengikut <?php echo $noo;?></td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top"><?php echo $baris_data['nama'];?></td>
  </tr>
<?php $no++; $noo++;}?>  
</table><br/>
<table cellspacing="0"  cellpadding="5" border="0"  width="100%">
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top">Untuk</td>
    <td width="2%" valign="top">:</td>
    <td width="78%" valign="top" colspan="4" align="justify"><?php echo $variabel['perihal'];?><br/></td>
  </tr>
</table><br/>

<table cellspacing="0"  cellpadding="5" border="0"  width="100%">
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top"></td>
    <td width="24%" valign="top">Lamanya Perjalanan Dinas</td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top"><?php echo $jumlah_record ;?> hari</td>
  </tr>
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top"></td>
    <td width="24%" valign="top">Tanggal Berangkat</td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top"><?php echo tgl_indonesia($variabel['tgl_berangkat']);?></td>
  </tr>
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top"></td>
    <td width="24%" valign="top">Waktu</td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top">............. WIB s.d selesai</td>
  </tr>
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top"></td>
    <td width="24%" valign="top">Tanggal Kembali</td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top"><?php echo tgl_indonesia($variabel['tgl_kembali']);?></td>
  </tr>
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top"></td>
    <td width="24%" valign="top">Tempat</td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top"><?php echo $lokasi['lokasi'];?></td>
  </tr>
</table><br/><br />

<table cellspacing="0"  cellpadding="0" border="0"  width="100%">
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="95%" valign="top">Setelah melaksanakan tugas, harap menyampaikan laporan</td>
  </tr>
</table><br /><br />
<table cellspacing="0"  cellpadding="2" border="0"  width="100%">
    <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="50%"></td>
        <td width="15%">Ditetapkan di</td>
        <td width="35%">: Brebes</td>
	</tr>        
    <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="50%"></td>
        <td width="15%">Tanggal</td>
        <td width="35%">: <?php echo tgl_indonesia($variabel['tgl_surat']);?></td>
	</tr>
</table><br />            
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
            </table><b><hr size="2px" color="#000000"></b><br />                            
		<table cellspacing="0"  cellpadding="2" border="0"  width="100%">
		    <tr style="font-size:16px; font-family:Arial, Helvetica, sans-serif">
            	<td width="100%" align="center"><U>SURAT PERINTAH TUGAS</U><br/>
                Nomor : 094 /<?php echo $pecah[1];?>/<?php echo $pecah[2];?>/<?php echo $pecah[3];?></td>
            </tr>    
        </table><br /><br />

<table cellspacing="0"  cellpadding="0" border="0"  width="100%">
  <tr style="font-size:16px; font-family:Arial, Helvetica, sans-serif">
    <td align="center">MEMERINTAHKAN<br/><br/></td>
  </tr>
</table>  	
<table cellspacing="0"  cellpadding="5" border="0"  width="100%">
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top">Kepada</td>
    <td width="2%" valign="top">:</td>
    <td width="2%" valign="top">1.</td>
    <td width="20%" valign="top">Nama</td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top"><?php echo $variabel['nama'];?></td>
  </tr>
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top"></td>
    <td width="2%" valign="top"></td>
    <td width="2%" valign="top"></td>
    <td width="20%" valign="top">NIP</td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top"><?php echo $variabel['nip9'];?></td>
  </tr>
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top"></td>
    <td width="2%" valign="top"></td>
    <td width="2%" valign="top"></td>
    <td width="20%" valign="top">Pangkat/Gol Ruang</td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top"><?php echo $variabel['pangkat'];?> - <?php echo $variabel['gol'];?></td>
  </tr>
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top"></td>
    <td width="2%" valign="top"></td>
    <td width="2%" valign="top"></td>
    <td width="20%" valign="top">Jabatan</td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top"><?php echo $variabel['jabatan'];?></td>
  </tr>
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top"></td>
    <td width="2%" valign="top"></td>
    <td width="2%" valign="top"></td>
    <td width="20%" valign="top">Unit Kerja</td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top">Sekretariat Daerah</td>
  </tr>
</table><br />
<table cellspacing="0"  cellpadding="5" border="0"  width="100%">
<?php
$no=2;
$noo=1;
$pengikut=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pengikut_sppd where nogabungan='".$nogabungan."' order by nomor");
	while($baris_data=mysqli_fetch_array($pengikut)){
?>	
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top"></td>
    <td width="2%" valign="top"></td>
    <?php if($no=='3' || $no=='4' || $no=='5' || $no=='6' || $no=='7' || $no=='8' || $no=='9' || $no=='10' ){?>
    <td width="2%" valign="top"></td>
    <?php }else{?>
    <td width="2%" valign="top"><?php echo $no;?>.</td>
    <?php }?>
    <td width="20%" valign="top">Pengikut <?php echo $noo;?></td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top"><?php echo $baris_data['nama'];?></td>
  </tr>
<?php $no++; $noo++;}?>  
</table><br/>
<table cellspacing="0"  cellpadding="5" border="0"  width="100%">
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top">Untuk</td>
    <td width="2%" valign="top">:</td>
    <td width="78%" valign="top" colspan="4" align="justify"><?php echo $variabel['perihal'];?><br/></td>
  </tr>
</table><br/>

<table cellspacing="0"  cellpadding="5" border="0"  width="100%">
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top"></td>
    <td width="24%" valign="top">Lamanya Perjalanan Dinas</td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top"><?php echo $jumlah_record ;?> hari</td>
  </tr>
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top"></td>
    <td width="24%" valign="top">Tanggal Berangkat</td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top"><?php echo tgl_indonesia($variabel['tgl_berangkat']);?></td>
  </tr>
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top"></td>
    <td width="24%" valign="top">Waktu</td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top">............. WIB s.d selesai</td>
  </tr>
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top"></td>
    <td width="24%" valign="top">Tanggal Kembali</td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top"><?php echo tgl_indonesia($variabel['tgl_kembali']);?></td>
  </tr>
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="15%" valign="top"></td>
    <td width="24%" valign="top">Tempat</td>
    <td width="2%" valign="top">:</td>
    <td width="54%" valign="top"><?php echo $lokasi['lokasi'];?></td>
  </tr>
</table><br/><br />

<table cellspacing="0"  cellpadding="0" border="0"  width="100%">
  <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
    <td width="5%" valign="top"></td>
    <td width="95%" valign="top">Setelah melaksanakan tugas, harap menyampaikan laporan</td>
  </tr>
</table><br /><br />
<table cellspacing="0"  cellpadding="2" border="0"  width="100%">
    <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="50%"></td>
        <td width="15%">Ditetapkan di</td>
        <td width="35%">: Brebes</td>
	</tr>        
    <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
        <td width="50%"></td>
        <td width="15%">Tanggal</td>
        <td width="35%">: <?php echo tgl_indonesia($variabel['tgl_surat']);?></td>
	</tr>
</table><br />            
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