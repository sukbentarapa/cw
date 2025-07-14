<?php
$count = count($items);
if($count > 0){
?>
<table class="table table-bordered table-striped" style="font-size:13px;">
	<thead>
		<tr>
			<th width="20px;">Bil</th>
			<th>PBT/JABATAN</th>
			<th>Nama</th>
			<th>No. IC</th>
			<th width="160px;">Tindakan</th>
			<th>Aktif</th>
		</tr>
	</thead>
	<tbody>
		<?php
			$bil = 1;
			foreach($items as $item):
			?>
			<tr>
				<td><?php echo $bil; $bil++; ?></td>
				<td>
					<?php 
						echo $item->nama_jabatan; 
					?>
				</td>
				<td><?php echo $item->nama; ?></td>
				<td><?php echo $item->noic; ?></td>
				<td>
					<a style="font-size:11px;padding:1px 3px;" class="btn btn-info" href="<?php echo base_url(); ?>index.php/ukt/ubahsuai_pengguna/<?php echo $item->id; ?>">Ubahsuai</a>
					
				</td>
				<td><?php echo $item->aktif; ?></td>
			</tr>
			<?php
			endforeach;
		?>
	</tbody>
</table>

<?php echo $this->pagination->create_links(); ?>

<?php
}else{
	echo '<div class="alert alert-block">Tiada Pengguna Mendaftar</div>';
}
?>
