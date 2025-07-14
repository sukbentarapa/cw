<?php 
$count = count($item);
if($count > 0){
$attributes = array('id' => '', 'class' => 'form-horizontal');
echo form_open('ukt/ubahsuai_jabatan/'.$item->id, $attributes);
	echo $message;
	echo validation_errors('<div class="alert alert-error">', '</div>'); ?>
	<fieldset>		
		<div class="control-group">
			<label class="control-label">Kategori Jabatan</label>
			<div class="controls">
				<select class="input-xlarge" name="kat_jabatan" id="kat_jabatan">
					<option value="">Pilih Kategori Jabatan</option>
					<?php foreach($cats as $cat): ?>
					<option value="<?php echo $cat->id; ?>" <?php if($item->kat_jabatan == $cat->id){ echo "selected"; } ?>><?php echo $cat->n_kat_jabatan; ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label">Nama Jabatan</label>
			<div class="controls">
				<input name="nama_jabatan" value="<?php echo $item->nama_jabatan; ?>" id="nama_jabatan" class="input span6" type="text">
			</div>
		</div>
		
		<?php 
		if($item->kat_jabatan == 1){
		?>
		<div class="control-group">
			<label class="control-label" style="width:240px;">Charge Line Hasil (40%) :</label>
			<div class="controls" style="margin-left:260px;">
				Kod Jabatan <input name="kod_jabatan1" id="kod_jabatan1" class="input span1" type="text" value="<?php echo $item->kod_hasil_jabatan; ?>">
				Kod Hasil <input name="kod_hasil" id="kod_hasil" class="input span2" type="text" value="<?php echo $item->kod_hasil; ?>">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" style="width:240px;">Charge Line Amanah (60%) :</label>
			<div class="controls" style="margin-left:260px;">
				Kod Jabatan <input name="kod_jabatan2" id="kod_jabatan2" class="input span1" type="text" value="<?php echo $item->kod_amanah_jabatan; ?>">
				Kod Amanah <input name="kod_amanah" id="kod_amanah" class="input span2" type="text" value="<?php echo $item->kod_amanah; ?>">
			</div>
		</div>
		<?php
		}
		?>
		
		<div class="control-group">
			<label class="control-label">Alamat</label>
			<div class="controls">
				<textarea class="span6" rows="2" id="alamat" name="alamat" ><?php echo $item->alamat; ?></textarea>
			</div>
		</div>

		<div class="control-group">
			<label class="control-label"></label>
			<!-- Button -->
			<div class="controls">
				<input type="submit" class="btn btn-success" value="Ubahsuai" />
				<a href="<?php echo base_url() ?>index.php/ukt/senarai_jabatan" class="btn btn-info">Kembali</a>
			</div>
		</div>

	</fieldset>
</form>
<?php
}else{
	echo '<div class="alert alert-block">Tiada maklumat dijumpai</div>';
}
?>