<?php $attributes = array('id' => '', 'class' => 'form-horizontal offset2 span6');
echo form_open('login' , $attributes); 
	echo $message;
	echo validation_errors('<div class="alert alert-error">', '</div>'); ?>
	<div class="control-group">
		<label class="control-label" for="inputEmail">No IC</label>
		<div class="controls">
			<input type="text" name="no_ic" id="no_ic" placeholder="No kad pengenalan" />
			<p class="help-inline">Contoh 561230112534</p>
		</div>
	</div>
	<div class="control-group">
		<label class="control-label" for="inputPassword">Katalaluan</label>
		<div class="controls">
			<input type="password" name="katalaluan" id="katalaluan" placeholder="Katalaluan" />
		</div>
	</div>
	<div class="control-group">
		<div class="controls">
		<table>
			<tr>
				<td>
					<input type="submit" class="btn btn-success" value="Masuk" />
				</td>
			</tr>
			<tr>
				<td>
					<a href="<?php echo base_url(); ?>index.php/main/daftar_admin">Pendaftaran Baru</a><br />
					<a href="<?php echo base_url(); ?>index.php/main/katalaluan_admin">Terlupa Katalaluan</a>
				</td>
			</tr>
		</table>
		</div>
	</div>
</form>