<?php
header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=Laporan_ringkasan.xls");
header("Pragma: no-cache");
header("Expires: 0");
$pbt = '';
if($id_pbt == 1){
	$pbt = 'MBMB';
}else if($id_pbt == 4){
	$pbt = 'MPJ';
}else if($id_pbt == 5){
	$pbt = 'MPAG';
}else{
	$pbt = 'MPHTJ';
}
?>

<table border='1' width="70%">
	<tr>
	<th colspan=2><?php foreach($nama_bulan as $nama): 

	if($nama->id_bulan == $bulan1){
	?>
	
		<font size="3">Laporan Hotel Dari <?php echo $nama->nama_bulan; ?><?php
		}
		endforeach;
		?> Hingga <?php foreach($nama_bulan as $nama): 

	if($nama->id_bulan == $bulan2){
	?>
	<font size="3"><?php echo $nama->nama_bulan; ?><?php
		}
		endforeach;
		?> <?php echo $tahun ?></font>
		
</th>
	</tr>
	<tr>
		<th></th>
		<th>
			<?php 
			echo $pbt;
			?>
		</th>
	</tr>
	<tr>
		<td>
			Jumlah Perlu Dibayar Oleh Hotel
		</td>
		<td>
			<?php
			$total_bil = 0;
			$mbmb_bil = 0;
			foreach($bils as $bil):
				if($bil->id_pbt == $id_pbt){
					echo number_format($bil->jumlah,2);
					$total_bil = $bil->jumlah;
					$mbmb_bil = $bil->jumlah;
				}
			endforeach;
			?>
		</td>
	</tr>
	<tr>
		<td>
			Jumlah Telah Diterima Oleh PBT
		</td>
		<td>
			<?php
			$total_pbt = 0;
			$mbmb_pbt = 0;
			$total60 = 0;
			$mbmb_hasil = 0;
			
			$total40 = 0;
			foreach($pbts as $pbt):
				if($pbt->id_pbt == $id_pbt){
					echo number_format($pbt->jumlah,2);
					$total_pbt = $pbt->jumlah;
					$mbmb_pbt = $pbt->jumlah;
					
					$total60 = $pbt->jumlah * 60/100;
					$mbmb_hasil = $total60;
					
					$total40 = $pbt->jumlah * 40/100;
				}
			endforeach;
			?>
		</td>
	</tr>
	<tr>
		<td>
			Baki Belum Diterima Oleh PBT
		</td>
		<td>
			<?php
				echo number_format($total_bil - $total_pbt, 2);
			?>
		</td>
	</tr>
	<tr>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td>
			Jumlah Telah Diterima Oleh PBT
		</td>
		<td>
			<?php
			echo number_format($total_pbt,2);
			?>
		</td>
	</tr>
	<tr>
		<td>
			60% Akuan Amanah
		</td>
		<td>
			<?php
			echo number_format($total60, 2);
			?>
		</td>
	</tr>
	<tr>
		<td>
			40% Hasil PBT
		</td>
		<td>
			<?php	
			echo number_format($total40, 2);
			?>
		</td>
	</tr>
	<tr>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td>
			60% Akuan Amanah
		</td>
		<td>
			<?php
			echo number_format($total60, 2);
			?>
		</td>
	</tr>
	<tr>
		<td>
			Bayaran Yang Telah Dibuat Oleh PBT
		</td>
		<td>
			<?php
			$total_kn = 0;
			$mbmb_kn = 0;
			foreach($kns as $kn):
				if($kn->id_pbt == $id_pbt){
					echo number_format($kn->jumlah,2);
					$total_kn = $kn->jumlah;
					$mbmb_kn = $kn->jumlah;
				}
			endforeach;
			?>
		</td>
	</tr>
	<tr>
		<td>
			Baki Belum Terima Oleh Kerajaan Negeri
		</td>
		<td>
			<?php
				echo number_format($mbmb_hasil - $mbmb_kn, 2);
			?>
		</td>
	</tr>
</table>