<?php $attributes = array('name' => 'form1','id' => '', 'class' => 'form-inline');
echo form_open('pbt/kunci_resit_pbt' , $attributes);
	if(isset($form1_errors)) echo $form1_errors; ?>
	<label>Hotel</label>
	<select class="input span4" name="hotel" id="hotel">
		<option value="">Pilih Hotel</option>
		<?php
		foreach($hotels as $hotel):
			?>
			<option value="<?php echo $hotel->id; ?>" <?php if(isset($cbx_hotel) AND $cbx_hotel == $hotel->id){ echo "selected"; } ?>><?php echo $hotel->nama_hotel; ?></option>
			<?php
		endforeach;
		?>
	</select>
	<label style="margin-left:28px;">Bulan</label>
	<select class="input span2" name="bulan" id="bulan">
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
	<label style="margin-left:28px;">Tahun</label>
	<select class="input span2" name="tahun" id="tahun">
		<option value="">Pilih Tahun</option>
		<option value="2013" <?php if(isset($tahun) AND $tahun == 2013){ echo "selected"; } ?>>2013</option>
		<option value="2014" <?php if(isset($tahun) AND $tahun == 2014){ echo "selected"; } ?>>2014</option>
		<option value="2015" <?php if(isset($tahun) AND $tahun == 2015){ echo "selected"; } ?>>2015</option>
	</select>
	<input type="submit" name="btn_carian" class="btn btn-success" value="Cari" />
</form>
<?php
if(isset($detail_hotel)){
	$count = count($detail_bil);
	if($count > 0){
	    ?>
		<div id="form_kunci_resit_pbt">
		<form class="form-horizontal" action="" method="post">
		<?php
		if(isset($form2_errors)) echo $form2_errors ?>
			<div class="control-group">
				<label class="control-label">Nama Hotel</label>
				<div class="controls">
					<input name="nama_hotel" id="nama_hotel" class="input span6" value="<?php echo $detail_hotel->nama_hotel; ?>" type="text" readonly="true">
					<input type="hidden" name="id_bil" id="id_bil" value="<?php echo $detail_bil->id; ?>" />
					<input type="hidden" name="jumlah_bil" id="jumlah_bil" value="<?php echo $detail_bil->jumlah; ?>" />
				</div>
			</div>
			
			<div class="control-group">
				<label class="control-label">Bulan</label>
				<div class="controls">
					<input name="bulan1" id="bulan1" class="input span1" value="<?php echo $detail_bil->bulan; ?>" type="text" readonly="true">
				</div>
			</div>
			
			<div class="control-group">
				<label class="control-label">Tahun</label>
				<div class="controls">
					<input name="tahun1" id="tahun1" class="input span1" value="<?php echo $detail_bil->tahun; ?>" type="text" readonly="true">
				</div>
			</div>
			
			<div class="control-group">
				<label class="control-label">Tarikh Pembayaran</label>
				<div class="controls">
					<input name="tarikh_pembayaran" id="tarikh_pembayaran" class="input span2" type="text">
				</div>
			</div>
			
			<div class="control-group">
				<label class="control-label">Jumlah Pembayaran</label>
				<div class="controls">
					<input name="jumlah_pembayaran" id="jumlah_pembayaran" class="input span2" type="text">
				</div>
			</div>
			
			<div class="control-group">
				<label class="control-label">No Resit</label>
				<div class="controls">
					<input name="no_resit" id="no_resit" class="input span3" type="text">
				</div>
			</div>
			
			<div class="control-group">
				 <label class="checkbox">
					<input type="checkbox" name="pengakuan" id="pengakuan" value="yes"> 
					"Saya mengaku segala maklumat diatas adalah benar"
				</label>
			</div>
			
			<div class="control-group">
				<label class="control-label"></label>
				<!-- Button -->
				<div class="controls">
					<input type="submit" name="btn_kunci_pbt" id="btn_kunci_pbt" class="btn btn-success" value="Hantar" />
				</div>
			</div>
		</form>
		</div>
	<?php
	}else{
		?>
		<div class="alert">
			Pengusaha belum kunci bil bagi bulan dan tahun tersebut
		</div>
		<?php
	}
}
?>
<div id="alertMessage" title="Alert"><p></p></div>
<div id="successMessage" title="Message"><p></p></div>
<script type="text/javascript">
$(document).ready(function(){
	$( "#tarikh_pembayaran" ).datepicker({ dateFormat: 'yy-mm-dd' });
	
	$( '#alertMessage' ).dialog({
        autoOpen: false,
        buttons: {
            'Ok': function() {
                $( this ).dialog( 'close' );
			}
        }
    });  
	
	$( '#successMessage' ).dialog({
        autoOpen: false,
        buttons: {
            'Ok': function() {
                $( this ).dialog( 'close' );
			}
        }
    }); 
	
	$('#btn_kunci_pbt').on("click", function() {
		if (!$("#pengakuan").is(":checked")) {
			$( '#alertMessage > p' ).html( 'Sila bersetuju pengakuan' );
			$( '#alertMessage' ).dialog( 'open' );
		} else {
			// alert('Checked');
			var tarikh_pembayaran = $('#tarikh_pembayaran');
			var jumlah_pembayaran = $('#jumlah_pembayaran');
			var no_resit = $('#no_resit');
			if ((tarikh_pembayaran.val().length < 1) || (no_resit.val().length < 1) || (jumlah_pembayaran.val().length < 1)) {
				$( '#alertMessage > p' ).html( 'Sila isikan maklumat' );
				$( '#alertMessage' ).dialog( 'open' );
			} else {
				$.ajax({
					url: '<?php echo base_url(); ?>index.php/pbt/add_kunci_pbt',
					type: 'POST',
					dataType: 'json',
					data: $('#form_kunci_resit_pbt form').serialize(),
					success: function( response ){
						$( '#successMessage > p' ).html( response );
						$( '#successMessage' ).dialog( 'open' );
					},
					async: false
				})
			}
		}
		return false;
	});
});
</script>