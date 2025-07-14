<style>



.hr {

	display: inline-block;

	width: 200px;

    padding: 10px;

	border-bottom: 1px solid #ccc;

}



</style>





<table style="padding-top:20px;">

		<tr>

			<td style="width: 12%">	<img src="<?php echo base_url(); ?>assets/img/<?php echo $pbt->gambar_jabatan; ?>" style="margin-top:10px;height:100px;margin-bottom: 8px;float:left;margin-left:210px;">

			</td> 

		<td width="55%">

		<?php echo $pbt->nama_jabatan; ?><br>

		<?php echo $pbt->alamat; ?>

		</td>

<td width="55%">
<font style="margin-top:21px;height:100px;margin-bottom: 8px;float:left;margin-left:310px;">No Rujukan : <?php echo $bil; ?></font>
		</td>


		</tr>

</table>

	



<p>

<table border="1" cellpadding="5" cellspacing="0" align="center">

  <tr nobr="true">

    <th>Tahun</th>

    <th>Bulan</th> 

    <th>Jumlah</th>

	<th>40%</th>

	<th>60%</th> 

	<!--<th>60%</th>!--> 

  </tr>

  

  <?php 

  $jum = 0;

  foreach($kunci as $kuncis): ?>  

		<tr nobr="true">		

	

		<td>

		<?php echo $kuncis->tahun; ?>

		</td>

		<td>

		<?php 

		

		if($kuncis->bulan == '1')

			echo 'Jan';

		else if($kuncis->bulan == '2')

			echo 'Feb';

		else if($kuncis->bulan == '3')

			echo 'Mac';

		else if($kuncis->bulan == '4')

			echo 'April';

		else if($kuncis->bulan == '5')

			echo 'Mei';

		else if($kuncis->bulan == '6')

			echo 'Jun';

		else if($kuncis->bulan == '7')

			echo 'Julai';

		else if($kuncis->bulan == '8')

			echo 'Ogos';

		else if($kuncis->bulan == '9')

			echo 'Sept';

		else if($kuncis->bulan == '10')

			echo 'Okt';

		else if($kuncis->bulan == '11')

			echo 'Nov';

		else if($kuncis->bulan == '12')

			echo 'Dis';

		

		//echo($kuncis->bulan);

		?>

		</td>

		

		<td>

		<?php echo number_format($kuncis->jumlah, 2); ?>

		</td>

		

		<td>

		<?php 

		$fourty = $kuncis->jumlah*0.4;

		echo number_format($fourty, 2); ?>

		</td>

		

		<td>

		<?php 

		$sixty = $kuncis->jumlah*0.6;

		echo number_format($sixty, 2); ?>

		</td>

		

		<!-- //cara nak amik last value looping masa tambah/////////end adalah last looping...kalau nak first looping letak first<td>!-->

		<!--<td>

		<?php 

		$jum = $jum + $kuncis->jumlah*0.6;

		//echo number_format($jum, 2); 

		if ($kuncis === end($kunci))

        echo number_format($jum, 2);

		

		?>

		</td>!-->

		

	

		</tr>

			<?php endforeach;?>

		

		

		

		

		

</table>

</p>

<?php 

  $jum = 0;

  foreach($kunci as $kuncis): ?>  

  <?php 

		$jum = $jum + $kuncis->jumlah*0.6;

		//echo number_format($jum, 2); 

		if ($kuncis === end($kunci))

        //echo number_format($jum, 2);

?>

<?php endforeach;?>



<table>



  

 

		<tr>		

	

		

		

		<!-- //cara nak amik last value looping masa tambah/////////end adalah last looping...kalau nak first looping letak first<td>!-->

		

		<td>

		Jumlah Perlu Bayar Kepada Kerajaan Negeri : <b>RM <?php echo number_format($jum, 2);?></b>

		

		</td>

		

	

		</tr>

			

		

		

		

		

</table>



	

<!--code nak keluarkan line panjang !-->

	<div class="hr"></div>

	<!--code nak keluarkan line panjang !-->

	

	

<br>

<table style="width:100%;">

	<tr>

		<td>

			<i>Jumlah di atas adalah 60 peratus daripada jumlah kutipan Caj Warisan bagi bulan yang dinyatakan.

			<br>

			<br>

			<font align="left">Disahkan oleh </font><br> 

			<br>

			<br>

			<br>

			<font align="left">Tandatangan&nbsp;:

			<br>

			Nama &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:

			<br>

			Jawatan &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:

			

			<br>

			b.p. <?php

			if($pbt->nama_jabatan == 'Majlis Bandaraya Melaka Bersejarah'){

			echo 'Datuk Bandar ';

			} else {

			echo 'Yang Dipertua ';

			}

			?>

			<br>

			<br>

			Tarikh      </i>: <?php echo date("d-m-Y", strtotime($kuncis->tarikh_kunci)); ?>

			</font><br> 

			

		</td>

	</tr>

</table>

</p>



<p>

<table style="width:100%;" align="center">

					<tr>

						<td>

							<center>

							Sila kemukakan penyata ini beserta cek pembayaran kepada Unit Kewangan,<br> 

							Jabatan Ketua Menteri Melaka melalui serahan tangan atau pos ke alamat berikut:

							<br>

							Aras 3, Blok Temenggong,<br>

							Seri Negeri, Hang Tuah Jaya,<br>

							75450 Ayer Keroh.

							</center>

						</td>

					</tr>

</table>

</p>