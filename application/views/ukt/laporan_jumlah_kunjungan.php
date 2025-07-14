



<div class="span12">	
	<?php $attributes = array('name' => 'form1','id' => '', 'class' => 'form-inline');
	echo form_open('ukt/laporan_jumlah_kunjungan' , $attributes);
	if(isset($form1_errors)) echo $form1_errors; ?>
		
		
		Tarikh Kunjungan Dari <input name="tarikh_dari" id="tarikh_dari" class="input span2" type="text" required>&nbsp;&nbsp;&nbsp;
		Tarikh Kunjungan Hingga <input name="tarikh_hingga" id="tarikh_hingga" class="input span2" type="text" required>&nbsp;&nbsp;&nbsp;
				
		PBT<select class="input span2" name="pbt" id="pbt" required>
			<option value="">Pilih PBT</option>
			<?php
			foreach($pbts as $pbt):
			?>	
			<option value="<?php echo $pbt->id; ?>" <?php if(isset($pbt) AND $pbt == $$pbt->id){ echo "selected"; } ?>><?php echo $pbt->nama_jabatan; ?></option>

			<?php
			endforeach;
			?>
		</select>
		<input type="submit" name="btn_carian" class="btn btn-success" value="Cari" />
	</form>
</div>





<?php if(!empty($_POST['btn_carian'])){?>
<!--LAPORAN JUMLAH PENGUNJUNG DARI <?php echo date("d/m/Y", strtotime($_POST['tarikh_dari'])); ?> HINGGA <?php echo date("d/m/Y", strtotime($_POST['tarikh_hingga'])); ?>
<br><br>!-->
<a href="#" title="Muat Turun" style="float:right;" onclick="tableToExcel('testTable', 'sheet1')">

						<img src="<?php echo base_url(); ?>assets/img/excel.png" alt="" style="height:45px;width:45px"></img>

					</a>
<div id='testTable'>

<table class="table table-bordered table-striped">
<tr>
<td colspan='6'>
<center>
<font size="5" style="font-weight:bold;">LAPORAN JUMLAH PENGUNJUNG DARI <?php echo date("d/m/Y", strtotime($_POST['tarikh_dari'])); ?> HINGGA <?php echo date("d/m/Y", strtotime($_POST['tarikh_hingga'])); ?>
</font></center>
</td>
</tr>
<tr>
<td>
<center>
Bil
</center>
</td>

<td>
<center>
NAMA HOTEL
</center>
</td>

<td>
<center>
JUMLAH BILIK
</center>
</td>


<td>
<center>
JUMLAH PENGUNJUNG
</center>
</td>

<td>
<center>
ALAMAT
</center>
</td>


<td>
<center>
PBT
</center>
</td>
</tr>

<?php
$bil = 1;
foreach($items as $itm):
?>
<tr>

<td><center>
<?php echo $bil; $bil++; ?>
</center>
</td>
<td>
<?php echo ucwords(strtolower($itm->nama_hotel));?>			
</center>			
</td>
<td><center><?php echo $itm->bilik;?>
</center>
</td>

<td><center><?php echo $itm->jum_kunjung;?>
</center>
</td>

<td><center><?php echo ucwords(strtolower($itm->alamat_harta));?>
</center>
</td>

<td>
<center>
<?php echo $itm->pbt;?>
</center>
</td>



</tr>



<?php
			endforeach;
			?>
</table>
	


</div>			
			





<?php }
?>







</div>



	
  <script>
  $( function() {
    $( "#tarikh_dari" ).datepicker({ dateFormat: 'yy-mm-dd' });
$( "#tarikh_hingga" ).datepicker({ dateFormat: 'yy-mm-dd' });
  } );
  </script>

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