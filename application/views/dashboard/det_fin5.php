<html style="padding:10px;">
<head>
</head>
<body>
	<table class="tabel" id="tabel_excel">
		<thead>
			<tr>
				<td colspan="10">
					<div class="kiri">
						<h2 class="span1 font16"><b>STATUS PEMBAYARAN SO</b></h2>
					</div>
					<div class="right">
						<h2 class="red span1 font18"><?= getconfig('nmpt') ?></h2>
						<h4 class="red span1">YOGYAKARTA</h4>
					</div>
				</td>
			</tr>
			<tr class="garis-atas garis-bawah">
				<td><b>Tgl SO</b></td>
				<td><b>No.SO</b></td>
				<td><b>Tipe</b></td>
				<td><b>Sales</b></td>
				<td class="right"><b>Total SO</b></td>
				<td class="right"><b>Total Kirim</b></td>
				<td class="right"><b>Total Bayar</b></td>
				<td class="right"><b>Sisa Bayar</b></td>
				<td class="right"><b>Tgl Fnlz</b></td>
			</tr>
		</thead>
		<tbody>
			<tr class="bg-gray">
				<td colspan="5"><b>Customer : yk06730 - PEMAKAIAN BJ</b></td>
				<td colspan="4"></td>
			</tr>
			<?php $tot=$krm=$byr=$sis=0;
			foreach($data as $k => $v) { 
				$sisa = $v->SOValue-$v->SOTotByr;
				?>
				<tr>
					<td><?=tgl($v->SOTgl)?></td>
					<td><?=$v->SOANo?></td>
					<td class="center"><?=$v->SOTipe?></td>
					<td><?=$v->SaNm?></td>
					<td class="right"><?=rp($v->SOValue)?></td>
					<td class="right"><?=rp($v->krm)?></td>
					<td class="right"><?=rp($v->SOTotByr)?></td>
					<td class="right"><?=rp($sisa)?></td>
					<td><?=tgl($v->SOTglFnlz)?></td>
				</tr>
				<?php $tot += $v->SOValue; $krm += $v->krm; $byr += $v->SOTotByr; $sis += $sisa;
			} ?>
			<tr class="garis-bawah">
				<td colspan="4" class="right"><b>TOTAL UNTUK CUSTOMER PEMAKAIAN BJ  : </b></td>
				<td class="right garis-atas"><b><?=rp($tot)?></b></td>
				<td class="right garis-atas"><b><?=rp($krm)?></b></td>
				<td class="right garis-atas"><b><?=rp($byr)?></b></td>
				<td class="right garis-atas"><b><?=rp($sis)?></b></td>
				<td></td>
			</tr>
		</tbody>
	</table>
</body>
</html>