<style>

.hr {
	display: inline-block;
	width: 1150px;
    padding: 10px;
	border-bottom: 1px solid #ccc;
}

</style>



<div class="span12">	
	<?php $attributes = array('name' => 'form1','id' => '', 'class' => 'form-inline');
	echo form_open('pbt/senarai_enampuluh' , $attributes);
	if(isset($form1_errors)) echo $form1_errors; ?>
	


<br>	<br>
		<label style="margin-left:168px;">Bulan</label>
		<select class="input span2" name="bulan" id="bulan">
			<option value="">Pilih Bulan</option>
			<?php
			foreach($bulan as $bulans):
				?>
<option value="<?php echo $bulans->id_bulan; ?>"<?php if(isset($bulan1) and $bulan1==$bulans->id_bulan){ echo "selected"; }  ?>><?php echo $bulans->nama_bulan; ?></option>
				<?php
			endforeach;
			?>
		</select>
		
		<label style="margin-left:20px;">Tahun</label>
		<select class="input span2" name="tahun" id="tahun">
			<option value="">Pilih Tahun</option>
			<?php
			foreach($tahuns as $tahun2):
				?>
				<option value="<?php echo $tahun2->tahun; ?>"<?php if(isset($tahun1) and $tahun1==$tahun2->tahun){ echo "selected"; }  ?>><?php echo $tahun2->tahun; ?></option>
				<?php
			endforeach;
			?>
		</select>

		


		<input type="submit" name="btn_carian" class="btn btn-success" value="Cari" />
	</form>
</div>


<div class="span12" style="margin-left:0;">
	<?php
	if(isset($items)){
		$count = count($items);
		if($count > 0){
		?>
		<center>
			<h3>Senarai Semak Hotel Bagi Bayaran 60% pada UKT
			<br>
			<?php 
		if($bulan1 == '1')
			echo 'Januari';
		else if($bulan1 == '2')
			echo 'Februari';
		else if($bulan1 == '3')
			echo 'Mac';
		else if($bulan1 == '4')
			echo 'April';
		else if($bulan1 == '5')
			echo 'Mei';
		else if($bulan1 == '6')
			echo 'Jun';
		else if($bulan1 == '7')
			echo 'Julai';
		else if($bulan1 == '8')
			echo 'Ogos';
		else if($bulan1 == '9')
			echo 'September';
		else if($bulan1 == '10')
			echo 'Oktober';
		else if($bulan1 == '11')
			echo 'November';
		else if($bulan1 == '12')
			echo 'Disember';
		
		//echo($kuncis->bulan);
		?> <?php echo $tahun1; ?></h3>
			<!--<h4>bagi tahun <?php echo $tahun; ?></h4>!-->
		</center>
	
<div class="hr"></div>

<table>
	<?php 
  $jum = 0;
  foreach($items as $item): ?>  
  <?php 
		$jum = $jum + $item->bayaran;
		//echo number_format($jum, 2); 
		if ($item === end($items))
        //echo number_format($jum, 2);
?>
<?php endforeach;?>
<tr>

<td style="text-align:center;font-weight: bold;"><font size="3" style="font-weight: bold;">JUMLAH KESELURUHAN : RM <?php echo number_format($jum, 2);?></font></td>
<td><a style="float:center;" href="<?php echo base_url(); ?>index.php/pbt/export_listenampuluh/<?php echo $bulan1; ?>/<?php echo $tahun1; ?>/<?php echo $id_pbt1; ?>"><img src="<?php echo base_url(); ?>assets/img/excel.png" alt="" style="height:45px;width:45px"></a></td>
				
</tr>

</table>




		<table class="table table-bordered table-striped" style="font-size:13px;">
			<thead>
				<tr bgcolor="#ACAFB1">
					<th style="text-align:center;">Bil</th>
					<th style="text-align:center;">Nama Hotel</th>
					<th width="90px;">No Lesen</th>
					<th width="140px;">Tahun</th>
					<th style="text-align:center;">Bulan</th>
					<th style="text-align:center;">Jumlah</th>
					<th style="text-align:center;" width="120px;">Tarikh Bayaran</th>
					<th style="text-align:center;" width="90px;">No Resit Pbt</th>
				</tr>
			</thead>
			<tbody>
			</tr>
				 <?php 
				$jum = 0;
				$n = 1;
				foreach($items as $item): ?>  
				<td style="text-align:center;"><?php echo $n++; ?></td>
				<td><?php echo $item->nama_hotel; ?></td>
				<td style="text-align:center;"><?php echo $item->no_lesen; ?></td>
				<td style="text-align:center;"><?php echo $item->tahun; ?></td>
				<td style="text-align:center;"><?php 
		
		if($item->bulan == '1')
			echo 'Jan';
		else if($item->bulan == '2')
			echo 'Feb';
		else if($item->bulan == '3')
			echo 'Mac';
		else if($item->bulan == '4')
			echo 'April';
		else if($item->bulan == '5')
			echo 'Mei';
		else if($item->bulan == '6')
			echo 'Jun';
		else if($item->bulan == '7')
			echo 'Julai';
		else if($item->bulan == '8')
			echo 'Ogos';
		else if($item->bulan == '9')
			echo 'Sept';
		else if($item->bulan == '10')
			echo 'Okt';
		else if($item->bulan == '11')
			echo 'Nov';
		else if($item->bulan == '12')
			echo 'Dis';
		
		//echo($kuncis->bulan);
		?>
</td>
				<td style="text-align:center;"><?php echo $item->bayaran; ?></td>
				<td style="text-align:center;"><?php echo $item->tarikh_bayaran; ?></td>
				<td style="text-align:center;"><?php echo $item->resit_pbt; ?></td>
				<tr>
				<?php endforeach;?>
		
				
				</tr>
			</tbody>
		
</table>
</p>
<?php 
  $jum = 0;
  foreach($items as $item): ?>  
  <?php 
		$jum = $jum + $item->bayaran;
		//echo number_format($jum, 2); 
		if ($item === end($items))
        //echo number_format($jum, 2);
?>
<?php endforeach;?>
<tr>

<td style="text-align:center;font-weight: bold;"><font size="3" style="font-weight: bold;">JUMLAH KESELURUHAN : RM <?php echo number_format($jum, 2);?></font></td>

</tr>

<table>
		</table>

		<?php
		}else{
			?>
			<div class="alert">
				Tiada laporan berjaya ditemui
			</div>
			<?php
		}
	}
	?>
</div>
<script type="text/javascript">
$(document).ready(function(){

});
</script>