<?php
($GLOBALS["___mysqli_ston"] = mysqli_connect("localhost", "root", ""));
mysqli_select_db($GLOBALS["___mysqli_ston"], anggota);
$user=$_POST['username'];
$pass=md5($_POST['password']);
$cekuser=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "select username from user where username='$user'"));
	if($cekuser>0){
		echo "Username sudah ada, silahkan ganti username anda..";
	}else{
		mysqli_query($GLOBALS["___mysqli_ston"], "insert into user values('','$user','$pass')");
		echo "Username berhasil ditambah";
	}
?>
<br><br><a href="cek_user.php">Form User</a>