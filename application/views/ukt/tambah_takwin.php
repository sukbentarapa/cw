<div class="span10 offset1">
	<?php $attributes = array('name' => 'form1','id' => '', 'class' => 'form-horizontal');
	echo form_open('ukt/tambah_takwim' , $attributes);
	if(isset($form1_errors)) echo $form1_errors; ?>
		<div class="control-group">
			<table id="tbl_takwin" class="table table-bordered table-striped"> 
				<thead>
					<tr>
						<th>Bulan Kutipan</th>
						<th>Tahun</th>
						<th>Tarikh Akhir Bayaran Hotel</th>
						<th>Tarikh Akhir Bayaran PBT</th>
					</tr>
				</thead>
				<tbody>
					<tr class="takwin_tr_clone" style="display:none">
						<td>
							<input type="hidden" name="bulan_val[]" class="bulan_val">
							<input type="text" name="bulan_name[]" class="bulan_name input span7" readonly="true">
						</td>
						<td>
							<input type="text" name="tahun[]" class="tahun input span5" readonly="readonly" />
						</td>
						<td>
							<input type="text" name="date_hotel[]" class="date_hotel input span9"/>
						</td>
						<td>
							<input type="text" name="date_pbt[]" class="date_pbt input span9"/>
						</td>
					</tr>
				</tbody>
			</table>
			<a style="float:right;" class="btn btn-primary" id="btn_pilih" href="">Pilih Bulan dan Tahun</a>
		</div>

		<div class="control-group">
			<label class="control-label"></label>
			<div class="controls">
				<input type="submit" name="btn_simpan" id="btn_simpan" class="btn btn-success" value="Simpan" />
			</div>
		</div>
	</form>
</div>

<div id="takwin_dialog" title="Tahun dan Bulan Takwin">
	<table style="width:380px;margin:auto;font-size:13px;">
		<tr>
			<td colspan=2 style="padding:5px;">
				<div id="kutipan_error" style="font-size:12px;color:red;"></div>
			</td>
		</tr>
		<tr>
			<td style="padding:5px;">
				Tahun
			</td>
			<td style="padding:5px;">
				<select name="tahun" id="tahun" class="input span1">
					<option value="">Pilih Tahun</option>
					<option value="2013">2013</option>
					<option value="2014">2014</option>
					<option value="2015">2015</option>
					<option value="2016">2016</option>
				</select>
			</td>
		</tr>
		<tr>
			<td style="padding:5px;">
				Bulan
			</td>
			<td style="padding:5px;">
				<select name="bulan" id="bulan" class="input span2">
					<option value="">Pilih Bulan</option>
					<option value="1">Januari</option>
					<option value="2">Febuari</option>
					<option value="3">Mac</option>
					<option value="4">April</option>
					<option value="5">Mei</option>
					<option value="6">Jun</option>
					<option value="7">Julai</option>
					<option value="8">Ogos</option>
					<option value="9">September</option>
					<option value="10">Oktober</option>
					<option value="11">November</option>
					<option value="12">Disember</option>
				</select>
			</td>
		</tr>
		<tr>
			<td style="padding:5px;">
				Tarikh Akhir Hotel
			</td>
			<td style="padding:5px;">
				<input type="text" name="tarikh_hotel" id="tarikh_hotel" class="input" style="width:80px;"/>
			</td>
		</tr>
		<tr>
			<td style="padding:5px;">
				Tarikh Akhir PBT
			</td>
			<td style="padding:5px;">
				<input type="text" name="tarikh_pbt" id="tarikh_pbt" class="input" style="width:80px;"/>
			</td>
		</tr>
	</table>
</div>

<script type="text/javascript">
$(document).ready(function(){
	
	// $( "#tarikh" ).datepicker({ dateFormat: 'yy-mm-dd' });
	$( "#tarikh_hotel" ).datepicker({ dateFormat: 'yy-mm-dd' });
	$( "#tarikh_pbt" ).datepicker({ dateFormat: 'yy-mm-dd' });
	
	$( '#btn_pilih' ).click( function(){
		$( '#takwin_dialog' ).dialog( 'open' );
		return false;
	});
	
	$("#takwin_dialog").dialog({
		autoOpen: false,
		height: 340,
		width: 430,
		modal: true,
		buttons: {
			'Ok': function() {
               // $(this).dialog('close');
				var bulan_name,bulan_val,tahun_val;
				var master = $("table#tbl_takwin");
				$("#kutipan_error").text('');
				
				bulan_name = $('#bulan option:selected').text()
				bulan_val = $('#bulan').val();
				tarikh_hotel = $('#tarikh_hotel').val();
				tarikh_pbt = $('#tarikh_pbt').val();
				// tahun_name = $('#tahun2 option:selected').text();
				tahun_val = $('#tahun').val();
				if (bulan_val == '' || tahun_val == '' || tarikh_hotel == '' || tarikh_pbt == '') {
					$("#kutipan_error").text('Sila pilih bulan dan tahun');
				} else {
					
					var tahun_inputs = document.getElementsByClassName( 'tahun' );
					var bulan_inputs = document.getElementsByClassName( 'bulan_val' );
					var loop_error = 0;
					for(var i = 0; i < tahun_inputs.length; i++){
						if(tahun_inputs[i].value == tahun_val && bulan_inputs[i].value == bulan_val){
							loop_error = 1;
						}				
					}
					
					if(loop_error == 0){							
						var prot = master.find(".takwin_tr_clone").clone();
						prot.attr("class", "kutipan_tr");
						prot.css('display','');
						prot.find(".bulan_name").attr("value", bulan_name);
						prot.find(".bulan_val").attr("value", bulan_val);
						prot.find(".date_hotel").attr("value", tarikh_hotel);
						prot.find(".date_pbt").attr("value", tarikh_pbt);
						prot.find(".tahun").attr("value", tahun_val);
						// prot.find(".tahun_name").attr("value", tahun_name);
						// prot.find(".j_ukt").attr("value", sum_bayaran);
						// prot.find(".j_pbt").attr("value", sum_40);
						
						master.find("tbody").append(prot);
						// $('#tambah_kutipan_dialog').dialog('close');
						$( this ).dialog( "close" );
						// $('#jum_bayaran_total').attr("value", currency);
					}else{
						$("#kutipan_error").text('Bulan dan tahun telah dipilih');
					}
				}
			   
            },
				Cancel: function() {
				$( this ).dialog( "close" );
			}
		}
	});
});
</script>