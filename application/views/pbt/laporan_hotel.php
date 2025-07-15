
<div class="span12">	
	<?php $attributes = array('name' => 'form1','id' => '', 'class' => 'form-inline');
	echo form_open('pbt/laporan_hotel' , $attributes);
	if(isset($form1_errors)) echo $form1_errors; ?>

		<label style="margin-left:28px;">Tahun</label>
				

		<select class="input span2" name="tahun" id="tahun" onchange="submit();">
			<option value="">Pilih Tahun</option>
			<?php
			foreach($tahuns as $tahun1):
				?>
				
				<option value="<?php echo $tahun1->tahun; ?>" <?php if(isset($tahun) AND $tahun == $tahun1->tahun){ echo "selected"; } ?>><?php echo $tahun1->tahun; ?></option>

				<?php
			endforeach;
			?>
		</select>




		<label style="margin-left:50px;">Senarai Hotel</label>
		<!-- <select class="input span4" name="hotel" id="hotel">
			<option value="">Pilih Hotel</option>
			<?php
			foreach($hotels as $hotel):
				?>
				<option value="<?php echo $hotel->id; ?>" <?php if(isset($id_hotel) and $id_hotel==$hotel->id){ echo "selected"; }  ?>><?php echo $hotel->nama_hotel; ?></option>
				<?php
			endforeach;
			?>
		</select> -->
		<select class="input span4 select2" name="hotel" id="hotel">
			<option value="">Pilih Hotel</option>
			<?php foreach($hotels as $hotel): ?>
				<option value="<?php echo $hotel->id; ?>" <?php if(isset($id_hotel) && $id_hotel == $hotel->id) echo "selected"; ?>>
					<?php echo $hotel->nama_hotel; ?>
				</option>
			<?php endforeach; ?>
		</select>

		
		<input type="submit" name="btn_carian" class="btn btn-success" value="Cari" />
	</form>
