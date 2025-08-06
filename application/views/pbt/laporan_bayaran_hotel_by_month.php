<?php
$monthNames = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Mac', 4 => 'April',
    5 => 'Mei', 6 => 'Jun', 7 => 'Julai', 8 => 'Ogos',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Disember'
];

$bil = 1;
$totalMonth = 0;
?>

<div class="well" style="background-color: #f5f5f5; padding: 20px; margin-bottom: 20px; border-left: 5px solid #337ab7;">
    <h4 style="margin: 0;">
        
        Laporan Kutipan Hotel - 
        <strong><?= isset($monthNames[$bulan]) ? $monthNames[$bulan] : 'Bulan Tidak Sah'; ?> <?= $tahun; ?></strong>
    </h4>
    <p style="margin: 10px 0 0;">
        Jumlah Kutipan Bulan Ini:
        <span style="font-size: 18px; color: green; font-weight: bold;">
            RM <?= number_format(array_sum(array_map(function($i){ return $i->jumlah; }, $items)), 2); ?>
        </span>
    </p>
</div>

<table class="table table-bordered table-striped" style="font-size:13px;">
    <thead style="background-color: #e6f2ff;">
        <tr>
            <th width="10px;">Bil</th>
            <th>Nama Hotel</th>
            <th>No Lesen</th>
            <th><?= $monthNames[$bulan]; ?></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?= $bil++; ?></td>
                <td><?= $item->nama_hotel; ?></td>
                <td><?= $item->no_lesen; ?></td>
                <td<?= $item->jumlah > 0 ? " style='background-color:#D0F5A9'" : ''; ?>>
                    <?= number_format($item->jumlah, 2); ?>
                </td>
            </tr>
            <?php $totalMonth += $item->jumlah; ?>
        <?php endforeach; ?>

        <tr style="font-weight: bold; background-color: #ffe6e6;">
            <td>Jumlah</td>
            <td colspan="2"></td>
            <td>RM <?= number_format($totalMonth, 2); ?></td>
        </tr>
    </tbody>
</table>

