

<?php foreach($data1 as $data): 

	if($data->id == $pbt){
	?>
	

<table>
<tr>
			<td style="width: 12%"><img src="./assets/img/melaka_logo.jpg" alt="some_text" height="50" width="60"></td> 
			<td style="width: 88%"><br><br><font size=4 color=black>LAPORAN BAYARAN </font><?php echo strtoupper($data->nama_jabatan);?> TAHUN <?php echo $tahun;?></td>
</tr>
</table>




		<?php
		}
		endforeach;
		?>








	