</div>
<div class="span12" style="margin-left:0;">
	<?php
	if(isset($items)){
		$count = count($items);
		if($count > 0){
		?>
		<center>
			<h3>Laporan Hotel <?php echo $detail_hotel->nama_hotel; ?> <?php echo $tahun; ?></h3>
			<!--<h4>bagi tahun <?php echo $tahun; ?></h4>!-->
			<br>
			<h3>Status Hotel: <?php echo $detail_hotel->nama_status; ?></h3>
			
		</center>
		<table class="table table-bordered table-striped" style="font-size:13px;">
			<thead>
				<tr>
					<th rowspan=2>Bulan</th>
					<th rowspan=2>Tahun</th>
					<th rowspan=2 width="90px;">Tarikh Akhir Bayaran</th>
					<th rowspan=2 width="140px;">No. Bil</th>
					<th rowspan=2>Jumlah Perlu Bayaran</th>
					<th rowspan=2>Jumlah Bayaran Dibuat</th>
					<th colspan=2 width="120px;">Baki Perlu Dibayar</th>
					<th rowspan=2 width="90px;">Tarikh Bayaran</th>
					<th rowspan=2 width="30px;">No. Resit PBT</th>
					<th rowspan=2 width="100px;">Status Resit</th>
					<th rowspan=2 width="100px;">Dikemaskini Oleh</th>
					<th rowspan=2 width="100px;">Catatan</th>
					<th rowspan=2 width="150px;">Kemaskini</th>
				</tr>
				<tr>
					<th>Semasa</th>
					<th>Tunggakan</th>
				</tr>
			</thead>
			<tbody>
			<?php
			for($i = 1; $i <= 12; $i++){
				$bulan = '';
				switch ($i) {
					case 1:
						$bulan = "Januari";
						break;
					case 2:
						$bulan = "Februari";
						break;
					case 3:
						$bulan = "Mac";
						break;
					case 4:
						$bulan = "April";
						break;
					case 5:
						$bulan = "Mei";
						break;
					case 6:
						$bulan = "Jun";
						break;
					case 7:
						$bulan = "Julai";
						break;
					case 8:
						$bulan = "Ogos";
						break;
					case 9:
						$bulan = "September";
						break;
					case 10:
						$bulan = "Oktober";
						break;
					case 11:
						$bulan = "November";
						break;
					case 12:
						$bulan = "Disember";
						break;
				}
				
				?>
				<tr>
					<td><?php echo $bulan; ?></td>
					<td><?php echo $tahun; ?></td>
					<td>
					<?php
					$takwin_tarikh = '';
					foreach($items as $item):
						if(($item->bulan == $i)&&($item->takwin_hotel == null)){
							///////ech date pada format ddmmyyyy/////
							//echo date('d-m-Y',strtotime($item->takwin_hotel));
							$msg = "Tiada";
							echo $msg.'<br>';
							///////////////////////////////////////
							$takwin_tarikh = $item->takwin_hotel;
						}
						if(($item->bulan == $i)&&($item->takwin_hotel <> null)){
							///////ech date pada format ddmmyyyy/////
							echo date('d-m-Y',strtotime($item->takwin_hotel)).'<br>';
							///////////////////////////////////////
							$takwin_tarikh = $item->takwin_hotel;
						}

					endforeach;
					?>
					</td>
					<td>
					<?php
					foreach($items as $item):
						if($item->bulan == $i){
							echo $item->resit.'<br>';
						}
					endforeach;
					?>
					</td>
					<td>
					<?php
					$jumlah_terimaan = 0;
					foreach($items as $item):
						if($item->bulan == $i){
							$jumlah_terimaan = $jumlah_terimaan + $item->jum_perlu_bayar;							
							$jum_perlu_bayar = $item->jumlah.'<br>';
							//$jumlah_k += $item->bayaran.'<br>';
							echo number_format($item->jum_perlu_bayar,2).'<br>';
							//echo $jumlah_terimaan-$item->bayaran;
							//echo ($item->jumlah).'<br>';
							//echo ($jumlah_terimaan).'<br>';
							//////////break ni digunakan untuk papar 1 row sahaja and row yang lain akan dibreak/////////
							//break;
							////////////////////////////////////////////////////////////////////////////////////////////
						}
					endforeach;
					?>
					</td>
					<td>
					<?php
		
					$jumlah_bayaran = 0;
					foreach($items as $item):
						if($item->bulan == $i){
							$jumlah_bayaran = $jumlah_bayaran + $item->bayaran;
							
							echo number_format($item->bayaran,2).'<br>';
						}
					endforeach;
					?>
					</td>
					<td>
					<?php
					foreach($items as $item):

					if(($item->status_resit == '2') && ($item->bulan == $i)){
					$zero = '0';
					echo number_format($zero,2).'<br>';
					}
					$semasa = 0;
					//$dt_now = $item->tarikh_bayaran;
					$dt_now = date("Y-m-d");
					if((($jumlah_terimaan - $jumlah_bayaran) > 0) && ($item->status_resit <> '2') && ($item->bulan == $i)){
					
					//$dt_now = $item->tarikh_bayaran;
					
					
						if($dt_now <= $takwin_tarikh){
							$semasa = $item->jum_perlu_bayar - $item->bayaran;
							echo number_format($semasa, 2).'<br>';
						}
					}else{
					if((($jumlah_terimaan - $jumlah_bayaran) < 0) && ($item->status_resit <> '2') && ($item->bulan == $i)){
						if($dt_now <= $takwin_tarikh){
							$semasa = $item->jum_perlu_bayar - $item->bayaran;
							echo number_format($semasa, 2).'<br>';
						}
					}
				
					///////////////////////////////////////////tutup foreach////////////////////
					}
					endforeach;
					?>
					</td>
					<td>
					<?php
					foreach($items as $item):
					if(($item->status_resit == '2') && ($item->bulan == $i)){
					$zero = '0';
					echo number_format($zero,2).'<br>';
					}
					$dt_now = date("Y-m-d");
					$tunggakan = 0;
					if((($jumlah_terimaan - $jumlah_bayaran) > 0) && ($item->status_resit <> '2') && ($item->bulan == $i)){
					
					//$dt_now = $item->tarikh_bayaran;
					
					
						if($dt_now > $takwin_tarikh){
							$tunggakan = $item->jum_perlu_bayar - $item->bayaran;
							echo number_format($tunggakan, 2).'<br>';
						}
					}else{
					if((($jumlah_terimaan - $jumlah_bayaran) < 0) && ($item->status_resit <> '2') && ($item->bulan == $i)){
						if($dt_now > $takwin_tarikh){
							$tunggakan = $item->jum_perlu_bayar - $item->bayaran;
							echo number_format($tunggakan, 2).'<br>';
						}
					}


					///////////////////////////////////////////tutup foreach////////////////////
					}
					endforeach;
					?>
					</td>

					<td>
					<?php
					foreach($items as $item):
						if(($item->bulan == $i)&&($item->tarikh_bayaran == '0000-00-00')){
						//echo date('d-m-Y',strtotime($item->tarikh_bayaran.'<br>'));
						//echo date('d-m-Y',strtotime($item->tarikh_bayaran)).'<br>';
						$msg = 	"Tiada";					
						echo $msg.'<br>';
						}
						if(($item->bulan == $i)&&($item->tarikh_bayaran <> '0000-00-00')){
						//echo date('d-m-Y',strtotime($item->tarikh_bayaran.'<br>'));
						echo date('d-m-Y',strtotime($item->tarikh_bayaran)).'<br>';
						//$msg = 	"tiada";					
						//echo $msg.'<br>';
						}

					endforeach;
					?>
					</td>
					<td width=15%>
					<?php
					foreach($items as $item):
						if($item->bulan == $i){
							echo $item->resit_pbt.'<br>';
						}
					endforeach;
					?>
					</td>
					<td>
					<?php
					foreach($items as $item):
						if($item->bulan == $i){
					}
					foreach($status as $sta):
					if(($sta->id == $item->status_resit)&&($item->bulan == $i)){
					echo $sta->nama_bil.'<br>';
					
					}
					endforeach;
					endforeach;
					?>
					</td>

					<td>
					<?php
					foreach($items as $item):
						if($item->bulan == $i){
					}
					foreach($kemaskini as $kemas):
					if(($kemas->noic == $item->kemaskini_oleh)&&($item->bulan == $i)){
					echo $kemas->nama.'<br>';
					
					}
					endforeach;
					endforeach;
					?>
					</td>
					
					<td>
					<?php
					foreach($items as $item):
						if($item->bulan == $i){
							echo $item->catatan.'<br>';
						}
					endforeach;
					?>
					</td>
					
					<td>
					<?php foreach($items as $item):?>
				
					<?php if($item->bulan == $i){?>
						
					<center><a href="#" title="KEMASKINI"><img data-backdrop="static" data-keyboard="false" id="<?php echo $item->id; ?>" class="edit" data-href="#" data-toggle="modal" src="<?php echo base_url(); ?>assets/img/edit.png" style="height:38px;width:38px"></a>
					</center>
					<!--	<button type="button" class="edit3 btn btn-secondary btn-view-details" data-toggle="modal" id="<?php echo $item->id; ?>"> View Details</button>!-->
					


<!--<a style="height:38px;width:38px" href="<?php echo base_url(); ?>index.php/pbt/kemaskini_bayaran/<?php echo $item->id; ?>"><img src="<?php echo base_url(); ?>assets/img/edit.png" /></a>!-->


					<?php	}
					?>
					
					<?php
					endforeach;
					?>
					
					
				
					
					</td>

				</tr>
				<?php
			}	
			?>
			<!--///////echo total row sum//////////////////////////////////////////////////////////!-->
			<td colspan="4" align="center" style="text-align:center;">
			<font style='font-weight:bold;'>JUMLAH</font>
			</td>

			<td align="center">
			<?php 
  			$jum = 0;
  			foreach($items as $item): ?>  
  			<?php 
			if($item->status_resit <> '2')
			$jum = $jum + $item->jumlah;
			//echo number_format($jum, 2); 
			if ($items === end($item))
        		//echo number_format($jum, 2);
			?>
			<?php endforeach;?>

			<font style='font-weight:bold;'><?php echo number_format($jum, 2);?></font>
			</td>


			<td align="center">
			<?php 
  			$jum = 0;
  			foreach($items as $item): ?>  
  			<?php 
			if($item->status_resit <> '2')
			$jum = $jum + $item->bayaran;
			//echo number_format($jum, 2); 
			if ($items === end($item))
        		//echo number_format($jum, 2);
			?>
			<?php endforeach;?>

			
			<font style='font-weight:bold;'><?php echo number_format($jum, 2);?></font>
			</td>

			<!--
			<td align="center">
			<?php 
			$dt_now = date("Y-m-d");
  			$jum = 0;
  			foreach($items as $item): ?>  
  			<?php
			if(($item->status_resit <> '2')&&($dt_now <= $takwin_tarikh))
			$jum = $jum + $item->jumlah - $item->bayaran;
			//echo number_format($jum, 2); 
			if ($items === end($item))
        		//echo number_format($jum, 2);
			?>
			<?php endforeach;?>

			<?php echo number_format($jum, 2);?>
			</td>
			!-->
			
			
			
			<!--
			<td align="center">
			<?php 
			$dt_now = date("Y-m-d");
  			$jum = 0;
  			foreach($items as $item): ?>  
  			<?php
			if(($item->status_resit <> '2')&&($dt_now > $takwin_tarikh))
			$jum = $jum + $item->jumlah - $item->bayaran;
			//echo number_format($jum, 2); 
			if ($items === end($item))
        		//echo number_format($jum, 2);
			?>
			<?php endforeach;?>

			<?php echo number_format($jum, 2);?>
			</td>
			!-->
			
					
			<td colspan='2'style="text-align:center;">
			<?php 
			$dt_now = date("Y-m-d");
  			$jum = 0;
  			foreach($items as $item): ?>  
  			<?php
			if($item->status_resit <> '2')
			$jum = $jum + $item->jumlah - $item->bayaran;
			//echo number_format($jum, 2); 
			if ($items === end($item))
        		//echo number_format($jum, 2);
			?>
			<?php endforeach;?>

			<font style='font-weight:bold;'><?php echo number_format($jum, 2);?></font>
			</td>
			<td colspan='6'>
			
			</td>
	
			</tbody>
		</table>
		<table class="table">
			<tr>
				<td>
					<a style="float:right;" href="<?php echo base_url(); ?>index.php/pbt/export_excel_laporan_hotel/<?php echo $id_hotel; ?>/<?php echo $tahun; ?>" target="_blank"">
						<img src="<?php echo base_url(); ?>assets/img/excel.png" alt="" style="height:45px;width:45px">
					</a>
					<a style="float:right;margin-top:3px;" href="<?php echo base_url(); ?>index.php/pbt/export_pdf_laporan_hotel/<?php echo $id_hotel; ?>/<?php echo $tahun; ?>" target="_blank"">
						<img src="<?php echo base_url(); ?>assets/img/pdf.png" alt="" style="height:38px;width:38px">
					</a>
					



				</td>
			</tr>
		</table>
		<?php
		}else{
			?>
			<div class="alert">
				Tiada laporan berjaya ditemui
			</div>
			<div class="alert alert-info">
			SILA KLIK BUTANG KEMASKINI JIKA INGIN MEMBUAT CATATAN<center><a href="#" title="KEMASKINI"><img data-backdrop="static" data-keyboard="false" id="<?php echo $item->id; ?>" class="catat" data-href="#" data-toggle="modal" src="<?php echo base_url(); ?>assets/img/edit.png" style="height:38px;width:38px"></a>
			</center>
			
			</div>
			<?php if(count($b_null) > '0'){?>
			<div class="alert alert-success">
			
			
			
			
			
				<table class="table table-bordered">
			<tr bgcolor="#33b8ff">
			<td>
			<center><font color="black">Catatan</font></center>
			</td>
			<td>
			<center><font color="black">Kemaskini Oleh</font></center>
			</td>
			<td>
			<center><font color="black">Tarikh Kemaskini</font></center>
			</td>
			<td>
			<center><font color="black">Lampiran</font></center>
			</td>
			</tr>
		
			
			
			<?php foreach($b_null as $b): ?>
			<tr>

			<td>
			<font color="black"><?php echo $b->catatan; ?></font>
			
			</td>
			<td>
			<font color="black"><?php echo $b->nama; ?></font>
			
			</td>
			<td>
			<font color="black"><?php echo date('d-m-Y H:i:s', strtotime($b->tarikh_kemaskini)); ?></font>
			
			</td>
			<td>
			<font color="black"><a href="<?php echo base_url(); ?>lampiran_bayaran_null/<?php echo $b->lampiran; ?>" download><?php echo $b->lampiran; ?></a>
			</font>
			
			
			</td>
			</tr>
			<?php endforeach;?>
			
			</table>
			
			
			
		
			
			
			</div>
			<!--tutup if count!-->
		<?php }?>
		
		
		
		
		
			<?php
		}
	}
	?>
