<?php
require_once 'koneksi.php';
require_once 'fungsi.php';
//require_once 'fungsi.php';
session_start();
//print_r($_POST['passwd']);
if(!empty($_SESSION['kode_user'])){
}else{
	header('location: index.php');
}
$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_a2 where tahun='".$_SESSION['tahun']."' and kode_user='".$_SESSION['kode_user']."'");
	$jumlah_record=mysqli_num_rows($hitung);
?>
<!DOCTYPE html>
<html lang="en"><head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>e-Keuangan</title>
    
	<link rel="shortcut icon" href="images/brebes2.png" />
    
    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="dist/css/jquery.dataTables.min.css">    
    <!-- Optional theme -->
    <link rel="stylesheet" href="dist/css/bootstrap-theme.min.css">
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap core CSS -->
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- Font Awesome Icons -->
    <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="css/sourcesans.css" rel="stylesheet" type="text/css" />
    <link href="css/style.css" rel="stylesheet" type="text/css" />
    <!-- Select2 -->
    <link rel="stylesheet" href="plugins/select2/select2.min.css">
    <!-- Theme style -->
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <!-- iCheck -->
    <link href="plugins/iCheck/square/blue.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
    <link href="plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="plugins/datatables/dataTables.responsive.css">

    <!-- Morris chart -->
    <link rel="stylesheet" href="plugins/morris/morris.css">
    <!-- jvectormap -->
    <link rel="stylesheet" href="plugins/jvectormap/jquery-jvectormap-1.2.2.css">
    <link href="plugins/datepicker/datepicker3.css" rel="stylesheet"/>
    <link href="plugins/daterangepicker/daterangepicker-bs3.css" rel="stylesheet" type="text/css" />
    <!-- iCheck for checkboxes and radio inputs 
    <link href="plugins/iCheck/all.css" rel="stylesheet" type="text/css" /> -->
    <!-- Bootstrap Color Picker -->
    <link href="plugins/colorpicker/bootstrap-colorpicker.min.css" rel="stylesheet"/>
    <!-- Bootstrap time Picker -->
    <link href="plugins/timepicker/bootstrap-timepicker.min.css" rel="stylesheet"/>
    <!-- iCheck for checkboxes and radio inputs -->
    <!--<link rel="stylesheet" href="plugins/iCheck/all.css">-->
    <!-- Theme style
    <link href="plugins/iCheck/all.css" rel="stylesheet" type="text/css" /> -->
    <link rel="stylesheet" href="plugins/pace-progress/themes/purple/pace-theme-flash.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="css/ionicons.min.css">
    <script src="js/jquery.min.js"></script>
	<script src="js/jquery-1.4.js"></script>
	<script type="text/javascript">

	var htmlobjek;
		$(document).ready(function(){
		$("#harga2, #volume2").change(function(){
		  var harga2 = $("#harga2").val();
		  var volume2 = $("#volume2").val();
		  //alert('masuk');
			$.ajax({
			url: "modul/mod_keuangan/ambilhasilperkalian.php",
			data: "harga2="+harga2+"&volume2="+volume2,
			cache: false,
			success: function(msg){
			$("#jmlharga2").html(msg);
			}
			});
		});
   });

		var htmlobjek;
		$(document).ready(function(){
		$("#kdkegiatan").change(function(){
		var kdkegiatan = $("#kdkegiatan").val();
		var tahun = $("#tahun").val();
		//var kode_user = $("#kode_user").val();
		$.ajax({
		url: "modul/mod_keuangan/ambilkdkegiatan.php",
		data: "kdkegiatan="+kdkegiatan+"&tahun="+tahun,
		cache: false,
		success: function(msg){
		$("#kdsubkegiatan").html(msg);
		}
		});
		});
		});

		var htmlobjek;
		$(document).ready(function(){
		$("#kdsubkegiatan").change(function(){
		var kdsubkegiatan = $("#kdsubkegiatan").val();
		var kdkegiatan = $("#kdkegiatan").val();
		var tahun = $("#tahun").val();
		//var kode_user = $("#kode_user").val();
		$.ajax({
		url: "modul/mod_keuangan/ambilkdkegiatan2.php",
		data: "kdkegiatan="+kdkegiatan+"&tahun="+tahun+"&kdsubkegiatan="+kdsubkegiatan,
		cache: false,
		success: function(msg){
		$("#kdbelanja").html(msg);
		}
		});
		});
		});

		var htmlobjek;
		$(document).ready(function(){
		$("#kdbelanja").change(function(){
		var kdsubkegiatan = $("#kdsubkegiatan").val();
		var kdbelanja = $("#kdbelanja").val();
		var kdkegiatan = $("#kdkegiatan").val();
		var tahun = $("#tahun").val();
		var kode_user = $("#kode_user").val();
		$.ajax({
		url: "modul/mod_keuangan/ambilkdkegiatan2_agab1.php",
		data: "kdkegiatan="+kdkegiatan+"&tahun="+tahun+"&kdsubkegiatan="+kdsubkegiatan+"&kode_user="+kode_user+"&kdbelanja="+kdbelanja,
		cache: false,
		success: function(msg){
		$("#sisa").html(msg);
		}
		});
		});
		});


		var htmlobjek;
		$(document).ready(function(){
		$("#kdkegiatan2").change(function(){
		var kdkegiatan2 = $("#kdkegiatan2").val();
		var tahun = $("#tahun").val();
		var kode_user = $("#kode_user").val();
		$.ajax({
		url: "modul/mod_keuangan/ambilkdkegiatan_a.php",
		data: "kdkegiatan2="+kdkegiatan2+"&kode_user="+kode_user+"&tahun="+tahun,
		cache: false,
		success: function(msg){
		$("#kdsubkegiatan2").html(msg);
		}
		});
		});
		});

		var htmlobjek;
		$(document).ready(function(){
		$("#kdsubkegiatan2").change(function(){
		var kdsubkegiatan2 = $("#kdsubkegiatan2").val();
		var kdkegiatan2 = $("#kdkegiatan2").val();
		var tahun = $("#tahun").val();
		var kode_user = $("#kode_user").val();
		$.ajax({
		url: "modul/mod_keuangan/ambilkdkegiatan2_a.php",
		data: "kdkegiatan2="+kdkegiatan2+"&tahun="+tahun+"&kdsubkegiatan2="+kdsubkegiatan2+"&kode_user="+kode_user,
		cache: false,
		success: function(msg){
		$("#kdbelanja2").html(msg);
		}
		});
		});
		});



		var htmlobjek;
		$(document).ready(function(){
		$("#kdbelanja2").change(function(){
		var kdsubkegiatan2 = $("#kdsubkegiatan2").val();
		var kdbelanja2 = $("#kdbelanja2").val();
		var kdkegiatan2 = $("#kdkegiatan2").val();
		var tahun = $("#tahun").val();
		var kode_user = $("#kode_user").val();
		var kodegabungana2 = $("#kodegabungana2").val();
		$.ajax({
		url: "modul/mod_keuangan/ambilkdkegiatan2_agab.php",
		data: "kdkegiatan2="+kdkegiatan2+"&tahun="+tahun+"&kdsubkegiatan2="+kdsubkegiatan2+"&kode_user="+kode_user+"&kdbelanja2="+kdbelanja2+"&kodegabungana2="+kodegabungana2,
		cache: false,
		success: function(msg){
		$("#sisa2").html(msg);
		}
		});
		});
		});


		var htmlobjek;
		$(document).ready(function(){
		$("#kdkegiatankartu").change(function(){
		var kdkegiatankartu = $("#kdkegiatankartu").val();
		$.ajax({
		url: "modul/mod_keuangan/ambilkdkegiatankartu.php",
		data: "kdkegiatankartu="+kdkegiatankartu+"&tahun="+tahun,
		cache: false,
		success: function(msg){
		$("#kdsubkegiatankartu").html(msg);
		}
		});
		});
		});

		var htmlobjek;
		$(document).ready(function(){
		$("#kdsubkegiatankartu").change(function(){
		var kdsubkegiatankartu = $("#kdsubkegiatankartu").val();
		var kdkegiatankartu = $("#kdkegiatankartu").val();
		$.ajax({
		url: "modul/mod_keuangan/ambilkdkegiatan2kartu.php",
		data: "kdkegiatankartu="+kdkegiatankartu+"&kdsubkegiatankartu="+kdsubkegiatankartu,
		cache: false,
		success: function(msg){
		$("#kdbelanjakartu").html(msg);
		}
		});
		});
		});


		var htmlobjek;
		$(document).ready(function(){
		$("#peruntukan").change(function(){
		var peruntukan = $("#peruntukan").val();
		var tahun = $("#tahun").val();
		$.ajax({
		url: "modul/mod_keuangan/ambilperuntukan.php",
		data: "peruntukan="+peruntukan+"&tahun="+tahun,
		cache: false,
		success: function(msg){
		$("#kodegabungana2").html(msg);
		}
		});
		});
		});

		var htmlobjek;
		$(document).ready(function(){
		$("#kdkegiatanekspor").change(function(){
		var kdkegiatanekspor = $("#kdkegiatanekspor").val();
		var tahun = $("#tahun").val();
		//var kode_user = $("#kode_user").val();
		$.ajax({
		url: "modul/mod_keuangan/ambilkdkegiatanekspor.php",
		data: "kdkegiatanekspor="+kdkegiatanekspor+"&tahun="+tahun,
		cache: false,
		success: function(msg){
		$("#kdsubkegiatanekspor").html(msg);
		}
		});
		});
		});

		var htmlobjek;
		$(document).ready(function(){
		//apabila terjadi event onchange terhadap object <select id=propinsi>
		$("#nip").change(function(){
		var nip = $("#nip").val();
		//var gol = $("#gol").val();
		$.ajax({
		url: "modul/mod_sppd/ambildesa.php",
		data: "nip="+nip,
		cache: false,
		success: function(msg){
		//jika data sukses diambil dari server kita tampilkan
		//di <select id=kota>
		$("#nama").html(msg);
		//alert(nip);
		}
		});
		});
		});

		var htmlobjek;
		$(document).ready(function(){
		//apabila terjadi event onchange terhadap object <select id=propinsi>
		$("#jaga").change(function(){
		var jaga = $("#jaga").val();
		//var kd_fakultas = $("#kd_fakultas").val();

		$.ajax({
		url: "modul/mod_jaga/jaga.php",
		data: "jaga="+jaga,
		cache: false,
		success: function(msg){
		//jika data sukses diambil dari server kita tampilkan
		//di <select id=kota>
		$("#jaga1").html(msg);
		}
		});
		});
		});		
		
		var htmlobjek;
		$(document).ready(function(){
		//apabila terjadi event onchange terhadap object <select id=propinsi>
		$("#jaga1").change(function(){
		var jaga1 = $("#jaga1").val();
		$.ajax({
		url: "modul/mod_jaga/ambildesa.php",
		data: "jaga1="+jaga1,
		cache: false,
		success: function(msg){
		//jika data sukses diambil dari server kita tampilkan
		//di <select id=kota>
		$("#desa").html(msg);
		}
		});
		});
		});		
