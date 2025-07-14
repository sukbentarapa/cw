<div class="span12" id="form_kunci_kn">	
	<form class="form-horizontal" id="resit_kn" action="" method="post">
		<div id="error_resit_kn" class="alert alert-error" style="display:none;">
			
		</div>
		
		<div class="control-group">
			<label class="control-label">PBT</label>
			<div class="controls">
				<select name="pbt1" id="pbt1" class="input span4">
					<option value="">Pilih PBT</option>
					<?php
					foreach($pbts as $pbt): ?>
						<option value="<?php echo $pbt->id; ?>"><?php echo $pbt->nama_jabatan; ?></option>
					<?php endforeach; ?>
				</select>
				<span class="help-inline" id="error_pbt" style="color:red;display:none"></span>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label">Tarikh PBT Kunci</label>
			<div class="controls">
				<input name="tarikh_kunci" id="tarikh_kunci" class="input span2" type="text">
				<span class="help-inline" id="error_tarikh" style="color:red;display:none"></span>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label">Tarikh Pembayaran</label>
			<div class="controls">
				<input name="tarikh_pembayaran" id="tarikh_pembayaran" class="input span2" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label">No Resit Kerajaan Negeri</label>
			<div class="controls">
				<input name="no_resit" id="no_resit" class="input span3" type="text">
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label">Pecahan</label>
			<div class="controls">
				<table id="tbl_kutipan" class="table table-bordered table-striped"> 
					<thead>
						<tr>
							<th>Tahun</th>
							<th>Bulan</th>
							<th>Jumlah</th>
							<th style="width:120px">40%</th>
							<th style="width:120px">60%</th>
						</tr>
					</thead>
					<tbody>
						<tr class="kutipan_tr_clone" style="display:none">
								<td>
								<input type="text" name="tahun_vals[]" class="tahun_vals" readonly="true">
								<!--<input type="hidden" name="id_kunci_kn" class="id_kunci_kn" readonly="true">!-->
								</td>
							<td>
								<input type="hidden" name="tahun_val[]" class="tahun_val">
								<input type="hidden" name="bulan_val[]" class="bulan_val">
								<input type="text" name="bulan_name[]" class="bulan_name input span12" readonly="true">
							</td>
							<td>
														
								<input type="text" class="resit_bulanan input span12" readonly="readonly" name="resit_bulanan[]" value="" />
							</td>
							<td>
								<input type="text" name="j_pbt[]" class="j_pbt input span12" readonly="true">
							</td>
							<td>
								<input type="text" name="j_ukt[]" class="j_ukt input span12" readonly="true">
								<input type="hidden" name="j_ukt1[]" class="j_ukt1">
							</td>
						</tr>
					</tbody>
				</table>
				<a style="float:right;" class="btn btn-primary" id="menu_tambah_bayaran" href="">Pilih Pembayaran</a>
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label">Jumlah</label>
			<div class="controls">
				RM <input type="text" name="jum_bayaran_total" id="jum_bayaran_total" class="input-small" readonly="true" />
			</div>
		</div>

		<div class="control-group">
			<label class="control-label">Catatan</label>
			<div class="controls">
				<textarea name="catatan" rows="4" class="input span10"> </textarea>
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label"></label>
			<div class="controls">
				<label class="checkbox">
					<input type="checkbox" name="pengakuan" id="pengakuan" value="yes"> <b> "Saya mengaku segala maklumat diatas adalah benar" </b>
				</label>
			</div>
		</div>
		
		<div class="control-group">
			<label class="control-label"></label>
			<div class="controls">
				<a id="kunci"><input type="submit" id="btn_hantar" class="btn btn-success" value="Kunci Bayaran" /></a>
			</div>
		</div>
	</form>
</div>

<div id="tambah_kutipan_dialog" title="Tahun dan Bulan Kutipan">
	<table style="width:380px;margin:auto;font-size:13px;">
		<tr>
			<td colspan=2 style="padding:5px;">
				<div id="kutipan_error" style="font-size:12px;color:red;"></div>
			</td>
		</tr>
		<tr>
			<td style="padding:5px;">
				Bulan
			</td>
			<td style="padding:5px;">
				<select name="bulan2" id="bulan2" class="input span2">
					<option value="">Pilih Bulan</option>
					<option value="1">Januari</option>
					<option value="2">Februari</option>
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
				Tahun
			</td>
			<td style="padding:5px;">
				<select name="tahun2" id="tahun2" class="input span1">
					<option value="">Pilih Tahun</option>
					<?php
			foreach($tahuns as $tahun1):
				?>
				
				<option value="<?php echo $tahun1->tahun; ?>"><?php echo $tahun1->tahun; ?></option>

				<?php
			endforeach;
			?>
				</select>
			</td>
		</tr>
	</table>
