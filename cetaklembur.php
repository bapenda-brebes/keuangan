<?php
//print_r($_POST);
include('koneksi.php');
include('fungsi.php');
$arrayskpd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_bantu_pengikut where noagenda='".$_POST['noagenda']."' and tahun='".$_POST['tahun']."'"));
$kantor=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kantor"));

?>		
		<table cellspacing="0"  cellpadding="0" border="0"  width="100%">
							<tr style="font-size:18px; font-family:Arial, Helvetica, sans-serif">
							  <td align="center"><u>NAMA LEMBUR : <?php echo strtoupper($arrayskpd['lembur']);?></u></td>
							</tr>
		</table>
		<?php
		//$no=1;
			$nama=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT distinct(tgl_berangkat) FROM tb_bantu_pengikut where noagenda='".$_POST['noagenda']."' and tahun='".$_POST['tahun']."'");
				while($baris_data=mysqli_fetch_array($nama)){ ?>
				<div style="font-family:Arial, Helvetica, sans-serif; font-size:16px">Tanggal Lembur : <?php echo tgl_indonesia($baris_data['tgl_berangkat']);?></div><br/>
                <table cellspacing="0"  cellpadding="5" border="1"  width="100%">
                                    <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                      <td align="center" width="5%">Nomor</td>
                                      <td align="center">Nama</td>
                                      <td align="center">NIP</td>
                                      <td align="center">Pangkat Golongan Ruang</td>
                                      <td align="center">Jabatan</td>
                                    </tr>
                                    <?php
									$no=1;
                                    $namapns=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_bantu_pengikut where noagenda='".$_POST['noagenda']."' and tahun='".$_POST['tahun']."' and tgl_berangkat='$baris_data[tgl_berangkat]'");
                                        while($baris_data2=mysqli_fetch_array($namapns)){ ?>
                                    <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                      <td align="center"><?php echo $no;?></td>
                                      <td><?php echo $baris_data2['nama'];?></td>
                                      <td><?php echo $baris_data2['nip'];?></td>
                                      <td><?php echo $baris_data2['pangkat'];?> - <?php echo $baris_data2['gol'];?></td>
                                      <td><?php echo $baris_data2['jabatan'];?></td>
                                    </tr>
									<?php $no++;} ?>                                    
                </table><br/>                         
        <?php  } ?>
