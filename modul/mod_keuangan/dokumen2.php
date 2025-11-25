            <div class="nav-tabs-custom">
                  <ul class="nav nav-tabs">

                    	<li class="<?=($_GET['keuangan']=="a2")?"active":""?>"><a href="<?="?modul=keuangan&file=dokumen2&keuangan=a2"?>" title="Jenis Belanja"><b><div style="color:#F00"><button type="button" class="btn btn-danger"><i class="fa fa-envelope"></i> JENIS BELANJA</button></div></b></a></li>    
	                    <li class="<?=($_GET['keuangan']=="jenisa2")?"active":""?>"><a href="#" title="Uraian Sub Kegiatan"><b><div style="color:#00F"><button type="button" class="btn btn-primary"><i class="fa fa-bank"></i> INPUT A2</button></div></b></a></li>
    	                <li class="<?=($_GET['keuangan']=="rinciana2")?"active":""?>"><a href="#" title="Uraian Belanja"><b><div style="color:#000"><button type="button" class="btn btn-warning"><i class="fa fa-cubes"></i> RINCIAN A2</button></div></b></a></li>
        	            <li class="<?=($_GET['keuangan']=="lampiransppd")?"active":""?>"><a href="#" title="Lampiran A2 SPPD Atau Honorarium"><b><div style="color:#6C0"><button type="button" class="btn btn-info"><i class="fa fa-car"></i> LAMPIRAN A2 SPPD ATAU HONORARIUM</button></div></b></a></li>
        	            <li class="<?=($_GET['keuangan']=="lampiransts")?"active":""?>"><a href="#" title="STS"><b><div style="color:#00F"><button type="button" class="btn btn-success"><i class="fa fa-cc-mastercard"></i> S T S</button></div></b></a></li>
                  </ul>  
                  <div class="tab-content">
                      <?PHP if($_GET['keuangan']=="a2"){ ?>
                          <?php include'a2.php';?>
                      <?PHP }elseif($_GET['keuangan']=="jenisa2"){ ?>
                          <?php include'jenisa2.php';?>
                      <?PHP }elseif($_GET['keuangan']=="rinciana2"){ ?>
                          <?php include'rinciana2.php';?>
                      <?PHP }elseif($_GET['keuangan']=="lampiransppd"){ ?>
                          <?php include'lampiransppd.php';?>
                      <?PHP }elseif($_GET['keuangan']=="lampiransts"){ ?>
                          <?php include'lampiransts.php';?>
                      <?php } ?>          	  
                </div>                    
            </div>
