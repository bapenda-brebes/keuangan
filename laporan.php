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
	$laporan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_laporan where nogabungan='".$_POST['nogabungan']."'"));

	if($variabel['eselon']=='Bupati' || $variabel['eselon']=='Wk Bupati')  {?>
    <br /><br /><br />
    <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
        <tr style="font-size:18px; font-family:Arial, Helvetica, sans-serif">
            <td width="100%" align="center">LAPORAN HASIL PERJALANAN DINAS</td>
        </tr>    
    </table><br/><BR />
    <table cellspacing="0"  cellpadding="5" border="0"  width="100%">
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">Nama</td>
        <td width="2%" valign="top">:</td>
        <td width="63%" valign="top" colspan="2"><?php echo $variabel['nama'];?></td>
      </tr>
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">Pangkat / Golongan</td>
        <td width="2%" valign="top">:</td>
        <td width="63%" valign="top" colspan="2">-</td>
      </tr>
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">Jabatan</td>
        <td width="2%" valign="top">:</td>
        <td width="63%" valign="top" colspan="2"><?php echo $variabel['jabatan'];?></td>
      </tr>
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">Untuk melaksanakan tugas</td>
        <td width="2%" valign="top">:</td>
        <td width="58%" valign="top" align="justify"><?php echo $variabel['perihal'];?></td>
        <td width="5%" valign="top"></td>
      </tr>
</table><br />
    <table cellspacing="0"  cellpadding="5" border="0"  width="100%">
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="40%" valign="top">Untuk melakukan perjalanan dinas</td>
        <td width="2%" valign="top"></td>
        <td width="53%" valign="top"></td>
      </tr>
    </table>  
    <table cellspacing="0"  cellpadding="5" border="0"  width="100%">
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">a. Nama tempat yang dituju</td>
        <td width="2%" valign="top">:</td>
        <td width="63%" valign="top"><?php echo $lokasi['lokasi'];?></td>
      </tr>
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">b. Dengan kendaraan</td>
        <td width="2%" valign="top">:</td>
        <td width="63%" valign="top"><?php echo $variabel['kendaraan'];?></td>
      </tr>
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">c. Berangkat</td>
        <td width="2%" valign="top">:</td>
        <td width="63%" valign="top"><?php echo tgl_indonesia($variabel['tgl_berangkat']);?></td>
      </tr>
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">d. Kembali</td>
        <td width="2%" valign="top">:</td>
        <td width="63%" valign="top"><?php echo tgl_indonesia($variabel['tgl_kembali']);?></td>
      </tr>
</table><br /><br />
    <table cellspacing="0"  cellpadding="5" border="0" width="100%">
        <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="5%"></td>
            <td width="90%" align="justify"><?php echo $laporan['laporan'];?></td>
            <td width="5%"></td>
        </tr>    
    </table><br/>
    <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
        <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="55%"></td>
            <td width="45%" align="center">Brebes, <?php echo tgl_indonesia($variabel['tgl_surat']);?></td>
        </tr>
        <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="55%"></td>
            <td width="45%" align="center">Yang Melaksanakan Perjalanan Dinas</td>
        </tr>
        <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="55%"></td>
            <td width="45%" align="center"><?php echo strtoupper($variabel['jabatan']);?></td>
        </tr>
    </table><br/><br /><br />            
    <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
        <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="55%"></td>
            <td width="45%" align="center"><?php echo $variabel['nama'];?></td>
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
        <tr style="font-size:18px; font-family:Arial, Helvetica, sans-serif">
            <td width="100%" align="center">LAPORAN TUGAS TERTULIS</td>
        </tr>    
    </table><br/>
    <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">1. Nama</td>
        <td width="2%" valign="top">:</td>
        <td width="63%" valign="top"><?php echo $variabel['nama'];?></td>
      </tr>
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">2. NIP</td>
        <td width="2%" valign="top">:</td>
        <td width="63%" valign="top"><?php echo $variabel['nip9'];?></td>
      </tr>
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">3. Pangkat / Golongan Ruang</td>
        <td width="2%" valign="top">:</td>
        <td width="63%" valign="top"><?php echo $variabel['pangkat'];?> - <?php echo $variabel['gol'];?></td>
      </tr>
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">4. Jabatan</td>
        <td width="2%" valign="top">:</td>
        <td width="63%" valign="top"><?php echo $variabel['jabatan'];?></td>
      </tr>
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">5. Tanggal</td>
        <td width="2%" valign="top">:</td>
        <td width="63%" valign="top"><?php echo tgl_indonesia($variabel['tgl_berangkat']);?></td>
      </tr>
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">6. Tempat</td>
        <td width="2%" valign="top">:</td>
        <td width="63%" valign="top"><?php echo $lokasi['lokasi'];?></td>
      </tr>
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">7. Tugas</td>
        <td width="2%" valign="top">:</td>
        <td width="63%" valign="top"><?php echo $variabel['perihal'];?></td>
      </tr>
</table><br />

    <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
        <tr style="font-size:18px; font-family:Arial, Helvetica, sans-serif">
            <td width="100%" align="center">HASIL KEGIATAN</td>
        </tr>    
    </table><br/>

    <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
        <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="5%"></td>
            <td width="90%" align="justify"><?php echo $laporan['laporan'];?></td>
            <td width="5%"></td>
        </tr>    
    </table><br/>

    <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
        <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="55%"></td>
            <td width="45%" align="center">Brebes, <?php echo tgl_indonesia($variabel['tgl_surat']);?></td>
        </tr>
        <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="55%"></td>
            <td width="45%" align="center">Yang Membuat Laporan</td>
        </tr>
    </table><br/><br /><br />            
    <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
        <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="55%"></td>
            <td width="45%" align="center"><?php echo $variabel['nama'];?></td>
        </tr>
        <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="55%"></td>
            <td width="45%" align="center"><?php echo $variabel['pangkat'];?> - <?php echo $variabel['gol'];?></td>
        </tr>
        <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="55%"></td>
            <td width="45%" align="center">NIP. <?php echo $variabel['nip9'];?></td>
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
        <tr style="font-size:18px; font-family:Arial, Helvetica, sans-serif">
            <td width="100%" align="center">LAPORAN TUGAS TERTULIS</td>
        </tr>    
    </table><br/>
    <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">1. Nama</td>
        <td width="2%" valign="top">:</td>
        <td width="63%" valign="top"><?php echo $variabel['nama'];?></td>
      </tr>
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">2. NIP</td>
        <td width="2%" valign="top">:</td>
        <td width="63%" valign="top"><?php echo $variabel['nip9'];?></td>
      </tr>
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">3. Pangkat / Golongan Ruang</td>
        <td width="2%" valign="top">:</td>
        <td width="63%" valign="top"><?php echo $variabel['pangkat'];?> - <?php echo $variabel['gol'];?></td>
      </tr>
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">4. Jabatan</td>
        <td width="2%" valign="top">:</td>
        <td width="63%" valign="top"><?php echo $variabel['jabatan'];?></td>
      </tr>
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">5. Tanggal</td>
        <td width="2%" valign="top">:</td>
        <td width="63%" valign="top"><?php echo tgl_indonesia($variabel['tgl_berangkat']);?></td>
      </tr>
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">6. Tempat</td>
        <td width="2%" valign="top">:</td>
        <td width="63%" valign="top"><?php echo $lokasi['lokasi'];?></td>
      </tr>
      <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
        <td width="5%" valign="top"></td>
        <td width="30%" valign="top">7. Tugas</td>
        <td width="2%" valign="top">:</td>
        <td width="63%" valign="top"><?php echo $variabel['perihal'];?></td>
      </tr>
</table><br />

    <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
        <tr style="font-size:18px; font-family:Arial, Helvetica, sans-serif">
            <td width="100%" align="center">HASIL KEGIATAN</td>
        </tr>    
    </table><br/>

    <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
        <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="5%"></td>
            <td width="90%" align="justify"><?php echo $laporan['laporan'];?></td>
            <td width="5%"></td>
        </tr>    
    </table><br/><br />

    <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
        <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="55%"></td>
            <td width="45%" align="center">Brebes, <?php echo tgl_indonesia($variabel['tgl_surat']);?></td>
        </tr>
        <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="55%"></td>
            <td width="45%" align="center">Yang Membuat Laporan</td>
        </tr>
    </table><br/><br /><br />            
    <table cellspacing="0"  cellpadding="2" border="0"  width="100%">
        <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="55%"></td>
            <td width="45%" align="center"><?php echo $variabel['nama'];?></td>
        </tr>
        <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="55%"></td>
            <td width="45%" align="center"><?php echo $variabel['pangkat'];?> - <?php echo $variabel['gol'];?></td>
        </tr>
        <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
            <td width="55%"></td>
            <td width="45%" align="center">NIP. <?php echo $variabel['nip9'];?></td>
        </tr>
    </table>
    <script>
    window.print() 
    </script>
<?php }?>