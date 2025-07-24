<?php
$monthNames = [
	1 => 'Januari',
	2 => 'Februari',
	3 => 'Mac',
	4 => 'April',
	5 => 'Mei',
	6 => 'Jun',
	7 => 'Julai',
	8 => 'Ogos',
	9 => 'September',
	10 => 'Oktober',
	11 => 'November',
	12 => 'Disember'
];
?>

<style>
	.table-modern {
		width: 100%;
		border-collapse: collapse;
		font-size: 13px;
	}

	.table-modern th,
	.table-modern td {
		border: 1px solid #ddd;
		padding: 8px;
		text-align: right;
	}

	.table-modern th {
		background-color: #f2f2f2;
		text-align: center;
	}

	.highlight-beza {
		background-color: #004080 !important;
		color: #fff !important;
		font-weight: bold;
	}

	.section-title {
		font-size: 20px;
		font-weight: bold;
		color: #2c3e50;
		margin-bottom: 15px;
	}

	.row {
		display: flex;
		flex-wrap: wrap;
		gap: 20px;
	}

	.col-md-4 {
		flex: 0 0 32%;
	}

	.form-control {
		padding: 6px 10px;
		border: 1px solid #ccc;
		border-radius: 4px;
		width: 100%;
		box-sizing: border-box;
	}

	.btn {
		padding: 8px 16px;
		border: none;
		border-radius: 4px;
		cursor: pointer;
	}
</style>

<div style="margin-left:0px;">
	<font size="4">LAPORAN ISTIHAR & BAYARAN OLEH HOTEL</font>
	<br><br>
</div>

<?php if (isset($tahun)): ?>
	<p><strong>Laporan perbezaan istihar dan bayaran bagi tahun <?= $tahun ?><?= isset($hotel_name) && $hotel_name ? " dan hotel mengandungi '$hotel_name'" : '' ?>.</strong><br>
		Jumlah rekod: <?= isset($total_rows) ? $total_rows : count($items) ?> rekod hotel</p>
<?php endif; ?>

<div class="container" style="margin-bottom: 20px;">
	<div class="form-wrapper" style="background-color: #f9f9f9; padding: 15px 20px; border: 1px solid #ccc; border-radius: 8px;">
		<?php
		$attributes = array('name' => 'form1', 'class' => 'form-inline', 'style' => 'margin-bottom: 0;');
		echo form_open('pbt/laporan_isytihar_vs_bayaran_hotel', $attributes);
		if (isset($form1_errors)) echo $form1_errors;
		?>
		
		<label style="margin-right: 10px;"><strong>Nama Hotel</strong></label>
		<input type="text" class="input span3" name="hotel_name"
			value="<?= isset($hotel_name) ? $hotel_name : '' ?>"
			placeholder="(Optional) Masukkan nama hotel"
			style="margin-right: 15px; vertical-align: middle;" />
		
		<label style="margin-right: 10px;"><strong>Tahun</strong></label>
		<select name="tahun" class="input span2" style="margin-right: 15px; vertical-align: middle;">
			<option value="">Pilih Tahun</option>
			<?php foreach ($tahuns as $tahun1): ?>
				<option value="<?= $tahun1->tahun; ?>" <?= (isset($tahun) && $tahun == $tahun1->tahun) ? 'selected' : '' ?>>
					<?= $tahun1->tahun; ?>
				</option>
			<?php endforeach; ?>
		</select>
		
		<input type="submit" name="btn_carian" value="🔍 Cari" class="btn btn-success" style="vertical-align: middle;" />

		</form>
	</div>
</div>


