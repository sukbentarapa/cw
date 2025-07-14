<div id="footer">
	<div class="container">
		<div class="row">
			<div class="span12" style="background-color:#FFFFFF;padding-top:31px;">
				<?php $attributes = array('name' => 'katalaluan_user','id' => '', 'class' => 'form-horizontal offset2 span6', 'role' => 'form');
				echo form_open('main/katalaluan_user' , $attributes);
				?>
					<div class="control-group">
						<?php if(isset($form1_errors)) echo $form1_errors; ?>
					</div>
					
					<div class="control-group">
						<label class="control-label">No Lesen :</label>
						<div class="controls">
							<input type="text" class="input span3" id="no_lesen" name="no_lesen" placeholder="No Lesen">
						</div>
					</div>
					
					<div class="control-group">
						<label class="control-label">Masukkan Email :</label>
						<div class="controls">
							<input type="text" class="input span3" id="email" name="email" placeholder="Email">
						</div>
					</div>

					<div class="control-group">
						<label class="control-label"></label>
						<!-- Button -->
						<div class="controls">
							<input type="submit" name="mysubmit" class="btn btn-success" value="Hantar Katalaluan Baru" />
						</div>
					</div>
				</form>
			</div>
		</div>	
	</div>
</div>