<div class="span10 offset1">
	<?php $attributes = array('name' => 'form10','id' => '', 'class' => 'form-inline');
	echo form_open('pbt/senarai_pembayaran_hotel' , $attributes);
	if(isset($form1_errors)) echo $form1_errors; ?>
		<label style="margin-left:28px;">Bulan</label>
			<select class="input span3" name="bulan" id="bulan">
				<option value="">Pilih Bulan</option>
				<option value="1" <?php if(isset($bulan) AND $bulan == 1){ echo "selected"; } ?>>Januari</option>
				<option value="2" <?php if(isset($bulan) AND $bulan == 2){ echo "selected"; } ?>>Februari</option>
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
		<input type="submit" name="btn_cari" class="btn btn-success" value="Cari" />
	</form>
</div>
<div class="span12">
	<table class="table table-bordered table-striped" style="font-size:13px;">
		<thead>
			<tr>
				<th>Nama Hotel</th>
				<th>No. Lesen</th>
				<th>Tempoh Penyata</th>
				<th>Tarikh Resit</th>
				<th>No. Resit</th>
				<th>Jumlah (RM)</th>
			</tr>
		</thead>
		<tbody>
			<?php
				$total = 0;
				foreach($items as $item):
				?>
				<tr>
					<td><?php echo $item->nama_hotel; ?></td>
					<td><?php echo $item->no_lesen; ?></td>
					<td><?php echo "Penyata"; ?></td>
					<td><?php echo $item->tarikh_bayaran; ?></td>
					<td><?php echo $item->resit; ?></td>
					<td><?php echo $item->bayaran; $total = $total + $item->bayaran; ?></td>
				</tr>
				<?php
				endforeach;
			?>
			<tr>
				<td colspan=5></td>
				<td><?php echo $total; ?></td>
			</tr>
		</tbody>
	</table>
</div>