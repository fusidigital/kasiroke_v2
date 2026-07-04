<div class="table-responsive">
	<table class="table table-striped table-valign-middle table-bordered table-head-fixed">
		<thead>
			<tr>
				<th>No</th>
				<th>Action</th>
				<th>rak</th>
				<th>gudang</th>
				<th>blok</th>
			</tr>
		</thead>
		<tbody><?php
		foreach ($rak_data as $rak) {
			?>
			<tr ondblclick="show_detail('<?php echo $rak->kdrak ?>')">
				<td width="20px"><?php echo ++$start ?></td>
				<td width="50px" nowrap>
					<a onclick="edit('<?php echo $rak->kdrak ?>')" class="btn btn-primary btn-xs" href="#"> Edit</a>
					<a onclick="hapus('<?php echo $rak->kdrak ?>')" class="btn btn-danger btn-xs" href="#"> Hapus</a>
				</td>
				<td><?php echo $rak->rak ?></td>
				<td><?php echo $rak->gudang ?></td>
				<td><?php echo $rak->blok ?></td>
			</tr>
			<?php
		}
		?>
	</tbody>
</table>
</div>
<div class="col-md-12">
	<?php echo $pagination ?>
</div>
