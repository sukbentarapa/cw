<?php $attributes = array('id' => '', 'class' => 'form-horizontal');
echo form_open('pbt/kemaskini_password/'.$item->id, $attributes);
echo validation_errors('<div class="alert alert-error">', '</div>'); ?>
<div class="row-fluid">
	<div class="span12">
		<?php
			echo $message; 
		?>
	</div>
</div>
<div class="row-fluid">
	<div class="span6">		
		<div class="control-group">
			<label class="control-label" for="input01">Sila Masukkan Katalaluan Baru</label>
			<div class="controls">
				<input name="katalaluan" value="" id="katalaluan" class="input span10" type="text">
			</div>
		</div>

		
			<div class="controls">
				<input type="submit" name="btn_submit" class="btn btn-primary" value="Kemaskini"> 
				<a href="<?php echo base_url(); ?>index.php/pbt/senarai_hotel" class="btn btn-info">Kembali</a>
			</div>
		</div>
	</div>
</div>
</form>
