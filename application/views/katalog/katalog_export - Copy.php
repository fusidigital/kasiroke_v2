<html>
<head>
	<title>Katalog Produk Qhomemart</title>

	<style type="text/css">
		*{
			font-size: 16px !important;
			margin: 0;
		}
		body{
			font-family: sans-serif;
		    -webkit-text-size-adjust: 100%;
		    -ms-text-size-adjust: 100%;
		    margin: 0;
		}
		td.judul{
			font-size: 20px !important;
			font-weight: bold;
		}
		.harga{
			padding: 10px 0;
			/*background-color: #ddd;*/
		}
		.harga>strong{
			font-size: 24px !important;
		}
		table {
			width: 100%;
			margin: 0;
			border: 0;
			/*border: 1px solid #ddd;*/
			border-collapse: collapse;
		}
		table td{
			padding: 0;
		}
		table tr.produk{
			border-bottom: 1px solid #000;
		}
		table *{
			background-color: transparent;
		}
		table>tbody td{
			padding-right: 10mm;
		}
		p{
			margin: 0 !important;
			line-height: 1.5;
		}@page {
            margin: 0mm;
            margin-header: 0mm;
            margin-footer: 0mm;
        }
	</style>
</head>

<body>
	<center>
	<table border="0">
		<thead>
			<tr>
				<td colspan="2" style="padding-bottom: 5mm;">
					<img src="<?php echo site_url('assets/images/header.png') ?>">
				</td>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($data as $row): ?>
			<tr class="produk">
			<td width="115" bgcolor="white" valign="top">
				<center>
				<div class="harga">
					<strong><?php echo "Rp ".rp($row->PdHrgJKNet) ?></strong>
					<?php if ($row->PdHrgJKNet<$row->PdHrgPL): ?>
					<br><del><?php echo "Rp ".rp($row->PdHrgPL) ?></del>
					<?php endif ?>
				</div>
				<img src="<?php echo ($row->PdFoto1=='')?site_url('assets/images/no_photo_produk.png'):site_url($row->PdFoto1)  ?>" width="150" height="150">
				<?php if ($row->PdFoto2!=''): ?>
				<img src="<?php echo site_url($row->PdFoto2) ?>" width="150" height="150">
				<?php endif ?>
				<?php if ($row->PdFoto3!=''): ?>
				<img src="<?php echo site_url($row->PdFoto3) ?>" width="150" height="150">
				<?php endif ?>
				<?php if ($row->PdFoto4!=''): ?>
				<img src="<?php echo site_url($row->PdFoto4) ?>" width="150" height="150">
				<?php endif ?>
				<?php if ($row->PdFoto5!=''): ?>
				<img src="<?php echo site_url($row->PdFoto5) ?>" width="150" height="150">
				<?php endif ?>
				<?php if ($row->PdFoto6!=''): ?>
				<img src="<?php echo site_url($row->PdFoto6) ?>" width="150" height="150">
				<?php endif ?>
				</center>
			</td>
			<td width="500" valign="top" bgcolor="white">
				<table border="0">
					<tbody>
						<tr>
						<td colspan="3" valign="top" class="judul"><?php echo ($row->PdNmAlias!=''?$row->PdNmAlias:$row->PdNm) ?></td>
					</tr>
					<tr>
						<td colspan="3" valign="top">SKU : <strong><?php echo $row->PdANo ?></strong></td>
					</tr>
					<tr>
						<td colspan="3" valign="top">
							<?php echo 	$row->PdDeskripsi ?>
						</td>
					</tr>
				</tbody>
				</table>
			</td>
		</tr>
		<?php endforeach ?>
	</tbody></table>
	</center>
</body>
</html>

