<div class="span12">
	<?php $attributes = array('name' => 'form1','id' => '', 'class' => 'form-inline');
	echo form_open('hotels/laporan_bilik' , $attributes);
		if(isset($form1_errors)) echo $form1_errors; ?>
		<label style="margin-left:28px;">Bulan</label>
		<select class="input span2" name="bulan" id="bulan">
			<option value="">Pilih Bulan</option>
			<option value="1" <?php if(isset($bulan) AND $bulan == 1){ echo "selected"; } ?>>Januari</option>
			<option value="2" <?php if(isset($bulan) AND $bulan == 2){ echo "selected"; } ?>>Febuari</option>
			<option value="3" <?php if(isset($bulan) AND $bulan == 3){ echo "selected"; } ?>>Mac</option>
			<option value="4" <?php if(isset($bulan) AND $bulan == 4){ echo "selected"; } ?>>April</option>
			<option value="5" <?php if(isset($bulan) AND $bulan == 5){ echo "selected"; } ?>>Mei</option>
			<option value="6" <?php if(isset($bulan) AND $bulan == 6){ echo "selected"; } ?>>Jun</option>
			<option value="7" <?php if(isset($bulan) AND $bulan == 7){ echo "selected"; } ?>>Julai</option>
			<option value="8" <?php if(isset($bulan) AND $bulan == 8){ echo "selected"; } ?>>Ogos</option>
			<option value="9" <?php if(isset($bulan) AND $bulan == 9){ echo "selected"; } ?>>September</option>
			<option value="10" <?php if(isset($bulan) AND $bulan == 10){ echo "selected"; } ?>>Oktober</option>
			<option value="11" <?php if(isset($bulan) AND $bulan == 11){ echo "selected"; } ?>>November</option>
			<option value="12" <?php if(isset($bulan) AND $bulan == 12){ echo "selected"; } ?>>Disember</option>
		</select>
		<label style="margin-left:28px;">Tahun</label>
		<select class="input span2" name="tahun" id="tahun">
			<option value="">Pilih Tahun</option>
			<option value="2013" <?php if(isset($tahun) AND $tahun == 2013){ echo "selected"; } ?>>2013</option>
			<option value="2014" <?php if(isset($tahun) AND $tahun == 2014){ echo "selected"; } ?>>2014</option>
			<option value="2015" <?php if(isset($tahun) AND $tahun == 2015){ echo "selected"; } ?>>2015</option>
		</select>
		<input type="submit" name="btn_carian" class="btn btn-success" value="Cari" />
	</form>
</div>
<div class="span12">
	<table class="table table-bordered table-striped" style="font-size:12px;">
		<thead>
			<tr>
				<th width="70px;">Tarikh</th>
				<th width="40px;">Bil. Bilik Boleh Disewakan</th>
				<th width="40px;">Bil. Bilik Disewakan</th>
				<th width="40px;">In House</th>
				<th width="40px;">Complimentary</th>
				<th width="40px;">Bil. Bilik Dikenakan Caj Warisan</th>
				<th width="50px;">Caj Warisan</th>
				<th width="140px;">Jumlah Caj Warisan Perlu Dibayar</th>
			</tr>
		</thead>
		<tbody>
			<?php
			$count = count($items);
			$j_bilik = 0;
			$j_bilik_disewa = 0;
			$j_in_house = 0;
			$j_compli = 0;
			$j_bayaran = 0;
			if($count > 0){
				foreach($items as $item):
					?>
					<tr>
						<td><?php echo $item->tarikh_bayaran; ?></td>
						<td><?php echo $item->bilik; $j_bilik = $j_bilik + $item->bilik; ?></td>
						<td><?php echo $item->bilik_disewa; $j_bilik_disewa = $j_bilik_disewa + $item->bilik_disewa; ?></td>
						<td><?php echo $item->in_house; $j_in_house = $j_in_house + $item->in_house; ?></td>
						<td><?php echo $item->compli; $j_compli = $j_compli + $item->compli; ?></td>
						<td>
							<?php 
							echo $item->bilik_disewa - $item->in_house - $item->compli;
							?>
						</td>
						<td>RM 2.00</td>
						<td>RM <?php echo $item->jumlah; $j_bayaran = $j_bayaran + $item->jumlah; ?></td>
					</tr>
					<?php
				endforeach;
				?>
					<tr>
						<td>Jumlah</td>
						<td><?php echo $j_bilik; ?></td>
						<td><?php echo $j_bilik_disewa; ?></td>
						<td><?php echo $j_in_house; ?></td>
						<td><?php echo $j_compli; ?></td>
						<td>
							<?php 
							echo $j_bilik_disewa - $j_in_house - $j_compli;
							?>
						</td>
						<td>RM 2.00</td>
						<td>RM <?php echo $j_bayaran; ?></td>
					</tr>
				<?php
				echo '<tr><td colspan=7></td><td><a btn="btn btn-info" href="'.base_url().'index.php/hotel/kunci_bil/'.$tahun.'/'.$bulan.'">Kunci Bil</a></td></tr>';
				}
			?>
		</tbody>
	</table>
</div>