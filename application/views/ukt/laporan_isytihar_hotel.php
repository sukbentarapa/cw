<div class="span12">	
	<?php $attributes = array('name' => 'form1','id' => '', 'class' => 'form-inline');
	echo form_open('ukt/laporan_isytihar_hotel' , $attributes);
	if(isset($form1_errors)) echo $form1_errors; ?>
		<label>PBT</label>
		<select class="input span4" name="pbt" id="pbt" required>
			<option value="">Sila Pilih PBT</option>
			<?php
			foreach($pbts as $pbt):
				?>
				<option value="<?php echo $pbt->id; ?>" <?php if(isset($id_pbt) and $pbt->id==$id_pbt){ echo "selected"; } ?>><?php echo $pbt->nama_jabatan; ?></option>
				<?php
			endforeach;
			?>
		</select>
		<label style="margin-left:28px;">Tahun</label>
		<select class="input span2" name="tahun" id="tahun" required>
			<option value="">Pilih Tahun</option>
			<?php
			foreach($tahuns as $tahun1):
				?>
				
				<option value="<?php echo $tahun1->tahun; ?>" <?php if(isset($tahun) AND $tahun == $tahun1->tahun){ echo "selected"; } ?>><?php echo $tahun1->tahun; ?></option>

				<?php
			endforeach;
			?>
		</select>
		<input type="submit" name="btn_carian" class="btn btn-success" value="Cari" />
	</form>

	

