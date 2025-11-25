<?php
//print_r($_POST);
include('koneksi.php');
include('fungsi.php');
$arrayskpd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_bantu_pengikut where tahun='".$_POST['tahun']."' and kodebagian='".$_POST['kodebagian']."'"));
$kantor=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kantor"));

?>		
		<table cellspacing="0"  cellpadding="5" border="0"  width="100%">
							<tr style="font-size:18px; font-family:Arial, Helvetica, sans-serif">
							  <td align="center" colspan="3">DATA LEMBUR TAHUN <?php echo $_POST['tahun'];?></td>
							</tr>
		</table><br/>                            
		<?php
		//$no=1;
			$nama=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT distinct(lembur),tahun,kodebagian FROM tb_bantu_pengikut where tahun='".$_POST['tahun']."' and kodebagian='".$_POST['kodebagian']."'");
				while($baris_data=mysqli_fetch_array($nama)){ ?>
				<div style="font-family:Arial, Helvetica, sans-serif; font-size:18px">Nama Lembur : <?php echo $arrayskpd['lembur'];?></div><br/>
                <table cellspacing="0"  cellpadding="2" border="1"  width="100%">
                                    <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                      <td align="center" width="5%">Nomor</td>
                                      <td width="20%" align="center">Nama</td>
                                      <td width="20%" align="center">NIP</td>
                                      <td width="20%" align="center">Pangkat Golongan Ruang</td>
                                      <td width="15%" align="center">Tanggal Lembur</td>
                                    </tr>
                                    <?php
									$no=1;
                                    $namapns=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_bantu_pengikut where tahun='".$_POST['tahun']."' and lembur='$baris_data[lembur]' order by tgl_berangkat");
                                        while($baris_data2=mysqli_fetch_array($namapns)){ ?>
                                    <tr style="font-size:14px; font-family:Arial, Helvetica, sans-serif">
                                      <td align="center"><?php echo $no;?></td>
                                      <td><?php echo $baris_data2['nama'];?></td>
                                      <td><?php echo $baris_data2['nip'];?></td>
                                      <td><?php echo $baris_data2['pangkat'];?> - <?php echo $baris_data2['gol'];?></td>
                                      <td><?php echo tgl_indonesia2($baris_data2['tgl_berangkat']);?></td>
                                    </tr>
									<?php $no++;} ?>                                    
                </table><br/>                         
        <?php  } ?>
