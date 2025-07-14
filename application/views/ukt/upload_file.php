<div class="span12">	
	<?php 
	// $attributes = array('name' => 'form1','id' => '', 'class' => 'form-inline');
	echo form_open_multipart('ukt/upload_csv');
	?>
	<?php
	if(isset($status)){
		echo $status;
	}
	
	?>
	<table class="table table-bordered table-striped" style="font-size:13px;">
		<thead>
			<tr>
				<th>Agensi</th>
				<th>File</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td>MBMB</td>
				<td>
					<input type="file" name="userfile[]" size="20" />
				</td>
			</tr>
			<tr>
				<td>MPHTJ</td>
				<td><input type="file" name="userfile[]" size="20" /></td>
			</tr>
			<tr>
				<td>MPJ</td>
				<td><input type="file" name="userfile[]" size="20" /></td>
			</tr>
			<tr>
				<td>MPAG</td>
				<td><input type="file" name="userfile[]" size="20" /></td>
			</tr>
		</tbody>
		
	</table>
	<input type="submit" name="btn_upload" class="btn btn-success" value="Upload" />
	</form>
	
</div>