</div>
<div id="alertMessage" title="Perhatian"><p></p></div>
<div id="successMessage" title="Mesej"><p></p></div>
<script type="text/javascript">
$(document).ready(function(){
	$( "#tarikh_pembayaran" ).datepicker({ dateFormat: 'yy-mm-dd' });
		$( "#tarikh_kunci" ).datepicker({ dateFormat: 'yy-mm-dd' });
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
	
	$( "#tambah_kutipan_dialog" ).dialog({
		autoOpen: false,
		height: 250,
		width: 430,
		modal: true,
		buttons: {
            'Ok': function() {
				var bulan_name,bulan_val,tahun_name,tahun_val;
				var master = $("table#tbl_kutipan");
				$("#kutipan_error").text('');
				
				bulan_name = $('#bulan2 option:selected').text()
				bulan_val = $('#bulan2').val();
				tahun_name = $('#tahun2 option:selected').text();
				tahun_val = $('#tahun2').val();
				id_pbt = $('#pbt1').val();
				tarikh_kunci = $('#tarikh_kunci').val();
				
				if(id_pbt != '' && tarikh_kunci != ''){
					$('#error_pbt').css('display','none');
					$('#error_tarikh').css('display','none');
					if (bulan_val == '' || tahun_val == '') {
						$("#kutipan_error").text('Sila pilih bulan dan tahun');
					} else {
						
						var tahun_inputs = document.getElementsByClassName( 'tahun_val' );
						var bulan_inputs = document.getElementsByClassName( 'bulan_val' );
						var loop_error = 0;
						for(var i = 0; i < tahun_inputs.length; i++){
							if(tahun_inputs[i].value == tahun_val && bulan_inputs[i].value == bulan_val){
								loop_error = 1;
							}				
						}
						
						if(loop_error == 0){
							var sum_bayaran = 0;
							var total_sum = 0;
							var error_jumlah_bayaran = 0;
							
							$.ajax({
								url: "<?php echo base_url(); ?>index.php/ukt/sum_pecahan_kn2/" + tarikh_kunci + '/' + id_pbt + '/' + tahun_val + '/' + bulan_val,
								dataType: 'json',
								success: function( response ){
									if(response.bayaran_kn == null){
										$("#kutipan_error").text('Tiada bayaran pada bulan dan tahun ini');
										error_jumlah_bayaran = 1;
									}else{
										sum_bayaran = response.bayaran_kn;
										total_sum = response.bayaran_kn;
										id_bayaran = response.id;
										id_pbt = response.id_pbt;
										tarikh_kunci = response.tarikh_kunci;
										id_kunci_kn = response.id_kunci_kn;
									}
								},
								async:   false
							});
							
							
							if(error_jumlah_bayaran == 0){
							
								sum_bayaran = parseFloat(sum_bayaran) * 60/100;
								sum_40 = parseFloat(total_sum) * 40/100;

								var prot = master.find(".kutipan_tr_clone").clone();
								prot.attr("class", "kutipan_tr");
								prot.css('display','');
								prot.find(".bulan_name").attr("value", bulan_name);
								prot.find(".bulan_val").attr("value", bulan_val);
								prot.find(".tahun_val").attr("value", tahun_val);
								prot.find(".resit_bulanan").attr("value", total_sum);
								prot.find(".id").attr("value", id_bayaran);
								prot.find(".j_ukt").attr("value", sum_bayaran);
								prot.find(".j_ukt1").attr("value", sum_bayaran);
								prot.find(".j_pbt").attr("value", sum_40);
								prot.find(".id_kunci_kn").attr("value", id_kunci_kn);
								prot.find(".tahun_vals").attr("value", tahun_val);
								
								master.find("tbody").append(prot);
								$('#tambah_kutipan_dialog').dialog('close');
								
								$('.id').number(true, 0);
								$('.j_ukt').number(true, 2);
								$('.j_pbt').number(true, 2);
								$('.resit_bulanan').number(true, 2);
								
								var current_inputs = document.getElementsByClassName( 'j_ukt1' );
								var jumlah = 0;
								for(var l = 1; l < current_inputs.length; l++){
									tp = parseFloat(current_inputs[l].value);
									jumlah = jumlah + tp;
								}
								$('#jum_bayaran_total').val(jumlah);
								$('#jum_bayaran_total').number(true, 2);
							}
						}else{
							$("#kutipan_error").text('Bulan dan tahun telah dipilih');
						}
					}
				}else{
					$('#tambah_kutipan_dialog').dialog('close');
					$('#error_pbt').css('display','');
					$('#error_pbt').text('Sila Pilih PBT');
					$('#error_tarikh').css('display','');
					$('#error_tarikh').text('Sila Pilih Tarikh');
				}
            },
			Cancel: function() {
				$(this).dialog('close');
			}
        }
	});
	
	$( '#menu_tambah_bayaran' ).click( function(){
		$( '#tambah_kutipan_dialog' ).dialog( 'open' );
		return false;
	});
	
	$('#btn_hantar').click( function(){
		var tahun_inputs = document.getElementsByClassName( 'tahun_val' );
		if(tahun_inputs.length == 1){
			$('#error_resit_kn').css('display','');
			$('#error_resit_kn').text('Sila lengkapkan maklumat');
		}else{
			var tarikh_pembayaran = $('#tarikh_pembayaran').val();
			var no_resit = $('#no_resit').val();
			var jum_bayaran_pbt = $('#jum_bayaran_pbt').val();
			if(tarikh_pembayaran == '' || no_resit == ''){
				$('#error_resit_kn').css('display','');
				$('#error_resit_kn').text('Sila lengkapkan tarikh pembayaran dan no resit');
			}else{
				if (!$("#pengakuan").is(":checked")) {
					$( '#alertMessage > p' ).html( 'Sila bersetuju pengakuan' );
					$( '#alertMessage' ).dialog( 'open' );
				}else{
					$.ajax({
						url: '<?php echo base_url(); ?>index.php/ukt/add_kunci_kn',
						type: 'POST',
						dataType: 'json',
						data: $('#form_kunci_kn form').serialize(),
						success: function( response ){
							$( '#successMessage > p' ).html( response );
							$( '#successMessage' ).dialog( 'open' );
							$("#kunci").hide();
						},
						async: false
					})
				}
			}
		}
		
		return false;
	});

	$('#pbt1').change(function() {
		$('#tarikh_pembayaran').val('');
		$('#no_resit').val('');
		$('#error_pbt').css('display','none');
		// $("table#tbl_kutipan input[type='checkbox']:checked").parent().parent().remove();
		$("#tbl_kutipan").find("tr:gt(1)").remove();
		$('#jum_bayaran_total').val('');
		// return false;
	});
	
	
	
	
	
	
	
});
</script>
