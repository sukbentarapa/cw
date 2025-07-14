<?php $attributes = array('id' => '', 'class' => 'form-horizontal');
echo form_open('ukt/daftar_jabatan' , $attributes);
	echo $message;
	echo validation_errors('<div class="alert alert-error">', '</div>'); ?>
	<fieldset>		
		<div class="control-group">
			<label class="control-label">Kategori Jabatan</label>
			<div class="controls">
				<select class="input-xlarge" name="kat_jabatan" id="kat_jabatan">
					<option value="">Pilih Kategori Jabatan</option>
					<?php foreach($cats as $cat): ?>
					<option value="<?php echo $cat->id; ?>"><?php echo $cat->n_kat_jabatan; ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label">Nama Jabatan</label>
			<div class="controls">
				<input name="nama_jabatan" value="<?php echo set_value('nama_jabatan'); ?>" id="nama_jabatan" class="input span6" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" style="width:240px;">Charge Line Hasil (40%) :</label>
			<div class="controls" style="margin-left:260px;">
				Kod Jabatan <input name="kod_jabatan1" id="kod_jabatan1" class="input span1" type="text">
				Kod Hasil <input name="kod_hasil" id="kod_hasil" class="input span2" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" style="width:240px;">Charge Line Amanah (60%) :</label>
			<div class="controls" style="margin-left:260px;">
				Kod Jabatan <input name="kod_jabatan2" id="kod_jabatan2" class="input span1" type="text">
				Kod Amanah <input name="kod_amanah" id="kod_amanah" class="input span2" type="text">
			</div>
		</div>

		<div class="control-group">
			<label class="control-label">Alamat</label>
			<div class="controls">
				<textarea class="span6" rows="2" id="alamat" name="alamat" ><?php echo set_value('alamat'); ?></textarea>
			</div>
		</div>

		<div class="control-group">
			<label class="control-label"></label>
			<!-- Button -->
			<div class="controls">
				<input type="submit" class="btn btn-success" value="Simpan" />
			</div>
		</div>

	</fieldset>
</form>