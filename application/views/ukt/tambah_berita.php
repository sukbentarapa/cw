<?php $attributes = array('id' => '', 'class' => 'form-horizontal');
echo form_open('ukt/tambah_berita' , $attributes);
	echo $message;
	echo validation_errors('<div class="alert alert-error">', '</div>'); ?>
	<fieldset>				
		<div class="control-group">
			<label class="control-label" for="input01">Catatan Pengumuman</label>
			<div class="controls">
				<textarea name="catatan" value="<?php echo set_value('catatan'); ?>" id="catatan" class="input span6" type="text"> </textarea>
			</div>
		</div>
		
		<div class="control-group" hidden>
			<label class="control-label" for="input01">Status</label>
				<div class="controls">
					<input type="text" name="status" id="status" value="1" />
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

	<hr>
	
	<div class="container">
	  <table class="table" width="100px;">
		<thead>
		  <tr>
			<th>Bil</th>
			<th>Catatan</th>
			<th>Status</th>
			<th>Proses</th>
		  </tr>
		</thead>
		<tbody>
		<?php
			$bil = 1;
			foreach($item as $h):
			?>
		  <tr>
			<td width="5;"><?php echo $bil; $bil++; ?></td>
			<td width="80px;"><?php echo $h->berita; ?></td>
			<td width="10px;"><?php if($h->status=="1"){echo "Aktif";} else if ($h->status=="2"){echo "Tidak Aktif";} ?></td>
			<td width="5px;">	<a style="font-size:11px;padding:1px 3px;"  class="btn btn-info" href="<?php echo base_url(); ?>index.php/ukt/ubahsuai_berita/<?php echo $h->id; ?>">Ubahsuai</a>
</td>
		  </tr>
		 
		  <?php
			endforeach;
		?>
		</tbody>
  </table>
</div>
