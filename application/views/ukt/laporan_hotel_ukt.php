



<div class="span12">	
	<?php $attributes = array('name' => 'form1','id' => '', 'class' => 'form-inline');
	echo form_open('ukt/laporan_hotel_ukt' , $attributes);
	if(isset($form1_errors)) echo $form1_errors; ?>
		
		<label>PBT</label>
		<select class="input span3" name="jabatan" id="jabatan">
			<option value="">Pilih PBT</option>
			<?php
			foreach($pbts as $p):
				?>
				<option value="<?php echo $p->id; ?>" <?php if(isset($id_pbt) and $id_pbt==$p->id){ echo "selected"; } ?>><?php echo $p->nama_jabatan; ?></option>
				<?php
			endforeach;
			?>
		</select>
		<label style="margin-left:28px;">Senarai Hotel</label>
		<select class="input span3" name="hotel" id="hotel">
			<option value="">Pilih Hotel</option>
		</select>
		<input type="hidden" name="id_hotel" id="id_hotel" value="<?php if(isset($id_hotel)){ echo $id_hotel; } ?>">
		<label style="margin-left:28px;">Tahun</label>
		<select class="input span2" name="tahun" id="tahun">
			<option value="">Pilih Tahun</option>
			<?php
			foreach($tahuns as $tahun1):
			?>
				
			<option value="<?php echo $tahun1->tahun; ?>" <?php if(isset($tahun) AND $tahun == $tahun1->tahun){ echo "selected"; } ?>><?php echo $tahun1->tahun; ?></option>

			<?php
			endforeach;
			?>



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
					if((($jumlah_terimaan - $jumlah_bayaran) > 0) && ($item->status_resit <> '2') && ($item->bulan == $i)){
					$semasa = 0;
					//$dt_now = $item->tarikh_bayaran;
					$dt_now = date("Y-m-d");
					{					
						if($dt_now <= $takwin_tarikh){
							$semasa = $item->jum_perlu_bayar - $item->bayaran;
						echo number_format($semasa, 2).'<br>';}
					}
					if((($jumlah_terimaan - $jumlah_bayaran) < 0) && ($item->status_resit <> '2') && ($item->bulan == $i)){
						if($dt_now <= $takwin_tarikh){
							$semasa = $item->jum_perlu_bayar - $item->bayaran;
						echo number_format($semasa, 2).'<br>';}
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
					
					if((($jumlah_terimaan - $jumlah_bayaran) > 0) && ($item->status_resit <> '2') && ($item->bulan == $i)){
					$tunggakan = 0;
					//$dt_now = $item->tarikh_bayaran;
					$dt_now = date("Y-m-d");
					{
						if($dt_now > $takwin_tarikh){
							$tunggakan = $item->jum_perlu_bayar - $item->bayaran;
							echo number_format($tunggakan, 2).'<br>';
						}
					}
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
			<td colspan='4'>
			
			</td>




			</tbody>
		</table>
		<table class="table">
			<tr>
				<td>
					<a style="float:right;" href="<?php echo base_url(); ?>index.php/ukt/export_excel_laporan_hotel_2/<?php echo $id_pbt; ?>/<?php echo $id_hotel; ?>/<?php echo $tahun; ?>" target="_blank"">
						<img src="<?php echo base_url(); ?>assets/img/excel.png" alt="" style="height:45px;width:45px">
					</a>
					<a style="float:right;margin-top:3px;" href="<?php echo base_url(); ?>index.php/ukt/export_pdf_laporan_hotel_2/<?php echo $id_pbt; ?>/<?php echo $id_hotel; ?>/<?php echo $tahun; ?>" target="_blank"">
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
			<?php
		}
	}
	?>
</div>
<script type="text/javascript">
$(document).ready(function(){

});
</script>
<script type="text/javascript">
$(document).ready(function(){
	list_hotel();
	
	function list_hotel(){
		var id_jabatan = $("#jabatan").val();
		var id_hotel = $("#id_hotel").val();
		if(id_hotel != ''){
			cbx_hotel('#hotel',id_hotel,id_jabatan);
		}
	}
	
	$("#jabatan").change(function(){
		var id_jabatan = $("#jabatan").val();
		cbx_hotel('#hotel',0,id_jabatan);
	});
	
	function cbx_hotel(nama_cbx,pengguna_id,id_daerah){
		$(nama_cbx).empty();
		var option = $('<option />');
		option.attr('value','').text('Sila pilih');
		$(nama_cbx).append(option);
		$.ajax({
			url: "<?php echo base_url(); ?>index.php/ukt/senarai_hotel_by_pbt/" + id_daerah,
			dataType: 'json',
			success: function( response ){
			    $.each(response, function(db){
					if( response[db].id == pengguna_id){
						option = $('<option selected />');
						option.attr('value', response[db].id).text(response[db].nama_hotel);
						$(nama_cbx).append(option);
					}else{
						option = $('<option />');
						option.attr('value', response[db].id).text(response[db].nama_hotel);
						$(nama_cbx).append(option);
					}
				}); 
			},
			async:   false
		});
		return false;
	};	
});
</script>
