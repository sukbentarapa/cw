<?php
header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=Senarai_Hotel.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>


<style>

.hr {
	display: inline-block;
	width: 200px;
    padding: 10px;
	border-bottom: 1px solid #ccc;
}

</style>


<table style="padding-top:20px;" width="100%">
		<tr>
			<td colspan="2"><img height="13%"src="<?php echo base_url(); ?>assets/img/<?php echo $pbt->gambar_jabatan; ?>" style="margin-top:10px;height:30px;margin-bottom: 8px;float:left;margin-left:50px;">
			</td> 
		<td width="50%">
		<?php echo $pbt->nama_jabatan; ?><br>
		<?php echo $pbt->alamat; ?>
		</td>
		</tr>
</table>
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
<br><br>
<div>
<font size="3" style="font-weight: bold;">JUMLAH KESELURUHAN : RM<?php echo number_format($jum, 2);?></font>			
</div>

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
		</center>
	







		<table class="table table-bordered table-striped" style="font-size:13px;">
			<thead>
				<tr bgcolor="#ACAFB1">
					<th width="40px;" style="text-align:center;">Bil</th>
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
<div>
<font size="3" style="font-weight: bold;">JUMLAH KESELURUHAN : RM<?php echo number_format($jum, 2);?></font>			
</div>
	