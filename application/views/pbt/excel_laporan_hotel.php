<?php
header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=Laporan_Hotel.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>


<?php foreach($data1 as $data): 

	if($data->id == $hotel){
	?>
	<table style="width:100%;margin-top:50%;">
		<tr>
			<tdrowspan="20" ><br><br><font size="5">Laporan Hotel <?php echo $data->nama_hotel; ?> Tahun <?php echo $detail_tahun ?></font></td>
		</tr>
	</table>


		<?php
		}
		endforeach;
		?>

	
<table border="1" width="100%" style="font-size:12px;">
			
				<tr>
					<th rowspan="2" width="5%">Bulan</th>
					<th rowspan="2" width="5%">Tahun</th>
					<th rowspan="2" width="10%">Tarikh Akhir Bayaran</th>
					<th rowspan="2" width="15%">No.Bil</th>
					<th rowspan="2">Jumlah Perlu Bayaran</th>
					<th rowspan="2">Jumlah Bayaran Dibuat</th>
					<th colspan="2">Baki Perlu Dibayar</th>
					<th rowspan="2" width="10%">Tarikh Bayaran</th>
					<th rowspan="2" width="10%">No.Resit PBT</th>
					<th rowspan="2" width="5%">Status Resit</th>
					<th rowspan="2" width="10%">Dikemaskini</th>
				</tr>
				<tr>
					<th>Semasa</th>
					<th>Tunggakan</th>
				</tr>
			
			