<?php if (isset($tahun)): ?>


	<?php if (isset($pagination_links)): ?>
		<div style="margin-bottom: 10px;"><?= $pagination_links ?></div>
	<?php endif; ?>

	<div class="span12" style="margin:0;">
		<?php if (isset($items)): ?>
			<table class="table-modern">
				<thead>
					<tr>
						<th rowspan="2">Bil</th>
						<th rowspan="2">Hotel</th>
						<th rowspan="2">No Lesen</th>
						<th rowspan="2">Jenis</th>
						<?php foreach ($monthNames as $m): ?>
							<th><?= $m ?></th>
						<?php endforeach; ?>
						<th>Jumlah</th>
					</tr>
					<tr>
						<?php for ($i = 1; $i <= 12; $i++): ?>
							<th>(RM)</th>
						<?php endfor; ?>
						<th>(RM)</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$bil = isset($offset) ? $offset + 1 : 1;
					for ($i = 1; $i <= 12; $i++) {
						$total_isytihar[$i] = 0;
						$total_bayaran[$i] = 0;
						$total_beza[$i] = 0;
					}

					foreach ($items as $item):
					?>
						<tr style="background-color:#e6f7ff;">
							<td rowspan="3"><?= $bil++ ?></td>
							<td rowspan="3"><?= $item['nama_hotel'] ?></td>
							<td rowspan="3"><?= $item['no_lesen'] ?></td>
							<td><strong>Isytihar</strong></td>
							<?php for ($i = 1; $i <= 12; $i++): ?>
								<?php $value = floatval($item['isytihar'][$i]);
								$total_isytihar[$i] += $value; ?>
								<td><?= number_format($value, 2) ?></td>
							<?php endfor; ?>
							<td><strong><?= number_format(array_sum($item['isytihar']), 2) ?></strong></td>
						</tr>
						<tr style="background-color:#d9f9d9;">
							<td><strong>Bayar</strong></td>
							<?php for ($i = 1; $i <= 12; $i++): ?>
								<?php $value = floatval($item['bayaran'][$i]);
								$total_bayaran[$i] += $value; ?>
								<td><?= number_format($value, 2) ?></td>
							<?php endfor; ?>
							<td><strong><?= number_format(array_sum($item['bayaran']), 2) ?></strong></td>
						</tr>
						<tr style="background-color:#ffe6e6;">
							<td><strong>Beza</strong></td>
							<?php for ($i = 1; $i <= 12; $i++): ?>
								<?php
								$value = floatval($item['beza'][$i]);
								$total_beza[$i] += $value;
								$class = ($value != 0) ? 'highlight-beza' : '';
								?>
								<td class="<?= $class ?>"><?= number_format($value, 2) ?></td>
							<?php endfor; ?>
							<td><strong><?= number_format(array_sum($item['beza']), 2) ?></strong></td>
						</tr>
					<?php endforeach; ?>

					<!-- GRAND TOTAL -->
					<?php if (isset($total_summary) && (!isset($hotel_name) || $hotel_name == '')): ?>
						<tr style="font-weight: bold; background-color:#e6f7ff;border-top: 2px solid #000;">
							<td colspan="4">Jumlah Keseluruhan (Isytihar)</td>
							<?php for ($i = 1; $i <= 12; $i++): ?>
								<td><?= number_format($total_summary['isytihar'][$i], 2) ?></td>
							<?php endfor; ?>
							<td><?= number_format(array_sum($total_summary['isytihar']), 2) ?></td>
						</tr>
						<tr style="font-weight: bold; background-color:#d9f9d9;">
							<td colspan="4">Jumlah Keseluruhan (Bayaran)</td>
							<?php for ($i = 1; $i <= 12; $i++): ?>
								<td><?= number_format($total_summary['bayaran'][$i], 2) ?></td>
							<?php endfor; ?>
							<td><?= number_format(array_sum($total_summary['bayaran']), 2) ?></td>
						</tr>
						<tr style="font-weight: bold; background-color:#ffe6e6;">
							<td colspan="4">Jumlah Keseluruhan (Beza)</td>
							<?php for ($i = 1; $i <= 12; $i++): ?>
								<td><?= number_format($total_summary['beza'][$i], 2) ?></td>
							<?php endfor; ?>
							<td><?= number_format(array_sum($total_summary['beza']), 2) ?></td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>

		<?php endif; ?>
	</div>

	<br />&nbsp;
	<?php if (isset($pagination_links)) echo $pagination_links; ?>

<?php endif; ?>