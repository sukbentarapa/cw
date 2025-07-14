<div id="footer">
	<div class="container">
		<div class="row">
			<div class="span12" style="background-color:#FFFFFF;padding-top:31px;">
				
					<?php $attributes = array('id' => '', 'class' => 'form-horizontal offset2 span6');
					echo form_open('main/login_user' , $attributes); 
						echo $message;
						echo validation_errors('<div class="alert alert-error">', '</div>'); ?>
						<!--div class="control-group">
							<label class="control-label">No Lesen :</label> 
							<div class="controls">
								<input type="text" name="no_lesen" id="no_lesen" placeholder="No Lesen" /> 
							</div>
						</div--> <!--selenggara-->
						<!--div class="control-group">
							<label class="control-label">Katalaluan :</label> 
							<div class="controls">
								<input type="password" autocomplete="off" name="katalaluan" id="katalaluan" placeholder="Katalaluan" /> 
							</div>
						</div--> <!--selenggara-->
						<!--div class="control-group">
							<div class="controls">
							<table>
								<tr>
									<td>
										<input type="submit" class="btn btn-success" value="Masuk" />  
									</td>
								</tr>
								<tr>
									<td>
										
										<a href="<?php echo base_url(); ?>index.php/main/katalaluan_user">Terlupa Katalaluan</a> 
									</td>
								</tr>
							</table>
							</div>
						</div--> <!--selenggara-->
						<!------------ SEMENTARA ------------------------------------------------------->
						<div class="control-group">
							<div class="controls">
							<table>
								<tr>
									<td>
										<div style="font-size:20px; font-weight:bold;">
											HARAP MAAF. SEDANG DISELENGGARA..<br><br>  <!--selenggara-->
										</div>
										
									</td>
								</tr>
								
							</table>
							</div>
						</div>
						
						<!------------ SEMENTARA ------------------------------------------------------->
					</form>

			</div>
		</div>	
	</div>
</div>

<div class="modal" id="myModal">
    <div class="modal-dialog">
      <div class="modal-content">
      
        <!-- Modal Header -->
        <div class="modal-header">
          <h1 class="modal-title">
			<div class="text-center">
                        <img src="<?php echo base_url() ?>assets/img/melaka.png" style="width:70px; height: auto; margin-bottom: 10px">
                        
                    </div>
                    </h1>
         <!-- <button type="button" class="close" data-dismiss="modal">×</button>!-->
        </div>
        
        <!-- Modal body -->
        <div class="modal-body">
		<!--div style="font-size:20px; font-weight:bold;">
			Pengumuman : Perubahan Kadar Caj Warisan<br><br>
        </div-->
		
		<!--div style="font-size:20px; font-weight:bold;">
			PENGUMUMAN : PENANGGUHAN PELAKSANAAN KADAR BAHARU CAJ WARISAN DI BAWAH UNDANG-UNDANG KECIL HOTEL (UUK) (PINDAAN) 2024<br><br>
        </div-->
                    
                    <!--div align="justify" style="margin-bottom:40px; font-size:16px;">
                    Pengumuman : Perubahan Kadar Caj Warisan dari RM 2.00 sebilik semalam kepada
					RM 3.00 - RM 5.00 sebilik semalam berdasarkan kepada pengelasan hotel dijangka akan
					dikuatkuasakan dalam masa tedekat. Mohon pihak PBT dan Hotel cakna dengan
					pengumuman pewartaan yang akan dibuat pada bila-bila masa. Pihak PBT adalah
					dipohon untuk mengemaskini kategori hotel / premis-premis berdaftar di dalam
					Sistem Caj Warisan sebaik sahaja kadar baru dikuatkuasakan. Pihak Hotel adalah dipohon untuk
					mengunci masuk kutipan berdasarkan kepada kategori pengelasan.
                    <br>                    
                    <br>
				
                    <p>
                    Sekian, Terima Kasih
                    <br>
                    Pentadbir Sistem Caj Warisan
                    </p>
					</div-->   
					
					<!--div align="justify" style="margin-bottom:40px; font-size:16px;">
                    Pengumuman : Pelaksanaan kadar baru  Caj Warisan dari RM2.00 sebilik semalam kepada
					RM3.00 hingga RM5.00 sebilik semalam berdasarkan kepada pengelasan hotel akan mula
					dikuatkuasakan  pada 1 Julai 2024. Semua hasil kutipan hendaklah dikunci masuk
					ke dalam sistem berdasarkan kepada kategori pengelasan. Pihak PBT juga dipohon untuk 
					memastikan senarai  hotel-hotel berdaftar telah dikemaskini di dalam sistem Caj Warisan 
					berdasarkan kategori / pengelasan. Dipohon agar semua hotel dan Pihak Berkuasa Tempatan
					cakna dengan tindakan-tindakan yang perlu dilakukan dan memastikan pelaksanaannya bermula
					1 Julai 2024 berjalan lancar.
                    <br>                    
                    <br>
				
                    <p>
                    Sekian, Terima Kasih
                    <br>
                    Pentadbir Sistem Caj Warisan
                    </p>
					</div--> 
					
					<!--div align="justify" style="margin-bottom:40px; font-size:16px;">
                    Adalah dimaklumkan bahawa pelaksanaan kadar baharu Caj Warisan dari RM2.00 sebilik semalam kepada RM3.00 hingga RM5.00 sebilik semalam berdasarkan kepada pengelasan premis pelancongan yang sebelum ini dijadualkan pada 1 Julai 2024 adalah <b>DITANGGUHKAN</b> kepada satu tarikh yang akan dimaklumkan kelak.<br><br>

					Sehubungan dengan itu, <b>kutipan Caj Warisan masih diteruskan mengikut kadar sediada</b> sehingga tarikh pelaksanaan kadar baharu Caj Warisan dikuatkuasakan.
                    <br>                    
                    <br>
				
                    <p>
                    Sekian, Terima Kasih
                    <br>
                    Pentadbir Sistem Caj Warisan
                    </p>
					</div--> 
					
					<!---- 03112024 tambah baharu ---->
					<div style="font-size:20px; font-weight:bold;">
						PENGUMUMAN : PENUTUPAN SEMENTARA SISTEM CAJ WARISAN BAGI KERJA-KERJA PENYELARASAN KADAR CAJ BAHARU<br><br>
					</div>
					
					<div align="justify" style="margin-bottom:40px; font-size:16px;">
					Sistem Caj Warisan akan ditutup sementara bagi memberi laluan kepada kerja-kerja penyelarasan kadar caj baharu bermula pada 31 Disember 2024 pukul 12.01 tgh malam dan akan di buka semula pada 2 Januari 2025.<br><br>
					
                    Kadar baharu Caj Warisan Negeri Melaka dari RM3.00 hingga RM5.00 sebilik semalam berdasarkan kepada pengelasan premis pelancongan akan mula dikuatkuasakan di semua pentadbiran Pihak Berkuasa Tempatan bermula 1 Januari 2025.

                    <br>                   
                    <br>
				
                    <p>
                    Sekian, Terima Kasih
                    <br>
                    Pentadbir Sistem Caj Warisan
                    </p>
					</div> 
		</div>
        
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">TUTUP</button>
        </div>
        
      </div>
    </div>
  </div>

  <script>
    
	$(window).load(function()
	{
		//$('#myModal').modal('show');
		$('#myModal').modal({backdrop: 'static', keyboard: false});  
	});

</script>
