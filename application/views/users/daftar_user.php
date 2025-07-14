<div id="footer">
	<div class="container">
		<div class="row">
			<div class="span10 offset1" style="background-color:#FFFFFF;padding-top:31px;">
				
					<?php $attributes = array('id' => '', 'class' => 'form-horizontal');
					echo form_open('main/daftar_user' , $attributes);
						echo $message;
						echo validation_errors('<div class="alert alert-error">', '</div>'); ?>
						<fieldset>
							<div class="control-group">
								<label class="control-label" style="width:280px;">No Lesen :</label>
								<div class="controls" style="margin-left:300px;">
									<input name="no_lesen" value="<?php echo set_value('no_lesen'); ?>" id="no_lesen" class="input span3" type="text">
									<span class="help-inline" style="color:red">*</span>
								</div>
							</div>
							
							<div class="control-group">
								<label class="control-label" style="width:280px;">Majlis :</label>
								<div class="controls" style="margin-left:300px;">
									<select class="input span4" name="jabatan" id="jabatan">
										<option value="">Pilih Majlis :</option>
										<?php foreach($deparments as $d): ?>
										<option value="<?php echo $d->id; ?>"><?php echo $d->nama_jabatan; ?></option>
										<?php endforeach; ?>
									</select>
									<span class="help-inline" style="color:red">*</span>
								</div>
							</div>
							
							<div class="control-group">
								<label class="control-label" style="width:280px;">No Syarikat / No Kad Pengenalan :</label>
								<div class="controls" style="margin-left:300px;">
									<input name="no_ic" value="<?php echo set_value('no_ic'); ?>" id="no_ic" class="input span4" type="text">
									<span class="help-inline" style="color:red">*</span>
								</div>
							</div>
							
							<div class="control-group">
								<label class="control-label" style="width:280px;">Nama Pemegang Lesen :</label>
								<div class="controls" style="margin-left:300px;">
									<input name="nama_pemegang_hotel" value="<?php echo set_value('nama_pemegang_hotel'); ?>" id="nama_pemegang_hotel" class="input span4" type="text">
									<span class="help-inline" style="color:red">*</span>
								</div>
							</div>
							
							<div class="control-group">
								<label class="control-label" style="width:280px;">Nama Hotel :</label>
								<div class="controls" style="margin-left:300px;">
									<input name="nama_hotel" value="<?php echo set_value('nama_hotel'); ?>" id="nama_hotel" class="input span4" type="text">
								</div>
							</div>
							
							<div class="control-group">
								<label class="control-label" style="width:280px;">Alamat Pemegang Lesen :</label>
								<div class="controls" style="margin-left:300px;">
									<textarea class="span4" rows="2" id="alamat_lesen" name="alamat_lesen" ><?php echo set_value('alamat_lesen'); ?></textarea>
									<span class="help-inline" style="color:red">*</span>
								</div>
							</div>
							
							<div class="control-group">
								<label class="control-label" style="width:280px;">Alamat Harta :</label>
								<div class="controls" style="margin-left:300px;">
									<textarea class="span4" rows="2" id="alamat_harta" name="alamat_harta" ><?php echo set_value('alamat_harta'); ?></textarea>
									<span class="help-inline" style="color:red">*</span>
								</div>
							</div>
							
							<div class="control-group">
								<label class="control-label" style="width:280px;">No Telefon :</label>
								<div class="controls" style="margin-left:300px;">
									<input name="no_telefon" value="<?php echo set_value('no_telefon'); ?>" id="no_telefon" class="input span2" type="text" onkeypress="return isNumberKey(event)">
									<span class="help-inline" style="color:red">*</span>
								</div>
							</div>
							
							<div class="control-group">
								<label class="control-label" style="width:280px;">Emel :</label>
								<div class="controls" style="margin-left:300px;">
									<input name="emel" value="<?php echo set_value('emel'); ?>" id="emel" class="input span4" type="text">
									<span class="help-inline" style="color:red">*</span>
								</div>
							</div>

							<div class="control-group">
								<label class="control-label" style="width:280px;"></label>
								<!-- Button -->
								<div class="controls" style="margin-left:300px;">
									<input type="submit" class="btn btn-success" value="Hantar" />
								</div>
							</div>

						</fieldset>
					</form>

			</div>
		</div>	
	</div>
</div>