</script>
    <style>
      .color-palette {
        height: 35px;
        line-height: 35px;
        text-align: center;
      }
      .color-palette-set {
        margin-bottom: 15px;
      }
      .color-palette span {
        display: none;
        font-size: 12px;
      }
      .color-palette:hover span {
        display: block;
      }
      .color-palette-box h4 {
        position: absolute;
        top: 100%;
        left: 25px;
        margin-top: -40px;
        color: rgba(255, 255, 255, 0.8);
        font-size: 12px;
        display: block;
        z-index: 7;
      }
    </style>
    <style type="text/css">
      /* FROM HTTP://WWW.GETBOOTSTRAP.COM
        * Glyphicons
        *
        * Special styles for displaying the icons and their classes in the docs.
        */

      .bs-glyphicons {
        padding-left: 0;
        padding-bottom: 1px;
        margin-bottom: 20px;
        list-style: none;
        overflow: hidden;
      }
      .bs-glyphicons li {
        float: left;
        width: 25%;
        height: 115px;
        padding: 10px;
        margin: 0 -1px -1px 0;
        font-size: 12px;
        line-height: 1.4;
        text-align: center;
        border: 1px solid #ddd;
      }
      .bs-glyphicons .glyphicon {
        margin-top: 5px;
        margin-bottom: 10px;
        font-size: 24px;
      }
      .bs-glyphicons .glyphicon-class {
        display: block;
        text-align: center;
        word-wrap: break-word; /* Help out IE10+ with class names */
      }
      .bs-glyphicons li:hover {
        background-color: rgba(86,61,124,.1);
      }

      @media (min-width: 768px) {
        .bs-glyphicons li {
          width: 12.5%;
        }
      }
    </style>
    <style>
      .color-palette {
        height: 35px;
        line-height: 35px;
        text-align: center;

      }
      .color-palette-set {
        margin-bottom: 15px;
      }
      .color-palette span {
        display: none;
        font-size: 12px;
      }
      .color-palette:hover span {
        display: block;
      }
      .color-palette-box h4 {
        position: absolute;
        top: 100%;
        left: 25px;
        margin-top: -40px;
        color: rgba(255, 255, 255, 0.8);
        font-size: 12px;
        display: block;    
        z-index: 7;
      }
    </style>

        <style>
            .dataTables_wrapper .dataTables_processing {
                position: absolute;
                top: 50%;
                left: 50%;
                width: 100%;
                height: 40px;
                margin-left: -50%;
                margin-top: -25px;
                padding-top: 20px;
                text-align: center;
                font-size: 1.2em;
                color:grey;
            }
			.datepicker {
			z-index:1051 !important;
			}
       </style>
