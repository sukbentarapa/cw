<div class="span8 offset2">	
	<?php $attributes = array('id' => '', 'class' => 'form-horizontal');
	echo form_open('ukt/ubahsuai_takwim/'.$item->id, $attributes);
		if(isset($form1_errors)) echo $form1_errors; ?>
		<fieldset>			
			<div class="control-group">
				<label class="control-label" style="width: 180px;">Tahun</label>
				<div class="controls" style="margin-left: 200px;">
					<select class="input span3" name="tahun" id="tahun">
						<option value="">Pilih Tahun</option>
						<option value="2013" <?php if($item->tahun == 2013){ echo "selected"; } ?>>2013</option>
						<option value="2014" <?php if($item->tahun == 2014){ echo "selected"; } ?>>2014</option>
						<option value="2015" <?php if($item->tahun == 2015){ echo "selected"; } ?>>2015</option>
						<option value="2016" <?php if($item->tahun == 2016){ echo "selected"; } ?>>2016</option>
					</select>
				</div>
			</div>
			
			<div class="control-group">
				<label class="control-label" style="width: 180px;">Bulan Kutipan</label>
				<div class="controls" style="margin-left: 200px;">
					<select class="input span4" name="bulan" id="bulan">
						<option value="">Pilih Bulan</option>
						<option value="1" <?php if($item->bulan == 1){ echo "selected"; } ?>>Januari</option>
						<option value="2" <?php if($item->bulan== 2){ echo "selected"; } ?>>Februari</option>
						<option value="3" <?php if($item->bulan== 3){ echo "selected"; } ?>>Mac</option>
						<option value="4" <?php if($item->bulan== 4){ echo "selected"; } ?>>April</option>
						<option value="5" <?php if($item->bulan== 5){ echo "selected"; } ?>>Mei</option>
						<option value="6" <?php if($item->bulan== 6){ echo "selected"; } ?>>Jun</option>
						<option value="7" <?php if($item->bulan== 7){ echo "selected"; } ?>>Julai</option>
						<option value="8" <?php if($item->bulan== 8){ echo "selected"; } ?>>Ogos</option>
						<option value="9" <?php if($item->bulan== 9){ echo "selected"; } ?>>September</option>
						<option value="10" <?php if($item->bulan== 10){ echo "selected"; } ?>>Oktober</option>
						<option value="11" <?php if($item->bulan== 11){ echo "selected"; } ?>>November</option>
						<option value="12" <?php if($item->bulan== 12){ echo "selected"; } ?>>Disember</option>
					</select>
				</div>
			</div>
			
			<div class="control-group">
				<label class="control-label" style="width: 180px;">Tarikh Akhir Bayaran Hotel</label>
				<div class="controls" style="margin-left: 200px;">
					<input type="text" name="tarikh_hotel" id="tarikh_hotel" value="<?php echo $item->tarikh_hotel; ?>" class="input" style="width:100px;"/>
				</div>
			</div>
			
			<div class="control-group">
				<label class="control-label" style="width: 180px;">Tarikh Akhir Bayaran PBT</label>
				<div class="controls" style="margin-left: 200px;">
					<input type="text" name="tarikh_pbt" id="tarikh_pbt" class="input" value="<?php echo $item->tarikh_pbt; ?>" style="width:100px;"/>
				</div>
			</div>
			
			<div class="control-group">
				<label class="control-label" style="width: 180px;"></label>
				<!-- Button -->
				<div class="controls" style="margin-left: 200px;">
					<input type="submit" name="mysubmit" class="btn btn-success" value="Ubahsuai" />
					<a href="<?php echo base_url(); ?>index.php/ukt/senarai_takwim" class="btn btn-info">Kembali</a>
				</div>
			</div>
		</fieldset>
	</form>
</div>
	
<script type="text/javascript">
$(document).ready(function(){

	$( "#tarikh_hotel" ).datepicker({ dateFormat: 'yy-mm-dd' });
	$( "#tarikh_pbt" ).datepicker({ dateFormat: 'yy-mm-dd' });

});
</script>