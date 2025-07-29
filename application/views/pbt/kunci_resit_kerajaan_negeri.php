


<div class="span12" id="form_kunci_kn">	
	<form class="form-horizontal" id="resit_kn" action="" method="post">
		<div id="error_resit_kn" class="alert alert-error" style="display:none;">
			
		</div>
	<table width="100%">
		<tr>
			<td>
				<center>
				<img src="<?php echo base_url(); ?>assets/img/<?php echo $pbt->gambar_jabatan; ?>" style="margin-top:21px;height:100px;margin-bottom: 8px;float:left;margin-left:210px;">
				<div style="width:290px;float:left;margin-top:29px;">
					<b><?php echo $pbt->nama_jabatan; ?></b><br>
					<b><?php echo $pbt->alamat; ?></b>
				</div>
				</center>
				<div id="div2">
			
				<font size="3" style="margin-top:21px;height:100px;margin-bottom: 8px;float:left;margin-left:210px;">No Rujukan : <?php echo $bil; ?></font>
				<div>
			</td>
		</tr>
		<tr>
			<td>
				<div id="error_resit_kn" class="alert alert-error" style="display:none;">
				</div>
			</td>
		</tr>
		<tr>
			<td></td>
		</tr>
		<tr>
			<td>
				<table id="tbl_kutipan" class="table table-bordered table-striped"> 
					<thead>
						<tr>
							<th>Tahun</th>
							<th>Bulan</th>
							<th>Jumlah</th>
							<th style="width:200px">40%</th>
							<th style="width:200px">60%</th>
							<th style="width:200px">Detail</th>
						</tr>
					</thead>
					<tbody>
						<tr class="kutipan_tr_clone" style="display:none">
							<td>
								<input type="text" name="tahun_vals" class="tahun_vals" readonly="true">
								<input type="hidden" name="bulan_vals" class="bulan_vals" readonly="true">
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
							</td>
							<td>
								<a href="#" 
									class="btn btn-success btn-small lihat-butiran-btn" 
									data-base-url="<?php echo base_url(); ?>index.php/pbt/laporan_bayaran_hotel_by_month/" 
									target="_blank"
									style="padding:4px 8px; font-size:12px;">
									<img src="<?php echo base_url(); ?>assets/img/information.png" 
											alt="icon" 
											style="width:14px; height:14px; margin-right:4px; vertical-align:middle;"> 
									Lihat Butiran Bayaran
									</a>
							</td>
						</tr>
					</tbody>
				</table>
				
			</td>
		</tr>
		<tr>
			<td>
				<table>
					<tr>
						<td style="width:280px;">
							Jumlah Perlu Bayar Kepada Kerajaan Negeri
						</td>
						<td style="width:10px;">
							:
						</td>
						<td>
							RM <input type="text" name="jum_bayaran_total" id="jum_bayaran_total" class="input span10" readonly="true" />
						</td>
					</tr>
				</table>
			</td>
		</tr>
		<tr><td><br><a id="kunci"><input type="submit" id="btn_hantar" class="btn btn-success" value="Kunci Bayaran" /></a></td>
		
		</tr>
		<tr><td>		<div class="span12">
	<center>
		<a class="btn btn-primary" id="menu_tambah_bayaran" href="">Pilih Pembayaran</a>

<a id="div1"><input type="button" id="cetak" class="btn btn-info" value="Cetak" onclick="javascript:printDiv('form_kunci_kn')" />
		</a>

		
	</center>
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
</div></td></tr>
		
		<tr>
			<td><hr></td>
		</tr>

		<tr>
			<td>
				<table>
					<tr>
						<td>
							<i>Jumlah di atas adalah 60 peratus daripada jumlah kutipan Caj Warisan bagi bulan yang dinyatakan.
							<br>
							<br>
							Disahkan oleh 
							<br>
							<br>
							<br>
							Tandatangan :<br> 
							Nama        :<br> 
							Jawatan     :<br>
							b.p. <?php
							if($pbt->nama_jabatan == 'Majlis Bandaraya Melaka Bersejarah'){
								echo 'Datuk Bandar ';
							} else {
								echo 'Yang Dipertua ';
							}
							?>
							<br>
							<br>
							Tarikh      : </i><?php $now = date("Y-m-d"); echo $now; ?><br>
						</td>
					</tr>
				</table>
				<br>
				<table style="width:100%;">
					<tr>
						<td>
							<center>
							Sila kemukakan penyata ini beserta cek pembayaran kepada Unit Kewangan,<br> 
							Jabatan Ketua Menteri Melaka melalui serahan tangan atau pos ke alamat berikut:
							<br>
							Aras 3, Blok Temenggong,<br>
							Seri Negeri, Hang Tuah Jaya,<br>
							75450 Ayer Keroh.
							</center>
						</td>
					</tr>
				</table>
				
			</td>
		</tr>
	</table>
	<br>
	
