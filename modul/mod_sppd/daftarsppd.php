<!DOCTYPE html>
<html>
<head>
</head>
<body class="skin-blue sidebar-mini">
<?php
//$kode=$_POST['kode'];
$tahun=$_POST['tahun'];
?>
<!-- Modal Tambah -->
<div class="modal fade" id="tambah2" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title" id="myModalLabel2">Cetak Nominatif</h4>
            </div>
            <!-- Form inside modal -->
            <form  class="form-horizontal" name="f1" method="post" action="nominatifijinbelajar.php" target="_blank">
            <input type="hidden" name="kdusul" value="<?php echo $_GET['kdusul'];?>" />
                <div class="modal-body with-padding">
                    <div class="form-group">
                        <div class="col-sm-12">
                            <label>Tanggal SK</label>
                            <input type="text" name="tglsk" class="form-control" id="reservation2" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask value="<?php echo tgl_indonesia2($eps_ijinbelajar['tglsk']);?>"/>
                        </div>
                    </div>  
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success"><i class="fa fa-print"></i> Cetak</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="tambah" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title" id="myModalLabel2">Cetak Petikan</h4>
            </div>
            <!-- Form inside modal -->
            <form  class="form-horizontal" name="f1" method="post" action="petikanijinbelajardraft.php" target="_blank">
            <input type="hidden" name="kdusul" value="<?php echo $_GET['kdusul'];?>" />
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success"><i class="fa fa-print"></i> Cetak</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- /form modal -->
<?PHP
if(isset($_POST['tahun'])){
	$tahun_surat_masuk=$_POST['tahun'];
}elseif(isset($_GET['tahun'])){
	$tahun_surat_masuk=$_GET['tahun'];
}
?>
              <div class="box box-solid box-primary">
                <div class="box-header">
                  <h3 class="box-title"><i class="fa fa-envelope-o"></i> Data SPPD Tahun <?php echo $tahun_surat_masuk;?></h3>
                    <div class="box-tools pull-right">
                        <a href="?modul=arsip&file=tahun2"><button type="button" title="Back" class="btn btn-primary"><i class="fa fa-mail-reply"></i></button></a>
                    </div>    
                </div><!-- /.box-header -->
                <div class="box-body">
					<table id="example2" class="table table-striped table-bordered" cellspacing="0" width="100%">
                         <thead>
                          <tr style="font-size:12px">
                            <th><center>No Agenda</center></th>
                            <th><center>Nama</center></th>
                            <th><center>NIP</center></th>
                            <th><center>Jabatan</center></th>
                            <th><center>Tujuan</center></th>
                            <th><center>Tgl Surat</center></th>
                            <th><center>Kendaraan</center></th>
                            <th><center>Tgl Berangkat</center></th>
                            <th><center>Tgl Kembali</center></th>
                            <th><center>Maksud</center></th>
                            <th><center>Edit</center></th>
                            <th><center>Cetak</center></th>
                           </tr> 
                          </thead>
								<?php
                                //$no=$no+1;
                                $hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_sppd where tahun='$tahun_surat_masuk' order by no_agenda");
                                while($baris_data=mysqli_fetch_array($hasil)){
                                    $tujuan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_lokasi where kd_lokasi='".$baris_data['kd_lokasi']."'"));
									$nip=substr($baris_data['nip9'],0,8);
									$nip2=substr($baris_data['nip9'],9,6);
									$nip3=substr($baris_data['nip9'],16,1);									
									$nip4=substr($baris_data['nip9'],18,3);
									$nip5=$nip.$nip2.$nip3.$nip4;
                                    //$cek_jenis=mysql_fetch_array(mysql_query("select * FROM tb_jenis where kode='".$baris_data['kode']."'"));
                                    //$cek_skpd=mysql_fetch_array(mysql_query("select * FROM tb_skpd where kodeskpd='".$baris_data['kodeskpd']."'"));
                                    ?>        
                                    <tr style="font-size:12px">
                                        <td align="center"><?php echo $baris_data['no_agenda'];?></td>
                                        <td><?php echo $baris_data['nama'];?></td><!--19700325 200801 1 008-->
                                        <td><?php echo $nip5;?></td>
                                        <td><?php echo $baris_data['jabatan'];?></td>
                                        <td><?php echo $tujuan['lokasi'];?></td>
                                        <td><?php echo tgl_indonesia2($baris_data['tgl_surat']);?></td>
                                        <td><?php echo $baris_data['kendaraan'];?></td>
                                        <td><?php echo tgl_indonesia2($baris_data['tgl_berangkat']);?></td>
                                        <td><?php echo tgl_indonesia2($baris_data['tgl_kembali']);?></td>
                                        <td><?php echo $baris_data['perihal'];?></td>
                                        <td><center><a href="?modul=arsip&file=editsuratmasuk&id=<?php echo $baris_data['no_agenda'];?>&tahun=<?php echo $baris_data['tahun'];?>"><button class="btn btn-xs btn-success" type="button"  title="Edit"><i class="fa fa-pencil"></i></button></a></center></td>  
                                        <td><center><button class="btn btn-xs btn-primary" type="button"  title="Cetak Disposisi" data-toggle="modal" data-target="#<?php echo $baris_data['id'];?>A"><i class="glyphicon glyphicon-print"></i></button>
                                        <button class="btn btn-xs btn-danger" type="button"  title="Cetak Kartu Kendali Masuk" data-toggle="modal" data-target="#<?php echo $baris_data['id'];?>"><i class="glyphicon glyphicon-print"></i></button></center></td>
                                    <div class="modal fade" id="<?php echo $baris_data['id'];?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                                                    </button>
                                                    <?php
				                                    $ceksemua=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_surat where id='".$baris_data['id']."'"));
				                                    $ceksemua2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_jenis where kode='".$ceksemua['kode']."'"));
													?>
                                                    Anda Yakin Mau Cetak <font color="#FF0000">Kartu Kendali Surat Masuk ?</font><br /><br />
                                                    Dengan Nomor Agenda : <?php echo $ceksemua['no_agenda'];?><br />
                                                    Jenis Surat : <?php echo $ceksemua2['jenis'];?><br />
                                                    Tahun : <?php echo $ceksemua['tahun'];?>                                                    
                                                </div>
                                                <form  class="form-horizontal" name="f1" method="post" action="cetakkartukendali.php" target="_blank">
                                                <input type="hidden" name="id" value="<?php echo $baris_data['id'];?>"/>
                                                <div class="modal-footer">
                                                      <button type="submit" class="btn btn-success">OK</button>
                                                      <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
                                                </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>                              
                                    <div class="modal fade" id="<?php echo $baris_data['id'];?>A" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                                                    </button>
                                                    <?php
				                                    $ceksemua=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_surat where id='".$baris_data['id']."'"));
				                                    $ceksemua2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_jenis where kode='".$ceksemua['kode']."'"));
													?>
                                                    Anda Yakin Mau Cetak Surat Masuk <font color="#0000FF">Lembar Disposisi ?</font><br /><br />
                                                    Dengan Nomor Agenda : <?php echo $ceksemua['no_agenda'];?><br />
                                                    Jenis Surat : <?php echo $ceksemua2['jenis'];?><br />
                                                    Tahun : <?php echo $ceksemua['tahun'];?>                                                    
                                                </div>
                                                <form  class="form-horizontal" name="f1" method="post" action="cetakdisposisi2.php" target="_blank">
                                                <input type="hidden" name="id" value="<?php echo $baris_data['id'];?>"/>
                                                <div class="modal-footer">
                                                      <button type="submit" class="btn btn-success">OK</button>
                                                      <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
                                                </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>                              
                                    </tr>
                                    <?php
                                    } 
                                    ?>
                	</table>
				</div>
			</div>                
        <div class="modal fade" id="simpannm" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        Anda Yakin Mau Simpan Nomor Ijin Belajar ?
                    </div>
                    <div class="modal-footer">
                          <button type="submit" class="btn btn-success">OK</button>
                          <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
                    </div>
                </div>
            </div>
        </div>                              
        <!--modal hapus-->
        <div class="modal fade" id="<?php echo $baris_data['kdusul'];?><?php echo $baris_data['b_02'];?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        Hapus Data
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="./?modul=sib&file=hapusijinbelajar">
                    <input type="hidden" value="<?php echo $baris_data['b_02'];?>" name="nip">
                    <input type="hidden" value="<?php echo $_GET['kdusul'];?>" name="kdusul">
                    <div class="panel-body">
                        <div class="form-group">
                            <div class="col-sm-4">
                                Anda Yakin Hapus NIP  
                            </div>                                  
                            <div class="col-sm-8">
                            	<?php echo $baris_data['b_02'];?>
							</div>
                        </div>
                        <div class="form-group">
                            <div class="col-sm-4">
                                Atas Nama PNS 
                            </div>    
                            <div class="col-sm-8">
								<?php echo $baris_data['b_03'];?>
                            </div>                                  
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Yes</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    </div>
					</form>
				</div>
			</div>
		</div> 
</body>
</html>