</head>
<body class="hold-transition sidebar-mini pace-green skin-yellow fixed">
<!--<body class="hold-transition skin-red sidebar-mini fixed pace-warning">-->
    <div class="wrapper">      
      <header class="main-header">
            <!-- Logo -->
            <a href="#" class="logo">
              <!-- mini logo for sidebar mini 50x50 pixels -->
              <span class="logo-mini"></span>
              <!-- logo for regular state and mobile devices -->
              <span class="logo-lg"><img src="images/brebes2.png" style="height:23%; width:23%"><font style="font-size:20px"> PAKET A2</font></span>
            </a>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top" role="navigation">
              <!-- Sidebar toggle button-->
              <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
              </a>
            <div class="collapse navbar-collapse pull-right" id="navbar-collapse">
              <ul class="nav navbar-nav">
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                      <i class="glyphicon glyphicon-user"></i> <?PHP echo $_SESSION['username'] ; ?> Tahun : <?PHP echo $_SESSION['tahun'] ; ?><span class="caret"></span>
                    </a>
                      <ul class="dropdown-menu" role="menu">
                        <li><a href="#" data-toggle="modal" data-target="#<?PHP echo $_SESSION['kode_user']; ?>">Rubah Password</a></li>
                      </ul>
                  </li>
                  <!-- Control Sidebar Toggle Button -->
                  <li>
                    <a data-toggle="modal" href="#keluar"><i class="fa fa-power-off"></i> Logout</a>
                  </li>
                </ul>
             </div>
        </nav>
      </header>

