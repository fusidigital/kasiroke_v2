<html>
<head>
	<title>Katalog Produk Qhomemart</title>
</head>

<style type="text/css">
	body, body p{
		font-size: 14px !important;
		font-family: sans-serif !important;
		color: #000 !important;
		margin: 0;
	}
	@page{
		background-image: url('<?php echo site_url('assets/images/bg_pdf.jpg') ?>');
		background-repeat: no-repeat;
		background-size: 100% 100%;
	    margin-top: 48mm;
	    margin-bottom: 5mm;
	    margin-left: 5mm;
	    margin-right: 10mm;
	}
	.harga{
		margin-top: 20px;
		font-size: 30px;
		font-weight: bold;
	}
	.harga del{
		font-size: 25px !important;
		font-weight: normal;
	}
	.judul{
		font-size: 20px;
		width: 365px;
		font-weight: bold;
	}
	.deskripsi{
		height: 500px;
		width: 365px;
		max-height: 500px;
		/*border: 1px solid #000;*/
	}
	.deskripsi *{
		color: #000 !important;
		text-decoration: none;
	}
	.foto1{
		position: absolute;
		width: 260px;
		height: 260px;
		top: 162px;
		right: 93px;
	}
	.foto2{
		position: absolute;
		width: 195px;
		height: 195px;
		top: 550px;
		right: 58px;
	}
	.foto3{
		position: absolute;
		width: 175px;
		height: 175px;
		top: 800px;
		right: 226px;
	}
	.qrsku{
		position: absolute;
		top: 887px;
		left: 215px;
		width: 94px;
		height: 94px;
	}
	.tutup{
		height: 300px;
		/*background-color: #fff;*/
		/*border: 1px solid #000;*/
		width: 100%;
		position: absolute;
		bottom: 0;
		left: 0;
	}
	img{
		width: 100%;
	}
</style>
<body>
			<?php $i=0; foreach ($data as $row): $i++; ?>
				<div class="judul">
					<?php echo ucwords(strtolower($row->PdNmAlias!=''?$row->PdNmAlias:$row->PdNm)) ?>
				</div>
				<div class="sku">
					SKU: <?php echo $row->PdANo ?>
				</div>
				<div class="harga">
					<?php echo "Rp ".rp($row->PdHrgJKNet) ?>
					<?php if ($row->PdHrgJKNet<$row->PdHrgPL): ?>
					<br><del><?php echo "Rp ".rp($row->PdHrgPL) ?></del>
					<?php endif ?>
				</div>
				<div class="deskripsi">
					<?php echo $row->PdDeskripsi ?>
				</div>
				<div class="foto1">
					<img src="<?php echo ($row->PdFoto1=='')?site_url('assets/images/no_photo_produk.png'):($row->PdFoto1)  ?>">
				</div>

				<div class="foto2">
					<img src="<?php echo ($row->PdFoto2=='')?site_url('assets/images/no_photo_produk.png'):($row->PdFoto2)  ?>">
				</div>

				<div class="foto3">
					<img src="<?php echo ($row->PdFoto3=='')?site_url('assets/images/no_photo_produk.png'):($row->PdFoto3)  ?>">
				</div>
				<div class="qrsku">
					<?php 
					$url = str_replace("/","_","http://qhomemart.com/catalog/p/".$row->PdANo);
					echo '<img src="'.site_url('barcode/cetak_qr/'.$url).'/true" />'; 
					?>
				</div>
				<div class="tutup">
					
				</div>
				<?php if ($i<count($data)): ?>
				<pagebreak>
				<?php endif ?>
		<?php endforeach ?>
</body>
</html>

