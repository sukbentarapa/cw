<!--<table class="table table-bordered table-striped" style="font-size:13px;">
	<thead>
		<tr>
			<th width="20px;">Bil</th>
			<th>Hotel</th>
			<th>Nama Pemegang Lesen</th>
			<th width="80px;">No Lesen</th>
			<th width="80px;">Status</th>
			<th width="80px;">Tindakan</th>
		</tr>
	</thead>
	<tbody>
		<?php
			$bil = 1;
			foreach($items as $item):
			?>
			<tr>
				<td><?php echo $bil; $bil++; ?></td>
				<td><?php echo $item->nama_hotel; ?></td>
				<td><?php echo $item->nama_pemegang; ?></td>
				<td><?php echo $item->no_lesen; ?></td>
				<td><?php echo $item->nama_status; ?></td>
				<td><a href="<?php echo base_url(); ?>index.php/pbt/kemaskini_hotel/<?php echo $item->id; ?>">Detail</a></td>
			</tr>
			<?php
			endforeach;
		?>
	</tbody>
</table>
<?php echo $this->pagination->create_links(); ?>!-->

				



<?php $attributes = array('id' => 'edit_property');

                        echo form_open('pbt/senarai_hotel_takaktif' , $attributes); ?>

					   						    <center>

							<table width='700px' style="margin-top:12px;" align="center">
<tr>
							   	 
									<td style="padding-top: 0px;">
									<font size="3">Nama Hotel</font> <input type="text" id="nama_hotel" name="nama_hotel" class="input span7" placeholder="Nama Hotel"> <br>
									<font size="3">No Lesen Hotel</font> <input type="text" id="nolesen" name="nolesen" class="input span7" placeholder="No Lesen Hotel">	<br>
									
									<center>						
									<input type="submit" name="SearchSubmit" value="CARI"></td>						
								</center>
								

								

							</table>

							</center>

						<?php echo form_close(); ?>

					

<html>

	<head>

		<title>Untitled Template</title>

		<style type="text/css">

			div.scrollbar {

				height: 650px;

				overflow: auto;

				border: solid 1px #E6E6E6;

				padding: 5px;

			}

		</style>

	</head>

	<body>
	<br>
		<table>

			<tr>

				<td>

					<a style="float:left;margin-left:500px;" href="<?php echo base_url(); ?>index.php/pbt/export_excel_senarai_hotel_takaktif" target="_blank"">

						<img src="<?php echo base_url(); ?>assets/img/excel.png" alt="" style="height:45px;width:45px">

					</a>

					<a style="float:right;margin-top:3px;" href="<?php echo base_url(); ?>index.php/pbt/export_pdf_senarai_hotel_takaktif" target="_blank"">

						<img src="<?php echo base_url(); ?>assets/img/pdf.png" alt="" style="height:38px;width:38px">

					</a>

				</td>
				
			</tr>

		</table>


<div>
<font size="5" color="blue"><strong>Jumlah Hotel Tidak Aktif = <?php echo $t_hotel;?></strong></font>
</div>


		<div class="scrollbar"><table class="table table-bordered table-striped">
	<thead>
	<tr>
	<th width="20px;">Bil</th>
			<th>Hotel</th>
			<th>Nama Pemegang Lesen</th>
			<th width="80px;">No Lesen</th>
			<th width="80px;">Status</th>
			<th width="80px;">Tindakan</th>
			<th colspan=2 width="60px;">Tindakan</th>
		
		</tr>
	</thead>
	<tbody>
	<tr>	
	
	<?php $bil = 1;?>
 <?php foreach($items as $item): ?>
 <tr>
    <td><?php echo $bil; $bil++; ?></td>
				<td width="20px;"><?php echo $item->nama_hotel; ?></td>
				<td width="20px;"><?php echo $item->nama_pemegang; ?></td>
				<td width="20px;"><?php echo $item->no_lesen; ?></td>
				<td width="20px;"><?php echo $item->nama_status; ?></td>
				<td width="20px;"><a href="<?php echo base_url(); ?>index.php/pbt/kemaskini_hotel/<?php echo $item->id; ?>">Detail</a></td>
				<td width="20px;"><a href="<?php echo base_url(); ?>index.php/pbt/kemaskini_password/<?php echo $item->id; ?>">Reset Katalaluan</a></td>

		</tr>
		<?php
		endforeach;
		?></div>
</html>				
	</tbody>
</table>

<?php echo $this->pagination->create_links(); ?>




