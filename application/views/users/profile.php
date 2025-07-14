<div class="span10 offset1">
<?php $attributes = array('id' => '', 'class' => 'form-horizontal');
echo form_open('hotel/profile' , $attributes);
	echo $message;
	echo validation_errors('<div class="alert alert-error">', '</div>'); ?>
	<fieldset>
		<div class="control-group">
			<label class="control-label">No Lesen</label>
			<div class="controls">
				<input name="no_lesen" value="<?php echo $item->no_lesen; ?>" id="no_lesen" class="input span3" type="text" readonly="TRUE">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label">PBT</label>
			<div class="controls">
				<?php 
				foreach($deparments as $d): 
					if($d->id == $item->id_pbt){
					?>
					<input type="text" class="input span7" name="nama_jabatan" value="<?php echo $d->nama_jabatan; ?>" readonly="TRUE"/>
					<input type="hidden" name="jabatan" id="jabatan" readonly="TRUE" value="<?php echo $d->id; ?>" />
					<?php
					}	
				endforeach; 
				?>
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label">No Kad Pengenalan / No Syarikat</label>
			<div class="controls">
				<input name="no_ic" readonly="TRUE" value="<?php echo $item->noic_nosyarikat; ?>" id="no_ic" class="input span4" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label">Nama Pemegang Lesen</label>
			<div class="controls">
				<input name="nama_pemegang_hotel" readonly="TRUE" value="<?php echo $item->nama_pemegang; ?>" id="nama_pemegang_hotel" class="input span4" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label">Nama Hotel</label>
			<div class="controls">
				<input name="nama_hotel" readonly="TRUE" value="<?php echo $item->nama_hotel; ?>" id="nama_hotel" class="input span4" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label">Alamat Pemegang Lesen</label>
			<div class="controls">
				<textarea class="span6" rows="2" id="alamat_lesen" name="alamat_lesen" ><?php echo $item->alamat_lesen; ?></textarea>
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label">Alamat Harta</label>
			<div class="controls">
				<textarea class="span6" rows="2" id="alamat_harta" name="alamat_harta" ><?php echo $item->alamat_harta; ?></textarea>
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label">No Telefon</label>
			<div class="controls">
				<input name="no_telefon" value="<?php echo $item->no_telefon; ?>" id="no_telefon" class="input span2" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label">Emel</label>
			<div class="controls">
				<input name="emel" value="<?php echo $item->emel; ?>" id="emel" class="input span4" type="text">
			</div>
		</div>

		<div class="control-group">
			<label class="control-label"></label>
			<!-- Button -->
			<div class="controls">
				<input type="submit" name="mysubmit" class="btn btn-success" value="Hantar" />
				<a href="<?php echo base_url(); ?>index.php/hotel/ubahsuai_katalaluan">Ubahsuai Katalaluan</a>
			</div>
		</div>

	</fieldset>
</form>
</div>