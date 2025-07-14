
<?php foreach($nama_bulan as $nama): 

	if($nama->id_bulan == $bulan1){
	?>
	<table style="width:100%;margin-top:50%;">
		<tr>
			<td style="width: 12%"><img src="<?=FCPATH ?>assets/img/melaka_logo.jpg" alt="some_text" height="50" width="60"></td> 
			<td style="width: 88%"><br><br><font size="15">Laporan Hotel Dari <?php echo $nama->nama_bulan; ?> Hingga
	<?php }
	?>

	<?php if($nama->id_bulan == $bulan2){
	?>
	<?php echo $nama->nama_bulan; ?> Tahun <?php echo $tahun ?>
		
		<?php
		}
		endforeach;
		?>

</font>
</td>
</tr>
</table>

