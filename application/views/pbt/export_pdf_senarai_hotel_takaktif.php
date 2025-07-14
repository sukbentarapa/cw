<table border="1" width="100%">

			<tr>
			<td colspan="16" align="center"><font align='right' style="font-weight:bold;font-size:16px;">SENARAI HOTEL <?php echo strtoupper($nama_pbt); ?></font></td>

			</tr>
			

				<tr nobr="true" style="font-size:12px;">

				<th style="text-align:center;font-size:11px;">Bil</th>
				<th style="text-align:center;font-size:11px;">PBT</th>
				<th style="text-align:center;font-size:11px;">Kategori Hotel</th>
				<th style="text-align:center;font-size:11px;">Nama Hotel</th>
				<th style="text-align:center;font-size:11px;">No Lesen</th>
				<th style="text-align:center;font-size:11px;">Nama Pemegang Lesen</th>
				<th style="text-align:center;font-size:11px;">Alamat Pemegang Lesen</th>
				<th style="text-align:center;font-size:11px;">Alamat Harta</th>
				<th style="text-align:center;font-size:11px;">No Syarikat / No Kad Pengenalan</th>
				<th style="text-align:center;font-size:11px;">No. Telefon</th>
				<th style="text-align:center;font-size:11px;">Emel</th>
				<th style="text-align:center;font-size:11px;">Tarikh Daftar</th>
				<th style="text-align:center;font-size:11px;">Tarikh Tidak Aktif</th>
				<th style="text-align:center;font-size:11px;">Tarikh Kemaskini</th>
				<th style="text-align:center;font-size:11px;">Bil Bilik</th>
				<th style="text-align:center;font-size:11px;">Status Hotel</th>

				</tr>



			

	<?php
				$bil = 1;
				foreach($items as $item):
				?>
				<tr nobr="true">
					<td style="text-align:center;font-size:11px;"><?php echo $bil; $bil++; ?></td>
					<td style="text-align:center;font-size:11px;"><?php echo $item->nama_singkat; ?></td>
					<td style="text-align:center;font-size:11px;"><?php echo $item->nama_kategori; ?></td>
					<td style="text-align:center;font-size:11px;"><?php echo $item->nama_hotel; ?></td>
					<td style="text-align:center;font-size:11px;"><?php echo $item->no_lesen; ?></td>
					<td style="text-align:center;font-size:11px;"><?php echo $item->nama_pemegang; ?></td>
					<td style="text-align:center;font-size:11px;"><?php echo $item->alamat_lesen; ?></td>
					<td style="text-align:center;font-size:11px;"><?php echo $item->alamat_harta; ?></td>
					<td style="text-align:center;font-size:11px;"><?php echo $item->noic_nosyarikat; ?></td>
					<td style="text-align:center;font-size:11px;"><?php echo $item->no_telefon; ?></td>
					<td style="text-align:center;font-size:11px;"><?php echo $item->emel; ?></td>
						<td style="text-align:center;font-size:11px;"><?php echo $item->tarikh_daftar; ?></td>
						<td style="text-align:center;font-size:11px;"><?php echo $item->tarikh_tamat; ?></td>
						<td style="text-align:center;font-size:11px;"><?php echo $item->tarikh_kemaskini; ?></td>
						<td style="text-align:center;font-size:11px;"><?php echo $item->bil_bilik; ?></td>
						<td style="text-align:center;font-size:11px;">
						<?php echo $item->nama_status; ?>
					
						
						</td>
				</tr>
				<?php
				endforeach;
			?>
		<tr>
		<td colspan="16"><p align='right'>
<font align='right' style="font-weight:bold;font-size:14px;">LAST PRINT <?php echo $date;?></font>
</p>
		</td>


		</tr>



</table>



