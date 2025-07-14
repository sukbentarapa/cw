<table class="table table-bordered table-striped" style="font-size:13px;">
	<thead>
		<tr>
			
			<th width="100px;">Tarikh Bil</th>
			<th width="50px;">Bulan</th>
			<th width="30px;">Tahun</th>
			<th>Jumlah Perlu Bayar</th>
			<th>Jumlah Telah Dibayar</th>
			<th>Baki</th>
			<th width="50px;">Bil. Bilik Dihuni/Disewa</th>
			<th width="100px;">Cetak Bil</th>
		</tr>
	</thead>
	<tbody>
		<?php
			
			$bil = 1;
			foreach($items as $item):
			?>
			<tr>

				<td><?php if($item->tarikh_kunci == null){ echo "Tiada Tarikh"; }else{ echo $item->tarikh_kunci; } ?></td>
				<td>
					<?php 
					// echo $item->bulan; 
					if(isset($item->bulan) AND $item->bulan == 1){ echo "Januari"; }
					if(isset($item->bulan) AND $item->bulan == 2){ echo "Februari"; }
					if(isset($item->bulan) AND $item->bulan == 3){ echo "Mac"; }
					if(isset($item->bulan) AND $item->bulan == 4){ echo "April"; }
					if(isset($item->bulan) AND $item->bulan == 5){ echo "Mei"; }
					if(isset($item->bulan) AND $item->bulan == 6){ echo "Jun"; }
					if(isset($item->bulan) AND $item->bulan == 7){ echo "Julai"; }
					if(isset($item->bulan) AND $item->bulan == 8){ echo "Ogos"; }
					if(isset($item->bulan) AND $item->bulan == 9){ echo "September"; }
					if(isset($item->bulan) AND $item->bulan == 10){ echo "Oktober"; }
					if(isset($item->bulan) AND $item->bulan == 11){ echo "November"; }
					if(isset($item->bulan) AND $item->bulan == 12){ echo "Disember"; }
					?>
				</td>
				<td><?php echo $item->tahun; ?></td>
				<td>RM <?php echo number_format($item->jumlah,2); ?></td>
				<td>RM <?php echo number_format($item->bayaran,2); ?></td>
				<td>RM <?php echo number_format($item->jumlah - $item->bayaran,2); ?></td>
				<td><?php echo $item->jumlah_bilik; ?></td>
				<td>
					<a class="btn btn-primary" href="<?php echo base_url(); ?>index.php/hotel/cetak_bil1/<?php echo $item->id; ?>">
					Cetak Bil</a>
				</td>
			</tr>
			<?php
			endforeach;
		?>
	</tbody>
</table>
<?php echo $this->pagination->create_links(); ?>