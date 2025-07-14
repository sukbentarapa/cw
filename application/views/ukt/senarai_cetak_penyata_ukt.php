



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

                        echo form_open('ukt/senarai_cetak_penyata_ukt' , $attributes); ?>

					   						    <center>

							<table width='1000px' style="margin-top:-12px;" align="center">
<tr>
							   	 
						
						<td>
						PBT : <select class="input span8" name="pbt" id="pbt">
						<option value="">Pilih PBT</option>
						<?php
						foreach($pbt as $pbts):
							?>
						<option value="<?php echo $pbts->id; ?>"><?php echo $pbts->nama_jabatan; ?></option>
						<?php
						endforeach;
						?>
					</select>
						
						
						
						</td>




									<td style="padding-top: 0px;">
									Tarikh Kunci: <input name="tarikh_kunci" id="tarikh_kunci" class="input span8" type="text">
									<span class="help-inline" id="error_tarikh" style="color:red;display:none"></span>								
									<br>	
															
									</td>						        
								<tr>
								<td><center>
								<input type="submit" name="SearchSubmit" value="CARI">
								</center></td>
								</tr>

								

							</table>

							</center>

						<?php echo form_close(); ?>

					

<html>

	<head>

		<title>Untitled Template</title>

		<style type="text/css">

			div.scrollbar {

				height: 400px;

				overflow: auto;

				border: solid 1px #E6E6E6;

				padding: 5px;
				
				width:1300px;

			}

		</style>
<style>

h1 {
    font-size: 12px;
}

</style>
	</head>

	<body>
<h1>
		<div class="scrollbar" style="margin-left:-150px;">
	<table class="table table-bordered table-striped" style="table-layout: fixed; width: 100%">
	<thead>
	<tr align="center">
	<th width="20px;">Bil</th>
			
			<!--<th>Bulan</th>!-->
			<th width="50px;"><center>Pihak Berkuasa Tempatan</center></th>
			<th width="40px;"><center>Tahun</center></th>
			<th width="70px;"><center>Jumlah Bayaran</center></th>
			<th width="50px;"><center>Tarikh Kunci</center></th>
			
		<th width="45px;" ><center>Pelarasan (tambah)</center></th>
		<th width="45px;" ><center>Pelarasan (total)</center></th>
		<th width="45px;" ><center>Jumlah selepas Pelarasan</center></th>
		<th style="width:100px;"><center>Catatan Pelarasan</center></th>
		<th width="60px;"><center>Di Kunci Oleh (PBT)</center></th>
		<th width="60px;"><center>Di Semak Oleh (UKT)</center></th>
		<th width="60px;"><center>Tarikh Semak (UKT)</center></th>
		<th width="60px;"><center>No Rujukan</center></th>
		<th width="40px;"><center>Cetak Bil</center></th>
		<th width="55px;"><center>Senarai Hotel</center></th>
		<th width="55px;"><center>Lampiran UKT</center></th>
		<th width="50px;"><center>Kemaskini</center></th>
		
		</tr>
	</thead>
	<tbody>
	<tr>	
	
	<?php $bil = 1;?>
 <?php foreach($items as $item): ?>
 <tr>
    <td><center><?php echo $bil; $bil++; ?></td></center>
				<td width="15px;"><center><?php echo $item->nama_singkat; ?></td></center>
				<td width="20px;"><center><?php echo $item->tahun; ?></td></center>
				<!--<td width="20px;"><?php echo $item->bulan; ?></td>!-->
				<td width="20px;"><center><?php echo $item->total; ?></td></center>
				<td width="20px;"><center><?php echo $item->tarikh_kunci; ?></td></center>
				
				<td width="10px;"><center><?php echo $item->laras_tambah; ?></td></center>
				<td width="10px;"><center><?php echo $item->laras_tolak; ?></td></center>
				<td width="10px;"><center><?php echo $item->total_laras; ?></td></center>
				<td width="50px;" style="word-wrap: break-word"><center><?php echo $item->catatan_laras; ?></td></center>
				<td width="10px;" style="word-wrap: break-word"><center><?php echo $item->lock_by_name; ?><br><?php echo $item->lock_by_ic; ?></td></center>
				<td width="10px;" style="word-wrap: break-word"><center><?php echo $item->semak_ukt_nama; ?><br><?php echo $item->semak_ukt_ic; ?></td></center>
				<td width="10px;"><center><?php echo $item->tarikh_ukt_kemaskini; ?></td></center>
				<td width="10px;" style="word-wrap: break-word"><center><?php echo $item->no_bil_kn; ?></td></center>
				<td width="20px;"><center><a href="<?php echo base_url(); ?>index.php/ukt/cetak_kn_ukt_pdf/<?php echo $item->id_pbt; ?>/<?php echo $item->id_kunci_kn; ?>" target="_blank"><img src="<?php echo base_url(); ?>assets/img/pdf.png" alt="" style="height:30px;width:30px"></a></td>
				<td><center>
				<a style="float:center;" href="<?php echo base_url(); ?>index.php/ukt/view_ukt_senarai_hotel/<?php echo $item->id_pbt; ?>/<?php echo $item->id_kunci_kn; ?>" target="_blank"><img src="<?php echo base_url(); ?>assets/img/pdf.png" alt="" style="height:30px;width:30px"></a>
				<a style="float:center;" href="<?php echo base_url(); ?>index.php/ukt/export_excel_view_senarai_hotel/<?php echo $item->id_pbt; ?>/<?php echo $item->id_kunci_kn; ?>"><img src="<?php echo base_url(); ?>assets/img/excel.png" alt="" style="height:35px;width:35px"></a>
				</center></td>


				<td width="20px;"><center>
				<?php if($item->lampiran >= '1'){
				?>
				<a style="float:center;" title="<?php echo $item->lampiran; ?>" href="<?php echo base_url(); ?>./lampiran/<?php echo $item->lampiran; ?>"><img src="<?php echo base_url(); ?>assets/img/lampiran.png" alt="" style="height:35px;width:35px"></a>
				<?php				
				}
				?>
				</center>
					
				</td>				

<td>
				<center><a href="<?php echo base_url(); ?>index.php/ukt/ubahsuai_pelarasan/<?php echo $item->id_pbt; ?>/<?php echo $item->id_kunci_kn; ?>" target="_self"><img src="<?php echo base_url(); ?>assets/img/edit.png" alt="" style="height:30px;width:30px"></a></td>
				</center>
		</tr>
		<?php
		endforeach;
		?></div>
</html>				
	</tbody>
</table>
</h1>
<!--<?php echo $this->pagination->create_links(); ?>!-->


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


