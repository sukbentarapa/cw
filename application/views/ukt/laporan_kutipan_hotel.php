<table class="table table-bordered table-striped" style="font-size:13px;">
	<thead>
		<tr>
			<th width="20px;">Bil</th>
			<th>Hotel</th>
			<th>Bulan</th>
			<th width="80px;">Tahun</th>
			<th width="80px;">Bilik Operasi</th>
			<th width="80px;">Bilik Dihuni</th>
			<th width="80px;">Jumlah Bil</th>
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
				<td><?php echo $item->bulan; ?></td>
				<td><?php echo $item->tahun; ?></td>
				<td><?php echo $item->bilik_operasi; ?></td>
				<td><?php echo $item->bilik_dihuni; ?></td>
				<td><?php echo $item->jumlah; ?></td>
			</tr>
			<?php
			endforeach;
		?>
	</tbody>
</table>
<?php echo $this->pagination->create_links(); ?>