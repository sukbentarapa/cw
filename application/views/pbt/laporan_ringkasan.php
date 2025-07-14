<div style="margin-left:0px;">
		<font size="4">LAPORAN RINGKASAN (POST EXCO)</font>
		<br><br>
		</div>



<div class="span10 offset1">	
	<?php $attributes = array('name' => 'form1','id' => '', 'class' => 'form-inline');
	echo form_open('pbt/laporan_ringkasan' , $attributes);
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
			<?php
			foreach($tahuns as $tahun1):
				?>
				
				<option value="<?php echo $tahun1->tahun; ?>" <?php if(isset($tahun) AND $tahun == $tahun1->tahun){ echo "selected"; } ?>><?php echo $tahun1->tahun; ?></option>

				<?php
			endforeach;
			?>


		</select>
		<input type="submit" name="btn_carian" class="btn btn-success" value="Cari" style="margin-left:21px;" />
	</form>
</div>
<div class="span9 offset1">
	<center><h4>
		<?php 
		$pbt = '';
		if($id_pbt == 1){
			echo 'MAJLIS BANDARAYA MELAKA BERSEJARAH';
			$pbt = 'MBMB';
		}else if($id_pbt == 4){
			echo 'MAJLIS PERBANDARAN JASIN'; 
			$pbt = 'MPJ';
		}else if($id_pbt == 5){
			echo 'MAJLIS PERBANDARAN ALOR GAJAH';
			$pbt = 'MPAG';
		}else{
			echo 'MAJLIS PERBANDARAN HANG TUAH JAYA';
			$pbt = 'MPHTJ';
		}
		?>
	</h4></center>
	<table class="table table-bordered table-striped" style="font-size:13px;">
		<thead>
			<tr>
				<th></th>
				<th>
					<?php 
					echo $pbt;
					?>
				</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td>
					Jumlah Perlu Dibayar Oleh Hotel
				</td>
				<td>
					<?php
					$total_bil = 0;
					$mbmb_bil = 0;
					foreach($bils as $bil):
						if($bil->id_pbt == $id_pbt){
							echo number_format($bil->jumlah,2);
							$total_bil = $bil->jumlah;
							$mbmb_bil = $bil->jumlah;
						}
					endforeach;
					?>
				</td>
			</tr>
			<tr>
				<td>
					Jumlah Telah Diterima Oleh PBT
				</td>
				<td>
					<?php
					$total_pbt = 0;
					$mbmb_pbt = 0;
					$total60 = 0;
					$mbmb_hasil = 0;
					
					$total40 = 0;
					foreach($pbts as $pbt):
						if($pbt->id_pbt == $id_pbt){
							echo number_format($pbt->jumlah,2);
							$total_pbt = $pbt->jumlah;
							$mbmb_pbt = $pbt->jumlah;
							
							$total60 = $pbt->jumlah * 60/100;
							$mbmb_hasil = $total60;
							
							$total40 = $pbt->jumlah * 40/100;
						}
					endforeach;
					?>
				</td>
			</tr>
			<tr>
				<td>
					Baki Belum Diterima Oleh PBT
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
			</tr>
			<tr>
				<td>
					Jumlah Telah Diterima Oleh PBT
				</td>
				<td>
					<?php
					echo number_format($total_pbt,2);
					?>
				</td>
			</tr>
			<tr>
				<td>
					60% Akaun Amanah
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
					echo number_format($total40, 2);
					?>
				</td>
			</tr>
			<tr>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td>
					60% Akaun Amanah
				</td>
				<td>
					<?php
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
					$total_kn = 0;
					$mbmb_kn = 0;
					foreach($kns as $kn):
						if($kn->id_pbt == $id_pbt){
							echo number_format($kn->jumlah,2);
							$total_kn = $kn->jumlah;
							$mbmb_kn = $kn->jumlah;
						}
					endforeach;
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
			</tr>
		</tbody>
	</table>
	
	<table class="table">
		<tr>
			<td>
				<a style="float:right;" href="<?php echo base_url(); ?>index.php/pbt/export_excel_laporan_ringkasan/<?php echo $tahun; ?>/<?php echo $bulan1; ?>/<?php echo $bulan2; ?>" target="_blank">
					<img src="<?php echo base_url(); ?>assets/img/excel.png" alt="" style="height:45px;width:45px">
				</a>
				<a style="float:right;margin-top:3px;" href="<?php echo base_url(); ?>index.php/pbt/export_pdf_laporan_ringkasan/<?php echo $tahun; ?>/<?php echo $bulan1; ?>/<?php echo $bulan2; ?> "target="_blank">
					<img src="<?php echo base_url(); ?>assets/img/pdf.png" alt="" style="height:38px;width:38px">
				</a>
			</td>
		</tr>
	</table>
	
</div>