<?php $attributes = array('id' => '', 'class' => 'form-horizontal');
echo form_open('pbt/kemaskini_hotel/'.$item->id, $attributes);
echo validation_errors('<div class="alert alert-error">', '</div>'); ?>
<div class="row-fluid">
	<div class="span12">
		<?php
			echo $message; 
		?>
	</div>
</div>
<div class="row-fluid">





	<div class="span6">

<div class="control-group">
		<label class="control-label" for="textarea">Kategori Hotel : </label>
		<div class="controls">
			<select name="kat_hotel" id="kat_hotel">
				<option value="">Sila Pilih Kategori</option>
				<?php foreach($kat_hotel as $kat): 
					if($kat->id_kat == $item->kat_hotel){
					?>
					<option selected="selected" value="<?php echo $kat->id_kat; ?>"><?php echo $kat->nama_kategori; ?></option>
					<?php
					}else{
					?>
					<option value="<?php echo $kat->id_kat; ?>"><?php echo $kat->nama_kategori; ?></option>
					<?php
					}
				endforeach;
				?>
			</select>
		</div>	
		</div>

		<div class="control-group">
			<label class="control-label" for="input01">Kadar Caj RM</label>
			<div class="controls">
				<input name="kadar_caj" id="kadar_caj" class="kadar_caj input span10" type="text">
			<!--<input name="no_lesen" value="<?php echo $item->no_lesen; ?>" id="no_lesen" class="input span6" readonly="true" type="text">!-->
	   </div>
	   </div>

		<div class="control-group">
			<label class="control-label" for="input01">No. Lesen</label>
			<div class="controls">
				<input name="no_lesen" value="<?php echo $item->no_lesen; ?>" id="no_lesen" class="input span10" type="text">
			<!--<input name="no_lesen" value="<?php echo $item->no_lesen; ?>" id="no_lesen" class="input span6" readonly="true" type="text">!-->
</div>
		</div>

		<div class="control-group">
			<label class="control-label" for="input01">No Fail</label>
			<div class="controls">
				<input name="no_fail" value="<?php echo $item->no_fail; ?>" id="no_fail" class="input span10" type="text">
			</div>
		</div>

<div class="control-group">
			<label class="control-label" for="input01">Nama Hotel</label>
			<div class="controls">
				<input name="nama_hotel" value="<?php echo $item->nama_hotel; ?>" id="nama_hotel" class="input span10" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Nama Pemegang Hotel</label>
			<div class="controls">
				<input name="nama_owner" value="<?php echo $item->nama_pemegang; ?>" id="nama_owner" class="input span10" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">No Kad Pengenalan / No Syarikat</label>
			<div class="controls">
				<input name="no_ic" value="<?php echo $item->noic_nosyarikat; ?>" id="no_ic" class="input span6" type="text">
			</div>
		</div>
	<div class="control-group">
		<label class="control-label" for="textarea">Status Hotel : </label>
		<div class="controls">
			<select name="status_hotel" id="status_hotel">
				<option value="">Sila Pilih</option>
				<?php foreach($status as $sta): 
					if($sta->id_status == $item->status_hotel){
					?>
					<option selected="selected" value="<?php echo $sta->id_status; ?>"><?php echo $sta->nama_status; ?></option>
					<?php
					}else{
					?>
					<option value="<?php echo $sta->id_status; ?>"><?php echo $sta->nama_status; ?></option>
					<?php
					}
				endforeach;
				?>
			</select>
		</div>	
		</div>
		<div class="control-group">
			<label class="control-label" for="input01">Bil Bilik</label>
			<div class="controls">
				<input name="bil_bilik" value="<?php echo $item->bil_bilik; ?>" id="bil_bilik" class="input span10" type="text">
			</div>
		</div>
	</div>
	
	<div class="span6">
		<div class="control-group">
			<label class="control-label" for="input01">Alamat Pemegang Lesen</label>
			<div class="controls">
				<textarea class="span10" rows="2" id="alamat_lesen" name="alamat_lesen"><?php echo $item->alamat_lesen; ?></textarea>
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Alamat Harta</label>
			<div class="controls">
				<textarea class="span10" rows="2" id="alamat_harta" name="alamat_harta"><?php echo $item->alamat_harta; ?></textarea>
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">No Telefon</label>
			<div class="controls">
				<input name="no_telefon" value="<?php echo $item->no_telefon; ?>" id="no_telefon" class="input span5" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label" for="input01">Emel</label>
			<div class="controls">
				<input name="emel" value="<?php echo $item->emel; ?>" id="emel" class="input span10" type="text">
			</div>
		</div>

		<div class="control-group">
			<label class="control-label" for="input01">Tarikh Daftar</label>
			<div class="controls">
				<input name="tarikh_daftar" value="<?php echo $item->tarikh_daftar; ?>" id="tarikh_daftar" class="input span5" type="text">
			</div>
		</div>

		<div class="control-group">
			<label class="control-label" for="input01">Tarikh Tidak Aktif</label>
			<div class="controls">

				
<input name="tarikh_tamat" value="<?php echo $item->tarikh_tamat; ?>" id="tarikh_tamat" class="input span5" type="text">
							</div>
		</div>
		
		<div class="control-group">
			<label class="control-label"></label>
			<!-- Button -->
			<div class="controls">
				<input type="submit" name="btn_submit" class="btn btn-primary" value="Kemaskini"> 
				<a href="<?php echo base_url(); ?>index.php/pbt/senarai_hotel" class="btn btn-info">Kembali</a>
			</div>
		</div>
	</div>
</div>
</form>

<script type="text/javascript">
$(document).ready(function(){
		$( "#tarikh_daftar" ).datepicker({ 
dateFormat: 'yy-mm-dd',
  changeMonth: true,
      changeYear: true
 });
	$( '#alertMessage' ).dialog({
        autoOpen: false,
        buttons: {
            'Ok': function() {
                $( this ).dialog( 'close' );
			}
        }
    });
});
</script>

<script type="text/javascript">
$(document).ready(function(){
		$( "#tarikh_tamat" ).datepicker({ 
dateFormat: 'yy-mm-dd',
  changeMonth: true,
      changeYear: true
 });
	$( '#alertMessage' ).dialog({
        autoOpen: false,
        buttons: {
            'Ok': function() {
                $( this ).dialog( 'close' );
			}
        }
    });
});
</script>

<script type="text/javascript">

        $(document).ready(function(){

            $("#kat_hotel").change(function(){
			var kat_hotel = $("#kat_hotel").val();
			//alert(kadar);
      		$.ajax({

		url: "<?php echo base_url(); ?>index.php/pbt/ajaxkadar_caj/" + kat_hotel,

                       type: 'GET',
						dataType: 'json',

                    	success: function(result){
							//alert('hello');
						var kadar = result.kadar_caj;
						//alert(kadar);
						$("#kadar_caj").val(kadar);
						
                     
                    }

                });


        });
	});
    </script>

<script type="text/javascript">

$(document).ready(function(){

	//$("#kat_hotel").change(function(){
	var kat_hotel = $("#kat_hotel").val();
	//alert(kadar);
	  $.ajax({

url: "<?php echo base_url(); ?>index.php/pbt/ajaxkadar_caj/" + kat_hotel,

			   type: 'GET',
				dataType: 'json',

				success: function(result){
					//alert('hello');
				var kadar = result.kadar_caj;
				//alert(kadar);
				$("#kadar_caj").val(kadar);
				
			 
			}

		});


//});
});
</script>