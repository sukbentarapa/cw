<div class="span10 offset1">	
	<?php 
	$attributes = array('name' => 'form1','id' => '', 'class' => 'form-horizontal');
	echo form_open_multipart('pbt/muatnaik' , $attributes);
	?>
	
	<div class="control-group">
		<label class="control-label"></label>
		<div class="controls">
			<?php
			if(isset($error)){
				foreach($error as $er):
					echo $er;
				endforeach;
			}
			if(isset($status)){
				echo $status;
			}
			?>
		</div>
	</div>
	<div class="control-group">
		<label class="control-label"></label>
			<div class="controls">
				<table class="table table-bordered table-striped" style="font-size:13px;">
					<thead>
						<tr>
							<th>Fail</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><input type="file" name="userfile" size="20" /></td>
						</tr>
				</table>
			</div>
	</div>
	<div class="control-group">
		<label class="control-label"></label>
		<div class="controls">
			<input type="submit" name="btn_upload" class="btn btn-success" value="Upload" />
		</div>
	</div>
	</form>
</div>


