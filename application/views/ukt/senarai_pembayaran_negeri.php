<table class="table table-bordered table-striped" style="font-size:13px;">
	<thead>
		<tr>
			<th width="20px;">Bil</th>
			<th>No Resit</th>
			<th>Jumlah Bayaran</th>
			<th width="80px;">Status</th>
		</tr>
	</thead>
	<tbody>
		<?php
			$bil = 1;
			foreach($items as $item):
			?>
			<tr>
				<td><?php echo $bil; $bil++; ?></td>
				<td><?php echo $item->no_resit; ?></td>
				<td><?php echo $item->jumlah; ?></td>
				<td><?php echo $item->status; ?></td>
			</tr>
			<?php
			endforeach;
		?>
	</tbody>
</table>
<?php echo $this->pagination->create_links(); ?>