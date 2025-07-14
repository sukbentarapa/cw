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


<table style="padding-top:20px;">
		<tr>
			<td style="width: 2%">	<img height="12%"src="<?php echo base_url(); ?>assets/img/<?php echo $pbt->gambar_jabatan; ?>" style="margin-top:10px;height:30px;margin-bottom: 8px;float:left;margin-left:210px;">
			</td> 
		<td width="55%">
		<?php echo $pbt->nama_jabatan; ?><br>
		<?php echo $pbt->alamat; ?>
		</td>
		</tr>
</table>
	

<p>
<table border="1" cellpadding="5" cellspacing="0">
  <tr nobr="true" bgcolor="#ACAFB1"  align="center">
    <th width="45px;">Bil</th>
    <th width="133px;">Nama Hotel</th>
    <th>No Lesen</th>
    <th>Tahun</th>
    <th>Bulan</th>
    <th>Tarikh Bayaran</th>
    <th>no Resit Pbt</th> 
    <th>Jumlah</th> 
	<!--<th>60%</th>!--> 
  </tr>
  
  <?php 
  $jum = 0;
  $n = 1;
  foreach($kunci as $kuncis): ?>  
		<tr nobr="true">		
		<td align="center">
		<?php echo $n++; ?>
		</td>	 
		<td>
		<?php echo $kuncis->nama_hotel; ?>
		</td>
		<td align="center">
		<?php echo $kuncis->no_lesen; ?>
		</td>

		<td align="center">
		<?php echo $kuncis->tahun; ?>
		</td>
		<td align="center">
		<?php 
		
		if($kuncis->bulan == '1')
			echo 'Jan';
		else if($kuncis->bulan == '2')
			echo 'Feb';
		else if($kuncis->bulan == '3')
			echo 'Mac';
		else if($kuncis->bulan == '4')
			echo 'April';
		else if($kuncis->bulan == '5')
			echo 'Mei';
		else if($kuncis->bulan == '6')
			echo 'Jun';
		else if($kuncis->bulan == '7')
			echo 'Julai';
		else if($kuncis->bulan == '8')
			echo 'Ogos';
		else if($kuncis->bulan == '9')
			echo 'Sept';
		else if($kuncis->bulan == '10')
			echo 'Okt';
		else if($kuncis->bulan == '11')
			echo 'Nov';
		else if($kuncis->bulan == '12')
			echo 'Dis';
		
		//echo($kuncis->bulan);
		?>
		</td>

		<td align="center">
		<?php echo date('d/m/Y', strtotime($kuncis->tarikh_bayaran));?>
		</td>

		
		<td align="center">
		<?php echo $kuncis->resit_pbt;?>
		</td>
		

		<td align="center">
		<?php echo number_format($kuncis->bayaran, 2); ?>
		</td>
		
				
		<!-- //cara nak amik last value looping masa tambah/////////end adalah last looping...kalau nak first looping letak first<td>!-->
		<!--<td>
		<?php 
		$jum = $jum + $kuncis->jumlah*0.6;
		//echo number_format($jum, 2); 
		if ($kuncis === end($kunci))
        echo number_format($jum, 2);
		
		?>
		</td>!-->
		
	
		</tr>
			<?php endforeach;?>
		
		
		
		
		
</table>
</p>
<?php 
  $jum = 0;
  foreach($kunci as $kuncis): ?>  
  <?php 
		$jum = $jum + $kuncis->bayaran;
		//echo number_format($jum, 2); 
		if ($kuncis === end($kunci))
        //echo number_format($jum, 2);
?>
<?php endforeach;?>

<table>

  
 
		<tr>		
	
		
		
		<!-- //cara nak amik last value looping masa tambah/////////end adalah last looping...kalau nak first looping letak first<td>!-->
		
		<td>
		JUMLAH BAYARAN HOTEL KEPADA PBT : <b>RM <?php echo number_format($jum, 2);?></b>
		
		</td>
		
	
		</tr>
			
		
		
		
		
</table>

	
