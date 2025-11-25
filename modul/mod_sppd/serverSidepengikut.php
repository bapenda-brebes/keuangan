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
	$aColumns = array( 'no_agenda', 'nip','nama','tgl_berangkat','tgl_kembali','tahun','nomor','nogabungan'); //Kolom Pada Tabel
	
	// Indexed column (used for fast and accurate table cardinality)
	$sIndexColumn = 'nomor';
	
	// DB table to use
	$sTable = 'tb_pengikut_sppd'; // Nama Tabel
	//Koneksi Database
	require_once'../../koneksi.php';
		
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
                .($input['sSortDir_'.$i]==='asc' ? 'asc' : 'desc');
			}
		}
	}
	
	if (!empty($aOrderingRules)) {
		$sOrder = " ORDER BY ".implode(", ", $aOrderingRules);
		} else {
		$sOrder = "";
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

	$output1 = array(
    //"sEcho"                => intval($input['sEcho']),
    //"iTotalRecords"        => $iTotal,
    //"iTotalDisplayRecords" => $iFilteredTotal,
    "aaData1"               => array(),
	);
	
	// Looping Data
	
	//Cari Kode User
	//$order=mysqli_query($db, "SELECT *FROM tb_pengikut_sppd WHERE tahun='".$_POST['table2']."' and no_agenda='".$_POST['table']."' order by nomor");
	//$orderby=mysqli_fetch_array($order,MYSQLI_ASSOC);
	
	//$aksesskpd=str_replace(" OR )",")",$aksesskpd);
	if (!empty($aFilteringRules)) {
		$sWhere = " WHERE ".implode(" AND ", $aFilteringRules)." AND tb_pengikut_sppd.nogabungan='".$_POST['table']."'";
		} else {
		$sWhere = "WHERE tb_pengikut_sppd.nogabungan='".$_POST['table']."'";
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
	$no=1;
	while ( $aRow = $rResult->fetch_assoc() ) {
		$row = array();

		/*$aa=$aRow['kecamatan'];//2015-09-09
		$ab=$aRow['desa'];//2015-09-09
		$ac=$aRow['tglawal'];//2015-09-09*/
		//$ad=$aRow['tgl_surat'];//2015-09-09
			$tgl=substr($ad,0,4);
			$bln=substr($ad,5,2);
			$thn=substr($ad,8,2);
			$tglawal2 = $thn."-".$bln."-".$tgl;

		$aa=$aRow['tgl_berangkat'];//2015-09-09
			$tgl1=substr($aa,0,4);
			$bln1=substr($aa,5,2);
			$thn1=substr($aa,8,2);
			$tglawal21 = $thn1."-".$bln1."-".$tgl1;

		$ab=$aRow['tgl_kembali'];//2015-09-09
			$tgl11=substr($ab,0,4);
			$bln11=substr($ab,5,2);
			$thn11=substr($ab,8,2);
			$tglawal211 = $thn11."-".$bln11."-".$tgl11;

		$noagenda=$aRow['no_agenda'];//2015-09-09
		$tahun=$aRow['tahun'];//2015-09-09
		//Tablokb
		$lokasi=$db->query("SELECT *FROM tb_sppd WHERE nogabungan='".$aRow['nogabungan']."'");
		$array_lokasi=$lokasi->fetch_assoc();
		$lokasi2=$db->query("SELECT *FROM tb_lokasi WHERE nourut='".$array_lokasi['kd_lokasi']."'");
		$array_lokasi2=$lokasi2->fetch_assoc();

		$nip=substr($aRow['nip'],0,8);
		$nip2=substr($aRow['nip'],9,6);
		$nip3=substr($aRow['nip'],16,1);									
		$nip4=substr($aRow['nip'],18,3);
		$nip5=$nip.$nip2.$nip3.$nip4;

		   $btn= '<a href="?modul=sppd&file=hapus&nip='.$aRow['nip'].'&nogabungan='.$aRow['nogabungan'].'"><button type="button" title="Hapus" class="btn btn-danger btn-xs"><i class="fa fa-trash"></i> Hapus</button></a> ';
		for ( $i=0 ; $i<$iColumnCount ; $i++ ) {
			$row[] = $aRow[ $aColumns[$i] ];
		}
		
		//$aRow['nousul']
		$row = array('<font style="font-size:12px">'.'<center>'.$no, '<font style="font-size:12px">'.$aRow['nama'].'<br/>'.'<font style="font-size:12px">'.$aRow['nip'], '<font style="font-size:12px">'.$tglawal21.'<br/>'.$tglawal211, '<font style="font-size:12px">'.$array_lokasi2['lokasi'], '<font style="font-size:12px">'.$array_lokasi['nama'], '<center>'.$btn);
		$output['aaData'][] = $row;
	$no++; }
//}
	echo json_encode( $output );


?>
