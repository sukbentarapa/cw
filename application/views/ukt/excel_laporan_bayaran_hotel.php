<?php
header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=Laporan_bayaran_hotel.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<table border='1' width="70%">
	<tr>
		<th colspan=15>Laporan Bayaran Hotel</th>
	</tr>
	<tr>
		<th>Bil</th>
		<th>Hotel</th>
		<th>No Lesen</th>
		<th>Januari</th>
		<th>Februari</th>
		<th>Mac</th>
		<th>April</th>
		<th>Mei</th>
		<th>Jun</th>
		<th>Julai</th>
		<th>Ogos</th>
		<th>September</th>
		<th>Oktober</th>
		<th>November</th>
		<th>Disember</th>
		<th>Jumlah</th>
	</tr>
	<?php
	$bil = 1;
	$j1 = 0;
	$j2 = 0;
	$j3 = 0;
	$j4 = 0;
	$j5 = 0;
	$j6 = 0;
	$j7 = 0;
	$j8 = 0;
	$j9 = 0;
	$j10 = 0;
	$j11 = 0;
	$j12 = 0;
	foreach($items as $item):
	?>
	<tr>
		<td><?php echo $bil; $bil++; ?></td>
		<td><?php echo $item->nama_hotel; ?></td>
		<td><?php echo $item->no_lesen; ?></td>
		<td><?php $j1 = $j1 + $item->jan; echo number_format($item->jan, 2); ?></td>
		<td><?php $j2 = $j2 + $item->feb; echo number_format($item->feb, 2); ?></td>
		<td><?php $j3 = $j3 + $item->mac; echo number_format($item->mac, 2); ?></td>
		<td><?php $j4 = $j4 + $item->apr; echo number_format($item->apr, 2); ?></td>
		<td><?php $j5 = $j5 + $item->mei; echo number_format($item->mei, 2); ?></td>
		<td><?php $j6 = $j6 + $item->jun; echo number_format($item->jun, 2); ?></td>
		<td><?php $j7 = $j7 + $item->jul; echo number_format($item->jul, 2); ?></td>
		<td><?php $j8 = $j8 + $item->ogo; echo number_format($item->ogo, 2); ?></td>
		<td><?php $j9 = $j9 + $item->sep; echo number_format($item->sep, 2); ?></td>
		<td><?php $j10 = $j10 + $item->okt; echo number_format($item->okt, 2); ?></td>
		<td><?php $j11 = $j11 + $item->nov; echo number_format($item->nov, 2); ?></td>
		<td><?php $j12 = $j12 + $item->dis; echo number_format($item->dis, 2); ?></td>
		<td><?php $jum = $item->dis + $item->nov + $item->okt + $item->sep + $item->ogo + $item->jul + $item->jun + 
		$item->mei + $item->apr + $item->mac + $item->feb + $item->jan; echo number_format($jum, 2); ?></td>
	</tr>
	<?php
	endforeach;
	?>
	<tr>
		<td>Jumlah</td>
		<td></td>
		<td></td>
		<td><?php echo number_format($j1, 2); ?></td>
		<td><?php echo number_format($j2, 2); ?></td>
		<td><?php echo number_format($j3, 2); ?></td>
		<td><?php echo number_format($j4, 2); ?></td>
		<td><?php echo number_format($j5, 2); ?></td>
		<td><?php echo number_format($j6, 2); ?></td>
		<td><?php echo number_format($j7, 2); ?></td>
		<td><?php echo number_format($j8, 2); ?></td>
		<td><?php echo number_format($j9, 2); ?></td>
		<td><?php echo number_format($j10, 2); ?></td>
		<td><?php echo number_format($j11, 2); ?></td>
		<td><?php echo number_format($j12, 2); ?></td>
		<td><?php $total = $j1 + $j2 + $j3 + $j4 + $j5 + $j6 + $j7 + 
		$j8 + $j9 + $j10 + $j11 + $j12; echo number_format($total, 2); ?></td>
	</tr>
</table>