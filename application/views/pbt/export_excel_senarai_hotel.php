<?php

header("Content-type: application/octet-stream");

header("Content-Disposition: attachment; filename=Laporan_Hotel.xls");

header("Pragma: no-cache");

header("Expires: 0");

?>



	

<table border="1" width="100%" style="font-size:12px;">

			<tr>
			<td colspan="16" align="center"><font align='right' size="5" style="font-weight:bold;">SENARAI HOTEL <?php echo strtoupper($nama_pbt); ?></font></td>

			</tr>
			<tr>

			</tr>

				<tr>

				<th style="text-align:center;">Bil</th>
				<th style="text-align:center;">PBT</th>
				<th style="text-align:center;">Kategori Hotel</th>
				<th style="text-align:center;">Nama Hotel</th>
				<th style="text-align:center;">No Lesen</th>
				<th style="text-align:center;">Nama Pemegang Lesen</th>
				<th style="text-align:center;">Alamat Pemegang Lesen</th>
				<th style="text-align:center;">Alamat Harta</th>
				<th style="text-align:center;">No Syarikat / No Kad Pengenalan</th>
				<th style="text-align:center;">No. Telefon</th>
				<th style="text-align:center;">Emel</th>
				<th style="text-align:center;">Tarikh Daftar</th>
				<th style="text-align:center;">Tarikh Tidak Aktif</th>
				<th style="text-align:center;">Tarikh Kemaskini</th>
				<th style="text-align:center;">Bil Bilik</th>
				<th style="text-align:center;">Status Hotel</th>

				</tr>



			

	<?php
				$bil = 1;
				foreach($items as $item):
				?>
				<tr>
					<td><?php echo $bil; $bil++; ?></td>
					<td><?php echo $item->nama_singkat; ?></td>
					<td><?php echo $item->nama_kategori; ?></td>
					<td><?php echo $item->nama_hotel; ?></td>
					<td><?php echo $item->no_lesen; ?></td>
					<td><?php echo $item->nama_pemegang; ?></td>
					<td><?php echo $item->alamat_lesen; ?></td>
					<td><?php echo $item->alamat_harta; ?></td>
					<td><?php echo $item->noic_nosyarikat; ?></td>
					<td><?php echo $item->no_telefon; ?></td>
					<td><?php echo $item->emel; ?></td>
						<td><?php echo $item->tarikh_daftar; ?></td>
						<td><?php echo $item->tarikh_tamat; ?></td>
						<td><?php echo $item->tarikh_kemaskini; ?></td>
						<td><?php echo $item->bil_bilik; ?></td>
						<td>
						<?php echo $item->nama_status; ?>
					
						
						</td>
				</tr>
				<?php
				endforeach;
			?>
		<tr>
		<td colspan=16><p align='right'>
<font align='right' size="3" style="font-weight:bold;">LAST PRINT <?php echo $date;?></font>
</p>
		</td>


		</tr>



</table>