<?php
			for($i = 1; $i <= 12; $i++){
				$bulan = '';
				switch ($i) {
					case 1:
						$bulan = "Jan";
						break;
					case 2:
						$bulan = "Feb";
						break;
					case 3:
						$bulan = "Mac";
						break;
					case 4:
						$bulan = "Apr";
						break;
					case 5:
						$bulan = "Mei";
						break;
					case 6:
						$bulan = "Jun";
						break;
					case 7:
						$bulan = "Julai";
						break;
					case 8:
						$bulan = "Ogos";
						break;
					case 9:
						$bulan = "Sept";
						break;
					case 10:
						$bulan = "Okt";
						break;
					case 11:
						$bulan = "Nov";
						break;
					case 12:
						$bulan = "Dis";
						break;
				}
				
				?>
				<tr>
					<td><?php echo $bulan; ?></td>
					<td><?php echo $detail_tahun; ?></td>

					<td>
					<?php
					$takwin_tarikh = '';
					foreach($items as $item):
						if(($item->bulan == $i)&&($item->takwin_hotel == null)){
							///////ech date pada format ddmmyyyy/////
							//echo date('d-m-Y',strtotime($item->takwin_hotel));
							$msg = "Tiada";
							echo $msg.'<br>';
							///////////////////////////////////////
							$takwin_tarikh = $item->takwin_hotel;
						}
						if(($item->bulan == $i)&&($item->takwin_hotel <> null)){
							///////ech date pada format ddmmyyyy/////
							echo date('d-m-Y',strtotime($item->takwin_hotel)).'<br>';
							///////////////////////////////////////
							$takwin_tarikh = $item->takwin_hotel;
						}

					endforeach;
					?>
					</td>
					
					<td>
					<?php
					foreach($items as $item):
						if($item->bulan == $i){
							echo $item->resit.'<br>';
						}
					endforeach;
					?>
					</td>
					
					<td>
					<?php
					$jumlah_terimaan = 0;
					foreach($items as $item):
						if($item->bulan == $i){
							$jumlah_terimaan = $jumlah_terimaan + $item->jum_perlu_bayar;							
							$jum_perlu_bayar = $item->jumlah.'<br>';
							//$jumlah_k += $item->bayaran.'<br>';
							echo number_format($item->jum_perlu_bayar,2).'<br>';
							//echo $jumlah_terimaan-$item->bayaran;
							//echo ($item->jumlah).'<br>';
							//echo ($jumlah_terimaan).'<br>';
							//////////break ni digunakan untuk papar 1 row sahaja and row yang lain akan dibreak/////////
							//break;
							////////////////////////////////////////////////////////////////////////////////////////////
						}
					endforeach;
					?>
					</td>
					<td>
					<?php
		
					$jumlah_bayaran = 0;
					foreach($items as $item):
						if($item->bulan == $i){
							$jumlah_bayaran = $jumlah_bayaran + $item->bayaran;
							
							echo number_format($item->bayaran,2).'<br>';
						}
					endforeach;
					?>
					</td>

					<td>
					<?php
					foreach($items as $item):

					if(($item->status_resit == '2') && ($item->bulan == $i)){
					$zero = '0';
					echo number_format($zero,2).'<br>';
					}
					if((($jumlah_terimaan - $jumlah_bayaran) > 0) && ($item->status_resit <> '2') && ($item->bulan == $i)){
					$semasa = 0;
					//$dt_now = $item->tarikh_bayaran;
					$dt_now = date("Y-m-d");
					{					
						if($dt_now <= $takwin_tarikh){
							$semasa = $item->jum_perlu_bayar - $item->bayaran;
						echo number_format($semasa, 2).'<br>';}
					}
					if((($jumlah_terimaan - $jumlah_bayaran) < 0) && ($item->status_resit <> '2') && ($item->bulan == $i)){
						if($dt_now <= $takwin_tarikh){
							$semasa = $item->jum_perlu_bayar - $item->bayaran;
						echo number_format($semasa, 2).'<br>';}
					}
				
					///////////////////////////////////////////tutup foreach////////////////////
					}
					endforeach;
					?>
					</td>
					<td>
					<?php
					foreach($items as $item):
					if(($item->status_resit == '2') && ($item->bulan == $i)){
					$zero = '0';
					echo number_format($zero,2).'<br>';
					}
					
					if((($jumlah_terimaan - $jumlah_bayaran) > 0) && ($item->status_resit <> '2') && ($item->bulan == $i)){
					$tunggakan = 0;
					//$dt_now = $item->tarikh_bayaran;
					$dt_now = date("Y-m-d");
					{
						if($dt_now > $takwin_tarikh){
							$tunggakan = $item->jum_perlu_bayar - $item->bayaran;
							echo number_format($tunggakan, 2).'<br>';
						}
					}
					if((($jumlah_terimaan - $jumlah_bayaran) < 0) && ($item->status_resit <> '2') && ($item->bulan == $i)){
						if($dt_now > $takwin_tarikh){
							$tunggakan = $item->jum_perlu_bayar - $item->bayaran;
							echo number_format($tunggakan, 2).'<br>';
						}
					}


					///////////////////////////////////////////tutup foreach////////////////////
					}
					endforeach;
					?>


					</td>

					<td>
					<?php
					foreach($items as $item):
						if(($item->bulan == $i)&&($item->tarikh_bayaran == '0000-00-00')){
						//echo date('d-m-Y',strtotime($item->tarikh_bayaran.'<br>'));
						//echo date('d-m-Y',strtotime($item->tarikh_bayaran)).'<br>';
						$msg = 	"Tiada";					
						echo $msg.'<br>';
						}
						if(($item->bulan == $i)&&($item->tarikh_bayaran <> '0000-00-00')){
						//echo date('d-m-Y',strtotime($item->tarikh_bayaran.'<br>'));
						echo date('d-m-Y',strtotime($item->tarikh_bayaran)).'<br>';
						//$msg = 	"tiada";					
						//echo $msg.'<br>';
						}

					endforeach;
					?>
					</td>
				
					<td width=15%>
					<?php
					foreach($items as $item):
						if($item->bulan == $i){
							echo $item->resit_pbt.'<br>';
						}
					endforeach;
					?>
					</td>
					<td>
					<?php
					foreach($items as $item):
						if($item->bulan == $i){
					}
					foreach($status as $sta):
					if(($sta->id == $item->status_resit)&&($item->bulan == $i)){
					echo $sta->nama_bil.'<br>';
					
					}
					endforeach;
					endforeach;
					?>
					</td>

					<td>
					<?php
					foreach($items as $item):
						if($item->bulan == $i){
					}
					foreach($kemaskini as $kemas):
					if(($kemas->noic == $item->kemaskini_oleh)&&($item->bulan == $i)){
					echo $kemas->nama.'<br>';
					
					}
					endforeach;
					endforeach;
					?>
					</td>
					
				</tr>

				<!--///////tutup if untuk case papar bulan ikut kotak////////////!-->

				<?php
				}	
				?>
				<tr>
					<!--///////echo total row sum//////////////////////////////////////////////////////////!-->
			<td colspan="4" align="center" style="text-align:center;">
			<font style='font-weight:bold;'>JUMLAH</font>
			</td>

			<td align="center">
			<?php 
  			$jum = 0;
  			foreach($items as $item): ?>  
  			<?php 
			if($item->status_resit <> '2')
			$jum = $jum + $item->jumlah;
			//echo number_format($jum, 2); 
			if ($items === end($item))
        		//echo number_format($jum, 2);
			?>
			<?php endforeach;?>

			<font style='font-weight:bold;'><?php echo number_format($jum, 2);?></font>
			</td>


			<td align="center">
			<?php 
  			$jum = 0;
  			foreach($items as $item): ?>  
  			<?php 
			if($item->status_resit <> '2')
			$jum = $jum + $item->bayaran;
			//echo number_format($jum, 2); 
			if ($items === end($item))
        		//echo number_format($jum, 2);
			?>
			<?php endforeach;?>

			
			<font style='font-weight:bold;'><?php echo number_format($jum, 2);?></font>
			</td>

		
			
			
		
			
					
			<td colspan="2" style="text-align:center;">
			<?php 
			$dt_now = date("Y-m-d");
  			$jum = 0;
  			foreach($items as $item): ?>  
  			<?php
			if($item->status_resit <> '2')
			$jum = $jum + $item->jumlah - $item->bayaran;
			//echo number_format($jum, 2); 
			if ($items === end($item))
        		//echo number_format($jum, 2);
			?>
			<?php endforeach;?>

			<font style='font-weight:bold;'><?php echo number_format($jum, 2);?></font>
			</td>
			</tr>



</table>

