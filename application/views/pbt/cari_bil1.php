



<?php $attributes = array('id' => '');
 echo form_open('pbt/cari_bil1' , $attributes); ?>



					   						    <center>


							<table width='700px' style="margin-top:12px;" align="center">

<tr>

							   	 

									<td style="padding-top: 0px;">

									<font size="3">No Bil</font> <input type="text" id="no_bil" name="no_bil" class="input span7" placeholder="No Bil">

									<br>	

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



				height: 600px;



				overflow: auto;



				border: solid 1px #E6E6E6;



				padding: 5px;



			}



		</style>



	</head>



	<body>



		<div class="scrollbar"><table class="table table-bordered table-striped">

	<thead>

	<tr bgcolor="#9b9999">

	<th width="20px;" style='text-align:center;vertical-align:middle'>Bil</th>

			

			<th style='text-align:center;vertical-align:middle'>Nama Hotel</th>

			<th width="80px;" style='text-align:center;vertical-align:middle'>No Lesen</th>
			<th width="80px;" style='text-align:center;vertical-align:middle'>No Bil</th>

			<th width="80px;" style='text-align:center;vertical-align:middle'>Bulan</th>
			<th width="80px;" style='text-align:center;vertical-align:middle'>tahun</th>
			<th width="80px;" style='text-align:center;vertical-align:middle'>Jumlah Perlu bayar</th>

			<th width="80px;" style='text-align:center;vertical-align:middle'>Status Bayaran</th>

			<th width="80px;" style='text-align:center;vertical-align:middle'>Tarikh Bayaran</th>
			
			<th width="80px;" style='text-align:center;vertical-align:middle'>Resit PBT</th>
		

		</tr>

	</thead>

	<tbody>

	<tr>	


<?php if (empty($_POST['no_bil'])){?>

<?php $bil = 1;?>

 <?php foreach($no_bil_all as $items): ?>

 <tr>

    <td><?php echo $bil; $bil++; ?></td>

				<td width="20px;"><?php echo $items->nama_hotel; ?></td>

				

				<td width="20px;"><?php echo $items->no_lesen; ?></td>

				<td width="20px;"><?php echo $items->resit; ?></td>

				<td width="20px;">
				<?php if($items->bulan == '1'){
							echo "Januari";
							}elseif($items->bulan == '2'){
							echo "Februari";
							}elseif($items->bulan == '3'){
							echo "Mac";
							}elseif($items->bulan == '4'){
							echo "April";
							}elseif($items->bulan == '5'){
							echo "Mei";
							}elseif($items->bulan == '6'){
							echo "Jun";
							}elseif($items->bulan == '7'){
							echo "Julai";
							}elseif($items->bulan == '8'){
							echo "Ogos";
							}elseif($items->bulan == '9'){
							echo "September";
							}elseif($items->bulan == '10'){
							echo "Oktober";
							}elseif($items->bulan == '11'){
							echo "November";
							}elseif($items->bulan == '12'){
							echo "Disember";
							}
							?></td>

				<td width="20px;"><?php echo $items->tahun; ?></td>

				<td width="20px;"><?php echo $items->jum_perlu_bayar; ?></td>

				<td width="20px;">
				<?php if($items->status_resit == '2'){
							echo "Telah Batal";
							}elseif($items->status_resit == '3'){
							echo "Aktif";
							}elseif($items->status_resit == '4'){
							echo "Telah Bayar";
							}?>
				</td>
				
				<td width="20px;">

				<?php if($items->tarikh_bayaran <= '0'){
							echo " ";
							}else{
							echo date('d-m-Y', strtotime($items->tarikh_bayaran));
							
							}?>







				<!--<?php echo date('d-m-Y', strtotime($items->tarikh_bayaran))?>!-->

				</td>

				<td width="20px;">

				<?php echo $items->resit_pbt; ?>

				</td>

		</tr>

		<?php

		endforeach;

		?>



<?php 
}else{
?>

<?php $bil = 1;?>

 <?php foreach($no_bil as $item): ?>

 <tr>

    <td><?php echo $bil; $bil++; ?></td>

				<td width="20px;"><?php echo $item->nama_hotel; ?></td>

				

				<td width="20px;"><?php echo $item->no_lesen; ?></td>

				<td width="20px;"><?php echo $item->resit; ?></td>

				<td width="20px;"><?php if($item->bulan == '1'){
							echo "Januari";
							}elseif($item->bulan == '2'){
							echo "Februari";
							}elseif($item->bulan == '3'){
							echo "Mac";
							}elseif($item->bulan == '4'){
							echo "April";
							}elseif($item->bulan == '5'){
							echo "Mei";
							}elseif($item->bulan == '6'){
							echo "Jun";
							}elseif($item->bulan == '7'){
							echo "Julai";
							}elseif($item->bulan == '8'){
							echo "Ogos";
							}elseif($item->bulan == '9'){
							echo "September";
							}elseif($item->bulan == '10'){
							echo "Oktober";
							}elseif($item->bulan == '11'){
							echo "November";
							}elseif($item->bulan == '12'){
							echo "Disember";
							}
							?></td>

				<td width="20px;"><?php echo $item->tahun; ?></td>

				<td width="20px;"><?php echo $item->jum_perlu_bayar; ?></td>

				<td width="20px;">
				<?php if($item->status_resit == '2'){
							echo "Telah Batal";
							}elseif($item->status_resit == '3'){
							echo "Aktif";
							}elseif($item->status_resit == '4'){
							echo "Telah Bayar";
							}?>
				</td>
				
				<td width="20px;">

				<?php if($item->tarikh_bayaran <= '0'){
							echo " ";
							}else{
							echo date('d-m-Y', strtotime($item->tarikh_bayaran));
							
							}?>


				</td>

				<td width="20px;">

				<?php echo $item->resit_pbt; ?>

				</td>

		</tr>

		<?php

		endforeach;

		?>

<?php  } ?>

	</div>

</html>				

	</tbody>

</table>

<?php echo $this->pagination->create_links(); ?>
