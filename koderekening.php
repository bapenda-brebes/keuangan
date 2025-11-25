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
$tahun=$_POST['tahun'];	
//echo $nogabungan;
?>	
		<table cellspacing="0"  cellpadding="0" border="0"  width="100%">
							<tr style="font-size:18px; font-family:Arial, Helvetica, sans-serif">
							  <td align="center"><b>KODE REKENING</b></td>
							</tr>
		</table><br />
		<?php
		$no=1;
			$data=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_koderekening order by kdbelanja");
			?>
                	<table cellspacing="0"  cellpadding="5" border="1"  width="100%">
                    	<thead>
                    		<tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                            	<th align="center">Nomor</th>
                            	<th align="center">Kode Rekening</th>
                            	<th align="center">Belanja</th>
                            </tr>
                        </thead>    
						<?php 
							while($baris_data=mysqli_fetch_array($data)){ 
						?>
                            <tr style="font-size:12px; font-family:Arial, Helvetica, sans-serif">
                                <td align="center" valign="top"><?php echo $no;?></b></td>
                                <td align="center" valign="top"><?php echo $baris_data['kdbelanja'];?></td>
                                <td valign="top"><?php echo $baris_data['belanja'];?></td>
                            </tr>								
                        <?php $no++;}?>
					</table>
        <script>
        window.print() 
        </script>
</body>
</html>