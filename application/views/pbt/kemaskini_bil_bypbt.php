<div class="span10 offset1">
	<?php $attributes = array('name' => 'isytihar_bil','id' => '', 'class' => 'form-horizontal', 'role' => 'form');
	echo form_open('pbt/kemaskini_bil' , $attributes);
	?>
		<div class="control-group">
			<?php if(isset($form1_errors)) echo $form1_errors; ?>
		</div>
		<div class="control-group">
			<label class="control-label">No. Lesen</label>
			<div class="controls">
				<input type="text" class="input span3" id="no_lesen" name="no_lesen" placeholder="No Lesen" value="<?php if(isset($hotel)){ echo $hotel->no_lesen; } ?>">
				<input type="submit" name="btn_cari" class="btn btn-info" value="Cari Hotel"> 
			</div>
		</div>
		<div class="control-group">
			<label class="control-label">Nama Hotel</label>
			<div class="controls">
				<input type="hidden" id="id_hotel" name="id_hotel" value="<?php if(isset($hotel)){ echo $hotel->id; } ?>">
				<input type="text" class="input span6" id="nama_hotel" name="nama_hotel" placeholder="Nama Hotel" readonly="TRUE" value="<?php if(isset($hotel)){ echo $hotel->nama_hotel; } ?>">
			</div>
		</div>
		<div class="control-group">
			<label class="control-label">Nama Pemegang Lesen</label>
			<div class="controls">
				<input type="text" class="input span6" id="nama_lesen" name="nama_lesen" placeholder="Nama Pemegang" readonly="TRUE" value="<?php if(isset($hotel)){ echo $hotel->nama_pemegang; } ?>">
			</div>
		</div>
		<div class="control-group">
			<label class="control-label">No Kad Pengenalan/No Syarikat</label>
			<div class="controls">
				<input type="text" class="input span3" id="no_syarikat" name="no_syarikat" placeholder="No Kad Pengenalan" readonly="TRUE" value="<?php if(isset($hotel)){ echo $hotel->noic_nosyarikat; } ?>">
			</div>
		</div>
		<hr/>
		<div class="control-group">
			<label class="control-label">Tahun</label>
			<div class="controls">
				<select class="input span3" name="tahun" id="tahun">
					<option value="">Pilih Tahun</option>
					<?php
								foreach($tahuns as $tahun1):
								?>
								
								<option value="<?php echo $tahun1->tahun; ?>" <?php if(isset($tahun) AND $tahun == $tahun1->tahun){ echo "selected"; } ?>><?php echo $tahun1->tahun; ?></option>
								<?php
								endforeach;
								?>
				</select>
				<input type="hidden" name="tahun1" id="tahun1" value="<?php if(isset($tahun)){ echo $tahun; } ?>">
			</div>
		</div>
		<div class="control-group">
			<label class="control-label">Pilih Bulan</label>
			<div class="controls">
				<select class="input span4" name="bulan" id="bulan">
					<option value="">Pilih Bulan</option>
					<option value="1" <?php if(isset($bulan) AND $bulan == 1){ echo "selected"; } ?>>Januari</option>
					<option value="2" <?php if(isset($bulan) AND $bulan == 2){ echo "selected"; } ?>>Februari</option>
					<option value="3" <?php if(isset($bulan) AND $bulan == 3){ echo "selected"; } ?>>Mac</option>
					<option value="4" <?php if(isset($bulan) AND $bulan == 4){ echo "selected"; } ?>>April</option>
					<option value="5" <?php if(isset($bulan) AND $bulan == 5){ echo "selected"; } ?>>Mei</option>
					<option value="6" <?php if(isset($bulan) AND $bulan == 6){ echo "selected"; } ?>>Jun</option>
					<option value="7" <?php if(isset($bulan) AND $bulan == 7){ echo "selected"; } ?>>Julai</option>
					<option value="8" <?php if(isset($bulan) AND $bulan == 8){ echo "selected"; } ?>>Ogos</option>
					<option value="9" <?php if(isset($bulan) AND $bulan == 9){ echo "selected"; } ?>>September</option>
					<option value="10" <?php if(isset($bulan) AND $bulan == 10){ echo "selected"; } ?>>Oktober</option>
					<option value="11" <?php if(isset($bulan) AND $bulan == 11){ echo "selected"; } ?>>November</option>
					<option value="12" <?php if(isset($bulan) AND $bulan == 12){ echo "selected"; } ?>>Disember</option>
				</select>
				<input type="hidden" name="bulan1" id="bulan1" value="<?php if(isset($bulan)){ echo $bulan; } ?>">
				<input type="submit" name="btn_cari_bayaran" class="btn btn-info" value="Cari Bayaran"> 
			</div>
		</div>

			<!-- new -->
		<div class="control-group">
			<label class="control-label">Kadar Caj</label>
			<div class="controls">
				<input type="text" class="input span3" id="kadar_caj" name="kadar_caj" placeholder="Kadar Caj" readonly="TRUE" value="<?php if($tahun <= 2024){ echo '2.00'; } else if (isset($hotel) && ($tahun > 2024)) {echo $hotel->kadar_caj;} ?>">
			</div>
		</div>

		<div class="control-group">
			<label class="control-label">Bilik Yang Boleh Disewakan / Dihuni</label>
			<div class="controls">
			<input type="text" class="input span2" id="bilik" name="bilik" value="<?php if(isset($hotel)){ echo $hotel->bil_bilik; } ?>">
			</div>
		</div>

		<div class="control-group">
			<label class="control-label">Bilik Disewakan / Dihuni</label>
			<div class="controls">
				<input type="text" class="input span2" id="bil_disewa" name="bil_disewa" placeholder="Bilik Disewa" value="<?php if(isset($bayaran)){ echo $bayaran->jum_disewa; } ?>" onkeypress="return isNumberKey(event)"/>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label">House Use Room</label>
			<div class="controls">
				<input type="text" class="input span2" id="house" name="house" placeholder="House Use Room" value="<?php if(isset($bayaran)){ echo $bayaran->house; } ?>" onkeypress="return isNumberKey(event)"/>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label">Complimentary Room</label>
			<div class="controls">
				<input type="text" class="input span2" id="compli" name="compli" placeholder="Complimentary Room" value="<?php if(isset($bayaran)){ echo $bayaran->compli; } ?>" onkeypress="return isNumberKey(event)"/>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label">Jumlah Bilik Dikenakan Caj Warisan</label>
			<div class="controls">
				<input type="text" class="input span3" id="jum_bilik" name="jum_bilik" placeholder="Jumlah Bilik" readonly="TRUE" value="<?php if(isset($bayaran)){ echo $bayaran->jumlah_bilik; } ?>"/>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label">Jumlah Bayaran</label>
			<div class="controls">
				<input type="text" class="input span3" id="jum_bayaran" name="jum_bayaran" placeholder="Jumlah Bayaran" readonly="TRUE" value="<?php if(isset($bayaran)){ echo number_format($bayaran->jumlah,2); } ?>"/>
			</div>
		</div>
			
			<div class="controls">
				<input type="hidden" class="input span3" id="id" name="id" placeholder="id bayaran" readonly="TRUE" value="<?php if(isset($bayaran)){ echo $bayaran->id; } ?>"/>
			</div>
	
		<div class="control-group">
			<label class="control-label"></label>
			<div class="controls">
				<input type="submit" name="btn_submit" class="btn btn-primary" value="Simpan"> 
				<?php 
				if(isset($hotel)){
					if(isset($bayaran)){
					?>
					<a href="<?php echo base_url(); ?>index.php/pbt/cetak_bil/<?php echo $bayaran->id; ?>/<?php echo $hotel->id; ?>" class="btn btn-success">Cetak</a>
					<?php
					}
				}
				?>
				
			</div>
		</div>
	</form>
</div>

<script type="text/javascript">
$(document).ready(function(){
	$('#bil_disewa').change(function (){
		darab();
	}); 

	$('#house').change(function (){
		darab();
	}); 

	$('#compli').change(function (){
		darab();
	}); 
	
	function darab(){
		var disewa = $('#bil_disewa').val();
		var house = $('#house').val();
		var compli = $('#compli').val();
		var kadar_caj = $('#kadar_caj').val();
		
		if(disewa == '' || house == '' || compli == ''){
			
		}else{
			var jumlah_caj = (disewa - house - compli);
			$('#jum_bilik').val(jumlah_caj);
			var total = jumlah_caj * kadar_caj;
			$('#jum_bayaran').val(total);

		}
	}
});
</script>
