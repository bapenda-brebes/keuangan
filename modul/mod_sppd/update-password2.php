<?php 
$pass=$_POST['password'];
$kode_user=$_POST['kode_user'];
//$kode_user2=$_POST['kode_user2'];
	$passwd_hash = password_hash($pass, PASSWORD_DEFAULT); // hash password
?>
<?php
$input=mysqli_query($GLOBALS["___mysqli_ston"], "update userbkd set passwd='".$passwd_hash."' where kode_user='".$kode_user."'") or die (mysqli_error($GLOBALS["___mysqli_ston"]));
if ($input){
	echo "<script>alert('Password Anda Berhasil Diupdate, Silahkan Login Kembali .... !!!')</script>";
		echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=logout.php\">");
}
//		header("location:?modul=sppd&file=pns");
?>
