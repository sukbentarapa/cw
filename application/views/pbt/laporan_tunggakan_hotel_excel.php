<?php

header("Content-type: application/octet-stream");

header("Content-Disposition: attachment; filename=Laporan_Hotel.xls");

header("Pragma: no-cache");

header("Expires: 0");

?>

		<table width="100%" height="100%">
			<tr>
				<td width="40%" style="text-align: center;" >
						<img src="<?php echo base_url(); ?>assets/img/melakalogo.png" alt="" width="50" height="50">
					
											
					
				</td>
				<td width="70%" colspan="5">
						
						<center><font>LAPORAN TUNGGAKAN HOTEL TAHUN <?php echo $tahun;?></font></center>
											
					
				</td>
			</tr>
		</table>




<br><br>




		<table class="table table-bordered" border="2" style="font-size:13px;">

			<thead>

				<tr bgcolor="#33b8ff">

					<th width="10px;">Bil</th>

					<th>Tahun</th>

					<th>Nama Hotel</th>

					<th>Jumlah Perlu Bayar</th>

					<th>Jumlah Telah Bayar</th>

					<th>Jumlah Tunggakan</th>

				</tr>

			</thead>

			<tbody>

				<?php

					$bil = 1;

					$j_p_b1 = 0;

					$j_t_b1 = 0;

					$j_t1 = 0;

					foreach($items as $item):

					?>

					<tr>

						<td><?php echo $bil; $bil++; ?></td>

						<td><?php echo $item->tahun; ?></td>

						<td><?php echo $item->nama_hotel; ?></td>


						<?php if($item->j_p_b < '0'){?>
						<td bgcolor="red"><center><?php echo $item->j_p_b; ?></center></td>

						<?php }else{?>

						<td><center><?php echo $item->j_p_b; ?></center></td>

						<?php }?>




						<?php if($item->t_bayar < '0'){?>
						<td bgcolor="red"><center><?php echo $item->j_p_b; ?></center></td>

						<?php }else{?>

						<td><center><?php echo $item->t_bayar; ?></center></td>

						<?php }?>



						
						
						<?php if($item->tunggakan > '0'){?>
						<td bgcolor="red"><center><?php echo $item->tunggakan; ?></center></td>

						<?php }else{?>

						<td><center><?php echo $item->tunggakan; ?></center></td>

						<?php }?>	
						



						<!--nov/////////////////////////////////////////////////////////////////////////////!-->

					
						<?php $j_p_b1 = $j_p_b1 + $item->j_p_b;?>
						<?php $j_t_b1 = $j_t_b1 + $item->t_bayar;?>	
						<?php $j_t1 = $j_t1 + $item->tunggakan;?>

					</tr>
					
					<?php

					endforeach;

				?>
					<tr bgcolor="pink">
					<td colspan="3">JUMLAH KESELURUHAN</td>
					<td><center><?php echo $j_p_b1;?></center></td>
					<td><center><?php echo $j_t_b1;?></center></td>
					<td><center><?php echo $j_t1;?></center></td>
					
					</tr>
					
			</tbody>

		</table>

		

	

	



