<?php $attributes = array('id' => '', 'class' => 'form-horizontal');
echo form_open('user/daftar_user' , $attributes);
	// echo $message;
	echo validation_errors('<div class="alert alert-error">', '</div>'); ?>
	<fieldset>		
		<div class="control-group">
			<label class="control-label" for="input01">No Kad Pengenalan / No Syarikat</label>
			<div class="controls">
				<input name="nama_item" value="<?php echo set_value('nama_item'); ?>" id="nama_item" class="input span4" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Nama</label>
			<div class="controls">
				<input name="nama_item" value="<?php echo set_value('nama_item'); ?>" id="nama_item" class="input span4" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Jabatan</label>
			<div class="controls">
				<input name="nama_item" value="<?php echo set_value('nama_item'); ?>" id="nama_item" class="input span4" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Jawatan</label>
			<div class="controls">
				<input name="nama_item" value="<?php echo set_value('nama_item'); ?>" id="nama_item" class="input span4" type="text">
			</div>
		</div>

		<div class="control-group">
			<label class="control-label" for="input01">No. Telefon Pejabat</label>
			<div class="controls">
				<input name="nama_item" value="<?php echo set_value('nama_item'); ?>" id="nama_item" class="input span4" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">No. Telefon Bimbit</label>
			<div class="controls">
				<input name="nama_item" value="<?php echo set_value('nama_item'); ?>" id="nama_item" class="input span4" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Emel</label>
			<div class="controls">
				<input name="nama_item" value="<?php echo set_value('nama_item'); ?>" id="nama_item" class="input span4" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Katalaluan</label>
			<div class="controls">
				<input name="nama_item" value="<?php echo set_value('nama_item'); ?>" id="nama_item" class="input span4" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Kumpulan</label>
			<div class="controls">
				<select class="input-xlarge" name="premis" id="premis">
					<option value="">Pilih kategori</option>
					<option value="">Pengurusan 1</option>
				</select>
			</div>
		</div>

		<div class="control-group">
			<label class="control-label"></label>
			<!-- Button -->
			<div class="controls">
				<input type="submit" class="btn btn-success" value="Hantar" />
			</div>
		</div>

	</fieldset>
</form>