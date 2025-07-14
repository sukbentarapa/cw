<?php
$count = count($item); 
if($count > 0) {
$attributes = array('id' => '', 'class' => 'form-horizontal');
echo form_open('ukt/ubahsuai_kat_jabatan/'.$item->id , $attributes);
	echo $message;
	echo validation_errors('<div class="alert alert-error">', '</div>');  ?>
	<fieldset>				
		<div class="control-group">
			<label class="control-label" for="input01">Kategori Jabatan</label>
			<div class="controls">
				<input name="kat_jabatan" value="<?php echo $item->n_kat_jabatan; ?>" id="kat_jabatan" class="input span6" type="text">
			</div>
		</div>

		<div class="control-group">
			<label class="control-label"></label>
			<!-- Button -->
			<div class="controls">
				<input type="submit" name="mysubmit" class="btn btn-success" value="Ubahsuai" />
				<a href="<?php echo base_url(); ?>index.php/ukt/senarai_kat_jabatan" class="btn btn-info">Kembali</a>
			</div>
		</div>

	</fieldset>
</form>
<?php
}
else{
	echo '<div class="alert alert-block">Tiada maklumat dijumpai</div>';
}
?>