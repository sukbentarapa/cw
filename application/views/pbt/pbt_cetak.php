<div style="background-color: pink;"> <?php $attributes = array('id' => '', 'class' => 'form-horizontal');

echo form_open('pbt/pbt_cetak' , $attributes);

echo validation_errors('<div class="alert alert-error">', '</div>'); ?>  

</div>





<table width="113%" align="center" style="margin-top:-10px"  border="0%" bgcolor="#FFFFFF" bordercolor="#FFFFFF">

	<tr bgcolor="#4099FF">

		<td style='padding:5px 10px 15px 15px;'valign="top">

		<div style='float:left;'>

		<br><font color="white" size="3" style="font-weight: bold;">Sila Pilih Kategori Carian</font></div>

				<br><br><br>

							<input id="no_lesen" type="text" name="no_lesen" value="<?php if(!empty($_POST['no_lesen'])){echo $_POST['no_lesen'];}?>" id="no_lesen" placeholder="No Lesen" required/>	

							 <select name="tahun" id="tahun" required>

							 <option value="">Sila Pilih Tahun</option>

							<?php foreach($tahun as $year): ?>	

							<option value="<?php echo $year->tahun; ?>"><?php echo $year->tahun; ?></option>

							<?php endforeach;?>

							</select>

							<select name="bulan" id="bulan" required>

							<option value="">Sila Pilih Bulan</option>

							<?php foreach($bulan as $month): ?>

							<option value="<?php echo $month->id_bulan; ?>"><?php echo $month->nama_bulan; ?></option>

							<?php endforeach;?>

							</select>							

							<input type="submit" name="cari" class="btn btn-success" value="CARI" id="submit" style="margin-top:-1%">

							</td>

							

	</tr>

</table>





<?php

if((!empty($_POST['tahun']))&&(!empty($_POST['bulan']))&&(!empty($_POST['no_lesen']))){	?>	











<table width="113%" align="center" style=""  border="2%" bgcolor="#FFFFFF" bordercolor="#555555">



<tr align="center" bgcolor="#555555">

<td height='50'><font size='2' color='white'>Bil</font></td>

<td height='50'><font size='2' color='white'>Nama Hotel</font></td>

<td height='50'><font size='2' color='white'>No Lesen</font></td>

<td height='50'><font size='2' color='white'>Tarikh Bil</font></td>

		<td><font size='2' color='white'>Bulan</font></td>

		<td><font size='2' color='white'>Tahun</font></td>

		<td><font size='2' color='white'>Jumlah Perlu Bayar</font></td>

		<td><font size='2' color='white'>Cetak Bil</font></td></td></td>

</tr>





<?php



if($count_bil->cnt<= 0){	?>

<tr bgcolor="white">

<td height='30' colspan='8' align='center'><font size='3' color='black'>MAAF, TIADA REKOD DITEMUI</font> </td>

</tr>





<?php

} else {

?>



<?php $bill = 1;?>

<?php foreach($bil as $bils): 

?>

<tr bgcolor="">

<td height='50' align='center'><font size='2' color='black'><?php echo $bill++; ?></font> </td>

<td align='center'><font size='2' color='black'><?php echo $bils->nama_hotel; ?></font></td>

<td align='center'><font size='2' color='black'><?php echo $bils->no_lesen; ?></font></td>

<td align='center'><font size='2' color='black'><?php echo $bils->tarikh_kunci; ?></font></td>

<td align='center'><font size='2' color='black'><?php echo $bils->bulan; ?></font></td>

<td align='center'><font size='2' color='black'><?php echo $bils->tahun1; ?></font></td>

<td align='center'><font size='2' color='black'>RM <?php echo $bils->jum_perlu_bayar; ?></font></td>

<!--<td align='center'><font size='2' color='black'><?php echo $bils->id; ?></font></td>

<td align='center'><font size='2' color='black'><?php echo $bils->id_hotel; ?></font></td>!-->

<td align='center'><font size='2' color='black'><a class="btn btn-primary" target="_blank" href="<?php echo base_url(); ?>index.php/pbt/pbt_cetak1/<?php echo $bils->id; ?>/<?php echo $bils->id_hotel; ?>">

					Cetak Bil</a></font></td>

</tr>



<?php

endforeach;

?>



<?php

}

?>



</table>



<?php

}

?> 

