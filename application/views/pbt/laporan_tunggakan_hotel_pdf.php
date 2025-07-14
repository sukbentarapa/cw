<br><br>
		<table width="100%" height="100%">
			<tr>
				<td width="10%" style="text-align: center;" >
				<!--<img src="<?php echo base_url(); ?>assets/img/melakalogo.png" alt="" width="50" height="50">-->
                  <img src="<?=FCPATH ?>assets/img/melakalogo.png" alt="" width="50" height="50">

				</td>
				<td width="90%" colspan="5" align="center">
						
						<center><font style="font-weight:bold;font-size:18px">LAPORAN TUNGGAKAN HOTEL TAHUN <?php echo $tahun;?></font></center>
											
					
				</td>
			</tr>
		</table>




<br><br>




		<table border="2" style="font-size:13px; margin-right: auto;  margin-left: auto; " width="100%">

			<!--<thead>!--><!--bukak ni balik jika nak setiap page ade tajuk border atas!-->

				<tr bgcolor="#33b8ff" align="center">

					<th width="5%">Bil</th>

					<th width="8%">Tahun</th>

					<th width="30%">Nama Hotel</th>

					<th width="19%">Jumlah Perlu Bayar</th>

					<th width="19%">Jumlah Telah Bayar</th>

					<th width="19%">Jumlah Tunggakan</th>

				</tr>

		<!--</thead>!-->

			<tbody>

				<?php

					$bil = 1;

					$j_p_b1 = 0;

					$j_t_b1 = 0;

					$j_t1 = 0;

					foreach($items as $item):

					?>

					<tr nobr="true" align="center"><!--no break true ni untuk kalau last row smbung page kedua dia akan mergekan..supaya ada tak terputus yg first dgn secnd!-->

						<td width="5%"><?php echo $bil; $bil++; ?></td>

						<td width="8%"><?php echo $item->tahun; ?></td>

						<td width="30%"><?php echo $item->nama_hotel; ?></td>


						<?php if($item->j_p_b < '0'){?>
						<td width="19%" bgcolor="red"><center><?php echo $item->j_p_b; ?></center></td>

						<?php }else{?>

						<td width="19%"><center><?php echo $item->j_p_b; ?></center></td>

						<?php }?>




						<?php if($item->t_bayar < '0'){?>
						<td width="19%" bgcolor="red"><center><?php echo $item->j_p_b; ?></center></td>

						<?php }else{?>

						<td width="19%"><center><?php echo $item->t_bayar; ?></center></td>

						<?php }?>



						
						
						<?php if($item->tunggakan > '0'){?>
						<td width="19%" bgcolor="red"><center><?php echo $item->tunggakan; ?></center></td>

						<?php }else{?>

						<td width="19%"><center><?php echo $item->tunggakan; ?></center></td>

						<?php }?>	
						



						<!--nov/////////////////////////////////////////////////////////////////////////////!-->

					
						<?php $j_p_b1 = $j_p_b1 + $item->j_p_b;?>
						<?php $j_t_b1 = $j_t_b1 + $item->t_bayar;?>	
						<?php $j_t1 = $j_t1 + $item->tunggakan;?>

					</tr>
					
					<?php

					endforeach;

				?>
					<tr bgcolor="pink" align="center" nobr="true">
					<td colspan="3"><font style="font-size:14px;font-weight:bold">JUMLAH KESELURUHAN</font></td>
					<td><center><?php echo $j_p_b1;?></center></td>
					<td><center><?php echo $j_t_b1;?></center></td>
					<td><center><?php echo $j_t1;?></center></td>
					
					</tr>
					
			</tbody>

		</table>

		

	

	



