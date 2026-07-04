<html style="padding:10px;">
<head>
</head>
<body>
	<table class="tabel" id="tabel_excel">
		<thead>
			<tr>
				<td colspan="1">
					<h2><b>UMUR PRODUK</b></h2>
				</td>
				<td colspan="2" style="text-align: right; vertical-align:top;">
					<h4 class="red span1 font18"><?= getconfig('nmpt') ?></h4>
					<h4 class="red span1">YOGYAKARTA</h4>
				</td>
			</tr>
			<tr>
				<td colspan="3"></td>
			</tr>
			<tr>
				<td colspan="3"></td>
			</tr>
			<tr class="garis-atas garis-bawah">
				<td class="center"><b>Nama Produk</b></td>
				<td class="center"><b>Umur Produk</b></td>
				<td class="center" colspan="2"><b>Stok</b></td>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($data as $k => $v) { ?>
				<tr>
					<td><?=$v['a']?></td>
					<td class="right" nowrap="" style="text-transform: uppercase;"><?=$v['b']?></td>
					<td class="right"><?=$v['c']?></td>
				</tr>
			<?php } ?>
		</tbody>
	</table>
</body>
</html>