<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<tr>
				<th>No</th>
				<th>Kode Tag Promo</th>
				<th>Tag Promo</th>
				<th>Keterangan</th>
				<th>Lock</th>
			</tr>
		</thead>
		<tbody><?php
		foreach ($tagpromo_data as $tagpromo)
		{
			?>
			<tr ondblclick="show_detail('<?php echo $tagpromo->TgANo ?>')">
				<td width="20px"><?php echo ++$start ?></td>
				<td><?php echo $tagpromo->TgANo ?></td>
				<td><?php echo $tagpromo->TgNm ?></td>
				<td><?php echo $tagpromo->TgKet ?></td>
				<td><?php echo $tagpromo->TgLock ?></td>
			</tr>
			<?php
		}
		?>
	</tbody>
</table>
</div>

<div class="col-md-8">
	<?php echo $pagination ?>
</div>
