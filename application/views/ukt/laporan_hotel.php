<div class="span12">	
	<?php $attributes = array('name' => 'form1','id' => '', 'class' => 'form-inline');
	echo form_open('ukt/laporan_hotel' , $attributes);
	if(isset($form1_errors)) echo $form1_errors; ?>
		<label>Jabatan</label>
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
			<option value="2012" <?php if(isset($tahun) AND $tahun == 2012){ echo "selected"; } ?>>2012</option>
			<option value="2013" <?php if(isset($tahun) AND $tahun == 2013){ echo "selected"; } ?>>2013</option>
			<option value="2014" <?php if(isset($tahun) AND $tahun == 2014){ echo "selected"; } ?>>2014</option>
			<option value="2015" <?php if(isset($tahun) AND $tahun == 2015){ echo "selected"; } ?>>2015</option>
			<option value="2016" <?php if(isset($tahun) AND $tahun == 2016){ echo "selected"; } ?>>2016</option>
		</select>
		<input type="submit" name="btn_carian" class="btn btn-success" value="Cari" />
	</form>
</div>
<div class="span12">
	<?php
	if(isset($items)){
		$count = count($items);
		if($count > 0){
		?>
		<center>
			<h3>Laporan Hotel <?php echo $detail_hotel->nama_hotel; ?></h3><br>
			<h4>bagi tahun <?php echo $tahun; ?></h4>
		</center>
		<table class="table table-bordered table-striped" style="font-size:13px;">
			<thead>
				<tr>
					<th width="60px;">Bulan</th>
					<th width="30px;">Tahun</th>
					<th width="30px;">Tarikh Akhir Bayaran</th>
					<th>Jumlah Perlu Bayaran</th>
					<th>Jumlah Bayaran</th>
					<th width="30px;">Tarikh Bayaran</th>
					<th width="50px;">No. Resit</th>
					<th width="120px;">Baki Perlu Dibayar</th>
				</tr>
				<tr>
					<th></th>
					<th></th>
					<th></th>
					<th>A</th>
					<th>B</th>
					<th></th>
					<th></th>
					<th>C = A - B</th>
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
						if($item->bulan == $i){
							echo $item->takwin_hotel;
							$takwin_tarikh = $item->takwin_hotel;
						}
					endforeach;
					?>
					</td>
					<td>
					<?php
					$jumlah_terimaan = 0;
					foreach($items as $item):
						if($item->bulan == $i){
							$jumlah_terimaan = $item->jumlah;
							echo number_format($item->jumlah,2);
							break;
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
							if($item->bulan == $i){
								echo $item->tarikh_bayaran.'<br>';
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
						echo number_format($jumlah_terimaan - $jumlah_bayaran,2);
						?>
					</td>
				</tr>
				<?php
			}	
			?>
			</tbody>
		</table>
		
		<table class="table">
			<tr>
				<td>
					<a style="float:right;" href="<?php echo base_url(); ?>index.php/ukt/export_excel_laporan_hotel/<?php echo $id_hotel; ?>/<?php echo $tahun; ?>" target="_blank" ">
						<img src="<?php echo base_url(); ?>assets/img/excel.png" alt="" style="height:45px;width:45px">
					</a>
					<a style="float:right;margin-top:3px;" href="<?php echo base_url(); ?>index.php/ukt/export_pdf_laporan_hotel/<?php echo $id_hotel; ?>/<?php echo $tahun; ?>" target="_blank" ">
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