

<?php
header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=Laporan_bayaran_pbt.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>





<table border='1' width="90%">
	<tr>

<?php foreach($id_pbt as $data): 

	if($data->id == $pbt){
	?>
	

<td align='center' colspan='10'><font size=4 color=black>LAPORAN BAYARAN <?php echo strtoupper($data->nama_jabatan);?> TAHUN <?php echo $tahun;?> </font></td>



		<?php
		}
		endforeach;
		?>





	</tr>
	<tr>
		<th rowspan=2>Bulan</th>
		<th rowspan=2>Tahun</th>
		<th rowspan=2>Tarikh Akhir Bayaran</th>
		<th rowspan=2>Jumlah Terimaan</th>
		<th rowspan=2>60% Akuan Amanah</th>
		<th rowspan=2>40% Hasil PBT</th>
		<th rowspan=2>Jumlah Telah Dibayar</th>
		<th rowspan=2>Baki Perlu Dibayar</th>
		<th rowspan=2>Tarikh Bayaran</th>
		<th rowspan=2>No. Resit Rasmi</th>
	</tr>
<tr>
</tr>
	<?php
	for($i = 1; $i <= 12; $i++){
		$bulan = '';
		switch ($i) {
			case 1:
				$bulan = "Januari";
				break;
			case 2:
				$bulan = "Februari";
				break;
			case 3:
				$bulan = "Mac";
				break;
			case 4:
				$bulan = "April";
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
				$bulan = "September";
				break;
			case 10:
				$bulan = "Oktober";
				break;
			case 11:
				$bulan = "November";
				break;
			case 12:
				$bulan = "Disember";
				break;
		}
		?>
		<tr>
			<td><?php echo $bulan; ?></td>
			<td><?php echo $tahun; ?></td>
			<td>
			<?php
				foreach($takwins as $takwin):
					if($takwin->bulan == $i){
						echo $takwin->tarikh_hotel;
					}
				endforeach;
			?>
			</td>
			<td>
				<?php
				$jumlah = 0;
				foreach($bayarans as $bayaran):
					if($bayaran->bulan == $i){
						$jumlah = $bayaran->terimaan;
						echo number_format($jumlah,2);
					}
				endforeach;
				?>
			</td>
			<td>
				<?php
				$hasil_60 = $jumlah * 60/100;
				echo number_format($hasil_60,2);
				?>
			</td>
			<td>
				<?php
				$hasil_40 = $jumlah * 40/100;
				echo number_format($hasil_40,2);
				?>
			</td>
			<td>
				<?php
				$bayaran = 0;
				foreach($hasils as $hasil):
					if($hasil->bulan == $i){
						$bayaran = $hasil->bayaran;
						echo number_format($hasil->bayaran,2);
					}
				endforeach;
				?>
			</td>
			<td>
				<?php
				echo number_format($hasil_60 - $bayaran,2);
				?>
			</td>
			<td>
				<?php
				$resit = '';
				foreach($hasils as $hasil):
					if($hasil->bulan == $i){
						$resit = $hasil->no_resit_kn;
						echo $hasil->tarikh_bayar;
					}
				endforeach;
				?>
			</td>
			<td>
				<?php
					echo $resit; 
				?>
			</td>
		</tr>
	<?php
	}
	?>
</table>