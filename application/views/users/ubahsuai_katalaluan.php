<div class="span10 offset1">
	<?php $attributes = array('name' => 'ubahsuai_katalaluan','id' => '', 'class' => 'form-horizontal', 'role' => 'form');
	echo form_open('hotel/ubahsuai_katalaluan' , $attributes);
	?>
		<div class="control-group">
			<?php if(isset($form1_errors)) echo $form1_errors; ?>
		</div>
		<div class="control-group">
			<label class="control-label">Katalaluan Lama</label>
			<div class="controls">
				<input type="password" class="form-control" id="old_psw" name="old_psw" placeholder="Katalaluan Lama">
			</div>
		</div>
		<div class="control-group">
			<label class="control-label">Katalaluan Baru</label>
			<div class="controls">
				<input type="password" class="form-control" id="psw" name="psw" placeholder="Katalaluan Baru">
			</div>
		</div>
		<div class="control-group">
			<label class="control-label">Taip Katalaluan Baru</label>
			<div class="controls">
				<input type="password" class="form-control" id="psw1" name="psw1" placeholder="Katalaluan Baru">
			</div>
		</div>
		<div class="control-group">
			<label class="control-label"></label>
			<div class="controls">
				<input type="submit" name="btn_submit" class="btn btn-primary" value="Ubahsuai"> 
				
			</div>
		</div>
		<div class="form-group">
			<div class="col-sm-12">
				<label></label>
				
			</div>
		</div>
	</form>
</div>

<script type="text/javascript">
$(document).ready(function(){

});
</script>