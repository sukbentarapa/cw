<div class="span10 offset1">
<?php $attributes = array('id' => '', 'class' => 'form-horizontal');
echo form_open('ukt/ubahsuai_pengguna/'.$item->id, $attributes);
	echo $message;
	echo validation_errors('<div class="alert alert-error">', '</div>'); ?>
	<fieldset>		
		<div class="control-group">
			<label class="control-label" for="input01">No Kad Pengenalan</label>
			<div class="controls">
				<input name="noic" value="<?php echo $item->noic; ?>" id="noic" class="input span3" type="text" readonly='TRUE'>
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Nama</label>
			<div class="controls">
				<input name="nama" value="<?php echo $item->nama; ?>" id="nama" class="input span6" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label">Status Pengguna</label>
			<div class="controls">
				<select name="status" id="status" class="input span3">
					<option value="">Sila Pilih</option>
					<option value="admin" <?php if($item->status == 'admin'){ echo "selected"; } ?>>Admin</option>
					<option value="user" <?php if($item->status == 'user'){ echo "selected"; } ?>>User</option>
				</select>
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Jabatan</label>
			<div class="controls">
				<select name="jabatan" id="jabatan" class="input span5">
					<option value="">Sila Pilih</option>
					<?php
					if($item->jenis == 'pbt'){
						foreach($pbts as $pbt): ?>
						<option value="<?php echo $pbt->id; ?>" <?php if($pbt->id == $item->id_jabatan){ echo "selected"; } ?>><?php echo $pbt->nama_jabatan; ?></option>
						<?php endforeach;
					}else{
					?>
					<?php foreach($deparments as $d): ?>
						<option value="<?php echo $d->id; ?>" <?php if($d->id == $item->id_jabatan){ echo "selected"; } ?>><?php echo $d->nama_jabatan; ?></option>
					<?php endforeach;
					}
					?>
				</select>
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Jawatan</label>
			<div class="controls">
				<input name="jawatan" value="<?php echo $item->id_jawatan; ?>" id="jawatan" class="input span7" type="text">
			</div>
		</div>

		<div class="control-group">
			<label class="control-label" for="input01">No. Telefon Pejabat</label>
			<div class="controls">
				<input name="no_pejabat" value="<?php echo $item->no_pejabat; ?>" id="no_pejabat" class="input span2" type="text" onkeypress="return isNumberKey(event)">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">No. Telefon Bimbit</label>
			<div class="controls">
				<input name="no_bimbit" value="<?php echo $item->no_bimbit; ?>" id="no_bimbit" class="input span2" type="text" onkeypress="return isNumberKey(event)">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Email</label>
			<div class="controls">
				<input name="emel" value="<?php echo $item->emel; ?>" id="emel" class="input span4" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Jawatan</label>
			<div class="controls">
				<select name="aktif" id="aftif" class="input span4">
					<option value="Ya" <?php if($item->aktif == "Ya"){ echo "selected"; } ?>>Aktif</option>
					<option value="Tidak" <?php if($item->aktif == "Tidak"){ echo "selected"; } ?>>Tidak Aktif</option>
				</select>
			</div>
		</div>

		<div class="control-group">
			<label class="control-label"></label>
			<!-- Button -->
			<div class="controls">
				<input type="submit" name="mysubmit" class="btn btn-success" value="Ubahsuai" />
				<a class="btn btn-primary" href="<?php echo base_url(); ?>index.php/ukt/senarai_pengguna">Kembali</a>
			</div>
		</div>

	</fieldset>
</form>
</div>