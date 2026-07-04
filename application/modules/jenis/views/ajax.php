<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<tr>
				<th>No</th>
				<th>Kode Jenis</th>
				<th>Kategori</th>
				<th>Jenis</th>
				<th>Lock</th>
			</tr>
		</thead>
		<tbody><?php
		foreach ($jenis_data as $jenis)
		{
			?>
			<tr ondblclick="show_detail('<?php echo $jenis->JnsANo ?>')">
				<td width="20px"><?php echo ++$start ?></td>
				<td><?php echo $jenis->JnsANo ?></td>
				<td><?php echo $jenis->KtgANo ?></td>
				<td><?php echo $jenis->JnsNm ?></td>
				<td><?php echo $jenis->JnsLock ?></td>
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
