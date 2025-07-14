<?php  
header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=laporan_kunci_bil.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<table border="1" cellspacing="0" cellpadding="0">
	<thead>
		<tr>
			<th rowspan="2">Tarikh</th>
			<th>Bilangan Bilik Boleh Disewakan</th>
			<th>Bilangan Bilik Disewakan / Dihuni</th>
			<th>Bilangan <i>House Use Room</i></th>
			<th>Bilangan <i>Complimentary Room</i></th>
			<th>Bilangan Bilik Dikenakan Caj Warisan</th>
			<th>Kadar Caj Warisan</th>
			<th>Jumlah Caj Warisan Perlu Dibayar</th>
		</tr>
		<tr>
			<td>A</td>
			<td>B</td>
			<td>C</td>
			<td>D</td>
			<td>E = B - C - D</td>
			<td>F</td>
			<td>G = E * F</td>
		</tr>
	</thead>
	<tbody>
		<?php
		$m_days = intval($days);
		$j_v1 = '';
		$j_v2 = '';
		$j_v3 = '';
		$j_v4 = '';
		$j_v5 = '';
		$j_v6 = '';
		$j_v7 = '';
		for($i=1; $i <= $m_days; $i++){
			$dat = '';
			if($i < 10){
				if($bulan < 10){
					$bulan = intval($bulan);
					$dat = $tahun.'-0'.$bulan.'-0'.$i;
				}else{
					$dat = $tahun.'-'.$bulan.'-0'.$i;
				}
			}else{
				if($bulan < 10){
					$dat = $tahun.'-0'.$bulan.'-'.$i;
				}else{
					$dat = $tahun.'-'.$bulan.'-'.$i;
				}
			}
			
			$v1 = '';
			$v2 = '';
			$v3 = '';
			$v4 = '';
			$v5 = '';
			$v6 = '';
			$v7 = '';
			
			
			foreach($items as $item):
				if($item->tarikh_bayaran == $dat){
					$v1 = $item->bilik;
					$j_v1 = $j_v1 + $v1;
					$v2 = $item->bilik_disewa;
					$j_v2 = $j_v2 + $v2;
					$v3 = $item->in_house;
					$j_v3 = $j_v3 + $v3;
					$v4 = $item->compli;
					$j_v4 = $j_v4 + $v4;
					$v5 = $item->bilik_disewa - $item->in_house - $item->compli;
					$j_v5 = $j_v5 + $v5;
					$v6 = $item->jumlah;
					$j_v6 = $j_v6 + $v6;
					$v7 = $item->id;
				}
			endforeach;
			?>
			<tr>
				<td><?php echo $i; echo '/'; echo $bulan; echo '/'; echo $tahun; ?></td>
				<td>
					<?php echo $v1; ?>
				</td>
				<td>
					<?php echo $v2; ?>
				</td>
				<td>
					<?php echo $v3; ?>
				</td>
				<td>
					<?php echo $v4; ?>
				</td>
				<td>
					<?php echo $v5; ?>
				</td>
				<td>
					RM 2.00
				</td>
				<td>
					<?php echo $v6; ?>
				</td>
			</tr>
			<?php
		}
		?>
		<tr>
			<td>Jumlah</td>
			<td>
				<?php echo $j_v1; ?>
			</td>
			<td>
				<?php echo $j_v2; ?>
			</td>
			<td>
				<?php echo $j_v3; ?>
			</td>
			<td>
				<?php echo $j_v4; ?>
			</td>
			<td>
				<?php echo $j_v5; ?>
			</td>
			<td>
				RM 2.00
			</td>
			<td>
				<?php echo number_format((float)$j_v6, 2, '.', ''); ?>
			</td>
		</tr>
	</tbody>
</table>