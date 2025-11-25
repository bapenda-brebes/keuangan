<?php
include'../../koneksi.php';
if (isset($_REQUEST['query'])) {

	$query = $_REQUEST['query'];
	
	$sql = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_lokasi WHERE lokasi LIKE '%{$query}%'");
	$array = array();
	
	while ($row = mysqli_fetch_assoc($sql)) {
		$array[] = $row['lokasi'];
	}
	
	echo json_encode ($array); //Return the JSON Array

}

?>
