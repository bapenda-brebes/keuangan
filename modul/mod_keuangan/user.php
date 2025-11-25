<?php
//print_r($_GET);
//print_r($_SESSION);
//print_r($_FILES);
//if(!$_SESSION['kode_user']){
	//$kode_user=$_GET['kode_user'];
//}else{
	//$kode_user=$_SESSION['kode_user'];
//}
//$hasil_alamat=mysql_fetch_array(mysql_query("select * FROM tb_alamat where kode_user='".$_SESSION['kode_user']."'"));
?>
        <div class="modal fade" id="baru" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        <h4 class="modal-title" id="myModalLabel2">Input User Baru</h4>
                    </div>

						<!-- Form inside modal -->
						<form  class="form-horizontal" name="postform" id="modal" method="post" action="?modul=keuangan&file=daftar">
                             <div class="panel-body">
								<div class="form-group">
                                      <label for="inputPassword3" class="col-sm-2 control-label">Bidang</label>
                                      <div class="col-sm-10">
                                          <select class="form-control" name="kodebagian">
                                          <option value="">-- Pilih Bidang --</option>
                                            <?php
                                                $bagian=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_bagian order by kodebagian");
                                                while($array_bagian=mysqli_fetch_array($bagian)){
                                                  echo "<option value=\"$array_bagian[kodebagian]\">$array_bagian[bagian]</option>\n";
                                                }
                                            ?>
                                          </select>  
										</div>
								</div>
								<div class="form-group">
                                      <label for="inputPassword3" class="col-sm-2 control-label">Username</label>
                                      <div class="col-sm-10">
                                          <input type="text" class="form-control" id="username" placeholder="Username" name="username" autocomplete="off">
									  </div>
								</div>
								<div class="form-group">
                                      <label for="inputPassword3" class="col-sm-2 control-label">Password</label>
                                      <div class="col-sm-10">
                                          <input type="text" class="form-control" id="passwd" placeholder="Password" name="passwd" autocomplete="off">
									  </div>
								</div>
								<div class="form-group">
                                      <label for="inputPassword3" class="col-sm-2 control-label">Level</label>
                                      <div class="col-sm-10">
                                              <select class="form-control" name="level" id="level">
                                                <option value="">-- Pilih Level --</option>
                                                <option value="admin">Admin</option>
                                                <option value="user">User</option>
                                             </select>
										</div>
								</div>
							<div class="modal-footer">
                                <button type="submit" class="btn btn-success"><span class="glyphicon glyphicon-floppy-disk"></span> Simpan</button>
							</div>
						</div>
						</form>
					</div>
				</div>
			</div>
			<!-- /form modal -->



                    <div class="box box-solid box-primary">
                      <div class="box-header">
                        <h3 class="box-title"><i class="glyphicon glyphicon-user"></i> Daftar User</h3>
                        <div class="box-tools pull-right">
                            <button class="btn btn-primary" type="button"  title="Tambah Usul KGB" data-toggle="modal" data-target="#baru"><i class="fa fa-plus"></i> User</button>
                        </div>			            
                      </div><!-- /.box-header -->
                      <div class="box-body">
	   					   <table id="example2" class="table table-striped table-bordered" cellspacing="0" width="100%">
                             <thead>
                              <tr style="font-size:14px">
                                 <?php
                                    $hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM userbkd order by kode_user");
                                ?>
                                <th><center>No</center></th>
                                <th><center>Username</center></th>
                                <th><center>Level</center></th>
                                <th><center>Pendaftaran Hak Akses</center></th>
                                <th><center>Hasil Hak Akses</center></th>
                               </tr> 
                              </thead>
                            <?php
                            $nomor=1;
							//$jumlah_row=mysql_num_rows($hasil);
                            while($baris_data=mysqli_fetch_array($hasil)){
                            ?>
                            <tr style="font-size:14px">
                                <td align="center"><?php echo $nomor;?></td>
                                <td data-toggle="modal" data-target="#<?PHP echo $baris_data['kode_user']; ?>"><?php echo $baris_data['username'];?></td>
                                <td><?php echo $baris_data['level'];?></td>
		                        <td class="text-center"><a href="?modul=keuangan&file=hak_akses&kode_user=<?php echo $baris_data['kode_user'];?>"><button type="button" class="btn-success"><i class="fa fa-user"></i> Pendaftaran Hak Akses</button></a></td>
                                <td class="text-center"><a href="?modul=keuangan&file=lihathak_akses&kode_user=<?php echo $baris_data['kode_user'];?>"><button type="button" class="btn-danger"><i class="fa fa-user"></i> Lihat Hak Akses</button></a>
		                        </td>
							</tr>
                            <div class="modal fade" id="<?PHP echo $baris_data['kode_user']; ?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
                              <div class="modal-dialog modal-md">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"> &times;</span></button>
                                    EDIT PASSWORD USERNAME : <?PHP echo $baris_data['username']; ?>
                                   </div> 
                                  <div class="modal-body">
                                        <form  class="form-horizontal" name="postform" id="modal" method="post" action="?modul=sppd&file=update-password">
                                            <input type="hidden" value="<?PHP echo $baris_data['kode_user']; ?>" name="kode_user">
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
							<?php $nomor++; 
                            } 
                            ?>
                            </table>
                        </div>
                      </div>
                                    