<!--modal-->
<div class="modal fade" id="<?PHP echo $_SESSION['kode_user']; ?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"> &times;</span></button>
        EDIT PASSWORD USERNAME : <?PHP echo $_SESSION['username']; ?>
       </div> 
      <div class="modal-body">
            <form  class="form-horizontal" name="postform" id="modal" method="post" action="?modul=sppd&file=update-password">
                <input type="hidden" value="<?PHP echo $_SESSION['kode_user']; ?>" name="kode_user">
                    <div class="row">
                            <div class="col-md-12">
                                    Masukkan Password Baru
                            </div>  
                            <div class="col-md-12">    
                                <input name="password" type="text" class="form-control" autocomplete="off"/>
                            </div>
					</div><br />
                    <div class="row">
                            <div class="col-md-12">
                              <button type="submit" class="btn btn-success">Update</button>
                            </div>
                    </div>
			</form>
		</div>
	  </div>
	</div>
</div>

      <!-- Left side column. contains the logo and sidebar -->
      <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
          <!-- Sidebar user panel -->
          <!-- search form -->
          <!-- /.search form -->
          <!-- sidebar menu: : style can be found in sidebar.less -->
          <ul class="sidebar-menu">
            <?php if($_SESSION['level']=='admin'){ ?>
                <li class="treeview<?PHP echo($_GET['content']=="edit-a2" || $_GET['content']=="up" || $_GET['content']=="up1" || $_GET['content']=="pengikut" || $_GET['content']=="rekap-sppd2" || $_GET['content']=="kendali" || $_GET['content']=="kegiatan" || $_GET['content']=="pajak2" || $_GET['content']=="pajak3" || $_GET['content']=="create" || $_GET['content']=="anggaran" || $_GET['content']=="spm" || $_GET['content']=="belanja" || $_GET['content']=="pajak")?" active":""; ?>">
                  <a href="#">
                    <i class="glyphicon glyphicon-envelope"></i>
                    <span>Master</span>
                    <i class="fa fa-angle-left pull-right"></i>
                  </a>
                  <ul class="treeview-menu">
                      <li<?PHP echo($_GET['content']=="kegiatan")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=kegiatan&file=dokumen&keuangan=kegiatan"><i class="fa fa-circle-o"></i> Master Dokumen</a></li>
                      <li<?PHP echo($_GET['content']=="create")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=create&file=create"><i class="fa fa-circle-o"></i> Create Dokumen Per Tahun</a></li>
                      <li<?PHP echo($_GET['content']=="anggaran")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=anggaran&file=anggaran"><i class="fa fa-circle-o"></i> Input Anggaran Per Tahun</a></li>
                      <li<?PHP echo($_GET['content']=="edit-a2")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=edit-a2&file=validasia2"><i class="fa fa-circle-o"></i> Validasi A2</a></li>
                      <li<?PHP echo($_GET['content']=="up")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=up&file=up"><i class="fa fa-circle-o"></i> Input UP dan Setoran Pajak</a></li>
                      <li<?PHP echo($_GET['content']=="pajak2")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=pajak2&file=cetakguadmin"><i class="fa fa-circle-o"></i> Cetak GU Per Bidang</a></li>
                      <li<?PHP echo($_GET['content']=="pajak")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=pajak&file=cetakgu"><i class="fa fa-circle-o"></i> Cetak GU</a></li>
                      <li<?PHP echo($_GET['content']=="kendali")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=kendali&file=kartu"><i class="fa fa-circle-o"></i> Cetak Kartu Kendali</a></li>
                      <li<?PHP echo($_GET['content']=="belanja")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=belanja&file=kartu4"><i class="fa fa-circle-o"></i> Kartu Kendali Per Belanja</a></li>
                      <li<?PHP echo($_GET['content']=="spm")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=spm&file=spm"><i class="fa fa-circle-o"></i> Cetak Persyaratan SPM</a></li>
                  </ul>	
                </li>
            <?php } ?>

            <?php if($_SESSION['level']!='admin'){ ?>
                <li class="treeview<?PHP echo($_GET['content']=="a2" || $_GET['content']=="pajak4" || $_GET['content']=="anggaran" || $_GET['content']=="belanja" || $_GET['content']=="pns" || $_GET['content']=="pajak2" || $_GET['content']=="kendali2")?" active":""; ?>">
                  <a href="#">
                    <i class="glyphicon glyphicon-envelope"></i>
                    <span>Dokumen</span>
                    <i class="fa fa-angle-left pull-right"></i>
                  </a>
                  <ul class="treeview-menu">
                      <li<?PHP echo($_GET['content']=="a2")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=a2&file=dokumen2&keuangan=a2"><i class="fa fa-circle-o"></i> Input A2 <span class="label label-danger pull-right"><?php echo $jumlah_record;?></span></a></li>
		      <li<?PHP echo($_GET['content']=="anggaran")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=anggaran&file=anggaran"><i class="fa fa-circle-o"></i> Input Anggaran Per Tahun</a></li>	
                      <li<?PHP echo($_GET['content']=="pajak4")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=pajak4&file=cetakguperbidang2"><i class="fa fa-circle-o"></i> Cetak GU</a></li>
                      <li<?PHP echo($_GET['content']=="kendali2")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=kendali2&file=kartu2"><i class="fa fa-circle-o"></i> Cetak Kartu Kendali</a></li>
                      <li<?PHP echo($_GET['content']=="pajak2")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=pajak2&file=cetakguperbidang"><i class="fa fa-circle-o"></i> Cetak GU Per Bidang</a></li>
                      <li<?PHP echo($_GET['content']=="belanja")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=belanja&file=kartu3"><i class="fa fa-circle-o"></i> Kartu Kendali Per Belanja</a></li>
                      <li<?PHP echo($_GET['content']=="pns")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=pns&file=prosespns"><i class="fa fa-circle-o"></i> Daftar PNS</a></li>
                  </ul>	
                </li>
			<?php }?>

            <?php if($_SESSION['level']=='admin'){ ?>
                <li class="treeview<?PHP echo($_GET['content']=="pns" || $_GET['content']=="kla" || $_GET['content']=="dpa" || $_GET['content']=="pph" || $_GET['content']=="pptk" || $_GET['content']=="noawalsk" || $_GET['content']=="daftar" || $_GET['content']=="rekening" || $_GET['content']=="user" || $_GET['content']=="bagian" || $_GET['content']=="tahun")?" active":""; ?>">
                  <a href="">
                    <i class="glyphicon glyphicon-check"></i>
                    <span>Tools</span>
                    <i class="fa fa-angle-left pull-right"></i>
                  </a>
                  <ul class="treeview-menu">
                      <li<?PHP echo($_GET['content']=="pph")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=pph&file=pph"><i class="fa fa-circle-o"></i> Jenis PPh</a></li>
                      <li<?PHP echo($_GET['content']=="pptk")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=pptk&file=prosespptk"><i class="fa fa-circle-o"></i> Daftar PPTK</a></li>
                      <li<?PHP echo($_GET['content']=="pns")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=pns&file=prosespns"><i class="fa fa-circle-o"></i> Daftar PNS</a></li>
                      <li<?PHP echo($_GET['content']=="bagian")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=bagian&file=bagian"><i class="fa fa-circle-o"></i> Daftar Bidang</a></li>
                      <li<?PHP echo($_GET['content']=="kla")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=kla&file=peruntukan"><i class="fa fa-circle-o"></i> Daftar Peruntukan</a></li>
                      <li<?PHP echo($_GET['content']=="daftar")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=daftar&file=pemeriksa"><i class="fa fa-circle-o"></i> Daftar Pemeriksa</a></li>
                      <li<?PHP echo($_GET['content']=="user")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=user&file=user"><i class="fa fa-circle-o"></i> Tambah User</a></li>
                      <li<?PHP echo($_GET['content']=="tahun")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=tahun&file=proseskepala"><i class="fa fa-circle-o"></i> Tim Penanda Tangan</a></li>
                      <li<?PHP echo($_GET['content']=="dpa")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=dpa&file=prosesdpa"><i class="fa fa-circle-o"></i> Daftar DPA</a></li>
                      <li<?PHP echo($_GET['content']=="rekening")?" class=\"active\"":"";?>><a href="?modul=keuangan&content=rekening&file=rekening"><i class="fa fa-circle-o"></i> Daftar Kode Rekening</a></li>
                      
                  </ul>	
                </li>
            <?php }?>    
          </ul>
        </section>
        <!-- /.sidebar -->
      </aside><!-- /.control-sidebar -->
      <!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Main content -->
        <section class="content">
        <section class="header">
          <ol class="bg-light-blue">
            <a href="#"><div style="color:#FFF" align="center">PAKET A2 BAPENDA KABUPATEN BREBES</div></a>
          </ol>
        </section>
			<?php
            //print_r($_GET);
            $select_modul="SELECT *FROM eps_modul WHERE url_seo='".$_GET['modul']."'";
            $query_modul=mysqli_query($GLOBALS["___mysqli_ston"], $select_modul);
            $array_modul=mysqli_fetch_array($query_modul);
            if(!empty($_GET['file']) and !empty($_GET['modul'])){
                if(file_exists("modul/$array_modul[folder]/$_GET[file].php")) {
                    include("modul/$array_modul[folder]/$_GET[file].php");
                }else{
                    echo "<h2>Error !<br/>Halaman tidak ditemukan !</h2>";
                }
            }
            ?>
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->

      <footer class="main-footer">
        <div class="pull-right hidden-xs">
          <b></b>
        </div>
        <strong>e-Keuangan &copy; Created by BAPENDA Kabupaten Brebes</strong>
      </footer>
    <div class='control-sidebar-bg'></div>  