</div>

<div id="alertMessage" title="Perhatian"><p></p></div>
<div id="successMessage" title="Mesej"><p></p></div>
<script type="text/javascript">
$(document).ready(function(){
	var jumlah = 0;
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
	
	$( "#tambah_kutipan_dialog" ).dialog({
		autoOpen: false,
		height: 280,
		width: 430,
		modal: true,
		buttons: {
            'Ok': function() {
               // $(this).dialog('close');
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
							url: "<?php echo base_url(); ?>index.php/pbt/sum_pecahan_kn/" + tahun_val + '/' + bulan_val,
							dataType: 'json',
							success: function( response ){
								if(response.bayaran_kn == null){
									$("#kutipan_error").text('Tiada bayaran pada bulan dan tahun ini');
									error_jumlah_bayaran = 1;
								}else{
									sum_bayaran = response.bayaran_kn;
									total_sum = response.bayaran_kn;
								}
							},
							async:   false
						});
						if(error_jumlah_bayaran == 0){
							sum_bayaran = parseFloat(sum_bayaran) * 60/100;
							sum_40 = parseFloat(total_sum) * 40/100;
							
							if(jumlah == 0){
								jumlah = sum_bayaran;
							}else{
								jumlah = sum_bayaran + jumlah;
							}
							
							var prot = master.find(".kutipan_tr_clone").clone();
							prot.attr("class", "kutipan_tr");
							prot.css('display','');
							prot.find(".bulan_name").attr("value", bulan_name);
							prot.find(".bulan_val").attr("value", bulan_val);
							// prot.find(".tahun_name").attr("value", tahun_name);
							prot.find(".tahun_val").attr("value", tahun_val);
							prot.find(".resit_bulanan").attr("value", total_sum);
							prot.find(".j_ukt").attr("value", sum_bayaran);
							prot.find(".j_pbt").attr("value", sum_40);
							prot.find(".tahun_vals").attr("value", tahun_val);
							prot.find(".bulan_vals").attr("value", bulan_val);
							var base_url = prot.find('.lihat-butiran-btn').data('base-url');
							var final_url = base_url + tahun_val + '/' + bulan_val;
							prot.find('.lihat-butiran-btn').attr('href', final_url);
							master.find("tbody").append(prot);
							// $('#tambah_kutipan_dialog').dialog('close');
							$('.resit_bulanan').number(true, 2);
							$('.j_pbt').number(true, 2);
							$('.j_ukt').number(true, 2);
							$( this ).dialog( "close" );
							
							$('#jum_bayaran_total').attr('value', jumlah.toFixed(2));  
						}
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
				//if (!$("#pengakuan").is(":checked")) {
				//	$( '#alertMessage > p' ).html( 'Sila bersetuju pengakuan' );
				//	$( '#alertMessage' ).dialog( 'open' );
				//}else{
					
					$.ajax({
						url: '<?php echo base_url(); ?>index.php/pbt/add_kunci_kn',
						type: 'POST',
						dataType: 'json',
						data: $('#form_kunci_kn form').serialize(),
						success: function( response ){
							$( '#successMessage > p' ).html( response );
							$( '#successMessage' ).dialog( 'open' );
							//fungsi untuk show button cetak
							$("#div1").show();
							$("#div2").show();
							$("#kunci").hide();
						},
						async: false
					})
				//}
			}
		}
		
		return false;
	});
	
	
	
});
</script>
<script>
function printDiv(divID) {
	//Get the HTML of div
	var divElements = document.getElementById(divID).innerHTML;
	//Get the HTML of whole page
	var oldPage = document.body.innerHTML;
	
	//Reset the page's HTML with div's HTML only
	document.body.innerHTML = "<html><head><title>Penyata Bayaran 60%</title></head><body>" + 
	divElements + "</body></html>";

	//set id yang tak diprint
	var menu_tambah_bayaran = document.getElementById("menu_tambah_bayaran");
	var cetak = document.getElementById("cetak");
	var btn_hantar = document.getElementById("btn_hantar");
	
        //Set the print button visibility to 'hidden' 
        menu_tambah_bayaran.style.visibility = 'hidden';
		cetak.style.visibility = 'hidden';
		btn_hantar.style.visibility = 'hidden';
	//Print Page
	window.print();
//Set the print button to 'visible' again 
        //[Delete this line if you want it to stay hidden after printing]
       // menu_tambah_bayaran.style.visibility = 'visible';
	//Restore orignal HTML
	document.body.innerHTML = oldPage;
}
</script>
<script type="text/javascript">
/////fungsi untuk hide button cetak
$(document).ready(function() {
$("#div1").hide();
$("#div2").hide();
});
</script>
