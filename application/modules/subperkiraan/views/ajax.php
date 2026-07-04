<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<tr>
				<th>No</th>
				<th>Kode Sup Perkiraan</th>
				<th>Sup Perkiraan</th>
				<th>D/K</th>
				<th>Lock</th>
				<th>Group</th>
				<th>Nama Group</th>
			</tr>
		</thead>
		<tbody><?php
		foreach ($subperkiraan_data as $row)
		{
			?>
			<tr ondblclick="show_detail('<?php echo $row->AcSKd ?>')">
				<td width="20px"><?php echo ++$start ?></td>
				<td><?php echo $row->AcSKd ?></td>
				<td><?php echo $row->AcSNm ?></td>
				<td><?php echo $row->AcSDK ?></td>
				<td><?php echo $row->AcSLock ?></td>
				<td><?php echo $row->AcGKd ?></td>
				<td><?php echo $row->AcGNm ?></td>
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