</div>

  





  <!-- Modal -->

  <div class="modal fade" id="myModal2" role="dialog">

    <div class="modal-dialog">

    

      <!-- Modal content-->

      <div class="modal-content">

        

      </div>

      

    </div>

  </div>
<!--KALAU INPUT DALAM MODAL TAK BOLEH CLICK, TAMBAH Z INDEX BESAR SIKIT...ADJUST BAGI SAMPAI BOLEH CLICK!-->

<div class="modal fade" id="commonModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" style="z-index:9999">
  <div class="modal-dialog modal-dialog-centered" role="document" style="z-index:0">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle"><font size="5">KEMASKINI BAYARAN</font></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
     
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
       
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="commonModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle"><font size="5">CATATAN TIADA REKOD ISYTIHAR DARI HOTEL BAGI TAHUN <?php echo $_POST['tahun'];?></font></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
     
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
       
      </div>
    </div>
  </div>
</div>

<!--<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>!-->


<script>
$(document).ready(function(){
 $('.edit').click(function(){
    var id_bayar = this.id;
	//alert(id_bayar);
	//alert('hai');
	//var userid = $(this).data('id');

   // AJAX request
   $.ajax({
    url: "<?php echo base_url(); ?>index.php/pbt/kemaskini_bayaran/" + id_bayar,
    type: 'post',
    //data: {no_ic: no_ic},
    success: function(response){ 
      // Add response in Modal body
      $('.modal-body').html(response);
//alert('hai');
      // Display Modal
      $('#commonModal').modal('show'); 
    }
  });
	//var dataURL = $(this).attr('data-href');
       // $('.modal-body').load(dataURL,function(){
        //    $('#myModal2').modal({show:true});
       // });
	//val = $(this).val(); 
});
});
</script>

