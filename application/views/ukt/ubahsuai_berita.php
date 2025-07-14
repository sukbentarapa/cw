<?php $attributes = array('id' => '', 'class' => 'form-horizontal');

echo form_open('ukt/ubahsuai_berita'/$id, $attributes);

	echo $message;

	echo validation_errors('<div class="alert alert-error">', '</div>'); ?>

	<fieldset>				

		<?php

			foreach($item as $h):

		?>

		<div class="control-group">

			<label class="control-label" for="input01">Catatan Pengumuman</label>

			<div class="controls">

				<input type="text" name="catatan" value="<?php echo $h->berita; ?>" id="catatan" class="input span8">

			</div>

		</div>

		

		<div class="control-group">

			<label class="control-label" for="input01">Status</label>

				<div class="controls">

					<select name="status" id="status">

						<option value="<?php echo $h->status; ?>"> <?php if ($h->status == "1"){echo "Aktif";} else if ($h->status == "2"){echo "Tidak Aktif";} ?>  </option>

						<option> Sila Pilih </option>

						<option value ="1"> Aktif </option>

						<option value ="2"> Tidak Aktif </option>

					</select>

				</div>

		</div>

		 <?php

			endforeach;

		?>

		<div class="control-group">

			<label class="control-label"></label>

			<!-- Button -->

			<div class="controls">

				<a href="<?php echo base_url(); ?>index.php/ukt/tambah_berita" class="btn btn-info">Kembali</a>

				<input type="submit" name="mysubmit" class="btn btn-success" value="Ubahsuai" />

				

			</div>

		</div>

		

	</fieldset>

		

</form>



	