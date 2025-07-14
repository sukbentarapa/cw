<div class="span10 offset1">	
	<?php $attributes = array('name' => 'form1','id' => '', 'class' => 'form-inline');
	echo form_open('ukt/laporan_ringkasan' , $attributes);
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
		
		<label style="margin-left:28px;">Tahun</label>
		<select class="input span2" name="tahun" id="tahun">
			<option value="">Pilih Tahun</option>
			<option value="2012" <?php if(isset($tahun) AND $tahun == 2012){ echo "selected"; } ?>>2012</option>
			<option value="2013" <?php if(isset($tahun) AND $tahun == 2013){ echo "selected"; } ?>>2013</option>
			<option value="2014" <?php if(isset($tahun) AND $tahun == 2014){ echo "selected"; } ?>>2014</option>
			<option value="2015" <?php if(isset($tahun) AND $tahun == 2015){ echo "selected"; } ?>>2015</option>
		</select>
		<input type="submit" name="btn_carian" class="btn btn-success" value="Cari" style="margin-left:21px;" />
	</form>
</div>
<div class="span12">
	<table class="table table-bordered table-striped" style="font-size:13px;">
		<thead>
			<tr>
				<th></th>
				<th>MBMB</th>
				<th>MPAG</th>
				<th>MPJ</th>
				<th>MPHTJ</th>
				<th>Jumlah</th>
			</tr>
		</thead>
		<tbody>
			<?php
			$total_bil = 0;
			$mbmb_bil = 0;
			$mpag_bil = 0;
			$mpj_bil = 0;
			$mphtj_bil = 0;
			foreach($bils as $bil):
				$total_bil = $total_bil + $bil->jumlah;
				if($bil->id_pbt == 1){
					$mbmb_bil = $bil->jumlah;
				}else if($bil->id_pbt == 4){
					$mpj_bil = $bil->jumlah;
				}else if($bil->id_pbt == 5){
					$mpag_bil = $bil->jumlah;
				}else{
					$mphtj_bil = $bil->jumlah;
				}
			endforeach;
			
			$total_pbt = 0;
			$mbmb_pbt = 0;
			$mpag_pbt = 0;
			$mpj_pbt = 0;
			$mphtj_pbt = 0;
			
			$total60 = 0;
			$mbmb_hasil = 0;
			$mpag_hasil = 0;
			$mpj_hasil = 0;
			$mphtj_hasil = 0;
			
			$total40 = 0;
			$mbmb40 = 0;
			$mpag40 = 0;
			$mpj40 = 0;
			$mphtj40 = 0;
			foreach($pbts as $pbt):
				$total_pbt = $total_pbt + $pbt->jumlah;
				if($pbt->id_pbt == 1){
					$mbmb_pbt = $pbt->jumlah;
					$mbmb_hasil = $pbt->jumlah * 60/100;
					$mbmb40 = $pbt->jumlah * 40/100;
				}else if($pbt->id_pbt == 4){
					$mpj_pbt = $pbt->jumlah;
					$mpj_hasil = $pbt->jumlah * 60/100;
					$mpj40 = $pbt->jumlah * 40/100;
				}else if($pbt->id_pbt == 5){
					$mpag_pbt = $pbt->jumlah;
					$mpag_hasil = $pbt->jumlah * 60/100;
					$mpag40 = $pbt->jumlah * 40/100;
				}else{
					$mphtj_pbt = $pbt->jumlah;
					$mphtj_hasil = $pbt->jumlah * 60/100;
					$mphtj40 = $pbt->jumlah * 40/100;
				}
			endforeach;
			$total60 = $mbmb_hasil + $mpag_hasil + $mpj_hasil + $mphtj_hasil;
			$total40 = $mbmb40 + $mpag40 + $mpj40 + $mphtj40;
			
			$total_kn = 0;
			$mbmb_kn = 0;
			$mpag_kn = 0;
			$mpj_kn = 0;
			$mphtj_kn = 0;
			foreach($kns as $kn):
				if($kn->id_pbt == 1){
					$mbmb_kn = $kn->jumlah;
				}
				if($kn->id_pbt == 5){
					$mpag_kn = $kn->jumlah;
				}
				if($kn->id_pbt == 4){
					$mpj_kn = $kn->jumlah;
				}
				if($kn->id_pbt == 6){
					$mphtj_kn = $kn->jumlah;
				}
			endforeach;
			$total_kn = $mbmb_kn + $mpag_kn + $mpj_kn + $mphtj_kn;
			?>
			<tr>
				<td>
					Jumlah Perlu Dibayar Oleh Hotel
				</td>
				<td>
					<?php
					echo number_format($mbmb_bil, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($mpag_bil, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($mpj_bil, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($mphtj_bil, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($total_bil, 2);
					?>
				</td>
			</tr>
			<tr>
				<td>
					Jumlah Telah Diterima Oleh PBT
				</td>
				<td>
					<?php
					echo number_format($mbmb_pbt, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($mpag_pbt, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($mpj_pbt, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($mphtj_pbt, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($total_pbt, 2);
					?>
				</td>
			</tr>
			<tr>
				<td>
					Baki Belum Diterima Oleh PBT
				</td>
				<td>
					<?php
						echo number_format($mbmb_bil - $mbmb_pbt, 2);
					?>
				</td>
				<td>
					<?php
						echo number_format($mpag_bil - $mpag_pbt, 2);
					?>
				</td>
				<td>
					<?php
						echo number_format($mpj_bil - $mpj_pbt, 2);
					?>
				</td>
				<td>
					<?php
						echo number_format($mphtj_bil - $mphtj_pbt, 2);
					?>
				</td>
				<td>
					<?php
						echo number_format($total_bil - $total_pbt, 2);
					?>
				</td>
			</tr>
			<tr>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td>
					Jumlah Telah Diterima Oleh PBT
				</td>
				<td>
					<?php
					echo number_format($mbmb_pbt, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($mpag_pbt, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($mpj_pbt, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($mphtj_pbt, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($total_pbt, 2);
					?>
				</td>
			</tr>
			<tr>
				<td>
					60% Akuan Amanah
				</td>
				<td>
					<?php
					echo number_format($mbmb_hasil, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($mpag_hasil, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($mpj_hasil, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($mphtj_hasil, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($total60, 2);
					?>
				</td>
			</tr>
			<tr>
				<td>
					40% Hasil PBT
				</td>
				<td>
					<?php
					echo number_format($mbmb40, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($mpag40,2);
					?>
				</td>
				<td>
					<?php
					echo number_format($mpj40, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($mphtj40, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($total40, 2);
					?>
				</td>
			</tr>
			<tr>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td>
					60% Akuan Amanah
				</td>
				<td>
					<?php
					echo number_format($mbmb_hasil, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($mpag_hasil, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($mpj_hasil, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($mphtj_hasil, 2);
					?>
				</td>
				<td>
					<?php
					$total_hasil = 0;
					$total_hasil = $total60;
					echo number_format($total60, 2);
					?>
				</td>
			</tr>
			<tr>
				<td>
					Bayaran Yang Telah Dibuat Oleh PBT
				</td>
				<td>
					<?php
					echo number_format($mbmb_kn, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($mpag_kn, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($mpj_kn, 2);
					?>
				</td>
				<td>
					<?php
					echo number_format($mphtj_kn, 2);
					?>
				</td>
				<td>
					<?php
						echo number_format($total_kn, 2);
					?>
				</td>
			</tr>
			<tr>
				<td>
					Baki Belum Terima Oleh Kerajaan Negeri
				</td>
				<td>
					<?php
						echo number_format($mbmb_hasil - $mbmb_kn, 2);
					?>
				</td>
				<td>
					<?php
						echo number_format($mpag_hasil - $mpag_kn, 2);
					?>
				</td>
				<td>
					<?php
						echo number_format($mpj_hasil - $mpj_kn, 2);
					?>
				</td>
				<td>
					<?php
						echo number_format($mphtj_hasil - $mphtj_kn, 2);
					?>
				</td>
				<td>
					<?php
						echo number_format($total_hasil - $total_kn, 2);
					?>
				</td>
			</tr>
		</tbody>
	</table>
	<table class="table">
		<tr>
			<td>
				<a style="float:right;" href="<?php echo base_url(); ?>index.php/ukt/export_excel_laporan_ringkasan/<?php echo $bulan1; ?>/<?php echo $bulan2; ?>/<?php echo $tahun; ?>">
					<img src="<?php echo base_url(); ?>assets/img/excel.png" alt="" style="height:45px;width:45px">
				</a>
				<a style="float:right;margin-top:3px;" href="<?php echo base_url(); ?>index.php/ukt/export_pdf_laporan_ringkasan/<?php echo $bulan1; ?>/<?php echo $bulan2; ?>/<?php echo $tahun; ?>">
					<img src="<?php echo base_url(); ?>assets/img/pdf.png" alt="" style="height:38px;width:38px">
				</a>
			</td>
		</tr>
	</table>
</div>	