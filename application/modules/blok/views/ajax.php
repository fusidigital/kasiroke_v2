<div class="table-responsive">
	<table class="table table-striped table-valign-middle table-bordered table-head-fixed">
		<thead>
			<tr>
				<th>No</th>
				<th>Action</th>
				<th>blok</th>
				<th>gudang</th>
			</tr>
		</thead>
		<tbody><?php
		foreach ($blok_data as $blok) {
			?>
			<tr ondblclick="show_detail('<?php echo $blok->blano ?>')">
				<td width="20px"><?php echo ++$start ?></td>
				<td width="50px" nowrap>
					<a onclick="edit('<?php echo $blok->blano ?>')" class="btn btn-primary btn-xs" href="#"> Edit</a>
					<a onclick="hapus('<?php echo $blok->blano ?>')" class="btn btn-danger btn-xs" href="#"> Hapus</a>
				</td>
				<td><?php echo $blok->blok ?></td>
				<td><?php echo $blok->gudang ?></td>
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
