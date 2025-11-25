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
	$aColumns = array( 'nourut', 'kdkegiatan', 'kdsubkegiatan', 'kdbelanja', 'jmlharga','kodegabungana2'); //Kolom Pada Tabel
	
	// Indexed column (used for fast and accurate table cardinality)
	$sIndexColumn = 'nourut';
	
	// DB table to use
	$sTable = 'tb_rinciana2'; // Nama Tabel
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
		$sWhere = " WHERE ".implode(" AND ", $aFilteringRules)." AND tb_rinciana2.kodegabungana2='".$_POST['table']."'";
		} else {
		$sWhere = "WHERE tb_rinciana2.kodegabungana2='".$_POST['table']."'";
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
		//Tablokb
		$kdkegiatan=$aRow['kdkegiatan'];
		$querykegiatan=$db->query("SELECT *FROM tb_kegiatan WHERE kdkegiatan='".$kdkegiatan."'");
		$array_kegiatan=$querykegiatan->fetch_assoc();

		$kdsubkegiatan=$aRow['kdsubkegiatan'];
		$querysubkegiatan=$db->query("SELECT *FROM tb_subkegiatan WHERE kdsubkegiatan='".$kdsubkegiatan."'");
		$array_subkegiatan=$querysubkegiatan->fetch_assoc();

		$kdbelanja=$aRow['kdbelanja'];
		$querybelanja=$db->query("SELECT *FROM tb_belanja WHERE kdbelanja='".$kdbelanja."'");
		$array_belanja=$querybelanja->fetch_assoc();
		
			//$pindah='<a href="?modul=keuangan&file=dokumen2&keuangan=rinciana2&kodegabungana2='.$aRow['kodegabungana2'].'" title="'.$aRow['keperluan'].'">'.$aRow['keperluan'].'</a>';
			$pindah='<a href="?modul=keuangan&file=dokumen2&keuangan=lampiransppd&kodegabungana2='.$aRow['kodegabungana2'].'" title="Lampiran A2 SPPD Atau Honorarium">'.$array_kegiatan['kegiatan'].'</a>';

		$kodegabungana2=$aRow['kodegabungana2'];
		$querykd=$db->query("SELECT *FROM tb_a2 WHERE kodegabungana2='".$kodegabungana2."'");
		$array_kd=$querykd->fetch_assoc();

		if($array_kd['status']=="Final"){
			$btn.= '<a href="#" onClick="#"><i class="fa fa-key" style="color:#F00"></i></a> ';
		}else{
			$btn= '<a href="#" onClick="showModals(\''.$aRow['nourut'].'\')"><button type="button" class="btn btn-success btn-xs"><i class="fa fa-pencil"></i> Edit</button></a> ';
			$btn.= '<a href="#" onClick="deleteUser(\''.$aRow['nourut'].'\')"><button type="button" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-trash"></i> Hapus</button></a> ';
		}

		$carists=$aRow['kodegabungana2'];
		$querysts=$db->query("SELECT *FROM tb_sts WHERE kodegabungana2='".$kodegabungana2."'");
		$array_sts=$querysts->fetch_assoc();
			$uang=rupiah($array_sts['uang']);
			$selisih=$aRow['jmlharga']-$array_sts['uang'];
		if($array_sts){
			$btnsts= '<a href="?modul=keuangan&file=dokumen2&keuangan=lampiransts&kodegabungana2='.$aRow['kodegabungana2'].'" title="Lampiran STS">'.'<button type="button" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-usd"></i> Ada STS Senilai : '.$uang.'</button>'.'</a>';
			$hasilselisih='<div style="color:#F00"><i><b><u>'.'Setelah Dikurangi STS : '.rupiah($selisih);
		}else{
			$btnsts= '<a href="?modul=keuangan&file=dokumen2&keuangan=lampiransts&kodegabungana2='.$aRow['kodegabungana2'].'" title="Lampiran STS">'.'<button type="button" class="btn btn-primary btn-xs"><i class="glyphicon glyphicon-move"></i> Klik Jika Ada STS</button>'.'</a>';
			$hasilselisih='';
		}
		for ( $i=0 ; $i<$iColumnCount ; $i++ ) {
			$row[] = $aRow[ $aColumns[$i] ];
		}
		
		//$aRow['nousul']
		$row = array('<font style="font-size:12px">'.$aRow['kdkegiatan'], '<font style="font-size:12px">'.$aRow['kdsubkegiatan'], '<font style="font-size:12px">'.$aRow['kdbelanja'], '<font style="font-size:12px">'.$pindah.'<br>'.'<div style="color:#F00">'.$array_subkegiatan['subkegiatan'].'<br>'.'<div style="color:#000">'.$array_belanja['belanja'].'<br>'.$btnsts, '<font style="font-size:12px"><div style="text-align:right">'.rupiah2($aRow['jmlharga']).'<br>'.$hasilselisih, '<center>'.$btn);
		$output['aaData'][] = $row;
	$no++; }
//}
	echo json_encode( $output );


?>
