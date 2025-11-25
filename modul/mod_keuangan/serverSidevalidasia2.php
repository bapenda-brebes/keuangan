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
	$aColumns = array( 'nourut', 'nomora2', 'tahun', 'keperluan', 'tglvalidasi', 'status', 'kodebagian', 'peruntukan', 'kodegabungana2', 'jenisbelanja', 'tgla2'); //Kolom Pada Tabel
	
	// Indexed column (used for fast and accurate table cardinality)
	$sIndexColumn = 'nourut';
	
	// DB table to use
	$sTable = 'tb_a2'; // Nama Tabel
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
                .($input['sSortDir_'.$i]==='asc' ? 'asc' : 'asc');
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
		$sWhere = " WHERE ".implode(" AND ", $aFilteringRules)." AND tb_a2.tahun='".$_POST['table']."'";
		} else {
		$sWhere = " WHERE tb_a2.tahun='".$_POST['table']."'";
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

		//$ab=$aRow['kd_jabatan'];//2015-09-09
		$queryjml = $db->query("SELECT *FROM tb_a2 WHERE status='Final Eksekusi'");
		$jmlstatus   = $queryjml->num_rows;

		$arraybelanja=$db->query("SELECT *FROM tb_jenisbelanja WHERE nourut='".$aRow['jenisbelanja']."'");
		$array_belanja=$arraybelanja->fetch_assoc();

		$arraybidang=$db->query("SELECT *FROM tb_bagian WHERE kodebagian='".$aRow['kodebagian']."'");
		$array_bidang=$arraybidang->fetch_assoc();
		//$arraybku=$db->query("SELECT *FROM tb_bku WHERE nourut='".$aRow['kodecari']."'");
		//$array_bku=$arraybku->fetch_assoc();
		$arrayperuntukan=$db->query("SELECT *FROM tb_peruntukan WHERE nourut='".$aRow['peruntukan']."'");
		$array_peruntukan=$arrayperuntukan->fetch_assoc();
		$queryusulkgb = $db->query("SELECT *FROM tb_bku_lama WHERE kodegabungana2='".$aRow['kodegabungana2']."'");
		$jmlberkala   = $queryusulkgb->fetch_assoc();
			//if($jmlberkala){
				//$btn= '<a href="#" onClick=""><button type="button" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-hand-left"></i> No Edit</button></a> ';
			//}else{
		$querydpa = $db->query("SELECT *FROM tb_dpa WHERE nourut='".$aRow['kodedpa']."'");
		$cariquerydpa = $querydpa->fetch_assoc();

		if($aRow['jenisbelanja']=="1"){				
			if($aRow['nospm']!=''){
				$btncetak='<a href="#" onClick="Tampil(\''.$aRow['nourut'].'\', \''.$aRow['nospm'].'\', \''.tgl_indonesia2($aRow['tglspm']).'\')"><button type="button" class="btn btn-primary"><i class="fa fa-print"></i> Cetak Persyaratan<br>Pengajuan SPM-LS</button></a> ';
				'<div style="text-align:right; color:#F00">'.'Nomor Spm : ' .$aRow['nopsm'];
			}else{
				$btncetak='';
			}
		}else{
			if($aRow['nospm']!=''){
				$btncetak='<a href="#" onClick="Tampil(\''.$aRow['nourut'].'\', \''.$aRow['nospm'].'\', \''.tgl_indonesia2($aRow['tglspm']).'\')"><button type="button" class="btn btn-primary"><i class="fa fa-print"></i> Cetak Persyaratan<br>Pengajuan SPM-GU</button></a> ';
				'<div style="text-align:right; color:#F00">'.'Nomor Spm : ' .$aRow['nopsm'];
			}else{
				$btncetak='';
			}
		}
		if($aRow['nospm']!=''){
			$nospm='<div style="text-align:right"><i>'.'Nomor SPM : '.$aRow['nospm'];
			$tglspm='<div style="text-align:right"><i>'.'Tanggal SPM : '.tgl_indonesia($aRow['tglspm']);
		}else{
			$nospm='';
			$tglspm='';
		}

		$sumjmlhargaa2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(jmlharga) as sumjmlharga FROM tb_rinciana2 WHERE kodegabungana2='".$aRow['kodegabungana2']."' and tahun='".$aRow['tahun']."'");
			$sumarrayjmlharga=mysqli_fetch_array($sumjmlhargaa2);
				$jmlharga=$sumarrayjmlharga['sumjmlharga'];

		$btn= '<a href="#" onClick="showModals(\''.$aRow['nourut'].'\', \''.$aRow['kodegabungana2'].'\')"><button type="button" class="btn btn-success"><i class="fa fa-pencil"></i> Edit</button></a> ';
			//}
		   $status=$aRow['status'];	
			if($aRow['status']=="Final"){
		   		$btn2= '<button type="button" class="btn btn-info"><i class="fa fa-check"></i> '.$status.'</button></a> ';
		   	}else{
			   	$btn2= '<button type="button" class="btn btn-danger"><i class="glyphicon glyphicon-hand-left"></i> '.$status.'</button></a> ';
		   	}
		for ( $i=0 ; $i<$iColumnCount ; $i++ ) {
			$row[] = $aRow[ $aColumns[$i] ];
		}
		//$aRow['nousul']
		$row = array($aRow['nomora2'].'<br><div style="text-align:right; color:#F00"><b><i>'.$array_peruntukan['peruntukan'], tgl_indonesia2($aRow['tgla2']).'<br><div style="text-align:right; color:#F00"><b><i>'.$array_belanja['keterangan'], $aRow['keperluan'], '<b><center>'.ucwords(strtoupper($array_bidang['bagian'])).'<br><div style="text-align:right">'.rupiah2($jmlharga), '<div style="text-align:right">'.tgl_indonesia2($aRow['tglvalidasi']), '<center>'.$btn2,  '<center>'.$btn );
		$output['aaData'][] = $row;
	}
	
	echo json_encode( $output );


?>
