<html style="padding:10px;">
<head>
</head>
<body>
	<table class="tabel" id="tabel_excel">
		<thead>
			<tr>
				<td colspan="1">
					<h2 style="text-transform: uppercase;"><b>Supplier dengan Orderan Terbesar Per-Hari Ini</b></h2>
				</td>
				<td colspan="1" style="text-align: right; vertical-align:top;">
					<h4 class="red span1 font18"><?= getconfig('nmpt') ?></h4>
					<h4 class="red span1">YOGYAKARTA</h4>
				</td>
			</tr>
			<tr>
				<td colspan="2"></td>
			</tr>
			<tr>
				<td colspan="2"></td>
			</tr>
			<tr class="garis-atas garis-bawah">
				<td class="center"><b>Supplier</b></td>
				<td class="center"><b>Total Orderan</b></td>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($data as $k => $v) { ?>
				<tr>
					<td><?=$v['a']?></td>
					<td class="right" nowrap=""><?=$v['b']?></td>
				</tr>
			<?php } ?>
		</tbody>
	</table>
</body>
</html>