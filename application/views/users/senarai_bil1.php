<div class="span12">
	<?php $attributes = array('name' => 'form1','id' => '', 'class' => 'form-inline');
	echo form_open('hotel/senarai_bil1' , $attributes);
		if(isset($form1_errors)) echo $form1_errors; ?>
		<label style="margin-left:28px;">Cari Isytihar Bil Dari</label>
		<input type="text" name="dari" id="dari" style="margin-left:19px;width:99px;" <?php if(isset($mula)){ echo 'value="'.$mula.'"'; } ?>>
		<label style="margin-left:28px;">Hingga</label>
		<input type="text" name="hingga" id="hingga" style="margin-left:19px;width:99px;" <?php if(isset($hingga)){ echo 'value="'.$hingga.'"'; } ?>>
		<input style="margin-left:21px;" type="submit" name="btn_carian" class="btn btn-success" value="Cari" />
	</form>
</div>
<div class="span12" id="bil_form">
	<form class="form-horizontal" id="bil_form" action="" method="post">
	<table  id="tbl_bil" class="table table-bordered table-striped" style="font-size:12px;">
		<thead>
			<tr>
				<th width="70px;">Tarikh</th>
				<th width="40px;">Bil. Bilik Boleh Disewakan</th>
				<th width="40px;">Bil. Bilik Disewakan</th>
				<th width="40px;">In House</th>
				<th width="40px;">Complimentary</th>
				<th width="40px;">Bil. Bilik Dikenakan Caj Warisan</th>
				<th width="50px;">Caj Warisan</th>
				<th width="140px;">Jumlah Caj Warisan Perlu Dibayar</th>
			</tr>
		</thead>
		<tbody>
			<?php
			if(isset($items)){
			$count = count($items);
			$j_bilik = 0;
			$j_bilik_disewa = 0;
			$j_in_house = 0;
			$j_compli = 0;
			$j_bayaran = 0;
			if($count > 0){
				foreach($items as $item):
					?>
					<tr>
						<td>
							<input type="hidden" name="bil[]" class="bil[]" value="<?php echo $item->id; ?>">
							<?php echo $item->tarikh_bayaran; ?>
						</td>
						<td><?php echo $item->bilik; $j_bilik = $j_bilik + $item->bilik; ?></td>
						<td><?php echo $item->bilik_disewa; $j_bilik_disewa = $j_bilik_disewa + $item->bilik_disewa; ?></td>
						<td><?php echo $item->in_house; $j_in_house = $j_in_house + $item->in_house; ?></td>
						<td><?php echo $item->compli; $j_compli = $j_compli + $item->compli; ?></td>
						<td>
							<?php 
							echo $item->bilik_disewa - $item->in_house - $item->compli;
							?>
						</td>
						<td>RM 2.00</td>
						<td>RM <?php echo $item->jumlah; $j_bayaran = $j_bayaran + $item->jumlah; ?></td>
					</tr>
					<?php
				endforeach;
				?>
					<tr>
						<td>Jumlah</td>
						<td><?php echo $j_bilik; ?></td>
						<td><?php echo $j_bilik_disewa; ?></td>
						<td><?php echo $j_in_house; ?></td>
						<td><?php echo $j_compli; ?></td>
						<td>
							<?php 
							echo $j_bilik_disewa - $j_in_house - $j_compli;
							?>
							<input type="hidden" name="jumlah_bilik" id="jumlah_bilik" value="<?php echo $j_bilik_disewa - $j_in_house - $j_compli ?>">
						</td>
						<td>RM 2.00</td>
						<td>
							<input type="hidden" name="jumlah_besar" id="jumlah_besar" value="<?php echo $j_bayaran; ?>">
							RM <?php echo $j_bayaran; ?>
						</td>
					</tr>
					<tr>
						<td colspan=7></td>
						<td><a class="btn btn-info" id="kunci_bil" href="#">Kunci Bil</a></td>
					</tr>
				<?php
				// echo '<tr><td colspan=7></td><td><a btn="btn btn-info" href="'.base_url().'index.php/hotel/kunci_bil/">Kunci Bil</a></td></tr>';
				}
			}
			?>
		</tbody>
	</table>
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
				Tahun
			</td>
			<td style="padding:5px;">
				<select name="tahun2" id="tahun2" class="input span1">
					<option value="">Pilih Tahun</option>
					<option value="2013">2013</option>
					<option value="2014">2014</option>
					<option value="2015">2015</option>
				</select>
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
	</table>