<?php
	if(!empty($_POST['btn_carian'])){
		?>

<a style="float:right;" href="<?php echo base_url(); ?>index.php/ukt/export_excel_laporan_bayaran/<?php echo $tahun; ?>/<?php echo $id_pbt; ?>">
						<img src="<?php echo base_url(); ?>assets/img/excel.png" alt="" style="height:45px;width:45px">
					</a>
					<a style="float:right;margin-top:3px;" target="_blank" href="<?php echo base_url(); ?>index.php/ukt/export_pdf_laporan_bayaran/<?php echo $tahun; ?>/<?php echo $id_pbt; ?>">
						<img src="<?php echo base_url(); ?>assets/img/pdf.png" alt="" style="height:38px;width:38px">
					</a>
	<?php
	}
	?>




				
				
		



	<div class="span12" style="margin:0;">
	<?php
	if(isset($items)){
		?>
		<table class="table table-bordered" style="font-size:13px;">
			<thead>
				<tr>
					<th width="7px;">Bil</th>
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
					<tr>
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
						<td bgcolor='#58FA82'><?php $j1 = $j1 + $item->jan; echo number_format($item->jan, 2); ?></td>	
						
						
						<?php 
						}if($item->feb <= 0){
							?>
						<td><?php $j2 = $j2 + $item->feb; echo number_format($item->feb, 2); ?></td>	
						
						<?php 
						}if($item->feb  > 0){
							?>
						<td bgcolor='#58FA82'><?php $j2 = $j2 + $item->feb; echo number_format($item->feb, 2); ?></td>	
						
						
						<?php 
						}if($item->mac <= 0){
							?>
						<td><?php $j3 = $j3 + $item->mac; echo number_format($item->mac, 2); ?></td>	
						
						<?php 
						}if($item->mac  > 0){
							?>
						<td bgcolor='#58FA82'><?php $j3 = $j3 + $item->mac; echo number_format($item->mac, 2); ?></td>	
						
						
						<?php 
						}if($item->apr <= 0){
							?>
						<td><?php $j4 = $j4 + $item->apr; echo number_format($item->apr, 2); ?></td>	
						
						<?php 
						}if($item->apr  > 0){
							?>
						<td bgcolor='#58FA82'><?php $j4 = $j4 + $item->apr; echo number_format($item->apr, 2); ?></td>	
						
						
						<?php 
						}if($item->mei <= 0){
							?>
						<td><?php $j5 = $j5 + $item->mei; echo number_format($item->mei, 2); ?></td>	
						
						<?php 
						}if($item->mei  > 0){
							?>
						<td bgcolor='#58FA82'><?php $j5 = $j5 + $item->mei; echo number_format($item->mei, 2); ?></td>	
						
						
						
						<?php 
						}if($item->jun <= 0){
							?>
						<td><?php $j6 = $j6 + $item->jun; echo number_format($item->jun, 2); ?></td>	
						
						<?php 
						}if($item->jun  > 0){
							?>
						<td bgcolor='#58FA82'><?php $j6 = $j6 + $item->jun; echo number_format($item->jun, 2); ?></td>	
						<?php 
						}if($item->jul <= 0){
							?>
						<td><?php $j7 = $j7 + $item->jul; echo number_format($item->jul, 2); ?></td>	
						
						<?php 
						}if($item->jul  > 0){
							?>
						<td bgcolor='#58FA82'><?php $j7 = $j7 + $item->jul; echo number_format($item->jul, 2); ?></td>	

						
						<?php 
						}if($item->ogo <= 0){
							?>
						<td><?php $j8 = $j8 + $item->ogo; echo number_format($item->ogo, 2); ?></td>	
						
						<?php 
						}if($item->ogo  > 0){
							?>
						<td bgcolor='#58FA82'><?php $j8 = $j8 + $item->ogo; echo number_format($item->ogo, 2); ?></td>	

						
						
						<?php 
						}if($item->sep <= 0){
							?>
						<td><?php $j9 = $j9 + $item->sep; echo number_format($item->sep, 2); ?></td>	
						
						<?php 
						}if($item->sep  > 0){
							?>
						<td bgcolor='#58FA82'><?php $j9 = $j9 + $item->sep; echo number_format($item->sep, 2); ?></td>	

						<?php 
						}if($item->okt <= 0){
							?>
						<td><?php $j10 = $j10 + $item->okt; echo number_format($item->okt, 2); ?></td>	
						
						<?php 
						}if($item->okt  > 0){
							?>
						<td bgcolor='#58FA82'><?php $j10 = $j10 + $item->okt; echo number_format($item->okt, 2); ?></td>	
						<!--nov/////////////////////////////////////////////////////////////////////////////!-->							

						<?php 
						}if($item->nov <= 0){
							?>
						<td><?php $j11 = $j11 + $item->nov; echo number_format($item->nov, 2); ?></td>	
						
						<?php 
						}if($item->nov > 0){
							?>
						<td bgcolor='#58FA82'><?php $j11 = $j11 + $item->nov; echo number_format($item->nov, 2); ?></td>	
						<!--nov/////////////////////////////////////////////////////////////////////////////!-->							
						<?php 
						}if($item->dis <= 0){
							?>
						<td><?php $j12 = $j12 + $item->dis; echo number_format($item->dis, 2); ?></td>	
						
						<?php 
						}if($item->dis > 0){
							?>
						<td bgcolor='#58FA82'><?php $j12 = $j12 + $item->dis; echo number_format($item->dis, 2); ?></td>	
						<!--nov/////////////////////////////////////////////////////////////////////////////!-->
					
					
						
						
							
						<?php 
						}
						?>
						<td bgcolor='pink'><?php $jum = $item->dis + $item->nov + $item->okt + $item->sep + $item->ogo + $item->jul + $item->jun + 
						$item->mei + $item->apr + $item->mac + $item->feb + $item->jan; echo number_format($jum, 2); ?></td>
					</tr>
					<?php
					endforeach;
				?>
					<tr>
						<td>Jumlah</td>
						<td></td>
						<td></td>
						<td bgcolor='pink'><?php echo number_format($j1, 2); ?></td>
						<td bgcolor='pink'><?php echo number_format($j2, 2); ?></td>
						<td bgcolor='pink'><?php echo number_format($j3, 2); ?></td>
						<td bgcolor='pink'><?php echo number_format($j4, 2); ?></td>
						<td bgcolor='pink'><?php echo number_format($j5, 2); ?></td>
						<td bgcolor='pink'><?php echo number_format($j6, 2); ?></td>
						<td bgcolor='pink'><?php echo number_format($j7, 2); ?></td>
						<td bgcolor='pink'><?php echo number_format($j8, 2); ?></td>
						<td bgcolor='pink'><?php echo number_format($j9, 2); ?></td>
						<td bgcolor='pink'><?php echo number_format($j10, 2); ?></td>
					<td bgcolor='pink'><?php echo number_format($j11, 2); ?></td>
						<td bgcolor='pink'><?php echo number_format($j12, 2); ?></td>
						<td bgcolor='pink'><?php $total = $j1 + $j2 + $j3 + $j4 + $j5 + $j6 + $j7 + 
						$j8 + $j9 + $j10 + $j11 + $j12; echo number_format($total, 2); ?></td>
					</tr>
			</tbody>
		</table>
		<table class="table">
			<tr>
				<td>
					<a style="float:right;" href="<?php echo base_url(); ?>index.php/ukt/export_excel_laporan_bayaran/<?php echo $tahun; ?>/<?php echo $id_pbt; ?>">
						<img src="<?php echo base_url(); ?>assets/img/excel.png" alt="" style="height:45px;width:45px">
					</a>
					<a style="float:right;margin-top:3px;" href="<?php echo base_url(); ?>index.php/ukt/export_pdf_laporan_bayaran/<?php echo $tahun; ?>/<?php echo $id_pbt; ?>">
						<img src="<?php echo base_url(); ?>assets/img/pdf.png" alt="" style="height:38px;width:38px">
					</a>
				</td>			</tr>
		</table>
		<?php
	}
	?>
	<?php echo $this->pagination->create_links(); ?>
</div>
