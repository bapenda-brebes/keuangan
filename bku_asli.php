<?php
//print_r($_POST);
include('koneksi.php');
	$tgl=substr($_POST['tgldari3'],0,2);
	$bln=substr($_POST['tgldari3'],3,2);
	$thn=substr($_POST['tgldari3'],6,4);
	$tgldari = $thn."-".$bln."-".$tgl;
	$tgl1=substr($_POST['tglsampai3'],0,2);
	$bln1=substr($_POST['tglsampai3'],3,2);
	$thn1=substr($_POST['tglsampai3'],6,4);
	$tglsampai = $thn1."-".$bln1."-".$tgl1;

	//$SQL = mysqli_query($con, "DELETE FROM tb_saldo WHERE tgl>='".$tgldari."'");
	//eksekusi insert data
		$caridataa=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_a2 where tglvalidasi between '2021-01-01' and '2021-01-31' and status='Final Eksekusi' order by tglvalidasi");
			while($array_data=mysqli_fetch_array($caridataa)){


	$noo=1;
	$caridataa2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT jmlharga FROM tb_rinciana2 where kodegabungana2='".$array_data['kodegabungana2']."' order by kdgabungan");
		while($row=mysqli_fetch_array($caridataa2)){
		//echo $jumlah = $row['jmlharga'].'<br>';
        //$jumlah2      = $row->pph;
        // 3. memasukan ke array dari setiap baris
        //$jumlah1_ar[] = $jumlah1;
        //$jumlah2_ar[] = $jumlah2;
        //echo $row['jmlharga'].'&nbsp;';
		//echo $hasiljmlharga-$jumlah.'<br>';
		//echo $jumlah2.'<br>';

			//echo 'nourut :'.$noo.'<br>';
			//echo 'nourut :'.$no=$array_data['nourut'].'<br>';
			//echo 'jmltotalsemua :'.$hasiljmlharga.'<br>';
			echo $jumlah += $row['jmlharga'].'<br>';
			//$jmlselisih=$hasiljmlharga-$jmlharga;
			//echo 'jmlselisih :'.$jmlselisih.'<br>'.'<br>';
		//$noo++;
		//$hasiljmlharga++;
		}
			//echo $jumlah += $row['jmlharga'].'<br>';
			}
?>	
