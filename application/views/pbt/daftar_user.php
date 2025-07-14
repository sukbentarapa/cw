<div class="span10 offset1">	
	<?php $attributes = array('id' => '', 'class' => 'form-horizontal');
	echo form_open('pbt/daftar_user' , $attributes);
		echo $message;
		echo validation_errors('<div class="alert alert-error">', '</div>'); ?>
		<fieldset>
			<div class="control-group">
				<label class="control-label" for="input01">No Lesen</label>
				<div class="controls">
					<input name="no_lesen" value="<?php echo set_value('no_lesen'); ?>" id="no_lesen" class="input span3" type="text">
					<span class="help-inline" style="color:red">*</span>
				</div>
			</div>
			
			<div class="control-group">
				<label class="control-label" for="input01">Majlis</label>
				<div class="controls">
					<select class="input span6" name="jabatan" id="jabatan">
						<option value="">Pilih Majlis</option>
						<?php foreach($deparments as $d): ?>
						<option value="<?php echo $d->id; ?>"><?php echo $d->nama_jabatan; ?></option>
						<?php endforeach; ?>
					</select>
					<span class="help-inline" style="color:red">*</span>
				</div>
			</div>
			
			<div class="control-group">
				<label class="control-label" for="input01">Kategori Hotel</label>
				<div class="controls">
					<select class="input span6" name="kat_hotel" id="kat_hotel">
						<option value="">Pilih Kategori Hotel</option>
						<?php foreach($kat_hotel as $kat): ?>
						<option value="<?php echo $kat->id_kat; ?>"><?php echo $kat->nama_kategori; ?></option>
						<?php endforeach; ?>
					</select>
					<span class="help-inline" style="color:red">*</span>
				</div>
			</div>



			<div class="control-group">
				<label class="control-label" for="input01">No Syarikat / No Kad Pengenalan</label>
				<div class="controls">
					<input name="no_ic" value="<?php echo set_value('no_ic'); ?>" id="no_ic" class="input span4" type="text">
					<span class="help-inline" style="color:red">*</span>
				</div>
			</div>
			
			<div class="control-group">
				<label class="control-label" for="input01">Nama Pemegang Lesen</label>
				<div class="controls">
					<input name="nama_pemegang_hotel" value="<?php echo set_value('nama_pemegang_hotel'); ?>" id="nama_pemegang_hotel" class="input span4" type="text">
					<span class="help-inline" style="color:red">*</span>
				</div>
			</div>
			
			<div class="control-group">
				<label class="control-label" for="input01">Nama Hotel</label>
				<div class="controls">
					<input name="nama_hotel" value="<?php echo set_value('nama_hotel'); ?>" id="nama_hotel" class="input span6" type="text">
				<span class="help-inline" style="color:red">*</span>
</div>
			</div>
			
			<div class="control-group">
				<label class="control-label" for="input01">Alamat Pemegang Lesen</label>
				<div class="controls">
					<textarea class="span6" rows="2" id="alamat_lesen" name="alamat_lesen" ><?php echo set_value('alamat_lesen'); ?></textarea>
					<span class="help-inline" style="color:red">*</span>
				</div>
			</div>
			
			<div class="control-group">
				<label class="control-label" for="input01">Alamat Harta</label>
				<div class="controls">
					<textarea class="span6" rows="2" id="alamat_harta" name="alamat_harta" ><?php echo set_value('alamat_harta'); ?></textarea>
					<span class="help-inline" style="color:red">*</span>
				</div>
			</div>
			
			<div class="control-group">
				<label class="control-label" for="input01">No Telefon</label>
				<div class="controls">
					<input name="no_telefon" value="<?php echo set_value('no_telefon'); ?>" id="no_telefon" class="input span3" type="text">
				</div>
			</div>
			
			<div class="control-group">
				<label class="control-label" for="input01">Emel</label>
				<div class="controls">
					<input name="emel" value="<?php echo set_value('emel'); ?>" id="emel" class="input span5" type="text">
					<span class="help-inline" style="color:red">*</span>
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="input01">Tarikh Daftar</label>
				<div class="controls">
					<input name="tarikh_daftar" value="<?php echo set_value('tarikh_daftar'); ?>" id="tarikh_daftar" class="input span5" type="text">
					<span class="help-inline" style="color:red">*</span>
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


<script type="text/javascript">
$(document).ready(function(){
		$( "#tarikh_daftar" ).datepicker({ 
dateFormat: 'yy-mm-dd',
  changeMonth: true,
      changeYear: true
 });
	$( '#alertMessage' ).dialog({
        autoOpen: false,
        buttons: {
            'Ok': function() {
                $( this ).dialog( 'close' );
			}
        }
    });
});
</script>