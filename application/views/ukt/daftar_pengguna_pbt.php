<div class="span10 offset1">
<?php $attributes = array('id' => '', 'class' => 'form-horizontal');
echo form_open('ukt/daftar_pengguna_pbt' , $attributes);
	echo $message;
	echo validation_errors('<div class="alert alert-error">', '</div>'); ?>
	<fieldset>		
		<div class="control-group">
			<label class="control-label" for="input01">No Kad Pengenalan</label>
			<div class="controls">
				<input name="noic" value="<?php echo set_value('noic'); ?>" id="noic" class="input span3" type="text" onkeypress="return isNumberKey(event)" maxlength="12">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Nama</label>
			<div class="controls">
				<input name="nama" value="<?php echo set_value('nama'); ?>" id="nama" class="input span6" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label">Peranan</label>
			<div class="controls">
				<select name="status" id="status" class="input span3">
					<option value="">Sila Pilih</option>
					<option value="penyedia">Penyedia</option>
					<option value="pengesah">Pengesah PBT</option>
					<option value="penyelia">Penyelia</option>
					<option value="admin">Admin UKT</option>
				</select>
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Jabatan</label>
			<div class="controls">
				<select name="jabatan" id="jabatan" class="input span3">
					<option value="">Sila Pilih</option>
					<?php foreach($deparments as $d): ?>
						<option value="<?php echo $d->id; ?>"><?php echo $d->nama_jabatan; ?></option>
					<?php endforeach;?>
				</select>
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Jawatan</label>
			<div class="controls">
				<input name="jawatan" value="<?php echo set_value('jawatan'); ?>" id="jawatan" class="input span7" type="text">
			</div>
		</div>

		<div class="control-group">
			<label class="control-label" for="input01">No. Telefon Pejabat</label>
			<div class="controls">
				<input name="no_pejabat" value="<?php echo set_value('no_pejabat'); ?>" id="no_pejabat" class="input span2" type="text" onkeypress="return isNumberKey(event)">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">No. Telefon Bimbit</label>
			<div class="controls">
				<input name="no_bimbit" value="<?php echo set_value('no_bimbit'); ?>" id="no_bimbit" class="input span2" type="text" onkeypress="return isNumberKey(event)">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Email</label>
			<div class="controls">
				<input name="emel" value="<?php echo set_value('emel'); ?>" id="emel" class="input span4" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Katalaluan</label>
			<div class="controls">
				<input name="psw" class="input span3" type="password">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Pengesahan Katalaluan</label>
			<div class="controls">
				<input name="psw1" class="input span3" type="password">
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
</div>