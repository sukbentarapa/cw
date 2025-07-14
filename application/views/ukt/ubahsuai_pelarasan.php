<div class="span10 offset1">
<?php $attributes = array('id' => '', 'class' => 'form-horizontal');
echo form_open_multipart('ukt/ubahsuai_pelarasan/'.$item->id_pbt.'/'.$item->id_kunci_kn, $attributes);
	echo $message;
	echo validation_errors('<div class="alert alert-error">', '</div>'); ?>
	<fieldset>		
		<div class="control-group">
			<label class="control-label" for="input01">Pihak Berkuasa Tempatan</label>
			<div class="controls">
				<input name="nama_jabatan" value="<?php echo $item->nama_jabatan; ?>" id="nama_jabatan" class="input span6" type="text" readonly='TRUE'>
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Tahun</label>
			<div class="controls">
				<input name="tahun" value="<?php echo $item->tahun; ?>" id="tahun" class="input span4" type="text" readonly='TRUE'>
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label">Jumlah Bayaran</label>
			<div class="controls">
				<input name="total" value="<?php echo $item->total; ?>" id="total" class="input span4" type="text" readonly='TRUE'>
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Tarikh Kunci</label>
			<div class="controls">
					<input name="tarikh_kunci" value="<?php echo $item->tarikh_kunci; ?>" id="tarikh_kunci" class="input span4" type="text" readonly='TRUE'>
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Pelarasan Tambah</label>
			<div class="controls">
			<?php if(($item->laras_tambah) >'1'){
				?>
					<input name="laras_tambah" value="<?php echo $item->laras_tambah; ?>" id="laras_tambah" class="input span4" type="text">
			<?php 
			}else{
			?>
				<input name="laras_tambah" value="0" id="laras_tambah" class="input span4" type="text">	
			<?php
			}
			?>
			
			
			
				
			</div>
		</div>

		<div class="control-group">
			<label class="control-label" for="input01">Pelarasan Tolak</label>
			<div class="controls">
			<?php if(($item->laras_tolak) >'1'){
				?>
				<input name="laras_tolak" value="<?php echo $item->laras_tolak; ?>" id="laras_tolak" class="input span4" type="text">
			<?php 
			}else{
			?>	
				<input name="laras_tolak" value="0" id="laras_tolak" class="input span4" type="text">
			<?php
			}
			?>	
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Jumlah Selepas Pelarasan</label>
			<div class="controls">
					
					<input type="text" name="total_laras" value="<?php echo $item->total_laras; ?>" id="total_laras" readonly />
			</div>
		</div>

		

		
		<div class="control-group">
			<label class="control-label" for="input01">Catatan Pelarasan</label>
			<div class="controls">
				<textarea name="catatan_laras" value="<?php echo $item->catatan_laras; ?>" id="catatan_laras" rows="8" cols="50" class="input span5" type="text"><?php echo $item->catatan_laras; ?></textarea>
			</div>
		</div>

		<div class="control-group">
			<label class="control-label" for="input01">Lampiran</label>
			<div class="controls">
				<input type="file" name="userfile" size="20" />
				<input type="hidden" name="no_upload" value="<?php echo $item->lampiran; ?>" id="no_upload" readonly />	
					<a title="MUATNAIK" href="<?php echo base_url(); ?>./lampiran/<?php echo $item->lampiran; ?>"><?php echo $item->lampiran; ?></a>
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Dikunci Oleh</label>
			<div class="controls">
				<input name="lock_by_name" value="<?php echo $item->lock_by_name; ?>" id="lock_by_name" class="input span4" type="text" readonly='TRUE'>
				No Ic: <input name="lock_by_ic" value="<?php echo $item->lock_by_ic; ?>" id="lock_by_ic" class="input span4" type="text" readonly='TRUE'>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="input01">Disemak Oleh</label>
			<div class="controls">
				<input name="semak_ukt_nama" value="<?php echo $item->semak_ukt_nama; ?>" id="semak_ukt_nama" class="input span4" type="text" readonly='TRUE'>
				No Ic: <input name="semak_ukt_ic" value="<?php echo $item->semak_ukt_ic; ?>" id="semak_ukt_ic" class="input span4" type="text" readonly='TRUE'>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label"></label>
			<!-- Button -->
			<div class="controls">
				<input type="submit" name="mysubmit" class="btn btn-success" value="Ubahsuai" />
				<a class="btn btn-primary" href="<?php echo base_url(); ?>index.php/ukt/senarai_cetak_penyata_ukt">Kembali</a>
			</div>
		</div>

	</fieldset>
</form>
</div>

<script>

$(document).ready(function() {
    //this calculates values automatically 
    sum();
    $("#laras_tambah, #laras_tolak").on("change keydown keypress keyup mousedown click mouseup", function() {
        sum();
    });
});

function sum() {
			 var total = document.getElementById('total').value;
            var laras_tambah = document.getElementById('laras_tambah').value;
			 var total_laras = document.getElementById('total_laras').value;
            var laras_tolak = document.getElementById('laras_tolak').value;
			var result = parseInt(total)+parseInt(laras_tambah) - parseInt(laras_tolak);
			//var result1 = parseInt(num2) - parseInt(num1);
            if (!isNaN(result)) {
                document.getElementById('total_laras').value = result;
				//document.getElementById('subt').value = result1;
            }
        }

</script>