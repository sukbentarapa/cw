<div style="margin-left:0px;">
		<font size="4">LAPORAN KUTIPAN HOTEL</font>
		<br><br>
</div>



<div class="span6 offset4">	

	<?php $attributes = array('name' => 'form1','id' => '', 'class' => 'form-inline');
	echo form_open('pbt/laporan_ringkasan_total' , $attributes);
	if(isset($form1_errors)) echo $form1_errors; ?>
		
		<label style="margin-left:45px;">Bulan Mula</label>
		<select class="input span2" name="bulan1" id="bulan1">
			<option value="">Pilih Bulan</option>
			<option value="1" <?php if(isset($bulan1) AND $bulan1 == 1){ echo "selected"; } ?>>Januari</option>
			<option value="2" <?php if(isset($bulan1) AND $bulan1 == 2){ echo "selected"; } ?>>Februari</option>
			<option value="3" <?php if(isset($bulan1) AND $bulan1 == 3){ echo "selected"; } ?>>Mac</option>
			<option value="4" <?php if(isset($bulan1) AND $bulan1 == 4){ echo "selected"; } ?>>April</option>
			<option value="5" <?php if(isset($bulan1) AND $bulan1 == 5){ echo "selected"; } ?>>Mei</option>
			<option value="6" <?php if(isset($bulan1) AND $bulan1 == 6){ echo "selected"; } ?>>Jun</option>
			<option value="7" <?php if(isset($bulan1) AND $bulan1 == 7){ echo "selected"; } ?>>Julai</option>
			<option value="8" <?php if(isset($bulan1) AND $bulan1 == 8){ echo "selected"; } ?>>Ogos</option>
			<option value="9" <?php if(isset($bulan1) AND $bulan1 == 9){ echo "selected"; } ?>>September</option>
			<option value="10" <?php if(isset($bulan1) AND $bulan1 == 10){ echo "selected"; } ?>>Oktober</option>
			<option value="11" <?php if(isset($bulan1) AND $bulan1 == 11){ echo "selected"; } ?>>November</option>
			<option value="12" <?php if(isset($bulan1) AND $bulan1 == 12){ echo "selected"; } ?>>Disember</option>
		</select>
		
		<label style="margin-left:28px;">Bulan Akhir</label>
		<select class="input span2" name="bulan2" id="bulan2">
			<option value="">Pilih Bulan</option>
			<option value="1" <?php if(isset($bulan2) AND $bulan2 == 1){ echo "selected"; } ?>>Januari</option>
			<option value="2" <?php if(isset($bulan2) AND $bulan2 == 2){ echo "selected"; } ?>>Februari</option>
			<option value="3" <?php if(isset($bulan2) AND $bulan2 == 3){ echo "selected"; } ?>>Mac</option>
			<option value="4" <?php if(isset($bulan2) AND $bulan2 == 4){ echo "selected"; } ?>>April</option>
			<option value="5" <?php if(isset($bulan2) AND $bulan2 == 5){ echo "selected"; } ?>>Mei</option>
			<option value="6" <?php if(isset($bulan2) AND $bulan2 == 6){ echo "selected"; } ?>>Jun</option>
			<option value="7" <?php if(isset($bulan2) AND $bulan2 == 7){ echo "selected"; } ?>>Julai</option>
			<option value="8" <?php if(isset($bulan2) AND $bulan2 == 8){ echo "selected"; } ?>>Ogos</option>
			<option value="9" <?php if(isset($bulan2) AND $bulan2 == 9){ echo "selected"; } ?>>September</option>
			<option value="10" <?php if(isset($bulan2) AND $bulan2 == 10){ echo "selected"; } ?>>Oktober</option>
			<option value="11" <?php if(isset($bulan2) AND $bulan2 == 11){ echo "selected"; } ?>>November</option>
			<option value="12" <?php if(isset($bulan2) AND $bulan2 == 12){ echo "selected"; } ?>>Disember</option>
		</select>
		



		<label>Tahun</label>
		<select class="input span3" name="tahun" id="tahun">
			<option value="">Pilih Tahun</option>
			<option value="2012" <?php if(isset($tahun) AND $tahun == 2012){ echo "selected"; } ?>>2012</option>
			<option value="2013" <?php if(isset($tahun) AND $tahun == 2013){ echo "selected"; } ?>>2013</option>
			<option value="2014" <?php if(isset($tahun) AND $tahun == 2014){ echo "selected"; } ?>>2014</option>
			<option value="2015" <?php if(isset($tahun) AND $tahun == 2015){ echo "selected"; } ?>>2015</option>
			<option value="2016" <?php if(isset($tahun) AND $tahun == 2016){ echo "selected"; } ?>>2016</option>

		</select>
		<input type="submit" name="btn_carian" class="btn btn-success" value="Cari" />
	</form>

