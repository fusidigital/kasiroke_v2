<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<tr>
				<th>No</th>
				<th>#SOANo</th>
				<th>Kode Sales</th>
				<th>Produk</th>
				<th>Hjk</th>
				<th>Hjk min</th>
			</tr>
		</thead>
		<tbody><?php
		foreach ($komisi_data as $komisi)
		{
			?>
			<tr ondblclick="show_detail('<?php echo $komisi->BnKd ?>')">
				<td width="20px"><?php echo ++$start ?></td>
				<td><?php echo $komisi->SaANo ?></td>
				<td><?php echo $komisi->SOANo ?></td>
				<td><?php echo $komisi->PdANo ?></td>
				<td><?php echo $komisi->hjk ?></td>
				<td><?php echo $komisi->hjkmin ?></td>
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
