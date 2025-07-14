
<div class="span12">	
<?php $attributes = array('name' => 'form1','id' => '', 'class' => 'form-inline');
echo form_open('api/try_pull_pbt' , $attributes);
if(isset($form1_errors)) echo $form1_errors; ?>

<label style="margin-left:28px;">PBT</label>
		
<select id="id_pbt" name="id_pbt">                      
<option value="0">--Select pbt--</option>
<option value="1">MBMB</option>
<option value="4">MPJ</option>
<option value="5">MPAG</option>
<option value="6">MPHTJ</option>


<!--</select><label style="margin-left:28px;">No Bil</label>		
<input name="no_bil" value="<?php echo set_value('no_bil'); ?>" id="no_bil" class="input span4" type="text" required>
!-->				
		<input type="submit" name="btn_carian" class="btn btn-success" value="Cari" />
	</form>
</div>

<!--/////////////////////////////////IF JIKA DIA TAK POST APA APA/////////////////////////////////!-->

<?php if (empty($_POST['id_pbt'])){
?>

<?php echo 'MAAF TIADA REKOD DIJUMPAI';?>


<?php

}else{

?>
<!--/////////////////////////////////IF JIKA DIA POST ID PBT/////////////////////////////////!-->
<table border=1>
<tr>
<th>Nama Hotel</th>			
<th>Resit</th>
<th>No Lesen</th>
<th>Jumlah Perlu Bayar</th></tr>

<?php
foreach ($response as $value)
{
?>


<?php	if (($_POST['id_pbt'])== $value->id_pbt){
?>

<tr>
<td> <?php echo $value->nama_hotel;?> </td>
<td> <?php echo $value->resit;?> </td>
<td> <?php echo $value->no_lesen;?> </td>
<td> <?php echo $value->jum_perlu_bayar;?> </td>
</tr>
		

<!--tututp if ID PBT POST SAMA DENGAN FOREACH RESPONSE!-->

<?php
}
?>



<!--tututp foreach!-->

<?php   
}
?>
</table>




<!--//////////////////////TUTUP IF JIKA DIA POST ID PBT/////////////////////////////////////!-->
<?php
}
?>








