

<style type="text/css">

			div.scrollbar {

				height: 600px;

				overflow: auto;

				border: solid 1px #E6E6E6;

				padding: 5px;
				
				width: 1300px;

			}

		</style>
<!--script nak bagi paging tak refresh lepas click page lain!-->
<script>

var tableToExcel = (function() {

  var uri = 'data:application/vnd.ms-excel;base64,'

    , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'

    , base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }

    , format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }

  return function(table, name) {

    if (!table.nodeType) table = document.getElementById(table)

    var ctx = {worksheet: name || 'Worksheet', table: table.innerHTML}

    window.location.href = uri + base64(format(template, ctx))

  }

})()

</script>


<div style="margin-left:-5%;">	
	<?php $attributes = array('name' => 'form1','id' => '', 'class' => 'form-inline');
	echo form_open('ukt/senarai_hotel_ukt' , $attributes);
	if(isset($form1_errors)) echo $form1_errors; ?>
		<label>PBT</label>
		<select class="input span4" name="pbt" id="pbt">
			<option value="">Sila Pilih PBT</option>
			<?php
			foreach($pbts as $pbt):
			if (($_POST['pbt'])== $pbt->id){
				?>
				
				<option selected="selected" value="<?php echo $pbt->id; ?>"><?php if(isset($pbt) and $pbt->id==$pbt){ echo "selected"; } ?><?php echo $pbt->nama_jabatan; ?></option>
				<?php
					}else{
					?>
					
				<option value="<?php echo $pbt->id; ?>"><?php echo $pbt->nama_jabatan; ?></option>	
				<?php
					}
			endforeach;
			?>
		</select>
	


<label>Status Hotel</label>
		<select name="status_hotel" id="status_hotel">
				<option value="">Sila Pilih</option>
				<?php foreach($status as $sta): 
				if (($_POST['status_hotel'])== $sta->id_status){
					?>
<option selected="selected" value="<?php echo $sta->id_status; ?>"><?php if(isset($sta) and $sta->id_status==$sta){ echo "selected"; } ?><?php echo $sta->nama_status; ?></option>
				

					<!--<option selected="selected" value="<?php echo $sta->id_status; ?>"><?php echo $sta->nama_status; ?></option>!-->
					<?php
					}else{
					?>
					<option value="<?php echo $sta->id_status; ?>"><?php echo $sta->nama_status; ?></option>
					<?php
					}
				endforeach;
				?>
			</select>

<!--<label>TAHUN</label>
		<select class="input span4" name="tahun" id="tahun">
			<option value="">Sila Pilih TAHUN</option>
			<?php
			foreach($tahun as $thn):
			if (($_POST['tahun'])== $thn->tahun){
				?>
				
				<option selected="selected" value="<?php echo $thn->tahun; ?>"><?php echo $thn->tahun; ?></option>
				<?php
					}else{
					?>
					
				<option value="<?php echo $thn->tahun; ?>"><?php echo $thn->tahun; ?></option>	
				<?php
					}
			endforeach;
			?>
		</select>!-->

<input type="submit" name="btn_carian" class="btn btn-success" value="Cari" />

<div style="float:right;margin-right:-30%;" >

<a style="float:right;margin-right:480px;" href="#" onclick="tableToExcel('testTable', 'sheet1')">
						<img src="<?php echo base_url(); ?>assets/img/excel.png" alt="" style="height:50px;width:50px;margin-right:0px;margin-top:-7px;">
					</a>
</div>
<br><br>
		<div class="scrollbar" style="margin-left:-100px;">
	<table id='testTable' class="table table-bordered table-striped" style="font-size:12px;">
		

<?php foreach($id_pbt1 as $data): 

	if($data->id == $id_pbt){
	?>
<tr>
<td colspan=16>
<br>
<center>	
<font size=5 color=black>SENARAI HOTEL BERLESEN DI <?php echo strtoupper($data->nama_jabatan);?></font>
<br><br>
</center>
</td>
</tr>		
<?php
		}
		endforeach;
		?>






			<tr>
				<th style="text-align:center;">Bil</th>
				<th style="text-align:center;">PBT</th>
				<th style="text-align:center;">Kategori Hotel</th>
				<th style="text-align:center;">Nama Hotel</th>
				<th style="text-align:center;">No Lesen</th>
				<th style="text-align:center;">Nama Pemegang Lesen</th>
				<th style="text-align:center;">Alamat Pemegang Lesen</th>
				<th style="text-align:center;">Alamat Harta</th>
				<th style="text-align:center;">No Syarikat / No Kad Pengenalan</th>
				<th style="text-align:center;">No. Telefon</th>
				<th style="text-align:center;">Emel</th>
				<th style="text-align:center;">Tarikh Daftar</th>
				<th style="text-align:center;">Tarikh Tidak Aktif</th>
				<th style="text-align:center;">Tarikh Kemaskini</th>
				<th style="text-align:center;">Bil Bilik</th>
				<th style="text-align:center;">Status Hotel</th>
		
		
			<?php
				$bil = 1;
				foreach($items as $item):
				?>
				<tr>
					<td><?php echo $bil; $bil++; ?></td>
						<td><?php echo $item->nama_singkat; ?></td>
<td><?php echo $item->nama_kategori; ?></td>
					<td><?php echo $item->nama_hotel; ?></td>
					<td><?php echo $item->no_lesen; ?></td>
					<td><?php echo $item->nama_pemegang; ?></td>
					<td><?php echo $item->alamat_lesen; ?></td>
					<td><?php echo $item->alamat_harta; ?></td>
					<td><?php echo $item->noic_nosyarikat; ?></td>
					<td><?php echo $item->no_telefon; ?></td>
					<td><?php echo $item->emel; ?></td>
						<td><?php echo $item->tarikh_daftar; ?></td>
						<td><?php echo $item->tarikh_tamat; ?></td>
						<td><?php echo $item->tarikh_kemaskini; ?></td>
						<td><?php echo $item->bil_bilik; ?></td>
						<td>
						<?php echo $item->nama_status; ?>
					
						
						</td>
				</tr>
				<?php
				endforeach;
			?>
		<tr>
		<td colspan=16><p align='right'>
<font align='right' size="3" style="font-weight:bold;">LAST PRINT <?php echo $date;?></font>
</p>
		</td>


		</tr>
	</table>
	
</div>





