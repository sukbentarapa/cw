<div class="span12">	
	<?php $attributes = array('name' => 'form1','id' => '', 'class' => 'form-inline');
	echo form_open('ukt/senarai_resit' , $attributes);
	if(isset($form1_errors)) echo $form1_errors; ?>
		<label>PBT</label>
		<select class="input span4" name="pbt" id="pbt">
			<option value="">Sila Pilih PBT</option>
			<?php
			foreach($pbts as $pbt):
			if (($_POST['pbt'])== $pbt->id){
				?>
				
				<option selected="selected" value="<?php echo $pbt->id; ?>"><?php echo $pbt->nama_jabatan; ?></option>
				<?php
					}else{
					?>
					
				<option value="<?php echo $pbt->id; ?>"><?php echo $pbt->nama_jabatan; ?></option>	
				<?php
					}
			endforeach;
			?>
		</select>
	
<label>TAHUN</label>
		<select class="input span4" name="tahun" id="tahun">
			<option value="">Sila Pilih TAHUN BAYARAN</option>
			<?php
			foreach($tahun as $thn):
			if (($_POST['tahun'])== $thn->tahun){
				?>
				
				<option selected="selected" value="<?php echo $thn->tahun; ?>"><?php echo $thn->tahun; ?></option>
				<?php
					}else{
					?>
					
				<option value="<?php echo $thn->tahun; ?>"><?php echo $thn->tahun; ?></option>	
				<?php
					}
			endforeach;
			?>
		</select>
			
<input type="submit" name="btn_carian" class="btn btn-success" value="Cari" />
</div>

<div class="span12">	
	<table class="table table-bordered table-striped" style="font-size:13px;">
		<thead>
			<tr>
				<th width="20px;">Bil</th>
				<th width="390px;">Nama Jabatan</th>
				<th>No Resit</th>
				<th width="80px;">Jumlah Bayaran</th>
				<th width="80px;">Bulan Bayaran</th>
				<th width="80px;">Tahun Bayaran</th>
				<th width="80px;">Tarikh Bayar</th>
				<th width="80px;">Catatan</th>
				<th width="80px;">Dikunci Oleh</th>

			</tr>
		</thead>
		<tbody>
			<?php
				$bil = 1;
				foreach($items as $item):
				?>
				<tr>
					<td><?php echo $bil; $bil++; ?></td>
					<td><?php echo $item->nama_jabatan; ?></td>
					<td><?php echo $item->no_resit_kn; ?></td>
					<td><?php echo number_format($item->jumlah,2); ?></td>
					<td><?php echo $item->bulan; ?></td>
					<td><?php echo $item->tahun; ?></td>
					<td><?php echo $item->tarikh_bayar; ?></td>
					<td><?php echo $item->catatan; ?></td>
					<td><?php echo $item->lock_ukt_nama; ?><br><?php echo $item->lock_ukt_ic; ?></td>

				</tr>
				<?php
				endforeach;
			?>
		</tbody>
	</table>
	<?php echo $this->pagination->create_links(); ?>
</div>
