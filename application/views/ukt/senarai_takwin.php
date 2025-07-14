<div class="span12">	
	<?php $attributes = array('name' => 'form1','id' => '', 'class' => 'form-inline');
	echo form_open('ukt/senarai_takwim' , $attributes);
	if(isset($form1_errors)) echo $form1_errors; ?>
		<label style="margin-left:328px;">Tahun</label>
		<select class="input span2" name="tahun" id="tahun">
			<option value="">Pilih Tahun</option>
			<option value="2013" <?php if(isset($tahun) AND $tahun == 2013){ echo "selected"; } ?>>2013</option>
			<option value="2014" <?php if(isset($tahun) AND $tahun == 2014){ echo "selected"; } ?>>2014</option>
			<option value="2015" <?php if(isset($tahun) AND $tahun == 2015){ echo "selected"; } ?>>2015</option>
			<option value="2016" <?php if(isset($tahun) AND $tahun == 2016){ echo "selected"; } ?>>2016</option>

		</select>
		<input type="submit" name="btn_carian" class="btn btn-success" value="Cari" />
	</form>
</div>
<div class="span10 offset1">
	<table class="table table-bordered table-striped" style="font-size:13px;">
		<thead>
			<tr>
				<th width="20px;">Bil</th>
				<th>Tahun</th>
				<th>Bulan Kutipan</th>
				<th>Tarikh Akhir Bayaran Hotel</th>
				<th>Tarikh Akhir Bayaran PBT</th>
				<th width="180px;">Status</th>
			</tr>
		</thead>
		<tbody>
			<?php
				$bil = 1;
				foreach($items as $item):
				?>
				<tr>
					<td><?php echo $bil; $bil++; ?></td>
					<td style="width:20px;"><?php echo $item->tahun; ?></td>
					<td style="width:50px;"><?php echo $item->bulan; ?></td>
					<td><?php echo $item->tarikh_hotel; ?></td>
					<td><?php echo $item->tarikh_pbt; ?></td>
					<td style="width:80px;">
						<a href="<?php echo base_url(); ?>index.php/ukt/ubahsuai_takwim/<?php echo $item->id; ?>" class="btn btn-primary">Ubahsuai</a>
					</td>
				</tr>
				<?php
				endforeach;
			?>
		</tbody>
	</table>
	<a style="float:right;" href="<?php echo base_url(); ?>index.php/ukt/tambah_takwim" class="btn btn-info">Tambah Takwim</a>
</div>