<table style="width:100%;margin-top:50%;">
		<tr>
			
			<td style="width: 12%"><img src="<?=FCPATH ?>assets/img/melaka_logo.jpg" alt="some_text" height="50" width="60"></td> 
			<!--td style="width: 12%"><img src="./assets/img/melaka_logo.jpg" alt="some_text" height="50" width="60"></td--> 
			
			<td style="width: 88%"><br><br><font size="15"><?php echo $tajuk ?> <?php echo $detail_tahun ?></font></td>
		</tr>
</table>


	<?php
	if(isset($items)){
		?>
		<table style="font-size:13px;" border="1" style="width:100%;">
			<thead>
				<tr nobr="true">
					<th>Bil</th>
					<th>Hotel</th>
					<th>No Lesen</th>
					<th>Jan</th>
					<th>Feb</th>
					<th>Mac</th>
					<th>April</th>
					<th>Mei</th>
					<th>Jun</th>
					<th>Julai</th>
					<th>Ogos</th>
					<th>Sept</th>
					<th>Okt</th>
					<th>Nov</th>
					<th>Dis</th>
					<th>Jumlah</th>
				</tr>
			</thead>
			<tbody>
				<?php
					$bil = 1;
					$j1 = 0;
					$j2 = 0;
					$j3 = 0;
					$j4 = 0;
					$j5 = 0;
					$j6 = 0;
					$j7 = 0;
					$j8 = 0;
					$j9 = 0;
					$j10 = 0;
					$j11 = 0;
					$j12 = 0;
					foreach($items as $item):
					?>
					<tr nobr="true">
						<td><?php echo $bil; $bil++; ?></td>
						<td><?php echo $item->nama_hotel; ?></td>
						<td><?php echo $item->no_lesen; ?></td>
						<?php 
						if($item->jan <= 0){
							?>
						<td><?php $j1 = $j1 + $item->jan; echo number_format($item->jan, 2); ?></td>	
						
						<?php 
						}if($item->jan  > 0){
							?>
						<td bgcolor="#CEF6D8"><?php $j1 = $j1 + $item->jan; echo number_format($item->jan, 2); ?></td>	
						
						
						<?php 
						}if($item->feb <= 0){
							?>
						<td><?php $j2 = $j2 + $item->feb; echo number_format($item->feb, 2); ?></td>	
						
						<?php 
						}if($item->feb  > 0){
							?>
						<td bgcolor="#CEF6D8"><?php $j2 = $j2 + $item->feb; echo number_format($item->feb, 2); ?></td>	
						
						
						<?php 
						}if($item->mac <= 0){
							?>
						<td><?php $j3 = $j3 + $item->mac; echo number_format($item->mac, 2); ?></td>	
						
						<?php 
						}if($item->mac  > 0){
							?>
						<td bgcolor="#CEF6D8"><?php $j3 = $j3 + $item->mac; echo number_format($item->mac, 2); ?></td>	
						
						
						<?php 
						}if($item->apr <= 0){
							?>
						<td><?php $j4 = $j4 + $item->apr; echo number_format($item->apr, 2); ?></td>	
						
						<?php 
						}if($item->apr  > 0){
							?>
						<td bgcolor="#CEF6D8"><?php $j4 = $j4 + $item->apr; echo number_format($item->apr, 2); ?></td>	
						
						
						<?php 
						}if($item->mei <= 0){
							?>
						<td><?php $j5 = $j5 + $item->mei; echo number_format($item->mei, 2); ?></td>	
						
						<?php 
						}if($item->mei  > 0){
							?>
						<td bgcolor="#CEF6D8"><?php $j5 = $j5 + $item->mei; echo number_format($item->mei, 2); ?></td>	
						
						
						
						<?php 
						}if($item->jun <= 0){
							?>
						<td><?php $j6 = $j6 + $item->jun; echo number_format($item->jun, 2); ?></td>	
						
						<?php 
						}if($item->jun  > 0){
							?>
						<td bgcolor="#CEF6D8"><?php $j6 = $j6 + $item->jun; echo number_format($item->jun, 2); ?></td>	
						<?php 
						}if($item->jul <= 0){
							?>
						<td><?php $j7 = $j7 + $item->jul; echo number_format($item->jul, 2); ?></td>	
						
						<?php 
						}if($item->jul  > 0){
							?>
						<td bgcolor="#CEF6D8"><?php $j7 = $j7 + $item->jul; echo number_format($item->jul, 2); ?></td>	

						
						<?php 
						}if($item->ogo <= 0){
							?>
						<td><?php $j8 = $j8 + $item->ogo; echo number_format($item->ogo, 2); ?></td>	
						
						<?php 
						}if($item->ogo  > 0){
							?>
						<td bgcolor="#CEF6D8"><?php $j8 = $j8 + $item->ogo; echo number_format($item->ogo, 2); ?></td>	

						
						
						<?php 
						}if($item->sep <= 0){
							?>
						<td><?php $j9 = $j9 + $item->sep; echo number_format($item->sep, 2); ?></td>	
						
						<?php 
						}if($item->sep  > 0){
							?>
						<td bgcolor="#CEF6D8"><?php $j9 = $j9 + $item->sep; echo number_format($item->sep, 2); ?></td>	

						<?php 
						}if($item->okt <= 0){
							?>
						<td><?php $j10 = $j10 + $item->okt; echo number_format($item->okt, 2); ?></td>	
						
						<?php 
						}if($item->okt  > 0){
							?>
						<td bgcolor="#CEF6D8"><?php $j10 = $j10 + $item->okt; echo number_format($item->okt, 2); ?></td>	
						<!--nov/////////////////////////////////////////////////////////////////////////////!-->							

						<?php 
						}if($item->nov <= 0){
							?>
						<td><?php $j11 = $j11 + $item->nov; echo number_format($item->nov, 2); ?></td>	
						
						<?php 
						}if($item->nov > 0){
							?>
						<td bgcolor="#CEF6D8"><?php $j11 = $j11 + $item->nov; echo number_format($item->nov, 2); ?></td>	
						<!--nov/////////////////////////////////////////////////////////////////////////////!-->							
						<?php 
						}if($item->dis <= 0){
							?>
						<td><?php $j12 = $j12 + $item->dis; echo number_format($item->dis, 2); ?></td>	
						
						<?php 
						}if($item->dis > 0){
							?>
						<td bgcolor="#CEF6D8"><?php $j12 = $j12 + $item->dis; echo number_format($item->dis, 2); ?></td>	
						<!--nov/////////////////////////////////////////////////////////////////////////////!-->
					
					
						
						
							
						<?php 
						}
						?>
						<td bgcolor="pink"><?php $jum = $item->dis + $item->nov + $item->okt + $item->sep + $item->ogo + $item->jul + $item->jun + 
						$item->mei + $item->apr + $item->mac + $item->feb + $item->jan; echo number_format($jum, 2); ?></td>
					</tr>
					<?php
					endforeach;
				?>
					<tr>
						<td>Jumlah</td>
						<td></td>
						<td></td>
						<td bgcolor="pink"><?php echo number_format($j1, 2); ?></td>
						<td bgcolor="pink"><?php echo number_format($j2, 2); ?></td>
						<td bgcolor="pink"><?php echo number_format($j3, 2); ?></td>
						<td bgcolor="pink"><?php echo number_format($j4, 2); ?></td>
						<td bgcolor="pink"><?php echo number_format($j5, 2); ?></td>
						<td bgcolor="pink"><?php echo number_format($j6, 2); ?></td>
						<td bgcolor="pink"><?php echo number_format($j7, 2); ?></td>
						<td bgcolor="pink"><?php echo number_format($j8, 2); ?></td>
						<td bgcolor="pink"><?php echo number_format($j9, 2); ?></td>
						<td bgcolor="pink"><?php echo number_format($j10, 2); ?></td>
					<td bgcolor="pink"><?php echo number_format($j11, 2); ?></td>
						<td bgcolor="pink"><?php echo number_format($j12, 2); ?></td>
						<td bgcolor="pink"><?php $total = $j1 + $j2 + $j3 + $j4 + $j5 + $j6 + $j7 + 
						$j8 + $j9 + $j10 + $j11 + $j12; echo number_format($total, 2); ?></td>
					</tr>
			</tbody>
		</table>
				<?php
	}
	?>
	

		