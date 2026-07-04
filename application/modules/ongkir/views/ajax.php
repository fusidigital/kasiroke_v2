<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<tr>
				<th style="text-align: center;">No</th>
				<th style="text-align: center;">Nama Wilayah</th>
				<th style="text-align: center;">Tipe</th>
				<th style="text-align: center;">Grup</th>
				<th style="text-align: center;">Dalam Provinsi</th>
				<th style="text-align: center;">Biaya Kirim</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach($ongkir_data as $ongkir) { 
				switch (strlen($ongkir->OnANo)) {
					case 2: $tipe='Provinsi'; break;
					case 5: $tipe='Kota/Kab'; break;
					case 8: $tipe='Kecamatan'; break;
					case 13: $tipe='Kelurahan'; break;
					default: $tipe=''; break;
				}
				$dk = substr($ongkir->OnANo, 0, 2)=='34' ? '<span class="badge label-success">Ya</span>' : '<span class="badge label-danger">Tidak</span>';
				?>
				<tr ondblclick="show_detail('<?=$ongkir->OnANo?>')">
					<td width="20px"><?php echo ++$start ?></td>
					<td><?=$ongkir->wil?></td>
					<td style="text-align: center;"><?=$tipe?></td>
					<td style="text-align: center;"><?=$ongkir->OgNm?></td>
					<td style="text-align: center;"><?=$dk?></td>
					<td style="text-align: right;"><?=rp($ongkir->OnHrg)?></td>
				</tr>
			<?php } ?>
		</tbody>
	</table>
</div>

<div class="col-md-8">
	<?php echo $pagination ?>
</div>