<script>
$(document).ready(function(){
 $('.catat').click(function(){
	 //alert('test');
    var tahun = <?php echo $_POST['tahun'];?>;
	// var id_hotel = <?php echo $_POST['hotel'];?>;
	var id_hotel = '<?php echo $_POST['hotel'];?>';

	//alert(id_hotel);
	//alert('hai');
	//var userid = $(this).data('id');

   // AJAX request
   //url: "<?php echo base_url(); ?>main/update_kewps7/" + dataId + "/" + dataCol + "/" + dataVal + "/" + dataStok ,
   $.ajax({
    url: "<?php echo base_url(); ?>index.php/pbt/add_bayaran_null/" + tahun + "/" + id_hotel,
    type: 'post',
    //data: {no_ic: no_ic},
    success: function(response){ 
      // Add response in Modal body
      $('.modal-body').html(response);
//alert('hai');
      // Display Modal
      $('#commonModal2').modal('show'); 
    }
  });
	//var dataURL = $(this).attr('data-href');
       // $('.modal-body').load(dataURL,function(){
        //    $('#myModal2').modal({show:true});
       // });
	//val = $(this).val(); 
});
});
</script>

<script>
$(document).ready(function() {
    $('#hotel').select2({
        placeholder: "Pilih Hotel",
        allowClear: true
    });
});
</script>


		