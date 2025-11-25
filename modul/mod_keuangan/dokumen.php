        <div class="nav-tabs-custom">
              <ul class="nav nav-tabs">
                <li class="<?=($_GET['keuangan']=="kegiatan")?"active":""?>"><a href="<?="?modul=keuangan&file=dokumen&keuangan=kegiatan"?>" title="Uraian Kegiatan">Uraian Kegiatan</a></li>
                <li class="<?=($_GET['keuangan']=="subkegiatan")?"active":""?>"><a href="#" title="Uraian Sub Kegiatan">Uraian Sub Kegiatan</a></li>
                <li class="<?=($_GET['keuangan']=="belanja")?"active":""?>"><a href="#" title="Uraian Belanja">Uraian Belanja</a></li>
              </ul>  
              <div class="tab-content">
                  <?PHP if($_GET['keuangan']=="kegiatan"){ ?>
                      <?php include'kegiatan.php';?>
                  <?PHP }elseif($_GET['keuangan']=="subkegiatan"){ ?>
                      <?php include'subkegiatan.php';?>
                  <?PHP }elseif($_GET['keuangan']=="belanja"){ ?>
                      <?php include'belanja.php';?>
                  <?php } ?>          	  
            </div>                    
        </div>
