<div class="span10 offset1">
	<?php $attributes = array('name' => 'form10','id' => '', 'class' => 'form-inline');
	echo form_open('pbt/senarai_pembayaran_negeri' , $attributes);
	if(isset($form1_errors)) echo $form1_errors; ?>
		<label style="margin-left:268px;">Tahun</label>
		<select class="input span2" name="tahun" id="tahun">
			<option value="">Pilih Tahun</option>
			<option value="2012" <?php if(isset($tahun) AND $tahun == 2012){ echo "selected"; } ?>>2012</option>
			<option value="2013" <?php if(isset($tahun) AND $tahun == 2013){ echo "selected"; } ?>>2013</option>
			<option value="2014" <?php if(isset($tahun) AND $tahun == 2014){ echo "selected"; } ?>>2014</option>
			<option value="2015" <?php if(isset($tahun) AND $tahun == 2015){ echo "selected"; } ?>>2015</option>
		</select>
		<input type="submit" name="btn_cari" class="btn btn-success" value="Cari" />
	</form>
</div>
<div class="span12">	
	<table class="table table-bordered table-striped" style="font-size:13px;">
		<thead>
			<tr>
				<th>Bulan</th>
				<th>Tahun</th>
				<th>Tarikh Akhir Bayaran</th>
				<th>Jumlah Terimaan</th>
				<th>60% Akuan Amanah</th>
				<th>40% Hasil PBT</th>
				<th>Jumlah Telah Dibayar</th>
				<th>Baki Perlu Dibayar</th>
			</tr>
		</thead>
		<tbody>
		<?php
		$jTotal = 0;
		$jHasil_60 = 0;
		$jHasil_40 = 0;
		$jBayaran = 0;
		$jTerimaan = 0;
		$baki = 0;
	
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
			$takwin_tarikh = '';
			$jumlah_terimaan = 0;
			$jumlah_bayaran = 0;
			$total60 = 0;
			$total40 = 0;
			$bayaran = '';
			$resit_pbt = '';
			$tarikh_bayaran = '';
			$tarikh = '';
			foreach($items as $item):
				if($item->bulan == $i){
					$takwin_tarikh = $item->takwin_hotel;
					$jumlah_terimaan = $item->jumlah;
					$jTotal = $jTotal + $item->jumlah;

					$total60 = $jumlah_terimaan * 60/100;
					//$total_60_all_bulan = $item->jumlah * 60/100;
					//$jHasil_60 = $jHasil_60 + $total_60_all_bulan;

					$total40 = $jumlah_terimaan  * 40/100;
					//$total_40_all_bulan = $item->jumlah * 40/100;
					//$jHasil_40 = $jHasil_40 + $total_40_all_bulan;

					$tarikh = $tarikh.$item->tarikh_bayaran.'<br>';
					$jumlah_bayaran = $jumlah_bayaran + $item->bayaran;
					$jBayaran = $jBayaran + $item->bayaran;
					$bayaran = $bayaran.$item->bayaran.'<br>';
					$resit_pbt = $resit_pbt.$item->resit_pbt.'<br>';
				}
			endforeach;
			?>				
			<tr>
				<td><?php echo $bulan; ?></td>
				<td><?php echo $tahun; ?></td>
				<td><?php echo $takwin_tarikh; ?></td>
				<td><?php echo number_format($jumlah_terimaan); ?></td>
				<td><?php echo number_format($total60, 2); ?></td>
				<td><?php echo number_format($total40, 2); ?></td>
				<td><?php echo number_format($jumlah_bayaran); ?></td>
				<td><?php echo number_format($jumlah_terimaan - $jumlah_bayaran, 2); 
					$baki = $baki + ($jumlah_terimaan - $jumlah_bayaran); ?>
				</td>
			</tr>
			<?php
		}	
		?>
			<tr>
			<?php
			foreach($sum_terimaan as $terima):
				
					$jTerimaan = $jTerimaan+$terima->jumlah;
					$total_60_terimaan = $jTerimaan * 60/100;
					$total_40_terimaan = $jTerimaan * 40/100;
				
			endforeach;
			?>		
			
			
			
			
			
				<td>Jumlah</td>
				<td></td>
					<td></td>
				<td><?php echo 'RM '.number_format($jTerimaan, 2); ?></td>
				<td><?php echo 'RM '.number_format($total_60_terimaan, 2); ?></td>
				<td><?php echo 'RM '.number_format($total_40_terimaan, 2); ?></td>
				<td><?php echo 'RM '.number_format($jBayaran, 2); ?></td>
				<td><?php echo 'RM '.number_format($baki, 2); ?></td>
			</tr>
		</tbody>
	</table>
	
</div>