</div>

<script>
$(document).ready(function(){
	var startDateTextBox = $('#dari');
	var endDateTextBox = $('#hingga');

	startDateTextBox.datepicker({ 
		onClose: function(dateText, inst) {
			if (endDateTextBox.val() != '') {
				var testStartDate = startDateTextBox.datepicker('getDate');
				var testEndDate = endDateTextBox.datepicker('getDate');
				if (testStartDate > testEndDate)
					endDateTextBox.datepicker('setDate', testStartDate);
			}
			else {
				endDateTextBox.val(dateText);
			}
		},
		onSelect: function (selectedDate){
			endDateTextBox.datepicker('option', 'minDate', startDateTextBox.datepicker('getDate') );
		},
		dateFormat: "yy-mm-dd"
	});
	
	endDateTextBox.datepicker({ 
		onClose: function(dateText, inst) {
			if (startDateTextBox.val() != '') {
				var testStartDate = startDateTextBox.datepicker('getDate');
				var testEndDate = endDateTextBox.datepicker('getDate');
				if (testStartDate > testEndDate)
					startDateTextBox.datepicker('setDate', testEndDate);
			}
			else {
				startDateTextBox.val(dateText);
			}
		},
		onSelect: function (selectedDate){
			startDateTextBox.datepicker('option', 'maxDate', endDateTextBox.datepicker('getDate') );
		},
		dateFormat: "yy-mm-dd"
	});
	
	$( "#tambah_kutipan_dialog" ).dialog({
		autoOpen: false,
		height: 310,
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
				if (bulan_val == '' || tahun_val == '') {
					$("#kutipan_error").text('Sila pilih bulan dan tahun');
				} else {
					$.ajax({
						url: '<?php echo base_url(); ?>index.php/hotel/check_bil/' + tahun_val + '/' + bulan_val,
						type: 'POST',
						dataType: 'json',
						data: $('#bil_form form').serialize(),
						success: function( response ){
							alert(response);
							// document.location.href='<?php echo base_url() ?>index.php/hotel/kunci_kutipan';	
						},
						async: false
					})
				}
            },
			Cancel: function() {
                $(this).dialog('close');
            }
        }
	});
	
	$('#kunci_bil').on("click", function() {
		$( '#tambah_kutipan_dialog' ).dialog( 'open' );
		// alert('Test');
		// $.ajax({
			// url: '<?php echo base_url(); ?>index.php/hotel/check_bil',
			// type: 'POST',
			// dataType: 'json',
			// data: $('#bil_form form').serialize(),
			// success: function( response ){
				// alert(response);
				// // document.location.href='<?php echo base_url() ?>index.php/hotel/kunci_kutipan';	
			// },
			// async: false
		// })
		return false;
	});
	
	// $('#add').click( function(){		
		// var bulan_name,bulan_val,tahun_name,tahun_val;
		// var master = $("table#tbl_kutipan");
		// $("#kutipan_error").text('');
		
		// bulan_name = $('#bulan2 option:selected').text()
		// bulan_val = $('#bulan2').val();
		// tahun_name = $('#tahun2 option:selected').text();
		// tahun_val = $('#tahun2').val();
		// if (bulan_val == '' || tahun_val == '') {
			// $("#kutipan_error").text('Sila pilih bulan dan tahun');
		// } else {
			// $.ajax({
				// url: '<?php echo base_url(); ?>index.php/hotel/check_bil/' + tahun_val + '/' + bulan_val,
				// type: 'POST',
				// dataType: 'json',
				// data: $('#bil_form form').serialize(),
				// success: function( response ){
					// alert(response);
					// document.location.href='<?php echo base_url() ?>index.php/hotel/kunci_kutipan';	
				// },
				// async: false
			// })
		// }
	// });
	
});
</script>