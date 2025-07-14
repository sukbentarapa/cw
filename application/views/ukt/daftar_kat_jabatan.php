<?php $attributes = array('id' => '', 'class' => 'form-horizontal');
echo form_open('ukt/daftar_kat_jabatan' , $attributes);
	echo $message;
	echo validation_errors('<div class="alert alert-error">', '</div>'); ?>
	<fieldset>				
		<div class="control-group">
			<label class="control-label" for="input01">Kategori Jabatan</label>
			<div class="controls">
				<input name="kat_jabatan" value="<?php echo set_value('kat_jabatan'); ?>" id="kat_jabatan" class="input span6" type="text">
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