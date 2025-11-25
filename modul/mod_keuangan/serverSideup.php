<?php
//print_r($_SESSION);

	/**
		* Script:    DataTables server-side script for PHP 5.2+ and mysql 4.1+
		* Notes:     Based on a script by Allan Jardine that used the old PHP mysql_* functions.
		*            Rewritten to use the newer object oriented mysqli extension.
		* Copyright: 2010 - Allan Jardine (original script)
		*            2012 - Kari Söderholm, aka Haprog (updates)
		* License:   GPL v2 or BSD (3-point)
	*/
	mb_internal_encoding('UTF-8');
	
	/**
		* Array of database columns which should be read and sent back to DataTables. Use a space where
		* you want to insert a non-database field (for example a counter or static image)
	*/
	$aColumns = array('tglvalidasi', 'nourut', 'nomora2', 'keperluan', 'terima', 'keluar', 'saldo'); //Kolom Pada Tabel
	
	// Indexed column (used for fast and accurate table cardinality)
	$sIndexColumn = 'nourut';
	
	// DB table to use
	$sTable = 'tb_bku'; // Nama Tabel
	//Koneksi Database
	require_once'../../koneksi.php';
	require_once'../../fungsi.php';
		
	// Input method (use $_GET, $_POST or $_REQUEST)
	$input =& $_POST;

	$gaSql['charset']  = 'utf8';
	
	/**
		* mysql connection
	*/
	if (mysqli_connect_error()) {
		die( 'Error connecting to mysql server (' . mysqli_connect_errno() .') '. mysqli_connect_error() );
	}
	
	if (!$db->set_charset($gaSql['charset'])) {
		die( 'Error loading character set "'.$gaSql['charset'].'": '.$db->error );
	}
	
	
	/**
		* Paging
	*/
	$sLimit = "";
	if ( isset( $input['iDisplayStart'] ) && $input['iDisplayLength'] != '-1' ) {
		$sLimit = " LIMIT ".intval( $input['iDisplayStart'] ).", ".intval( $input['iDisplayLength'] );
	}
	
	
	/**
		* Ordering
	*/
	$aOrderingRules = array();
	if ( isset( $input['iSortCol_0'] ) ) {
		$iSortingCols = intval( $input['iSortingCols'] );
		for ( $i=0 ; $i<$iSortingCols ; $i++ ) {
			if ( $input[ 'bSortable_'.intval($input['iSortCol_'.$i]) ] == 'true' ) {
				$aOrderingRules[] =
                "`".$aColumns[ intval( $input['iSortCol_'.$i] ) ]."` "
                .($input['sSortDir_'.$i]==='desc' ? 'desc' : 'desc');
			}
		}
	}
	
	if (!empty($aOrderingRules)) {
		$sOrder = " ORDER BY".implode(", ", $aOrderingRules);
		} else {
		$sOrder = " ";
	}
	
	
	/**
		* Filtering
		* NOTE this does not match the built-in DataTables filtering which does it
		* word by word on any field. It's possible to do here, but concerned about efficiency
		* on very large tables, and mysql's regex functionality is very limited
	*/
	$iColumnCount = count($aColumns);
	
	if ( isset($input['sSearch']) && $input['sSearch'] != "" ) {
		$aFilteringRules = array();
		for ( $i=0 ; $i<$iColumnCount ; $i++ ) {
			if ( isset($input['bSearchable_'.$i]) && $input['bSearchable_'.$i] == 'true' ) {
				$aFilteringRules[] = "`".$aColumns[$i]."` LIKE '%".$db->real_escape_string( $input['sSearch'] )."%'";
			}
		}
		if (!empty($aFilteringRules)) {
			$aFilteringRules = array('('.implode(" OR ", $aFilteringRules).')');
		}
	}
	
	// Individual column filtering
	for ( $i=0 ; $i<$iColumnCount ; $i++ ) {
		if ( isset($input['bSearchable_'.$i]) && $input['bSearchable_'.$i] == 'true' && $input['sSearch_'.$i] != '' ) {
			$aFilteringRules[] = "`".$aColumns[$i]."` LIKE '%".$db->real_escape_string($input['sSearch_'.$i])."%'";
		}
	}

	if (!empty($aFilteringRules)) {
		$sWhere = " WHERE ".implode(" AND ", $aFilteringRules)." AND tb_bku.tglvalidasi like'".$_POST['table']."%'";
		} else {
		$sWhere = " WHERE tb_bku.tglvalidasi like'".$_POST['table']."%'";
	}
	
	/**
		* SQL queries
		* Get data to display
	*/
	$aQueryColumns = array();
	foreach ($aColumns as $col) {
		if ($col != ' ') {
			$aQueryColumns[] = $col;
		}
	}
	
	$sQuery = "
    SELECT SQL_CALC_FOUND_ROWS `".implode("`, `", $aQueryColumns)."`
    FROM `".$sTable."`".$sWhere.$sOrder.$sLimit;
	
	$rResult = $db->query( $sQuery ) or die($db->error);
	
	// Data set length after filtering
	$sQuery = "SELECT FOUND_ROWS()";
	$rResultFilterTotal = $db->query( $sQuery ) or die($db->error);
	list($iFilteredTotal) = $rResultFilterTotal->fetch_row();
	
	// Total data set length
	//$sQuery = "SELECT COUNT(`".$sIndexColumn."`) FROM `".$sTable."`".$sWhere;
	//$rResultTotal = $db->query( $sQuery ) or die($db->error);
	//list($iTotal) = $rResultTotal->fetch_row();
	
	
	/**
		* Output
	*/
	$output = array(
    "sEcho"                => intval($input['sEcho']),
    "iTotalRecords"        => $iTotal,
    "iTotalDisplayRecords" => $iFilteredTotal,
    "aaData"               => array(),
	);
	// Looping Data
	while ( $aRow = $rResult->fetch_assoc() ) {
		$row = array();

		//$arraya2=$db->query("SELECT *FROM tb_a2 WHERE kodecari='".$aRow['nourut']."'");
		//$array_a2=$arraya2->fetch_assoc();
		$arraybku2=$db->query("SELECT *FROM tb_bku2 WHERE kodegabungana2='".$array_a2['kodegabungana2']."'");
		$array_bku2=$arraybku2->fetch_assoc();

		//if($array_bku2){
			//$btneksekusi= '<a href="#" onClick=""><button type="button" class="btn btn-warning btn-xs">Sudah Eksekusi</button></a> ';
		//}else{
		//$btneksekusi= '<a href="#" onClick="Tampil(\''.$aRow['nourut'].'\')"><button type="button" class="btn btn-info btn-xs"><i class="fa fa-pencil"></i> Eksekusi</button></a> ';
		//}
		//$ab=$aRow['kd_jabatan'];//2015-09-09
			//$btneksekusi='<a href="#" onClick="Tampil(\''.$aRow['nourut'].'\')"><button type="button" class="btn btn-info btn-xs"><i class="fa fa-pencil"></i> Eksekusi</button></a> ';
			
			
			$btn= '<a href="#" onClick="showModals(\''.$aRow['nourut'].'\')"><span data-toggle="tooltip" title="Edit" class="badge bg-light-blue"><i class="fa fa-pencil"></i></span></a> ';
			
		   $btn.= '<a href="#" onClick="deleteUser(\''.$aRow['nourut'].'\')"><span data-toggle="tooltip" title="Hapus" class="badge bg-red"><i class="glyphicon glyphicon-trash"></i></button></a> ';
		for ( $i=0 ; $i<$iColumnCount ; $i++ ) {
			$row[] = $aRow[ $aColumns[$i] ];
		}
		//$aRow['nousul']
		$row = array(tgl_indonesia2($aRow['tglvalidasi']), $aRow['nomora2'], $aRow['keperluan'], '<div style="text-align:right">'.rupiah2($aRow['terima']), '<div style="text-align:right">'.rupiah2($aRow['keluar']), '<div style="text-align:right">'.rupiah2($aRow['saldo']), '<center>'.$btn );
		$output['aaData'][] = $row;
	}
	
	echo json_encode( $output );


?>