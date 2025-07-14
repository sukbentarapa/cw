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

                        echo form_open('pbt/senarai_cetak_penyata' , $attributes); ?>

					   						    <center>

							<table width='700px' style="margin-top:12px;" align="center">
<tr>
							   	 





									<td style="padding-top: 0px;">
									<center>Tarikh Kunci: <input name="tarikh_kunci" id="tarikh_kunci" class="input span4" type="text">
									<span class="help-inline" id="error_tarikh" style="color:red;display:none"></span>								
									<br>	
															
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
				width:1300px;

			}

		</style>

	</head>

	<body>

		<div class="scrollbar" style="margin-left:-60px;"><table class="table table-bordered table-striped" style="table-layout: fixed; width: 100%"> 
	<thead>
	<tr>
	<th width="20px;" >Bil</th>
			<th width="30px;"><center>Tahun</center></th>
			<!--<th>Bulan</th>!-->
			<th width="70px;"><center>Jumlah Bayaran</center></th>
			<th width="70px;"><center>Tarikh Kunci</center></th>
			<th width="50px;" ><center>Pelarasan (tambah)</center></th>
			<th width="50px;" ><center>Pelarasan (total)</center></th>
			<th width="50px;" ><center>Jumlah selepas Pelarasan</center></th>
			<th style="width:100px;"><center>Catatan Pelarasan</center></th>
			<th width="80px;"><center>Di Kunci Oleh (PBT)</center></th>
			<th width="70px;"><center>Di Semak Oleh (UKT)</center></th>
			<th width="70px;"><center>Tarikh Semak (UKT)</center></th>
			<th width="50px;"><center>Cetak Bil</center></th>
			<th width="50px;"><center>Senarai Hotel</center></th>
			
				<th width="85px;"><center>No Rujukan</center></th>

			<!--<th colspan=2 width="60px;">Lihat</th>!-->
		
		</tr>
	</thead>
	<tbody>
	<tr>	
	
	<?php $bil = 1;?>
 <?php foreach($items as $item): ?>
 <tr>
    <td><center><?php echo $bil; $bil++; ?></center></td>
				<td width="20px;"><center><?php echo $item->tahun; ?></center></td>
				<!--<td width="20px;"><?php echo $item->bulan; ?></td>!-->
				<td width="20px;"><center><?php echo $item->total; ?></center></td>
				<td width="20px;"><center><?php echo $item->tarikh_kunci; ?></center></td>
				<td width="20px;"><center><?php echo $item->laras_tambah; ?></center></td>
				<td width="20px;"><center><?php echo $item->laras_tolak; ?></center></td>
				<td width="20px;"><center><?php echo $item->total_laras; ?></center></td>
				<td width="20px;" style="word-wrap: break-word"><center><?php echo $item->catatan_laras; ?></center></td>
				<td width="10px;" style="word-wrap: break-word"><center><?php echo $item->lock_by_name; ?><br><?php echo $item->lock_by_ic; ?></center></td>
				<td width="10px;" style="word-wrap: break-word"><center><?php echo $item->semak_ukt_nama; ?><br><?php echo $item->semak_ukt_ic; ?></center></td>
				<td width="20px;"><center><?php echo $item->tarikh_ukt_kemaskini; ?></center></td>				
				<td width="20px;"><center><center><a href="<?php echo base_url(); ?>index.php/pbt/cetak_kn_pbt_pdf/<?php echo $item->id_pbt; ?>/<?php echo $item->id_kunci_kn; ?>" target="_blank"><img src="<?php echo base_url(); ?>assets/img/pdf.png" alt="" style="height:38px;width:38px"></a></center></td>
				<td width="20px;">
				<center>
				<a style="float:center;" href="<?php echo base_url(); ?>index.php/pbt/view_senarai_hotel/<?php echo $item->id_pbt; ?>/<?php echo $item->id_kunci_kn; ?>" target="_blank"><img src="<?php echo base_url(); ?>assets/img/pdf.png" alt="" style="height:38px;width:38px"></a>
				<a style="float:center;" href="<?php echo base_url(); ?>index.php/pbt/export_excel_view_senarai_hotel/<?php echo $item->id_pbt; ?>/<?php echo $item->id_kunci_kn; ?>"><img src="<?php echo base_url(); ?>assets/img/excel.png" alt="" style="height:45px;width:45px"></a>
				</center>				
				</td>
				
				<td width="10px;"><?php echo $item->no_bil_kn; ?></td>

		</tr>
		<?php
		endforeach;
		?></div>
</html>				
	</tbody>
</table>

<?php echo $this->pagination->create_links(); ?>


<script type="text/javascript">
$(document).ready(function(){
		$( "#tarikh_kunci" ).datepicker({ 
dateFormat: 'yy-mm-dd',
  changeMonth: true,
      changeYear: true
 });
	$( '#alertMessage' ).dialog({
        autoOpen: false,
        buttons: {
            'Ok': function() {
                $( this ).dialog( 'close' );
			}
        }
    });
});
</script>