</div>
<div class="span12" style="margin:0;">
	<?php
	if(isset($items)){
		?>
		<table class="table table-bordered table-striped" style="font-size:13px;">
			<thead>
				
				<tr>
					<th rowspan=3>Bil</th>
					<th rowspan=3>Hotel</th>
					<th rowspan=3 width="90px;">No Lesen</th>
					<th colspan=3>Jan</th>
					<th colspan=3>Feb</th>
					<th colspan=3>Mac</th>
					<th colspan=3>April</th>
					<th colspan=3>Mei</th>
					<th colspan=3>Jun</th>
					<th colspan=3>Julai</th>
					<th colspan=3>Ogos</th>
					<th colspan=3>Sept</th>
					<th colspan=3>Okt</th>
					<th colspan=3>Nov</th>
					<th colspan=3>Nov</th>
					<th rowspan=3 width="90px;">Tarikh Bayaran</th>
					<th rowspan=3 width="30px;">No. Resit PBT</th>
					<th rowspan=3 width="100px;">Status Resit</th>
					<th rowspan=3 width="100px;">Dikemaskini Oleh</th>
					<th rowspan=3 width="90px;">Tarikh Bayaran</th>
					<th rowspan=3 width="30px;">No. Resit PBT</th>
					<th rowspan=3 width="100px;">Status Resit</th>
					<th rowspan=3 width="100px;">Dikemaskini Oleh</th>
				</tr>
				<tr>
					<th>Jumlah Perlu Bayaran</th>
					<th>Jumlah Bayaran Dibuat</th>
					<th>Baki Perlu Dibayar</th>
					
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
						<td><?php $j1 = $j1 + $item->jum_bilik; echo($item->jum_bilik); ?></td>
						<td><?php $j1 = $j1 + $item->jan_jum; echo number_format($item->jan_jum, 2); ?></td>
						<td><?php $j1 = $j1 + $item->jan; echo number_format($item->jan, 2); ?></td>
						<td><?php $j2 = $j2 + $item->feb; echo number_format($item->feb, 2); ?></td>
						<td><?php $j3 = $j3 + $item->mac; echo number_format($item->mac, 2); ?></td>
						<td><?php $j4 = $j4 + $item->apr; echo number_format($item->apr, 2); ?></td>
						<td><?php $j5 = $j5 + $item->mei; echo number_format($item->mei, 2); ?></td>
						<td><?php $j6 = $j6 + $item->jun; echo number_format($item->jun, 2); ?></td>
						<td><?php $j7 = $j7 + $item->jul; echo number_format($item->jul, 2); ?></td>
						<td><?php $j8 = $j8 + $item->ogo; echo number_format($item->ogo, 2); ?></td>
						<td><?php $j9 = $j9 + $item->sep; echo number_format($item->sep, 2); ?></td>
						<td><?php $j10 = $j10 + $item->okt; echo number_format($item->okt, 2); ?></td>
						<td><?php $j11 = $j11 + $item->nov; echo number_format($item->nov, 2); ?></td>
						<td><?php $j12 = $j12 + $item->dis; echo number_format($item->dis, 2); ?></td>
						<td><?php $jum = $item->dis + $item->nov + $item->okt + $item->sep + $item->ogo + $item->jul + $item->jun + 
						$item->mei + $item->apr + $item->mac + $item->feb + $item->jan; echo number_format($jum, 2); ?></td>
					</tr>
					<?php
					endforeach;
				?>
					<tr>
						<td>Jumlah</td>
						<td></td>
						<td></td>
						<td><?php echo number_format($j1, 2); ?></td>
						<td><?php echo number_format($j2, 2); ?></td>
						<td><?php echo number_format($j3, 2); ?></td>
						<td><?php echo number_format($j4, 2); ?></td>
						<td><?php echo number_format($j5, 2); ?></td>
						<td><?php echo number_format($j6, 2); ?></td>
						<td><?php echo number_format($j7, 2); ?></td>
						<td><?php echo number_format($j8, 2); ?></td>
						<td><?php echo number_format($j9, 2); ?></td>
						<td><?php echo number_format($j10, 2); ?></td>
						<td><?php echo number_format($j11, 2); ?></td>
						<td><?php echo number_format($j12, 2); ?></td>
						<td><?php $total = $j1 + $j2 + $j3 + $j4 + $j5 + $j6 + $j7 + 
						$j8 + $j9 + $j10 + $j11 + $j12; echo number_format($total, 2); ?></td>
					</tr>
			</tbody>
		</table>
		<table class="table">
			<tr>
				<td>
					<a style="float:right;" href="<?php echo base_url(); ?>index.php/pbt/export_excel_laporan_bayaran/<?php echo $tahun; ?>" target="_blank"">
						<img src="<?php echo base_url(); ?>assets/img/excel.png" alt="" style="height:45px;width:45px">
					</a>
					<a style="float:right;margin-top:3px;" href="<?php echo base_url(); ?>index.php/pbt/export_pdf_laporan_bayaran/<?php echo $tahun; ?>" target="_blank"">
						<img src="<?php echo base_url(); ?>assets/img/pdf.png" alt="" style="height:38px;width:38px">
					</a>
				</td>
			</tr>
		</table>
		<?php
	}
	?>
	<?php echo $this->pagination->create_links(); ?>
</div>