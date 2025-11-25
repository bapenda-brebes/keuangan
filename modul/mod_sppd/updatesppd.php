<?php
//print_r($_POST);
include'datediff.php';
$nogabungan=$_POST['nogabungan'];
			$sql_hapus2=mysqli_query($GLOBALS["___mysqli_ston"], "delete from tb_ceksppd where nogabungan='$nogabungan'");
//$nama=$_POST['nama'];
$nip=$_POST['nip'];
$kd_lokasi=$_POST['kd_lokasi'];
//$gol=$_POST['gol'];
//$pangkat=$_POST['pangkat'];
//$jabatan=$_POST['jabatan'];
//$lokasi=$_POST['lokasi'];
//$kd_lokasi=$_POST['kd_lokasi'];

$tglberangkat=$_POST['tgl_berangkat'];
$tgl=substr($tglberangkat,0,2);
$bln=substr($tglberangkat,3,2);
$thn=substr($tglberangkat,6,4);
$tglsk = $thn."-".$bln."-".$tgl;

$tglkembali=$_POST['tgl_kembali'];
$tgl1=substr($tglkembali,0,2);
$bln1=substr($tglkembali,3,2);
$thn1=substr($tglkembali,6,4);
$tglsk1 = $thn1."-".$bln1."-".$tgl1;

$tglsurat=$_POST['tgl_surat'];
$tgl2=substr($tglsurat,0,2);
$bln2=substr($tglsurat,3,2);
$thn2=substr($tglsurat,6,4);
$tglsk2 = $thn2."-".$bln2."-".$tgl2;
	if($bln2=="01"){
		$tengah="I";
	}elseif($bln2=="02"){
		$tengah="II";
	}elseif($bln2=="03"){
		$tengah="III";
	}elseif($bln2=="04"){
		$tengah="IV";
	}elseif($bln2=="05"){
		$tengah="V";
	}elseif($bln2=="06"){
		$tengah="VI";
	}elseif($bln2=="07"){
		$tengah="VII";
	}elseif($bln2=="08"){
		$tengah="VIII";
	}elseif($bln2=="09"){
		$tengah="IX";
	}elseif($bln2=="10"){
		$tengah="X";
	}elseif($bln2=="11"){
		$tengah="XI";
	}elseif($bln2=="12"){
		$tengah="XII";
	}
$kendaraan=$_POST['kendaraan'];
$anggaran=$_POST['anggaran'];
$perihal=$_POST['perihal'];
$nourut=$_POST['nourut'];
//$ket=$_POST['ket'];

$carinip=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_data where NIPBARU2='".$_POST['nip']."'"));
$carigol=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_gol where kd_gol='$carinip[kd_gol]'"));
	$carinoagenda=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_sppd where nogabungan='$nogabungan'"));
		//$eselon=$carinip['eselon'];
		//$tingkat=$carinip['tingkat'];
		//$jabatan=$carinip['jabatan'];
//$caritahun=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_tahun where tahun='".$_POST['tahun']."'"));
		//$nipkepala=$caritahun['nomor'];
		//$namakepala=$caritahun['bupati'];
		//$pangkatkepala=$caritahun['pangkat'];
		//$jabatankepala=$caritahun['jabatan'];
		//$tingkatkepala=$caritahun['tingkat'];
//$hitung1=mysql_fetch_array(mysql_query("select * from tb_tahun where tahun='$tahun'"));
//$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_sppd where tahun='$tahun'");
//$jumlah_record=mysqli_num_rows($hitung);
			//$no=($jumlah_record)+1;
			//if (strlen($no)==1) {
				//$no="000".$no;
			//}elseif (strlen($no)==2) {
				//$no="00".$no;
			//}elseif (strlen($no)==3) {
				//$no="0".$no;
			//}elseif (strlen($no)==4) {
				//$no=$no;
			//}
//$no_surat='094'.' / '.$no.' / '.$tengah.' / '.$tahun;

		$sql_simpan=mysqli_query($GLOBALS["___mysqli_ston"], "update tb_sppd set nip9='$nip', nama='$carinip[NAMA]', gol='$carigol[gol]', pangkat='$carigol[pangkat]', kd_lokasi='$kd_lokasi', tgl_berangkat='$tglsk', tgl_kembali='$tglsk1', tgl_surat='$tglsk2', kendaraan='$kendaraan', perihal='$perihal', nourut='$nourut', eselon='$carinip[eselon]', jabatan='$carinip[jabatan]', anggaran='$anggaran' where nogabungan='$nogabungan'")or die (mysqli_error($GLOBALS["___mysqli_ston"]));

	$hasil=dateDiff("$tglsk", "$tglsk1")."\n";
		for($a=0;$a<=$hasil;$a++){
		$cek=date('Y-m-d', strtotime($a.' day', strtotime($tglsk)));
			$sql_simpan21=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_ceksppd values ('', '$carinoagenda[no_agenda]', '$nip', '$cek', '$carinoagenda[tahun]', '$kendaraan', '$nogabungan', '$carinip[eselon]', 'Tutup')");
		}
			//$sql_hapus=mysql_query("delete from tb_ceksppd where tgl_berangkat='0000-00-00'");
		echo "<script>alert(\"Nomor Agenda : $carinoagenda[no_agenda] Berhasil Diupdate\")</script>";
		echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=?modul=sppd&file=proses&tahun=$carinoagenda[tahun]\">");

	//header("location:?modul=arsip&file=daftarsuratmasuk&tahun=$tahun");
?>
