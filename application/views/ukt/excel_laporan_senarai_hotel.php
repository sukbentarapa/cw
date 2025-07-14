

<?php
header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=Laporan_senarai_hotel.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>





<table width="90%" >
	<tr>
<?php if(empty($pbt)){?>

<td align='center' colspan='10'><font size=5 color=black>SENARAI HOTEL BERLESEN</font></td>	

<?php 
}else{
?>

<?php foreach($id_pbt as $data): 

	if($data->id == $pbt){
	?>
	
<td align='center' colspan='10'><font size=5 color=black>SENARAI HOTEL BERLESEN DI <?php echo strtoupper($data->nama_jabatan);?></font></td>
		<?php
		}
		endforeach;
		?>
<?php 
}
?>



	</tr>
</table>	
<br>
<br>
<table border='1' width="90%" >
	<tr bgcolor="#9a9e95">
		<th style="text-align:center;">Bil</th>
				<th style="text-align:center;">PBT</th>
				<th style="text-align:center;">Nama Hotel</th>
				<th style="text-align:center;">No Lesen</th>
				<th style="text-align:center;">Nama Pemegang Lesen</th>
				<th style="text-align:center;">Alamat Pemegang Lesen</th>
				<th style="text-align:center;">Alamat Harta</th>
				<th style="text-align:center;">No Syarikat / No Kad Pengenalan</th>
				<th style="text-align:center;">No. Telefon</th>
				<th style="text-align:center;">Emel</th>
				<th style="text-align:center;">Tarikh Daftar</th>
				<th style="text-align:center;">Tarikh Tamat</th>
				<th style="text-align:center;">Bil Bilik</th>
				<th style="text-align:center;">Status Hotel</th>
	
	<?php
				$bil = 1;
				foreach($items as $item):
				?>
				<tr>
					<td><?php echo $bil; $bil++; ?></td>
						<td><?php echo $item->nama_singkat; ?></td>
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
						<td><?php echo $item->bil_bilik; ?></td>
						<td>
						<?php echo $item->nama_status; ?>
					
						
						</td>
				</tr>
				<?php
				endforeach;
			?>
	
	
	
	

</table>
<br>
<div align='right'>
<font size="3" style="font-weight:bold;">LAST PRINT <?php echo $date;?></font>
</div>