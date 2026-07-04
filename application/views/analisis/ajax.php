<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<tr>
				<th>No</th>
				<th>Id</th>
				<th>Tanggal</th>
				<th>User</th>
				<th>IP</th>
			</tr>
		</thead>
		<tbody><?php
		foreach ($analisis_data as $analisis)
		{
			?>
			<tr ondblclick="show_detail('<?php echo $analisis->IdUmur ?>')">
				<td width="20px"><?php echo ++$start ?></td>
				<td><?php echo $analisis->IdUmur ?></td>
				<td><?php echo $analisis->Tanggal ?></td>
				<td><?php echo $analisis->user ?></td>
				<td><?php echo $analisis->ip ?></td>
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
