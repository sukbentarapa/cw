



<div class="span12">	
	<?php $attributes = array('name' => 'form1','id' => '', 'class' => 'form-inline');
	echo form_open('ukt/laporan_jumlah_kunjungan' , $attributes);
	if(isset($form1_errors)) echo $form1_errors; ?>
		
		
		Tarikh Kunjungan Dari <input name="tarikh_dari" id="tarikh_dari" class="input span2" type="text">&nbsp;&nbsp;&nbsp;
		Tarikh Kunjungan Hingga <input name="tarikh_hingga" id="tarikh_hingga" class="input span2" type="text">&nbsp;&nbsp;&nbsp;
				
		PBT<select class="input span2" name="pbt" id="pbt">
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
<div class="span12" style="margin-left:0;">

<?php if(!empty($_POST['btn_carian'])){?>


 <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <script type="text/javascript">
    google.charts.load("current", {packages:['corechart']});
    google.charts.setOnLoadCallback(drawChart);
    function drawChart() {
      var data = google.visualization.arrayToDataTable([
        ["Element", "Density", { role: "style" } ],
        ["Copper", 8.94, "#b87333"],
        ["Silver", 10.49, "silver"],
        ["Gold", 19.30, "gold"],
        ["Platinum", 21.45, "color: #e5e4e2"]
      ]);

      var view = new google.visualization.DataView(data);
      view.setColumns([0, 1,
                       { calc: "stringify",
                         sourceColumn: 1,
                         type: "string",
                         role: "annotation" },
                       2]);

      var options = {
        title: "Density of Precious Metals, in g/cm^3",
        width: 600,
        height: 400,
        bar: {groupWidth: "95%"},
        legend: { position: "none" },
      };
      var chart = new google.visualization.ColumnChart(document.getElementById("columnchart_values"));
      chart.draw(view, options);
  }
  </script>
<div id="columnchart_values" style="width: 900px; height: 300px;"></div>




<?php }
?>







</div>



	
  <script>
  $( function() {
    $( "#tarikh_dari" ).datepicker({ dateFormat: 'yy-mm-dd' });
$( "#tarikh_hingga" ).datepicker({ dateFormat: 'yy-mm-dd' });
  } );
  </script>