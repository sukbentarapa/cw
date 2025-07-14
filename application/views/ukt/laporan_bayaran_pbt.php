<div class="span12">	
	<?php $attributes = array('name' => 'form1','id' => '', 'class' => 'form-inline span10 offset2');
	echo form_open('ukt/laporan_bayaran_pbt' , $attributes);
	if(isset($form1_errors)) echo $form1_errors; ?>
		<label>PBT</label>
		<select class="input span4" name="pbt" id="pbt">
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
		<select class="input span2" name="tahun" id="tahun">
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
if(isset($hasils)){
	?>
	<table class="table table-bordered table-striped" style="font-size:13px;">
		<thead>
			<tr>
				<th style='text-align:center;'>Bulan</th>
				<th style='text-align:center;'>Tahun</th>
				<th style='text-align:center;'>Tarikh Akhir Bayaran</th>
				<th style='text-align:center;'>Jumlah Terimaan</th>
				<th style='text-align:center;'>60% Akuan Amanah</th>
				<th style='text-align:center;'>40% Hasil PBT</th>
				<th style='text-align:center;'>Jumlah Telah Dibayar</th>
				<th style='text-align:center;'>Baki Perlu Dibayar</th>
				<th style='text-align:center;'>Tarikh Bayaran</th>
				<th style='text-align:center;'>No. Resit Rasmi</th>
			</tr>
		</thead>
		<tbody>
			<?php
			for($i = 1; $i <= 12; $i++){
				$bulan = '';
				switch ($i) {
					case 1:
						$bulan = "Januari";
						break;
					case 2:
						$bulan = "Februari";
						break;
					case 3:
						$bulan = "Mac";
						break;
					case 4:
						$bulan = "April";
						break;
					case 5:
						$bulan = "Mei";
						break;
					case 6:
						$bulan = "Jun";
						break;
					case 7:
						$bulan = "Julai";
						break;
					case 8:
						$bulan = "Ogos";
						break;
					case 9:
						$bulan = "September";
						break;
					case 10:
						$bulan = "Oktober";
						break;
					case 11:
						$bulan = "November";
						break;
					case 12:
						$bulan = "Disember";
						break;
				}
				?>
		
			<tr>
				<td style='text-align:center;'><?php echo $bulan; ?></td>
				<td style='text-align:center;'><?php echo $tahun; ?></td>
				<td style='text-align:center;'>
					<?php
					foreach($takwins as $takwin):
						if($takwin->bulan == $i){
							echo $takwin->tarikh_pbt;
						}
					endforeach
					?>
				</td>
				<td style='text-align:center;'>
					<?php
					$jumlah = 0;
					foreach($bayarans as $bayaran):
						if($bayaran->bulan == $i){
							$jumlah = $bayaran->terimaan;
							echo number_format($jumlah,2);
						}
					endforeach;
					?>
				</td>
				<td style='text-align:center;'>
					<?php
					$hasil_60 = $jumlah * 60/100;
					echo number_format($hasil_60,2);
					?>
				</td>
				<td style='text-align:center;'>
					<?php
					$hasil_40 = $jumlah * 40/100;
					echo number_format($hasil_40,2);
					?>
				</td>
				<td style='text-align:center;'>
					<?php
					$bayaran = 0;
					foreach($hasils as $hasil):
						if($hasil->bulan == $i){
							$bayaran = $hasil->bayaran;
							echo number_format($hasil->bayaran,2);
						}
					endforeach;
					?>
				</td>
				<td style='text-align:center;'>
					<?php
					echo number_format($hasil_60 - $bayaran,2);
					?>
				</td>
				<td style='text-align:center;'>
					<?php
					$resit = '';
					foreach($hasils as $hasil):
						if($hasil->bulan == $i){
							$resit = $hasil->no_resit_kn;
							echo $hasil->tarikh_bayar;
						}
					endforeach;
					?>
				</td>
				<td style='text-align:center;'>
					<?php
						echo $resit; 
					?>
				</td>
			</tr>
		<?php
		}
		?>
			
			
		<td colspan="3" align="center" style="text-align:center;">
			<font style='font-weight:bold;'>JUMLAH</font>
			</td>	
			
		<td align="center" style='text-align:center;'>
			<?php 
  			$jum = 0;
  			foreach($bayarans as $bayaran): ?>  
  			<?php 
			$jum = $jum + $bayaran->terimaan;
			//echo number_format($jum, 2); 
			if ($bayarans === end($bayaran))
        		//echo number_format($jum, 2);
			?>
			<?php endforeach;?>

			<font style='font-weight:bold;'><?php echo number_format($jum, 2);?></font>
			</td>	
			
				<td align="center" style='text-align:center;'>
			<?php 
  			$jum60 = 0;
  			foreach($bayarans as $bayaran): ?>  
  			<?php
			$hasil_60 = $bayaran->terimaan * 60/100;
			$jum60 = $jum60 + $hasil_60;
			//echo number_format($jum, 2); 
			if ($bayarans === end($bayaran))
        		//echo number_format($jum, 2);
			?>
			<?php endforeach;?>

			<font style='font-weight:bold;text-align:center;'><?php echo number_format($jum60, 2);?></font>
			</td>
			
				<td align="center" style='text-align:center;'>
			<?php 
  			$jum = 0;
  			foreach($bayarans as $bayaran): ?>  
  			<?php
			$hasil_40 = $bayaran->terimaan * 40/100;
			$jum = $jum + $hasil_40;
			//echo number_format($jum, 2); 
			if ($bayarans === end($bayaran))
        		//echo number_format($jum, 2);
			?>
			<?php endforeach;?>

			<font style='font-weight:bold;'><?php echo number_format($jum, 2);?></font>
			</td>
			
			
			<td align="center" style='text-align:center;'>
			<?php 
  			$jumbyr = 0;
  			foreach($hasils as $hasil): ?>  
  			<?php
			$jumbyr = $jumbyr + $hasil->bayaran;
			//echo number_format($jum, 2); 
			if ($hasils === end($hasil))
        		//echo number_format($jum, 2);
			?>
			<?php endforeach;?>

			<font style='font-weight:bold;'><?php echo number_format($jumbyr, 2);?></font>
			</td>
			
				
			<td align="center" style='text-align:center;'>
			
  			
  			<?php
			$jum = $jum60 - $jumbyr;
			?>
		

			<font style='font-weight:bold;'><?php echo number_format($jum, 2);?></font>
			</td>
			
			<td colspan='2'>
			
			</td>
	
			
			
		</tbody>
	</table>
	
	<table class="table">
		<tr>
			<td>
				<a style="float:right;" href="<?php echo base_url(); ?>index.php/ukt/export_excel_bayaran_pbt/<?php echo $id_pbt; ?>/<?php echo $tahun; ?>" target="_blank"">
					<img src="<?php echo base_url(); ?>assets/img/excel.png" alt="" style="height:45px;width:45px">
				</a>
				<a style="float:right;margin-top:3px;" href="<?php echo base_url(); ?>index.php/ukt/export_pdf_bayaran_pbt/<?php echo $id_pbt; ?>/<?php echo $tahun; ?>" target="_blank"">
					<img src="<?php echo base_url(); ?>assets/img/pdf.png" alt="" style="height:38px;width:38px">
				</a>
			</td>
		</tr>
	</table>
	<?php
	}
?>
</div>