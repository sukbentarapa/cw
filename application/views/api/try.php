
<div class="span12">	
	<?php $attributes = array('name' => 'form1','id' => '', 'class' => 'form-inline');
	echo form_open('api/try_pull' , $attributes);
	if(isset($form1_errors)) echo $form1_errors; ?>

		<label style="margin-left:28px;">PBT</label>
		
		<select id="id_pbt" name="id_pbt">                      
<option value="0">--Select pbt--</option>
<option value="1">MBMB</option>
<option value="4">MPJ</option>
<option value="5">MPAG</option>
<option value="6">MPHTJ</option>
</select><label style="margin-left:28px;">No Bil</label>		
<input name="no_bil" value="<?php echo set_value('no_bil'); ?>" id="no_bil" class="input span4" type="text" required>
				
		<input type="submit" name="btn_carian" class="btn btn-success" value="Cari" />
	</form>
</div>


<?php if($response <='0'){
?>
<?php
echo 'MAAF TIADA DALAM REKOD ';
?>
<?php
}else{
?>
<table border=1>
<tbody>
<tr>
<th>Nama Hotel</th>			
<th>Resit</th>
<th>No Lesen</th>
<th>Jumlah Perlu Bayar</th>

		</tr>
		        <tr>
            <td> <?php echo $response->nama_hotel;?> </td>
  			<td> <?php echo $response->resit;?> </td>
			<td> <?php echo $response->no_lesen;?> </td>
<td> <?php echo $response->jum_perlu_bayar;?> </td>
   
        </tr>
		
	</tbody>
</table>
<?php 
}
?>


