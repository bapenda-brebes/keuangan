<?php 
	$username = $_POST['username'];
	$password = $_POST['passwd'];
	$passwd_hash = password_hash($password, PASSWORD_DEFAULT); // hash password
	$level = $_POST['level'];
	
	$input = mysqli_query($GLOBALS["___mysqli_ston"], "INSERT INTO userbkd (kode_user, username, passwd, level) values('', '".$username."', '".$passwd_hash."', '".$level."')");
	if ($input){
		header("location:?modul=sppd&content=user&file=user");
	}

?>
