<?php
require_once 'koneksi.php';
$hari = array("Minggu","Senin","Selasa","Rabu","Kamis","Jum'at","Sabtu");
$bulan = array("","Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
if(isset($_POST['username']) && isset($_POST['password']) && isset($_POST['tahun'])){
	$username = $_POST['username'];
	$password = $_POST['password'];
	$tahun = $_POST['tahun'];
	$kodebagian = $_POST['kodebagian'];
	
	// pastikan username dan password adalah berupa huruf atau angka.
		$sql_check="SELECT * FROM userbkd WHERE username='".$username."' and kodebagian='".$kodebagian."'";
		$result=mysqli_query($GLOBALS["___mysqli_ston"], $sql_check);
		$getUser=mysqli_num_rows($result);
		$getDataUser=mysqli_fetch_array($result);
		// Apabila username dan password ditemukan
		if ($getUser === 1 && $getDataUser['username']=='admin') {
			if (password_verify($password,$getDataUser['passwd'])) {
				session_start();
				$_SESSION['kode_user']=$getDataUser['kode_user'];
				$_SESSION['level']=$getDataUser['level'];
				$_SESSION['username']=$getDataUser['username'];
				$_SESSION['tahun']=$_POST['tahun'];
				$_SESSION['kodebagian']=$getDataUser['kodebagian'];
				header("location:media.php?modul=keuangan&content=kegiatan&file=dokumen&keuangan=kegiatan");
				//echo "Is Valid User";
			}else{
				echo "<link href='style.css' rel=stylesheet type=text/css>";
				echo "<center>LOGIN GAGAL! <br>
						Username atau Password Anda tidak benar.<br>
						Atau account Anda sedang diblokir......<br>";
				echo "<a href='index.php' style='color:#265180'><b>ULANGI LAGI</b></a></center>";
			}	
		}else if($getUser === 1 && $getDataUser['username']!='admin'){
			if (password_verify($password,$getDataUser['passwd'])) {
				session_start();
				$_SESSION['kode_user']=$getDataUser['kode_user'];
				$_SESSION['level']=$getDataUser['level'];
				$_SESSION['username']=$getDataUser['username'];
				$_SESSION['tahun']=$_POST['tahun'];
				$_SESSION['kodebagian']=$getDataUser['kodebagian'];
				header("location:media.php?modul=keuangan&content=a2&file=dokumen2&keuangan=a2");
				//echo "Is Valid User";
			}else{
				echo "<link href='style.css' rel=stylesheet type=text/css>";
				echo "<center>LOGIN GAGAL! <br>
						Username atau Password Anda tidak benar.<br>
						Atau account Anda sedang diblokir......<br>";
				echo "<a href='index.php' style='color:#265180'><b>ULANGI LAGI</b></a></center>";
			}	
		}else{
			echo "<link href='style.css' rel=stylesheet type=text/css>";
			echo "<center>LOGIN GAGAL! <br>
					Username atau Password Anda tidak benar.<br>
					Atau account Anda sedang diblokir.<br>";
			echo "<a href='index.php' style='color:#265180'><b>ULANGI LAGI</b></a></center>";
		}
}else{?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>e-Keuangan</title>
   	<link rel="shortcut icon" href="images/brebes2.png" />
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <!-- Bootstrap 3.3.4 -->
    <!--<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />-->
    <!-- Font Awesome Icons -->
    <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <!-- Theme style -->
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <!-- iCheck -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css"
            integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
        <script>
            // membuat fungsi change
            function change() {
    
                // membuat variabel berisi tipe input dari id='pass', id='pass' adalah form input password 
                var x = document.getElementById('password').type;
    
                //membuat if kondisi, jika tipe x adalah password maka jalankan perintah di bawahnya
                if (x == 'password') {
    
                    //ubah form input password menjadi text
                    document.getElementById('password').type = 'text';
                    
                    //ubah icon mata terbuka menjadi tertutup
                    document.getElementById('mybutton').innerHTML = `<svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-eye-slash-fill" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M10.79 12.912l-1.614-1.615a3.5 3.5 0 0 1-4.474-4.474l-2.06-2.06C.938 6.278 0 8 0 8s3 5.5 8 5.5a7.029 7.029 0 0 0 2.79-.588zM5.21 3.088A7.028 7.028 0 0 1 8 2.5c5 0 8 5.5 8 5.5s-.939 1.721-2.641 3.238l-2.062-2.062a3.5 3.5 0 0 0-4.474-4.474L5.21 3.089z"/>
                                                                    <path d="M5.525 7.646a2.5 2.5 0 0 0 2.829 2.829l-2.83-2.829zm4.95.708l-2.829-2.83a2.5 2.5 0 0 1 2.829 2.829z"/>
                                                                    <path fill-rule="evenodd" d="M13.646 14.354l-12-12 .708-.708 12 12-.708.708z"/>
                                                                    </svg>`;
                }
                else {
    
                    //ubah form input password menjadi text
                    document.getElementById('password').type = 'password';
    
                    //ubah icon mata terbuka menjadi tertutup
                    document.getElementById('mybutton').innerHTML = `<svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-eye-fill" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/>
                                                                    <path fill-rule="evenodd" d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/>
                                                                    </svg>`;
                }
            }
        </script>

  </head>
<body class="container" style="width:100%; height:100%; background-color:#99F">
        <div class="login-box">
              <div class="login-box-body">
              
              <center><img src='images/brebes2.png' alt='user image' height="20%" width="25%"><br><br>
              <div style="color:#00F; font-size:16px; font-weight:900">SIM - KEUANGAN (A2)<BR>BAPENDA KABUPATEN BREBES</div>
              <div style="color:#F00; font-size:13px; font-weight:900">Brebes, <?php echo date("j")." ".$bulan[date("n")]." ".date("Y");?></div></p></p></center>
                      <!--<div class="box box-solid box-danger">
                        <div class="box-header">
                          <img class='img' src='images/brebes2.png' alt='user image'> <h3 class="box-title">e-SPPD</h3>
                        </div>
                      </div>-->	
                 <form role="form" method="post" enctype="multipart/form-data" onSubmit="return validasiLogin(this)">
                <div class="form-group has-feedback">
                      <select class="form-control" name="kodebagian" id="kodebagian">
                        <?php
                            $bagian=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_bagian order by kodebagian");
                            while($array_bagian=mysqli_fetch_array($bagian)){
                              echo "<option value=\"$array_bagian[kodebagian]\">$array_bagian[bagian]</option>\n";
                            }
                        ?>
                    </select>
                </div>
                  <div class="form-group">
                      <div class="input-group">
                        <input type="text" class="form-control" placeholder="Username" id="username" name="username" autocomplete="off"/>
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="fa fa-user"></i></span>
                            </div> 
                      </div>	                                           
                  </div>
                  <div class="form-group">
                      <div class="input-group">
                        <input type="password" class="form-control" placeholder="Password" id="password" name="password"/>
                            <div class="input-group-append">
                            <span id="mybutton" onclick="change()" class="input-group-text">
                
                                            <!-- icon mata bawaan bootstrap  -->
                                            <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-eye-fill" fill="currentColor"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z" />
                                                <path fill-rule="evenodd"
                                                    d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z" />
                                            </svg>
                                        </span>
                            </div>                            
                      </div>
                  </div>          
                <div class="form-group has-feedback">
                      <select class="form-control" name="tahun" id="tahun">
                        <?php
                            $tahun=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT distinct(tahun) FROM tb_tahun order by tahun");
                            while($array_tahun=mysqli_fetch_array($tahun)){
                              echo "<option value=\"$array_tahun[tahun]\">$array_tahun[tahun]</option>\n";
                            }
                        ?>
                    </select>
                </div>
        
                  <div class="row">
                    <div class="col-12">
                        <div class="box-tools pull-right">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-sign-in"></i> Login</button>
                        </div>    
                    </div><!-- /.col -->
                  </div>
                </form>
                  <div class="social-auth-links text-center">
                  </div><!-- /.social-auth-links -->
              </div><!-- /.login-box-body -->
        </div><!-- /.login-box -->
</body>
</html>
<?php } ?>