<?php 
$mysqli = mysqli_connect("localhost", "root", "", "sppd"); //sesuaikan dengan database anda 
if (!$mysqli) { echo "Error: Unable to connect to mysql." . PHP_EOL; echo "Debugging errno: " . mysqli_connect_errno() . PHP_EOL; echo "Debugging error: " . mysqli_connect_error() . PHP_EOL; exit; } if (isset($_GET['q'])) { $query = "SELECT lokasi FROM tb_lokasi WHERE lokasi LIKE '$_GET[q]%'"; $result=array(); if ($r = $mysqli->query($query)) {
        if ($r->num_rows > 0) {
        // output data of each row
            while($row = $r->fetch_assoc()) {
                $result[] = $row;
            }
        }
        echo json_encode($result);
        $r->close();
    }
}
 
 
mysqli_close($mysqli);
?>
<!DOCTYPE html>
<html lang="en-us">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Autocomplete menggunakan Typeahead dan Bootstrap</title>
        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css" >
    </head>
    <body>
 
 
<h1 class="text-center">Hello World</h1>
 
 
 
 
<div class="col-sm-4">
          <input class="typeahead form-control" type="text" placeholder="Search">
        </div>
 
 
        <!-- javascript -->
        <script src="bower_components/jquery/dist/jquery.min.js"></script>
        <script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
        <script src="../../js/typeahead.bundle.js"></script>
        <script src="bower_components/typeahead.js/dist/bloodhound.min.js"></script>
		<script>
            var provinsi = new Bloodhound({
              datumTokenizer: Bloodhound.tokenizers.obj.whitespace('nama_prov'),
              queryTokenizer: Bloodhound.tokenizers.whitespace,
              remote: {
                url: 'get_provinsi.php?q=%QUERY',
                wildcard: '%QUERY'
              }
            });
            provinsi.initialize();
            $('.typeahead').typeahead({
                    hint: false,
               }, {
              name: 'propinsi',
              display:'nama_prov',
              source: provinsi.ttAdapter(),
               limit: 10
            });
        </script>
    </body>
</html>