</div>
<div class="modal fade" id="keluar" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                </button>
                Anda Yakin Mau Keluar Dari Program Ini ?
            </div>
            <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                  <a href="logout.php"><button type="button" class="btn btn-success">Yes</button></a>
            </div>
        </div>
    </div>
</div>                              
                    
	<script type="text/javascript" src="js/jquery.js"></script>
    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>

	<!--<script type="text/javascript" src="js/jquery.js"></script>
    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>-->
    <!-- Bootstrap 3.3.2 JS -->
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <!-- Select2 -->
    <script src="plugins/select2/select2.full.min.js"></script>
    <!-- FastClick -->
    <script src='plugins/fastclick/fastclick.min.js'></script>
    <!-- AdminLTE App -->
    <script src="dist/js/app.min.js" type="text/javascript"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="dist/js/demo.js" type="text/javascript"></script>
    <!-- iCheck 
    <script src="plugins/iCheck/icheck.min.js" type="text/javascript"></script>
    <script>
      $(function () {
        $('input').iCheck({
          checkboxClass: 'icheckbox_square-blue',
          radioClass: 'iradio_square-blue',
          increaseArea: '20%' // optional
        });
      });
    </script> -->

    <!-- SlimScroll -->
    <script src="plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    <!-- DataTables -->
    <script src="plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>
    <script type="text/javascript" language="javascript" src="plugins/datatables/jquery.dataTables.js"></script>
    <script type="text/javascript" language="javascript" src="plugins/datatables/dataTables.responsive.js"></script>
    <script type="text/javascript" language="javascript" src="plugins/datatables/dataTables.bootstrap.js"></script>
    <script type="text/javascript" language="javascript" src="plugins/datatables/common.js"></script>
	<script>
      $(function () {
        $('#example2').DataTable({
          "paging": true,
          "lengthChange": false,
          "searching": true,
 		  "responsive": true,
          "ordering": true,
          "info": true,
          "autoWidth": false
        });
      });

    </script>
    <script src="plugins/input-mask/jquery.inputmask.js" type="text/javascript"></script>
    <script src="plugins/input-mask/jquery.inputmask.date.extensions.js" type="text/javascript"></script>
    <script src="plugins/input-mask/jquery.inputmask.extensions.js" type="text/javascript"></script>
    <!-- date-range-picker -->
    <script src="js/moment.min.js" type="text/javascript"></script>
    <!-- bootstrap datepicker -->
    <script src="plugins/datepicker/bootstrap-datepicker.js" type="text/javascript"></script>
    <script src="plugins/datepicker/locales/bootstrap-datepicker.id.js" type="text/javascript"></script>
    <!-- bootstrap rangepicker -->
	<script src="plugins/daterangepicker/daterangepicker.js" type="text/javascript"></script>
    <!-- bootstrap color picker -->
    <script src="plugins/colorpicker/bootstrap-colorpicker.min.js" type="text/javascript"></script>
    <!-- bootstrap time picker -->
    <script src="plugins/timepicker/bootstrap-timepicker.min.js" type="text/javascript"></script>
    <!-- iCheck 1.0.1 -->
    <script src="plugins/iCheck/icheck.min.js"></script>
    <!-- Page script -->
	<script src="plugins/ckeditor/ckeditor.js"></script>
    <!-- Bootstrap WYSIHTML5 -->
    <script src="plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
	<script src="plugins/pace-progress/pace.min.js"></script>
    <script type="text/javascript">
      $(function () {
		$(".select2").select2();  
        //Datemask dd/mm/yyyy
        $("#datemask").inputmask("dd/mm/yyyy", {"placeholder": "dd-mm-yyyy"});
        //Datemask2 mm/dd/yyyy
        $("#datemask2").inputmask("mm/dd/yyyy", {"placeholder": "mm/dd/yyyy"});
        //Money Euro
        $("[data-mask]").inputmask();

        //Date range picker
        $('#tanggallembur').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
        $('#tgl_surat').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
        $('#tgl_kembali').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
        $('#tgl_berangkat').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
        $('#tglusul').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
        $('#tglijazah').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
        $('#tglsk').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
		$('#tgla2').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
		$('#tgla22').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
		$('#tgl').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
		$('#tglvalidasi').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
		$('#tgldari').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
		$('#tglsampai').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
		$('#tgldari2').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
		$('#tglsampai2').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
		$('#tgldari3').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
		$('#tglsampai3').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
		$('#tglspm').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
		$('#tglspm2').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
		$('#tgldpa').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
		$('#tgldari4').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
		$('#tglsampai4').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
        //Date range picker with time picker
        $('#reservationtime').daterangepicker({timePicker: true, timePickerIncrement: 30, format: 'MM/DD/YYYY h:mm A'});
		
        //Date range as a button
        $('#daterange-btn').daterangepicker(
                {
                  ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract('days', 1), moment().subtract('days', 1)],
                    'Last 7 Days': [moment().subtract('days', 6), moment()],
                    'Last 30 Days': [moment().subtract('days', 29), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract('month', 1).startOf('month'), moment().subtract('month', 1).endOf('month')]
                  },
                  startDate: moment().subtract('days', 29),
                  endDate: moment()
                },
        function (start, end) {
          $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        }
        );

        //iCheck for checkbox and radio inputs
        /*$('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
          checkboxClass: 'icheckbox_minimal-blue',
          radioClass: 'iradio_minimal-blue'
        });
        //Red color scheme for iCheck
        $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
          checkboxClass: 'icheckbox_minimal-red',
          radioClass: 'iradio_minimal-red'
        });
        //Flat red color scheme for iCheck
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
          checkboxClass: 'icheckbox_flat-green',
          radioClass: 'iradio_flat-green'
        });*/

        //Colorpicker
        $(".my-colorpicker1").colorpicker();
        //color picker with addon
        $(".my-colorpicker2").colorpicker();

        //Timepicker
        $(".timepicker").timepicker({
          showInputs: false
        });
      });
        //iCheck for checkbox and radio inputs
        $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
          checkboxClass: 'icheckbox_minimal-blue',
          radioClass: 'iradio_minimal-blue'
        });
        //Red color scheme for iCheck
        $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
          checkboxClass: 'icheckbox_minimal-red',
          radioClass: 'iradio_minimal-red'
        });
        //Flat red color scheme for iCheck
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
          checkboxClass: 'icheckbox_flat-green',
          radioClass: 'iradio_flat-green'
        });

        //Colorpicker
        $(".my-colorpicker1").colorpicker();
        //color picker with addon
        $(".my-colorpicker2").colorpicker();

        //Timepicker
        $(".timepicker").timepicker({
          showInputs: false
        });	  
    </script>
    <script>
      $(function () {
        // Replace the <textarea id="editor1"> with a CKEditor
        // instance, using default configuration.
        CKEDITOR.replace('editor1');
        //bootstrap WYSIHTML5 - text editor
        $(".textarea").wysihtml5();
      });
    </script>
</body>
</html>
