<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<script src="jquery-1.4.js"></script>
<script>
	$(document).ready(function(){
		$("#username").change(function(){
			$("#pesan").html("Cek Username");
			var username=$("#username").val();
	$.ajax({
			type : "POST",
			url  : "validasi.php",
			data : "username="+username,
			success : function(data) {
				if(data==0){
					$("#pesan").html('Username belum digunakan');
					$("#username").css('border', '3px #090 solid');
				} else {
					$("#pesan").html('Username telah digunakan');
					$("#username").css('border', '3px #033 solid');
				}
			}
	});
	})
	});
</script>
</head>

<body>
<form method="post" action="input_user.php">
<p>Username : <br />
<input type="text" id="username" name="username" /><span id="pesan"></span></p>
<p>Password : <br />
<input type="password" id="password" name="password" /></p>
<input type="submit" value="Simpan" />
</form>
</body>
</html>