<?php foreach($data1 as $data): 

	if($data->id == $hotel){
	?>
	<table style="width:100%;margin-top:50%;">
		<tr>
			<td style="width: 12%"><img src="./assets/img/melaka_logo.jpg" alt="some_text" height="50" width="60"></td> 
			<td style="width: 88%"><br><br><font size="15">Laporan Hotel <?php echo $data->nama_hotel; ?> Tahun <?php echo $detail_tahun ?></font></td>
		</tr>
	</table>


		<?php
		}
		endforeach;
		?>

		

