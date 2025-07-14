<div style="margin-left:0px;">

		<font size="4">LAPORAN TUNGGAKAN HOTEL</font>

		<br><br>

</div>







<div class="span6 offset4">	



	<?php $attributes = array('name' => 'form1','id' => '', 'class' => 'form-inline');

	echo form_open('pbt/laporan_tunggakan_hotel' , $attributes);

	if(isset($form1_errors)) echo $form1_errors; ?>

		<label>Tahun</label>

		<select class="input span3" name="tahun" id="tahun">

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



</div>

<div class="span12" style="margin:0;">

	<?php

	if(isset($items)){

		?>


		<table>
			<tr>
				<td>
					<a style="float:right;" href="<?php echo base_url(); ?>index.php/pbt/export_excel_laporan_tunggakan/<?php echo $tahun; ?>" target="_blank"">
						<img src="<?php echo base_url(); ?>assets/img/excel.png" alt="" style="height:45px;width:45px">
					</a>
					<a style="float:right;margin-top:3px;" href="<?php echo base_url(); ?>index.php/pbt/export_pdf_laporan_tunggakan/<?php echo $tahun; ?>" target="_blank"">
						<img src="<?php echo base_url(); ?>assets/img/pdf.png" alt="" style="height:38px;width:38px">
					</a>
					



				</td>
			</tr>
		</table>


		<table class="table table-bordered" style="font-size:13px;">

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

		<table class="table">

			<tr>

				<td>

					<!--<a style="float:right;" href="<?php echo base_url(); ?>index.php/pbt/export_excel_laporan_isytihar/<?php echo $tahun; ?>" target="_blank"">

						<img src="<?php echo base_url(); ?>assets/img/excel.png" alt="" style="height:45px;width:45px">

					</a>!-->

					<!--<a style="float:right;margin-top:3px;" href="<?php echo base_url(); ?>index.php/pbt/export_pdf_laporan_isytihar/<?php echo $tahun; ?>" target="_blank"">

						<img src="<?php echo base_url(); ?>assets/img/pdf.png" alt="" style="height:38px;width:38px">

					</a>!-->

				</td>

			</tr>

		</table>

		<?php

	}

	?>

	<?php echo $this->pagination->create_links(); ?>

</div>

